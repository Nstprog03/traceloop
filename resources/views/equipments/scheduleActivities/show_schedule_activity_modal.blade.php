<div class="modal fade" id="showScheduleActivityModal" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3>{{__('messages.scheduleActivities.schedule_activity')}} for <span id="activityName"></span></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            {{ Form::open(['route' => ['equipment.updateStatus'], 'method' => 'POST', 'files' => false,'id'=> 'showScheduleActivityForm']) }}
            @csrf
            <div class="modal-body">
                <table class="table  table-striped">
                    <tbody>
                        <tr id="equipmentName_row">
                            <th scope="row" width="30%">Equipment</th>
                            <td id="equipmentName"></td>
                        </tr>
                        <tr id="activityFrequency_row">
                            <th scope="row" width="30%">Activity Frequency</th>
                            <td id="activityFrequency"></td>
                        </tr>
                        {{--<tr id="frequencyDateTime_row">
                            <th scope="row" width="30%">Frequency DateTime</th>
                            <td id="frequencyDateTime"></td>
                        </tr>--}}
                        {{--<tr id="frequencyTime_row">
                            <th scope="row" width="30%">Frequency Time</th>
                            <td id="frequencyTime"></td>
                        </tr>--}}
                        {{--<tr id="whatDoNext_row">
                            <th scope="row" width="30%">What Do Next</th>
                            <td id="whatDoNext"></td>
                        </tr>--}}
                        <tr id="lastCompleted_row">
                            <th scope="row" width="30%">Last Completed</th>
                            <td id="lastCompleted"></td>
                        </tr>
                        <tr id="activity_status_row">
                            <th scope="row" width="30%">Activity Status</th>
                            <td id="activity_status"></td>
                        </tr>
                        {{--<tr id="activity_reason_row">
                            <th scope="row" width="30%">Activity Reason</th>
                            <td id="activity_reason"></td>
                        </tr>--}}
                        {{--<tr id="bill_of_lading_row">
                            <th scope="row" width="30%">Bill of Lading</th>
                            <td id="bill_of_lading"></td>
                        </tr>--}}
                        <tr id="equipment_fail_count_row">
                            <th scope="row" width="30%">Equipment Fail Count</th>
                            <td id="equipment_fail_count"></td>
                        </tr>
                    </tbody>
                </table>
                <h3>Forms</h3>
                <div class="accordion mb-5" id="accordionExample">
                    <!-- SOP Section -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingSOP">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSOP" aria-expanded="true" aria-controls="collapseSOP">
                                SOP
                            </button>
                        </h2>
                        <div id="collapseSOP" class="accordion-collapse collapse show" aria-labelledby="headingSOP" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <!-- iFrame for SOP -->
                                <iframe id="sopFrame" src="" width="100%" height="400px" frameborder="0"></iframe>
                            </div>
                        </div>
                    </div>
                    <!-- Task Section -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTask">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTask" aria-expanded="false" aria-controls="collapseTask">
                                Task
                            </button>
                        </h2>
                        <div id="collapseTask" class="accordion-collapse collapse" aria-labelledby="headingTask" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <p id="task"></p> <!-- Task name will be set dynamically -->
                            </div>
                        </div>
                    </div>
                </div>
               <div class="mb-3" id="consumableItemsDiv">
                    {{ Form::label('consumable_items', __('Consumable Items').':', ['class' => 'form-label']) }}
                    <select id="consumable_items" name="consumable_items" class="form-select" required></select>
                </div>

                <input type="hidden" name="schedule_activity_id" id="schedule_activity_id" class="form-control">
                <input type="hidden" name="equipment_id" id="equipment_id" class="form-control">
                <input type="hidden" name="manifest_id" id="manifest_id" class="form-control">
                <!-- <div class="mb-3">
                    {{ Form::label('additionalEquipList', __('Additional Equipment').':', ['class' => 'form-label']) }}
                    <ul id="additionalEquipList">
                    </ul>
                </div> -->

                <div class="mb-3" id="additionalEquipListDiv">
                    {{ Form::label('additionalEquipList', __('Additional Equipment').':', ['class' => 'form-label']) }}
                    <div id="additionalEquipList">
                        <!-- Comma-separated list items will be populated dynamically using JavaScript -->
                    </div>
                </div>

                <div class="mb-5">
                    {{ Form::label('notes', __('messages.scheduleActivities.notes').':', ['class' => 'form-label']) }}
                    {{ Form::text('notes', null, ['class' => 'form-control', 'id' => 'notes', 'placeholder' =>  __('messages.scheduleActivities.notes')]) }}
                </div>
                <div class="mb-3" id=pastDateTimeDiv>
                    {{ Form::checkbox('pastDateTime', 1, false, ['class' => 'form-check-input', 'id' => 'pastDateTime']) }}
                    {{ Form::label('pastDateTime', __('Past Date'), ['class' => 'form-label']) }}
                    
                </div>
                <!-- <div class="mb-3">
                    <label for="pastDate" class="form-label">{{ __('Past Date') }}</label>
                    <input type="text" class="form-control" id="pastDate" name="pastDate" placeholder="{{ __('Enter Date') }}">
                </div> -->
                <div class="mb-3" id="schedule_timeDiv">
                    <label for="schedule_time" class="form-label">{{ __('Schedule Time') }}</label>
                    <input type="text" class="form-control" id="schedule_time" name="schedule_time" placeholder="{{ __('Enter Date and Time') }}">
                </div>

                <!-- <div class="mb-3">
                    {{ Form::label('activity_status_popup', __('Status').':', ['class' => 'form-label']) }}
                    <select id="activity_status_popup" name="activity_status_popup" class="form-select">
                        <option>Select Status</option>
                        <option value="1">Pass</option>
                        <option value="2">Fail</option>
                    </select>
                </div> -->
                <!-- <div class="mb-3">
                    {{ Form::label('activity_status_popup', __('Status').':', ['class' => 'form-label']) }}
                    <select id="activity_status_popup" name="activity_status_popup" class="form-select">
                        <option>Select Status</option>
                        <option value="1">Pass</option>
                        <option value="0">Fail</option>
                    </select>
                </div> -->

                <!-- Text box for Value Range -->
                <!-- <div class="mb-3">
                    {{ Form::label('value_range', __('Value Range').':', ['class' => 'form-label']) }}
                    <input type="text" name="value_range" id="value_range" class="form-control" placeholder="Enter Value Range">
                    <input type="hidden" name="equipment_id" id="equipment_id" class="form-control">
                </div> -->

                <!-- <div class="mb-3">
                    <input type="radio" id="showValueRange" name="selection" value="value_range">
                    <label for="showValueRange">Select Value Range</label><br>
                    <input type="radio" id="showStatus" name="selection" value="status" checked>
                    <label for="showStatus">Select Status</label><br>
                </div>
                <div class="mb-3" id="valueRangeDiv" style="display: none;">
                    {{ Form::label('value_range', __('Value Range').':', ['class' => 'form-label']) }}
                    <input type="text" name="value_range" id="value_range" class="form-control" placeholder="Enter Value Range">
                    <input type="hidden" name="equipment_id" id="equipment_id" class="form-control">
                </div>
                <div class="mb-3" id="statusDiv">
                    {{ Form::label('activity_status_popup', __('Status').':', ['class' => 'form-label']) }}
                    <select id="activity_status_popup" name="activity_status_popup" class="form-select">
                        <option value="1" selected>Pass</option>
                        <option value="0">Fail</option>
                    </select>
                </div> -->

                <div class="mb-3" id="valueRangeDiv" style="display: none;">
                    {{ Form::label('value_range', __('Value Range').':', ['class' => 'form-label']) }}
                    <input type="text" name="value_range" id="value_range" class="form-control" placeholder="Enter Value Range">
                    <input type="hidden" name="equipment_id" id="equipment_id" class="form-control">

                    <!-- consumer id only if select option by lot number -->
                    <input type="hidden" name="activities_result_type" id="activities_result_type" class="form-control">

                    <input type="hidden" name="consumable_item_id" id="consumable_item_id" class="form-control">                    
                </div>

                <div class="mb-3" id="statusDiv">
                    {{ Form::label('activity_status_popup', __('Status').':', ['class' => 'form-label']) }}
                    <select id="activity_status_popup" name="activity_status_popup" class="form-select">
                        <option value="">Select Status</option>
                        <option value="1">Pass</option>
                        <option value="0">Fail</option>
                    </select>
                </div>

                <div class="mb-3" id="product_donor_safety">
                    {{ Form::checkbox('product_donor_safety', 1, false, ['class' => 'form-check-input', 'id' => 'product_donor_safety']) }}
                    {{ Form::label('product_donor_safety', __('investigate for the production/donor safety'), ['class' => 'form-label']) }}
                    
                </div>
            </div>
            <!-- <div class="modal-footer pt-0">
                {{ Form::button(__('messages.scheduleActivities.save'),['class' => 'btn btn-primary m-0', 'id' => 'mark-as-completed-btn']) }}
                {{ Form::button(__('messages.common.discard'),['class' => 'btn btn-secondary my-0 ms-5 me-0','data-bs-dismiss'=>'modal']) }}
            </div> -->
            <div class="modal-footer pt-0">
                {{ Form::button(__('messages.scheduleActivities.save'), ['class' => 'btn btn-primary m-0', 'id' => 'mark-as-completed-btn']) }}
                {{ Form::button(__('Ready to Ship'), ['class' => 'btn btn-success m-0 ready-to-ship-btn', 'id' => 'mark-as-completed-btn', 'style' => 'display: none;']) }}
                {{ Form::button(__('messages.common.discard'), ['class' => 'btn btn-secondary my-0 ms-5 me-0', 'data-bs-dismiss' => 'modal']) }}
            </div>
            {{ Form::close() }}
            <div id="activityLogTable"></div>
        </div>
    </div>
</div>

<!-- <script type="text/javascript">
    $('input[type="radio"]').on('change', function() {
        let selectedValue = $(this).val();

        // Hide the value range div by default
        $('#valueRangeDiv').hide();
        $('#statusDiv').hide();

        // Show the value range div if the "Show Value Range" radio button is selected
        if (selectedValue === 'value_range') {
            $('#valueRangeDiv').show();
        }
        
        // Show the status div if the "Show Status" radio button is selected
        if (selectedValue === 'status') {
            $('#statusDiv').show();
        }
    });
</script> -->