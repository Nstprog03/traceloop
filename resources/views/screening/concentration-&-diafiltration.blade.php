@extends('layouts.app')

@section('content')
<div class="max-w-screen-lg mx-auto">
  <h2 class="text-xl font-bold mb-6">Concentration & Diafiltration</h2>

  {!! Form::open([
      'id'     => 'stageForm',
      'url'    => url("/stage/{$batch->id}/concentration-&-diafiltration/store"),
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

      {{-- Initial Volume (mL) --}}
      <div class="col-md-2 mb-4">
        {{ Form::label('initial_volume_ml', 'Initial Volume (mL):', ['class' => 'form-label required']) }}
        {{ Form::number('initial_volume_ml', old('initial_volume_ml', $row->initial_volume_ml ?? ''), [
              'class' => 'form-control',
              'required',
              'step' => '0.1',
              'placeholder' => 'mL'
        ]) }}
      </div>

      {{-- Final Volume (mL) --}}
      <div class="col-md-2 mb-4">
        {{ Form::label('final_volume_ml', 'Final Volume (mL):', ['class' => 'form-label required']) }}
        {{ Form::number('final_volume_ml', old('final_volume_ml', $row->final_volume_ml ?? ''), [
              'class' => 'form-control',
              'required',
              'step' => '0.1',
              'placeholder' => 'mL'
        ]) }}
      </div>

      {{-- Membrane Pressure (bar) --}}
      <div class="col-md-2 mb-4">
        {{ Form::label('membrane_pressure_bar', 'Membrane Pressure (bar):', ['class' => 'form-label required']) }}
        {{ Form::number('membrane_pressure_bar', old('membrane_pressure_bar', $row->membrane_pressure_bar ?? ''), [
              'class' => 'form-control',
              'required',
              'step' => '0.1',
              'placeholder' => 'bar'
        ]) }}
      </div>

      {{-- Process Duration (min) --}}
      <div class="col-md-2 mb-4">
        {{ Form::label('process_duration_min', 'Process Duration (min):', ['class' => 'form-label required']) }}
        {{ Form::number('process_duration_min', old('process_duration_min', $row->process_duration_min ?? ''), [
              'class' => 'form-control',
              'required',
              'step' => '1',
              'placeholder' => 'minutes'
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
                                            'stage' => 'concentration-&-diafiltration']) }}"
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

  @include('partials.stage-ajax', [
      'batchId'   => $batch->id,
      'stageSlug' => 'concentration-&-diafiltration',
      'formId'    => 'stageForm'
  ])
</div>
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
@endsection
