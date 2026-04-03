@extends('layouts.app')

@section('content')
<div class="max-w-screen-lg mx-auto">
  <h2 class="text-xl font-bold mb-6">Fill Finish & Packaging</h2>

  {!! Form::open([
      'id'     => 'stageForm',
      'url'    => url("/stage/{$batch->id}/fill-finish-&-packaging/store"),
      'method' => 'POST'
  ]) !!}

    {!! Form::hidden('batch_id', $batch->id) !!}

    <div class="row g-4">

      {{-- Batch ID (display only) --}}
      <div class="col-md-2">
        {{ Form::label(null, 'Batch ID:', ['class' => 'form-label']) }}
        {{ Form::text(null, $batch->betch_id, [
              'class' => 'form-control bg-gray-200',
              'readonly'
        ]) }}
      </div>

      {{-- Fill Volume --}}
      <div class="col-md-2">
        {{ Form::label('fill_volume_ml', 'Fill Volume (mL):', ['class' => 'form-label required']) }}
        {{ Form::number('fill_volume_ml', old('fill_volume_ml', $row->fill_volume_ml ?? ''), [
              'class'       => 'form-control',
              'required',
              'step'        => '0.1',
              'placeholder' => 'mL'
        ]) }}
      </div>

      {{-- Vial Count --}}
      <div class="col-md-2">
        {{ Form::label('vial_count', 'Vial Count:', ['class' => 'form-label required']) }}
        {{ Form::number('vial_count', old('vial_count', $row->vial_count ?? ''), [
              'class'       => 'form-control',
              'required',
              'step'        => '1',
              'placeholder' => 'Count'
        ]) }}
      </div>

      {{-- Packaging Status --}}
      <div class="col-md-2">
        {{ Form::label('packaging_status', 'Packaging Status:', ['class' => 'form-label required']) }}
        {{ Form::text('packaging_status', old('packaging_status', $row->packaging_status ?? ''), [
              'class'       => 'form-control',
              'required',
              'placeholder' => 'e.g. Completed'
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
                                            'stage' => 'fill-finish-&-packaging']) }}"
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
      'stageSlug' => 'fill-finish-&-packaging',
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
