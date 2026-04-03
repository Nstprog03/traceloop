@extends('layouts.app')
@section('title')
    {{__('messages.equipments')}}
@endsection
@section('content')
    <div class="container-fluid">
        @include('flash::message')
        <div class="d-flex flex-column">
            <livewire:equipment-table/>
        </div>
    </div>

    <div class="modal" tabindex="-1" role="dialog" id="createIssueModal">
        <div class="modal-dialog" role="document">
            <form id="createEquipmentIssue">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Create Equipment Issue</h5>
                    </div>
                    <div class="modal-body">
                        <div class="form-group mb-3">
                            <label>Select Equipment</label>
                            <select name="equipment_id_for_issue" id="equipment_id_for_issue" required class="form-control form-select">
                                <option value="">Select Equipment</option>
                                @if($getAllEquipments->count() > 0)
                                @foreach($getAllEquipments as $getAllEquipment)
                                    <option value="{{$getAllEquipment->id}}">{{$getAllEquipment->name}}</option>
                                @endforeach
                                @endif
                            </select>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label>Enter Note</label>
                            <textarea required name="issue_note" class="form-control" rows="5"></textarea>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label>Target Date</label>
                            <input type="text" name="date" class="form-control" id="issue_date">
                        </div>
                        
                        <div class="form-group mb-3">
                            <label>Activity Id</label>
                            <select name="activity_id" id="activity_id" required class="form-control form-select">
                                <option value="">Select Activity</option>
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Create</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="modal" tabindex="-1" role="dialog" id="infoModal">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Equipment Info</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <table class="table"> 
                        <tr>
                            <td>Alias ID</td>
                            <td id="aliasId"></td>
                            <!-- <td id="recordid"></td> -->
                        </tr>
                        <input type="hidden" name="recordid" id="recordid" value="">
                        <tr>
                            <td>Equipment Type</td>
                            <td id="equimentType"></td>
                        </tr>
                        <tr>
                            <td>Receipt Date</td>
                            <td id="receiptDate"></td>
                        </tr>
                        <tr>
                            <td>Serial Number</td>
                            <td id="serialNumber"></td>
                        </tr>
                        <tr>
                            <td>Model Number</td>
                            <td id="modelNumber"></td>
                        </tr>
                        <tr>
                            <td>Equipment Status</td>
                            <td>
                                <select id="equimentStatus" class="form-select" required>
                                    <option value="0">In Service</option>
                                    <option value="1">Out of Service</option>
                                    <option value="Reverse">Reverse</option>
                                    <option value="Retired">Retired</option>
                                </select>
                            </td>
                            <td style="vertical-align: middle;">
                                <button type="button" id="submit_status" class="btn btn-primary btn-sm"><i class="fa fa-arrow-circle-right"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>Equipment Station</td>
                            <td>
                                <select id="equimentStation" class="form-select" required>
                                    <option value="Screening Booth 1">Screening Booth 1</option>
                                    <option value="Screening Booth 2">Screening Booth 2</option>
                                    <option value="Exam 1">Exam 1</option>
                                    <option value="Exam 2">Exam 2</option>
                                    <option value="Kiosk 1">Kiosk 1</option>
                                    <option value="Kiosk 2">Kiosk 2</option>
                                    <option value="Donor Floor">Donor Floor</option>
                                    <option value="Processing">Processing</option>
                                </select>
                            </td>
                        </tr>
                    </table> 

                    <table class="table"> 
                        <tr>
                            <th colspan="3">Listed Scheduled Activities associated with Equipment:</th>
                        </tr>

                        <tbody id="activities"></tbody>
                    </table> 
                    <hr>
                    <div class="row" id="certificateTable1"> 
                        <div class="col-md-2">Certificates</div>
                        <div class="col-md-10 text-end">
                            <button class="btn btn-success" id="addCertificateBtn"> Add Certificate </button>
                            <input type="file" id="certificateFileInput" multiple style="display: none;">
                        </div>
                    </div>
                    <div id="updateImages" class="mt-4"></div>
                    <hr>
                    <table class="table">
                        <tbody>
                            <tr>
                                <td colspan="4" style="text-align:center">Equipment Log</td>
                            </tr>
                        </tbody>
                        <tbody>
                            <tr>
                                <th>Equipment Issues</th>
                                <th>Created By</th>
                                <th>User ID</th>
                                <th>Date and Time</th>
                            </tr>
                        </tbody>
                        <tbody id="equipmentLog">

                        </tbody>
                    </table> 
                </div>
            </div>
        </div>
    </div>

    @include('equipments.scheduleActivities.show_schedule_activity_modal')
