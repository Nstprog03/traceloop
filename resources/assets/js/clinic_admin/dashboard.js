import { initReadMore } from './common.js';

$(document).ready(function() {
    var isEventHandling = false;

    // to stop the event outside the modal
    $('#showEquipmentModal').modal({ backdrop: 'static', keyboard: false });

    var yesBtn = document.getElementById('yes-btn');
    var laterBtn = document.getElementById('later-btn');
    var anchor = document.getElementById('formId');

    var notes = document.getElementById('notes');
    var activityValue = document.getElementById('activityValue');

    getScheduleActivity();
    updateStatusPendingActivity();

    setInterval(function() {
        getScheduleActivity();
        updateStatusPendingActivity();
    }, 120000);

    // Event listener to close the modal when Escape key is pressed
    $(document).on('keydown', function (event) {
        if (event.key === 'Escape') {
            $('#showEquipmentModal').modal('hide');
        }
    });

    // get the scheduleActivity and open the modal based on the activity
    function getScheduleActivity() {
        $.ajax({
            type: 'GET',
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            },
            cache: false,
            url: route('admin.getScheduleActivity'),
            success: function (response) {
                if(response && response?.success) {
                    if(response?.data && (response?.data?.length == undefined || response?.data?.length > 0)) {
                        $('#equipmentName').text(response?.data?.equipment?.name);
                        $('#activityName').text(response?.data?.scheduleActivity?.activity_name);

                        setButtonAttributes(response?.data, yesBtn);
                        setButtonAttributes(response?.data, laterBtn);

                        $('#showEquipmentModal').modal('show').appendTo('body');
                    } else {
                        $('#showEquipmentModal').modal('hide');
                    }
                }
            },
            error: function(){
                $('#showEquipmentModal').modal('hide');
            },
        });
    }

    // set the value in button data attributes
    function setButtonAttributes(responseData, buttonElement) {
        if (responseData && (!Array.isArray(responseData) || responseData.length > 0)) {
            buttonElement.setAttribute('data-form-id', responseData?.scheduleActivity?.forms?.form_id);
            buttonElement.setAttribute('data-schedule-activity-id', responseData?.scheduleActivity?.id);
            buttonElement.setAttribute('data-equipment-id', responseData?.equipment?.id);
        }
    }

    listenClick('#yes-btn', function (event) {
        var formId = yesBtn.getAttribute('data-form-id');
        var scheduleActivityId = yesBtn.getAttribute('data-schedule-activity-id');
        var equipmentId = yesBtn.getAttribute('data-equipment-id');

        if (isEventHandling) {
            return; // Ignore the event if it's already being handled
        }
        isEventHandling = true;

        $.ajax({
            type: 'POST',
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            },
            cache: false,
            beforeSend: function(){
                loaderShow()
            },
            url: route('admin.updateStatus'),
            data: {
                formId: formId,
                scheduleActivityId: scheduleActivityId,
                equipmentId: equipmentId,
                status: 'in-progress',
                notes: notes.value,
                activityValue: activityValue.value,
            },
            success: function (response) {
                loaderShow(1);
                if(response && response?.success) {
                    var formPath = route('front.forms',[formId,scheduleActivityId]);
                    window.open(formPath, '_blank');
                }
            },
            complete: function () {
                isEventHandling = false;
            },
            error: function(){
                $('#showEquipmentModal').modal('hide');
            },
        });
    });

    function loaderShow(type=null) {
        if(type==1){
            $('#loader').addClass('hidden')
        } else {
            $('#loader').removeClass('hidden')
        }
    }

    listenClick('#later-btn', function (event) {
        var formId = laterBtn.getAttribute('data-form-id');
        var scheduleActivityId = laterBtn.getAttribute('data-schedule-activity-id');
        var equipmentId = laterBtn.getAttribute('data-equipment-id');

        if (isEventHandling) {
            return; // Ignore the event if it's already being handled
        }
        isEventHandling = true;

        $.ajax({
            type: 'POST',
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            },
            cache: false,
            beforeSend: function(){
                loaderShow()
            },
            url: route('admin.updateStatus'),
            data: {
                formId: formId,
                scheduleActivityId: scheduleActivityId,
                equipmentId: equipmentId,
                status: 'pending',
                notes: notes.value,
                activityValue: activityValue.value,
            },
            success: function (response) {
                loaderShow(1);
                if(response && response?.success) {
                    displaySuccessMessage(response?.message);
                    $('#showEquipmentModal').modal('hide');
                }
            },
            complete: function () {
                isEventHandling = false;
            },
            error: function(){
                $('#showEquipmentModal').modal('hide');
            },
        });
    });

    function updateStatusPendingActivity() {
        $.ajax({
            type: 'GET',
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            },
            cache: false,
            url: route('admin.updateStatusPending'),
            success: function (response) {
                console.log('response', response)
            },
            error: function(response) {
                displayErrorMessage(response?.message);
            },
        });
    }

    $('.showCommunicationLogs').click(function () {
        var id = $(this).data('id');
        if(id != null) {
            $('#physical_note_id').val(id);
        } else {
            $('#physical_note_id').val();
        }
    
        $.ajax({
            type: 'GET',
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            },
            data: {
                physical_note_id: id,
            },
            cache: false,
            url: route('physicalNote.showPhysicalNotes'),
            success: function (response) {
                if(response && response.success) {
                    if(response.data) {
                        $('#note_description').html(response.data.note_description);
                        initReadMore($('#note_description'));
                        $('#note_action').text(response.data.note_action);
                        
                        $('#showCommunicationLogsModal').modal('show').appendTo('body');
                    }
                }
            },
            error: function(){
                $('#showCommunicationLogsModal').modal('hide');
            },
        }) 
    })

   


  
});


