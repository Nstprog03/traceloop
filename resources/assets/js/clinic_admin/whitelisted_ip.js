let isEventHandling = false;

listenClick('.whitelist-ip-delete-btn', function (event) {
    let id = $(event.currentTarget).data('id')
    deleteItem(route('whitelist-IP.destroy', id), Lang.get('messages.whitelist_ip.ip_address'))
});

listenClick('.whitelisted-ip-statusbar', function (event) {
    if (isEventHandling) {
        return; // Ignore the event if it's already being handled
    }
    isEventHandling = true;
    let recordId = $(this).data('id');
    $.ajax({
        type: 'PUT',
        url: route('whitelist-IP.status'),
        data: { 
            id: recordId 
        },
        success: function (result) {
            displaySuccessMessage(result.message)
        },
        complete: function () {
            isEventHandling = false;
        }
    })
});