@endsection
@push('js-scripts')

    <script type="text/javascript">
        $(document).ready(function() {

            $('.openmodal').click(function(){
                var target = $(this).data('target');
                $(target).modal('show');
            });
            $('#addCertificateBtn').click(function() {
                $('#certificateFileInput').click();
            });

            flatpickr("#schedule_time", {
                enableTime: true,
                dateFormat: "Y-m-d H:i:S"
            });
            
            flatpickr("#issue_date", {
                enableTime: false,
                dateFormat: "Y-m-d"
            });

            $('#createEquipmentIssue').submit(function(e){
                e.preventDefault();
                $.ajax({
                    url: '{{ route("createEquipmentIssueSecond") }}',
                    type: 'POST',
                    data: $('#createEquipmentIssue').serialize(),
                    beforeSend : function(){
                        loaderShow();
                    },
                    success: function(data) {
                        loaderShow(1);
                        if (data.success) {
                            alert(data.message);
                            location.reload();
                        } else {
                            alert(data.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        loaderShow(1);
                        console.error('Error uploading files:', error);
                    }
                });
            });

            $('#equipment_id_for_issue').change(function(){
                var value_get = $(this).find(':selected').val();
                $.ajax({
                    url: '{{ route("getactivityforequipmentissue") }}',
                    type: 'POST',
                    data: JSON.stringify({ equipment_id: value_get }),
                    contentType: 'application/json',
                    beforeSend : function(){
                        loaderShow();
                    },
                    success: function(data) {
                        loaderShow(1);
                        if (data.success) {
                            var append_doc = '';
                            var message = JSON.parse(data.message);
                            append_doc += `<option value="">Select Activity</option>`;
                            $.each(message, function(index, value) {
                                if(value.activity_name !== null){
                                    append_doc += `<option value="${value.id}">${value.activity_name}</option>`;
                                }
                            });
                            $('#activity_id').html(append_doc);
                        } else {
                            alert('Opps! something went wrong');
                        }
                    },
                    error: function(xhr, status, error) {
                        loaderShow(1);
                        console.error('Error uploading files:', error);
                    }
                });
            });

            $('#certificateFileInput').change(function() {
                var files = this.files;
                var recordid = $('#recordid').val();
                if (files.length > 0) {
                    uploadFiles(files, recordid);
                }
            });

            function uploadFiles(files, recordid) {
                var formData = new FormData();
                for (var i = 0; i < files.length; i++) {
                    formData.append('certificates[]', files[i]);
                }
                formData.append('recordid', recordid);
                formData.append('_token', '{{ csrf_token() }}'); 
                
                $.ajax({
                    url: '{{ route("equipmentuploadcertificate") }}',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(data) {
                        if (data.success) {
                            info(recordid);
                            alert('Certificates uploaded successfully');
                        } else {
                            alert('Certificates upload failed');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error uploading files:', error);
                        alert('Error uploading certificates');
                    }
                });
            }
        });
    </script>
    <script>
        var baseUrl = "{{ asset('equipment') }}";
    </script>
    <script>
        function populateActivityLogTable(logData, activityStatus) {
            console.log(logData);
            let tableHTML = '<table class="table table-striped">';
            tableHTML += '<thead><tr><th>Created Date</th><th>Notes</th><th>Activity Type</th><th>Consumable Items</th><th>Activity Status</th><th>Value Range</th></tr></thead>';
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
                tableHTML += '<td>' + log.consumable_items_name + '</td>';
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
                tableHTML += '</tr>';
            });

            tableHTML += '</tbody></table>';
            $('#activityLogTable').html(tableHTML);
        }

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

        function formatDateToMDY(dateString) {
            var date = new Date(dateString);
            var month = date.getMonth() + 1;
            var day = date.getDate();
            var year = date.getFullYear();
            var formattedMonth = month < 10 ? '0' + month : month;
            var formattedDay = day < 10 ? '0' + day : day;
            return formattedMonth + '/' + formattedDay + '/' + year;
        }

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

        function convertToFormat(str) {
            let words = str.split('_');
            for (let i = 0; i < words.length; i++) {
                words[i] = words[i].charAt(0).toUpperCase() + words[i].slice(1);
            }
            return words.join(' ');
        }

        function info(id) {
            console.log('info function called with id:', id);
            $.ajax({
                url: "{{ route('getEquipment') }}",
                type: 'POST',
                headers: {
                    'X-CSRF-Token': "{{ csrf_token() }}"
                },
                data: {id: id},
                success: function(response) {
                    if(response.statusCode == 200) {
                        var resp = response.data;
                        $("input[name='recordid']").val(resp.id);
                        $("#aliasId").text(resp.name);
                        $("#equimentType").text(resp.type);
                        $("#receiptDate").text(resp.certification_date);
                        $("#serialNumber").text(resp.series_number);
                        $("#modelNumber").text(resp.model_number);
                        $("#equimentStatus").val(resp.equipment_status);
                        $('#activities').html('');
                        $('#equipmentLog').html('');
                        // $('#certificateTable1 tbody').html('');
                        
                        if (resp.document_1) {
                            if(isObject(resp.document_1)){
                                var document_1 = JSON.parse(resp.document_1);
                                var append_doc = '';
                                $.each(document_1, function(index, value) {
                                    append_doc += `<div class="row mb-4"><div class="col-md-8">
                                                    <a href="${baseUrl}/${value}" target="_blank">${value}</a>
                                                </div>
                                                <div class="col-md-4 text-end">
                                                    <button data-id="${id}" data-name="${value}" class="remove_doc btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                                                </div></div>`;
                                });
                                $('#updateImages').html(append_doc);
                            }
                        }
                        else{
                            $('#updateImages').html('');
                        }

                        $.each(response.activity, function(index, val) {
                            $('#activities').append(
                                `<tr>
                                    <td>` + val.activity_name + `</td>
                                    <td>` + val.activity_frequency + `</td>
                                    <td>
                                        <a href="javascript:void(0)" title="{{__('messages.scheduleActivities.show_schedule_activity') }}" class="btn px-1 text-info fs-2 ps-0 showScheduleActivity"  style="padding:0px" id="showScheduleActivity" data-target="#showScheduleActivityModal" data-id="` + val.id + `">
                                            <i class="fa fa-calendar" aria-hidden="true"></i>
                                        </a>
                                    </td>
                                </tr>`
                            );
                        });

                        function isObject(obj)
                        {
                            return obj !== undefined && obj !== null && obj.constructor == Object;
                        }

                        let metadata = JSON.parse(resp.metadata);
                        $.each(metadata, function(index, val) {
                            try {
                                $('#equipmentLog').append(
                                    `<tr>
                                        <td>` + convertToFormat(index) + `</td>
                                        <td>` + val.updated_name + `</td>
                                        <td>` + val.updated_by + `</td>
                                        <td>` + new Date(val.updated_at).toLocaleString('en-US', {
                                            month: '2-digit',
                                            day: '2-digit',
                                            year: 'numeric',
                                            hour: '2-digit',
                                            minute: '2-digit',
                                            hour12: false
                                        }) + `</td>
                                    </tr>`
                                );
                            } catch (e) {
                                console.error('Error parsing JSON value:', val, e);
                            }
                        });
                        $('#infoModal').modal('show');
                    } else {
                        alert("No data found");
                    }                    
                },
                error: function(error) {
                    console.error('Error:', error);
                }
            });
        }
        
        listenClick('.remove_doc', function(event){
            var id = $(event.currentTarget).data('id');
            var name = $(event.currentTarget).data('name');

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: route('equipment.removeDoc'),
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        },
                        data: {
                            id: id,
                            name: name
                        },
                        success: function (response) {
                            if (response && response.success) {
                                Swal.fire(
                                    'Deleted!',
                                    'Your file has been deleted.',
                                    'success'
                                );
                                info(id);
                            } else {
                                Swal.fire(
                                    'Error!',
                                    'There was a problem deleting your file.',
                                    'error'
                                );
                            }
                        },
                        error: function(xhr, status, error) {
                            Swal.fire(
                                'Error!',
                                'There was a problem deleting your file.',
                                'error'
                            );
                            console.error('Error removing document:', error);
                        }
                    });
                }
            });
        });

        listenClick('.equipment-delete-btn', function (event) {
            let equipmentRecordId = $(event.currentTarget).data('id')
            deleteItem(route('equipments.destroy', equipmentRecordId), Lang.get('messages.equipment.name'))
        });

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

        $(document).on('click', '.showScheduleActivity', function() {
            $("#activities_result_type").val('');
            $("#consumable_item_id").val('');
            $("#value_range").val('');
            var itemId = $(this).data('id');
            $('#schedule_activity_id').val(itemId);
            $('#infoModal').modal('hide');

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
                            if (response.data.schedule_activities.manifests_id == '' || response.data.schedule_activities.manifests_id == null) {
                                $('#activityName').text(response.data.schedule_activities.activity_name);
                                if (response && response.data && response.data.schedule_activities && response.data.schedule_activities.equipmentName) {
                                    $('#equipmentName').text(response.data.schedule_activities.equipmentName);
                                    $('#showScheduleActivityModal #equipment_id').val(response.data.schedule_activities.equipment_id);
                                }
                                if (response && response.data && response.data.schedule_activities && response.data.schedule_activities.equipements && response.data.schedule_activities.equipements.fail_number) {
                                    $('#equipment_fail_count').text(response.data.schedule_activities.equipements.fail_number);
                                }
                                else{
                                    $('#equipment_fail_count_row').hide();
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
                                var url_sop = '{{url('admin/forms/{form}/tasks/{equipment_id}-equipment_issue-{taskId}')}}';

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

                                if (response && response.data && response.data.schedule_activities && response.data.schedule_activities.equipements && response.data.schedule_activities.equipements.id) {
                                    $('#equipment_id').val(response.data.schedule_activities.equipements.id);
                                }
                                
                                $('#activities_result_type').val(response.data.schedule_activities.activities_result_type);
                                let activityStatus = response.data.schedule_activities.activity_status;
                                
                                if (response.data && response.data.schedule_activities_log) {
                                    let activityLogData = response.data.schedule_activities_log;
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
                                consumableItemsDropdown.empty(); 
                                consumableItemsDropdown.append('<option value="">Select Consumable Item</option>');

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
                            } else{
                                $('#activity_reason').html(response.data.schedule_activities.activity_name);
                                $('#manifest_id').val(manifestsId);
                                $('#bill_of_lading').text(response.data.schedule_activities.notes);
                            }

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
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                    $('#showScheduleActivityModal').modal('hide');
                },
            }) 
        });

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
                            displaySuccessMessage(response.message);
                        }
                    },
                    error: function() {
                        $('#showScheduleActivityModal').modal('hide');
                    },
                });
            }
        });

        $('#submit_status').click(function(){
            var id = $("input[name='recordid']").val();
            var status = $('#equimentStatus').find(':selected').val();
            $.ajax({
                url : '{{url('admin/submit_status_equipment')}}',
                type : 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                },
                data : {'id' : id, 'status': status},
                success : function(response){
                    Swal.fire({
                        title: response.type,
                        text: response.message,
                        icon: response.type
                    });
                }
            });
        });
    </script>
@endpush