<div class="row">
    <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('equipment', __('messages.scheduleActivities.equipment').':', ['class' => 'form-label']) }}
            {{ Form::select('equipment_id', $equipments, isset($scheduleActivity) ? $scheduleActivity->equipment_id : null, ['class' => 'form-select io-select2','data-control'=>'select2','placeholder' => __('messages.scheduleActivities.equipment')]) }}
        </div>
    </div>

    <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('activity_name', __('messages.scheduleActivities.activity_name').':', ['class' => 'form-label required']) }}
            {{ Form::text('activity_name', isset($scheduleActivity) ? $scheduleActivity->activity_name : null, ['class' => 'form-control', 'placeholder' => __('messages.scheduleActivities.activity_name'), 'required']) }}
        </div>
    </div>

    <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('activity_frequency', __('messages.scheduleActivities.activity_frequency').':', ['class' => 'form-label required']) }}
            {{ Form::select('activity_frequency', $frequencies, isset($scheduleActivity) ? $scheduleActivity->activity_frequency : null, ['class' => 'form-select io-select2','required','data-control'=>'select2','placeholder' => __('messages.scheduleActivities.activity_frequency')]) }}
        </div>
    </div>

    <div class="col-lg-6" id="frequencyYearlyMonthly">
        <div class="mb-5">
            {{ Form::label('frequency_date_time', __('messages.scheduleActivities.frequency_date_time').':', ['class' => 'form-label required']) }}
            {{ Form::text('frequency_date_time', isset($scheduleActivity) ? $scheduleActivity->frequency_date_time : null, ['class' => 'form-control ','id' => 'frequency-date-time', 'placeholder' => __('messages.scheduleActivities.frequency_date_time')]) }}
        </div>
    </div>

    <div class="col-lg-6" id="frequencyWeekly">
        <div class="mb-5">
            {{ Form::label('frequency_date_time', __('messages.scheduleActivities.frequency_date_time').':', ['class' => 'form-label required']) }}
            {{ Form::select('frequency_date_time', $weekdays, isset($scheduleActivity) ? $scheduleActivity->frequency_date_time : null, ['class' => 'form-select io-select2','data-control'=>'select2','placeholder' => __('messages.scheduleActivities.frequency_date_time')]) }}
        </div>
    </div>

    <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('frequency_time', __('messages.scheduleActivities.frequency_time').':', ['class' => 'form-label required']) }}
            {{ Form::time('frequency_time',!empty($scheduleActivity->frequency_time) ? $scheduleActivity->frequency_time : null, ['class' => 'form-control','placeholder' => ' Finger Stick Time (hh:mm)']) }}
        </div>
    </div>

    <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('form_id', __('messages.forms').':', ['class' => 'form-label']) }}
            {{ Form::select('form_id', $forms, isset($scheduleActivity) ? $scheduleActivity->form_id : null, ['class' => 'form-select io-select2','data-control'=>'select2','placeholder' => __('messages.forms')]) }}
        </div>
    </div>  

    <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('Role', __('Role').':', ['class' => 'form-label required']) }}
            {{ Form::select('role_id', $roleList, isset($scheduleActivity) ? $scheduleActivity->role_id : null, ['class' => 'form-select io-select2', 'required', 'data-control'=>'select2', 'placeholder' => __('Role')]) }}
        </div>
    </div>

    <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('Task', __('Task').':', ['class' => 'form-label required']) }}
            {{ Form::select('task_id', $taskList, isset($scheduleActivity) ? $scheduleActivity->task_id : null, ['class' => 'form-select io-select2', 'required', 'data-control'=>'select2', 'placeholder' => __('Task')]) }}
        </div>
    </div>


    <!-- <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('what_do_next',__('messages.scheduleActivities.what_do_next').':' ,['class' => 'form-label required']) }}
            {{ Form::textarea('what_do_next', isset($scheduleActivity) ? $scheduleActivity->what_do_next : null, ['class' => 'form-control','placeholder' => __('messages.scheduleActivities.what_do_next'),'required','rows'=>'2']) }}
        </div>
    </div>

    <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('activity_status', __('messages.scheduleActivities.activity_status').':', ['class' => 'form-label required']) }}
            {{ Form::select('activity_status', $scheduleActivitiesStatuses, isset($scheduleActivity) ? $scheduleActivity->activity_status : null, ['class' => 'form-select io-select2','required','data-control'=>'select2','placeholder' => __('messages.scheduleActivities.activity_status')]) }}
        </div>
    </div>

    <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('activity_reason', __('messages.scheduleActivities.activity_reason').':', ['class' => 'form-label required']) }}
            {{ Form::text('activity_reason', isset($scheduleActivity) ? $scheduleActivity->activity_reason : null, ['class' => 'form-control ', 'placeholder' => __('messages.scheduleActivities.activity_reason')]) }}
        </div>
    </div> -->


    <!-- <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('equipment', __('Add Additional Equipment').':', ['class' => 'form-label required']) }}
            {{ Form::select('equipment_id', $equipments, isset($scheduleActivity) ? $scheduleActivity->equipment_id : null, ['class' => 'form-select io-select2','required','data-control'=>'select2','placeholder' => __('messages.scheduleActivities.equipment')]) }}
        </div>
    </div> -->
    <!-- <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('additionalequip[]', __('Add Additional Equipment').':', ['class' => 'form-label required']) }}
            {{ Form::select('additionalequip[]', $equipments, isset($scheduleActivity) ? $scheduleActivity->equipment_id : [], ['class' => 'form-select io-select2','required','data-control'=>'select2','multiple' => 'multiple', 'placeholder' => __('messages.scheduleActivities.equipment')]) }}
        </div>
    </div> -->
    <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('additionalequip[]', __('Add Additional Equipment').':', ['class' => 'form-label']) }}
            {{ Form::select('additionalequip[]', $equipments, isset($scheduleActivity) ? json_decode($scheduleActivity->additionalequip) : [], ['class' => 'form-select io-select2','data-control'=>'select2','multiple' => 'multiple', 'placeholder' => __('messages.scheduleActivities.equipment')]) }}
        </div>
    </div>

    <!-- <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('activity_status_popup', __('Status').':', ['class' => 'form-label']) }}
            <select id="activity_status_popup" name="activity_status_popup" class="form-select">
                <option value="1" >Pass</option>
                <option value="0">Fail</option>
            </select>
        </div>
    </div> -->

    <!-- <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('activities_result_type', __('Activity Result Type').':', ['class' => 'form-label']) }}
            <select id="activities_result_type" name="activities_result_type" class="form-select">
                <option>Select Status</option>
                <option value="0">Pass/Fail</option>
                <option value="1">Value Range</option>
            </select>
        </div>
    </div>

    <div id="valueRangeFields" style="display: none;" class="col-lg-6">
        <div class="mb-5">
            <label for="min_value" class="form-label">Min Value:</label>
            <input type="text" id="min_value" name="min_value" class="form-control">
        </div>
        <div class="mb-5">
            <label for="max_value" class="form-label">Max Value:</label>
            <input type="text" id="max_value" name="max_value" class="form-control">
        </div>
    </div> -->

    <!-- <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('activities_result_type', __('Activity Result Type').':', ['class' => 'form-label']) }}
            {{ Form::select('activities_result_type', ['' => 'Select Status', '0' => 'Pass/Fail', '1' => 'Value Range'], $scheduleActivity->activities_result_type ?? null, ['class' => 'form-select', 'id' => 'activities_result_type']) }}
        </div>
    </div>

    <div id="valueRangeFields" style="display: none;" class="col-lg-6">
        <div class="mb-5">
            <label for="min_value" class="form-label">Min Value:</label>
            <input type="text" id="min_value" name="min_value" class="form-control" value="{{ $scheduleActivity->min_value ?? '' }}">
        </div>
        <div class="mb-5">
            <label for="max_value" class="form-label">Max Value:</label>
            <input type="text" id="max_value" name="max_value" class="form-control" value="{{ $scheduleActivity->max_value ?? '' }}">
        </div>
    </div> -->

    <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('activities_result_type', __('Activity Result Type').':', ['class' => 'form-label']) }}
            {{ Form::select('activities_result_type', ['' => 'Select Status', '0' => 'Pass/Fail', '1' => 'Value Range', '2' => 'By lot no.'], $scheduleActivity->activities_result_type ?? null, ['class' => 'form-select', 'id' => 'activities_result_type']) }}
        </div>
    </div>


    <div id="valueRangeFields" style="display: none;" class="col-lg-6">
        <div class="mb-5">
            <label for="min_value" class="form-label">Min Value:</label>
            <input type="text" id="min_value" name="min_value" class="form-control" value="{{ $scheduleActivity->min_value ?? '' }}">
        </div>
        <div class="mb-5">
            <label for="max_value" class="form-label">Max Value:</label>
            <input type="text" id="max_value" name="max_value" class="form-control" value="{{ $scheduleActivity->max_value ?? '' }}">
        </div>
    </div>


    <!-- <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('activities_result_type', __('Activity Result Type').':', ['class' => 'form-label']) }}
            {{ Form::select('activities_result_type', ['' => 'Select Status', '0' => 'Pass/Fail', '1' => 'Value Range'], $scheduleActivity->activities_result_type ?? null, ['class' => 'form-select', 'id' => 'activities_result_type']) }}
        </div>
    </div>

    <div id="valueRangeFields" class="col-lg-6">
        <div class="mb-5" @if(isset($scheduleActivity) && $scheduleActivity->activities_result_type == '1') style="display: block;" @else style="display: none;" @endif>
            <label for="min_value" class="form-label">Min Value:</label>
            <input type="text" id="min_value" name="min_value" class="form-control" value="{{ $scheduleActivity->min_value ?? '' }}">
        </div>
        <div class="mb-5" @if(isset($scheduleActivity) && $scheduleActivity->activities_result_type == '1') style="display: block;" @else style="display: none;" @endif>
            <label for="max_value" class="form-label">Max Value:</label>
            <input type="text" id="max_value" name="max_value" class="form-control" value="{{ $scheduleActivity->max_value ?? '' }}">
        </div>
    </div> -->



    <div class="d-flex">
        {{ Form::submit(__('messages.common.save'),['class' => 'btn btn-primary me-2']) }}
        <a href="{{ route('equipments.index') }}" type="reset" class="btn btn-secondary">{{__('messages.common.discard')}}</a>
    </div>
