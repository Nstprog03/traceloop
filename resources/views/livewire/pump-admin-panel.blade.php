<div>
    <div class="container py-4" wire:loading.class="opacity-25 pointer-events-none">
        {{-- Flash messages --}}
        @foreach (['cfg_saved','frames_saved','test_sent'] as $m)
            @if (session()->has($m))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session($m) }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        @endforeach

        {{-- Connection Card --}}
        <div class="card mb-4 shadow-sm">
            <div class="card-header fw-bold">Ingest Connection</div>
            <div class="card-body row g-3">
                <div class="col-md-6">
                    <label class="form-label">Lantronix IP</label>
                    <input type="text" class="form-control" wire:model.defer="host">
                    @error('host') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-2">
                    <label class="form-label">Port</label>
                    <input type="number" class="form-control" wire:model.defer="port">
                    @error('port') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Site ID</label>
                    <input type="text" class="form-control" wire:model.defer="site">
                    @error('site') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Firmware</label>
                    <input type="text" class="form-control" wire:model.defer="firmware">
                    @error('firmware') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <button class="btn btn-primary" wire:click="saveConfig" wire:loading.attr="disabled">
                        Save Connection
                    </button>
                </div>
            </div>
        </div>

        {{-- Mock Frames Card --}}
        <div class="card shadow-sm">
            <div class="card-header fw-bold">Mock Frames</div>
            <div class="card-body">
                @foreach ($frames as $idx => $frame)
                    <div class="input-group mb-2" wire:key="frame-row-{{ $idx }}">
                        <input type="text" class="form-control font-monospace" wire:model.defer="frames.{{ $idx }}">
                        <button class="btn btn-outline-secondary" wire:click="sendTest({{ $idx }})" title="Send test">
                            <i class="bi bi-play"></i>
                        </button>
                        <button class="btn btn-outline-danger" wire:click="removeFrame({{ $idx }})" title="Remove">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                @endforeach
                <button class="btn btn-outline-success mb-3" wire:click="addFrame">
                    <i class="bi bi-plus"></i> Add Frame
                </button>
                <br>
                <button class="btn btn-primary" wire:click="saveFrames" wire:loading.attr="disabled">
                    Save Frames
                </button>
            </div>
        </div>
        
        <div class="card mt-4 shadow-sm">
            <div class="card-header fw-bold d-flex justify-content-between align-items-center">
                <span>Live Feed</span>
                <span class="text-muted small">Received: <span id="rxCount">0</span></span>
            </div>

            <div class="card-body" wire:ignore>
                <canvas id="rxChart" height="90"></canvas>
                <hr>

                <div class="small text-muted mb-2">Latest frames (most recent first)</div>
                <div id="rxFeed" class="list-group" style="max-height: 260px; overflow:auto;">
                <div class="text-muted">No frames received yet.</div>
                </div>
            </div>
        </div>
    </div>
</div>
@once
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('livewire:load', () => {
  const sseUrl = @json(url('/api/ingest/frame-stream')); // <-- make sure this is correct
  const feedEl  = document.getElementById('rxFeed');
  const countEl = document.getElementById('rxCount');
  const ctx     = document.getElementById('rxChart');

  if (!feedEl || !countEl || !ctx) return;

  // ---- Chart setup (cumulative received count)
  const labels = [];
  const series = [];
  let total = 0;

  const chart = new Chart(ctx, {
    type: 'line',
    data: {
      labels,
      datasets: [{ label: 'Frames received', data: series, tension: 0.25 }]
    },
    options: {
      animation: false,
      responsive: true,
      scales: { x: { display: false }, y: { beginAtZero: true } }
    }
  });

  // ---- Feed helpers
  const MAX_FEED = 50;
  function addToFeed(frame) {
    // remove "No frames..." placeholder
    if (feedEl.children.length === 1 && feedEl.firstElementChild?.classList.contains('text-muted')) {
      feedEl.innerHTML = '';
    }

    const item = document.createElement('div');
    item.className = 'list-group-item font-monospace';
    item.textContent = frame;

    feedEl.prepend(item);

    while (feedEl.children.length > MAX_FEED) {
      feedEl.removeChild(feedEl.lastElementChild);
    }
  }

  // ---- SSE
  console.log('Starting SSE:', sseUrl);
  const es = new EventSource(sseUrl);

  es.onopen = () => console.log('SSE opened');

  es.onmessage = (msg) => {
    const frame = (msg.data || '').trim();
    if (!frame) return;

    // 1) update feed
    addToFeed(frame);

    // 2) update counter
    total += 1;
    countEl.textContent = String(total);

    // 3) update chart
    const now = new Date();
    labels.push(now.toLocaleTimeString());
    series.push(total);

    if (labels.length > 60) { labels.shift(); series.shift(); }
    chart.update();
  };

  es.onerror = (err) => {
    console.log('SSE error (readyState=' + es.readyState + ')', err);
  };
});
</script>
@endonce