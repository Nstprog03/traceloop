@extends('layouts.app')
@section('title')
    Donor Lab Result List
@endsection
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-end mb-5">
        <h1>Donor Lab Results</h1>
        <div class="d-flex">
            <a class="btn btn-primary" href="{{ route('visitor.dummytestresult', ['visitorId' => $visitId]) }}">Add Dummy Result</a>
            &nbsp;&nbsp;
            <a class="btn btn-outline-primary float-end" href="{{ route('queue.index') }}">{{ __('messages.common.back') }}</a>
            &nbsp;&nbsp;
            <a class="btn btn-primary" href="{{ route('visitor.visitorPerformTest', ['visitId' => $visitId]) }}">Simulate Mock Test</a>
            &nbsp;&nbsp;
            <a class="btn btn-success" href="{{ route('visitor.downloadmanifestdonorresultfile', ['fileName' => 'manifest_result_' . $donorData->manifest_id . '.txt']) }}" style="color: white !important; background-color: #515acc;">Mock #2</a>
            &nbsp;&nbsp;
            <a class="btn btn-success" href="{{ route('visitor.downloadmanifestdonorfile', ['fileName' => 'manifest_' . $donorData->manifest_id . '.txt']) }}" style="color: white !important; background-color: #515acc;">Download Manifest File</a>

        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="col-md-12">
                <strong>Donor Name  : </strong> {{ $donorData->first_name }} {{ $donorData->last_name }}<br/>
                <strong>Visit Date  : </strong> {{ $donorData->visit_datetime }}<br/>
                <strong>Visit Id  : </strong> {{ $visitId }}
            </div>
            <!-- <hr> -->
        </div>
            <div class="card-body">
                <table id="labResultsTable" class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Issue Id</th>
                            <th>Deferral Id</th>
                            <th>Schedule Activities Id</th>
                            <th>Manifest ID</th>
                            <!-- <th>File Name</th> -->
                            <th>Test Type</th>
                            <th>Test Result</th>
                            <th>Created At</th>
                            <th>Test Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php 
                            $srno = 1;
                        @endphp 
                        @foreach($labresults as $labresult)
                        @php 
                            if($labresult->test_result == 'N'){
                                $test_result = 'Negative';
                            }elseif($labresult->test_result == 'P'){
                                $test_result = 'Positive';
                            }else{
                                $test_result = $labresult->test_result;
                            }
                        @endphp 
                        <tr>
                            <td>{{$srno++}}</td>
                            <td>{{ $labresult->issue_id }}</td>
                            <td>{{ $labresult->deferral_id }}</td>
                            <td>{{ $labresult->schedule_activities_id }}</td>
                            <td>{{ $labresult->sv_manifest_id }}</td>
                            <!-- <td>{{ $labresult->file_name }}</td> -->
                            <td>{{ $labresult->test_type }}</td>
                            <td>{{ $test_result }}</td>
                            <td>{{ date('m/d/Y h:i:s', strtotime($labresult->created_at)) }}</td>
                            <td>
                                @if($labresult->test_status == 1)
                                    Pass
                                @elseif($labresult->test_status == 2)
                                    Fail
                                @else
                                    --
                                @endif
                            </td>
                            <td>
                                <!-- @if($labresult->issue_id)
                                    <a href="">View Issue</a>
                                @else
                                    No Issue Found
                                @endif -->

                                @php
                                    $expiryDuration = null;
                                    $actionText = '';
                                    // Find matching donor test parameter
                                    $matchingParameter = $donor_test_parameter->where('parameter_name', $labresult->test_type)->first();
                                    if($matchingParameter) {
                                        // Calculate expiry duration
                                        $expiryDuration = $matchingParameter->expiry_day_duration;
                                        $createdAt = new \DateTime($labresult->created_at);
                                        $currentDate = new \DateTime();
                                        $daysDifference = $currentDate->diff($createdAt)->days;
                                        // Set action text based on expiry
                                        if($daysDifference > $expiryDuration) {
                                            $actionText = 'Result Expired';
                                        } else {
                                            $actionText = 'No Issue Found';
                                        }
                                    }
                                @endphp
                                <!-- {{ $actionText }} -->
                                @if($labresult->issue_id)
                                    <a href="{{ route('screening.viewissueresult', ['visitId' => $visitId,'issueId' =>$labresult->issue_id ]) }}">View Result</a>
                                @else
                                    {{ $actionText }}
                                @endif
                                
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>
@endsection
@push('js-scripts')
<script>
    $(document).ready(function () {
        $('#labResultsTable').DataTable();
    });
</script>
@endpush