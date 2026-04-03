@extends('layouts.app')
@section('title')
    Upload Form
@endsection
@section('content')
    <div class="container-fluid">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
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
            <h1>Upload Form</h1>
        </div>
        <div class="card">
            <div class="card-body">
                <form method="post" action="{{ route('forms.uploadformsubmite') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="formName" class="form-label">Form Name:</label>
                        <input type="text" class="form-control" id="formName" name="formName" placeholder="Enter Form Name">
                    </div>
                    <div class="mb-3">
                        <label for="formId" class="form-label">Form Id:</label>
                        <input type="text" class="form-control" id="formId" name="formId" placeholder="Enter Form Id">
                    </div>
                    <!-- <div class="mb-3">
                        <label for="formType" class="form-label">Form Type:</label>
                        <select class="form-control" id="formType" name="formType">
                            <option value="">Select Form type</option>
                            <option value="1">Normal</option>
                            <option value="2">Submission</option>
                        </select>
                    </div> -->
                    <div class="mb-3">
                        <label for="form" class="form-label">Upload File (PDF, DOC, or HTML):</label>
                        <input type="file" class="form-control" id="form" name="form" >
                    </div>

                    <!-- Add other form elements or buttons as needed -->
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
@endsection
