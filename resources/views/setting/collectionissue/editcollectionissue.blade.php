@extends('layouts.app')
@section('title')
    Edit Issue Collection Exception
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
            <h1>Edit Issue Collection Exception</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('setting.collectionissue') }}">{{ __('messages.common.back') }}
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <form  method="post" action="{{ route('setting.updatecollectionissue', $issueCollectionException->id) }}">
                    @csrf
                    @method('PUT') <!-- Use the PUT method for updates -->
                    <input type="hidden" name="id" value="{{ $issueCollectionException->id }}">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="issue_collection_exception_name" class="form-label">Collection Issue Exception Name:</label>
                            <input type="text" class="form-control" id="issue_collection_exception_name" name="issue_collection_exception_name" value="{{ $issueCollectionException->issue_collection_exception_name }}" placeholder="Enter issue collection exception name here">
                        </div>

                        <div class="col-md-6">
                            <label for="issue_collection_exception_type" class="form-label">Issue Type:</label>
                            <select class="form-select" id="issue_collection_exception_type" name="issue_collection_exception_type">
                                <option value="">Select Issue Type</option>
                                <option value="1" {{ $issueCollectionException->issue_collection_exception_type == 1 ? 'selected' : '' }}>Manually</option>
                                <option value="2" {{ $issueCollectionException->issue_collection_exception_type == 2 ? 'selected' : '' }}>Collection Event</option>
                                <option value="3" {{ $issueCollectionException->issue_collection_exception_type == 3 ? 'selected' : '' }}>Based on Result</option>
                                <option value="4" {{ $issueCollectionException->issue_collection_exception_type == 4 ? 'selected' : '' }}>Others</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3" id="collection_event">
                        
                        <div class="col-md-6">
                            <label for="issueCollectionException" class="form-label">Type of Collection Exceptions:</label>
                            <select class="form-select" id="issueCollectionException" name="issueCollectionException">
                                <option value="">Select Collection Exceptions</option>
                                @foreach ($issue_Collection_Exceptions as $issue_Collection_Exception)
                                    <option value="{{ $issue_Collection_Exception->id }}" {{ $issue_Collection_Exception->id == $issueCollectionException->issueCollectionException ? 'selected' : '' }}>{{ $issue_Collection_Exception->collection_exception_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="CollectionEvent" class="form-label">Type of Collection Event:</label>
                            <select class="form-select" id="collection_event_id" name="collection_event_id">
                                <option value="">Select Collection Event</option>
                                @foreach ($collection_Events as $collection_Event)
                                    <option value="{{ $collection_Event->id }}" {{ $collection_Event->id == $issueCollectionException->collection_event_id ? 'selected' : '' }}>{{ $collection_Event->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

					@for ($i = 1; $i < 22; $i++)
						<div class="row mb-3" id="additional-fields-container-{{$i}}">
							<div class="col-md-5">
								<label for="task_id_{{$i}}" class="form-label">Select Tasks {{$i}}:</label>
								<select class="form-select select2" id="task_id_{{$i}}" name="task_id_{{$i}}">
									<option value="" @if($issueCollectionException->{'task_id_'.$i} == '') selected @endif></option>
									@foreach ($tasks as $task)
										<option value="{{ $task->id }}" @if($issueCollectionException->{'task_id_'.$i} == $task->id) selected @endif>{{ $task->name }}</option>
									@endforeach
								</select>
							</div>

							<div class="col-md-5">
								<label for="role_id_for_task_{{$i}}" class="form-label">Select Role for Task {{$i}}:</label>
								<select class="form-select select2" id="role_id_for_task_{{$i}}" name="role_id_for_task_{{$i}}">
									<option value="" @if($issueCollectionException->{'role_id_for_task_'.$i} == '') selected @endif></option>
									@foreach ($roles as $role)
										<option value="{{ $role->id }}" @if($issueCollectionException->{'role_id_for_task_'.$i} == $role->id) selected @endif>{{ $role->display_name }}</option>
									@endforeach
								</select>
							</div>
							<!-- Button can be uncommented and adjusted as necessary -->
							<!-- <div class="col-md-2">
								<button type="button" id="addFieldsBtn" class="btn btn-primary mt-2">Add Fields</button>
							</div> -->
						</div>
					@endfor
				

                    <!-- Additional Fields Container -->
                    <div id="additional-fields-container">
                        <!-- Additional Fields will be dynamically added here -->
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="first_deviation" class="form-label">1st Deviation (Numeric only):</label>
                            <input type="number" class="form-control" id="first_deviation" name="first_deviation" value="{{ $issueCollectionException->first_deviation }}" placeholder="Enter first deviation days here" min="0">
                        </div>

                        <!-- Add other fields in a similar row-column format -->
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <input type="checkbox" id="additional_checkbox" class="form-check-input" name="additional_checkbox" onchange="toggleAdditionalFields()" value="1" {{ $issueCollectionException->additional_checkbox == 1 ? 'checked' : '' }}>
                            <!-- <input type="checkbox" id="additional_checkbox" class="form-check-input" onchange="toggleAdditionalFields()" value="{{ $issueCollectionException->additional_checkbox}}" {{ $issueCollectionException->additional_checkbox == 1 ? 'checked' : '' }}> -->
                            <label for="additional_checkbox">Deferrals</label>
                        </div>
                    </div>

                    <div class="row mb-3" id="additional_fields" style="display:none;">
                        <div class="col-md-6">
                            <label for="additionalType">Additional Type:</label>
                            <select class="form-select" id="additionalType" name="additionalType">
                                <option value="">-- Select Additional Type --</option>
                                <option value="1" {{ $issueCollectionException->additionalType == '1' ? 'selected' : '' }}>Permanent</option>
                                <option value="2" {{ $issueCollectionException->additionalType == '2' ? 'selected' : '' }}>Temporary # of days</option>
                                <option value="3" {{ $issueCollectionException->additionalType == '3' ? 'selected' : '' }}>Temporary Open ended</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3" id="additional_description" style="display:none;">
                        <div class="col-md-6">
                            <label for="additional_description">Description:</label>
                            <input type="text" class="form-control" id="description" name="description" placeholder="Enter description" value="{{$issueCollectionException->description}}">
                        </div>
                    </div>  
                    
                    <input type="hidden" name="additionalTypevalue" id="additionalTypevalue" value="{{$issueCollectionException->additionalType}}">

                    <button type="submit" class="btn btn-primary">Submit</button>
                    <a href="{{ route('setting.deletecollectionissue', ['id' => $issueCollectionException->id]) }}" class="btn btn-danger" style="color: white !important;">
                        Delete
                    </a>
                </form>
                <br>
                
            </div>
        </div>
    </div>
@endsection
@push('js-scripts')
<script>
    function toggleAdditionalFields() {
        var checkbox = document.getElementById("additional_checkbox");
        var additionalFields = document.getElementById("additional_fields");
        var additionalDescription = document.getElementById("additional_description");

        if (checkbox.checked) {
            additionalFields.style.display = "block";
            additionalDescription.style.display = "block";
        } else {
            additionalFields.style.display = "none";
            additionalDescription.style.display = "none";
        }
    }
</script>
<script>
    $(document).ready(function() {
        // Function to toggle additional fields based on the checkbox state
        function toggleAdditionalFields() {
            var isChecked = $('#additional_checkbox').is(':checked');
            if (isChecked) {
                $('#additional_fields').show();
                // Depending on your requirement, you may also want to show the description field if the additionalType is not empty
                var additionalType = $('#additionalType').val();
                if (additionalType !== '') {
                    $('#additional_description').show();
                }
            } else {
                $('#additional_fields').hide();
                $('#additional_description').hide();
            }
        }

        // Call toggleAdditionalFields initially
        toggleAdditionalFields();

        // Add change event listener to additional_checkbox
        $('#additional_checkbox').on('change', function() {
            toggleAdditionalFields();
        });

        // Hide the initial state of the related dropdowns
        $('#issueCollectionException, #collection_event').hide();

        // Add an event listener to the Collection Issue Exception Type dropdown
        $('#issue_collection_exception_type').on('change', function() {
            var selectedType = $(this).val();

            // Hide all related dropdowns initially
            $('#collection_event, #issueCollectionException').hide();

            // Show specific dropdowns based on the selected type
            if (selectedType == '2') { // Collection Event
                $('#issueCollectionException, #collection_event').show();
            }
        });

        // Trigger change event to handle initial state
        $('#issue_collection_exception_type').trigger('change');
    });
</script>

<!-- <script>
    $(document).ready(function() {
        // Hide the initial state of the related dropdowns
        $('#issueCollectionException, #collection_event').hide();

        // Add an event listener to the Collection Issue Exception Type dropdown
        $('#issue_collection_exception_type').on('change', function() {
            var selectedType = $(this).val();

            // Hide all related dropdowns initially
            $('#collection_event, #issueCollectionException').hide();

            // Show specific dropdowns based on the selected type
            if (selectedType == '2') { // Collection Event
                $('#issueCollectionException, #collection_event').show();
            }
        });

        // Trigger change event to handle initial state
        $('#issue_collection_exception_type').trigger('change');
    });

</script> -->

<script>
    $(document).ready(function() {
        $('.select2').select2();
        
        // Add an event listener to the add button
        $('#addFieldsBtn').click(function() {
            var targetContainer = $('#additional-fields-container');
            var newFields = `
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="additional_task_id" class="form-label">Select Task:</label>
                        <select class="form-select" id="additional_task_id" name="additional_task_id[]">
                            @foreach ($tasks as $task)
                                <option value="{{ $task->id }}">{{ $task->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="additional_role_id" class="form-label">Select Role for Task:</label>
                        <select class="form-select" id="additional_role_id" name="additional_role_id[]">
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}">{{ $role->display_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            `;
            
            // Append new fields to the specific container
            targetContainer.append(newFields);
            
            // Initialize select2 for the newly added fields
            $('.select2').select2();
        });
    });
</script>
@endpush
