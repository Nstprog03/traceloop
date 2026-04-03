@extends('layouts.app')
@section('title')
    Add Issue Collection Exception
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
            <h1>Add Issue Collection Exception</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('setting.collectionissue') }}">{{ __('messages.common.back') }}
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <form method="post" action="{{ route('setting.storecollectionissue') }}">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="issue_collection_exception_name" class="form-label">Collection Issue Exception Name:</label>
                            <input type="text" class="form-control" id="issue_collection_exception_name" name="issue_collection_exception_name" placeholder="Enter issue collection exception name here">
                        </div>

                        <div class="col-md-6">
                            <label for="issue_collection_exception_type" class="form-label">Issue Type:</label>
                            <select class="form-select" id="issue_collection_exception_type" name="issue_collection_exception_type">
                                <option value="">Select Issue Type</option>
                                <option value="1">Manually</option>
                                <option value="2">Collection Event</option>
                                <option value="3">Based on Result</option>
                                <option value="4">Others</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3" id="collection_event">

                        <div class="col-md-6">
                            <label for="issueCollectionException" class="form-label">Type of Collection Exception:</label>
                            <select class="form-select" id="issueCollectionException" name="issueCollectionException">
                                <option value="">Select Collection Exception</option>
                                @foreach ($issueCollectionExceptions as $collection_Exception)
                                    <option value="{{ $collection_Exception->id }}">{{ $collection_Exception->collection_exception_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="CollectionEvent" class="form-label">Type of Collection Event:</label>
                            <select class="form-select" id="collection_event_id" name="collection_event_id">
                                <option value="">Select Collection Event</option>
                                @foreach ($collection_Events as $collection_Event)
                                    <option value="{{ $collection_Event->id }}">{{ $collection_Event->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        
                        <!-- <div class="col-md-6">
                            <label for="collection_event_id" class="form-label">Type of Collection Event:</label>
                            <select class="form-select" id="collection_event_id" name="collection_event_id">
                                <option value="">Select Collection Event</option>
                                @foreach ($collectionEvents as $event)
                                    <option value="{{ $event->id }}">{{ $event->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6" id="super_soft_collection_exception" style="display: none;">
                            <label for="super_soft_collection_exception_id" class="form-label">Super Soft Collection Exception:</label>
                            <select class="form-select" id="super_soft_collection_exception_id" name="super_soft_collection_exception_id">
                                <option value="">Select Super Soft Collection Exception</option>
                                
                            </select>
                        </div> -->
                    </div>

                    <!--<div class="row mb-3">
                        <div class="col-md-5">
                            <label for="task_id" class="form-label">Select Tasks:</label>
                            <select class="form-select select2" id="task_id" name="task_id[]" multiple>
                                @foreach ($tasks as $task)
                                   <option value="{{ $task->id }}">{{ $task->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-5">
                            <label for="role_id_for_task" class="form-label">Select Role for Task:</label>
                            <select class="form-select select2" id="role_id_for_task" name="role_id_for_task[]" multiple>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}">{{ $role->display_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="button" id="addFieldsBtn" class="btn btn-primary mt-2">Add Fields</button>
                        </div>
                    </div> -->

					<?php /*
						<div class="row mb-3" id="additional-fields-container">
							<div class="col-md-5">
								<label for="task_id" class="form-label">Select Tasks:</label>
								<select class="form-select select2" id="task_id" name="task_id[]" >
									@foreach ($tasks as $task)
										<option value="{{ $task->id }}">{{ $task->name }}</option>
									@endforeach
								</select>
							</div>

							<div class="col-md-5">
								<label for="role_id_for_task" class="form-label">Select Role for Task:</label>
								<select class="form-select select2" id="role_id_for_task" name="role_id_for_task[]" >
									<!-- <option value="">Select Role</option> -->
									@foreach ($roles as $role)
										<option value="{{ $role->id }}">{{ $role->display_name }}</option>
									@endforeach 
								</select>
							</div>
							<!--<div class="col-md-2">
								<button type="button" id="addFieldsBtn" class="btn btn-primary mt-2">Add Fields</button>
							</div>-->
						</div> 
					 */?>
					@for($i=1;$i<22;$i++)
						<div class="row mb-3" id="additional-fields-container-{{$i}}">
							<div class="col-md-5">
								<label for="task_id" class="form-label">Select Tasks {{$i}}:</label>
								<select class="form-select select2" id="task_id_{{$i}}" name="task_id_{{$i}}" >
									<option value=""    ></option>
									@foreach ($tasks as $task)
										<option value="{{ $task->id }}">{{ $task->name }}</option>
									@endforeach
								</select>
							</div>

							<div class="col-md-5">
								<label for="role_id_for_task" class="form-label">Select Role for Task {{$i}}:</label>
								<select class="form-select select2" id="role_id_for_task_{{$i}}" name="role_id_for_task_{{$i}}" >
									<option value=""    ></option>
									<!-- <option value="">Select Role</option> -->
									@foreach ($roles as $role)
										<option value="{{ $role->id }}">{{ $role->display_name }}</option>
									@endforeach
								</select>
							</div>
							<!--<div class="col-md-2">
								<button type="button" id="addFieldsBtn" class="btn btn-primary mt-2">Add Fields</button>
							</div>-->
						</div>
					@endfor
					
					
                    <div class="row mb-3" id="additional-fields-container" style="display: none;">
                        <div class="col-md-5">
                            <label for="additional_task_id" class="form-label">Additional Task:</label>
                            <input type="text" class="form-control" id="additional_task_id" name="additional_task_id[]" placeholder="Enter additional task">
                        </div>
                        <div class="col-md-5">
                            <label for="additional_role_id" class="form-label">Select Role for Additional Task:</label>
                            <select class="form-select select2" id="additional_role_id" name="additional_role_id[]" multiple>
                                <!-- Options for additional roles -->
                            </select>
                        </div>
                    </div>


                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="first_deviation" class="form-label">1st Deviation (Numeric only):<span style="color:red;">*</span></label>
                            <input type="number" class="form-control" id="first_deviation" name="first_deviation" placeholder="Enter first deviation days here" min="0">
                        </div>
                    </div>
					<div class="row mb-3" style="display:none" >
                        <div class="col-md-6">
                            <label for="first_deviation" class="form-label">2nd Deviation (Numeric only):</label>
                            <input type="number" class="form-control" id="second_deviation" name="second_deviation" placeholder="Enter second deviation days here" min="0" value="1">
                        </div>
                    </div>		

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <input type="checkbox" name="additional_checkbox" id="additional_checkbox" value="1" class="form-check-input" onchange="toggleAdditionalFields()">
                            <label for="additional_checkbox">Deferrals</label>
                        </div>
                    </div>

                    <div class="row mb-3" id="additional_fields" style="display:none;">
                        <div class="col-md-6">
                            <label for="additionalType">Additional Type:</label>
                            <select class="form-select" id="additionalType" name="additionalType">
                                <option value="">-- Select Additional Type --</option>
                                <option value="1">Permanent</option>
                                <option value="2">Temporary #of days</option>
                                <option value="3">Temporary Open ended</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3" id="additional_description" style="display:none;">
                        <div class="col-md-6">
                            <label for="additional_description">Description:</label>
                            <input type="text" class="form-control" id="description" name="description" placeholder="Enter description">
                        </div>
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
            $('.select2').select2();
        });
    </script>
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
            // Add an event listener to the add button
            $('#addFieldsBtn').click(function() {
                var targetContainer = $('#additional-fields-container');
                var newFields = `
                    <div class="col-md-5">
                        <label for="additional_task_id" class="form-label">Select Task:</label>
                        <select class="form-select" id="additional_task_id" name="additional_task_id[]">
                            @foreach ($tasks as $task)
                                <option value="{{ $task->id }}">{{ $task->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label for="additional_role_id" class="form-label">Select Role for Task:</label>
                        <select class="form-select" id="additional_role_id" name="additional_role_id[]">
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}">{{ $role->display_name }}</option>
                            @endforeach
                        </select>
                    </div>
                `;
                
                // Append new fields to the specific container
                targetContainer.append(newFields);
            });
        });

        // $(document).ready(function() {
        //     // Add an event listener to the add button
        //     $('#addFieldsBtn').click(function() {
        //         var newFields = `
        //             <div class="col-md-5">
        //                 <label for="additional_task_id" class="form-label">Additional Task:</label>
        //                 <input type="text" class="form-control" id="additional_task_id" name="additional_task_id[]" placeholder="Enter additional task">
        //             </div>
        //             <div class="col-md-5">
        //                 <label for="additional_role_id" class="form-label">Select Role for Additional Task:</label>
        //                 <select class="form-select select2" id="additional_role_id" name="additional_role_id[]" multiple>
        //                     <!-- Options for additional roles -->
        //                 </select>
        //             </div>
        //         `;
                
        //         // Append new fields to the specific container
        //         $('#additional-fields-container').append(newFields);
        //     });
        // });

    </script>

    <script>
        $(document).ready(function() {
            // Hide the initial state of the related dropdowns
            $('#issueCollectionException').hide();
            $('#collection_event').hide();
            $('#CollectionEvent').hide();

            // Add an event listener to the Collection Issue Exception Type dropdown
            $('#issue_collection_exception_type').on('change', function() {
                var selectedType = $(this).val();

                // Hide all related dropdowns initially
                $('#issueCollectionException').hide();
                $('#collection_event').hide();
                $('#CollectionEvent').hide();

                // Show specific dropdowns based on the selected type
                if (selectedType == '2') { // Collection Event
                    $('#issueCollectionException').show();
                    $('#collection_event').show();
                    $('#CollectionEvent').show();
                    // $('#super_soft_collection_exception').show(); // You may need to handle AJAX for this dropdown
                }
            });
        });

    </script>

    <script>
        $(document).ready(function() {
            // Add an event listener to the Type of Collection Event dropdown
            $('#collection_event_id').on('change', function() {
                var selectedEventId = $(this).val();
                
                // If a collection event is selected, make an AJAX request to get related collection exceptions
                if (selectedEventId) {
                    $.ajax({
                        url: "{{ route('get.collection.exceptions') }}",
                        type: 'GET',
                        data: { event_id: selectedEventId },
                        success: function(response) {
                            // Update the options in the Super Soft Collection Exception dropdown
                            var superSoftDropdown = $('#super_soft_collection_exception_id');
                            superSoftDropdown.empty().append('<option value="">Select Super Soft Collection Exception</option>');
                            
                            $.each(response.data, function(index, exception) {
                                superSoftDropdown.append('<option value="' + exception.id + '">' + exception.name + '</option>');
                            });

                            // Show the Super Soft Collection Exception dropdown
                            $('#super_soft_collection_exception').show();
                        },
                        error: function(error) {
                            console.error('Error fetching collection exceptions: ', error);
                        }
                    });
                } else {
                    // If no collection event is selected, hide the Super Soft Collection Exception dropdown
                    $('#super_soft_collection_exception').hide();
                }
            });
        });
    </script>
@endpush
