import { UCNGenerate } from './common.js';

$(document).ready(function() {
    let lang = $('.currentLanguage').val()

    if ($('input[name="medication_status"]:checked').val() == '3') {
        $('#medical_table').removeClass('d-none');
        $('input[name="medication_status"]').trigger('change');
    }

    $('input[name="medication_status"]').on('change', function() {
        var selectedValue = $(this).val();

        if (selectedValue == '3') {
            $('#medical_table').removeClass('d-none');
            addBlankRow();
        } else {
            // Hide the dynamic fields if a different option is selected
            $('#medical_table').addClass('d-none');
        }
    });

    // add medication fields dynamically
    var count = 0;
    var medicationsDataElement = document.getElementById('medicationsData');
    if (medicationsDataElement) {
        var medicationsData = JSON.parse(medicationsDataElement.getAttribute('data-medications'));
    } else {
        var medicationsData = null;
        // console.error("Element with ID 'medicationsData' not found.");
    }

    // Function to populate form fields
    function populateFields(medication) {
        var html = '<tr>';
        html += '<td><input type="text" name="medication[]" class="form-control" value="' + medication?.medication + '" placeholder="Medication" /></td>';
        html += '<td><input type="text" name="dosage[]" class="form-control" value="' + medication?.dosage + '" placeholder="Dosage" /></td>';
        html += '<td><input type="date" name="start_date[]" class="form-control" id="start_date" placeholder="Start date" value="' + medication?.start_date + '" /></td>';
        html += '<td><input type="date" name="end_date[]" class="form-control" id="end_date" placeholder="End date" value="' + medication?.end_date + '" /></td></tr>';
        html += '<tr id="mdrow_two_' + count + '"><td><input type="date" name="followup_date[]" class="form-control" id="followup_date" placeholder="Followup date" value="' + medication?.followup_date + '" /></td>';
        html += '<td><select name="frequency[]" class="form-select frequency" aria-label="Select Frequency" ></select></td>';
        html += '<td><input type="text" name="deferral_type[]" class="form-control" id="deferral_type" placeholder="Deferral type" value="' + medication?.deferral_type + '" /></td>';
        html += '<td><textarea name="comments[]" rows="1" class="form-control" id="comments" placeholder="Comments">' + medication?.comments + '</textarea></td>';

        return html;
    }

    function newFields() {
        var html = '<tr>';
        html += '<td><input type="text" name="medication[]" class="form-control" placeholder="Medication" /></td>';
        html += '<td><input type="text" name="dosage[]" class="form-control"  placeholder="Dosage" /></td>';
        html += '<td><input type="date" name="start_date[]" class="form-control" id="start_date" placeholder="Start date" /></td>';
        html += '<td><input type="date" name="end_date[]" class="form-control" id="end_date" placeholder="End date" /></td></tr>';
        html += '<tr id="mdrow_two_' + count + '"><td><input type="date" name="followup_date[]" class="form-control" id="followup_date" placeholder="Followup date" /></td>';
        html += '<td><select name="frequency[]" class="form-select frequency" aria-label="Select Frequency" ></select></td>';
        html += '<td><input type="text" name="deferral_type[]" class="form-control" id="deferral_type" placeholder="Deferral type" /></td>';
        html += '<td><textarea name="comments[]" rows="1" class="form-control" id="comments" placeholder="Comments"></textarea></td>';

        return html;
    }

    // Populate the form with existing records
    for (var i = 0; i < medicationsData?.length; i++) {
        count++;
        dynamic_field(count, medicationsData[i]);
        selectExistingValues(count, medicationsData[i]);
    }

    function selectExistingValues(count, medication) {
        if (medication) {
            var select = $('tbody tr:nth-child(' + (count * 2) + ') select[name="frequency[]"]');

            var desiredValue = medication.frequency || '';

            select.find('option').each(function() {
                if ($(this).val() == desiredValue) {
                    select.val(desiredValue);
                }
            });
        }
    }

    function dynamic_field(number, medication = null) {
        if(medication != null) {
            var html = populateFields(medication);
        } else {
            var html = newFields();
        }

        if(number > 1)
        {
            html += '<td><button type="button" name="remove" id="del_'+ count +'" value="'+ count +'" class="btn btn-danger remove"><i class="fas fa-trash-alt" style="font-size:20px"></i></button></td></tr>';
            $('tbody').append(html);
        }
        else
        {
            html += '<td><button type="button" name="add" id="add" class="btn btn-success"><i class="fas fa-plus-circle" style="font-size:20px"></i></button></td></tr>';
            $('tbody').html(html);
        }
        // loads frequencies options
        frequencies(number, medication);
    }

    function frequencies(count = 0, medicationsData = null) {
        var select = $('tbody tr:last select[name="frequency[]"]');
        select.empty();
        select.append($('<option>').text('Select the frequency').val(''));
        $.ajax({
            url: route('admin/get-frequencies'),
            type: 'GET',
            success: function (data) {
                $.each(data.data, function (key, value) {
                    select.append($('<option>').text(value).val(key));
                });

                // After loading the options, set the selected values
                selectExistingValues(count, medicationsData);
            }
        });
    }

    function addBlankRow() {
        var count = $('#medical_table tbody tr').length + 1;
        dynamic_field(count);
    }

    $(document).on('click', '#add', function(){
        count++;
        addBlankRow();
    });

    $(document).on('click', '.remove', function(){
        var button = $(this);
        var row = button.closest('tr');
        var nextRow = row.prev('tr');

        // Remove both rows
        row.remove();
        nextRow.remove();
    });

    $('#start_date').flatpickr({
        "locale": lang,
        // enableTime: true,
        // minDate: new Date(),
        // maxDate: new Date(),
        dateFormat: 'Y-m-d',
        disableMobile: 'true',
    });
    $('#end_date').flatpickr({
        "locale": lang,
        // enableTime: true,
        // minDate: new Date(),
        // maxDate: new Date(),
        dateFormat: 'Y-m-d',
        disableMobile: 'true',
    });
    $('#followup_date').flatpickr({
        "locale": lang,
        // enableTime: true,
        // minDate: new Date(),
        // maxDate: new Date(),
        dateFormat: 'Y-m-d',
        disableMobile: 'true',
    });
});

