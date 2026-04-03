// ------ start physical screenings approved by QA 
var visitId = $('#visitId').val();

$("#approve_btn").click(function() {
    var approveStatus = $(this).data('approve');
    var notes = $('#notes_by_qa').val();
    updatePhysicalScreenings(approveStatus, notes)
});

$("#reject_btn").click(function() {
    var approveStatus = $(this).data('approve');
    var notes = $('#notes_by_qa').val();
    updatePhysicalScreenings(approveStatus, notes)
});

function updatePhysicalScreenings(approveStatus , notes) {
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
        url: route("screening.updatePhysicalScreening"),
        data: {
            visitId: visitId,
            approveStatus: approveStatus,
            notes: notes
        },
        success: function(result){
            loaderShow(1)
            window.location.href =  route("admin.dashboard") + '#physical_medications';
            displaySuccessMessage(result.message)
            
        },
        error: function(){
        },
    });
}

// ------ end physical screenings approved by QA 