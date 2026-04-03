@extends('layouts.app')
@section('title')
    {{__('messages.shipments')}}
@endsection
@section('content')
    <div class="container-fluid">
        @include('flash::message')
        <div class="d-flex flex-column">
            <livewire:new-applicants-table/>
        </div>
    </div>

@endsection
@push('js-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
@endpush