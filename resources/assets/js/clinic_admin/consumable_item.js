var isEventHandling = false;

$(document).ready(function() {
    var switches = document.getElementsByClassName('switch');

    for (var i = 0; i < switches.length; i++) {
        var switchInUse = switches[i];
        var in_use = $(switchInUse).data('inuse');

        if (in_use === 1) {
            switchInUse.checked = true;
        } else {
            switchInUse.checked = false;
        }
    }
});

$('.switch').change(function() {
    if (isEventHandling) {
        return; // Ignore the event if it's already being handled
    }
    isEventHandling = true;

    const isChecked = $(this).prop('checked');
    var field = $(this).data('field');
    var id = $(this).data('id');
    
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
        data: {
            'in_use': isChecked,
            'fields': field,
            'id': id,
        },
        url: route('consumable-items.add-in-use-lots'),
        success: function (response) {
            loaderShow(1);
            if(response && response?.success) {
                displaySuccessMessage(response?.message);
            } else {
                displayErrorMessage(response?.message);
                Livewire.emit('refresh');
                setTimeout(() => {
                    window.location.reload();
                }, 3000);
            }
        },
        complete: function () {
            isEventHandling = false;
        },
        error: function() {
        },
    });
});

listenClick('.consumable-items-delete-btn', function (event) {
    let id = $(event.currentTarget).data('id')
    deleteItem(route('consumable-items-inventory.destroy', id), Lang.get('messages.consumable_items_inventory'))
});