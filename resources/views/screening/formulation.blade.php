@extends('layouts.app')

@section('content')
<div class="max-w-screen-lg mx-auto">
  <h2 class="text-xl font-bold mb-6">Formulation</h2>

  {!! Form::open([
      'id'     => 'stageForm',
      'url'    => url("/stage/{$batch->id}/formulation/store"),
      'method' => 'POST'
  ]) !!}

    {!! Form::hidden('batch_id', $batch->id) !!}

    <div class="row g-4">

      {{-- Batch ID (display-only) --}}
      <div class="col-md-2 mb-4">
        {{ Form::label(null, 'Batch ID:', ['class' => 'form-label']) }}
        {{ Form::text(null, $batch->betch_id, [
              'class' => 'form-control bg-gray-200',
              'readonly'
        ]) }}
      </div>

      {{-- Formulation Details --}}
      <div class="col-md-2 mb-4">
        {{ Form::label('formulation_details', 'Formulation Details:', ['class' => 'form-label required']) }}
        {{ Form::text('formulation_details', old('formulation_details', $row->formulation_details ?? ''), [
              'class' => 'form-control',
              'required',
              'placeholder' => 'Details'
        ]) }}
      </div>

      {{-- Final Concentration --}}
      <div class="col-md-2 mb-4">
        {{ Form::label('final_concentration', 'Final Concentration:', ['class' => 'form-label required']) }}
        {{ Form::number('final_concentration', old('final_concentration', $row->final_concentration ?? ''), [
              'class' => 'form-control',
              'required',
              'step' => '0.1',
              'placeholder' => 'mg/mL'
        ]) }}
      </div>

      {{-- Stabilizers --}}
      <div class="col-md-2 mb-4">
        {{ Form::label('stabilizers', 'Stabilizers:', ['class' => 'form-label required']) }}
        {{ Form::text('stabilizers', old('stabilizers', $row->stabilizers ?? ''), [
              'class' => 'form-control',
              'required',
              'placeholder' => 'Stabilizers'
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
                                            'stage' => 'formulation']) }}"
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
      'stageSlug' => 'formulation',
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
