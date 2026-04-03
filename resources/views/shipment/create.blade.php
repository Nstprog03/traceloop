@extends('layouts.app')
@section('title')
    {{__('messages.shipments')}}
@endsection
@section('content')
    <div class="container-fluid px-2 px-md-4" xmlns:wire="http://www.w3.org/1999/xhtml">
        <div class="card card-body mx-3 mx-md-4">
            <div class="d-flex justify-content-between align-items-end mb-5">
                <h1>Shipment information</h1>
                <a class="btn btn-outline-primary float-end"
                   href="{{ route('shipment.shipmentList') }}">{{ __('messages.common.back') }}</a>
            </div>
            <div class="card card-plain h-100">
                <div class="card-body p-3">

                    <form action="{{route('shipment.store')}}" method="POST">
                    @csrf
                        <div class="row">
                            <div class="mb-3 col-md-3">
                                <label for="shipment_type" class="ms-0 required">Shipment Type</label>
                                <select wire:model.lazy="shipment_type" class="form-control border border-2 p-2" name="shipment_type" id="shipment_type">
                                        <option value="Waste">Waste</option>
                                        <option value="NSP">NSP</option>
                                        <option value="Non-Injectable">Non-Injectable</option>
                                        <option value="Orphans">Orphans</option>
                                </select>
                            </div>

                            <div class="mb-3 col-md-3">
                                <label for="destination" class="ms-0 required">Destination</label>
                                <select wire:model.lazy="destination" class="form-control border border-2 p-2" name="destination" id="destination">
                                        <option value="Stericycle">Stericycle</option>
                                        <option value="BPL">BPL</option>
                                </select>
                            </div>

                            <div class="mb-3 col-md-3">
                                <label class="ms-0 required">Tagret Ship Date (DD/MM/YYYY)</label>
                                <input wire:model.lazy="tagret_ship_date" type="date" name="tagret_ship_date" class="form-control border border-2 p-2" required>
                            </div>

                            <div class="mb-3 col-md-3">
                                <label for="carrier" class="ms-0 required">Carrier</label>
                                <select wire:model.lazy="carrier" name="carrier" class="form-control border border-2 p-2" id="carrier">
                                        <option value="Stericycle">Stericycle</option>
                                        <option value="BPL">BPL</option>
                                </select>
                            </div>

                            <div class="mb-3 col-md-3">
                                <label class="form-label">BOL Number</label>
                                <input wire:model.lazy="bol_number" name="bol_number" type="text" class="form-control border border-2 p-2">
                            </div>

                            <div class="mb-3 col-md-3">
                                <label class="form-label">Packed case</label>
                                <select wire:model.lazy="packed_case" name="packed_case[]" data-control="select2" data-select2-id="packedcase" class="form-control io-select2 border border-2 p-2" multiple id="packed_case" data-placeholder="Select cases">
                                    @foreach($fetchpacked_case as $cases)
                                        <option value="{{$cases->id}}">{{$cases->ucn}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('js-scripts')
    <script>



    </script>
@endpush