</div>

@push('css-style')

@endpush
@push('js-scripts')
<script src="{{ asset('js/clinic_admin_fields.js') }}"></script>
<script>
    $(document).ready(function() {
        let lang = $('.currentLanguage').val()
        $('#frequency-date-time').flatpickr({
            "locale": lang,
            // enableTime: true,
            // minDate: new Date(),
            // maxDate: new Date(),
            dateFormat: 'Y-m-d',
            disableMobile: 'true',
        });

        // $('#frequency-date-time').datepicker({
        //     language: 'es-es',
        //     format: 'yyyy-mm-dd',
        //     // minDate:new Date(),
        //     // startDate: new Date(),
        //     todayHighlight: true,
        // })
    });
</script>
<script type="text/javascript">
    // document.addEventListener("DOMContentLoaded", function(event) {
    //     var activitiesResultType = document.getElementById('activities_result_type');
    //     var valueRangeFields = document.getElementById('valueRangeFields');

    //     // Show/hide valueRangeFields based on activities_result_type on page load
    //     if (activitiesResultType.value === '0') {
    //         valueRangeFields.style.display = 'none';
    //     } else if (activitiesResultType.value === '1') {
    //         valueRangeFields.style.display = 'block';
    //     }

    //     // Add event listener to change event for activities_result_type
    //     activitiesResultType.addEventListener('change', function() {
    //         if (this.value === '0') {
    //             valueRangeFields.style.display = 'none';
    //         } else if (this.value === '1') {
    //             valueRangeFields.style.display = 'block';
    //         }
    //     });
    // });

    // document.addEventListener("DOMContentLoaded", function(event) {
    //     var activitiesResultType = document.getElementById('activities_result_type');
    //     var valueRangeFields = document.getElementById('valueRangeFields');

    //     // Function to handle the visibility of valueRangeFields
    //     function handleValueRangeVisibility() {
    //         if (activitiesResultType.value === '0') {
    //             valueRangeFields.style.display = 'none';
    //         } else if (activitiesResultType.value === '1') {
    //             valueRangeFields.style.display = 'block';
    //         }
    //     }

    //     // Show/hide valueRangeFields based on activities_result_type on page load
    //     handleValueRangeVisibility();

    //     // Add event listener to change event for activities_result_type
    //     activitiesResultType.addEventListener('change', function() {
    //         handleValueRangeVisibility();
    //     });
    // });

    // document.addEventListener("DOMContentLoaded", function(event) {
    //     var activitiesResultType = document.getElementById('activities_result_type');
    //     var valueRangeFields = document.getElementById('valueRangeFields');
    //     // console.log('activitiesResultType'.activitiesResultType.value);
    //     // Function to handle the visibility of valueRangeFields
    //     function handleValueRangeVisibility() {
    //         if (activitiesResultType.value === '0') {
    //             valueRangeFields.style.display = 'none';
    //         } else if (activitiesResultType.value === '1') {
    //             valueRangeFields.style.display = 'block';
    //         }
    //     }

    //     // Show/hide valueRangeFields based on activities_result_type on page load
    //     handleValueRangeVisibility();

    //     // Add event listener to change event for activities_result_type
    //     activitiesResultType.addEventListener('change', function() {
    //         handleValueRangeVisibility();
    //     });
    // });


    $(document).ready(function() {
        // Initial check on page load
        toggleValueRangeFields();

        // Bind onchange event to activities_result_type select element
        $('#activities_result_type').on('change', function() {
            toggleValueRangeFields();
        });

        // Function to toggle visibility of valueRangeFields based on the selected value
        function toggleValueRangeFields() {
            var selectedValue = $('#activities_result_type').val();

            if (selectedValue === '1') {
                $('#valueRangeFields').show();
            } else {
                $('#valueRangeFields').hide();
            }
        }
    });


    // document.addEventListener("DOMContentLoaded", function(event) {
    //     var activitiesResultType = document.getElementById('activities_result_type');
    //     var valueRangeFields = document.getElementById('valueRangeFields');

    //     // Show/hide valueRangeFields based on activities_result_type on page load
    //     activitiesResultType.addEventListener('change', function() {
    //         if (this.value === '0') { // Pass/Fail selected
    //             valueRangeFields.style.display = 'none';
    //         } else if (this.value === '1') { // Value Range selected
    //             valueRangeFields.style.display = 'block';
    //         }
    //     });
    // });
</script>
@endpush