@extends('layouts.app')
@section('title')
    {{ __('messages.donor.add') }}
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
            <h1>Add Note</h1>
            <!-- <a class="btn btn-outline-primary float-end"
               href="{{ route('donor.index') }}">{{ __('messages.common.back') }}</a> -->
        </div>
        <div class="card">
            <div class="card-body">
                <form  method="post" action="{{ route('donor.storenote') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="type" class="form-label">Note Type:</label>
                        <select class="form-select" id="type" name="type">
                            <option value="">Select Note Type</option>
                            <option value="1">Deferral</option>
                            <option value="2">Results</option>
                            <option value="3">Application</option>
                            <option value="4">Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description:</label>
                        <input type="text" class="form-control" id="description" name="description" placeholder="Enter your description here">
                    </div>
                    <!-- Add other form elements or buttons as needed -->
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>

            </div>
        </div>
    </div>
@endsection