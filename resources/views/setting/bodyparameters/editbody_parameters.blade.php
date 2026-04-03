@extends('layouts.app')
@section('title')
    Edit Test Parameters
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
            <h1>Edit Test Parameters</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('setting.body_parameters_list') }}">{{ __('messages.common.back') }}
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <form  method="post" action="{{ route('setting.updatebody_parameters') }}">
                @csrf
                    <div class="mb-3">
                        <label for="parameter_name" class="form-label">Name:</label>
                        <input type="text" class="form-control" id="parameter_name" name="parameter_name" value="{{$body_parameter->parameter_name}}" placeholder="Enter Test Parameter Name Here">
                    </div>
                    <div class="mb-3">
                        <label for="result_type" class="form-label">Result Type:</label>
                        <select class="form-select" id="result_type" name="result_type">
                            <option value="1" {{$body_parameter->result_type == '1' ? 'selected' : ''}}>Range Type</option>
                            <option value="2" {{$body_parameter->result_type == '2' ? 'selected' : ''}}>Pass / Fail</option>
                        </select>
                    </div>
                    <!-- <div class="mb-3">
                        <label for="min_value" class="form-label">Min Range:</label>
                        <input type="number" step="any" class="form-control" id="min_value" name="min_value" value="{{ $body_parameter->min_value }}" placeholder="Enter Min Range">
                    </div>
                    <div class="mb-3">
                        <label for="max_value" class="form-label">Max Range:</label>
                        <input type="number" step="any" class="form-control" id="max_value" name="max_value" value="{{ $body_parameter->max_value }}" placeholder="Enter Max Range">
                    </div> -->
                    <div class="mb-3" id="min_range_fields">
                        <label for="min_value" class="form-label">Min Range:</label>
                        <input type="number" step="any" class="form-control" id="min_value" name="min_value" value="{{ $body_parameter->min_value }}" placeholder="Enter Min Range">
                    </div>
                    <div class="mb-3" id="max_range_fields">
                        <label for="max_value" class="form-label">Max Range:</label>
                        <input type="number" step="any" class="form-control" id="max_value" name="max_value" value="{{ $body_parameter->max_value }}" placeholder="Enter Max Range">
                    </div>
                    <div class="mb-3">
                        <label for="expiry_day_duration" class="form-label">Expiry Days:</label>
                        <input type="number" step="any" class="form-control" id="expiry_day_duration" name="expiry_day_duration" value="{{ $body_parameter->expiry_day_duration }}" placeholder="Enter Expiry Duration Days">
                    </div>
                    <!-- Existing code for name, min_value, max_value, expiry_day_duration fields -->

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="create_deferral" name="create_deferral" {{ $body_parameter->deferral_type ? 'checked' : '' }}>
                        <label class="form-check-label" for="create_deferral">Create deferral if test fails</label>
                    </div>

                    <div class="mb-3" id="deferral_dropdown" style="{{ $body_parameter->deferral_type ? '' : 'display:none' }}">
                        <label for="deferral_type" class="form-label">Deferral Type:</label>
                        <select class="form-select" id="deferral_type" name="deferral_type">
                            <option value="1" {{ $body_parameter->deferral_type == '1' ? 'selected' : '' }}>Permanent Deferral</option>
                            <option value="2" {{ $body_parameter->deferral_type == '2' ? 'selected' : '' }}>Temporary Deferral</option>
                        </select>
                    </div>

                    <div class="mb-3" id="temporary_deferral_input" style="{{ $body_parameter->deferral_type == 'temporary' ? '' : 'display:none' }}">
                        <label for="temporary_deferral_duration" class="form-label">Temporary Deferral Duration (in days):</label>
                        <input type="number" class="form-control" id="temporary_deferral_duration" name="temporary_deferral_duration" value="{{ $body_parameter->temporary_deferral_duration }}">
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="create_scheduled_activity" name="create_scheduled_activity" {{ $body_parameter->scheduled_activity ? 'checked' : '' }}>
                        <label class="form-check-label" for="create_scheduled_activity">Create scheduled activity if failed</label>
                    </div>

                    <div class="mb-3" id="scheduled_activity_dropdown" style="{{ $body_parameter->scheduled_activity ? '' : 'display:none' }}">
                        <label for="scheduled_activity" class="form-label">Scheduled Activity:</label>
                        <select class="form-select" id="scheduled_activity" name="scheduled_activity">
                            @foreach($scheduleActivities as $scheduleActivitie)
                                <option value="{{$scheduleActivitie->id}}" {{ $body_parameter->scheduled_activity == $scheduleActivitie->id ? 'selected' : '' }}>{{$scheduleActivitie->activity_name}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3" id="scheduled_activity_role_dropdown" style="{{ $body_parameter->scheduled_activity ? '' : 'display:none' }}">
                        <label for="scheduled_activity_role" class="form-label">Scheduled Activity Role:</label>
                        <select class="form-select" id="scheduled_activity_role" name="scheduled_activity_role">
                            @foreach($roles as $role)
                                <option value="{{$role->id}}" {{ $body_parameter->scheduled_activity_role == $role->id ? 'selected' : '' }}>{{$role->display_name}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="create_issue" name="create_issue" {{ $body_parameter->issue_type ? 'checked' : '' }}>
                        <label class="form-check-label" for="create_issue">Create issue if failed</label>
                    </div>

                    <div class="mb-3" id="issue_dropdown" style="{{ $body_parameter->issue_type ? '' : 'display:none' }}">
                        <label for="issue_type" class="form-label">Issue Collection Exception:</label>
                        <select class="form-select" id="issue_type" name="issue_type">
                            <!-- @foreach($issueTypes as $issueType)
                                <option value="{{$issueType->id}}" {{ $body_parameter->issue_type == $issueType->id ? 'selected' : '' }}>{{$issueType->name}}</option>
                            @endforeach -->
                            @foreach($collectionissues as $collectionissue)
                                <option value="{{$collectionissue->id}}" {{ $body_parameter->issue_type == $collectionissue->id ? 'selected' : '' }}>{{$collectionissue->issue_collection_exception_name}}</option>
                            @endforeach
                        </select>
                    </div>


                    <input type="hidden" name="id" value="{{ $body_parameter->id }}">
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
        // Hide Min and Max Range fields if Result Type is already set to "Pass / Fail"
        var resultTypeValue = $('#result_type').val();
        if (resultTypeValue == '2') {
            $('#min_range_fields').hide();
            $('#max_range_fields').hide();
        }

        // Show or hide Min and Max Range fields based on Result Type dropdown
        $('#result_type').change(function() {
            var selectedValue = $(this).val();
            if (selectedValue == '1') {
                $('#min_range_fields').show();
                $('#max_range_fields').show();
            } else {
                $('#min_range_fields').hide();
                $('#max_range_fields').hide();
            }
        });
    });