$('#start_date').change(function() {
    $('#start_date').val();
    var start_date = $(this).val();
    $('#start_date').val(start_date);
});

$('#end_date').change(function() {
    $('#end_date').val();
    var end_date = $(this).val();
    $('#end_date').val(end_date);
});

$('#followup_date').change(function() {
    $('#followup_date').val();
    var followup_date = $(this).val();
    $('#followup_date').val(followup_date);
});

let medicationStatusRadios = $('[name="medication_status"]');
let medicalHistoryFields = $('#medical_history');

function toggleMedicalHistoryFields() {
    let selectedValue = $('[name="medication_status"]:checked').val();

    if (selectedValue === "3") {
        medicalHistoryFields.removeClass("d-none");
    } else {
        medicalHistoryFields.addClass("d-none");
    }
}

// Initial toggle
toggleMedicalHistoryFields();

// Attach event listeners to radio buttons
medicationStatusRadios.on("change", toggleMedicalHistoryFields);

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

$(document).on("click",".btnReviewkisokaccept",function(e){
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
        data: {accept:id,visitId:$("#visitId").val(),slug:'physical'},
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
    // console.log('CJ2');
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
        url: route("donor.checkCDCR"),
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

var yesButton = document.getElementById('is_donor_suitability_yes');
var noButton = document.getElementById('is_donor_suitability_no');
var visitId = $("#visitId").val();
var donorId = $("#donorId").val();

if(yesButton) {
    yesButton.addEventListener('change', function() {
        if (yesButton.checked) {
            $('#physical_section').addClass('d-none');
            showDonorSuitabilityForm(visitId, donorId)
        }
    });
}

if(noButton) {
    noButton.addEventListener('change', function() {
        if (noButton.checked) {
            $('#physical_section').removeClass('d-none');
        }
    });
}

function showDonorSuitabilityForm(visitId = null, donorId = null) {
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
        url: route("screening.show-donor-suitability-form"),
        data: {
            visitId: visitId,
            donorId: donorId,
        },
        success: function(result){
            loaderShow(1)
            if(result && result?.success){
                if(result?.data) {
                    var formId = result.data.form_id;
                    var formPath = route('front.forms',[formId,'null','null',visitId]);
                    window.open(formPath, '_blank');
                }
                displaySuccessMessage(result.message)
            } else {
                displayErrorMessage(result.message)
            }
        },
        error: function(result) {
            displayErrorMessage(result.message)
        },
    });
}
