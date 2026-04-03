@extends('layouts.app')
@section('title')
    Patient Note List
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
            <h1>Patient Note List</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('patientnote.add') }}">Add Patient Note
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <table id="patientTable" class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Note</th>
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
                        @foreach($notes as $note)
                            <tr>
                                <td>
                                    {{$srno++}}
                                </td>
                                <td>{{ $note->note }}</td>
                                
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
            $('#patientTable').DataTable();
        });
    </script>
@endpush