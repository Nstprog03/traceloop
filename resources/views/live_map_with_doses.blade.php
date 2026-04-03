@extends('layouts.app')

@section('content')
<div class="app-shell">
    <!-- Title bar -->
    <div class="titlebar d-flex align-items-center justify-content-between">
      <div class="traffic">
        <span class="dot" style="background:#ec6a5e"></span>
        <span class="dot" style="background:#f4bf4f"></span>
        <span class="dot" style="background:#61c554"></span>
      </div>
      <h1 class="m-0">TraceLoop</h1>
      <div style="opacity: .65">
        <span class="dot"></span>
        <span class="dot"></span>
      </div>
    </div>

    <div class="content">
      <div class="row align-items-start">
        <!-- LEFT: Main -->
        <div class="col-lg-8">
          <h2 class="section-title mb-3">Dose</h2>

          <!-- Chart card -->
          <div class="card mb-3">
            <div class="card-body">
              <div class="chart-wrap">
                <!-- Inline SVG chart (static demo) -->
                <svg viewBox="0 0 800 220" preserveAspectRatio="none">
                  <!-- grid -->
                  <g stroke="#e6ebf1" stroke-width="1">
                    <line x1="60" y1="40" x2="60" y2="190" />
                    <line x1="230" y1="40" x2="230" y2="190" />
                    <line x1="400" y1="40" x2="400" y2="190" />
                    <line x1="570" y1="40" x2="570" y2="190" />
                    <line x1="740" y1="40" x2="740" y2="190" />
                    <line x1="60" y1="70" x2="740" y2="70" />
                    <line x1="60" y1="110" x2="740" y2="110" />
                    <line x1="60" y1="150" x2="740" y2="150" />
                  </g>
                  <!-- axis -->
                  <line x1="60" y1="190" x2="740" y2="190" stroke="#09121a" stroke-width="2" />
                  <!-- purple series -->
                  <polyline fill="none" stroke="var(--line-purple)" stroke-width="4" points="90,80 220,80 250,95 360,95 380,95 520,95 740,95"/>
                  <!-- teal series -->
                  <polyline fill="none" stroke="var(--line-teal)" stroke-width="4" points="90,135 220,135 250,150 360,150 380,135 520,135 740,135"/>
                  <!-- alert markers -->
                  <g>
                    <polygon points="225,92 240,62 255,92" fill="var(--crit)"/>
                    <text x="239" y="86" text-anchor="middle" font-size="16" fill="#fff" font-weight="700">!</text>
                  </g>
                  <g>
                    <polygon points="515,137 530,107 545,137" fill="var(--crit)"/>
                    <text x="529" y="131" text-anchor="middle" font-size="16" fill="#fff" font-weight="700">!</text>
                  </g>
                </svg>
              </div>
            </div>
          </div>

          <!-- Rule Trace -->
          <div class="card">
            <div class="card-header">
              <h5 class="mb-0">Rule Trace</h5>
            </div>
            <div class="card-body">
              <div class="pyramid">
                <!-- Base shapes -->
                <svg viewBox="0 0 800 280" preserveAspectRatio="none">
                  <!-- base -->
                  <polygon points="140,230 660,230 560,270 240,270" fill="#f37971"/>
                  <!-- mid -->
                  <polygon points="200,170 600,170 540,220 260,220" fill="#f3cd59"/>
                  <!-- top -->
                  <polygon points="360,60 440,60 530,150 270,150" fill="#47c7a3"/>
                </svg>

                <!-- Labels -->
                <div class="layer-label lbl-top">
                  <div style="font-size:1.6rem">2</div>
                  Optimizer
                </div>
                <div class="layer-label lbl-mid">
                  <div style="font-size:1.15rem">Layer 1</div>
                  Guard-Rails
                </div>
                <div class="layer-label lbl-bot">
                  <div style="font-size:1.15rem">Layer 0</div>
                  Reflex Safeties
                </div>

                <!-- Notes -->
                <div class="note n1">Higher level rule<br/>kept therapy</div>
                <div class="note n2">Opposing therapies&nbsp;active</div>
                <div class="note n3">antiXa = 0</div>
              </div>
            </div>
          </div>
        </div>

        <!-- RIGHT: Controls & conflicts -->
        <div class="col-lg-4 mt-4 mt-lg-0">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="btn-group segmented" role="group" aria-label="Time ranges">
              <button type="button" class="btn btn-sm btn-outline-secondary active">4h</button>
              <button type="button" class="btn btn-sm btn-outline-secondary">8h</button>
              <button type="button" class="btn btn-sm btn-outline-secondary">24h</button>
            </div>

            <div class="custom-control custom-switch">
              <input type="checkbox" class="custom-control-input" id="autoSwitch" checked>
              <label class="custom-control-label" for="autoSwitch"></label>
            </div>
          </div>

          <div class="card conflict mb-3">
            <div class="card-body">
              <h5 class="mb-3">Conflict Groups</h5>
              <ul class="list-group">
                <li class="list-group-item crit">Critical Loop diuretic ⇔ KCl</li>
                <li class="list-group-item warn">Moderate Heparin ⇔ NSAID</li>
                <li class="list-group-item mild">Mild Insulin + Heparin</li>
              </ul>
            </div>
          </div>

          <div class="actions d-flex justify-content-between">
            <button class="btn btn-outline-secondary">Override…</button>
            <button class="btn btn-primary">Approve</button>
          </div>
        </div>
      </div>
    </div>
</div>
@endsection