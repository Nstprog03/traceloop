@extends('layouts.app')

@section('content')
<div class="max-w-screen-lg mx-auto">
  <h2 class="text-xl font-bold mb-6">Plasma Thawing & Pre‑treatment</h2>

      {{-- ------- STAGE FORM ------- --}}
      {!! Form::open([
          'id'     => 'stageForm',
          'url'    => url("/stage/{$batch->id}/plasma-thawing-&-pre-treatment/store"),
          'method' => 'POST'
      ]) !!}

      {{-- CSRF token added automatically by Form::open --}}
      {!! Form::hidden('batch_id', $batch->id) !!}

      <div class="row g-4">

        {{-- Batch Id (display‑only) --}}
        <div class="col-md-2">
          {{ Form::label(null, 'Batch ID:', ['class' => 'form-label']) }}
          {{ Form::text(null, $batch->betch_id, [
                'class' => 'form-control bg-gray-200',
                'readonly'
          ]) }}
        </div>

        {{-- Thaw Duration (minutes) --}}
      <div class="col-md-2">
        {{ Form::label('thaw_duration_min', 'Thaw Duration (min):', ['class' => 'form-label required']) }}
        {{ Form::number('thaw_duration_min', old('thaw_duration_min', $row->thaw_duration_min ?? ''), [
              'class'       => 'form-control',
              'required',
              'step'        => '1',
              'placeholder' => 'minutes'
        ]) }}
      </div>

      {{-- Post-thaw Volume (mL) --}}
      <div class="col-md-2">
        {{ Form::label('post_thaw_volume_ml', 'Post-thaw Volume (mL):', ['class' => 'form-label required']) }}
        {{ Form::number('post_thaw_volume_ml', old('post_thaw_volume_ml', $row->post_thaw_volume_ml ?? ''), [
              'class'       => 'form-control',
              'required',
              'step'        => '0.1',
              'placeholder' => 'mL'
        ]) }}
      </div>

      {{-- Start Time --}}
      <div class="col-md-3">
        {{ Form::label('start_time', 'Start Time:', ['class' => 'form-label required']) }}
        {{ Form::datetimeLocal('start_time', old('start_time', optional($row->start_time)->format('Y-m-d\TH:i') ?? ''), [
              'class'       => 'form-control',
              'required'
        ]) }}
      </div>

      {{-- End Time --}}
      <div class="col-md-3">
        {{ Form::label('end_time','End Time'.':' ,['class' => 'form-label']) }}
    {{ Form::datetimeLocal('end_time', old('end_time', optional($row->end_time)->format('Y-m-d\TH:i') ?? ''), [
        'class'     => 'form-control bg-gray-200',
        'readonly', 'disabled'
    ]) }}
      </div>

      </div>

      <div class="mt-6">
        @php
            $notStarted = empty($row) || $row->start_time === null;
        @endphp
        @if($notStarted)
        <button type="button"
                id="btn_start"
                data-url="{{ route('stage.start',
                                   ['batch' => $batch->id,
                                    'stage' => 'plasma-thawing-&-pre-treatment']) }}"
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
{{-- AJAX helper (makes the form submit via fetch + CSRF) --}}
@include('partials.stage-ajax', [
    'batchId'  => $batch->id,
    'stageSlug'=> 'plasma-thawing-&-pre-treatment',
    'formId'   => 'stageForm'
])
