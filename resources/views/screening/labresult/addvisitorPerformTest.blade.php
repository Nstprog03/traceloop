@extends('layouts.app')
@section('title')
    Add Simulate Mock Test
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
            <h1>Add Simulate Mock Test</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('screening.lab_result', ['visitId' => $visitId]) }}">{{ __('messages.common.back') }}
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="col-md-12">
                    <strong>Donor Name  : </strong> {{ $donorData->first_name }} {{ $donorData->last_name }}<br/>
                    <strong>Visit Date  : </strong> {{ $donorData->visit_datetime }}<br/>
                    <strong>Visit Id  : </strong> {{ $visitId }}
                </div>
                <hr>
            </div>
            <div class="card-body">
                <form  method="post" action="{{ route('visitor.storevisitorPerformTest') }}">
                    @csrf
                    <div class="mb-3">
                        <select class="form-control" id="test_type" name="test_type">
                            <option value="">Select Test Type</option>
                            @foreach($donortestparameters as $donortestparameter)
                                <option value="{{$donortestparameter->parameter_name}}" data-result-type="{{$donortestparameter->result_type}}">{{$donortestparameter->parameter_name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <!-- <div class="mb-3">
                        <label for="test_type" class="form-label">Test Type:</label>
                        <select class="form-control" id="test_type" name="test_type">
                            <option >Select Test Type </option>
                            @foreach($donortestparameters as $donortestparameter)
                                <option value="{{$donortestparameter->parameter_name}}">{{$donortestparameter->parameter_name}}</option>
                            @endforeach
                        </select>
                    </div> -->
                    <!-- <div class="mb-3">
                        <label for="test_result" class="form-label">Test Result:</label>
                        <input type="number" step="any" class="form-control" id="test_result" name="test_result" placeholder="Enter Test Result">
                    </div>
                    <div class="mb-3">
                        <label for="expected_result" class="form-label">Expected Result:</label>
                        <select class="form-control" id="expected_result" name="expected_result">
                            <option value="1">Pass</option>
                            <option value="2">Fail</option>
                        </select>
                    </div> -->
                    <div class="mb-3" id="testResultField" style="display: none;">
                        <label for="test_result" class="form-label">Test Result:</label>
                        <input type="number" step="any" class="form-control" id="test_result" name="test_result" placeholder="Enter Test Result">
                    </div>
                    <div class="mb-3" id="expectedResultField" style="display: none;">
                        <label for="expected_result" class="form-label">Expected Result:</label>
                        <select class="form-control" id="expected_result" name="expected_result">
                            <option value="1">Pass</option>
                            <option value="2">Fail</option>
                        </select>
                    </div>
                    <input type="hidden" name="visitId" id="visitId" value="{{$visitId}}">
                    <input type="hidden" name="manifest_id" id="manifest_id" value="{{$donorData->manifest_id}}">
                    <!-- Add other form elements or buttons as needed -->
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>

            </div>
        </div>
    </div>
@endsection
@push('js-scripts')
<script>
    $(document).ready(function() {
        $('#test_type').change(function() {
            var selectedValue = $(this).val();
            var resultType = $('#test_type option:selected').data('result-type');
            console.log(selectedValue);
            // Show or hide fields based on selected test type and result type
            if (resultType == 1) {
                $('#testResultField').show();
                $('#expectedResultField').hide();
            } else if (resultType == 2) {
                $('#testResultField').hide();
                $('#expectedResultField').show();
            } else {
                $('#testResultField').hide();
                $('#expectedResultField').hide();
            }
        });
    });
</script>
@endpush