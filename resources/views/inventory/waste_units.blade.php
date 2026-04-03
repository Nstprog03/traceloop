@extends('layouts.app')
@section('title')
    Waste units
@endsection
@push('css-style')
    <style>
        .sort {
            color: #6a757d !important;
        }
    </style>
@endpush
@section('content')
    <div class="container-fluid">
        @include('flash::message')
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>Waste units</h1>
        </div>
        <div class="d-flex flex-column">
            <livewire:waste-units-table/>
        </div>
    </div>
@endsection