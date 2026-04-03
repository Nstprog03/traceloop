@extends('layouts.app')
@section('title')
    Shipments
@endsection

@push('css-style')
<style>
    table,
    td,
    th {
        border: 1px solid gainsboro;
        padding: 2px 7px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background-color: #fff;

    }

    .tabs-container {
        padding-left: 20px;
        border-radius: 5px;
        width: 100%;
        float: left;
        margin-bottom: 10px;
    }

    .tab {
        cursor: pointer;
        padding: 10px 15px;
        background-color: #fff;
        margin-right: 0px;
        border-right: 1px solid gainsboro;
        width: auto;
        float: left;
        border-bottom: 1px solid gainsboro;
    }

    .tab.active {
        background-color: #515acc;
        color: #fff;
        border-top-left-radius: 0.313rem;
        /* border-top-right-radius: 0.313rem; */
        width: auto;
        float: left;
    }

    .tabs-container .tab:last-child {
        border-top-right-radius: 0.313rem;
    }

    .tab-content {
        display: none;
        padding: 0px 20px;

        border-top: none;
        border-radius: 0 0 5px 5px;
    }

    .d-flex.flex-column-fluid {
        display: unset !important;
    }

    .tab-content.active {
        display: block;
    }
</style>
@endpush

@section('content')
<table>
    <thead>
    <tr>
        <th colspan="4">
            <h2 style="margin-top: 10px">Shipment Logs</h2>
        </th>
    </tr>
    </thead>
    @foreach($getLog as $logs)
        <tbody>
            <tr>
                <td style="width: 25%">Shipment type</td>
                <td style="width: 25%">{{ $logs->shipment_type}}</td>
            </tr>
            <tr>
                <td style="width: 25%">Shipment number</td>
                <td style="width: 25%">{{ $logs->shipment_number}}</td>
            </tr>
            <tr>
                <td style="width: 25%">Shipment date</td>
                <td style="width: 25%">{{ $logs->shipment_date}}</td>
            </tr>
        </tbody>
    @endforeach
</table>
@endsection