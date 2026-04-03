@extends('layouts.app') <!-- or your base layout -->

@section('content')
    <style>
        #sensor-log-table th:first-child,
        #sensor-log-table td:first-child {
            position: sticky;
            left: 0;
            background: white;
            z-index: 1;
            box-shadow: 2px 0 5px rgba(0,0,0,0.05);
        }
        .highlight {
                background-color: #ffeaa7 !important;
                transition: background-color 0.3s ease;
            }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-annotation@1.4.0/dist/chartjs-plugin-annotation.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns"></script>


<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <h2 class="text-xl font-bold mb-4">Chromatographic Fractionation</h2>
    <div class="row" id="alias-id-section">
        <div class="row">
            {!! Form::open([
                'id'     => 'stageForm',
                'url'    => url("/stage/{$batch->id}/chromatographic-fractionation/store"),  {{-- change stage slug accordingly --}}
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

            {{-- UV Reading --}}
            <div class="col-md-2 mb-4">
                {{ Form::label('uv_reading', 'UV Reading:', ['class' => 'form-label required']) }}
                {{ Form::number('uv_reading', old('uv_reading', $row->uv_reading ?? ''), [
                    'class' => 'form-control',
                    'required',
                    'step'  => '0.01',
                    'placeholder' => 'UV Reading'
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
                {{ Form::datetimeLocal('start_time', old('start_time', optional($row->start_time)->format('Y-m-d\TH:i') ?? ''), [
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
                                            'stage' => 'chromatographic-fractionation']) }}"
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
    </div>
        </br>
        @livewire('pf3-chart')
    </br>
</br>
    @livewire('dosing-settings-display')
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
@pushOnce('scripts')

@endpushOnce
{{-- Optional AJAX helper --}}
@include('partials.stage-ajax', [
    'batchId'   => $batch->id,
    'stageSlug' => 'chromatographic-fractionation', {{-- update based on stage --}}
    'formId'    => 'stageForm'
])