@extends('layouts.app')
@section('title')
    {{__('messages.shipments')}}
@endsection
@section('content')
    <div class="container-fluid">
        <div class="d-flex flex-column">
            <livewire:shipment-logs/>
        </div>
    </div>

@endsection