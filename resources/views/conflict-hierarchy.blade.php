<div class="container-fluid">
  <div class="row no-gutters align-items-start">
    {{-- ▲ Pyramid - left column --}}
    <div class="col-12 col-lg-4 mt-4 mb-4">
      <div id="pyramidPanel" class="position-relative">
        @foreach(array_reverse($pyramid, true) as $layer => $meta)
          @php
            $triColor = $meta['color'] ?? '#6c757d';
            // build the same id used on the right-side collapse
            $cid = (isset($decisionId) ? 'cf'.$decisionId.'_' : '') . 'layer_' . preg_replace('/[^a-z0-9_]+/i','_', $layer);
          @endphp
          <div class="position-relative d-flex justify-content-center">
            <div class="pyr-triangle"
                data-id="{{ $cid }}"
                title="{{ $meta['label'] }}"
                style="border-bottom-color: {{ $triColor }}; cursor:pointer;"></div>
            <span class="position-absolute pyr-count text-white fw-semibold">
              {{ $meta['count'] }}
            </span>
            <span class="position-absolute pyr-label text-white fw-semibold">
              {{ $meta['label'] }}
            </span>
          </div>
        @endforeach
      </div>
    </div>

    {{-- 🌳 Conflict tree - right column --}}
    <div class="col-12 col-lg-8">
      <h1 class="fw-bold mb-3 px-3">
        Decision #{{ $decisionId }} – Conflict stack
      </h1>

      <div class="px-3 mb-3 d-flex align-items-center gap-3">

        <label for="riskSlider" class="h2 mb-0 me-2">Risk cut-off</label>
        <input
          id="riskSlider"
          onchange="onRiskSliderInput(this)"
          type="range"
          min="0" max="1" step="0.05"
          value="{{ request('cutoff', $cutoff ?? (float) config('traceloop.risk_cutoff', 0.30)) }}"
          style="max-width: 220px;"
        />
        <span id="cutVal" class="ms-2 small">
          {{ number_format(request('cutoff', $cutoff ?? (float) config('traceloop.risk_cutoff', 0.30)), 2) }}
        </span>
      </div>

      <div id="conflictTree">
        @php
          // Helper to get numeric risk for sorting / display
          $riskOf = function ($c) {
              $r = data_get($c, 'risk') ?? data_get($c, 'risk_score') ?? data_get($c, 'computed_risk');
              return is_null($r) ? null : (float) $r;
          };
          // Namespace for collapse IDs so they’re unique per decision
          $ns = isset($decisionId) ? 'cf'.$decisionId.'_' : '';
        @endphp

        <div id="conflict-sections">
          @foreach(array_reverse($tree, true) as $layer => $conflicts)
            @php
              $sorted = collect($conflicts)->sort(function($a, $b) use ($riskOf) {
                $ra = $riskOf($a); $rb = $riskOf($b);
                if ($ra === null && $rb === null) return 0;
                if ($ra === null) return 1;
                if ($rb === null) return -1;
                return $ra > $rb ? -1 : 1; // higher risk first
              });

              $layerLabel = $pyramid[$layer]['label'] ?? ucfirst($layer);
              $count = $sorted->count();
              $cid = $ns . 'layer_' . preg_replace('/[^a-z0-9_]+/i','_', $layer);
            @endphp

            <div class="card" style="{{ $loop->first ? 'margin-top:1rem;' : '' }}">
              <div class="card-header p-0">
                <a class="d-flex align-items-center justify-content-between px-3 py-2 text-dark text-decoration-none collapsed"
                  data-bs-toggle="collapse"
                  href="#{{ $cid }}"
                  aria-expanded="false"
                  aria-controls="{{ $cid }}">
                  <span class="fw-medium">
                    {{ $layerLabel }} – {{ $count }} conflict{{ $count === 1 ? '' : 's' }}
                  </span>
                  <span class="chevron ms-2"></span>
                </a>
              </div>

              <div id="{{ $cid }}" class="collapse">
                <ul class="list-unstyled ps-4 pe-3 py-2 mb-0">

                  @forelse($sorted as $c)
                    @php
                      $sev  = data_get($c, 'severity', '—');
                      $kind = data_get($c, 'kind', '—');
                      $scope= data_get($c, 'scope', '—');
                      $risk = $riskOf($c);

                      $riskClass = is_null($risk) ? 'bg-secondary' :
                        ($risk >= 0.80 ? 'bg-danger' :
                        ($risk >= 0.50 ? 'bg-warning text-dark' :
                        ($risk >= 0.30 ? 'bg-info text-dark' : 'bg-success')));
                    @endphp

                    <li class="border-start ps-2 mb-1 d-flex justify-content-between align-items-center">
                      <span class="me-2">
                        <span class="fw-semibold text-dark">[{{ $sev }}] {{ $kind }}</span>
                        – {{ $scope }}
                      </span>

                      <span class="d-flex align-items-center">
                        @if(!is_null($risk))
                          <span class="badge {{ $riskClass }} me-2" title="Risk score (0..1)">
                            Risk: {{ number_format($risk, 2) }}
                          </span>
                        @endif

                        <button type="button"
                                onclick="handleConflictDetails(this)"
                                class="btn btn-link btn-sm p-0 align-baseline ms-1 btn-conflict-details"
                                data-layer="{{ $layer }}"
                                data-conflict-id="{{ data_get($c, 'id') }}"
                                data-payload='@json($c)'>
                          details
                        </button>
                      </span>
                    </li>
                  @empty
                    <li class="fst-italic text-muted">No conflicts on this layer</li>
                  @endforelse

                </ul>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</div>

