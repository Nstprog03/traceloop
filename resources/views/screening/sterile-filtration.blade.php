@extends('layouts.app')

@section('content')
<div class="max-w-screen-lg mx-auto">
  <h2 class="text-xl font-bold mb-6">Sterile Filtration</h2>

  {!! Form::open([
      'id'     => 'stageForm',
      'url'    => url("/stage/{$batch->id}/sterile-filtration/store"),
      'method' => 'POST'
  ]) !!}

    {!! Form::hidden('batch_id', $batch->id) !!}

    <div class="row g-4">

      {{-- Batch ID (display-only) --}}
      <div class="col-md-2">
        {{ Form::label(null, 'Batch ID:', ['class' => 'form-label']) }}
        {{ Form::text(null, $batch->betch_id, [
              'class' => 'form-control bg-gray-200',
              'readonly'
        ]) }}
      </div>

      {{-- Filter Integrity --}}
      <div class="col-md-2">
        {{ Form::label('filter_integrity', 'Filter Integrity:', ['class' => 'form-label required']) }}
        {{ Form::text('filter_integrity', old('filter_integrity', $row->filter_integrity ?? ''), [
              'class'       => 'form-control',
              'required',
              'placeholder' => 'Filter Integrity'
        ]) }}
      </div>

      {{-- Endotoxin Level --}}
      <div class="col-md-2">
        {{ Form::label('endotoxin_level', 'Endotoxin Level:', ['class' => 'form-label required']) }}
        {{ Form::number('endotoxin_level', old('endotoxin_level', $row->endotoxin_level ?? ''), [
              'class'       => 'form-control',
              'required',
              'step'        => '0.001',
              'placeholder' => 'EU/mL'
        ]) }}
      </div>

      {{-- Filtration Duration --}}
      <div class="col-md-2">
        {{ Form::label('filtration_duration_min', 'Filtration Duration (min):', ['class' => 'form-label required']) }}
        {{ Form::number('filtration_duration_min', old('filtration_duration_min', $row->filtration_duration_min ?? ''), [
              'class'       => 'form-control',
              'required',
              'step'        => '1',
              'placeholder' => 'Minutes'
        ]) }}
      </div>

      {{-- Start Time --}}
      <div class="col-md-2">
        {{ Form::label('start_time', 'Start Time:', ['class' => 'form-label required']) }}
        {{ Form::datetimeLocal('start_time', old('start_time', optional($row->start_time)->format('Y-m-d\TH:i')), [
              'class' => 'form-control',
              'required'
        ]) }}
      </div>

      {{-- End Time --}}
      <div class="col-md-2">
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
                                            'stage' => 'sterile-filtration']) }}"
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
      'stageSlug' => 'sterile-filtration',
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
