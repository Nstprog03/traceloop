@extends('layouts.app')
@section('title')
    My Task List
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
            <h1>My Task List</h1>
            <!-- <a class="btn btn-outline-primary float-end"
               href="{{ route('task.addtask') }}">Add Task
           </a> -->
        </div>
        <div class="card">
            <div class="card-body">
                <table id="notetypesTable" class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Task</th>
                            <th>Description</th>
                            <th>Due Days</th>
                            <!-- <th>Form Name</th> -->
                            <!-- <th>Actions</th> -->
                        </tr>
                    </thead>
                    <tbody>
                        @php 
                            $srno = 1;
                        @endphp 
                        @foreach($mytasks as $mytask)
                            <tr>
                                <td>
                                    {{$srno++}}
                                </td>
                                <td>{{ $mytask->taskName }}</td>
                                <td>{{ $mytask->taskDescription }}</td>
                                <td>{{ $mytask->taskDueDays }}</td>
                                <!-- <td>
                                    @if($mytask->formName == "")
                                        --
                                    @else
                                        {{ $mytask->formName }}
                                    @endif
                                </td> -->
                                <!-- <td>
                                    <a href="{{ route('task.edittask', ['id' => $mytask->id]) }}" class="">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <form action="{{ route('task.deletetask') }}" method="post" class="delete-form" style="display: inline;">
                                        @csrf
                                        @method('delete')
                                        <input type="hidden" name="id" value="{{ $mytask->id }}">
                                        <button type="submit" class="btn btn-link text-danger">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </td> -->
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
        <br><br>
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>Deferral List</h1>
            <!-- <a class="btn btn-outline-primary float-end"
               href="{{ route('task.addtask') }}">Add Task
           </a> -->
        </div>
        <div class="card">
            <div class="card-body">
                <table id="deferralTable" class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>UCN Id</th>
                            <th>Donor Name</th>
                            <!-- <th>Issue Name</th> -->
                            <th>Deferral Days</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php 
                            $srno = 1;
                        @endphp 
                        @foreach($deferrals as $deferral)
                            <tr>
                                <td>
                                    {{$srno++}}
                                </td>
                                <td>
                                    @if($deferral->ucn_id)
                                        {{ $deferral->ucn_id }}
                                    @else
                                        --
                                    @endif
                                </td>
                                <td>
                                    @if($deferral->donor_id)
                                        {{ $deferral->first_name }} {{ $deferral->last_name }}
                                    @else
                                        --
                                    @endif
                                    
                                </td>
                                <!-- <td>{{ $deferral->issueName }}</td> -->
                                <td>{{ $deferral->deferral_days }}</td>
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
            $('#deferralTable').DataTable();
        });
    </script>
@endpush