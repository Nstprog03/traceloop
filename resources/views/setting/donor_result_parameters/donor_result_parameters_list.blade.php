@extends('layouts.app')
@section('title')
    Donor Result Parameters List
@endsection
@section('content')
    <div class="container-fluid">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>Donor Result Parameters List</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('setting.adddonor_result_parameters') }}">Add Donor Result Parameters 
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <table id="collectioneventTable" class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th style="min-width: 228px;">Test Type</th>
                            <th style="min-width: 228px;">Min Value</th>
                            <th style="min-width: 228px;">Max Value</th>
                            <th style="min-width: 228px;">Expected Result</th>
                            <th style="min-width: 228px;">Relevant Issues</th>
                            <!-- <th>Actions</th> -->
                        </tr>
                    </thead>
                    <tbody>
                        @php 
                            $srno = 1;
                        @endphp 
                        @foreach($donor_result_parameters_lists as $donor_result_parameters_list)
                            <tr>
                                <td>
                                    {{$srno++}}
                                </td>
                                <td>{{ $donor_result_parameters_list->test_type }}</td>
                                <td>{{ $donor_result_parameters_list->min_value }}</td>
                                <td>{{ $donor_result_parameters_list->max_value }}</td>
                                <td>{{ $donor_result_parameters_list->expected_result }}</td>
                                <td>{{ $donor_result_parameters_list->relevant_issues }}</td>
                                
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
            $('#collectioneventTable').DataTable();
        });
    </script>
@endpush