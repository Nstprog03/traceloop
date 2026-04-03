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
            <th colspan="4" ><h2 style="margin-top: 10px">Collection Worksheet</h2></th>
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
                <td colspan="4"></td>
            </tr>
            <tr>
                <td>Alias ID</td>
                <td style="width: 500px;">1</td>
                <td>Date/Time</td>
                <td>User</td>
            </tr>
            <tr>
                <td>Phlebotomist ID</td>
                <td>2</td>
                <!-- <td style="width: 300px;"></td> -->
                <td>Date/Time</td>
                <td>User</td>
            </tr>
            <tr>
                <td>Phlebotomist Name</td>
                <td>3</td>
                <!-- <td style="width: 300px;"></td> -->
                <td>Date/Time</td>
                <td>User</td>
            </tr>
            <tr>
                <td>Arm Used</td>
                <td>4</td>
                <!-- <td style="width: 300px;"></td> -->
                <td>Date/Time</td>
                <td>User</td>
            </tr>
            <tr>
                <td>Start Time</td>
                <td>5</td>
                <!-- <td style="width: 300px;"></td> -->
                <td>Date/Time</td>
                <td>User</td>
            </tr>
            <tr>
                <td>Stop Time</td>
                <td>6</td>
                <!-- <td style="width: 300px;"></td> -->
                <td>Date/Time</td>
                <td>User</td>
            </tr>
            <tr>
                <td>Programmed Volume</td>
                <td>7</td>
                <!-- <td style="width: 300px;"></td> -->
                <td>Date/Time</td>
                <td>User</td>
            </tr>
            <tr>
                <td>Collected Volume</td>
                <td>8</td>
                <!-- <td style="width: 300px;"></td> -->
                <td>Date/Time</td>
                <td>User</td>
            </tr>
            <tr>
                <td>Actual Volume</td>
                <td>9</td>
                <!-- <td style="width: 300px;"></td> -->
                <td>Date/Time</td>
                <td>User</td>
            </tr>
            <tr>
                <td>Samples Collected</td>
                <td>10</td>
                <!-- <td style="width: 300px;"></td> -->
                <td>Date/Time</td>
                <td>User</td>
            </tr>
            <tr>
                <td colspan="4" style="text-align: center !important;">Soft Goods Used</td>
            </tr>
            <tr>
                <td>Supply</td>
                <td>Lot Number</td>
                <!-- <td style="width: 300px;"></td> -->
                <td colspan="2">Quantity</td>
                <!-- <td>User</td> -->
            </tr>
            <tr>
                <td>Bottle</td>
                <td >11</td>
                <!-- <td style="width: 300px;"></td> -->
                <td colspan="2"></td>
            </tr>
            <tr>
                <td>Kit</td>
                <td >12</td>
                <!-- <td style="width: 300px;"></td> -->
                <td colspan="2"></td>
            </tr>
            <tr>
                <td>Ac</td>
                <td >13</td>
                <!-- <td style="width: 300px;"></td> -->
                <td colspan="2"></td>
            </tr>
            <tr>
                <td>Saline</td>
                <td >14</td>
                <!-- <td style="width: 300px;"></td> -->
                <td colspan="2"></td>
            </tr>
            <tr>
                <td>17G Needle</td>
                <td >15</td>
                <!-- <td style="width: 300px;"></td> -->
                <td colspan="2"></td>
            </tr>
            <tr>
                <td colspan="5" style="text-align: center !important;">Collection Exceptions</td>
            </tr>
            <!-- <tr>
                <td>Blood diastolic</td>
                <td colspan="4">{{ $medicalScreeningData->blood_diastolic }}</td>
            </tr> -->
            <tr>
                <!-- <td>Temp</td> -->
                <td >Type of Collection Event</td>
                <td style="width: 500px;">TraceLoop Collection Exception</td>
                <td>Note</td>
                <td>Date/Time        User</td>
            </tr>
            <tr>
                <td>16</td>
                <td >17</td>
                <!-- <td style="width: 300px;"></td> -->
                <td>18</td>
                <td>User</td>
            </tr>
            <!-- Add more rows for other fields as needed -->
        </tbody>
    @else
        <p>No screening data available for this visitor.</p>
    @endif
</table>
@endsection