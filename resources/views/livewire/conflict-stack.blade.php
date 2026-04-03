<div class="p-2 bg-light border">
    <label class="mb-1 font-weight-bold">Risk cut-off {{ number_format($riskCutoff, 2) }}</label>
    <input type="range"
           wire:model.lazy="riskCutoff"
           min="0" max="1" step="0.01" style="width:100%">

    <div class="d-flex justify-content-around text-center my-3">
        @foreach ($triangles as $label => $count)
            <div>
                <div class="triangle-up mx-auto"></div>
                <div class="mt-1">
                    <span class="h4">{{ $count }}</span><br>
                    <small>{{ $label }}</small>
                </div>
            </div>
        @endforeach
    </div>

    @env('local')
        <pre class="small text-muted">debug: {{ json_encode($debugDump, JSON_PRETTY_PRINT) }}</pre>
    @endenv
</div>

{{-- simple CSS triangle --}}
<style>
.triangle-up {
    width: 0;
    height: 0;
    border-left: 30px solid transparent;
    border-right: 30px solid transparent;
    border-bottom: 50px solid #6c757d;
}
</style>
