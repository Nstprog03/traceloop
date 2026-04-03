// listenClick('.question-delete-btn', function (event) {
//     let questionRecordId = $(event.currentTarget).data('id')
//     deleteItem(route('questions.destroy', questionRecordId), Lang.get('messages.question.question'))
// })

listenChange('.question-email-verified', function (e) {
    let verifyRecordId = $(e.currentTarget).data('id')
    let value = $(this).is(':checked') ? 1 : 0
    $.ajax({
        type: 'POST',
        url: route('emailVerified'),
        data: {
            id: verifyRecordId,
            value: value,
        },
        success: function (result) {
            livewire.emit('refresh')
            displaySuccessMessage(result.message)
        },
    })
})

listenClick('.question-email-verification', function (event) {
    let questionVerifyId = $(event.currentTarget).data('id')
    $.ajax({
        type: 'POST',
        url: route('resend.email.verification', questionVerifyId),
        success: function (result) {
            livewire.emit('refresh')
            displaySuccessMessage(result.message)
        },
        error: function (result) {
            displayErrorMessage(result.responseJSON.message)
        },
    })
})
