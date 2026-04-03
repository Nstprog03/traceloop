$(document).ready(function () {
    $("#note_type_select").select2({
        tags: true,
        dir: "ltr",
        language: "es",
        maximumSelectionLength: 1,
        createTag: function (params) {
        var term = $.trim(params.term);
        if (term === '') {
            return null;
        }
        return {
            id: term,
            text: term,
            newTag: true 
        }
    }
    }).on("select2:select", function (e) {
        if (e.params.data.tag == false) {
            return;
        }
        var select2element = $(this);
        if (e.params.data.newTag === true) {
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
                url: route("physicalNote.newPhysicalNoteType"),
                data: {
                    name: e.params.data.text
                },
                success: function(result) {
                    loaderShow(1)
                    var selection = select2element.val();
                    var index = selection.indexOf(result.data.text);
                    var data = $("#note_type_select").select2('data');
                    if (index !== -1) {
                        selection[index] = result.data.id.toString();
                        data[index].id = result.data.id.toString();
                    }
                    $("#note_type_select").select2({
                        data: data
                    })

                    $('option#' + result.data.text, select2element).attr('id', result.data.id);

                    select2element.trigger("change");
                    loaderShow(1)
                },
                error: function(){
                },
            });
        }
    });
});

$(document).on("click","#communication_log",function(e) {
    e.preventDefault();
    $('#createCommunicationLogModal').modal('show');
});

listenClick('#approve-btn', function (event) {
    event.preventDefault();
    
    var physicalNoteId = $('#physical_note_id').val();
    var approveBtn = document.getElementById('approve-btn');
    var approveStatus = approveBtn.getAttribute('data-approve');
    var notes = $('#physical_notes').val();

    updatePhysicalNoteStatus(physicalNoteId, approveStatus, notes);
});

listenClick('#reject-btn', function (event) {
    event.preventDefault();
    
    var physicalNoteId = $('#physical_note_id').val();
    var rejectBtn = document.getElementById('reject-btn');
    var approveStatus = rejectBtn.getAttribute('data-approve');
    var notes = $('#physical_notes').val();

    updatePhysicalNoteStatus(physicalNoteId, approveStatus, notes);
});

var isEventHandling = false;
function updatePhysicalNoteStatus(id, approveStatus, notes) {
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
        url: route('physicalNote.updatePhysicalStatus'),
        data: { 
            id: id,
            approveStatus: approveStatus,
            notes: notes
        },
        success: function (response) {
            loaderShow(1);
            if(response && response?.success) {
                displaySuccessMessage(response?.message);
                $('#showCommunicationLogsModal').modal('hide');
            }
        },
        complete: function () {
            isEventHandling = false;
        },
        error: function(){
            $('#showCommunicationLogsModal').modal('hide');
        },
    });
}