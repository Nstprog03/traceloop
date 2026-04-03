import { UCNGenerate } from './common.js';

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
        data: {accept:id,visitId:$("#visitId").val(),slug:'medical-screening'},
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

$(document).on("click","#btn_UCNgenerate",function(e){
    loaderShow()
    $("#ucn").val('001'+UCNGenerate(7));
    loaderShow(1)
});

$("#btn_cdcscheck").click(function(){
    // console.log('CJ');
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
            // console.log('result : ');
            // console.log('result : '.result);
            if(result.success){
                $("#CDCS_result").val(result.data.inquiryReferenceNumber)
            }
            displaySuccessMessage(result.message)
        },
        error: function(){
        },
    });
})