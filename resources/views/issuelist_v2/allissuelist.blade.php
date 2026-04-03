@extends('layouts.app')
@section('title')
    All Issue List
@endsection
@section('content')
<style>
    .custom-dropdown {
        position: relative;
        display: inline-block;
    }

    .custom-dropdown select {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        padding: 5px 30px 5px 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
        background-color: #fff;
        cursor: pointer;
    }

    .custom-dropdown::before {
        content: '\25BC'; /* Down arrow */
        font-size: 12px;
        color: #555;
        position: absolute;
        top: 50%;
        right: 10px;
        transform: translateY(-50%);
    }
</style>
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
            <h1>All Issue List</h1>
            <!-- <a class="btn btn-outline-primary float-end"
               href="{{ route('note.addnotetype') }}">Add Note Type
           </a> -->
        </div>
        <div class="card">
            <div class="card-body">
                <table id="notetypesTable" class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>VisitID</th>
                            <th>Task Name</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php 
                            $srno = 1;
                        @endphp 
                        @foreach($allissuelists as $allissuelist)
                            <tr>
                                <td>
                                    {{$srno++}}
                                </td>
                                <td>{{ $allissuelist->visitId }}</td>
                                <td>Task</td>
                                <td>
                                    @if($allissuelist->status == 0)
                                        <button class="btn btn-warning">
                                            <i class="fas fa-exclamation-circle"></i> Pending
                                        </button>
                                    @elseif($allissuelist->status == 1)
                                        <button class="btn btn-success">
                                            <i class="fas fa-check-circle"></i> Completed
                                        </button>
                                    @else
                                        --
                                    @endif
                                </td>
                                <td>
                                    <div class="custom-dropdown">
                                        <select class="form-control">
                                            <option value="completed">Completed</option>
                                            <option value="pending">Pending</option>
                                        </select>
                                    </div>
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
            $('#notetypesTable').DataTable();
        });
    </script>
@endpush