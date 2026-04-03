@extends('layouts.app')
@section('title')
{{__('messages.staffs')}}
@endsection

@php
    $metadata = array();
    if(isset($phlebotomyData->metadata)) {
        $metadata = json_decode($phlebotomyData->metadata, true);
    }

    $metadata_donor = array();
    if(isset($donorCollection->metadata)) {
        $metadata_donor = json_decode($donorCollection->metadata, true);
    }

    $metadata_medical = array();
    if(isset($medicalScreeningData->metadata)) {
        $metadata_medical = json_decode($medicalScreeningData->metadata, true);
    }
@endphp 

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
        background-color: #0076D6;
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
<div class="tabs-container">
    <div class="tab active" data-tab="tab1">Screening Result</div>
    <div class="tab" data-tab="tab2">Collection Worksheet</div>
    <div class="tab" data-tab="tab3">Unit Inventory</div>
</div>

<div class="tab-content active" id="tab1">
    <table>
        <thead>
            <tr>
                <th colspan="4">
                    <h2 style="margin-top: 10px">Screening Result</h2>
                </th>
            </tr>
        </thead>
        @foreach($station as $key => $value)
            @php
                $medicalScreeningstation = null;
                if ($medicalScreeningData && property_exists($medicalScreeningData, 'station')) {
                    $medicalScreeningstation = ($medicalScreeningData->station == $key) ? $value : '';
                }
            @endphp
        @endforeach

        @if($medicalScreeningData)
        <tbody>
            <tr>
                <td style="width: 25%">Donor</td>
                <td style="width: 25%">{{ $medicalScreeningData->uniqueDonorID}}</td>
                <td>{{ isset($metadata_medical['uniqueDonorID']) && isset($metadata_medical['uniqueDonorID']['updated_at']) ? date('m/d/Y H:i:s a', strtotime($metadata_medical['uniqueDonorID']['updated_at'])) : '' }}</td>
                <td>{{ isset($metadata_medical['uniqueDonorID']) && isset($metadata_medical['uniqueDonorID']['updated_name']) ? $metadata_medical['uniqueDonorID']['updated_name'] : '' }}</td>
            </tr>
            <tr>
                <td>Donor Name</td>
                <td>{{ $medicalScreeningData->first_name }} {{ $medicalScreeningData->last_name }}</td>
                <td>{{ isset($metadata_medical['first_name']) && isset($metadata_medical['first_name']['updated_at']) ? date('m/d/Y H:i:s a', strtotime($metadata_medical['first_name']['updated_at'])) : '' }}</td>
                <td>{{ isset($metadata_medical['first_name']) && isset($metadata_medical['first_name']['updated_name']) ? $metadata_medical['first_name']['updated_name'] : '' }}</td>
            </tr>
            <tr>
                <td>Visit Date</td>
                <td>{{ $medicalScreeningData->visit_datetime }}</td>
                <td>{{ isset($metadata_medical['visit_datetime']) && isset($metadata_medical['visit_datetime']['updated_at']) ? date('m/d/Y H:i:s a', strtotime($metadata_medical['visit_datetime']['updated_at'])) : '' }}</td>
                <td>{{ isset($metadata_medical['visit_datetime']) && isset($metadata_medical['visit_datetime']['updated_name']) ? $metadata_medical['visit_datetime']['updated_name'] : '' }}</td>
            </tr>
            <tr>
                <td>Visit Id</td>
                <td>{{ $visitId }}</td>
                <td>{{ date('m/d/Y H:i:s a' ,strtotime($medicalScreeningData->created_at)) }}</td>
                <td>{{ $medicalScreeningData->userFirstName }} {{ $medicalScreeningData->userLastName }}</td>
            </tr>
            <tr>
                <td>Questionnaire</td>
                <td > 
                    <a href="{{ route('donor.screening', ['slug' => 'medical-screening', 'visitId' => $visitId]) }}?show=1" target="_blank"> Click Here </a>
                </td>
                <td>{{ date('m/d/Y H:i:s a' ,strtotime($medicalScreeningData->created_at)) }}</td>
                <td>{{ $medicalScreeningData->userFirstName }} {{ $medicalScreeningData->userLastName }}</td>
            </tr>
            <tr>
                <td>Applicant</td>
                <td>{{ $medicalScreeningData->applicant }}</td>
                <td>{{ isset($metadata_medical['applicant']) && isset($metadata_medical['applicant']['updated_at']) ? date('m/d/Y H:i:s a', strtotime($metadata_medical['applicant']['updated_at'])) : '' }}</td>
                <td>{{ isset($metadata_medical['applicant']) && isset($metadata_medical['applicant']['updated_name']) ? $metadata_medical['applicant']['updated_name'] : '' }}</td>
            </tr>
            <tr>
                <td>Qualified</td>
                <td ></td>
            </tr>
            <tr>
                <td>4 Months</td>
                <td ></td>
            </tr>
            <tr>
                <td>Station</td>
                <td>@if($medicalScreeningData->station == 1) Station 1 @endif</td>
                <td>{{ isset($metadata_medical['station']) && isset($metadata_medical['station']['updated_at']) ? date('m/d/Y H:i:s a', strtotime($metadata_medical['station']['updated_at'])) : '' }}</td>
                <td>{{ isset($metadata_medical['station']) && isset($metadata_medical['station']['updated_name']) ? $metadata_medical['station']['updated_name'] : '' }}</td>
                <!-- <td style="width: 300px;"></td> -->
            </tr>
            <tr>
                <td>CDCS Result</td>
                <td>{{ $medicalScreeningData->CDCS_result }}</td>
                <!-- <td style="width: 300px;"></td> -->
                <td>{{ isset($metadata_medical['CDCS_result']) && isset($metadata_medical['CDCS_result']['updated_at']) ? date('m/d/Y H:i:s a', strtotime($metadata_medical['CDCS_result']['updated_at'])) : '' }}</td>
                <td>{{ isset($metadata_medical['CDCS_result']) && isset($metadata_medical['CDCS_result']['updated_name']) ? $metadata_medical['CDCS_result']['updated_name'] : '' }}</td>
            </tr>
            <tr>
                <td>Arm Check</td>
                <td>@if($medicalScreeningData->arm_check == '1') Pass @else Fail @endif</td>
                <td>{{ isset($metadata_medical['arm_check']) && isset($metadata_medical['arm_check']['updated_at']) ? date('m/d/Y H:i:s a', strtotime($metadata_medical['arm_check']['updated_at'])) : '' }}</td>
                <td>{{ isset($metadata_medical['arm_check']) && isset($metadata_medical['arm_check']['updated_name']) ? $metadata_medical['arm_check']['updated_name'] : '' }}</td>
            </tr>
            <tr>
                <td>Appearance Check</td>
                <td>@if($medicalScreeningData->appearance_check == '1') Pass @else Fail @endif</td>
                <td>{{ isset($metadata_medical['appearance_check']) && isset($metadata_medical['appearance_check']['updated_at']) ? date('m/d/Y H:i:s a', strtotime($metadata_medical['appearance_check']['updated_at'])) : '' }}</td>
                <td>{{ isset($metadata_medical['appearance_check']) && isset($metadata_medical['appearance_check']['updated_name']) ? $metadata_medical['appearance_check']['updated_name'] : '' }}</td>
                <!-- <td style="width: 300px;"></td> -->
            </tr>
            <tr>
                <td>Weight</td>
                <td>{{ $medicalScreeningData->weight }}</td>
                <!-- <td style="width: 300px;"></td> -->
                <td>{{ isset($metadata_medical['weight']) && isset($metadata_medical['weight']['updated_at']) ? date('m/d/Y H:i:s a', strtotime($metadata_medical['weight']['updated_at'])) : '' }}</td>
                <td>{{ isset($metadata_medical['weight']) && isset($metadata_medical['weight']['updated_name']) ? $metadata_medical['weight']['updated_name'] : '' }}</td>
            </tr>
            <tr>
                <td>Finger stick time</td>
                <td>{{ $medicalScreeningData->finger_stick_time }}</td>
                <!-- <td style="width: 300px;"></td> -->
                <td>{{ isset($metadata_medical['finger_stick_time']) && isset($metadata_medical['finger_stick_time']['updated_at']) ? date('m/d/Y H:i:s a', strtotime($metadata_medical['finger_stick_time']['updated_at'])) : '' }}</td>
                <td>{{ isset($metadata_medical['finger_stick_time']) && isset($metadata_medical['finger_stick_time']['updated_name']) ? $metadata_medical['finger_stick_time']['updated_name'] : '' }}</td>
            </tr>
            <tr>
                <td>Hematocrit</td>
                <td>{{ $medicalScreeningData->hematocrit }}</td>
                <!-- <td style="width: 300px;"></td> -->
                <td>{{ isset($metadata_medical['hematocrit']) && isset($metadata_medical['hematocrit']['updated_at']) ? date('m/d/Y H:i:s a', strtotime($metadata_medical['hematocrit']['updated_at'])) : '' }}</td>
                <td>{{ isset($metadata_medical['hematocrit']) && isset($metadata_medical['hematocrit']['updated_name']) ? $metadata_medical['hematocrit']['updated_name'] : '' }}</td>
            </tr>
            <tr>
                <td>Total protein</td>
                <td>{{ $medicalScreeningData->total_protein }}</td>
                <!-- <td style="width: 300px;"></td> -->
                <td>{{ isset($metadata_medical['total_protein']) && isset($metadata_medical['total_protein']['updated_at']) ? date('m/d/Y H:i:s a', strtotime($metadata_medical['total_protein']['updated_at'])) : '' }}</td>
                <td>{{ isset($metadata_medical['total_protein']) && isset($metadata_medical['total_protein']['updated_name']) ? $metadata_medical['total_protein']['updated_name'] : '' }}</td>
            </tr>
            <tr>
                <td>Blood Pressure Systolic</td>
                <td>{{ $medicalScreeningData->blood_pressure }}</td>
                <!-- <td style="width: 300px;"></td> -->
                <td>{{ isset($metadata_medical['blood_pressure']) && isset($metadata_medical['blood_pressure']['updated_at']) ? date('m/d/Y H:i:s a', strtotime($metadata_medical['blood_pressure']['updated_at'])) : '' }}</td>
                <td>{{ isset($metadata_medical['blood_pressure']) && isset($metadata_medical['blood_pressure']['updated_name']) ? $metadata_medical['blood_pressure']['updated_name'] : '' }}</td>
            </tr>

            <tr>
                <td>Blood Pressure Diastolic</td>
                <td>{{ $medicalScreeningData->blood_diastolic }}</td>
                <!-- <td style="width: 300px;"></td> -->
                <td>{{ isset($metadata_medical['blood_diastolic']) && isset($metadata_medical['blood_diastolic']['updated_at']) ? date('m/d/Y H:i:s a', strtotime($metadata_medical['blood_diastolic']['updated_at'])) : '' }}</td>
                <td>{{ isset($metadata_medical['blood_diastolic']) && isset($metadata_medical['blood_diastolic']['updated_name']) ? $metadata_medical['blood_diastolic']['updated_name'] : '' }}</td>
            </tr>
            <tr>
                <td>Pulse</td>
                <td>{{ $medicalScreeningData->pulse }}</td>
                <!-- <td style="width: 300px;"></td> -->
                <td>{{ isset($metadata_medical['pulse']) && isset($metadata_medical['pulse']['updated_at']) ? date('m/d/Y H:i:s a', strtotime($metadata_medical['pulse']['updated_at'])) : '' }}</td>
                <td>{{ isset($metadata_medical['pulse']) && isset($metadata_medical['pulse']['updated_name']) ? $metadata_medical['pulse']['updated_name'] : '' }}</td>
            </tr>
            <tr>
                <td>Temp</td>
                <td>{{ $medicalScreeningData->temp }}</td>
                <!-- <td style="width: 300px;"></td> -->
                <td>{{ isset($metadata_medical['temp']) && isset($metadata_medical['temp']['updated_at']) ? date('m/d/Y H:i:s a', strtotime($metadata_medical['temp']['updated_at'])) : '' }}</td>
                <td>{{ isset($metadata_medical['temp']) && isset($metadata_medical['temp']['updated_name']) ? $metadata_medical['temp']['updated_name'] : '' }}</td>
            </tr>
            <tr>
                <td colspan="4"><h2 style="margin:30px;">Notes & Comments</h2></td>
            </tr>
            <tr>
                <!-- <td>Temp</td> -->
                <td>Note Type/Comments</td>
                <td ></td>
                <td>{{ date('m/d/Y H:i:s a' ,strtotime($medicalScreeningData->created_at)) }}</td>
                <td>{{ $medicalScreeningData->userFirstName }} {{ $medicalScreeningData->userLastName }}</td>
            </tr>
            <tr>
                <td>Staff Acknowledges Donor's Impairment</td>
                <td>{{ $medicalScreeningData->impairment_acknowledgement == 1 ? 'Yes' : 'No' }}</td>
                <td>{{ isset($metadata_medical['impairment_acknowledgement']) && isset($metadata_medical['impairment_acknowledgement']['updated_at']) ? date('m/d/Y H:i:s a', strtotime($metadata_medical['impairment_acknowledgement']['updated_at'])) : '' }}</td>
                <td>{{ isset($metadata_medical['impairment_acknowledgement']) && isset($metadata_medical['impairment_acknowledgement']['updated_name']) ? $metadata_medical['impairment_acknowledgement']['updated_name'] : '' }}</td>
            </tr>
        </tbody>
        @else
        <p>No screening data available for this visitor.</p>
        @endif
    </table>
