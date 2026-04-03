@extends('layouts.app')
@section('title')
    {{__('messages.whitelist_ip.whitelist_ip')}}
@endsection
@section('content')
    <div class="container-fluid">
        @include('flash::message')
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>{{ __('messages.whitelist_ip.whitelist_ip') }}</h1>
        </div>
        <div class="d-flex flex-column">
            <livewire:whitelisted-ip-table/>
        </div>
    </div>
@endsection
@push('js-scripts')
    <script src="{{ asset('js/clinic_admin_whitelisted_ip.js') }}"></script>
@endpush