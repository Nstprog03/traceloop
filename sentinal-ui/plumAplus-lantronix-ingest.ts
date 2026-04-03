// plumAplus-lantronix-ingest.ts (v2)
// -----------------------------------------------------------------------------
// Listener + parser for **Hospira/ICU-Medical Plum A+** pumps wired through a
// Lantronix EDS/SLB serial-to-Ethernet gateway.  Converts raw pump frames into a
// normalised `InfusionEvent` envelope and ships them into the TraceLoop ingest
// API (or Kafka topic) in near real-time.
//
// **New in v2**
//   • `--mock` flag – replays a built-in set of sample frames so you can verify
//     parsing and TraceLoop wiring without a live pump.
//   • `--sample` prints the mock frames *unparsed* so you can sanity-check the
//     format or feed them into `nc HOST PORT` yourself.
//
// Run examples
//   # Dry-run against live Lantronix (print JSON to stdout)
//   $ ts-node plumAplus-lantronix-ingest.ts --dry-run
//
//   # Full ingest to TraceLoop once you’re confident
//   $ NODE_TLS_REJECT_UNAUTHORIZED=0 ts-node plumAplus-lantronix-ingest.ts
//
//   # Simulate pump traffic locally (no TCP needed)
//   $ ts-node plumAplus-lantronix-ingest.ts --mock --dry-run
//
//   # Just print the ASCII frames the mock mode uses
//   $ ts-node plumAplus-lantronix-ingest.ts --sample
// -----------------------------------------------------------------------------

import net from "node:net";
import * as https from "node:https";
import { URL } from "node:url";

// ---------- Mock frame generator --------------------------------------------

// ---------- Mock frame generator --------------------------------------------

type MockState = {
  vtbi: number;
  drugCode: string;
  channel: "A" | "B";
};

const MOCK_STATE: MockState = {
  vtbi: 450.0,
  drugCode: "H5000",
  channel: "A",
};

function clamp(n: number, lo: number, hi: number) {
  return Math.max(lo, Math.min(hi, n));
}

function randBetween(lo: number, hi: number) {
  return lo + Math.random() * (hi - lo);
}

function fmtRate(rate: number) {
  // "012.50" style
  return rate.toFixed(2).padStart(6, "0");
}

function fmtVtbi(vtbi: number) {
  // "0450.0" style
  return vtbi.toFixed(1).padStart(6, "0");
}

function makeMockFrame(state: MockState) {
  const tsSec = Math.floor(Date.now() / 1000);

  // 5% chance of alarm frame
  const alarm = Math.random() < 0.05;

  let mode = "RUN";
  let rate = randBetween(5, 25); // <-- random rate range (change as you want)
  let alarmCode: string | undefined;

  if (alarm) {
    mode = "ALRM";
    rate = 0;
    alarmCode = "OCCL";
  }

  // Decrease VTBI based on rate (assuming rate is mL/hr, tick every 1s):
  // vtbi -= rate / 3600 per second
  if (!alarm) {
    state.vtbi = clamp(state.vtbi - rate / 3600, 0, 9999);
  }

  const rateStr = fmtRate(rate);
  const vtbiStr = fmtVtbi(state.vtbi);

  // Keep output compatible with parseFrame() which does: split(/\s+/)
  if (alarmCode) {
    return `${tsSec} ${state.channel} ${mode} ${rateStr} ${vtbiStr} AL=${alarmCode}`;
  }
  return `${tsSec} ${state.channel} ${mode} ${rateStr} ${vtbiStr} CODE=${state.drugCode} OK`;
}

// ---------- Command-line switches -------------------------------------------

const flags = {
  dryRun: process.argv.includes("--dry-run"),
  mock: process.argv.includes("--mock"),
  sample: process.argv.includes("--sample"),
};

// ---------- Types ------------------------------------------------------------

interface PumpRawFrame {
  raw: string;
  timestamp: number; // ms since epoch when we finished reading the frame
}

interface PlumAplusParsed {
  ts: number;
  mode: string;
  rate: number | null;
  vtbi: number | null;
  drugCode?: string;
  alarmCode?: string;
  channel: "A" | "B";
}

interface InfusionEventEnvelope {
  site: string;
  pumpSerial: string;
  vendor: "Hospira";
  model: "Plum A+";
  firmware: string;
  data: PlumAplusParsed;
  source: "lantronix-sniff" | "mock";
}

// ---------- Config -----------------------------------------------------------

