var isEventHandling = false;

$(document).ready(function(){
    $(".default").datetimepicker({
        format: 'dd/mm/yyyy'
    });
});

listenClick('#addScanSample', function () {
    $('#scanSampleModal').modal('show').appendTo('body')
});

listenSubmit('#addScanSampleform', function (e) {
    e.preventDefault();

    if (isEventHandling) {
        return; // Ignore the event if it's already being handled
    }
    isEventHandling = true;

    $.ajax({
        url: route('scan.sample.verify'),
        type: 'POST',
        data: $(this).serialize(),
        success: function (result) {
            if (result.success) {
                displaySuccessMessage(result.message)
                $('#scanSampleModal').modal('hide')
                livewire.emit('refresh');
                document.getElementById("addScanSampleform").reset();
            }
        },
        complete: function () {
            isEventHandling = false;
        },
        error: function (result) {
            displayErrorMessage(result.responseJSON.message)
            document.getElementById("addScanSampleform").reset();
        },
    })
});
