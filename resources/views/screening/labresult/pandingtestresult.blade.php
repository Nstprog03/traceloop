@extends('layouts.app')
@section('title')
    Donor Pending Lab Result List
@endsection
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-end mb-5">
        <h1>Donor Pending Lab Result List</h1>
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
                            <!-- <th>Manifest ID</th> -->
                            <th>Test Type</th>
                            <!-- <th>Action</th> -->
                        </tr>
                    </thead>
                    <tbody>
                        @php 
                            $srno = 1;
                        @endphp 
                        @foreach($donor_test_parameter as $test)
                            @php
                                $testType = $test->parameter_name;
                                $testPerformed = $visitorTests->contains('test_type', $testType);
                            @endphp
                            @if(!$testPerformed)
                                <tr>
                                    <td>{{ $srno++ }}</td>
                                    <!-- <td>{{ $test->manifest_id }}</td> -->
                                    <td>{{ $testType }}</td>
                                </tr>
                            @endif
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