const CFG = {
  host: process.env.PUMP_HOST || "127.0.0.1",
  port: Number(process.env.PUMP_PORT || 10001),
  site: process.env.SITE_ID || "demo",
  firmware: process.env.PUMP_FW || "E11.60", // override if needed
  traceloop: {
    url: new URL(process.env.TRACELOOP_ENDPOINT || "https://localhost"),
    token: process.env.TRACELOOP_TOKEN || "",
  },
};

// ---------- Parser helpers ---------------------------------------------------

const PARSE_MAP = {
  ts: [0, 10],
  channel: [12, 13],
  mode: [15, 18],
  rate: [20, 26],
  vtbi: [28, 35],
  drugCode: [37, 47],
  alarmCode: [49, 57],
} as const;

function parseFrame(frame: PumpRawFrame): PlumAplusParsed | null {
  const line = (frame.raw ?? "").trim();
  if (!line) return null;

  const tokens = line.split(/\s+/);
  // Expect at least: ts, channel, mode, rate, vtbi
  if (tokens.length < 5) return null;

  const [tsStr, channelStr, modeStr, rateStr, vtbiStr, ...rest] = tokens;

  const localTs = frame.timestamp;
  const pumpTs = Number(tsStr) * 1000 || localTs;

  const rateNum = parseFloat(rateStr);
  const vtbiNum = parseFloat(vtbiStr);

  let drugCode: string | undefined;
  let alarmCode: string | undefined;

  for (const t of rest) {
    if (t.startsWith("CODE=")) drugCode = t.slice("CODE=".length);
    if (t.startsWith("AL=")) alarmCode = t.slice("AL=".length);
  }

  return {
    ts: pumpTs,
    channel: (channelStr as "A" | "B") || "A",
    mode: modeStr,
    rate: Number.isFinite(rateNum) ? rateNum : 0,
    vtbi: Number.isFinite(vtbiNum) ? vtbiNum : 0,
    drugCode,
    alarmCode,
  };
}

// ---------- TraceLoop shipper -----------------------------------------------

function ship(event: InfusionEventEnvelope) {
  if (flags.dryRun) {
    console.log(JSON.stringify(event));
    return;
  }
  const body = JSON.stringify(event);
  const opts: https.RequestOptions = {
    method: "POST",
    hostname: CFG.traceloop.url.hostname,
    port: CFG.traceloop.url.port || 443,
    path: CFG.traceloop.url.pathname,
    headers: {
      "Content-Type": "application/json",
      "Content-Length": Buffer.byteLength(body),
      Authorization: `Bearer ${CFG.traceloop.token}`,
    },
  };
  const req = https.request(opts, (res) => {
    if (res.statusCode && res.statusCode >= 300) {
      console.error("TraceLoop ingest failed", res.statusCode);
    }
  });
  req.on("error", (err) => console.error("TLS error", err));
  req.write(body);
  req.end();
}

function runMock() {
  setInterval(() => {
    const raw = makeMockFrame(MOCK_STATE);

    const frame: PumpRawFrame = { raw, timestamp: Date.now() };
    const parsed = parseFrame(frame);
    if (!parsed) return;

    const envelope: InfusionEventEnvelope = {
      site: CFG.site,
      pumpSerial: "PLUM-MOCK-001",
      vendor: "Hospira",
      model: "Plum A+",
      firmware: CFG.firmware,
      data: parsed,
      source: "mock",
    };

    ship(envelope);
  }, 1000);
}


function runLive() {
  const socket = net.createConnection(CFG.port, CFG.host, () => {
    console.log(`Connected to Lantronix ${CFG.host}:${CFG.port}`);
  });
  let buffer = "";
  socket.on("data", (chunk) => {
    buffer += chunk.toString("ascii");
    const parts = buffer.split("\x03");
    buffer = parts.pop() || "";
    for (const rawPart of parts) {
      const frame: PumpRawFrame = { raw: rawPart, timestamp: Date.now() };
      const parsed = parseFrame(frame);
      if (!parsed) continue;
      const envelope: InfusionEventEnvelope = {
        site: CFG.site,
        pumpSerial: "unknown",
        vendor: "Hospira",
        model: "Plum A+",
        firmware: CFG.firmware,
        data: parsed,
        source: "lantronix-sniff",
      };
      ship(envelope);
    }
  });
  socket.on("close", () => console.error("TCP connection closed"));
  socket.on("error", (err) => console.error("TCP error", err));
}

// ---------- Entrypoint -------------------------------------------------------

if (flags.mock) {
  runMock();
} else {
  runLive();
}

process.on("SIGINT", () => process.exit(0));