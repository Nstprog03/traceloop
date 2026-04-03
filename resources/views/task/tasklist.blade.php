@extends('layouts.app')
@section('title')
    Task List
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
            <h1>Task List</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('task.addtask') }}">Add Task
           </a>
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
                            <th>Form Name</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php 
                            $srno = 1;
                        @endphp 
                        @foreach($tasks as $task)
                            <tr>
                                <td>
                                    {{$srno++}}
                                </td>
                                <td>{{ $task->name }}</td>
                                <td>{{ $task->description }}</td>
                                <td>{{ $task->due_days }}</td>
                                <td>
                                    @if($task->formName == "")
                                        --
                                    @else
                                        {{ $task->formName }}
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('task.edittask', ['id' => $task->id]) }}" class="">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <form action="{{ route('task.deletetask') }}" method="post" class="delete-form" style="display: inline;">
                                        @csrf
                                        @method('delete')
                                        <input type="hidden" name="id" value="{{ $task->id }}">
                                        <button type="submit" class="btn btn-link text-danger">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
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