</div>
<div class="tab-content" id="tab2">
    <table>
        <thead>
            <tr>
                <th colspan="4">
                    <h2 style="margin-top: 10px">Collection Worksheet</h2>
                </th>
            </tr>
        </thead>
        @if($medicalScreeningData)
        <tbody>
            <tr>
                <td style="width: 25%"><h2 style="margin:30px;">Donor</h2></td>
                <td style="width: 25%"></td>
                <td style="width: 25%"></td>
                <td style="width: 25%"></td>
            </tr>
            <tr>
                <td>Donor Name</td>
                <td>{{ $medicalScreeningData->first_name }} {{ $medicalScreeningData->last_name }}</td>
                <td>{{ date('m/d/Y H:i:s a' ,strtotime($medicalScreeningData->created_at)) }}</td>
                <td>{{ $medicalScreeningData->userFirstName }} {{ $medicalScreeningData->userLastName }}</td>
            </tr>
            <tr>
                <td>Visit Date</td>
                <td>{{$medicalScreeningData->visit_datetime}}</td>
                <td>{{ date('m/d/Y H:i:s a' ,strtotime($medicalScreeningData->created_at)) }}</td>
                <td>{{ $medicalScreeningData->userFirstName }} {{ $medicalScreeningData->userLastName }}</td>
            </tr>
            <tr>
                <td>Visit Id</td>
                <td>{{ $visitId }}</td>
                <td>{{ date('m/d/Y H:i:s a' ,strtotime($medicalScreeningData->created_at)) }}</td>
                <td>{{ $medicalScreeningData->userFirstName }} {{ $medicalScreeningData->userLastName }}</td>
            </tr>
            <tr>
                <td>Alias ID</td>
                <td>{{ $donorCollection->plasma_container ?? "" }}</td>
                <td>{{ isset($metadata_donor['plasma_container']) && isset($metadata_donor['plasma_container']['updated_at']) ? date('m/d/Y H:i:s a', strtotime($metadata_donor['plasma_container']['updated_at'])) : '' }}</td>
                <td>{{ isset($metadata_donor['plasma_container']) && isset($metadata_donor['plasma_container']['updated_name']) ? $metadata_donor['plasma_container']['updated_name'] : '' }}</td>
            </tr>
            <tr>
                <td>Phlebotomist ID</td>
                <td>{{$phlebotomyData->phebotomist_number ?? "" }}</td>
                <!-- <td style="width: 300px;"></td> -->
                <td>{{ isset($metadata['phebotomist_number']) && isset($metadata['phebotomist_number']['updated_at']) ? date('m/d/Y H:i:s a', strtotime($metadata['phebotomist_number']['updated_at'])) : '' }}</td>
                <td>{{ isset($metadata['phebotomist_number']) && isset($metadata['phebotomist_number']['updated_name']) ? $metadata['phebotomist_number']['updated_name'] : '' }}</td> 
            </tr>
            <tr>
                <td>Phlebotomist Name</td>
                <td>{{$phlebotomyData->phebotomist_name ?? "" }}</td>
                <!-- <td style="width: 300px;"></td> -->
                <td>{{ isset($metadata['phebotomist_name']) && isset($metadata['phebotomist_name']['updated_at']) ? date('m/d/Y H:i:s a', strtotime($metadata['phebotomist_name']['updated_at'])) : '' }}</td>
                <td>{{ isset($metadata['phebotomist_name']) && isset($metadata['phebotomist_name']['updated_name']) ? $metadata['phebotomist_name']['updated_name'] : '' }}</td>
            </tr>
            <tr>
                <td>Arm Used</td>
                <td>
                    @if(isset($phlebotomyData) && $phlebotomyData->arm_used == 1 )
                    Left
                    @elseif(isset($phlebotomyData) && $phlebotomyData->arm_used == 2 )
                    Right
                    @endif
                </td>

                <!-- <td style="width: 300px;"></td> -->
                <td>{{ isset($metadata['arm_used']) && isset($metadata['arm_used']['updated_at']) ? date('m/d/Y H:i:s a', strtotime($metadata['arm_used']['updated_at'])) : '' }}</td>
                <td>{{ isset($metadata['arm_used']) && isset($metadata['arm_used']['updated_name']) ? $metadata['arm_used']['updated_name'] : '' }}</td>
            </tr>
            <tr>
                <td>Start Time</td>
                <td>
                    @if(isset($phlebotomyData))
                    {{\Carbon\Carbon::parse($phlebotomyData->start_time)->format('m/d/Y H:i:s')}}
                    @endif
                </td>
                <!-- <td style="width: 300px;"></td> -->
                <td>{{ isset($metadata['start_time']) && isset($metadata['start_time']['updated_at']) ? date('m/d/Y H:i:s a', strtotime($metadata['start_time']['updated_at'])) : '' }}</td>
                <td>{{ isset($metadata['start_time']) && isset($metadata['start_time']['updated_name']) ? $metadata['start_time']['updated_name'] : '' }}</td>
            </tr>
            <tr>
                <td>Stop Time</td>
                <td>
                    @if(isset($phlebotomyData))
                    {{\Carbon\Carbon::parse($phlebotomyData->end_time)->format('m/d/Y H:i:s')}}
                    @endif
                </td>
                <!-- <td style="width: 300px;"></td> -->
                <td>{{ isset($metadata['end_time']) && isset($metadata['end_time']['updated_at']) ? date('m/d/Y H:i:s a', strtotime($metadata['end_time']['updated_at'])) : '' }}</td>
                <td>{{ isset($metadata['end_time']) && isset($metadata['end_time']['updated_name']) ? $metadata['end_time']['updated_name'] : '' }}</td>
            </tr>
            <tr>
                <td>Disconnect Name</td>
                <td>
                    @if(isset($phlebotomyData))
                    {{$phlebotomyData->disconnect_name}}
                    @endif
                </td>
                <!-- <td style="width: 300px;"></td> -->
                <td>{{ isset($metadata['disconnect_name']) && isset($metadata['disconnect_name']['updated_at']) ? date('m/d/Y H:i:s a', strtotime($metadata['disconnect_name']['updated_at'])) : '' }}</td>
                <td>{{ isset($metadata['disconnect_name']) && isset($metadata['disconnect_name']['updated_name']) ? $metadata['disconnect_name']['updated_name'] : '' }}</td>
            </tr>
            
            <tr>
                <td>Programmed Volume</td>
                <td>
                    @if(isset($phlebotomyData))
                    {{$phlebotomyData->program_volume}}
                    @endif
                </td>
                <!-- <td style="width: 300px;"></td> -->
                <td>{{ isset($metadata['program_volume']) && isset($metadata['program_volume']['updated_at']) ? date('m/d/Y H:i:s a', strtotime($metadata['program_volume']['updated_at'])) : '' }}</td>
                <td>{{ isset($metadata['program_volume']) && isset($metadata['program_volume']['updated_name']) ? $metadata['program_volume']['updated_name'] : '' }}</td>
            </tr>
            <tr>
                <td>Collected Volume</td>
                <td>
                    @if(isset($phlebotomyData))
                    {{$phlebotomyData->collected_volume}}
                    @endif
                </td>
                <!-- <td style="width: 300px;"></td> -->
                <td>{{ isset($metadata['collected_volume']) && isset($metadata['collected_volume']['updated_at']) ? date('m/d/Y H:i:s a', strtotime($metadata['collected_volume']['updated_at'])) : '' }}</td>
                <td>{{ isset($metadata['collected_volume']) && isset($metadata['collected_volume']['updated_name']) ? $metadata['collected_volume']['updated_name'] : '' }}</td>
            </tr>
            <tr>
                <td>Actual Volume</td>
                <td>
                    @if(isset($phlebotomyData))
                    {{$phlebotomyData->actual_volume}}
                    @endif
                </td>
                <!-- <td style="width: 300px;"></td> -->
                <td>{{ isset($metadata['actual_volume']) && isset($metadata['actual_volume']['updated_at']) ? date('m/d/Y H:i:s a', strtotime($metadata['actual_volume']['updated_at'])) : '' }}</td>
                <td>{{ isset($metadata['actual_volume']) && isset($metadata['actual_volume']['updated_name']) ? $metadata['actual_volume']['updated_name'] : '' }}</td>
            </tr>
            @if(isset($metadata['restrict_start_time']['updated_at']))
            <tr>
                <td>ReStick Start Time</td>
                <td>{{isset($metadata['restrict_start_time']['updated_at']) ? \Carbon\Carbon::parse($phlebotomyData->restrict_start_time)->format('m/d/Y H:i:s') : '' }}</td>
                <td>{{isset($metadata['restrict_start_time']['updated_at']) ? \Carbon\Carbon::parse($metadata['restrict_start_time']['updated_at'])->format('m/d/Y H:i:s a') : ''}}</td>
                <td>{{isset($metadata['restrict_start_time']['updated_name']) ? $metadata['restrict_start_time']['updated_name'] : ''}}</td>
            </tr>
            @endif
            
            @if(isset($metadata['restrict_arm_check']['updated_at']))
            <tr>
                <td>ReStick Arm Check</td>
                <td>{{ $phlebotomyData ? $phlebotomyData->restrict_arm_check : '' }}</td>
                <td>{{isset($metadata['restrict_arm_check']['updated_at']) ? \Carbon\Carbon::parse($metadata['restrict_arm_check']['updated_at'])->format('m/d/Y H:i:s a') : ''}}</td>
                <td>{{isset($metadata['restrict_arm_check']['updated_name']) ? $metadata['restrict_arm_check']['updated_name'] : ''}}</td>
            </tr>
            @endif
            
            @if(isset($metadata['restrict_needle_lot']['updated_at']))
            <tr>
                <td>ReStick Needle Lot</td>
                <td>{{ $phlebotomyData ? $phlebotomyData->restrict_needle_lot : '' }}</td>
                <td>{{isset($metadata['restrict_needle_lot']['updated_at']) ? \Carbon\Carbon::parse($metadata['restrict_needle_lot']['updated_at'])->format('m/d/Y H:i:s a') : ''}}</td>
                <td>{{isset($metadata['restrict_needle_lot']['updated_name']) ? $metadata['restrict_needle_lot']['updated_name'] : ''}}</td>
            </tr>
            @endif
            <tr>
                <td colspan='4'><h2 style="margin:30px;">Samples Collected</h2></td>
            </tr>
            @if(!empty($phlebotomyData->aty))
                <tr>
                    @php $aty = json_decode($phlebotomyData->aty, true);
                    $getUser = App\Models\User::where('id', $aty['added_by'])->first(); @endphp
                    <td>ATY</td>
                    <td>{{\Carbon\Carbon::parse($aty['added_at'])->format('m/d/Y H:i:s a')}}</td>
                    <td>{{$getUser->first_name.' '.$getUser->last_name}}</td>
                    <td>-</td>
                </tr>
            @endif
            
            @if(!empty($phlebotomyData->spe))
                <tr>
                    @php $spe = json_decode($phlebotomyData->spe, true);
                    $getUser = App\Models\User::where('id', $spe['added_by'])->first(); @endphp
                    <td>SPE</td>
                    <td>{{\Carbon\Carbon::parse($spe['added_at'])->format('m/d/Y H:i:s a')}}</td>
                    <td>{{$getUser->first_name.' '.$getUser->last_name}}</td>
                    <td>-</td>
                </tr>
            @endif
            
            @if(!empty($phlebotomyData->vmt))
                <tr>
                    @php 
                        $vmt = json_decode($phlebotomyData->vmt, true);
                        $getUser = App\Models\User::where('id', $vmt['added_by'])->first();
                    @endphp
                    <td>VMT</td>
                    <td>{{\Carbon\Carbon::parse($vmt['added_at'])->format('m/d/Y H:i:s a')}}</td>
                    <td>{{$getUser->first_name.' '.$getUser->last_name}}</td>
                    <td>-</td>
                </tr>
            @endif
            
            @if(!empty($phlebotomyData->nat))
                <tr>
                    @php $nat = json_decode($phlebotomyData->nat, true);
                    $getUser = App\Models\User::where('id', $nat['added_by'])->first(); @endphp
                    <td>NAT</td>
                    <td>{{\Carbon\Carbon::parse($nat['added_at'])->format('m/d/Y H:i:s a')}}</td>
                    <td>{{$getUser->first_name.' '.$getUser->last_name}}</td>
                    <td>-</td>
                </tr>
            @endif
            
            <tr>
                <td colspan="4"><h2 style="margin:30px;">Soft Goods Used</h2></td>
            </tr>
            <tr>
                <td>Supply</td>
                <td>Lot Number</td>
                <td colspan="2"></td>
                <!-- <td style="width: 300px;"></td> -->
                <?php /*<td colspan="2">Quantity</td>*/ ?>
                <!-- <td>User</td> -->
            </tr>

            <tr>
                <td>Bottle</td>
                <td>
                    @if(isset($donorCollection))
                    {{$donorCollection->bottle}}
                    @endif
                </td>
                <!-- <td style="width: 300px;"></td> -->
                <td>{{ isset($metadata_donor['bottle']) && isset($metadata_donor['bottle']['updated_at']) ? date('m/d/Y H:i:s a', strtotime($metadata_donor['bottle']['updated_at'])) : '' }}</td>
                <td>{{ isset($metadata_donor['bottle']) && isset($metadata_donor['bottle']['updated_name']) ? $metadata_donor['bottle']['updated_name'] : '' }}</td>
            </tr>
            <tr>
                <td>Kit</td>
                <td>
                    @if(isset($donorCollection))
                    {{$donorCollection->fenwal_kit}}
                    @endif
                </td>
                <!-- <td style="width: 300px;"></td> -->
                <td>{{ isset($metadata_donor['fenwal_kit']) && isset($metadata_donor['fenwal_kit']['updated_at']) ? date('m/d/Y H:i:s a', strtotime($metadata_donor['fenwal_kit']['updated_at'])) : '' }}</td>
                <td>{{ isset($metadata_donor['fenwal_kit']) && isset($metadata_donor['fenwal_kit']['updated_name']) ? $metadata_donor['fenwal_kit']['updated_name'] : '' }}</td>
            </tr>
            <tr>
                <td>Ac</td>
                <td>
                    @if(isset($donorCollection))
                    {{$donorCollection->ac}}
                    @endif
                </td>
                <td>{{ isset($metadata_donor['ac']) && isset($metadata_donor['ac']['updated_at']) ? date('m/d/Y H:i:s a', strtotime($metadata_donor['ac']['updated_at'])) : '' }}</td>
                <td>{{ isset($metadata_donor['ac']) && isset($metadata_donor['ac']['updated_name']) ? $metadata_donor['ac']['updated_name'] : '' }}</td>
            </tr>
            <tr>
                <td>Saline</td>
                <td>
                    @if(isset($donorCollection))
                    {{$donorCollection->saline_lot_number}}
                    @endif
                </td>
                <!-- <td style="width: 300px;"></td> -->
                <td>{{ isset($metadata_donor['saline_lot_number']) && isset($metadata_donor['saline_lot_number']['updated_at']) ? date('m/d/Y H:i:s a', strtotime($metadata_donor['saline_lot_number']['updated_at'])) : '' }}</td>
                <td>{{ isset($metadata_donor['saline_lot_number']) && isset($metadata_donor['saline_lot_number']['updated_name']) ? $metadata_donor['saline_lot_number']['updated_name'] : '' }}</td>
            </tr>
            <tr>
                <td>17G Needle</td>
                <td>
                    @if(isset($phlebotomyData))
                    {{$phlebotomyData->needle_lot_number}}
                    @endif
                </td>
                <!-- <td style="width: 300px;"></td> -->
                <td>{{ isset($metadata['needle_lot_number']) && isset($metadata['needle_lot_number']['updated_at']) ? date('m/d/Y H:i:s a', strtotime($metadata['needle_lot_number']['updated_at'])) : '' }}</td>
                <td>{{ isset($metadata['needle_lot_number']) && isset($metadata['needle_lot_number']['updated_name']) ? $metadata['needle_lot_number']['updated_name'] : '' }}</td>
            </tr>
            <tr>
                <td colspan="4"><h2 style="margin:30px;">Collection Exceptions</h2></td>
            </tr>
            <tr>
                @foreach($fetchAllCollectionExceptionEvents as $collectionEvents)
                        <td>{{isset($collectionEvents->collectionEvent->name) ? $collectionEvents->collectionEvent->name : ''}}</td>
                        <td>{{isset($collectionEvents->collectionExceptions->collection_exception_name) ? $collectionEvents->collectionExceptions->collection_exception_name : ''}}</td>
                        <td>{{\Carbon\Carbon::parse($collectionEvents->created_at)->format('m/d/Y H:i:s a')}}</td>
                        <td>{{isset($collectionEvents->createdBy->first_name) ? $collectionEvents->createdBy->first_name.' '.$collectionEvents->createdBy->last_name : ''}}</td>
                    </tr>
                @endforeach
            </tr>
            <!-- <tr>
                    <td colspan="2" style="text-align: center !important;">Collection Exceptions</td>
                </tr> -->
            <!-- <tr>
                    <td>Blood diastolic</td>
                    <td colspan="2">{{ $medicalScreeningData->blood_diastolic }}</td>
                </tr> -->
            <!-- <tr> -->
            <!-- <td>Temp</td> -->
            <!-- <td >Type of Collection Event</td>
                    <td>Collection Exception</td> -->
            <?php /*<td>Note</td>
                    <td>Date/Time        User</td>*/ ?>
            <!-- </tr>
                <tr>
                    <td>16</td>
                    <td >17</td> -->
            <!-- <td style="width: 300px;"></td> -->
            <?php /*<td>18</td>
                    <td>User</td>*/ ?>
            <!-- </tr> -->
            <!-- Add more rows for other fields as needed -->
        </tbody>
        @else
        <p>No screening data available for this visitor.</p>
        @endif
    </table>
