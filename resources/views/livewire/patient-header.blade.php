<div class="card shadow-sm">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-baseline mb-2">
      <h4 class="mb-0">Patient {{ $patientName }}</h4>
    </div>

    <div class="mb-3">
      <div class="d-flex align-items-center mb-2">
        <h6 class="mb-0">Conflicts (Needs Attention)</h6>
        <span class="badge bg-warning text-dark ms-2">{{ count($conflicts) }}</span>
        <button class="btn btn-link btn-sm ms-auto" wire:click="loadConflicts" wire:loading.attr="disabled">
          Refresh
        </button>
      </div>

      @if(empty($conflicts))
        <div class="alert alert-light border mb-0">No conflicts need attention.</div>
      @else
        <ul class="list-group">
          @foreach($conflicts as $c)
            <li class="list-group-item">
              <div class="d-flex justify-content-between align-items-start">
                <div class="me-3">
                  @php

                  $risk = isset($c['risk_score']) ? (float)$c['risk_score'] : null;

                  $riskClass = is_null($risk) ? 'bg-secondary' :
                              ($risk >= 0.80 ? 'bg-danger' :
                              ($risk >= 0.50 ? 'bg-warning text-dark' :
                              ($risk >= 0.30 ? 'bg-info text-dark' : 'bg-success')));

                  // Optional: severity colors (tweak as you like)
                  $sev = strtolower((string)($c['severity'] ?? ''));
                  $sevClass = match ($sev) {
                      'critical' => 'bg-danger',
                      'high'     => 'bg-warning text-dark',
                      'medium'   => 'bg-info text-dark',
                      'low'      => 'bg-success',
                      default    => 'bg-secondary'
                  };

                  // Time label that's friendly for past/future
                  $createdAt = \Carbon\Carbon::parse($c['created_at']);
                  $now = now();
                  $timeLabel = $createdAt->isFuture()
                      ? 'in '.$createdAt->diffForHumans($now, [
                            'parts' => 2, 'short' => false, 'syntax' => \Carbon\Carbon::DIFF_ABSOLUTE
                        ])
                      : $createdAt->diffForHumans([
                            'parts' => 2, 'short' => false
                        ]);
                @endphp

                <div class="small mt-1 d-flex flex-wrap gap-2 align-items-center">
                  <span class="badge {{ $sevClass }} text-uppercase">{{ $c['severity'] ?? 'unknown' }}</span>

                  <span class="badge {{ $riskClass }}">
                    Risk {{ is_null($risk) ? '—' : number_format($risk, 3) }}
                  </span>

                  <span class="text-muted" title="{{ $createdAt->toDayDateTimeString() }}">
                    {{ $timeLabel }}
                  </span>
                </div>

                  @if(!empty($c['reason']))
                    <div class="mt-2 small">
                      {{ \Illuminate\Support\Str::limit($c['reason'], 200) }}
                    </div>
                  @endif

                  @if(!empty($c['orders']))
                    <details class="mt-2">
                      <summary class="small text-decoration-underline">
                        View orders ({{ is_array($c['orders']) ? count($c['orders']) : 1 }})
                      </summary>
                      <pre class="small mb-0 mt-2">{{ json_encode($c['orders'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                    </details>
                  @endif
                </div>

                <div class="d-flex gap-2">
                  <button
                    class="btn btn-outline-success btn-sm"
                    wire:click="approveConflict({{ $c['id'] }})"
                    onclick="return confirm('Approve this conflict?')"
                    wire:loading.attr="disabled"
                    wire:target="approveConflict,rejectConflict">
                    Approve
                  </button>
                  <button
                    class="btn btn-outline-danger btn-sm"
                    wire:click="rejectConflict({{ $c['id'] }})"
                    onclick="return confirm('Reject this conflict?')"
                    wire:loading.attr="disabled"
                    wire:target="approveConflict,rejectConflict">
                    Reject
                  </button>
                </div>
              </div>
            </li>
          @endforeach
        </ul>
      @endif

      <div wire:loading wire:target="approveConflict,rejectConflict,loadConflicts" class="mt-2">
        <div class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></div>
        <span class="ms-2">Updating…</span>
      </div>
    </div>
  </div>
</div>

<script>
  window.addEventListener('toast', e => {
    const { type, message } = e.detail || {};
    console.log(`[${type}] ${message}`);
  });
</script>
