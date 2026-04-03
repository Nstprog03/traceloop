
(() => {
  "use strict";
  $(document).ready((function() {
      var e = $(".currentLanguage").val();
      "3" == $('input[name="medication_status"]:checked').val() && ($("#medical_table").removeClass("d-none"), $('input[name="medication_status"]').trigger("change")), $('input[name="medication_status"]').on("change", (function() {
          "3" == $(this).val() ? ($("#medical_table").removeClass("d-none"), c()) : $("#medical_table").addClass("d-none")
      }));
      var t = 0,
          a = document.getElementById("medicationsData");
      if (a) var n = JSON.parse(a.getAttribute("data-medications"));
      else n = null;
      for (var o = 0; o < (null === (d = n) || void 0 === d ? void 0 : d.length); o++) {
          var d;
          r(++t, n[o]), l(t, n[o])
      }

      function l(e, t) {
          if (t) {
              var a = $("tbody tr:nth-child(" + 2 * e + ') select[name="frequency[]"]'),
                  n = t.frequency || "";
              a.find("option").each((function() {
                  $(this).val() == n && a.val(n)
              }))
          }
      }

      function r(e) {
          var a = arguments.length > 1 && void 0 !== arguments[1] ? arguments[1] : null;
          if (null != a) var n = function(e) {
              var a = "<tr>";
              return a += '<td><input type="text" name="medication[]" class="form-control" value="' + (null == e ? void 0 : e.medication) + '" placeholder="Medication" /></td>', a += '<td><input type="text" name="dosage[]" class="form-control" value="' + (null == e ? void 0 : e.dosage) + '" placeholder="Dosage" /></td>', a += '<td><input type="date" name="start_date[]" class="form-control" id="start_date" placeholder="Start date" value="' + (null == e ? void 0 : e.start_date) + '" /></td>', a += '<td><input type="date" name="end_date[]" class="form-control" id="end_date" placeholder="End date" value="' + (null == e ? void 0 : e.end_date) + '" /></td></tr>', a += '<tr id="mdrow_two_' + t + '"><td><input type="date" name="followup_date[]" class="form-control" id="followup_date" placeholder="Followup date" value="' + (null == e ? void 0 : e.followup_date) + '" /></td>', a += '<td><select name="frequency[]" class="form-select frequency" aria-label="Select Frequency" ></select></td>', a += '<td><input type="text" name="deferral_type[]" class="form-control" id="deferral_type" placeholder="Deferral type" value="' + (null == e ? void 0 : e.deferral_type) + '" /></td>', a + '<td><textarea name="comments[]" rows="1" class="form-control" id="comments" placeholder="Comments">' + (null == e ? void 0 : e.comments) + "</textarea></td>"
          }(a);
          else n = function() {
              var e = "<tr>";
              return e += '<td><input type="text" name="medication[]" class="form-control" placeholder="Medication" /></td>', e += '<td><input type="text" name="dosage[]" class="form-control"  placeholder="Dosage" /></td>', e += '<td><input type="date" name="start_date[]" class="form-control" id="start_date" placeholder="Start date" /></td>', e += '<td><input type="date" name="end_date[]" class="form-control" id="end_date" placeholder="End date" /></td></tr>', e += '<tr id="mdrow_two_' + t + '"><td><input type="date" name="followup_date[]" class="form-control" id="followup_date" placeholder="Followup date" /></td>', e += '<td><select name="frequency[]" class="form-select frequency" aria-label="Select Frequency" ></select></td>', e += '<td><input type="text" name="deferral_type[]" class="form-control" id="deferral_type" placeholder="Deferral type" /></td>', e + '<td><textarea name="comments[]" rows="1" class="form-control" id="comments" placeholder="Comments"></textarea></td>'
          }();
          e > 1 ? (n += '<td><button type="button" name="remove" id="del_' + t + '" value="' + t + '" class="btn btn-danger remove"><i class="fas fa-trash-alt" style="font-size:20px"></i></button></td></tr>', $("tbody").append(n)) : (n += '<td><button type="button" name="add" id="add" class="btn btn-success"><i class="fas fa-plus-circle" style="font-size:20px"></i></button></td></tr>', $("tbody").html(n)),
              function() {
                  var e = arguments.length > 0 && void 0 !== arguments[0] ? arguments[0] : 0,
                      t = arguments.length > 1 && void 0 !== arguments[1] ? arguments[1] : null,
                      a = $('tbody tr:last select[name="frequency[]"]');
                  a.empty(), a.append($("<option>").text("Select the frequency").val("")), $.ajax({
                      url: route("admin/get-frequencies"),
                      type: "GET",
                      success: function(n) {
                          $.each(n.data, (function(e, t) {
                              a.append($("<option>").text(t).val(e))
                          })), l(e, t)
                      }
                  })
              }(e, a)
      }

      function c() {
          r($("#medical_table tbody tr").length + 1)
      }
      $(document).on("click", "#add", (function() {
          t++, c()
      })), $(document).on("click", ".remove", (function() {
          var e = $(this).closest("tr"),
              t = e.prev("tr");
          e.remove(), t.remove()
      })), $("#start_date").flatpickr({
          locale: e,
          dateFormat: "Y-m-d",
          disableMobile: "true"
      }), $("#end_date").flatpickr({
          locale: e,
          dateFormat: "Y-m-d",
          disableMobile: "true"
      }), $("#followup_date").flatpickr({
          locale: e,
          dateFormat: "Y-m-d",
          disableMobile: "true"
      })
  })), $("#start_date").change((function() {
      $("#start_date").val();
      var e = $(this).val();
      $("#start_date").val(e)
  })), $("#end_date").change((function() {
      $("#end_date").val();
      var e = $(this).val();
      $("#end_date").val(e)
  })), $("#followup_date").change((function() {
      $("#followup_date").val();
      var e = $(this).val();
      $("#followup_date").val(e)
  }));
  var e = $('[name="medication_status"]'),
      t = $("#medical_history");

  function a() {
      "3" === $('[name="medication_status"]:checked').val() ? t.removeClass("d-none") : t.addClass("d-none")
  }
  a(), e.on("change", a), $(document).on("click", "#btnReviewkisok", (function(e) {
      e.preventDefault();
      var t = [];
      $(".nurseAnswer1").each((function() {
          var e = $("input[name='answers[" + $(this).data("id") + "]']:checked").val(),
              a = $("textarea[name='comments[" + $(this).data("id") + "]']").val();
          void 0 !== e && t.push({
              id: $(this).data("id"),
              input: e,
              comments: a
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

        var notAllow = true;
        $('.comments:not(.d-none)').each(function(index, element) {
            let val = $(this).val();
            if(val == '') {
                notAllow = false;
            }
        });

        console.log("hey");
        console.log(notAllow);
    
        if(notAllow === true) {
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
                    slug: "physical"
                },
                success: function(e) {
                    loaderShow(1), displaySuccessMessage(e.message), setTimeout((function() {
                        window.location.reload()
                    }), 1e3)
                },
                error: function() {}
            })
        } else {
            alert("Kindly fill-up all notes!");
        } 
  })), $("#btn_UCNgenerate").click((function() {
      loaderShow(), $("#ucn").val("001" + function(e) {
          for (var t = "", a = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789", n = 0; n < e;) t += a.charAt(Math.floor(62 * Math.random())), n += 1;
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
          url: route("donor.checkCDCR"),
          data: {
              visitId: $("#visitId").val()
          },
          success: function(e) {
              loaderShow(1), e.success && $("#CDCS_result").val(e.data.inquiryReferenceNumber), displaySuccessMessage(e.message)
          },
          error: function() {}
      })
  }));
  var n = document.getElementById("is_donor_suitability_yes"),
      o = document.getElementById("is_donor_suitability_no"),
      d = $("#visitId").val(),
      l = $("#donorId").val();
  n && n.addEventListener("change", (function() {
      n.checked && ($("#physical_section").addClass("d-none"), function() {
          var e = arguments.length > 0 && void 0 !== arguments[0] ? arguments[0] : null,
              t = arguments.length > 1 && void 0 !== arguments[1] ? arguments[1] : null;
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
              url: route("screening.show-donor-suitability-form"),
              data: {
                  visitId: e,
                  donorId: t
              },
              success: function(t) {
                  if (loaderShow(1), t && null != t && t.success) {
                      if (null != t && t.data) {
                          var a = t.data.form_id,
                              n = route("front.forms", [a, "null", "null", e]);
                          window.open(n, "_blank")
                      }
                      displaySuccessMessage(t.message)
                  } else displayErrorMessage(t.message)
              },
              error: function(e) {
                  displayErrorMessage(e.message)
              }
          })
      }(d, l))
  })), o && o.addEventListener("change", (function() {
      o.checked && $("#physical_section").removeClass("d-none")
  }))
})();