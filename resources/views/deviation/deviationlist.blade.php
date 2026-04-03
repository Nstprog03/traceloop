@extends('layouts.app')
@section('title')
    Deviation List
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
            <h1>Deviation List</h1>
            <!-- <h1>Collection Exception Event</h1> -->
            <a class="btn btn-outline-primary float-end"
               href="{{ route('createdeviation') }}">Create Deviation
           </a>
            
        </div>
        <div class="card">
            <div class="card-body">
                <livewire:deviations-second-table/>
                 <!-- <div class="table-responsive" style="box-shadow: none !important;">
                    <table id="notetypesTable" class="table">
                        <thead>
                            <tr>
                                <th>Deviation Number</th>
                                <th>Deviation Category</th>
                                <th>Deviation Error Code</th>
                                <th>Deviation Date</th>
                                <th>Created By</th>
                                <th>Created Date/Time</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php 
                                $srno = 1;
                            @endphp 
                            @foreach($deviations as $deviation)
                                <tr>
                                    <td>{{ $deviation->id }}</td>
                                    <td>{{ $deviation->deviation_category }}</td>
                                    <td>{{ $deviation->errorCode }}</td>
                                    <td>
                                    {{date('Y-m-d', strtotime($deviation->created_at))}}
                                    </td>
                                    <td>{{ $deviation->first_name }} {{ $deviation->last_name }}</td>
                                    <td><?php
                                        $created_at = $deviation->created_at;

                                        try {
                                            echo \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $created_at);
                                        } catch (\Exception $e) {
                                            // If the above fails, try another format
                                            try {
                                                echo \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $created_at);
                                            } catch (\Exception $e) {
                                                // Handle the error or log it
                                                echo "Invalid date format: " . $created_at;
                                            }
                                        }
                                        ?></td>
                                    <td>
                                        <a href="{{ route('visitordeviationtask', ['id' => $deviation->id]) }}" class="">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <a href="{{ route('deviationdetails', ['id' => $deviation->id]) }}" class="">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div> -->
            </div>
        </div>
    </div>

@endsection
@push('js-scripts')
    <script>
        $(document).ready(function () {
            $('#notetypesTable').DataTable();
        });
    </script>
@endpush