</script>
<script>
    // Function to toggle display of dropdown based on checkbox state
    function toggleDropdown(checkboxId, dropdownId) {
        var checkbox = $('#' + checkboxId);
        var dropdown = $('#' + dropdownId);
        if (checkbox.is(':checked')) {
            dropdown.show();
        } else {
            dropdown.hide();
        }
    }

    // Function to toggle display of input box based on dropdown value
    function toggleInputBox(dropdownId, inputBoxId) {
        $('#' + dropdownId).change(function() {
            var selectedValue = $(this).val();
            if (selectedValue == '2') {
                $('#' + inputBoxId).show();
            } else {
                $('#' + inputBoxId).hide();
            }
        });
    }

    // Show/hide deferral dropdown based on "Create deferral if test fails" checkbox
    $('#create_deferral').change(function() {
        toggleDropdown('create_deferral', 'deferral_dropdown');
    });

    // Show/hide scheduled activity dropdowns based on "Create scheduled activity if failed" checkbox
    $('#create_scheduled_activity').change(function() {
        toggleDropdown('create_scheduled_activity', 'scheduled_activity_dropdown');
        toggleDropdown('create_scheduled_activity', 'scheduled_activity_role_dropdown');
    });

    // Show/hide issue dropdown based on "Create issue if failed" checkbox
    $('#create_issue').change(function() {
        toggleDropdown('create_issue', 'issue_dropdown');
    });

    // Show/hide input box for Temporary Deferral
    toggleInputBox('deferral_type', 'temporary_deferral_input');

</script>
@endpush