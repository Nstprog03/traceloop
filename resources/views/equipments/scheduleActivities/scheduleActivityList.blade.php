@extends('layouts.app')
@section('title')
    {{__('messages.equipments')}}
@endsection
@section('content')
    <div class="container-fluid">
        @include('flash::message')
        <div class="d-flex flex-column">
            <!-- back btn and search bar and pagination -->
            <div class="row">
                <div class="col-md-6">
                </div>
                <div class="col-md-6 text-end">
                    <a type="button" class="btn btn-outline-primary float-end" href="{{ route('equipments.index') }}">
                        {{ __('messages.common.back') }}
                    </a>
                </div>
            </div>
            <table class="table" id="tableList">
                <thead>
                    <tr>
                        <th>EQUIPMENT</th>
                        <th>ACTIVITY NAME</th>
                        <th>ACTIVITY FREQUENCY</th>
                        <th>MIN VALUE</th>
                        <th>MAX VALUE</th>
                        <th>VALUE RANGE</th>
                        <th>FREQUENCY DATETIME</th>
                        <th>FREQUENCY TIME</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $row)
                        <tr>
                            <td>{{ $row->equipmentName }}</td>
                            <td>{{ $row->activity_name }}</td>
                            <td>
                                <div class="d-flex justify-content-left">
                                    <?php $activity_frequency=['daily' => 'Daily', 'weekly' => 'Weekly', 'monthly' => 'Monthly', 'yearly' => 'Yearly', 'every_two_years' => 'Semi Annual', 'twice_a_year' => 'Bi Annual']?>
                                    @if($row->activity_frequency)
                                        {{ $activity_frequency[$row->activity_frequency]??'-' }}
                                    @endif
                                </div>
                            </td>
                            <td>{{ $row->min_value }}</td>
                            <td>{{ $row->max_value }}</td>
                            <td>{{ $row->value_range }}</td>
                            <td>{{ $row->frequency_date_time }}</td>
                            <td>{{ $row->frequency_time }}</td>
                            <td>
                                <div class="d-flex justify-content-center">
                                    <a href="javascript:void(0)" title="{{__('messages.scheduleActivities.show_schedule_activity') }}"
                                    class="btn px-1 text-info fs-2 ps-0 showScheduleActivity" id="showScheduleActivity" data-target="#showScheduleActivityModal" data-id="{{ $row->id }}">
                                    <i class="fa fa-calendar" aria-hidden="true"></i>
                                    </a>
                                    <a href="{{ route('equipment.scheduleActivityEdit', $row->id)  }}" title="{{__('messages.common.edit') }}"
                                    class="btn px-1 text-primary fs-2 ps-0" style="padding-top: 0.563rem !important;">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <a href="javascript:void(0)" title="{{__('messages.common.delete')}}" data-id="{{ $row->id }}" wire:key="{{$row->id}}"
                                    class="schedule-activity-delete-btn btn px-1 text-danger fs-2 ps-0">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <?php /* <livewire:schedule-activities-table/> */?>
        </div>

        @include('equipments.scheduleActivities.show_schedule_activity_modal')
        <div class="modal fade" id="confirmationModal" tabindex="-1" role="dialog" aria-labelledby="confirmationModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="confirmationModalLabel">Confirmation</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        The Entered Value is Outside Acceptable Range, Do you Wish to Proceed?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" id="confirmCloseButtonsublot" data-dismiss="modal">No</button>
                        <button type="button" class="btn btn-primary" id="confirmProceed">Yes</button>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
