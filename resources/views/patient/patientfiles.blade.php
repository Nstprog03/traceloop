@extends('layouts.app')
@section('title')
    Patient Files List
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
            <h1>Patient Files List</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('patientfile.add') }}">Add Patient Files
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <table id="patientfileTable" class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>File</th>
                            <!-- <th>Description</th>
                            <th>Due Days</th>
                            <th>Form Name</th>
                            <th>Actions</th> -->
                        </tr>
                    </thead>
                    <tbody>
                        @php 
                            $srno = 1;
                        @endphp 
                        @foreach($patientfiles as $patientfile)
                            <tr>
                                <td>
                                    {{$srno++}}
                                </td>
                                <!-- <td>{{ $patientfile->file }}</td> -->
                                <td>
                                    <a href="{{ asset('/uploads/patientfile/' . $patientfile->file) }}"  download>{{$patientfile->file}}</a>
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
            $('#patientfileTable').DataTable();
        });
    </script>
@endpush