@extends('layouts.app')
@section('title')
    Donor Test Task Log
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
        <h1>Donor Test Task Log</h1>
    </div>
    <div class="card">
        <div class="card-body">
            <table id="labResultsTable" class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Task Name</th>
                        <th>Visit Id</th>
                        <th>Donor Id</th>
                        <th>Manifest ID</th>
                        <th>Issue Id</th>
                        <th>Test Type</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $srno = 1;
                    @endphp
                    @foreach($donortasktestlogs as $donortasktestlog)
                    <tr>
                        <td>{{$srno++}}</td>
                        <td>{{ $donortasktestlog->taskName }}</td>
                        <td>{{ $donortasktestlog->visit_id }}</td>
                        <td>{{ $donortasktestlog->donor_id }}</td>
                        <td>{{ $donortasktestlog->manifest_id }}</td>
                        <td>{{ $donortasktestlog->issue_id }}</td>
                        <td>{{ $donortasktestlog->test_type }}</td>
                        <td>
                            @if($donortasktestlog->status == 1)
                                Complete
                            @elseif($donortasktestlog->status == 2)
                                Not Complete
                            @else
                                --
                            @endif
                        </td>
                        <td>

                                <form action="{{ route('donor.donortasktestlogstatuschange', $donortasktestlog->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" name="status" value="1" class="btn btn-success"><i class="fas fa-check"></i></button>
                                </form>
                                <form action="{{ route('donor.donortasktestlogstatuschange', $donortasktestlog->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" name="status" value="2" class="btn btn-warning"><i class="fas fa-times"></i></button>
                                </form>


                        </td>
                    </tr>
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