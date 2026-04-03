@extends('layouts.app') {{-- or your base layout --}}

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Case Logs</h2>

    @if($logs->isEmpty())
        <div class="alert alert-info">No logs found.</div>
    @else
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Case ID</th>
                    <th>Case Name</th>
                    <th>Visual Inspection</th>
                    <th>Received Temperature</th>
                    <th>Status</th>
                    <th>Log Date</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($logs as $log)
                    <tr>
                        <td>{{ $log->id }}</td>
                        <td>{{ $log->case_id }}</td>
                        <td>{{ $log->case_name }}</td>
                        <td>{{ $log->receptionLog->visual_inspection }}</td>
                        <td>{{ $log->receptionLog->received_temperature }}</td>
                        <td>{{ $log->status }}</td>
                        <td>{{ $log->log_date }}</td>
                        <td>{{ $log->created_at }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