{{-- -------------- CSS -------------- --}}
<style>
  /* Triangles */
  .pyr-triangle {
    width: 0; height: 0;
    border-left: 80px solid transparent;
    border-right: 80px solid transparent;
    border-bottom: 80px solid #6c757d;
    border-top: 5px solid transparent;
    transition: transform .2s ease;
  }
  .pyr-triangle--apex { border-top-width: 0; }
  .pyr-triangle:hover { transform: scale(1.05); }
  #conflict-accordion .card{
    margin-top: 3.2rem;
  }
  .pyr-label {
    top: 70%;
    font-size: 1.30rem;
    font-weight: 600;
    white-space: nowrap;
    pointer-events: none;
  }
  .pyr-count {
        top: 32%;
    font-size: 1.78rem;
    font-weight: 600;
    white-space: nowrap;
    pointer-events: none;
  }

  /* Card body background */
  #conflict-sections .card { background-color: transparent; }
  #conflict-sections .card.is-open   { background-color: #ffffff; }

  /* Header background */
  #conflict-sections .card-header > a.is-open    { background-color: #ffffff; }
  #conflict-sections .card .card-header  { background-color: transparent; }

  /* Smooth transition (optional) */
  #conflict-sections .card,
  #conflict-sections .card-header > a { transition: background .2s ease; }

  /* Pyramid tiers for dynamic JS rebuild */
  .pyramid-tier {
    width: 0; height: 0;
    border-left:36px solid transparent;
    border-right:36px solid transparent;
    margin:18px auto;
  }
  .pyramid-tier.sensor   {border-bottom:52px solid #17a2b8;}
  .pyramid-tier.kind     {border-bottom:52px solid #6c757d;}
  .pyramid-tier.scope    {border-bottom:52px solid #007bff;}
  .pyramid-tier.severity {border-bottom:52px solid #dc3545;}
  .pyramid-tier.time     {border-bottom:52px solid #28a745;}
  .pyramid-tier span {
    position:relative;
    top:-44px;
    color:#fff;
    font-size:.75rem;
    font-weight:600;
  }

  /* Bootstrap chevron */
  .card-header .chevron {
    display:inline-block;
    width:0; height:0;
    border-left:6px solid transparent;
    border-right:6px solid transparent;
    border-top:6px solid currentColor;
    transition:transform .2s ease;
  }
  .card-header a.collapsed .chevron {transform:rotate(-90deg);}
  .modal-backdrop {opacity:.15!important;}
</style>