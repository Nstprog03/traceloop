@extends('layouts.app')
@section('title')
    Manifest Results List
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
            <h1>Manifest Results List</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('addmanifest_results_sftp') }}">Add Manifest Results
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <table id="notetypesTable" class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>File Name</th>
                            <th>File Id</th>
                            <th>Manifest Id</th>
                            <th>Blank One</th>
                            <th>Test Type</th>
                            <th>Test Result</th>
                            <th>Created Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php 
                            $srno = 1;
                        @endphp 
                        @foreach($manifestresultssftpdatas as $manifestresultssftpdata)
                            <tr>
                                <td>
                                    {{$srno++}}
                                </td>
                                <td>{{ $manifestresultssftpdata->file_name }}</td>
                                <td>{{ $manifestresultssftpdata->file_id }}</td>
                                <td>{{ $manifestresultssftpdata->manifest_id }}</td>
                                <td>{{ $manifestresultssftpdata->blank_one }}</td>
                                <td>{{ $manifestresultssftpdata->test_type }}</td>
                                <td>{{ $manifestresultssftpdata->test_result }}</td>
                                <td>{{ $manifestresultssftpdata->created_at->format('m/d/Y H:i') }}</td>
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
            $('#notetypesTable').DataTable();
        });
    </script>
@endpush