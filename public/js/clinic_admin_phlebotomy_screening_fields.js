(() => {
  "use strict";
  var e = !1;

  function t(e) {
      var t = e.data("field"),
          n = e.val().trim();
      if ("" !== n) {
          var c = JSON.parse(sessionStorage.getItem("fieldValues_" + t)) || [];
          c.includes(n) || (c.push(n), sessionStorage.setItem("fieldValues_" + t, JSON.stringify(c))), a(t, n), o(t)
      }
  }

  function n(e) {
      var t = e.data("field"),
          n = e.val().trim();
      "" !== n && a(t, n)
  }

  function o(e) {
      var t = JSON.parse(sessionStorage.getItem("fieldValues_" + e)) || [],
          n = document.getElementById(e + "ValuesList");
      n && (n.innerHTML = "", t.forEach((function(e) {
          var t = document.createElement("li");
          t.textContent = e, n.appendChild(t)
      })))
  }

  function a(e, t) {
      var n = document.getElementById("".concat(e));
      $.ajax({
          type: "POST",
          dataType: "json",
          headers: {
              "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
          },
          data: {
              fields: e,
              value: t,
              visitId: $("#visitId").val(),
          },
          cache: !1,
          beforeSend: function() {
              loaderShow()
          },
          url: route("consumable-items.verify-fields"),
          success: function(e) {
              loaderShow(1), e && null != e && e.success ? (displaySuccessMessage(e.message), n && "null" !== JSON.stringify(n) && (n.readOnly = !0, n.classList.remove("error")), document.getElementById("btn_submit").disabled = !1) : (displayErrorMessage(e.message), n && "null" !== JSON.stringify(n) && (n.readOnly = !1, n.classList.add("error")), document.getElementById("btn_submit").disabled = !0)
          },
          complete: function() {},
          error: function(e) {
              displayErrorMessage(e.message), n && "null" !== JSON.stringify(n) && n.classList.add("error")
          }
      })
  }
  $(document).on("click", "#btnReviewkisok", (function(e) {
      e.preventDefault();
      var t = [];
      $(".nurseAnswer1").each((function() {
          var e = $("input[name='answers[" + $(this).data("id") + "]']:checked").val(),
              n = $("textarea[name='comments[" + $(this).data("id") + "]']").val();
          void 0 !== e && t.push({
              id: $(this).data("id"),
              input: e,
              comments: n
          })
      })), $.ajax({
          type: "POST",
          headers: {
              "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
          },
          dataType: "json",
          cache: !1,
          beforeSend: function() {
              loaderShow()
          },
          url: route("donor.changeKisok"),
          data: {
              kisokReview: t
          },
          success: function(e) {
              loaderShow(1), e.success && $("#CDCS_result").val(e.data.inquiryReferenceNumber), displaySuccessMessage(e.message)
          },
          error: function() {}
      })
  })), $(document).on("click", ".btnReviewkisokaccept", (function(e) {
      e.preventDefault();
      var t = $(this).data("value");
      $.ajax({
          type: "POST",
          headers: {
              "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
          },
          dataType: "json",
          cache: !1,
          beforeSend: function() {
              loaderShow()
          },
          url: route("donor.changeKisok"),
          data: {
              accept: t,
              visitId: $("#visitId").val(),
              slug: "phlebotomy"
          },
          success: function(e) {
              loaderShow(1), displaySuccessMessage(e.message), setTimeout((function() {
                  window.location.reload()
              }), 1e3)
          },
          error: function() {}
      })
  })), $("#btn_UCNgenerate").click((function() {
      loaderShow(), $("#ucn").val("001" + function(e) {
          for (var t = "", n = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789", o = 0; o < e;) t += n.charAt(Math.floor(62 * Math.random())), o += 1;
          return t
      }(7)), loaderShow(1)
  })), $("#btn_cdcscheck").click((function() {
      $.ajax({
          type: "POST",
          headers: {
              "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
          },
          dataType: "json",
          cache: !1,
          beforeSend: function() {
              loaderShow()
          },
          url: '{{route("donor.checkCDCR")}}',
          data: {
              visitId: $("#visitId").val()
          },
          success: function(e) {
              loaderShow(1), e.success && $("#CDCS_result").val(e.data.inquiryReferenceNumber), displaySuccessMessage(e.message)
          },
          error: function() {}
      })
  })), $(document).ready((function() {
      var t = new Date,
          n = t.toLocaleTimeString("en-US", {
              hour: "2-digit",
              minute: "2-digit",
              timeZone: "America/Los_Angeles"
          }).slice(0, 5);

      function a(e) {
          var t = arguments.length > 1 && void 0 !== arguments[1] ? arguments[1] : null;
          $.ajax({
              type: "GET",
              dataType: "json",
              headers: {
                  "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
              },
              data: {
                  collection_event_id: e
              },
              cache: !1,
              url: route("collection.exception"),
              success: function(e) {
                  var n, o;
                  e && null != e && e.success && (null != e && e.data && (null == (null == e || null === (n = e.data) || void 0 === n ? void 0 : n.length) || (null == e || null === (o = e.data) || void 0 === o ? void 0 : o.length) > 0) ? ($("#super_soft_collection_exception").empty(), $("#super_soft_collection_exception").append("<option >Choose Collection exception</option>"), $.each(null == e ? void 0 : e.data, (function(e, t) {
                      $('select[name="super_soft_collection_exception"]').append('<option value="' + t.id + '">' + t.name + "</option>")
                  })), null !== t && $("#super_soft_collection_exception").val(t)) : $("#super_soft_collection_exception").append("<option >Choose Collection exception</option>"))
              },
              error: function() {
                  $("#super_soft_collection_exception").empty()
              }
          })
      }
      $("#start_time").click((function() {
          document.getElementById("start_time").value = n
      })), $("#end_time").click((function() {
          document.getElementById("end_time").value = n
      })), $(".btn_items_search").each((function() {
          o($(this).data("field"))
      })), $("#collection_event").change((function() {
          var e = $(this).val();
          e ? a(e, null) : $("#super_soft_collection_exception").empty()
      })), $("#super_soft_collection_exception").change((function() {
          var t = $("#collection_event").val(),
              n = $("#super_soft_collection_exception").val();
          null == n && (n = $("#exception_id").val());
          var o = $("#forms").val(),
              a = $("#users").val(),
              c = $("#visitId").val();
          e || (e = !0, 6 == t && (null != t && null != n && null != o && null != a && null != c ? $.ajax({
              type: "POST",
              dataType: "json",
              headers: {
                  "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content")
              },
              data: {
                  collection_event_id: t,
                  collection_exception_id: n,
                  form_id: o,
                  send_to_nurse: a,
                  visitId: c
              },
              cache: !1,
              beforeSend: function() {
                  loaderShow()
              },
              url: route("screening.associate-forms"),
              success: function(e) {
                  var t, n;
                  (loaderShow(1), e && null != e && e.success) ? null != e && e.data && (null == (null == e || null === (t = e.data) || void 0 === t ? void 0 : t.length) || (null == e || null === (n = e.data) || void 0 === n ? void 0 : n.length) > 0) && displaySuccessMessage(e.message): displayErrorMessage(e.message)
              },
              complete: function() {
                  e = !1
              },
              error: function() {}
          }) : displayErrorMessage("Please select the data for associate the form")))
      }));
      var c = $("#collection_event").val(),
          s = $("#exception_id").val();
      c && (a(c, s), $("#super_soft_collection_exception").trigger("change"))
  })), $(".btn_items_search").one("click", (function() {
      var e = $(this).closest(".col-md-3").find(".lot-input");
      e.prop("readOnly") || t(e)
  })), $(".lot-input").on("blur", (function() {
      $(this).prop("readOnly") || t($(this))
  })), $(".btn_bleed_label_search").one("click", (function() {
      var e = $(this).closest(".col-md-3").find(".bleed-label");
      e.prop("readOnly") || n(e)
  })), $(".bleed-label").on("blur", (function() {
      $(this).prop("readOnly") || n($(this))
  }))
})();