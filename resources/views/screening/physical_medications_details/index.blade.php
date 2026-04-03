@extends('layouts.app')
@section('title')
    {{__('messages.screening.show_medications')}}
@endsection
@section('content')
    <div class="container-fluid">
        @include('flash::message')
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>{{ __('messages.screening.show_medications') }}</h1>
        </div>
        
        {{ Form::open(['route' => ['physical.updateMedicationStatus', $visitId], 'files' => false]) }}
        @csrf
            {{ Form::hidden('status', null, ['id' => 'status-input']) }}
        <div class="d-flex flex-column">
            <livewire:physical-medications-table :visit-id="$visitId" />
        </div>
        {{ Form::close() }}
    </div>
@endsection
@push('js-scripts')
    <script>
        function setMedicationStatus(status) {
            document.getElementById('status-input').value = status;
        }
    </script>
@endpush