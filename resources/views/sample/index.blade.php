@extends('layouts.app')
@section('title')
    {{__('messages.donors')}}
@endsection
@section('content')
    <div class="container-fluid">
        @include('flash::message')
        <div class="d-flex flex-column">
            <livewire:collections-table/>            
        </div>
    </div>
    @include('screening.scan-sample-modal')
@endsection
@push('js-scripts')
    <script src="{{ asset('js/clinic_admin_scan_sample.js') }}"></script>

    <script>
        $('.btn.btn-flex.btn-light-primary.fw-bolder').click(function(){
            $(this).parent().parent().find('ul.dropdown-menu').fadeToggle();
        });
    </script>
@endpush