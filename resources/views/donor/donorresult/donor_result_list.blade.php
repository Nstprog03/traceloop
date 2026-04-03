@extends('layouts.app')
@section('title')
    Donor Result List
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
            <h1>Donor Result</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('donor.donorresultadd') }}">Mock #3
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <table id="notetypesTable" class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>File Name</th>
                            <th>Upload Time</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($filesWithDates as $key => $file)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $key }}</td>
                                <td>{{ \Carbon\Carbon::parse($file)->format('m/d/Y H:i') }}</td>
                                <td>
                                    @if(isset($Manifestresultssftp[$key]))
                                        <span class="badge bg-primary">Completed</span>
                                    @else
                                        <span class="badge bg-secondary">Pending</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('donor.donorresultreadfile', ['file' => $key]) }}" class="btn btn-primary">Mock #4</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <br><hr>
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>Donor Manifest File</h1>
            <!-- <a class="btn btn-outline-primary float-end"
               href="{{ route('donor.donorresultadd') }}">Add Donor Result
           </a> -->
        </div>
        <div class="card">
            <div class="card-body">
                <table id="notetypesTable" class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>File Name</th>
                            <!-- <th>Actions</th> -->
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(array_reverse($files2) as $file)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $file }}</td>
                                <!-- <td>
                                    <a href="{{ route('donor.donorresultreadfile', ['file' => $file]) }}" class="btn btn-primary">Evaluate Results</a>
                                </td> -->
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
            $('#notetypesTable').DataTable({
                order: [[2, 'desc']] // 2 indicates the third column (0-indexed), 'asc' for ascending order
            });
        });
    </script>
@endpush
