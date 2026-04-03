import { UCNGenerate } from './common.js';

var isEventHandling = false;

$(document).on("click","#btnReviewkisok",function(e){
    e.preventDefault();
    let kisokReview=[];
    $(".nurseAnswer1").each(function(){
        var ans = $("input[name='answers["+$(this).data('id')+"]']:checked").val();
        var comments = $("textarea[name='comments["+$(this).data('id')+"]']").val();
        if(ans!==undefined)
            kisokReview.push({id:$(this).data('id'),input:ans,comments:comments});

    })
    $.ajax({
        type: 'POST',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
        },
        dataType: 'json',
        cache: false,
        beforeSend: function(){
            loaderShow()
        },
        url: route("donor.changeKisok"),
        data: {kisokReview},
        success: function(result){
            loaderShow(1)
            if(result.success){
                $("#CDCS_result").val(result.data.inquiryReferenceNumber)
            }
            displaySuccessMessage(result.message)
        },
        error: function(){
        },
    });
});

$(document).on("click",".btnReviewkisokaccept",function(e) {
    e.preventDefault();
    var id= $(this).data('value');
    $.ajax({
        type: 'POST',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
        },
        dataType: 'json',
        cache: false,
        beforeSend: function(){
            loaderShow()
        },
        url: route("donor.changeKisok"),
        data: {accept:id,visitId:$("#visitId").val(),slug:'phlebotomy'},
        success: function(result){
            loaderShow(1)
            displaySuccessMessage(result.message)
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        },
        error: function(){

        },
    });
});

$("#btn_UCNgenerate").click(function(){
    loaderShow()
    $("#ucn").val('001'+UCNGenerate(7));
    loaderShow(1)
});

$("#btn_cdcscheck").click(function(){
    // console.log('CJ3');
    $.ajax({
        type: 'POST',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
        },
        dataType: 'json',
        cache: false,
        beforeSend: function(){
            loaderShow()
        },
        url: '{{route("donor.checkCDCR")}}',
        data: {visitId:$("#visitId").val()},
        success: function(result){
            loaderShow(1)
            if(result.success){
                $("#CDCS_result").val(result.data.inquiryReferenceNumber)
            }
            displaySuccessMessage(result.message)
        },
        error: function(){
        },
    });
});

//get the collection exception related to the collection event
$(document).ready(function() {

    // Function to format time as HH:mm
    function formatTime(date) {
        var options = {
            hour: '2-digit',
            minute: '2-digit',
            timeZone: 'America/Los_Angeles' // Specify the desired timezone
        };
        return date.toLocaleTimeString('en-US', options).slice(0, 5);
    }
    var currentTime = new Date();
    var formattedTime = formatTime(currentTime);

    $('#start_time').click(function () {
        document.getElementById('start_time').value = formattedTime;
    });

    $('#end_time').click(function () {
        document.getElementById('end_time').value = formattedTime;
    });

    // Display the wasted barcodes values on each fields for consumable items
    $('.btn_items_search').each(function () {
        var field = $(this).data('field');

        // Call the function to display session values for each field
        displaySessionValues(field);
    });

    $('#collection_event').change(function() {
        var collection_event_id = $(this).val();
        if(collection_event_id) {
            getExceptions(collection_event_id, null);
        } else {
            $('#super_soft_collection_exception').empty();
        }
    });

    function getExceptions(id, exceptionId = null) {
        $.ajax({
            type: 'GET',
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            },
            data: {
                collection_event_id: id,
            },
            cache: false,
            url: route('collection.exception'),
            success: function (response) {
                if(response && response?.success) {
                    if(response?.data && (response?.data?.length == undefined || response?.data?.length > 0)) {
                        $('#super_soft_collection_exception').empty();

                        $('#super_soft_collection_exception').append('<option >Choose Collection exception</option>');

                        $.each(response?.data, function(key, exception) {
                            $('select[name="super_soft_collection_exception"]').append('<option value="'+ exception.id +'">' + exception.name+ '</option>');
                        });
                        if(exceptionId !== null) {
                            $('#super_soft_collection_exception').val(exceptionId);
                        }
                    } else {
                        $('#super_soft_collection_exception').append('<option >Choose Collection exception</option>');
                    }
                }
            },
            error: function(){
                $('#super_soft_collection_exception').empty();
            },
        });
    }

    $('#super_soft_collection_exception').change(function() {
        var collection_event_id = $('#collection_event').val();
        var collection_exception_id  = $('#super_soft_collection_exception').val();
        if(collection_exception_id == null) {
            collection_exception_id = $('#exception_id').val();
        }
        var form_id = $('#forms').val();
        var send_to = $('#users').val();
        var visitId = $('#visitId').val();

        if (isEventHandling) {
            return; // Ignore the event if it's already being handled
        }
        isEventHandling = true;

        if(collection_event_id == 6) {
            if(collection_event_id != null && collection_exception_id != null && form_id != null && send_to != null && visitId != null) {
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    },
                    data: {
                        collection_event_id: collection_event_id,
                        collection_exception_id: collection_exception_id,
                        form_id: form_id,
                        send_to_nurse: send_to,
                        visitId: visitId,
                    },
                    cache: false,
                    beforeSend: function(){
                        loaderShow()
                    },
                    url: route('screening.associate-forms'),
                    success: function (response) {
                        loaderShow(1)
                        if(response && response?.success) {
                            if(response?.data && (response?.data?.length == undefined || response?.data?.length > 0)) {
                                displaySuccessMessage(response.message)
                            }
                        } else {
                            displayErrorMessage(response.message)
                        }
                    },
                    complete: function () {
                        isEventHandling = false;
                    },
                    error: function(){
                    },
                });
            } else {
                displayErrorMessage('Please select the data for associate the form')
            }
        }
    });

    //for edit functionality bydefault select the value of exception field
    var selectedEventId = $('#collection_event').val();
    var exceptionId = $('#exception_id').val();
    if (selectedEventId) {
        getExceptions(selectedEventId, exceptionId);
        $("#super_soft_collection_exception").trigger("change");
    }
});