@push('js-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- <script type="text/javascript">
    $(document).ready(function () {
        // Initialize the datepicker
        $('#pastDate').datepicker({
            dateFormat: 'yy-mm-dd',
            changeMonth: true,
            changeYear: true,
        });

        // Hide the datepicker initially
        $('#pastDate').hide();

        // Add a change event listener to the checkbox
        $('#pastDateTime').change(function () {
            // Toggle the visibility of the datepicker based on the checkbox state
            if ($(this).is(':checked')) {
                $('#pastDate').show();
            } else {
                $('#pastDate').hide();
            }
        });
    });
</script> -->
<script type="text/javascript">
    $(document).ready(function () {
        $('#tableList').DataTable({
            "ordering": true,
            "order": [],
            "columnDefs": [
                { "orderable": false, "targets": -1 }
            ]
        });
        // Initialize Flatpickr for the schedule_time input field
        flatpickr("#schedule_time", { enableTime: true, dateFormat: "Y-m-d H:i" });

        // Add a change event listener to the checkbox
        $('#pastDateTime').change(function () {
            // Toggle the visibility of the entire div based on the checkbox state
            if ($(this).is(':checked')) {
                $('#schedule_timeDiv').show(); // Show the entire div
            } else {
                $('#schedule_timeDiv').hide(); // Hide the entire div
            }
        });

        // Initially hide the entire div when the page loads
        if (!$('#pastDateTime').is(':checked')) {
            $('#schedule_timeDiv').hide();
        }
    });
</script>
    <script>

        function getActivityLabel(activityType) {
            switch (activityType) {
                case 1:
                    return 'Store';
                case 2:
                    return 'Edit';
                case 3:
                    return 'Mark as Completed';
                default:
                    return 'Unknown';
            }
        }

        function populateActivityLogTable(logData, activityStatus) {
            console.log(logData);
            // console.log(activityStatus);
            let tableHTML = '<table class="table table-striped">';
            tableHTML += '<thead><tr><th>Created Date</th><th>Notes</th><th>Activity Type</th><th>Consumable Items</th><th>Activity Status</th><th>Value Range</th><th>Performed By</th></tr></thead>';
            tableHTML += '<tbody>';

            logData.forEach(function(log) {
                if(log.consumable_items_name==='needle_lot_number'){
                    log.consumable_items_name = "Needle";
                }else if(log.consumable_items_name==='AC_lot_number'){
                    log.consumable_items_name = "AC";
                }else if(log.consumable_items_name==='saline_lot_number'){
                    log.consumable_items_name = "Saline";
                }else if(log.consumable_items_name==='fenwal_kit_lot_number'){
                    log.consumable_items_name = "Fenwal kit";
                }else if(log.consumable_items_name==='bottle_lot_number'){
                    log.consumable_items_name = "Bottle";
                }
                
                tableHTML += '<tr>';
                // tableHTML += '<td>' + formatDate(log.created_at) + '</td>'; // Format the date here
                tableHTML += '<td>' + (log.pastDate ? formatDate(log.pastDate) : formatDate(log.created_at)) + '</td>';

                // tableHTML += '<td>' + log.notes + '</td>';
                tableHTML += '<td>' + (log.notes ? log.notes : '--') + '</td>';
                tableHTML += '<td>' + getActivityLabel(log.activity_type) + '</td>';
                tableHTML += '<td>' + (log.consumable_items_name == null || log.consumable_items_name == 'null' ? '' : log.consumable_items_name) + '</td>';
                // tableHTML += '<td>' + log.activity_status_popup + '</td>';
                if (log.activity_status_popup === 0) {
                    tableHTML += '<td>Fail</td>';
                } else if (log.activity_status_popup === 1) {
                    tableHTML += '<td>Pass</td>';
                } else {
                    tableHTML += '<td>--</td>'; // Display '--' for null or other values
                }
                // tableHTML += '<td>' + log.value_range + '</td>';
                tableHTML += '<td>' + (log.value_range ? log.value_range : '--') + '</td>';
                tableHTML += '<td>' + log.created_by + '</td>';
                tableHTML += '</tr>';
            });

            tableHTML += '</tbody></table>';

            $('#activityLogTable').html(tableHTML);
        }


        // Function to format date as dd/mm/yyyy
        // function formatDate(dateString) {
        //     const date = new Date(dateString);
        //     const day = date.getDate().toString().padStart(2, '0');
        //     const month = (date.getMonth() + 1).toString().padStart(2, '0');
        //     const year = date.getFullYear();
        //     return day + '/' + month + '/' + year;
        // }

        function formatDate(dateTime) {
            if (!dateTime) return '';
            
            let formattedDate = new Date(dateTime);
            let options = { 
                year: 'numeric',
                month: '2-digit',
                day: '2-digit',
                hour: 'numeric',
                minute: 'numeric',
            };
            
            return formattedDate.toLocaleString('en-US', options);
        }

        $('.showScheduleActivity').click(function () {
            $("#activities_result_type").val('');
            $("#consumable_item_id").val('');
            $("#value_range").val('');
            var itemId = $(this).data('id');
            $('#schedule_activity_id').val(itemId);
            // console.log(itemId);
            $.ajax({
                type: 'GET',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
                data: {
                    schedule_activity_id: itemId,
                },
                cache: false,
                url: route('equipment.scheduleActivity'),
                success: function (response) {
                    let status = '';
                    if(response && response.success) {
                        if(response.data) {
                            let manifestsId = response.data.schedule_activities.manifests_id;
                            if (response && response.data && response.data.schedule_activities &&  response.data.schedule_activities.equipmentName) {
                                $('#equipmentName_row #equipmentName').text(response.data.schedule_activities.equipmentName);
                                $('#showScheduleActivityModal #equipment_id').val(response.data.schedule_activities.equipment_id);
                            }
                            
                            if (response.data.schedule_activities.manifests_id == '' || response.data.schedule_activities.manifests_id == null) {
                                $('#activityName').text(response.data.schedule_activities.activity_name);
                                if (response && response.data && response.data.schedule_activities && response.data.schedule_activities.equipements && response.data.schedule_activities.equipements.fail_number) {
                                    $('#equipment_fail_count').text(response.data.schedule_activities.equipements.fail_number);
                                }
                                
                                $('#activityFrequency').text(response.data.schedule_activities.activity_frequency);
                                $('#whatDoNext').text(response.data.schedule_activities.what_do_next);
                                // $('#lastCompleted').html(response.data.schedule_activities.last_completed);
                                if(response.data.lastCompleted != null && response.data.lastCompleted != '') {
                                    $('#lastCompleted').html(response.data.lastCompleted.lastCompleted);
                                    initReadMore($('#lastCompleted'));
                                }
                                // initReadMore($('#lastCompleted'));
                                $('#frequencyDateTime').text(response.data.schedule_activities.frequency_date_time);
                                $('#frequencyTime').text(response.data.schedule_activities.frequency_time);
                                var url_sop = '{{url('admin/forms/{form}/tasks/{equipment_id}-schedule_activity-{taskId}')}}';

                                // Replace placeholders with actual values
                                var formId = response.data.schedule_activities.form_id;   // Example: form ID

                                // Use the replace function
                                var finalUrlSOP = url_sop.replace('{form}', formId).replace('{taskId}', response.data.schedule_activities.id).replace('{equipment_id}', response.data.schedule_activities.equipment_id);
                                if(response.data.submission_data !== ''){
                                    var urlsop = '{{route('forms.submissions.load')}}';
                                    var finalUrlSOP = urlsop+'/'+response.data.submission_data;
                                }
                                $('#sopFrame').attr('src', finalUrlSOP);

                                var taskIdsString = response.data.schedule_activities.taskIds;

                                if (taskIdsString) {
                                    taskIdsArray = taskIdsString.split(',');

                                    // Clear previous task forms if any
                                    $('#task').html('');

                                    // Loop through taskIds and create iframes
                                    taskIdsArray.forEach(function(taskId) {
                                        var url_task = '{{url('admin/forms/{form}/tasks/{schedule_activity_id}-schedule_activity_task-{taskId}/')}}';

                                        // Replace placeholders with actual values
                                        var formId = response.data.schedule_activities.form_id;   // Example: form ID

                                        var data_task = JSON.parse(response.data.submission_data_task);

                                        // Use the replace function
                                        var finalUrl = url_task.replace('{form}', formId).replace('{taskId}', taskId).replace('{schedule_activity_id}', response.data.schedule_activities.id);

                                        if (data_task[taskId]) {
                                            var finalUrl = '{{url('admin/forms-submissions-load/')}}'+'/'+data_task[taskId];
                                        }

                                        $('#task').append('<iframe src="'+finalUrl+'" width="100%" height="400px" frameborder="0"></iframe><br>');
                                    });
                                }   
                                $('#notes').val(response.data.schedule_activities.notes);
                                $('#activity_reason').html(response.data.schedule_activities.activity_reason);
                                if(response.data.schedule_activities.activity_status == 1 || response.data.schedule_activities.activity_status == '1') {
                                    status = 'Pass';
                                } else {
                                    status = 'Fail';
                                }

                                // $('#activity_status_popup').val(response.data.schedule_activities.activity_status);
                                if (response && response.data && response.data.schedule_activities && response.data.schedule_activities.equipements && response.data.schedule_activities.equipements.id) {
                                    $('#equipment_id').val(response.data.schedule_activities.equipements.id);
                                }
                                
                                $('#activities_result_type').val(response.data.schedule_activities.activities_result_type);
                                let activityStatus = response.data.schedule_activities.activity_status;
                                
                                if (response.data && response.data.schedule_activities_log) {
                                    let activityLogData = response.data.schedule_activities_log;
                                    // Call the function with both sets of data
                                    populateActivityLogTable(activityLogData, activityStatus);

                                    const latestActivityLog = response.data.schedule_activities_log[0];

                                    if (latestActivityLog) {
                                        if (latestActivityLog.activity_status_popup != undefined) {
                                            $('#activity_status_popup').val(response.data.schedule_activities.activity_status_popup);
                                        }
                                        if (latestActivityLog.value_range != undefined) {
                                            $('#value_range').val(latestActivityLog.value_range);
                                        }
                                    }
                                }

                                var consumableItemsDropdown = $('#consumable_items');
                                consumableItemsDropdown.empty(); // Clear previous options

                                var taskId = response.data.taskId;
                                console.log("taskId");
                                console.log(taskId);

                                // Add a default option
                                consumableItemsDropdown.append('<option value="">Select Consumable Item</option>');

                                // Loop through consumableItems data and add options
                                $.each(response.data.consumableItems, function (index, consumableItem) {
                                    var isRefractrol = false;
                                    var mappedName = response.data.consumableItemsMapping[consumableItem.fields];
                                    var sublot_no = (consumableItem.sublot_number ?? 0);
                                    if(consumableItem.fields == 'refractrol_(n)_lot_number' || consumableItem.fields == 'refractrol_(a)_lot_number' || consumableItem.fields == 'refractrol_(h)_lot_number' || consumableItem.fields == 'hematacheck_(a)_lot_number' || consumableItem.fields == 'hematacheck_(n)_lot_number' || consumableItem.fields == 'hematacheck_(h)_lot_number') {
                                        isRefractrol = true;
                                        if(sublot_no == 0) {
                                            sublot = '(No Sublot Found)';
                                        } else {
                                            date = consumableItem.sublot_expire_date ?? '';
                                            if(date != '') {
                                                sublot = '(Sublot #' + (consumableItem.sublot_number ?? 0) + ', Expire Date: ' + formatDateToMDY(date) + ')';
                                            }
                                        }
                                    } else {
                                        sublot = '';
                                    }

                                    var displayName = mappedName + ' (Lot # ' + consumableItem.number + ') ' + sublot;

                                    if (consumableItem.fields === 'refractrol_(n)_lot_number' || 
                                        consumableItem.fields === 'refractrol_(a)_lot_number' || 
                                        consumableItem.fields === 'refractrol_(h)_lot_number' || consumableItem.fields === 'hematacheck_(a)_lot_number' || consumableItem.fields === 'hematacheck_(n)_lot_number' || consumableItem.fields === 'hematacheck_(h)_lot_number') {
                                            
                                        if (consumableItem.in_use == '1' && consumableItem.sublot_open == '1') {
                                            consumableItemsDropdown.append('<option data-refractrol="' + isRefractrol + '" data-min="' + consumableItem.min_value + '" data-max="' + consumableItem.max_value + '" value="' + consumableItem.id + '">' + displayName + '</option>');
                                        } 
                                    } else {
                                        consumableItemsDropdown.append('<option data-refractrol="' + isRefractrol + '" data-min="' + consumableItem.min_value + '" data-max="' + consumableItem.max_value + '" value="' + consumableItem.id + '">' + displayName + '</option>');
                                    }
                                });

                                $('#activity_status').html(status);
                                let additionalEquipIds = response.data.schedule_activities.additionalequip;
                                $.ajax({
                                    type: 'GET',
                                    dataType: 'json',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                                    },
                                    data: {
                                        schedule_activity_id: itemId,
                                        equipment_ids: additionalEquipIds,
                                        fetch_additional_equip: true, 
                                    },
                                    cache: false,
                                    url: route('equipment.additionalEquip'),
                                    success: function (equipResponse) {
                                        if (equipResponse && equipResponse.success) {
                                            let additionalEquipList = $('#additionalEquipList');
                                            additionalEquipList.empty(); // Clear existing content

                                            if (equipResponse.data && equipResponse.data.additional_equip) {
                                                let additionalEquip = equipResponse.data.additional_equip;
                                                let equipNames = additionalEquip.map(equip => equip.name);
                                                let commaSeparatedList = equipNames.join(', ');
                                                additionalEquipList.text(commaSeparatedList);
                                            } else {
                                                additionalEquipList.text('No additional equipment available');
                                            }
                                        }
                                    },
                                    error: function (xhr, status, error) {
                                        console.error('Additional Equipment AJAX Error:', error);
                                    },
                                });

                                let activitiesResultType = response.data.schedule_activities.activities_result_type;

                                if (activitiesResultType === 1 || activitiesResultType === 2) {
                                    $('#valueRangeDiv').show();
                                    $('#statusDiv').hide();
                                } else if (activitiesResultType === 0) {
                                    $('#valueRangeDiv').hide();
                                    $('#statusDiv').show();
                                }
                            }
                            else{
                                $('#activity_reason').html(response.data.schedule_activities.activity_name);
                                $('#manifest_id').val(manifestsId);
                                $('#bill_of_lading').text(response.data.schedule_activities.notes);
                            }

                            // let manifestsId = response.data.schedule_activities.manifests_id;
                            // Check the value of manifestsId and show/hide rows accordingly
                            if (manifestsId) {
                                $('#equipmentName_row').hide();
                                $('#activityFrequency_row').hide();
                                $('#frequencyDateTime_row').hide();
                                $('#frequencyTime_row').hide();
                                $('#whatDoNext_row').hide();
                                $('#lastCompleted_row').hide();
                                $('#form_row').hide();
                                $('#activity_status_row').hide();
                                $('#consumableItemsDiv').hide();
                                $('#additionalEquipListDiv').hide();
                                $('#pastDateTimeDiv').hide();
                                $('#schedule_timeDiv').hide();
                                $('#statusDiv').hide();
                                $('#mark-as-completed-btn').hide();
                                $('.ready-to-ship-btn').show();
                            } 
                            $('#showScheduleActivityModal').modal('show').appendTo('body');
                        }
                    }
                },
                // error: function(){
                //     $('#showScheduleActivityModal').modal('hide');
                // },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                    $('#showScheduleActivityModal').modal('hide');
                },
            }) 
        })

        function formatDateToMDY(dateString) {
            // Create a Date object from the input string
            var date = new Date(dateString);
            
            // Extract month, day, and year
            var month = date.getMonth() + 1; // Months are 0-based, so we add 1
            var day = date.getDate();
            var year = date.getFullYear();
            
            // Format month and day with leading zeros if needed
            var formattedMonth = month < 10 ? '0' + month : month;
            var formattedDay = day < 10 ? '0' + day : day;
            
            // Return the formatted date in m/d/Y format
            return formattedMonth + '/' + formattedDay + '/' + year;
        }

        function initReadMore(element) {
            var content = element.html();
            var maxLength = 100;

            if (content.length > maxLength) {
                var shortContent = content.substring(0, maxLength);
                var longContent = content.substring(maxLength);

                element.html(shortContent + '<span class="read-more-content">' + longContent + '</span>' + '<br><a href="#" class="read-more-link">Read more</a>');

                var readMoreLink = element.find('.read-more-link');
                var readMoreContent = element.find('.read-more-content');

                readMoreContent.hide();

                readMoreLink.click(function (e) {
                    e.preventDefault();
                    readMoreContent.slideToggle();
                    readMoreLink.text(function () {
                        return readMoreContent.is(":visible") ? "Read less" : "Read more";
                    });

                    if (readMoreContent.is(":visible")) {
                        // Scroll to the expanded content
                        $('html, body').animate({
                            scrollTop: element.offset().top
                        }, 500);
                    }
                });
            }
        }

        // listenClick('#mark-as-completed-btn', function (event) {
        //     $.ajax({
        //         type: 'POST',
        //         headers: {
        //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
        //         },
        //         data: $('#showScheduleActivityForm').serialize(),
        //         cache: false,
        //         url: route('equipment.updateStatus'),
        //         success: function (response) {
        //             if(response && response.success) {
        //                 if(response.data) {
        //                     $('#showScheduleActivityModal').modal('hide');
        //                 }
        //                 displaySuccessMessage(response.message);
        //             }
        //         },
        //         error: function(){
        //             $('#showScheduleActivityModal').modal('hide');
        //         },
        //     })
        // })

        // $('#mark-as-completed-btn').on('click', function(event) {
        //     event.preventDefault(); // Prevent the default form submission

        //     // Perform your form submission via AJAX
        //     $.ajax({
        //         type: 'POST',
        //         headers: {
        //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
        //         },
        //         data: $('#showScheduleActivityForm').serialize(),
        //         cache: false,
        //         url: route('equipment.updateStatus'),
        //         success: function(response) {
        //             if (response && response.success) {
        //                 if (response.data) {
        //                     $('#showScheduleActivityModal').modal('hide');
        //                 }
        //                 displaySuccessMessage(response.message);
        //             }
        //         },
        //         error: function() {
        //             $('#showScheduleActivityModal').modal('hide');
        //         },
        //     }).done(function(response) {
        //         // Check if the response indicates that the value is outside the acceptable range
        //         if (response && response.outside_range) {
        //             // If the condition is true, show the confirmation modal
        //             $('#confirmationModal').modal('show');
        //             $('#showScheduleActivityModal').modal('hide');

        //             // Add click event listeners to the modal buttons
        //             $('#confirmProceed').on('click', function() {
        //                 // If 'Yes' is clicked, proceed with the AJAX request
        //                 $('#confirmationModal').modal('hide'); // Hide the modal
        //                 // Submit the form
        //             });
        //         }
        //     });
        // });

        // $('#mark-as-completed-btn').on('click', function(event) {
        //     event.preventDefault(); // Prevent the default form submission

        //     // Perform your form submission via AJAX
        //     $.ajax({
        //         type: 'POST',
        //         headers: {
        //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
        //         },
        //         data: $('#showScheduleActivityForm').serialize(),
        //         cache: false,
        //         url: route('equipment.updateStatus'),
        //         success: function(response) {
        //             // console.log(response);
        //             // return false;
        //             if (response && response.outside_range === true) {
        //                 // console.log("charly");
        //                 // If the value is outside the acceptable range, show the confirmation modal
        //                 $('#confirmationModal').modal('show');
        //                 $('#showScheduleActivityModal').modal('hide');

        //                 // Add click event listener to the "Yes" button in the confirmation modal
        //                 $('#confirmProceed').on('click', function() {
        //                     // If 'Yes' is clicked, proceed with the AJAX request
        //                     $('#confirmationModal').modal('hide'); // Hide the modal

        //                     // Submit the form again
        //                     $('#mark-as-completed-btn').trigger('click');
        //                 });
        //             } else {
        //                 // Execute the remaining code
        //                 // For example, you can show a success message here
        //                 displaySuccessMessage(response.message);
        //             }
        //         },
        //         error: function() {
        //             $('#showScheduleActivityModal').modal('hide');
        //         },
        //     });
        // });

        // var isRetry = false; // Flag to track if it's a retry after confirmation

        // $('#mark-as-completed-btn').on('click', function(event) {
        //     event.preventDefault(); // Prevent the default form submission

        //     // Perform your form submission via AJAX
        //     $.ajax({
        //         type: 'POST',
        //         headers: {
        //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
        //         },
        //         data: $('#showScheduleActivityForm').serialize(),
        //         cache: false,
        //         url: route('equipment.updateStatus'),
        //         success: function(response) {
        //             // console.log(response);
        //             // return false;
        //             if (response && response.outside_range === true && !isRetry) {
        //                 // If the value is outside the acceptable range and it's not a retry, show the confirmation modal
        //                 $('#confirmationModal').modal('show');
        //                 $('#showScheduleActivityModal').modal('hide');
        //             } else {
        //                 // Execute the remaining code
        //                 // For example, you can show a success message here
        //                 displaySuccessMessage(response.message);
        //             }
        //         },
        //         error: function() {
        //             $('#showScheduleActivityModal').modal('hide');
        //         },
        //     });
        // });

        // // Add click event listener to the "Yes" button in the confirmation modal
        // $('#confirmProceed').on('click', function() {
        //     // If 'Yes' is clicked, set the flag to true and trigger the form submission again
        //     isRetry = true;
        //     $('#confirmationModal').modal('hide'); // Hide the modal
        //     $('#mark-as-completed-btn').trigger('click');
        // });

        $('#mark-as-completed-btn').on('click', function(event) {
            var min_range = $('#consumable_items option:selected').data('min');
            var max_range = $('#consumable_items option:selected').data('max');
            var refractrol = $('#consumable_items option:selected').data('refractrol');
            var value_range = $('#value_range').val();
            var isProcess = false;

            if ((value_range < min_range || value_range > max_range) && refractrol == true){
                Swal.fire({
                    title: "Confirmation",
                    text: "This is a Failing Value, are you sure you wish to proceed?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes",
                    cancelButtonText: "No",
                }).then((result) => {
                    if (result.isConfirmed) {
                        event.preventDefault();
                        $.ajax({
                            type: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                            },
                            data: $('#showScheduleActivityForm').serialize(),
                            cache: false,
                            url: route('equipment.updateStatus'),
                            success: function(response) {
                                // console.log(response);
                                if (response && response.outside_range === true) {
                                    // If the value is outside the acceptable range, show the confirmation modal
                                    $('#confirmationModal').modal('show');
                                    $('#showScheduleActivityModal').modal('hide');
                                } else {
                                    displaySuccessMessage(response.message);
                                }
                            },
                            error: function() {
                                $('#showScheduleActivityModal').modal('hide');
                            },
                        });
                    }
                });
            } else {
                event.preventDefault();
                $.ajax({
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    },
                    data: $('#showScheduleActivityForm').serialize(),
                    cache: false,
                    url: route('equipment.updateStatus'),
                    success: function(response) {
                        if (response && response.outside_range === true) {
                            // If the value is outside the acceptable range, show the confirmation modal
                            $('#confirmationModal').modal('show');
                            $('#showScheduleActivityModal').modal('hide');
                        } else {
                            location.reload();
                            displaySuccessMessage(response.message);
                        }
                    },
                    error: function() {
                        $('#showScheduleActivityModal').modal('hide');
                    },
                });
            }
        });

        // Add click event listener to the "Yes" button in the confirmation modal
        $('#confirmProceed').on('click', function() {
            // If 'Yes' is clicked, proceed with the AJAX request
            $('#confirmationModal').modal('hide'); // Hide the modal
            
            $.ajax({
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
                data: $('#showScheduleActivityForm').serialize() + '&retry=true', // Add a parameter to indicate it's a retry
                cache: false,
                url: route('equipment.updateStatus'),
                success: function(response) {
                    displaySuccessMessage(response.message);
                },
                error: function() {
                    // Handle error if needed
                },
            });
        });

        $('#confirmCloseButtonsublot').click(function() {
            $('#confirmationModal').modal('hide'); // Close the modal
          });

        listenClick('.schedule-activity-delete-btn', function (event) {
            let scheduleActivityRecordId = $(event.currentTarget).data('id')
            deleteItem(route('equipment.scheduleActivityDelete', scheduleActivityRecordId), Lang.get('messages.scheduleActivities.activity_name'))
        });

        $("#consumable_items").on("change",function(){
            var consumable_items_id = $(this).val();
            $("#consumable_item_id").val(consumable_items_id);
        });
    </script>
@endpush

@push('css-style')
    <style>
        #activityLogTable{
            overflow: auto;
        }
    </style>
@endpush