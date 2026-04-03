@extends('layouts.app')
@section('title')
    Add Donor Result Parameters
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
            <h1>Add Donor Result Parameters</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('setting.donor_result_parameters_list') }}">{{ __('messages.common.back') }}
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <form  method="post" action="{{ route('setting.storedonor_result_parameters') }}">
                @csrf
                    <div class="mb-3">
                        <label for="test_type" class="form-label">Test Type:</label>
                        <input type="text" class="form-control" id="test_type" name="test_type" placeholder="Enter Test Type Here">
                    </div>
                    <div class="mb-3">
                        <label for="min_value" class="form-label">Min Range:</label>
                        <input type="number" step="any" class="form-control" id="min_value" name="min_value" placeholder="Enter Min Range">
                    </div>
                    <div class="mb-3">
                        <label for="max_value" class="form-label">Max Range:</label>
                        <input type="number" step="any" class="form-control" id="max_value" name="max_value" placeholder="Enter Max Range">
                    </div>
                    <div class="mb-3">
                        <label for="expected_result" class="form-label">Expected Result:</label>
                        <select class="form-control" id="expected_result" name="expected_result">
                            <option value="pass">Pass</option>
                            <option value="fail">Fail</option>
                        </select>
                    </div>
                    <!-- Add other form elements or buttons as needed -->
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>

            </div>
        </div>
    </div>
@endsection