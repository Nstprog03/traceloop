@extends('layouts.app')
@section('title')
    {{__('messages.shipment.edit_shipment')}}
@endsection
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>@yield('title')</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('shipment.shipmentList') }}">{{ __('messages.common.back') }}</a>
        </div>

        <div class="col-12">
            @include('layouts.errors')
        </div>
        <div class="card">
            <div class="card-body">
                {{ Form::open(['route' => ['shipment.update', $shipment->id], 'method' => 'post','files' => 'true','id' => 'editStaffForm']) }}
                @csrf
                {{ Form::hidden('is_edit', true,['id' => 'shipmentIsEdit']) }}
                    @include('shipment.fields')
                {{ Form::close() }}
            </div>
        </div>
    </div>
@endsection
