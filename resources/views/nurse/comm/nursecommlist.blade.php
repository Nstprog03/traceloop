@extends('layouts.app')
@section('title')
    Nurse CommLog List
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
            <h1>Nurse CommLog List</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('nurse.comm.add') }}">Add CommLog            
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <table id="nursecommListTable" class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>DESCRIPTION</th>
                            <th>CREATED BY</th>
                            <th>CREATED AT</th>
                            <!-- <th>Note</th> -->
                            <!-- <th>Description</th>
                            <th>Due Days</th>
                            <th>Form Name</th> -->
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php 
                            $srno = 1;
                        @endphp 
                        @foreach($nursecommlists as $nursecommlist)
                            <tr>
                                <td>
                                    {{$srno++}}
                                </td>
                                <td>{{ $nursecommlist->description }}</td>
                                <td>{{ $nursecommlist->first_name }} {{ $nursecommlist->last_name }}</td>
                                <td>{{ date('m/d/Y H:i:s', strtotime($nursecommlist->created_at)) }}</td>
                                <td>
                                    <a href="{{ route('nurse.comm.view',['commId' => $nursecommlist->id]) }}" class="">
                                        <i class="fa fa-eye"></i>
                                    </a>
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
            $('#nursecommListTable').DataTable();
        });
    </script>
@endpush