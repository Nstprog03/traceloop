@extends('layouts.app')
@section('title')
    Add Task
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
            <h1>Add Task</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('task.tasklist') }}">{{ __('messages.common.back') }}
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <form  method="post" action="{{ route('task.storetask') }}">
                @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Name:</label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Enter task name here">
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description:</label>
                        <textarea class="form-control" id="description" name="description" placeholder="Enter task description here"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="due_days" class="form-label">Due Days (Numeric only):</label>
                        <input type="number" class="form-control" id="due_days" name="due_days" placeholder="Enter due days here" min="0">
                    </div>
                    <div class="mb-3">
                        <label for="forms" class="form-label">Select Forms:</label>
                        <select class="form-select" id="form_id" name="form_id" >
                            <option value="">Select Form</option>
                            @foreach ($forms as $form)
                               <option value="{{ $form->id }}">{{ $form->form_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="forms" class="form-label">Select Issue Type:</label>
                        <select class="form-select" id="issue_type" name="issue_type" >
                            <option value="">Select Issue Type</option>
                            @foreach ($issueTypes as $issueType)
                               <option value="{{ $issueType->id }}">{{ $issueType->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>

            </div>
        </div>
    </div>
@endsection
@push('js-scripts')
<script>
    $(document).ready(function() {
        $('#forms').select2();
    });
</script>
@endpush