@extends('layouts.app')
@section('title')
    All Issues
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
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-end mb-5">
                <h1 style="font-size:40px;">All Issues</h1>
                <!-- <h1>Donor Collection Issue Task Log</h1> -->
            </div>
            <table id="labResultsTable" class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Donor Name</th>
                        <th>Issue Id</th>
                        <th>Created Date</th>
                        <th>Type</th>
                        <!-- <th>Task Name</th> -->
                        <th>Visit Id</th>
                        <th>Manifest ID</th>
                        <!-- <th>Test Type</th> -->
                        <th>Status</th>
                        <!-- <th>Equipment</th> -->
                        <!-- <th>Form</th> -->
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php 
                        $srno = 1;
                    @endphp 
                    @foreach($combinedData as $log)
                        @if(!empty($log->first_name))
                        <tr>
                            <td>{{$srno++}}</td>
                            <td>{{ $log->first_name }} {{ $log->last_name }}</td>
                            <td>{{ $log->issue_id }}</td>
                            <td>{{ \Carbon\Carbon::parse($log->created_at   )->format('m/d/Y H:i') }}</td>
                            <td>{{ $log->issue_collection_exception_name }}</td>
                            <!-- <td>{{ $log->taskName }}</td> -->
                            <td>{{ $log->visit_id }}</td>
                            <td><a class="btn btn-primary btn-sm" href="{{url('admin/screeningresult/'.$log->visit_id)}}">{{ $log->manifest_id }}</a></td>
                            <!-- <td>{{ $log->test_type }}</td> -->
                            <td>
                                @if($log->status == 1)
                                    Complete
                                @elseif($log->status == 2)
                                    Not Complete
                                @else
                                    --
                                @endif
                            </td>
                            <!-- <td>{{--{{ $log->equipmentsName }}--}}</td> -->
                            <!-- <td>{{--{{ $log->form_name }}--}}</td> -->
                            <td>
                                @if(!empty($log->collection_issue_id) && !empty($log->id))
                                    <a href="{{ route('setting.donortasklog', ['id' => $log->id, 'visit_id' => $log->visit_id]) }}" ><i class="fas fa-eye"></i> </a>
                                @endif
                            </td>
                        </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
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