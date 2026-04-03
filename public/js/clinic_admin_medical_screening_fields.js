(() => {
    "use strict";
    $(document).on("click", "#btnReviewkisok", (function (e) {
        e.preventDefault();
        var a = [];
        $(".nurseAnswer1").each((function () {
            var e = $("input[name='answers[" + $(this).data("id") + "]']:checked").val(),
                t = $("textarea[name='comments[" + $(this).data("id") + "]']").val();
            void 0 !== e && a.push({
                id: $(this).data("id"),
                input: e,
                comments: t
            })
        })), $.ajax({
            type: "POST",
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
            },
            dataType: "json",
            cache: !1,
            beforeSend: function () {
                loaderShow()
            },
            url: route("donor.changeKisok"),
            data: {
                kisokReview: a
            },
            success: function (e) {
                loaderShow(1), e.success && $("#CDCS_result").val(e.data.inquiryReferenceNumber), displaySuccessMessage(e.message)
            },
            error: function () {}
        })
    })), $(document).on("click", ".btnReviewkisokaccept", (function (e) {
        e.preventDefault();
        var a = $(this).data("value");
        var notAllow = true;
        $('.comments:not(.d-none)').each(function(index, element) {
            let val = $(this).val();
            if(val == '') {
                notAllow = false;
            }
        });

        if(notAllow === true) {
            $.ajax({
                type: "POST",
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
                },
                dataType: "json",
                cache: !1,
                beforeSend: function () {
                    loaderShow()
                },
                url: route("donor.changeKisok"),
                data: {
                    accept: a,
                    visitId: $("#visitId").val(),
                    slug: "medical-screening"
                },
                success: function (e) {
                    loaderShow(1), displaySuccessMessage(e.message), setTimeout((function () {
                        window.location.reload()
                    }), 1e3)
                },
                error: function () {}
            })
        } else {
            alert("Kindly fill-up all notes!");
        }        
    })), $(document).on("click", "#btn_UCNgenerate", (function (e) {

        loaderShow();
        var randomUCN = "SHB" + function (length) {
            var result = "";
            var characters = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
            for (var i = 0; i < length; i++) {
                result += characters.charAt(Math.floor(Math.random() * characters.length));
            }
            return result;
        }(7); // Adjust the length of the random string as needed
        $("#ucn").val(randomUCN);
        loaderShow(1);
    }));
    $("#btn_cdcscheck").click((function () {
        $.ajax({
            type: "POST",
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
            },
            dataType: "json",
            cache: !1,
            beforeSend: function () {
                loaderShow()
            },
            url: route("donor.checkCDCR"),
            data: {
                visitId: $("#visitId").val()
            },
            success: function (e) {
                loaderShow(1), e.success && $("#CDCS_result").val(e.data.inquiryReferenceNumber), displaySuccessMessage(e.message)
            },
            error: function () {}
        })
    }))
})();
