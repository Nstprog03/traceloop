@extends('layouts.app')

@section('content')
<div class="max-w-screen-xl mx-auto p-4">
  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <h2 class="text-xl font-bold mb-4">Viral Inactivation</h2>
    <div class="row" id="alias-id-section" >
        <div class="max-w-screen-lg mx-auto">

  {!! Form::open([
      'id'     => 'stageForm',
      'url'    => url("/stage/{$batch->id}/viral-inactivation/store"),
      'method' => 'POST'
  ]) !!}

    {!! Form::hidden('batch_id', $batch->id) !!}

    <div class="row g-4">

      {{-- Batch ID (display‑only) --}}
      <div class="col-md-2 mb-4">
        {{ Form::label(null, 'Batch ID:', ['class' => 'form-label']) }}
        {{ Form::text(null, $batch->betch_id, [
              'class' => 'form-control bg-gray-200',
              'readonly'
        ]) }}
      </div>

      {{-- pH --}}
      <div class="col-md-2 mb-4">
        {{ Form::label('ph', 'pH:', ['class' => 'form-label required']) }}
        {{ Form::number('ph', old('ph', $row->ph ?? ''), [
              'class' => 'form-control',
              'required',
              'step'  => '0.01',
              'placeholder' => 'pH'
        ]) }}
      </div>

      {{-- Temperature --}}
      <div class="col-md-2 mb-4">
        {{ Form::label('temperature', 'Temperature:', ['class' => 'form-label required']) }}
        {{ Form::number('temperature', old('temperature', $row->temperature ?? ''), [
              'class' => 'form-control',
              'required',
              'step'  => '0.1',
              'placeholder' => '°C'
        ]) }}
      </div>

      {{-- Duration --}}
      <div class="col-md-2 mb-4">
        {{ Form::label('duration_min', 'Duration (min):', ['class' => 'form-label required']) }}
        {{ Form::number('duration_min', old('duration_min', $row->duration_min ?? ''), [
              'class' => 'form-control',
              'required',
              'step'  => '1',
              'placeholder' => 'minutes'
        ]) }}
      </div>

      {{-- Yield Value --}}
      <div class="col-md-2 mb-4">
        {{ Form::label('yield_value', 'Yield Value:', ['class' => 'form-label required']) }}
        {{ Form::number('yield_value', old('yield_value', $row->yield_value ?? ''), [
              'class' => 'form-control',
              'required',
              'step'  => '0.1',
              'placeholder' => 'Yield %'
        ]) }}
      </div>

      {{-- Start Time --}}
      <div class="col-md-2 mb-4">
        {{ Form::label('start_time', 'Start Time:', ['class' => 'form-label required']) }}
        {{ Form::datetimeLocal('start_time', old('start_time', optional($row->start_time)->format('Y-m-d\TH:i')), [
              'class' => 'form-control',
              'required'
        ]) }}
      </div>

      {{-- End Time --}}
      <div class="col-md-2 mb-4">
       {{ Form::label('end_time','End Time'.':' ,['class' => 'form-label']) }}
    {{ Form::datetimeLocal('end_time', old('end_time', optional($row->end_time)->format('Y-m-d\TH:i') ?? ''), [
        'class'     => 'form-control bg-gray-200',
        'readonly', 'disabled'
    ]) }}
      </div>

    </div>

    <div class="mt-4">
       @php
            $notStarted = is_null($row->start_time);

                @endphp
                @if($notStarted)
                <button type="button"
                        id="btn_start"
                        data-url="{{ route('stage.start',
                                        ['batch' => $batch->id,
                                            'stage' => 'viral-inactivation']) }}"
                        class="btn btn-success me-2">
                    Start Stage
                </button>
                @endif

                {{-- ②  Save – shown ONLY after start_time exists --}}
                @unless($notStarted)
                    {{ Form::submit(__('messages.common.save'),
                        ['class' => 'btn btn-primary me-2', 'id' => 'btn_submit']) }}
                @endunless
      <a href="{{ route('queue.index') }}" class="btn btn-secondary">
        {{ __('messages.common.discard') }}
      </a>
    </div>

  {!! Form::close() !!}

  {{-- Optional AJAX helper --}}
  @include('partials.stage-ajax', [
      'batchId'   => $batch->id,
      'stageSlug' => 'viral-inactivation',
      'formId'    => 'stageForm'
  ])
</div>
  </div>
</br>

  <!-- Time-range buttons -->
  <div class="flex gap-2 mb-4">
    @foreach ([10=>'10 min',30=>'30 min',60=>'1 hr',120=>'2 hr', 360 => '6 hr', 1440 => '24 hr'] as $m=>$lbl)
      <button onclick="loadChart({{ $m }})"
              class="{{ $m }}-time px-3 py-1 time-label bg-gray-200 border rounded"
              data-min="{{ $m }}">{{ $lbl }}</button>
    @endforeach
  </div>

  <div class="w-full overflow-x-auto"><div style="min-width:1400px">
      <canvas id="s3Chart" height="400"></canvas>
  </div></div>

  <div style="width:88%"><canvas id="doseMap" height="150"></canvas>
  <div id="heatmapLegend" style="display: flex; align-items: center; margin-top: 8px;"></div>
</div>
  <!-- <ul id="laneLegend" class="flex flex-wrap text-xs mt-1"> -->
    <!-- JS will fill this -->
  <!-- </ul> -->
  <!-- Nav buttons -->
  <div class="flex justify-between my-4">
    <button onclick="loadChart(null,'previous')" class="px-3 py-1 border rounded">← Previous</button>
    <button onclick="loadChart(null,'next')"     class="px-3 py-1 border rounded">Next →</button>
  </div>


</div>

{{-- ─── libs ────────────────────────────────────────────────────────── --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-annotation@latest"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-zoom@latest"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-chart-matrix@latest"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns"></script>
<script>
   Chart.register(
    window['chartjs-chart-matrix'],      // matrix element
    window['chartjs-plugin-annotation'], // annotations
    window['chartjs-plugin-zoom']        // zoom & pan
  );
</script>
<script>
document.addEventListener('DOMContentLoaded', ()=>{
  const btn = document.getElementById('btn_start');
  if (!btn) return;
  btn.addEventListener('click', async ()=>{
    btn.disabled = true;
    const token  = document.querySelector('meta[name="csrf-token"]').content;
    await fetch(btn.dataset.url, {method:'POST', headers:{'X-CSRF-TOKEN':token}});
    location.reload();          // reload to reveal full form
  });
});
</script>

{{-- ─── heat-map & trend JS ─────────────────────────────────────────── --}}
@include('partials.s3-heatmap-script')
@endsection
