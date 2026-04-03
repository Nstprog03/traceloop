@extends('layouts.app')
@section('title')
    {{ __('messages.donor.add_sample_csv') }}
@endsection
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>{{ __('messages.inventory.inventory') }}</h1>
        </div>
        @include('flash::message')
        <div class="d-flex flex-column">
            <livewire:sample-inventory-table />
        </div>
    </div>
@endsection