</div>
<div class="tab-content" id="tab3">
    <table>
        <thead>
            <tr>
                <th colspan="2">
                    <h2 style="margin-top: 10px">Unit Inventory Information</h2>
                </th>
            </tr>
        </thead>
        @if($medicalScreeningData)
        <tbody>
            <tr>
                <td style="width: 50%">Donor</td>
                <td style="width: 50%"></td>
            </tr>
            <tr>
                <td>Donor Name</td>
                <td>{{ $medicalScreeningData->first_name }} {{ $medicalScreeningData->last_name }}</td>
            </tr>
            <tr>
                <td>Visit Date</td>
                <td>{{ date('m/d/Y H:i:s a' ,strtotime($medicalScreeningData->created_at)) }}</td>
            </tr>
            <tr>
                <td>Visit Id</td>
                <td>{{ $visitId }}</td>
            </tr>
            <tr>
                <td>UCN#</td>
                <td>{{ ($queueStatus->status >= 6) ? $medicalScreeningData->ucn : '' }}</td>
            </tr>
            @if(isset($inventory->caseNumber))
            <tr>
                <td>Case Number</td>
                <td >{{$inventory->caseNumber}}</td>
            </tr>
            <tr>
                <td>Collection Date</td>
                <td >{{$inventory->collectionDate}}</td>
            </tr>
            <tr>
                <td>Total Volume</td>
                <td >{{$inventory->totalVolumn}}</td>
            </tr>
            <tr>
                <td>Unit Status</td>
                <td style="width: 500px;">{{$inventory->unitStatus}}</td>
                <?php /* <td></td>
                    <td></td> */ ?>
            </tr>
            <tr>
                <td>Hazardous Status</td>
                <td style="width: 500px;">
                @if($inventory->hazardous == 0)
                    <img src="{{ asset('images/danger.png') }}" style="width:80px"/>
                @endif
                </td>
                <?php /*<td>H</td>
                    <td></td>*/ ?>
            </tr>
            <tr>
                <td>Release Status</td>
                <td style="width: 500px;">{{$inventory->releaseStatus}}</td>
                <?php /*<td>Pending Prior Unit</td>
                    <td></td>*/ ?>
            </tr>
            <tr>
                <td>Shipment Number</td>
                <td style="width: 500px;">{{$inventory->shipment}}</td>
                <?php /*<td></td>
                    <td></td>*/ ?>
            </tr>
            <tr>
                <td>Holds</td>
                <td style="width: 500px;">{{($inventory->holds == 1) ? 'Yes' : 'No'}}</td>
                <?php /*<td>Add Hold</td>
                    <td>Remove Hold</td>*/ ?>
            </tr>
            @endif
            @php $donorCollectionMeta = !empty($donorCollection->metadata) ? json_decode($donorCollection->metadata, true) : '' @endphp
            @if(isset($donorCollectionMeta['plasma_container']))
            <tr>
                <td>Processed By</td>
                <td style="width: 500px;">{{isset($donorCollectionMeta['plasma_container']['updated_name']) ? $donorCollectionMeta['plasma_container']['updated_name'] : ''}}</td>
                <?php /*<td>Date/Time</td>
                    <td>User</td>*/ ?>
            </tr>
            @endif
            <tr>
                <td colspan="2"><h2 style="margin:30px;">Historical Log</h2></td>
            </tr>
            @if(isset($inventory->ucn))
            <tr>
                <td>Unit Created</td>
                <td style="width: 500px;">{{$inventory->ucn}}</td>
                <?php /*<td>Date/Time</td>
                    <td>User</td>*/ ?>
            </tr>
            <tr>
                <td>Added to Case</td>
                <td style="width: 500px;">{{isset($inventory->caseNumber) ? $inventory->caseNumber : ''}}</td>
                <?php /*<td>Date/Time</td>
                    <td>User</td>*/ ?>
            </tr>
            <tr>
                <td>Test Results Received</td>
                <td style="width: 500px;">{{$inventory->releaseStatus}}</td>
                <?php /*<td>Date/Time</td>
                    <td>Qualtex</td>*/ ?>
            </tr>
            <tr>
                <td>Unit added to Shipment</td>
                <td style="width: 500px;">{{$inventory->shipment}}</td>
                <?php /*<td>Date/Time</td>
                    <td>User</td>*/ ?>
            </tr>
            <tr>
                <td>Hold applied to Unit</td>
                <td style="width: 500px;">{{($inventory->holds == 1) ? 'Yes' : 'No'}}</td>
                <?php /*<td>Date/Time</td>
                    <td>User</td>*/ ?>
            </tr>
            <tr>
                <td>Unit Status</td>
                <td style="width: 500px;">{{$inventory->unitStatus}}</td>
                <?php /*<td>Date/Time</td>
                    <td>System</td>*/ ?>
            </tr>
            <tr>
                <td>Release Status</td>
                <td style="width: 500px;">{{$inventory->releaseStatus}}</td>
                <?php /*<td>Date/Time</td>
                    <td>System</td>*/ ?>
            </tr>
            @endif
        </tbody>
        @else
        <p>No screening data available for this visitor.</p>
        @endif
    </table>
</div>
@endsection

@push('js-scripts')
<script>
    const tabs = document.querySelectorAll('.tab');
    const tabContents = document.querySelectorAll('.tab-content');

    // Add click event listener to each tab
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            // Remove 'active' class from all tabs and tab contents
            tabs.forEach(t => t.classList.remove('active'));
            tabContents.forEach(content => content.classList.remove('active'));

            // Add 'active' class to clicked tab and corresponding tab content
            tab.classList.add('active');
            const tabId = tab.getAttribute('data-tab');
            document.getElementById(tabId).classList.add('active');
        });
    });
</script>
@endpush