@extends('layouts.app')

@section('content')


<style>

  .metric-card {
	  border-radius: 12px;
	  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
	  background-color: #fff;
	  margin-bottom: 20px;
	  height: 300px;
	  position: relative;
	  overflow: hidden;
	  padding-top: 50px; /* space for header strip */
	  text-align: center;
	  border:1px solid #36527a;
	}

	/* Header strip */
	.metric-header {
	  position: absolute;
	  top: 0;
	  left: 0;
	  width: 100%;
	  height: 50px;
	  display: flex;
	  align-items: center;
	  justify-content: center;
	  font-weight: 700;
	  font-size: 2.1rem;
	  color: #fff;
	}

	/* Individual header colors */
	.bg-il6 {
	  background-color: #36527a; /* teal tone */
	}
	.bg-lactate {
	  background-color: #36527a; /* blue */
	}
	.bg-map {
	  background-color: #36527a; /* dark navy */
	}
	.bg-glucose {
	  background-color: #36527a; /* warm orange */
	}
	.bg-inr {
	  background-color: #36527a; /* muted green-blue */
	}

    .metric-card h5 {
        font-weight: 600;
        color: #1d3557;
        margin-bottom: 5px;
    }

    .metric-value {
        font-size: 2rem;
        font-weight: 700;
        color: #1d3557;
		margin-bottom:15px;
		margin-top:15px;
    }

    .metric-card canvas {
        width: 100%;
        height: 60px !important;
        margin-top: 5px;
        margin-bottom: 5px;
    }

    /* === Small chart next to alert === */
    .alert-row {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin-top: 5px;
    }

    .alert-icon {
        color: #e63946;
        font-size: 4.5rem; /* Bigger icon */
        flex-shrink: 0;
    }

    .alert-icon.warning {
        color: #ffb703;
    }
     .alert-icon.white {
        color: #fff;
    }

    .mini-chart {
        height: 25px !important;
        flex-grow: 1;
        opacity: 0.9;
    }
	
 .panel{
    max-width: 760px;
    margin: 0 auto;
    border-radius: var(--panel-radius);
    overflow: hidden;                 /* keeps rounded corners */
    background: #ffffff;
    box-shadow: 0 6px 24px rgba(0,0,0,.06);
  }

  /* header with NAME */
  .panel__header{
    height: var(--header-h);
    display:flex;
    align-items:center;
    padding: 20px 0;
    color:#fff;
    background:#8f6cc6;              /* change as you like */
    font-size: 21px;
    font-weight: 700;
    letter-spacing:.2px;
	justify-content:center;
  }

  /* body area with left bar, grid, right bar */
  .panel__body{
    display:grid;
    grid-template-columns: var(--bar-w) 1fr var(--bar-w);
    align-items:stretch;
  }

  /* side bars (set colors individually) */
  .bar-left{ background:#66c2b4; }    /* change */
  .bar-right{ background:#f4a088; }   /* change */

  .grid{
    display:grid;
    grid-template-columns: repeat(3, 1fr); /* 3x2 like the screenshot */
    gap: var(--gap);
  }
  .sq{
    aspect-ratio: 1 / 1;
    background:#e7e0f3;               /* default; override per box */
    /* optional subtle border: */
    /* border:1px solid #dedbe6; */
  }

  /* Example: style squares individually (replace/delete) */
  #sq1{ background:#cdb9ea; }
  #sq2{ background:#bfa7e5; }
  #sq3{ background:#b49de0; }
  #sq4{ background:#b89fe3; }
  #sq5{ background:#a98fdb; }
  #sq6{ background:#b79fe3; }
  
  .grid .sq {
  background: rgb(var(--r), var(--g), var(--b));
  border: var(--bd);
}
.bar-left, .bar-right { background: rgb(var(--r), var(--g), var(--b)); }
  #sensor-log-table thead th {
    position: sticky;
    top: 0;
    z-index: 5;                 /* sits above body cells */
    background: #fff;        /* matches bg-gray-50 */
  }

  /* Make the first column (Metric + body cells) sticky on the left */
  #sensor-log-table thead th:first-child,
  #sensor-log-table tbody td:first-child {
    position: sticky;
    left: 0;
    z-index: 10;                /* above other header cells/body cells */
    background: #ffffff;        /* ensure it doesn't show rows behind while scrolling */
    box-shadow: 2px 0 0 rgba(0,0,0,0.05); /* subtle divider on the right edge */
  }

  /* Top-left corner cell must be above everything */
  #sensor-log-table thead th:first-child {
    z-index: 50;
  }

  /* Keep the highlighted column style visible even on sticky cells */
  #sensor-log-table th.active-col,
  #sensor-log-table td.active-col {
    background: #fffbeb !important;  /* amber-50 */
  }

  /* Safari/WebKit smoothing for sticky inside scrollers */
  #sensor-log-wrap,
  #sensor-log-table thead th,
  #sensor-log-table tbody td:first-child {
    -webkit-transform: translateZ(0);
    transform: translateZ(0);
  }
  
	.container-fluid.buttons_list .btn,
	.container-fluid.buttons_list button {
	  transition: background-color .2s, color .2s;
	}

	.container-fluid.buttons_list .btn:hover,
	.container-fluid.buttons_list button:hover, .container-fluid.buttons_list .button-black {
	  background-color: #000 !important;
	  color: #fff !important;
	}
  .btn-black{
    background-color: #000 !important;
	  color: #fff !important;
  }
  .card.shadow-sm{
    width: 60%;
  }

  .audit {max-height:160px; overflow-y:auto; font-size:0.8em;}
  .trail li {padding:2px 0; border-bottom:1px solid #000;}
  .trail time {font-family:monospace; margin-right:4px;}

   .dx-pill{
      display:inline-flex; align-items:center;
      border-radius: 1.25rem; padding:.35rem .65rem;
      font-weight: 600; font-size:.9rem; margin:.25rem .35rem .25rem 0;
      color:#1b1b1b;    height: 80px;width: 23%;
    }
    .dx-pill small{ font-weight:600; opacity:.8 }
    .dx-red{ background:#f6c3bf; }          /* warm red */
    .dx-purple{ background:#dcd3ef; }       /* lavender */
    .dx-blue{ background:#cfe1ff; }         /* blue */
    .dx-light-blue{ background:#e7f0ff; }   /* pale blue */
    /* additional dx color classes */
    .dx-orange{ background:#ffe3c4; }        /* soft orange */
    .dx-green{ background:#d8f0dc; }         /* mint green */
    .dx-teal{ background:#cdeff0; }          /* light teal */
    .dx-red-dark{ background:#ee9a94; }      /* deeper red */
    .dx-yellow{ background:#fff6bf; }        /* pale yellow */
    .dx-purple-light{ background:#ece6ff; }  /* lighter lavender/periwinkle */
    .dx-orange-light{ background:#fff1de; }  /* very light orange */
    .dx-brown{ background:#e6d6c8; }         /* warm tan */
    .dx-indigo{ background:#d9dbff; }        /* light indigo */
    .dx-navy{ background:#d0daf2; }          /* soft navy */
    .dx-red-light{ background:#fbe3df; }   
    .code-badge{ font-weight:700; margin-right:.5rem; }

    /* Recommendation list */
    .rec-item{ border:none; border-radius:.5rem; margin-bottom:.5rem; }
    .rec-item .omega{ font-weight:600; opacity:.85; white-space:nowrap; }
    .rec-item.secondary{ background:#e9ecef; color:#212529; }
    .rec-item.danger{ background:#c94a4a; color:#fff; } /* strong red banner */
    /* Container */
.therapy-commands {
  border: 1px solid #d9d9e3;
  border-radius: 10px;
  padding: 10px 12px 14px;
  background: #fff;
  font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
}

/* Section header */
.tc-header {
  font-weight: 600;
  font-size: 15px;
  color: #373a40;
  border-bottom: 1px solid #ececf1;
  padding: 6px 4px 10px;
  margin-bottom: 10px;
}

/* List layout */
.tc-list {
  display: grid;
  grid-auto-flow: column;                 /* lay items in columns horizontally */
  grid-auto-columns: minmax(650px, 1fr);  /* card width; tweak as needed */
  gap: 10px;
  overflow-x: auto;                        /* horizontal scrollbar */
  overflow-y: hidden;
  padding-bottom: 8px;                     /* room for scrollbar */
  -webkit-overflow-scrolling: touch;       /* smooth iOS scroll */
  scroll-snap-type: x proximity; 
}

/* Each row (pill + actions) */
.tc-item {
  display: flex;
  align-items: center;
  justify-content: start;
  gap: 0;
  padding: 6px 8px;
  border-radius: 10px;
}

/* Optional resolved styling */
.tc-item.tc-resolved {
  opacity: 0.6;
}

/* The rounded command pill */
.tc-pill {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  width: 48%;
  padding: 10px 12px;
  border: 1px solid #e5e7eb;
  border-radius: 16px;
  background: #fafafa;
  box-shadow: 0 1px 0 rgba(0,0,0,0.02);
}
.tc-pills {
  width: 60%;
}

/* Icon circle */
.tc-icon {
  display: inline-grid;
  place-items: center;
  width: 32px;
  height: 32px;
  border-radius: 999px;
  font-size: 16px;
  font-weight: 700;
  color: #fff;
}

/* Up = blue, Down = red (like the screenshot) */
.tc-icon-up {
  background: #3b82f6; /* blue */
}
.tc-icon-down {
  background: #ef4444; /* red */
}

/* Text inside the pill */
.tc-text {
  display: flex;
  flex-direction: column;
  line-height: 1.1;
}
.tc-title {
  font-weight: 700;
  font-size: 16px;
  color: #1f2937;
}
.tc-subtitle {
  font-size: 12px;
  color: #6b7280;
  margin-top: 2px;
}

/* (optional) tighter on very small screens */
@media (max-width: 420px) {
  .tc-actions { gap: 6px; }
}

/* Buttons */
.tc-btn {
  border: 1px solid transparent;
  background: #f9fafb;
  padding: 8px 12px;
  border-radius: 10px;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
  transition: transform .02s ease, box-shadow .15s ease, background .15s ease;
  box-shadow: 0 1px 0 rgba(0,0,0,0.03);
}

.tc-btn:active { transform: translateY(1px); }

.tc-actions{
  margin-top:20px;
}

.tc-btn-accept {
  background: #2563eb;
  color: #fff;
}
.tc-btn-accept:hover {
  background: #1e4fd1;
}

.tc-btn-override {
  background: #e6f0ff;
  color: #1e40af;
  border-color: #cfe0ff;
}
.tc-btn-override:hover {
  background: #dbe8ff;
}


.trend-holder {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none; /* let canvas still get events except on buttons */
      z-index: 5;
  }

  .trend-arrow {
      position: absolute;
      width: 24px;
      height: 24px;
      border: none;
      background: none;
      color: rgba(55, 65, 81, 0.55); /* gray-700 @ ~55% */
      font-size: 22px;
      padding: 0;
      margin: 0;
      cursor: pointer;
      transform-origin: center center;
      pointer-events: auto;
  }

  .trend-arrow::before {
      content: '➤';
      display: block;
  }

  .trend-arrow:hover {
      color: #1d4ed8; /* blue-700 */
  }

  .trend-arrow.active {
      color: #1d4ed8;
      text-shadow: 0 0 4px rgba(255,255,255,0.9);
  }

  .trend-badge {
      font-size: 0.9rem;
      color: #374151;
  }

  .trend-badge small {
      color: #6b7280;
  }
/* Responsive tweak: stack actions on small screens */
@media (max-width: 520px) {
  .tc-item {
    align-items: stretch;
    flex-direction: column;
  }
  .tc-actions {
    justify-content: flex-end;
  }
}

</style>
<div class="container-fluid">
	<div style="padding-left:53px;">
		<h2 class="font-bold mb-4" style="font-size:35px;">ICU Dashboard</h2>
	</div>
</div>
    <div>
      @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
      @php
      $processList = shell_exec('ps aux | grep "php artisan therapy:generate" | grep -v grep');

      $currentFile = null;
      if ($processList) {
          // Try to extract --file= argument if present
          if (preg_match('/--file=([^\s]+)/', $processList, $matches)) {
              $currentFile = basename($matches[1]);
          } else {
              $currentFile = 'default (all_conflicts_fixed.yaml)';
          }
      }
      $yamlFiles = glob(storage_path('scenarios/*.yaml'));
      $files = array_map('basename', $yamlFiles);
      $statusFile = storage_path('app/therapy.status.json');
        $status = null;

        if (is_file($statusFile)) {
            $data = json_decode((string) file_get_contents($statusFile), true) ?: [];
            $pid = (int) ($data['pid'] ?? 0);

            // Verify process is actually running
            $running = false;
            if ($pid > 0) {
                $check = \Symfony\Component\Process\Process::fromShellCommandline("ps -p {$pid} -o pid=");
                $check->run();
                $running = trim($check->getOutput()) !== '';
            }

            // Optional: if yaml missing, try to read it from Linux /proc cmdline
            if ($running && empty($data['yaml']) && is_file("/proc/{$pid}/cmdline")) {
                $cmdline = str_replace("\0", ' ', @file_get_contents("/proc/{$pid}/cmdline") ?: '');
                if (preg_match('/--file=([^\s]+)/', $cmdline, $m)) {
                    $data['yaml'] = basename($m[1]);
                    $data['yaml_path'] = $m[1];
                }
            }

            $status = $data['yaml'] ?? null;
        }
      @endphp
        @livewire('icu-dashboard-smart-stop')

    </div>
    <div>
    </div>
@endsection
@push('js-scripts')
<script>
  function handleConflictDetails(btn) {
    try {
      loaderShow();
      const raw = btn.dataset.payload || '{}';
      const payload = JSON.parse(raw);
      openConflictModal(payload);
       setTimeout(() => {
      loaderShow(1);
       }, 1000); 
    } catch (err) {
      console.error('Bad data-payload JSON', err);
    }
  }

  function openConflictModal(payload = {}) {
    const s = payload.sensor || {};

    // Fill basics
    byId('cf_id').textContent         = payload.id ?? '—';
    byId('cf_scope').textContent      = payload.scope ?? '—';
    byId('cf_kind').textContent       = payload.kind ?? '—';
    byId('cf_sev').textContent        = payload.severity ?? '—';
    byId('cf_reason').textContent     = payload.reason ?? '—';
    byId('cf_resolution').textContent = payload.resolution ?? '—';
    byId('cf_sensor').textContent     = s.name
      ? `${s.name} = ${s.value}${s.pct_of_ref != null ? ` (${Number(s.pct_of_ref).toFixed(1)}%)` : ''}`
      : '—';
    byId('cf_time').textContent       = s.measured_at || payload.created_at || '—';

    // Orders table
    const wrap    = byId('cf_orders_wrap');
    const tbody   = byId('cf_orders');
    const hideRow = byId('hide_if_empty'); // your table element with that id
    tbody.innerHTML = '';

    const hasOrders = Array.isArray(payload.orders) && payload.orders.length > 0;
    if (hasOrders) {
      wrap.classList.remove('d-none');

      payload.orders.forEach(function(o) {
        const intentColor =
          o.intent === 'halt' ? 'danger' :
          o.intent === 'wean' ? 'warning' :
          o.intent === 'set'  ? 'info'    :
                                'secondary';

        const tr = document.createElement('tr');

        // toggle the table visibility if therapy empty
        if (hideRow) hideRow.style.display = (o.therapy && o.therapy.trim() !== '') ? '' : 'none';

        tr.innerHTML = `
          <td style="padding:20px;">
            ${o.therapy ? o.therapy : '—'}
            ${o.layer && o.layer.trim() && o.layer.toLowerCase() !== 'unknown'
              ? `<small>(${o.layer})</small>` : ''}
          </td>
          <td style="padding:20px;">
            ${o.command ? `<span class="badge badge-${intentColor}" style="font-size:20px;">${o.command}</span>` : ''}
            ${o.rule && o.rule.trim() ? `<br><small>${o.rule}</small>` : ''}
          </td>
        `;
        tbody.appendChild(tr);
      });
    } else {
      wrap.classList.add('d-none');
      if (hideRow) hideRow.style.display = 'none';
    }

    // Always load hierarchy (moved OUT of the orders loop)
    loadHierarchy(payload.id);

    // Show modal
    $('#conflictModal').modal('show');
  }

  function loadHierarchy(id) {
    const wrap = byId('cf_hierarchy_wrap');
    const box  = byId('cf_hierarchy');
    if (!id || !wrap || !box) return;

    box.innerHTML = '<div class="text-center text-muted py-2">Loading…</div>';

    fetch(`/admin/conflict/${id}/hierarchy`, {
      headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' }
    })
      .then(res => res.ok ? res.text() : Promise.reject(res))
      .then(html => { box.innerHTML = html; })
      .catch(() => { box.innerHTML = '<div class="text-danger">Failed to load hierarchy.</div>'; });
  }

  function byId(id){ return document.getElementById(id); }

  (() => {
    // ---------- utils ----------
    const byId = (id) => document.getElementById(id);
    const clamp01 = (n) => Math.max(0, Math.min(1, Number.isFinite(n) ? n : 0));

    // Resolve conflict id from payload, data-attr, or URL
    function getConflictId() {
      if (typeof window.payload !== 'undefined' && window.payload && window.payload.id != null) {
        return window.payload.id;
      }
      const wrap = byId('cf_hierarchy_wrap');
      if (wrap?.dataset?.id) {
        const v = parseInt(wrap.dataset.id, 10);
        if (Number.isFinite(v)) return v;
      }
      const m = location.pathname.match(/\/admin\/conflict\/(\d+)\/hierarchy/);
      if (m) {
        const v = parseInt(m[1], 10);
        if (Number.isFinite(v)) return v;
      }
      console.warn('Conflict id not found.');
      return null;
    }

    // Simple debounce
    function debounce(fn, wait) {
      let t;
      return (...args) => {
        clearTimeout(t);
        t = setTimeout(() => fn(...args), wait);
      };
    }

    // ---------- network: load hierarchy ----------
    let hierarchyAborter = null;

    function loadHierarchy(cutoff = null, pushUrl = true) {
      const id  = getConflictId();
      const wrap = byId('cf_hierarchy_wrap');
      const box  = byId('cf_hierarchy');
      if (!id || !wrap || !box) return;

      // persist id on the wrapper for future reads
      wrap.setAttribute('data-id', String(id));

      box.innerHTML = '<div class="text-center text-muted py-2">Loading…</div>';

      if (hierarchyAborter) hierarchyAborter.abort();
      hierarchyAborter = new AbortController();

      const url = new URL(`/admin/conflict/${id}/hierarchy`, location.origin);
      if (cutoff != null && Number.isFinite(cutoff)) {
        url.searchParams.set('cutoff', clamp01(+cutoff).toFixed(2));
      }

      fetch(url, {
        method: 'GET',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Accept': 'application/json, text/html;q=0.9'
        },
        credentials: 'same-origin',
        signal: hierarchyAborter.signal
      })
      .then(async (res) => {
        if (!res.ok) throw new Error(`HTTP ${res.status}`);
        const ct = res.headers.get('content-type') || '';
        if (ct.includes('application/json')) {
          const data = await res.json();
          return data?.html ?? '';
        }
        return res.text();
      })
      .then((html) => {
        if (!html) {
          box.innerHTML = '<div class="text-danger">No content.</div>';
          return;
        }
        box.innerHTML = html;

        if (typeof window.bindCutoffControls === 'function') {
          window.bindCutoffControls(document);
        }
      })
      .catch((err) => {
        if (err?.name === 'AbortError') return;
        console.error(err);
        box.innerHTML = '<div class="text-danger">Failed to load hierarchy.</div>';
      });
    }

    // ---------- slider handler (called by inline oninput) ----------
    const debouncedLoad = debounce((v) => loadHierarchy(v), 250);

    window.onRiskSliderInput = function onRiskSliderInput(sliderEl) {
      const label = byId('cutVal');
      if (label && sliderEl) {
        label.textContent = Number(sliderEl.value).toFixed(2);
      }
      // fetch as you drag (debounced). If you prefer only on release, move to 'onchange'
      const val = clamp01(parseFloat(sliderEl?.value ?? 0));
      debouncedLoad(val);
    };

    // ---------- initial boot ----------
    document.addEventListener('DOMContentLoaded', () => {
      // seed data-id if payload exists
      const wrap = byId('cf_hierarchy_wrap');
      if (wrap && typeof window.payload !== 'undefined' && window.payload?.id != null) {
        wrap.setAttribute('data-id', String(window.payload.id));
      }

      // set initial label value and load
      const s = byId('riskSlider');
      const initial = s ? parseFloat(s.value) : null;
      if (byId('cf_hierarchy')) {
        loadHierarchy(Number.isFinite(initial) ? initial : null);
      }
    });
  })();
</script>
@endpush