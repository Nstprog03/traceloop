@extends('layouts.app')
@section('title')
    {{__('messages.staffs')}}
@endsection

@push('css-style')
<style>
    table, td, th {
        border: 1px solid gainsboro;
        padding: 2px 7px;
    }
    table {
        width: 100%;
        border-collapse: collapse ;
        margin: 20px 35px 0px 35px;
    }
</style>
@endpush

@section('content')
<table >
    <thead>
        <tr>
            <th colspan="4" ><h2 style="margin-top: 10px">Unit Inventory Information</h2></th>
        </tr>
    </thead>
    @if($medicalScreeningData)
        <tbody>
            <tr>
                <td style="width: 300px">Donor</td>
                <td colspan="4"></td>
            </tr>
            <tr>
                <td>Donor Name</td>
                <td colspan="4">{{ $medicalScreeningData->first_name }} {{ $medicalScreeningData->last_name }}</td>
            </tr>
            <tr>
                <td>Visit Date</td>
                <td colspan="4">{{ $visitId }}</td>
            </tr>
            <tr>
                <td>Visit Id</td>
                <td colspan="4">{{ $medicalScreeningData->station }}</td>
            </tr>
            <tr>
                <td>UCN#</td>
                <td colspan="3">{{ $medicalScreeningData->ucn }}</td>
            </tr>
            <tr>
                <td>Case Number</td>
                <td colspan="3">2</td>
            </tr>
            <tr>
                <td>Collection Date</td>
                <td colspan="3">3</td>
            </tr>
            <tr>
                <td>Total Volume</td>
                <td colspan="3">4</td>
            </tr>
            <tr>
                <td>Unit Status</td>
                <td style="width: 500px">5</td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>Test Status</td>
                <td style="width: 500px"></td>
                <td>On-Test</td>
                <td>Received</td>
            </tr>
            <tr>
                <td>Hazardous Status</td>
                <td style="width: 500px">6</td>
                <td>H</td>
                <td></td>
            </tr>
            <tr>
                <td>Release Status</td>
                <td style="width: 500px">Unreleasable</td>
                <td>Pending Prior Unit</td>
                <td></td>
            </tr>
            <tr>
                <td>Shipment Number</td>
                <td style="width: 500px">8</td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>Holds</td>
                <td style="width: 500px">Management Hold, QA Hold, System Hold</td>
                <td>Add Hold</td>
                <td>Remove Hold</td>
            </tr>
            <tr>
                <td>Processed By</td>
                <td style="width: 500px">10</td>
                <td>Date/Time</td>
                <td>User</td>
            </tr>
            <tr>
                <td colspan="4" style="text-align:center">Historical Log</td>
            </tr>
            <tr>
                <td>Unit Created</td>
                <td style="width: 500px">UCN</td>
                <td>Date/Time</td>
                <td>User</td>
            </tr>
            <tr>
                <td>Added to Case</td>
                <td style="width: 500px">Case Number</td>
                <td>Date/Time</td>
                <td>User</td>
            </tr>
            <tr>
                <td>Removed from Case</td>
                <td style="width: 500px">Case Number</td>
                <td>Date/Time</td>
                <td>User</td>
            </tr>
            <tr>
                <td>Test Results Received</td>
                <td style="width: 500px">Test Codes Received (does not display results)</td>
                <td>Date/Time</td>
                <td>Qualtex</td>
            </tr>
            <tr>
                <td>Unit added to Shipment</td>
                <td style="width: 500px">Shipment Number</td>
                <td>Date/Time</td>
                <td>User</td>
            </tr>
            <tr>
                <td>Hold applied to Unit</td>
                <td style="width: 500px">Type of Hold</td>
                <td>Date/Time</td>
                <td>User</td>
            </tr>
            <tr>
                <td>Hazardous Status Updated</td>
                <td style="width: 500px"></td>
                <td>Date/Time</td>
                <td>Qualtex</td>
            </tr>
            <tr>
                <td>Unit Status</td>
                <td style="width: 500px">Applicant to Qualified</td>
                <td>Date/Time</td>
                <td>System</td>
            </tr>
            <tr>
                <td>Release Status</td>
                <td style="width: 500px">Unit has updated to Releasable</td>
                <td>Date/Time</td>
                <td>System</td>
            </tr>
        </tbody>
    @else
        <p>No screening data available for this visitor.</p>
    @endif
</table>
@endsection