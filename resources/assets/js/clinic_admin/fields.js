$('[name="options[]"]').tagsinput({
    tagClass: 'tag-label label-default',
    confirmKeys: [13],
});
$('[name="type"]').on('change', function(e){
    if(['select', 'radio', 'checkbox'].indexOf($(this).val()) != -1){
        $('#options-container').show();
    } else {
        $('#options-container').hide();    
    }
});