function handleLotInputEvent(element) {
    var field = element.data('field');
    var value = element.val().trim();

    if (value === '') {
        return;
    }

    var storedValues = JSON.parse(sessionStorage.getItem('fieldValues_' + field)) || [];

    if (!storedValues.includes(value)) {
        storedValues.push(value);
        sessionStorage.setItem('fieldValues_' + field, JSON.stringify(storedValues));
        checkConsumableItemsStock(field, value);
    } else {
        checkConsumableItemsStock(field, value);
    }

    // Call the function to display session values
    displaySessionValues(field);
}

function handleBleedLabelEvent(element) {
    var field = element.data('field');
    var value = element.val().trim();

    if (value === '') {
        return;
    }

    checkConsumableItemsStock(field, value);
}

$('.btn_items_search').one('click', function() {
    var lotInput = $(this).closest('.col-md-3').find('.lot-input');
    // Check if the element is disabled
    if (lotInput.prop('readOnly')) {
        return;
    }
    handleLotInputEvent(lotInput);
});

$('.lot-input').on('blur', function() {
    // Check if the element is disabled
    if ($(this).prop('readOnly')) {
        return;
    }
    handleLotInputEvent($(this));
});

// display session values function
function displaySessionValues(field) {
    var storedValues = JSON.parse(sessionStorage.getItem('fieldValues_' + field)) || [];
    var valuesList = document.getElementById(field + 'ValuesList');

    if(valuesList) {
        valuesList.innerHTML = '';

        storedValues.forEach(function (storedValue) {
            var listItem = document.createElement('li');
            listItem.textContent = storedValue;
            valuesList.appendChild(listItem);
        });
    }
}

function checkConsumableItemsStock(fields, value) {
    let element = document.getElementById(`${fields}`);
    $.ajax({
        type: 'POST',
        dataType: 'json',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
        },
        data: {
            fields: fields,
            value: value
        },
        cache: false,
        beforeSend: function(){
            loaderShow()
        },
        url: route('consumable-items.verify-fields'),
        success: function (response) {
            loaderShow(1)
            if(response && response?.success) {

                displaySuccessMessage(response.message);
                if (element && JSON.stringify(element) !== "null") {
                    element.readOnly = true;
                    element.classList.remove('error');
                }
                document.getElementById('btn_submit').disabled = false;
            } else {
                displayErrorMessage(response.message);
                if (element && JSON.stringify(element) !== "null") {
                    element.readOnly = false;
                    element.classList.add('error');
                }
                document.getElementById('btn_submit').disabled = true;
            }
        },
        complete: function () {
        },
        error: function(response){
            displayErrorMessage(response.message)
            if (element && JSON.stringify(element) !== "null") {
                element.classList.add('error');
            }
        },
    });
}
