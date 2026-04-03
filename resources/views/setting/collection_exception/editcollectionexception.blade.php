@extends('layouts.app')
@section('title')
    Edit Collection Exception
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
            <h1>Edit Collection Exception</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('setting.collectionexception') }}">{{ __('messages.common.back') }}
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <form method="post" action="{{ route('setting.updatecollectionexception') }}">
                    @csrf
                    <!-- Add a hidden input field for the ID -->
                    <input type="hidden" name="id" value="{{ $collectionException->id }}">

                    <div class="mb-3">
                        <label for="collection_exception_name" class="form-label">Collection Exception Name:</label>
                        <input type="text" class="form-control" id="collection_exception_name" name="collection_exception_name" value="{{ $collectionException->collection_exception_name }}" placeholder="Enter collection exception name here">
                    </div>

                    <!-- <div class="mb-3">
                        <label for="associatedEvent" class="form-label">Associated Event:</label>
                        <select class="form-select" id="associatedEvent" name="associatedEvent">
                            <option value="">Select Collection Event</option>
                            <option value="1" {{ $collectionException->associatedEvent == '1' ? 'selected' : '' }}>Event 1</option>
                            <option value="2" {{ $collectionException->associatedEvent == '2' ? 'selected' : '' }}>Event 2</option>
                            <option value="3" {{ $collectionException->associatedEvent == '3' ? 'selected' : '' }}>Event 3</option>
                        </select>
                    </div> -->

                    <div class="mb-3">
                        <label for="collection_event_id" class="form-label">Select Collection Event:</label>
                        <select class="form-select" id="collection_event_id" name="collection_event_id">
                            <option value="">Select Collection Event</option>
                            @foreach ($collection_Events as $event)
                                <option value="{{ $event->id }}" {{ $event->id == $collectionException->collection_event_id ? 'selected' : '' }}>
                                    {{ $event->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- <div class="mb-3">
                        <label for="super_soft_collection_exception_id" class="form-label">Select Super Soft Collection Exception:</label>
                        <select class="form-select" id="super_soft_collection_exception_id" name="super_soft_collection_exception_id">

                        </select>
                    </div> -->

                    <div class="mb-3">
                        <label for="forms" class="form-label">Select Forms:</label>
                        <select class="form-select select2" id="forms" name="forms[]" multiple>
                            @foreach($forms as $form)
                                <option value="{{ $form->id }}" {{ in_array($form->id, explode(',', $collectionException->form_id)) ? 'selected' : '' }}>
                                    {{ $form->form_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="role_id_for_form_1" class="form-label">Select 1st Role for Forms:</label>
                        <select class="form-select" id="role_id_for_form_1" name="role_id_for_form_1">
                            <option value="">Select 1st Role</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}" {{ $role->id == $collectionException->role_id_for_form_1 ? 'selected' : '' }}>
                                    {{ $role->display_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="role_id_for_form_2" class="form-label">Select 2nd Role for Forms:</label>
                        <select class="form-select" id="role_id_for_form_2" name="role_id_for_form_2">
                            <option value="">Select 2nd Role</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}" {{ $role->id == $collectionException->role_id_for_form_2 ? 'selected' : '' }}>
                                    {{ $role->display_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="role_id_for_form_3" class="form-label">Select 3rd Role for Forms:</label>
                        <select class="form-select" id="role_id_for_form_3" name="role_id_for_form_3">
                            <option value="">Select 3rd Role</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}" {{ $role->id == $collectionException->role_id_for_form_3 ? 'selected' : '' }}>
                                    {{ $role->display_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="role_id_for_form_4" class="form-label">Select 4th Role for Forms:</label>
                        <select class="form-select" id="role_id_for_form_4" name="role_id_for_form_4">
                            <option value="">Select 4th Role</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}" {{ $role->id == $collectionException->role_id_for_form_4 ? 'selected' : '' }}>
                                    {{ $role->display_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="role_id_for_form_5" class="form-label">Select 5th Role for Forms:</label>
                        <select class="form-select" id="role_id_for_form_5" name="role_id_for_form_5">
                            <option value="">Select 5th Role</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}" {{ $role->id == $collectionException->role_id_for_form_5 ? 'selected' : '' }}>
                                    {{ $role->display_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="collectionissue_id" class="form-label">Select Issues:</label>
                        <select class="form-select select2" id="collectionissue_id" name="collectionissue_id[]" multiple>
                            @foreach($collectionissues as $collectionissue)
                                <option value="{{ $collectionissue->id }}" {{ in_array($collectionissue->id, explode(',', $collectionException->collectionissue_id)) ? 'selected' : '' }}>
                                    {{ $collectionissue->issue_collection_exception_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>


                    <!-- <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="deferrals" name="deferrals" value="1" {{ $collectionException->deferrals == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="deferrals">
                                Deferrals
                            </label>
                        </div>
                    </div> -->

                    <!-- <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="deferrals" name="deferrals" value="{{ $collectionException->deferrals}}" {{ $collectionException->deferrals == 1 ? 'checked' : '' }} onchange="toggleFields()">
                            <label class="form-check-label" for="deferrals">
                                Deferrals
                            </label>
                        </div>
                    </div> -->

                    <div id="additionalFields" style="{{ $collectionException->deferrals == 1 ? 'display: block;' : 'display: none;' }}">
                        <div class="mb-3">
                            <label for="additionalType">Additional Type</label>
                            <select class="form-select" id="additionalType" name="additionalType">
                                <option value="">-- Select --</option>
                                <option value="1" {{ $collectionException->additionalType == '1' ? 'selected' : '' }}>Permanent</option>
                                <option value="2" {{ $collectionException->additionalType == '2' ? 'selected' : '' }}>Temporary # of days</option>
                                <option value="3" {{ $collectionException->additionalType == '3' ? 'selected' : '' }}>Temporary Open ended</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="description">Description</label>
                            <input type="text" class="form-control" id="description" name="description" value="{{$collectionException->description}}">
                        </div>
                    </div>


                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="create_issue" name="create_issue" value="1" {{ $collectionException->create_issue == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="create_issue">
                                Create Issue
                            </label>
                        </div>
                    </div>

                    <div class="mb-3" id="rolesDropdown" style="{{ $collectionException->create_issue == 1 ? '' : 'display: none;' }}">
                        <label for="role_id_for_issue" class="form-label">Select Role for Issue:</label>
                        <select class="form-select" id="role_id_for_issue" name="role_id_for_issue">
                            <option value="">Select Role</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}" {{ $role->id == $collectionException->role_id_for_issue ? 'selected' : '' }}>
                                    {{ $role->display_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- <div class="mb-3">
                        <label for="collection_event_id" class="form-label">Select Collection Event:</label>
                        <select class="form-select" id="collection_event_id" name="collection_event_id">
                            <option value="">Select Collection Event</option>
                            @foreach ($collectionEvents as $event)
                                <option value="{{ $event->id }}" {{ $event->id == $collectionException->collection_event_id ? 'selected' : '' }}>
                                    {{ $event->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="super_soft_collection_exception_id" class="form-label">Select Super Soft Collection Exception:</label>
                        <select class="form-select" id="super_soft_collection_exception_id" name="super_soft_collection_exception_id">
                            <option value="">Select Super Soft Collection Exception</option>
                            @foreach ($collectionExceptions as $superSoftException)
                                <option value="{{ $superSoftException->id }}" {{ $superSoftException->id == $collectionException->super_soft_collection_exception_id ? 'selected' : '' }}>
                                    {{ $superSoftException->name }}
                                </option>
                            @endforeach
                        </select>
                    </div> -->
                    <input type="hidden" name="additionalTypevalue" id="additionalTypevalue" value="{{$collectionException->additionalType}}">
                    <input type="hidden" name="deferralId" id="deferralId" value="{{$collectionException->deferralId}}">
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

<script type="text/javascript">
    function toggleFields() {
        var checkBox = document.getElementById("deferrals");
        var additionalFields = document.getElementById("additionalFields");

        if (checkBox.checked == true) {
            additionalFields.style.display = "block";
        } else {
            additionalFields.style.display = "none";
        }
    }

</script>

<script>
    // Add an event listener to the "Create Issue" checkbox
    document.getElementById('create_issue').addEventListener('change', function () {
        // Get the "Select Role for Issue" dropdown element
        var rolesDropdown = document.getElementById('rolesDropdown');

        // Toggle the visibility of the dropdown based on the checkbox state
        rolesDropdown.style.display = this.checked ? '' : 'none';
    });
</script>

<script>
    $(document).ready(function() {
        $('.select2').select2();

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

                        // Pre-select the Super Soft Collection Exception based on existing data
                        var preSelectedSuperSoftId = "{{ $collectionException->super_soft_collection_exception_id }}";
                        if (preSelectedSuperSoftId) {
                            superSoftDropdown.val(preSelectedSuperSoftId).trigger('change');
                        }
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

        // Trigger the change event on page load to initialize the dropdown based on existing data
        $('#collection_event_id').trigger('change');
    });
</script>



@endpush