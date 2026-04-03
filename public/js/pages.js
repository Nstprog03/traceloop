/*! For license information please see pages.js.LICENSE.txt */
(() => {
    var manAvatar = 'donor/male.png';
    var womanAvatar = 'donor/female.png';
  var __webpack_modules__ = {
          3394: () => {
              listenClick(".languageSelection", (function() {
                  var e = $(this).data("prefix-value");
                  $.ajax({
                      type: "POST",
                      url: route("front.change.language"),
                      data: {
                          _token: csrfToken,
                          languageName: e
                      },
                      success: function() {
                          location.reload()
                      }
                  })
              }))
          },
          4045: () => {
              function e(t) {
                  return e = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function(e) {
                      return typeof e
                  } : function(e) {
                      return e && "function" == typeof Symbol && e.constructor === Symbol && e !== Symbol.prototype ? "symbol" : typeof e
                  }, e(t)
              }

              function t(t, n, a) {
                  var r;
                  return r = function(t, n) {
                      if ("object" != e(t) || !t) return t;
                      var a = t[Symbol.toPrimitive];
                      if (void 0 !== a) {
                          var r = a.call(t, n || "default");
                          if ("object" != e(r)) return r;
                          throw new TypeError("@@toPrimitive must return a primitive value.")
                      }
                      return ("string" === n ? String : Number)(t)
                  }(n, "string"), (n = "symbol" == e(r) ? r : r + "") in t ? Object.defineProperty(t, n, {
                      value: a,
                      enumerable: !0,
                      configurable: !0,
                      writable: !0
                  }) : t[n] = a, t
              }
              document.addEventListener("turbo:load", (function() {
                  if (!$("#appointmentDateFilter").length) return;
                  var e = moment().startOf("week"),
                      n = moment().endOf("week");

                  function a(e, t) {
                      $("#appointmentDateFilter").val(e.format("YYYY-MM-DD") + " - " + t.format("YYYY-MM-DD"))
                  }
                  $("#appointmentDateFilter").daterangepicker({
                      startDate: e,
                      endDate: n,
                      opens: "left",
                      showDropdowns: !0,
                      locale: {
                          customRangeLabel: Lang.get("messages.common.custom"),
                          applyLabel: Lang.get("messages.common.apply"),
                          cancelLabel: Lang.get("messages.common.cancel"),
                          fromLabel: Lang.get("messages.common.from"),
                          toLabel: Lang.get("messages.common.to"),
                          monthNames: [Lang.get("messages.months.jan"), Lang.get("messages.months.feb"), Lang.get("messages.months.mar"), Lang.get("messages.months.apr"), Lang.get("messages.months.may"), Lang.get("messages.months.jun"), Lang.get("messages.months.jul"), Lang.get("messages.months.aug"), Lang.get("messages.months.sep"), Lang.get("messages.months.oct"), Lang.get("messages.months.nov"), Lang.get("messages.months.dec")],
                          daysOfWeek: [Lang.get("messages.weekdays.sun"), Lang.get("messages.weekdays.mon"), Lang.get("messages.weekdays.tue"), Lang.get("messages.weekdays.wed"), Lang.get("messages.weekdays.thu"), Lang.get("messages.weekdays.fri"), Lang.get("messages.weekdays.sat")]
                      },
                      ranges: t(t(t(t(t(t({}, Lang.get("messages.datepicker.today"), [moment(), moment()]), Lang.get("messages.datepicker.yesterday"), [moment().subtract(1, "days"), moment().subtract(1, "days")]), Lang.get("messages.datepicker.this_week"), [moment().startOf("week"), moment().endOf("week")]), Lang.get("messages.datepicker.last_30_days"), [moment().subtract(29, "days"), moment()]), Lang.get("messages.datepicker.this_month"), [moment().startOf("month"), moment().endOf("month")]), Lang.get("messages.datepicker.last_month"), [moment().subtract(1, "month").startOf("month"), moment().subtract(1, "month").endOf("month")])
                  }, a), a(e, n)
              }));
              $("#appointmentDateFilter");
              listenClick("#appointmentResetFilter", (function() {
                  $("#paymentStatus").val(0).trigger("change"), $("#appointmentStatus").val(1).trigger("change"), $("#appointmentDateFilter").data("daterangepicker").setStartDate(moment().startOf("week").format("MM/DD/YYYY")), $("#appointmentDateFilter").data("daterangepicker").setEndDate(moment().endOf("week").format("MM/DD/YYYY")), hideDropdownManually($("#apptmentFilterBtn"), $(".dropdown-menu"))
              })), listenClick("#doctorApptResetFilter", (function() {
                  $("#doctorApptPaymentStatus").val(1).trigger("change"), $("#appointmentDateFilter").data("daterangepicker").setStartDate(moment().startOf("week").format("MM/DD/YYYY")), $("#appointmentDateFilter").data("daterangepicker").setEndDate(moment().endOf("week").format("MM/DD/YYYY")), hideDropdownManually($("#doctorAptFilterBtn"), $(".dropdown-menu"))
              })), listenClick(".appointment-delete-btn", (function(e) {
                  var t = $(e.currentTarget).data("id");
                  deleteItem(route("appointments.destroy", t), Lang.get("messages.web.appointment"))
              })), listenChange(".appointment-status-change", (function() {
                  var e = $(this).val(),
                      t = $(this).data("id"),
                      n = $(this);
                  $.ajax({
                      url: route("change-status", t),
                      type: "POST",
                      data: {
                          appointmentId: t,
                          appointmentStatus: e
                      },
                      success: function(e) {
                          $(n).children("option.booked").addClass("hide"), Turbo.visit(window.location.href), displaySuccessMessage(e.message)
                      }
                  })
              })), listenChange(".appointment-change-payment-status", (function() {
                  var e = $(this).val(),
                      t = $(this).data("id");
                  $("#paymentStatusModal").modal("show").appendTo("body"), $("#paymentStatus").val(e), $("#appointmentId").val(t)
              })), listenChange("#appointmentDateFilter", (function() {
                  window.livewire.emit("changeDateFilter", $(this).val()), window.livewire.emit("changeStatusFilter", $("#appointmentStatus").val()), window.livewire.emit("changePaymentTypeFilter", $("#paymentStatus").val())
              })), listenChange("#paymentStatus", (function() {
                  window.livewire.emit("changeDateFilter", $("#appointmentDateFilter").val()), window.livewire.emit("changeStatusFilter", $("#appointmentStatus").val()), window.livewire.emit("changePaymentTypeFilter", $(this).val())
              })), listenChange("#doctorApptPaymentStatus", (function() {
                  window.livewire.emit("changeDateFilter", $("#appointmentDateFilter").val()), window.livewire.emit("changeStatusFilter", $(this).val())
              })), listenChange("#appointmentStatus", (function() {
                  window.livewire.emit("changeDateFilter", $("#appointmentDateFilter").val()), window.livewire.emit("changeStatusFilter", $(this).val()), window.livewire.emit("changePaymentTypeFilter", $("#paymentStatus").val())
              })), listenSubmit("#appointmentPaymentStatusForm", (function(e) {
                  e.preventDefault();
                  var t = $("#paymentStatus").val(),
                      n = $("#appointmentId").val(),
                      a = $("#paymentType").val();
                  $.ajax({
                      url: route("change-payment-status", n),
                      type: "POST",
                      data: {
                          appointmentId: n,
                          paymentStatus: t,
                          paymentMethod: a,
                          loginUserId: currentLoginUserId
                      },
                      success: function(e) {
                          e.success && (displaySuccessMessage(e.message), $("#paymentStatusModal").modal("hide"), location.reload())
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              }))
          },
          4377: () => {
              document.addEventListener("turbo:load", (function() {
                  p(), h()
              }));
              var e, t, n, a, r, i, s, o, l, d, c = !1,
                  u = null,
                  m = {
                      id: "",
                      uId: "",
                      eventName: "",
                      patientName: "",
                      eventDescription: "",
                      eventStatus: "",
                      startDate: "",
                      endDate: "",
                      amount: 0,
                      service: "",
                      doctorName: ""
                  };
              var p = function() {
                      if ($("#adminAppointmentCalendar").length && "patient" != usersRole) {
                          var t = document.getElementById("adminAppointmentCalendar"),
                              n = $(".currentLanguage").val();
                          (e = new FullCalendar.Calendar(t, {
                              locale: n,
                              themeSystem: "bootstrap5",
                              height: 750,
                              buttonText: {
                                  today: Lang.get("messages.datepicker.today"),
                                  month: Lang.get("messages.admin_dashboard.month")
                              },
                              headerToolbar: {
                                  left: "title",
                                  center: "prev,next today",
                                  right: "dayGridMonth"
                              },
                              initialDate: new Date,
                              timeZone: "UTC",
                              dayMaxEvents: !0,
                              events: function(e, t, n) {
                                  $.ajax({
                                      url: route("appointments.calendar"),
                                      type: "GET",
                                      data: e,
                                      success: function(e) {
                                          e.success && t(e.data)
                                      },
                                      error: function(e) {
                                          displayErrorMessage(e.responseJSON.message), n()
                                      }
                                  })
                              },
                              eventMouseEnter: function(e) {
                                  g({
                                      id: e.event.id,
                                      title: e.event.title,
                                      startStr: e.event.startStr,
                                      endStr: e.event.endStr,
                                      patient: e.event.extendedProps.patient,
                                      status: e.event.extendedProps.status,
                                      amount: e.event.extendedProps.amount,
                                      uId: e.event.extendedProps.uId,
                                      service: e.event.extendedProps.service,
                                      doctorName: e.event.extendedProps.doctorName
                                  }), f(e.el)
                              },
                              eventMouseLeave: function() {
                                  v()
                              },
                              eventClick: function(e) {
                                  v(), u = e.event.id, g({
                                      id: e.event.id,
                                      title: e.event.title,
                                      startStr: e.event.startStr,
                                      endStr: e.event.endStr,
                                      patient: e.event.extendedProps.patient,
                                      status: e.event.extendedProps.status,
                                      amount: e.event.extendedProps.amount,
                                      uId: e.event.extendedProps.uId,
                                      service: e.event.extendedProps.service,
                                      doctorName: e.event.extendedProps.doctorName
                                  }), w()
                              }
                          })).render()
                      }
                  },
                  h = function() {
                      if ($("#eventModal").length) {
                          var e = document.getElementById("eventModal");
                          s = new bootstrap.Modal(e), t = e.querySelector('[data-calendar="event_name"]'), r = e.querySelector('[data-calendar="event_patient_name"]'), e.querySelector('[data-calendar="event_description"]'), n = e.querySelector('[data-calendar="event_status"]'), d = e.querySelector('[data-calendar="event_amount"]'), l = e.querySelector('[data-calendar="event_uId"]'), o = e.querySelector('[data-calendar="event_service"]'), a = e.querySelector('[data-calendar="event_start_date"]'), i = e.querySelector('[data-calendar="event_end_date"]')
                      }
                  },
                  g = function(e) {
                      m.id = e.id, m.eventName = e.title, m.patientName = e.patient, m.eventDescription = e.description, m.eventStatus = e.status, m.startDate = e.startStr, m.endDate = e.endStr, m.amount = e.amount, m.uId = e.uId, m.service = e.service, m.doctorName = e.doctorName
                  },
                  f = function(e) {
                      v();
                      var t = m.allDay ? moment(m.startDate).format("Do MMM, YYYY") : moment(m.startDate).format("Do MMM, YYYY - h:mm a"),
                          n = m.allDay ? moment(m.endDate).format("Do MMM, YYYY") : moment(m.endDate).format("Do MMM, YYYY - h:mm a");
                      m.doctorName, m.patientName
                  },
                  v = function() {
                      c && (undefined.dispose(), c = !1)
                  },
                  w = function() {
                      var e, c;
                      $(".fc-popover").addClass("hide"), s.show();
                      var u = $("#bookCalenderConst").val(),
                          p = $("#checkInCalenderConst").val(),
                          h = $("#checkOutCalenderConst").val(),
                          g = $("#cancelCalenderConst").val();
                      e = moment(m.startDate).utc().format("DD MMM, YYYY - h:mm A"), c = moment(m.endDate).utc().format("DD MMM, YYYY - h:mm A"), i.innerText = ": " + c, a.innerText = ": " + e, t.innerText = "Doctor: " + m.doctorName, r.innerText = "Patient: " + m.patientName, $(n).empty(), $(n).append('\n<option class="booked" disabled value="'.concat(u, '" ').concat(m.eventStatus == u ? "selected" : "", ">").concat(Lang.get("messages.appointment.booked"), '</option>\n<option value="').concat(p, '" ').concat(m.eventStatus == p ? "selected" : "", " ").concat(m.eventStatus == p ? "selected" : "", "\n    ").concat(m.eventStatus == g || m.eventStatus == h ? "disabled" : "", ">").concat(Lang.get("messages.appointment.check_in"), '</option>\n<option value="').concat(h, '" ').concat(m.eventStatus == h ? "selected" : "", "\n    ").concat(m.eventStatus == g || m.eventStatus == u ? "disabled" : "", ">").concat(Lang.get("messages.appointment.check_out"), '</option>\n<option value="').concat(g, '" ').concat(m.eventStatus == g ? "selected" : "", " ").concat(m.eventStatus == p ? "disabled" : "", "\n   ").concat(m.eventStatus == h ? "disabled" : "", ">").concat(Lang.get("messages.appointment.cancelled"), "</option>\n")), $(n).val(m.eventStatus).trigger("change"), d.innerText = addCommas(m.amount), l.innerText = m.uId, o.innerText = m.service
                  };
              listenChange("#changeAppointmentStatus", (function() {
                  if (!$(this).val()) return !1;
                  var t = $(this).val(),
                      n = u;
                  if (parseInt(t) === m.eventStatus) return !1;
                  $.ajax({
                      url: route("change-status", n),
                      type: "POST",
                      data: {
                          appointmentId: n,
                          appointmentStatus: t
                      },
                      success: function(t) {
                          displaySuccessMessage(t.message), $("#eventModal").modal("hide"), e.refetchEvents()
                      }
                  })
              }))
          },
          5996: (e, t, n) => {
              "use strict";
              n(6208);
              document.addEventListener("turbo:load", (function() {
                  if (!$("#appointmentDate").length) return;
                  var e = $(".currentLanguage").val();
                  $("#appointmentDate").flatpickr({
                      locale: e,
                      minDate: new Date,
                      disableMobile: !0
                  }), $(".no-time-slot").removeClass("d-none")
              }));
              var a, r, i = $("#appointmentDate"),
                  s = (new Date).getTimezoneOffset();
              s = 0 === s ? 0 : -s, listenChange("#appointmentDate", (function() {
                  a = $(this).val();
                  var e = $("#patientRole").val(),
                      t = $("#appointmentIsEdit").val();
                  $(".appointment-slot-data").html("");
                  var n = isEmpty(e) ? route("doctor-session-time") : route("patients.doctor-session-time");
                  $.ajax({
                      url: n,
                      type: "GET",
                      data: {
                          adminAppointmentDoctorId: $("#adminAppointmentDoctorId").val(),
                          date: a,
                          timezone_offset_minutes: s
                      },
                      success: function(e) {
                          e.success && (null != e.data.bookedSlot && e.data.bookedSlot.length > 0 && 0 == e.data.slots.length && ($(".no-time-slot").addClass("d-none"), $(".doctor-time-over").removeClass("d-none")), $.each(e.data.slots, (function(n, a) {
                              t && fromTime == a ? ($(".no-time-slot").addClass("d-none"), $(".doctor-time-over").addClass("d-none"), $(".appointment-slot-data").append('<span class="time-slot col-2  activeSlot" data-id="' + a + '">' + a + "</span>")) : ($(".no-time-slot").addClass("d-none"), $(".doctor-time-over").addClass("d-none"), null == e.data.bookedSlot ? $(".appointment-slot-data").append('<span class="time-slot col-2" data-id="' + a + '">' + a + "</span>") : -1 !== $.inArray(a, e.data.bookedSlot) ? $(".appointment-slot-data").append('<span class="time-slot col-2 bookedSlot " data-id="' + a + '">' + a + "</span>") : $(".appointment-slot-data").append('<span class="time-slot col-2" data-id="' + a + '">' + a + "</span>"))
                          })))
                      },
                      error: function(e) {
                          $(".no-time-slot").removeClass("d-none"), $(".doctor-time-over").addClass("d-none"), displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), listenClick(".time-slot", (function() {
                  $(".time-slot").hasClass("activeSlot") ? ($(".time-slot").removeClass("activeSlot"), $(this).addClass("activeSlot")) : $(this).addClass("activeSlot");
                  var e = $(this).attr("data-id").split("-"),
                      t = e[0],
                      n = e[1];
                  $("#timeSlot").val(""), $("#toTime").val(""), $("#timeSlot").val(t), $("#toTime").val(n)
              }));
              var o;
              parseInt($("#addFees").val());

              function l(e) {
                  $.ajax({
                      type: "POST",
                      url: route("razorpay.failed"),
                      data: {
                          data: e
                      },
                      success: function(e) {
                          e.success && displaySuccessMessage(e.message)
                      },
                      error: function() {}
                  })
              }
              listenChange("#adminAppointmentDoctorId", (function() {
                  $("#chargeId").val(""), $("#payableAmount").val(""), i.val(""), $("#addFees").val(""), $(".appointment-slot-data").html(""), $(".no-time-slot").removeClass("d-none");
                  var e = isEmpty(userRole) ? route("get-service") : route("patients.get-service");
                  $.ajax({
                      url: e,
                      type: "GET",
                      data: {
                          appointmentDoctorId: $(this).val()
                      },
                      success: function(e) {
                          e.success && ($("#appointmentDate").removeAttr("disabled"), $("#appointmentServiceId").empty(), $("#appointmentServiceId").append($('<option value=""></option>').text(Lang.get("messages.common.select_service"))), $.each(e.data, (function(e, t) {
                              $("#appointmentServiceId").append($("<option></option>").attr("value", t.id).text(t.name))
                          })))
                      }
                  })
              })), listenChange("#appointmentServiceId", (function() {
                  var e = isEmpty(userRole) ? route("get-charge") : route("patients.get-charge");
                  $.ajax({
                      url: e,
                      type: "GET",
                      data: {
                          chargeId: $(this).val()
                      },
                      success: function(e) {
                          e.success && ($("#chargeId").val(""), $("#addFees").val(""), $("#payableAmount").val(""), e.data && ($("#chargeId").val(e.data.charges), $("#payableAmount").val(e.data.charges), r = e.data.charges))
                      }
                  })
              })), listenKeyup("#addFees", (function(e) {
                  8 != e.which && isNaN(String.fromCharCode(e.which)) && e.preventDefault(), o = "", o = parseFloat(r) + parseFloat($(this).val() ? $(this).val() : 0), $("#payableAmount").val(o.toFixed(2))
              })), listenSubmit("#addAppointmentForm", (function(e) {
                  e.preventDefault();
                  var t = new FormData($(this)[0]);
                  $(".submitAppointmentBtn").prop(Lang.get("messages.common.discard"), !0), $(".submitAppointmentBtn").text(Lang.get("messages.common.please_wait")), $.ajax({
                      url: $(this).attr("action"),
                      type: "POST",
                      data: t,
                      processData: !1,
                      contentType: !1,
                      success: function(e) {
                          if (e.success) {
                              var t = e.data.appointmentId;
                              if (displaySuccessMessage(e.message), $("#addAppointmentForm")[0].reset(), $("#addAppointmentForm").val("").trigger("change"), e.data.payment_type == $("#paystackMethod").val()) return location.href = e.data.redirect_url;
                              if (e.data.payment_type == $("#paytmMethod").val() && window.location.replace(route("paytm.init", {
                                      appointmentId: t
                                  })), e.data.payment_type == $("#authorizeMethod").val() && Turbo.visit(route("authorize.init", {
                                      appointmentId: t
                                  })), e.data.payment_type == $("#paypalMethod").val() && $.ajax({
                                      type: "GET",
                                      url: route("paypal.init"),
                                      data: {
                                          appointmentId: t
                                      },
                                      success: function(e) {
                                          200 == e.status && (location.href = e.link)
                                      },
                                      error: function(e) {}
                                  }), e.data.payment_type == $("#manuallyMethod").val() && window.location.replace(route("manually-payment", {
                                      appointmentId: t
                                  })), e.data.payment_type == $("#stripeMethod").val()) {
                                  var n = e.data[0].sessionId;
                                  stripe.redirectToCheckout({
                                      sessionId: n
                                  }).then((function(e) {
                                      manageAjaxErrors(e)
                                  }))
                              }
                              e.data.payment_type == $("#razorpayMethodMethod").val() && $.ajax({
                                  type: "POST",
                                  url: route("razorpay.init"),
                                  data: {
                                      appointmentId: t
                                  },
                                  success: function(e) {
                                      if (e.success) {
                                          var n = e.data,
                                              a = n.id,
                                              r = n.amount,
                                              i = n.name,
                                              s = n.email,
                                              o = n.contact;
                                          options.amount = r, options.order_id = a, options.prefill.name = i, options.prefill.email = s, options.prefill.contact = o, options.prefill.appointmentID = t;
                                          var d = new Razorpay(options);
                                          d.open(), d.on("payment.failed", l)
                                      }
                                  },
                                  error: function(e) {},
                                  complete: function() {}
                              })
                          }
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message), $(".submitAppointmentBtn").prop(Lang.get("messages.common.discard"), !1), $(".submitAppointmentBtn").text(Lang.get("messages.common.save"))
                      },
                      complete: function() {}
                  })
              }))
          },
          9185: () => {
              function e(t) {
                  return e = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function(e) {
                      return typeof e
                  } : function(e) {
                      return e && "function" == typeof Symbol && e.constructor === Symbol && e !== Symbol.prototype ? "symbol" : typeof e
                  }, e(t)
              }

              function t(t, n, a) {
                  var r;
                  return r = function(t, n) {
                      if ("object" != e(t) || !t) return t;
                      var a = t[Symbol.toPrimitive];
                      if (void 0 !== a) {
                          var r = a.call(t, n || "default");
                          if ("object" != e(r)) return r;
                          throw new TypeError("@@toPrimitive must return a primitive value.")
                      }
                      return ("string" === n ? String : Number)(t)
                  }(n, "string"), (n = "symbol" == e(r) ? r : r + "") in t ? Object.defineProperty(t, n, {
                      value: a,
                      enumerable: !0,
                      configurable: !0,
                      writable: !0
                  }) : t[n] = a, t
              }

              function n(e) {
                  $.ajax({
                      type: "POST",
                      url: route("razorpay.failed"),
                      data: {
                          data: e
                      },
                      success: function(e) {
                          e.success && displaySuccessMessage(e.message)
                      },
                      error: function() {}
                  })
              }
              document.addEventListener("turbo:load", (function() {
                  if (!$("#patientAppointmentDate").length) return;
                  var e = moment().startOf("week"),
                      n = moment().endOf("week");

                  function a(e, t) {
                      $("#patientAppointmentDate").val(e.format("YYYY-MM-DD") + " - " + t.format("YYYY-MM-DD"))
                  }
                  $("#patientAppointmentDate").daterangepicker({
                      startDate: e,
                      endDate: n,
                      opens: "left",
                      showDropdowns: !0,
                      locale: {
                          customRangeLabel: Lang.get("messages.common.custom"),
                          applyLabel: Lang.get("messages.common.apply"),
                          cancelLabel: Lang.get("messages.common.cancel"),
                          fromLabel: Lang.get("messages.common.from"),
                          toLabel: Lang.get("messages.common.to"),
                          monthNames: [Lang.get("messages.months.jan"), Lang.get("messages.months.feb"), Lang.get("messages.months.mar"), Lang.get("messages.months.apr"), Lang.get("messages.months.may"), Lang.get("messages.months.jun"), Lang.get("messages.months.jul"), Lang.get("messages.months.aug"), Lang.get("messages.months.sep"), Lang.get("messages.months.oct"), Lang.get("messages.months.nov"), Lang.get("messages.months.dec")],
                          daysOfWeek: [Lang.get("messages.weekdays.sun"), Lang.get("messages.weekdays.mon"), Lang.get("messages.weekdays.tue"), Lang.get("messages.weekdays.wed"), Lang.get("messages.weekdays.thu"), Lang.get("messages.weekdays.fri"), Lang.get("messages.weekdays.sat")]
                      },
                      ranges: t(t(t(t(t(t({}, Lang.get("messages.datepicker.today"), [moment(), moment()]), Lang.get("messages.datepicker.yesterday"), [moment().subtract(1, "days"), moment().subtract(1, "days")]), Lang.get("messages.datepicker.this_week"), [moment().startOf("week"), moment().endOf("week")]), Lang.get("messages.datepicker.last_30_days"), [moment().subtract(29, "days"), moment()]), Lang.get("messages.datepicker.this_month"), [moment().startOf("month"), moment().endOf("month")]), Lang.get("messages.datepicker.last_month"), [moment().subtract(1, "month").startOf("month"), moment().subtract(1, "month").endOf("month")])
                  }, a), a(e, n)
              })), listenClick("#patientPanelApptmentResetFilter", (function() {
                  livewire.emit("refresh"), $("#patientPaymentStatus").val(0).trigger("change"), $("#patientAppointmentStatus").val(1).trigger("change"), $("#patientAppointmentDate").data("daterangepicker").setStartDate(moment().startOf("week").format("MM/DD/YYYY")), $("#patientAppointmentDate").data("daterangepicker").setEndDate(moment().endOf("week").format("MM/DD/YYYY")), hideDropdownManually($("#patientPanelApptFilterBtn"), $(".dropdown-menu"))
              })), listenChange("#patientAppointmentDate", (function() {
                  window.livewire.emit("changeDateFilter", $(this).val())
              })), listenChange("#patientPaymentStatus", (function() {
                  window.livewire.emit("changeDateFilter", $("#patientAppointmentDate").val()), window.livewire.emit("changePaymentTypeFilter", $(this).val())
              })), listenChange("#patientAppointmentStatus", (function() {
                  window.livewire.emit("changeDateFilter", $("#patientAppointmentDate").val()), window.livewire.emit("changeStatusFilter", $(this).val())
              })), document.addEventListener("livewire:load", (function() {
                  window.livewire.hook("message.processed", (function() {
                      $("#patientPaymentStatus").length && $("#patientPaymentStatus").select2(), $("#patientAppointmentStatus").length && $("#patientAppointmentStatus").select2()
                  }))
              })), listenClick(".patient-panel-apptment-delete-btn", (function(e) {
                  var t = $("#userRole").val(),
                      n = $(e.currentTarget).data("id"),
                      a = isEmpty(t) ? route("appointments.destroy", n) : route("patients.appointments.destroy", n);
                  (a, "Appointment")
              })), listenClick(".patient-cancel-appointment", (function(e) {
                  var t = $(e.currentTarget).data("id");
                  cancelAppointment(route("patients.cancel-status"), Lang.get("messages.web.appointment"), t)
              })), window.cancelAppointment = function(e, t, n) {
                  swal({
                      title: Lang.get("messages.common.cancelled_appointment"),
                      text: Lang.get("messages.common.are_you_sure_cancel") + t + " ?",
                      type: "warning",
                      icon: "warning",
                      showCancelButton: !0,
                      closeOnConfirm: !1,
                      confirmButtonColor: "#266CB0",
                      showLoaderOnConfirm: !0,
                      buttons: {
                          confirm: Lang.get("messages.common.yes"),
                          cancel: Lang.get("messages.common.no")
                      }
                  }).then((function(e) {
                      e && function(e, t, n) {
                          $.ajax({
                              url: route("patients.cancel-status"),
                              type: "POST",
                              data: {
                                  appointmentId: n
                              },
                              success: function(e) {
                                  e.success && livewire.emit("refresh"), swal({
                                      title: Lang.get("messages.common.cancelled_appointment"),
                                      text: t + Lang.get("messages.common.has_cancel"),
                                      icon: "success",
                                      confirmButtonColor: "#266CB0",
                                      timer: 2e3
                                  })
                              },
                              error: function(e) {
                                  swal({
                                      title: "Error",
                                      icon: "error",
                                      text: e.responseJSON.message,
                                      type: "error",
                                      confirmButtonColor: "#266CB0",
                                      timer: 5e3
                                  })
                              }
                          })
                      }(0, t, n)
                  }))
              }, listenClick("#submitBtn", (function(e) {
                  e.preventDefault();
                  var t = $("#paymentGatewayType").val();
                  if (isEmpty(t)) return displayErrorMessage(Lang.get("messages.flash.select_payment")), !1;
                  var a = $("#patientAppointmentId").val(),
                      r = $("#patientPaymentForm").find("#submitBtn");
                  return setAdminBtnLoader(r), 2 == t && $.ajax({
                      url: route("patients.appointment-payment"),
                      type: "POST",
                      data: {
                          appointmentId: a
                      },
                      success: function(e) {
                          var t = e.data.sessionId;
                          stripe.redirectToCheckout({
                              sessionId: t
                          }).then((function(e) {
                              manageAjaxErrors(e)
                          }))
                      }
                  }), 7 == t && window.location.replace(route("paytm.init", {
                      appointmentId: a
                  })), 3 == t && window.location.replace(route("paystack.init", {
                      appointmentData: a
                  })), 6 == t && window.location.replace(route("authorize.init", {
                      appointmentId: a
                  })), 4 == t && $.ajax({
                      type: "GET",
                      url: route("paypal.init"),
                      data: {
                          appointmentId: a
                      },
                      success: function(e) {
                          if (200 == e.status) {
                              location.href = e.link
                          }
                      },
                      error: function(e) {},
                      complete: function() {}
                  }), 5 == t && $.ajax({
                      type: "POST",
                      url: route("razorpay.init"),
                      data: {
                          appointmentId: a
                      },
                      success: function(e) {
                          if (e.success) {
                              var t = e.data,
                                  r = t.id,
                                  i = t.amount,
                                  s = t.name,
                                  o = t.email,
                                  l = t.contact;
                              options.amount = i, options.order_id = r, options.prefill.name = s, options.prefill.email = o, options.prefill.contact = l, options.prefill.appointmentID = a;
                              var d = new Razorpay(options);
                              d.open(), d.on("payment.failed", n)
                          }
                      },
                      error: function(e) {},
                      complete: function() {}
                  }), !1
              })), listenClick(".payment-btn", (function(e) {
                  var t = $(this).data("id");
                  $("#paymentGatewayModal").modal("show").appendTo("body"), $("#patientAppointmentId").val(t)
              })), listen("hidden.bs.modal", "#paymentGatewayModal", (function(e) {
                  $("#patientPaymentForm")[0].reset(), $("#paymentGatewayType").val(null).trigger("change")
              }))
          },
          6261: () => {
              document.addEventListener("turbo:load", (function() {
                  if (!$("#appointmentCalendar").length) return;
                  c(), u()
              }));
              var e, t, n, a, r, i, s, o, l = !1,
                  d = {
                      id: "",
                      uId: "",
                      eventName: "",
                      eventDescription: "",
                      eventStatus: "",
                      startDate: "",
                      endDate: "",
                      amount: 0,
                      service: "",
                      doctorName: ""
                  };
              var c = function() {
                      if ("patient" == usersRole) {
                          var e = $(".currentLanguage").val(),
                              t = document.getElementById("appointmentCalendar");
                          new FullCalendar.Calendar(t, {
                              locale: e,
                              themeSystem: "bootstrap5",
                              height: 750,
                              buttonText: {
                                  today: Lang.get("messages.datepicker.today"),
                                  month: Lang.get("messages.admin_dashboard.month")
                              },
                              headerToolbar: {
                                  left: "title",
                                  center: "prev,next today",
                                  right: "dayGridMonth"
                              },
                              initialDate: new Date,
                              timeZone: "UTC",
                              dayMaxEvents: !0,
                              events: function(e, t, n) {
                                  $.ajax({
                                      url: route("patients.appointments.calendar"),
                                      type: "GET",
                                      data: e,
                                      success: function(e) {
                                          e.success && t(e.data)
                                      },
                                      error: function(e) {
                                          displayErrorMessage(e.responseJSON.message), n()
                                      }
                                  })
                              },
                              eventMouseEnter: function(e) {
                                  m({
                                      id: e.event.id,
                                      title: e.event.title,
                                      startStr: e.event.startStr,
                                      endStr: e.event.endStr,
                                      description: e.event.extendedProps.description,
                                      status: e.event.extendedProps.status,
                                      amount: e.event.extendedProps.amount,
                                      uId: e.event.extendedProps.uId,
                                      service: e.event.extendedProps.service,
                                      doctorName: e.event.extendedProps.doctorName
                                  }), p(e.el)
                              },
                              eventMouseLeave: function() {
                                  h()
                              },
                              eventClick: function(e) {
                                  h(), m({
                                      id: e.event.id,
                                      title: e.event.title,
                                      startStr: e.event.startStr,
                                      endStr: e.event.endStr,
                                      description: e.event.extendedProps.description,
                                      status: e.event.extendedProps.status,
                                      amount: e.event.extendedProps.amount,
                                      uId: e.event.extendedProps.uId,
                                      service: e.event.extendedProps.service,
                                      doctorName: e.event.extendedProps.doctorName
                                  }), g()
                              }
                          }).render()
                      }
                  },
                  u = function() {
                      if ($("#patientEventModal").length) {
                          var l = document.getElementById("patientEventModal");
                          r = new bootstrap.Modal(l), e = l.querySelector('[data-calendar="event_name"]'), l.querySelector('[data-calendar="event_description"]'), t = l.querySelector('[data-calendar="event_status"]'), o = l.querySelector('[data-calendar="event_amount"]'), s = l.querySelector('[data-calendar="event_uId"]'), i = l.querySelector('[data-calendar="event_service"]'), n = l.querySelector('[data-calendar="event_start_date"]'), a = l.querySelector('[data-calendar="event_end_date"]')
                      }
                  },
                  m = function(e) {
                      d.id = e.id, d.eventName = e.title, d.eventDescription = e.description, d.eventStatus = e.status, d.startDate = e.startStr, d.endDate = e.endStr, d.amount = e.amount, d.uId = e.uId, d.service = e.service, d.doctorName = e.doctorName
                  },
                  p = function(e) {
                      h();
                      var t = d.allDay ? moment(d.startDate).format("Do MMM, YYYY") : moment(d.startDate).format("Do MMM, YYYY - h:mm a"),
                          n = d.allDay ? moment(d.endDate).format("Do MMM, YYYY") : moment(d.endDate).format("Do MMM, YYYY - h:mm a");
                      d.doctorName
                  },
                  h = function() {
                      l && (undefined.dispose(), l = !1)
                  },
                  g = function() {
                      var l, c;
                      $(".fc-popover").addClass("hide"), r.show(), l = moment(d.startDate).utc().format("Do MMM, YYYY - h:mm A"), c = moment(d.endDate).utc().format("Do MMM, YYYY - h:mm A"), a.innerText = ": " + c, n.innerText = ": " + l, e.innerText = "Doctor: " + d.doctorName, $(t).val(d.eventStatus), o.innerText = addCommas(d.amount), s.innerText = d.uId, i.innerText = d.service
                  }
          },
          9671: () => {
              listenClick("#createCity", (function() {
                  $("#createCityModal").modal("show").appendTo("body")
              })), listen("hidden.bs.modal", "#createCityModal", (function() {
                  resetModalForm("#createCityForm", "#createCityValidationErrorsBox"), $("#stateCity").val(null).trigger("change")
              })), listen("hidden.bs.modal", "#editCityModal", (function() {
                  resetModalForm("#editCityForm", "#editCityValidationErrorsBox")
              })), listenClick(".city-edit-btn", (function(e) {
                  var t, n = $(e.currentTarget).data("id");
                  t = n, $.ajax({
                      url: route("cities.edit", t),
                      type: "GET",
                      success: function(e) {
                          $("#cityID").val(e.data.id), $("#editCityName").val(e.data.name), $("#editCityStateId").val(e.data.state_id).trigger("change"), $("#editCityModal").modal("show")
                      }
                  })
              })), listenSubmit("#createCityForm", (function(e) {
                  e.preventDefault(), $.ajax({
                      url: route("cities.store"),
                      type: "POST",
                      data: $(this).serialize(),
                      success: function(e) {
                          e.success && (displaySuccessMessage(e.message), $("#createCityModal").modal("hide"), livewire.emit("refresh"))
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), listenSubmit("#editCityForm", (function(e) {
                  e.preventDefault();
                  var t = $("#cityID").val();
                  $.ajax({
                      url: route("cities.update", t),
                      type: "PUT",
                      data: $(this).serialize(),
                      success: function(e) {
                          $("#editCityModal").modal("hide"), displaySuccessMessage(e.message), livewire.emit("refresh")
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), listenClick(".city-delete-btn", (function(e) {
                  var t = $(e.currentTarget).data("id");
                  deleteItem(route("cities.destroy", t), Lang.get("messages.common.city"))
              }))
          },
          4348: () => {
              function e(e) {
                  $.ajax({
                      url: route("clinic-schedules.store"),
                      type: "POST",
                      data: e,
                      processData: !1,
                      contentType: !1,
                      success: function(e) {
                          e.success && (displaySuccessMessage(e.message), setTimeout((function() {
                              location.reload()
                          }), 1500))
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      },
                      complete: function() {}
                  })
              }
              listenSubmit("#clinicScheduleSaveForm", (function(t) {
                  t.preventDefault();
                  var n = new FormData($(this)[0]);
                  $.ajax({
                      url: route("checkRecord"),
                      type: "POST",
                      data: $(this).serialize(),
                      success: function(t) {
                          e(n)
                      },
                      error: function(t) {
                          swal({
                              title: Lang.get("messages.common.deleted"),
                              text: t.responseJSON.message,
                              type: "warning",
                              icon: "warning",
                              showCancelButton: !0,
                              closeOnConfirm: !0,
                              confirmButtonColor: "#266CB0",
                              showLoaderOnConfirm: !0,
                              cancelButtonText: Lang.get("messages.common.no"),
                              confirmButtonText: Lang.get("messages.common.yes_update")
                          }).then((function(t) {
                              t && e(n)
                          }))
                      }
                  })
              })), listenChange('select[name^="clinicStartTimes"]', (function(e) {
                  var t = $(this)[0].selectedIndex,
                      n = $(this).closest(".weekly-row").find('select[name^="clinicEndTimes"] option');
                  n.eq(t + 1).prop("selected", !0).trigger("change"), n.each((function(e) {
                      e <= t ? $(this).attr("disabled", !0) : $(this).attr("disabled", !1)
                  }))
              }))
          },
          5635: () => {
              listenClick(".country-delete-btn", (function(e) {
                  var t = $(e.currentTarget).data("id");
                  deleteItem(route("countries.destroy", t), Lang.get("messages.common.country"))
              })), listenClick("#addCountry", (function() {
                  $("#addCountryModal").modal("show").appendTo("body")
              })), listenSubmit("#addCountryForm", (function(e) {
                  e.preventDefault(), $.ajax({
                      url: route("countries.store"),
                      type: "POST",
                      data: $(this).serialize(),
                      success: function(e) {
                          e.success && (displaySuccessMessage(e.message), $("#addCountryModal").modal("hide"), livewire.emit("refresh"))
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), listenClick(".country-edit-btn", (function(e) {
                  $("#editCountryModal").modal("show").appendTo("body");
                  var t = $(e.currentTarget).data("id");
                  $("#editCountryId").val(t), $.ajax({
                      url: route("countries.edit", t),
                      type: "GET",
                      success: function(e) {
                          e.success && ($("#editCountryName").val(e.data.name), $("#editShortCodeName").val(e.data.short_code))
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), listenSubmit("#editCountryForm", (function(e) {
                  e.preventDefault();
                  var t = $("#editCountryId").val();
                  $.ajax({
                      url: route("countries.update", t),
                      type: "POST",
                      data: $(this).serialize(),
                      success: function(e) {
                          e.success && (displaySuccessMessage(e.message), $("#editCountryModal").modal("hide"), livewire.emit("refresh"))
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), listen("hidden.bs.modal", "#addCountryModal", (function(e) {
                  $("#addCountryForm")[0].reset()
              }))
          },
          1695: () => {
              listenClick("#createCurrency", (function() {
                  $("#createCurrencyModal").modal("show").appendTo("body")
              })), listen("hidden.bs.modal", "#createCurrencyModal", (function() {
                  resetModalForm("#createCurrencyForm", "#createCurrencyValidationErrorsBox")
              })), listen("hidden.bs.modal", "#editCurrencyModal", (function() {
                  resetModalForm("#editCurrencyForm", "#editCurrencyValidationErrorsBox")
              })), listenClick(".currency-edit-btn", (function(e) {
                  var t, n = $(e.currentTarget).data("id");
                  t = n, $.ajax({
                      url: route("currencies.edit", t),
                      type: "GET",
                      success: function(e) {
                          $("#currencyID").val(e.data.id), $("#editCurrency_Name").val(e.data.currency_name), $("#editCurrency_Icon").val(e.data.currency_icon), $("#editCurrency_Code").val(e.data.currency_code), $("#editCurrencyModal").modal("show")
                      }
                  })
              })), listenSubmit("#createCurrencyForm", (function(e) {
                  e.preventDefault(), $.ajax({
                      url: route("currencies.store"),
                      type: "POST",
                      data: $(this).serialize(),
                      success: function(e) {
                          e.success && (displaySuccessMessage(e.message), $("#createCurrencyModal").modal("hide"), livewire.emit("refresh"))
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), listenSubmit("#editCurrencyForm", (function(e) {
                  e.preventDefault();
                  var t = $("#currencyID").val();
                  $.ajax({
                      url: route("currencies.update", t),
                      type: "PUT",
                      data: $(this).serialize(),
                      success: function(e) {
                          $("#editCurrencyModal").modal("hide"), displaySuccessMessage(e.message), livewire.emit("refresh")
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      },
                      complete: function() {}
                  })
              })), listenClick(".currency-delete-btn", (function(e) {
                  var t = $(e.currentTarget).data("id");
                  deleteItem(route("currencies.destroy", t), Lang.get("messages.setting.currency"))
              }))
          },
          8458: function() {
              function e(t) {
                  return e = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function(e) {
                      return typeof e
                  } : function(e) {
                      return e && "function" == typeof Symbol && e.constructor === Symbol && e !== Symbol.prototype ? "symbol" : typeof e
                  }, e(t)
              }
              document.addEventListener("DOMContentLoaded", (function() {
                      if (!$("#expiryMonth").length || !$("#expiryYear").length) return;
                      $("#expiryMonth").select2(), $("#expiryYear").select2()
                  })), listenClick("#submitBtn", (function(e) {
                      $(".demoInputBox").css("background-color", "");
                      var t = "",
                          n = $("#cardHolderName").val(),
                          a = $("#cardNumber").val(),
                          r = $("#expiryMonth").val(),
                          i = $("#expiryYear").val(),
                          s = $("#cvv").val();
                      return "" == n ? (t += "Card holder name fields are required.", $(".error").html(t), $("#errorCard").addClass("show"), !1) : "" == n || /^[a-z ,.'-]+$/i.test(n) ? "" == a ? (t = "Card number fields are required.", $(".error").html(t), $("#errorCard").addClass("show"), !1) : "" === r ? (t = "Expiration month fields are required.", $(".error").html(t), $("#errorCard").addClass("show"), !1) : "" === i ? (t += "Expiration year fields are required.", $(".error").html(t), $("#errorCard").addClass("show"), !1) : (r = parseInt(r) + 1, new Date(i + "-" + r + "-01") < new Date ? (t += "Enter valid expiration date.", $(".error").html(t), $("#errorCard").addClass("show"), !1) : "" == s ? (t += "CVV number fields are required.", $(".error").html(t), $("#errorCard").addClass("show"), !1) : "" == s || /^[0-9]{3,3}$/.test(s) ? ("" != a && $("#cardNumber").validateCreditCard((function(e) {
                          if (!e.valid) return t = "Card number is invalid.", $(".error").html(t), $("#errorCard").addClass("show"), !1
                      })), "" == t && void 0) : (t += "CVV is invalid.", $(".error").html(t), $("#errorCard").addClass("show"), !1)) : (t = "Card holder name is Invalid.", $(".error").html(t), $("#errorCard").addClass("show"), !1)
                  })),
                  function() {
                      var t, n, a, r = [].indexOf || function(e) {
                          for (var t = 0, n = this.length; t < n; t++)
                              if (t in this && this[t] === e) return t;
                          return -1
                      };
                      a = function() {
                          function e() {
                              this.trie = {}
                          }
                          return e.prototype.push = function(e) {
                              var t, n, a, r, i, s, o;
                              for (e = e.toString(), i = this.trie, o = [], n = a = 0, r = (s = e.split("")).length; a < r; n = ++a) null == i[t = s[n]] && (n === e.length - 1 ? i[t] = null : i[t] = {}), o.push(i = i[t]);
                              return o
                          }, e.prototype.find = function(e) {
                              var t, n, a, r, i, s;
                              for (e = e.toString(), i = this.trie, n = a = 0, r = (s = e.split("")).length; a < r; n = ++a) {
                                  if (t = s[n], !i.hasOwnProperty(t)) return !1;
                                  if (null === i[t]) return !0;
                                  i = i[t]
                              }
                          }, e
                      }(), n = function() {
                          function e(e) {
                              if (this.trie = e, this.trie.constructor !== a) throw Error("Range constructor requires a Trie parameter")
                          }
                          return e.rangeWithString = function(t) {
                              var n, r, i, s, o, l, d, c, u;
                              if ("string" != typeof t) throw Error("rangeWithString requires a string parameter");
                              for (t = (t = t.replace(/ /g, "")).split(","), u = new a, n = 0, i = t.length; n < i; n++)
                                  if (o = (l = t[n]).match(/^(\d+)-(\d+)$/))
                                      for (s = r = d = o[1], c = o[2]; d <= c ? r <= c : r >= c; s = d <= c ? ++r : --r) u.push(s);
                                  else {
                                      if (!l.match(/^\d+$/)) throw Error("Invalid range '" + o + "'");
                                      u.push(l)
                                  } return new e(u)
                          }, e.prototype.match = function(e) {
                              return this.trie.find(e)
                          }, e
                      }(), (t = jQuery).fn.validateCreditCard = function(a, i) {
                          var s, o, l, d, c, u, m, p, h, g, f, v, w, y;
                          for (d = [{
                                  name: "amex",
                                  range: "34,37",
                                  valid_length: [15]
                              }, {
                                  name: "diners_club_carte_blanche",
                                  range: "300-305",
                                  valid_length: [14]
                              }, {
                                  name: "diners_club_international",
                                  range: "36",
                                  valid_length: [14]
                              }, {
                                  name: "jcb",
                                  range: "3528-3589",
                                  valid_length: [16]
                              }, {
                                  name: "laser",
                                  range: "6304, 6706, 6709, 6771",
                                  valid_length: [16, 17, 18, 19]
                              }, {
                                  name: "visa_electron",
                                  range: "4026, 417500, 4508, 4844, 4913, 4917",
                                  valid_length: [16]
                              }, {
                                  name: "visa",
                                  range: "4",
                                  valid_length: [13, 14, 15, 16, 17, 18, 19]
                              }, {
                                  name: "mastercard",
                                  range: "51-55,2221-2720",
                                  valid_length: [16]
                              }, {
                                  name: "discover",
                                  range: "6011, 622126-622925, 644-649, 65",
                                  valid_length: [16]
                              }, {
                                  name: "dankort",
                                  range: "5019",
                                  valid_length: [16]
                              }, {
                                  name: "maestro",
                                  range: "50, 56-69",
                                  valid_length: [12, 13, 14, 15, 16, 17, 18, 19]
                              }, {
                                  name: "uatp",
                                  range: "1",
                                  valid_length: [15]
                              }], s = !1, a && ("object" === e(a) ? (i = a, s = !1, a = null) : "function" == typeof a && (s = !0)), null == i && (i = {}), null == i.accept && (i.accept = function() {
                                  var e, t, n;
                                  for (n = [], e = 0, t = d.length; e < t; e++) o = d[e], n.push(o.name);
                                  return n
                              }()), p = 0, h = (f = i.accept).length; p < h; p++)
                              if (l = f[p], r.call(function() {
                                      var e, t, n;
                                      for (n = [], e = 0, t = d.length; e < t; e++) o = d[e], n.push(o.name);
                                      return n
                                  }(), l) < 0) throw Error("Credit card type '" + l + "' is not supported");
                          return c = function(e) {
                              var t, a, s;
                              for (s = function() {
                                      var e, t, n, a;
                                      for (a = [], e = 0, t = d.length; e < t; e++) n = (o = d[e]).name, r.call(i.accept, n) >= 0 && a.push(o);
                                      return a
                                  }(), t = 0, a = s.length; t < a; t++)
                                  if (l = s[t], n.rangeWithString(l.range).match(e)) return l;
                              return null
                          }, m = function(e) {
                              var t, n, a, r, i, s;
                              for (s = 0, r = n = 0, a = (i = e.split("").reverse()).length; n < a; r = ++n) t = +(t = i[r]), s += r % 2 ? (t *= 2) < 10 ? t : t - 9 : t;
                              return s % 10 == 0
                          }, u = function(e, t) {
                              var n;
                              return n = e.length, r.call(t.valid_length, n) >= 0
                          }, w = function(e) {
                              var t, n;
                              return n = !1, t = !1, null != (l = c(e)) && (n = m(e), t = u(e, l)), {
                                  card_type: l,
                                  valid: n && t,
                                  luhn_valid: n,
                                  length_valid: t
                              }
                          }, y = this, v = function() {
                              var e;
                              return e = g(t(y).val()), w(e)
                          }, g = function(e) {
                              return e.replace(/[ -]/g, "")
                          }, s ? (this.on("input.jccv", function(e) {
                              return function() {
                                  return t(e).off("keyup.jccv"), a.call(e, v())
                              }
                          }(this)), this.on("keyup.jccv", function(e) {
                              return function() {
                                  return a.call(e, v())
                              }
                          }(this)), a.call(this, v()), this) : v()
                      }
                  }.call(this)
          },
          2899: (__unused_webpack_module, __unused_webpack_exports, __webpack_require__) => {
              document.addEventListener("turbo:load", loadCustomData);
              var source = null,
                  jsrender = __webpack_require__(6495),
                  csrfToken = $('meta[name="csrf-token"]').attr("content");

              function initAllComponents() {
                  select2initialize(), refreshCsrfToken(), alertInitialize(), modalInputFocus(), inputFocus(), IOInitImageComponent(), IOInitSidebar(), tooltip(), togglePassword(), setLoginUserLanguage()
              }

              function tooltip() {
                  [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]')).map((function(e) {
                      return new bootstrap.Tooltip(e)
                  }))
              }

              function alertInitialize() {
                  $(".alert").delay(5e3).slideUp(300)
              }

              function refreshCsrfToken() {
                  csrfToken = $('meta[name="csrf-token"]').attr("content"), $.ajaxSetup({
                      headers: {
                          "X-CSRF-TOKEN": csrfToken
                      }
                  })
              }

              function select2initialize() {
                  $('[data-control="select2"]').each((function() {
                      $(this).select2()
                  }))
              }
              $.ajaxSetup({
                  headers: {
                      "X-CSRF-TOKEN": csrfToken
                  }
              }), document.addEventListener("turbo:load", initAllComponents), document.addEventListener("click", (function(e) {
                  var t = $(e.target).closest('.show[data-ic-dropdown-btn="true"]'),
                      n = $(e.target).closest('.show[data-ic-dropdown="true"]');
                  t.length > 0 || n.length > 0 || ($('[data-ic-dropdown-btn="true"]').removeClass("show"), $('[data-ic-dropdown="true"]').removeClass("show"))
              })), document.addEventListener("livewire:load", (function() {
                  window.livewire.hook("message.processed", (function() {
                      $('[data-control="select2"]').each((function() {
                          $(this).select2()
                      }))
                  }))
              }));
              var inputFocus = function() {
                      $('input:text:not([readonly="readonly"]):not([name="search"]):not(.front-input)').first().focus()
                  },
                  modalInputFocus = function() {
                      $((function() {
                          $(".modal").on("shown.bs.modal", (function() {
                              $(this).find("input:text")[0] && $(this).find("input:text")[0].focus()
                          }))
                      }))
                  };

              function loadCustomData() {
                  $(document).find(".nav-item.dropdown ul li").hasClass("active") && ($(document).find(".nav-item.dropdown ul li.active").parent("ul").css("display", "block"), $(document).find(".nav-item.dropdown ul li.active").parent("ul").parent("li").addClass("active")), $(window).width() > 992 && $(".no-hover").on("click", (function() {
                      $(this).toggleClass("open")
                  }))
              }

              function deleteItemAjax(url, header) {
                  var callFunction = arguments.length > 2 && void 0 !== arguments[2] ? arguments[2] : null;
                  $.ajax({
                      url,
                      type: "DELETE",
                      dataType: "json",
                      success: function success(obj) {
                          obj.success && window.livewire.emit("refresh"), Swal.fire({
                              icon: "success",
                              title: Lang.get("messages.common.deleted"),
                              // text: header + " " + Lang.get("messages.common.has_been"),
                              text: "Record " + Lang.get("messages.common.has_been"),
                              timer: 4e3
                          }), callFunction && eval(callFunction)
                      },
                      error: function(e) {
                          Swal.fire({
                            title: Lang.get("messages.common.error"),
                            icon: "error",
                            text: e.responseJSON.message,
                            type: "error",
                            timer: 4e3
                          })
                      }
                  })
              }

              function togglePassword() {
                  $('[data-toggle="password"]').each((function() {
                      var e = $(this),
                          t = $(this).parent().find(".input-icon");
                      t.css("cursor", "pointer").addClass("input-password-hide"), t.on("click", (function() {
                          t.hasClass("input-password-hide") ? (t.removeClass("input-password-hide").addClass("input-password-show"), t.find(".bi").removeClass("bi-eye-slash-fill").addClass("bi-eye-fill"), e.attr("type", "text")) : (t.removeClass("input-password-show").addClass("input-password-hide"), t.find(".bi").removeClass("bi-eye-fill").addClass("bi-eye-slash-fill"), e.attr("type", "password"))
                      }))
                  }))
              }

              function setLoginUserLanguage() {
                  var e = $(".currentLanguage").val();
                  Lang.setLocale(e)
              }
              $(document).ajaxComplete((function() {
                  $('[data-toggle="tooltip"]').tooltip({
                      html: !0,
                      offset: 10
                  })
              })), listen("select2:open", (function() {
                  var e = document.querySelectorAll(".select2-container--open .select2-search__field");
                  e[e.length - 1].focus()
              })), listen("focus", ".select2.select2-container", (function(e) {
                  var t = e.originalEvent,
                      n = $(this).find(".select2-selection--single").length > 0;
                  t && n && $(this).siblings("select:enabled").select2("open")
              })), $((function() {
                  $(".modal").on("shown.bs.modal", (function() {
                      "modal fade event-modal show" != $(this).attr("class") && $(this).find("input:text,input:password").first().focus()
                  }))
              })), toastr.options = {
                  closeButton: !0,
                  debug: !1,
                  newestOnTop: !1,
                  progressBar: !0,
                  positionClass: "toast-top-right",
                  preventDuplicates: !1,
                  onclick: null,
                  showDuration: "300",
                  hideDuration: "1000",
                  timeOut: "5000",
                  extendedTimeOut: "1000",
                  showEasing: "swing",
                  hideEasing: "linear",
                  showMethod: "fadeIn",
                  hideMethod: "fadeOut"
              }, window.resetModalForm = function(e, t) {
                  $(e)[0].reset(), $("select.select2Selector").each((function(e, t) {
                      var n = "#" + $(this).attr("id");
                      $(n).val(""), $(n).trigger("change")
                  })), $(t).hide()
              }, window.printErrorMessage = function(e, t) {
                  $(e).show().html(""), $(e).text(t.responseJSON.message)
              }, window.manageAjaxErrors = function(e) {
                  var t = arguments.length > 1 && void 0 !== arguments[1] ? arguments[1] : "editValidationErrorsBox";
                  404 == e.status || 422 == e.status ? toastr.error(e.responseJSON.message) : printErrorMessage("#" + t, e)
              }, window.displaySuccessMessage = function(e) {
                  toastr.success(e)
              }, window.displayErrorMessage = function(e) {
                  toastr.error(e)
              }, window.deleteItem = function(e, t) {
                console.log(e);
                console.log(t);
                var n = arguments.length > 3 && void 0 !== arguments[3] ? arguments[3] : null;
            
                Swal.fire({
                    title: Lang.get("messages.common.delete") + " !",
                    text: Lang.get("messages.common.are_you_sure") + " ?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: Lang.get('messages.common.yes'),
                    cancelButtonText: Lang.get('messages.common.no'),
                    reverseButtons: true,
                }).then((result) => {
                    if (result.isConfirmed) {
                        deleteItemAjax(e, t, n);
                    }
                });
            }, window.format = function(e) {
                  var t = arguments.length > 1 && void 0 !== arguments[1] ? arguments[1] : "DD-MMM-YYYY";
                  return moment(e).format(t)
              }, window.processingBtn = function(e, t) {
                  var n = arguments.length > 2 && void 0 !== arguments[2] ? arguments[2] : null,
                      a = $(e).find(t);
                  "loading" === n ? a.button("loading") : a.button("reset")
              }, window.prepareTemplateRender = function(e, t) {
                  return jsrender.templates(e).render(t)
              }, window.isValidFile = function(e, t) {
                  var n = $(e).val().split(".").pop().toLowerCase();
                  return -1 == $.inArray(n, ["gif", "png", "jpg", "jpeg"]) ? ($(e).val(""), $(t).removeClass("d-none"), $(t).html("The image must be a file of type: jpeg, jpg, png.").show(), $(t).delay(5e3).slideUp(300), !1) : ($(t).hide(), !0)
              }, window.displayPhoto = function(e, t) {
                  var n = !0;
                  if (e.files && e.files[0]) {
                      var a = new FileReader;
                      if (a.onload = function(e) {
                              var a = new Image;
                              a.src = e.target.result, a.onload = function() {
                                  $(t).attr("src", e.target.result), n = !0
                              }
                          }, e.files[0].size > 2097152) return displayErrorMessage("Icon size should be less than 2 MB"), !1;
                      n && (a.readAsDataURL(e.files[0]), $(t).show())
                  }
              }, window.removeCommas = function(e) {
                  return e.replace(/,/g, "")
              }, window.DatetimepickerDefaults = function(e) {
                  return $.extend({}, {
                      sideBySide: !0,
                      ignoreReadonly: !0,
                      icons: {
                          close: "fa fa-times",
                          time: "fa fa-clock-o",
                          date: "fa fa-calendar",
                          up: "fa fa-arrow-up",
                          down: "fa fa-arrow-down",
                          previous: "fa fa-chevron-left",
                          next: "fa fa-chevron-right",
                          today: "fa fa-clock-o",
                          clear: "fa fa-trash-o"
                      }
                  }, e)
              }, window.isEmpty = function(e) {
                  return null == e || "" === e
              }, window.screenLock = function() {
                  $("#overlay-screen-lock").show(), $("body").css({
                      "pointer-events": "none",
                      opacity: "0.6"
                  })
              }, window.screenUnLock = function() {
                  $("body").css({
                      "pointer-events": "auto",
                      opacity: "1"
                  }), $("#overlay-screen-lock").hide()
              }, window.onload = function() {
                  window.startLoader = function() {
                      $(".infy-loader").show()
                  }, window.stopLoader = function() {
                      $(".infy-loader").hide()
                  }, stopLoader()
              }, window.setBtnLoader = function(e) {
                  if (e.attr("data-old-text")) return e.html(e.attr("data-old-text")).prop("disabled", !1), void e.removeAttr("data-old-text");
                  e.attr("data-old-text", e.text()), e.html('<i class="icon-line-loader icon-spin m-0"></i>').prop("disabled", !0)
              }, window.setAdminBtnLoader = function(e) {
                  if (e.attr("data-old-text")) return e.html(e.attr("data-old-text")).prop("disabled", !1), void e.removeAttr("data-old-text");
                  e.attr("data-old-text", e.text()), e.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>').prop("disabled", !0)
              }, window.urlValidation = function(e, t) {
                  return !("" != e && !e.match(t))
              }, listenClick(".languageSelection", (function() {
                  var e = $(this).data("prefix-value");
                  $.ajax({
                      type: "POST",
                      url: "/change-language",
                      data: {
                          languageName: e
                      },
                      success: function() {
                          location.reload()
                      }
                  })
              })), listenClick("#register", (function(e) {
                  e.preventDefault(), $(".open #dropdownLanguage").trigger("click"), $(".open #dropdownLogin").trigger("click")
              })), listenClick("#language", (function(e) {
                  e.preventDefault(), $(".open #dropdownRegister").trigger("click"), $(".open #dropdownLogin").trigger("click")
              })), listenClick("#login", (function(e) {
                  e.preventDefault(), $(".open #dropdownRegister").trigger("click"), $(".open #dropdownLanguage").trigger("click")
              })), window.checkSummerNoteEmpty = function(e, t) {
                  var n = arguments.length > 2 && void 0 !== arguments[2] ? arguments[2] : 0;
                  return $(e).summernote("isEmpty") && 1 === n ? (displayErrorMessage(t), $(document).find(".note-editable").html("<p><br></p>"), !1) : !(!$(e).summernote("isEmpty") && ($(document).find(".note-editable").contents().each((function() {
                      3 === this.nodeType && (this.textContent = this.textContent.replace(/\u00A0/g, ""))
                  })), 0 == $(document).find(".note-editable").text().trim().length && ($(document).find(".note-editable").html("<p><br></p>"), $(e).val(null), 1 === n))) || (displayErrorMessage(t), !1)
              }, window.preparedTemplate = function() {
                  source = $("#actionTemplate").html(), window.preparedTemplate = Handlebars.compile(source)
              }, window.ajaxCallInProgress = function() {
                  ajaxCallIsRunning = !0
              }, window.ajaxCallCompleted = function() {
                  ajaxCallIsRunning = !1
              }, window.avoidSpace = function(e) {
                  if (32 == (e ? e.which : window.event.keyCode)) return !1
              }, listenClick("#readNotification", (function(e) {
                  e.preventDefault(), e.stopPropagation();
                  var t = $(this).data("id"),
                      n = $(this);
                  $.ajax({
                      type: "POST",
                      url: route("notifications.read", t),
                      data: {
                          notificationId: t
                      },
                      success: function() {
                          var e = parseInt($("#header-notification-counter").text());
                          $("#header-notification-counter").text(e - 1), n.remove();
                          var t = document.getElementsByClassName("readNotification").length;
                          $("#counter").text(t), 0 == t && ($(".notification-counter").addClass("d-none"), $("#readAllNotification").addClass("d-none"), $(".empty-state").removeClass("d-none"), $(".notification-toggle").removeClass("beep")), displaySuccessMessage(Lang.get("messages.flash.notification_read"))
                      },
                      error: function(e) {
                          manageAjaxErrors(e)
                      }
                  })
              })), listenClick("#readAllNotification", (function(e) {
                  e.preventDefault(), e.stopPropagation(), $.ajax({
                      type: "POST",
                      url: route("notifications.read.all"),
                      success: function() {
                          $("#header-notification-counter").text(0), $("#header-notification-counter").addClass("d-none"), $(".readNotification").remove(), $("#readAllNotification").addClass("d-none"), $(".empty-state").removeClass("d-none"), $(".notification-toggle").removeClass("beep"), displaySuccessMessage(Lang.get("messages.flash.notification_read"))
                      },
                      error: function(e) {
                          manageAjaxErrors(e)
                      }
                  })
              })), window.getAvgReviewHtmlData = function(e) {
                  var t = e.length,
                      n = 0;
                  $(e).each((function(e, t) {
                      n += t.rating
                  }));
                  for (var a = n / t, r = '<div class="avg-review-star-div d-flex align-self-center mb-1">', i = 0; i < 5; i++) r += a > 0 ? a > .5 ? '<i class="fas fa-star review-star"></i>' : '<i class="fas fa-star-half-alt review-star"></i>' : '<i class="far fa-star review-star"></i>', a--;
                  return r += "</div>"
              }, listenClick(".apply-dark-mode", (function(e) {
                  e.preventDefault(), $.ajax({
                      url: route("update-dark-mode"),
                      type: "get",
                      success: function(e) {
                          e.success && (displaySuccessMessage(e.message), setTimeout((function() {
                              location.reload()
                          }), 500))
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), window.openDropdownManually = function(e, t) {
                  e.hasClass("show") ? (e.removeClass("show"), t.removeClass("show")) : (e.addClass("show"), t.addClass("show"))
              }, window.hideDropdownManually = function(e, t) {
                  e.removeClass("show"), t.removeClass("show")
              }, document.addEventListener("turbo:before-cache", (function() {
                  var e = ".select2-hidden-accessible";
                  $(e).each((function() {
                      $(this).select2("destroy")
                  })), $(e).each((function() {
                      $(this).select2()
                  })), $(".toast").addClass("d-none")
              }))
          },
          4824: () => {
              window.listen = function(e, t, n) {
                  $(document).on(e, t, n)
              }, window.listenClick = function(e, t) {
                  $(document).on("click", e, t)
              }, window.listenSubmit = function(e, t) {
                  $(document).on("submit", e, t)
              }, window.listenChange = function(e, t) {
                  $(document).on("change", e, t)
              }, window.listenKeyup = function(e, t) {
                  $(document).on("keyup", e, t)
              }
          },
          9648: () => {
              "use strict";
              window.setPrice = function(e, t) {
                  if ("" != t || t > 0) {
                      "number" != typeof t && (t = t.replace(/,/g, ""));
                      var n = addCommas(t);
                      $(e).val(n)
                  }
              }, window.addCommas = function(e) {
                  for (var t = (e += "").split("."), n = t[0], a = t.length > 1 ? "." + t[1] : "", r = /(\d+)(\d{3})/; r.test(n);) n = n.replace(r, "$1,$2");
                  return n + a
              }, window.getFormattedPrice = function(e) {
                  if ("" != e || e > 0) return "number" != typeof e && (e = e.replace(/,/g, "")), addCommas(e)
              }, window.priceFormatSelector = function(e) {
                  $(document).on("input keyup keydown keypress", e, (function(e) {
                      var t = $(this).val();
                      if ("" === t) $(this).val("");
                      else {
                          if (/[0-9]+(,[0-9]+)*$/.test(t)) return $(this).val(getFormattedPrice(t)), !0;
                          $(this).val(t.replace(/[^0-9 \,]/, ""))
                      }
                  }))
              }, window.removeCommas = function(e) {
                  return e.replace(/,/g, "")
              }, priceFormatSelector(".price-input")
          },
          695: () => {
              document.addEventListener("turbo:load", (function() {
                  (function() {
                      if (!$("#phoneNumber").length) return !1;
                      var e = document.querySelector("#phoneNumber"),
                          t = document.querySelector("#error-msg"),
                          n = document.querySelector("#valid-msg"),
                          a = [Lang.get("messages.invalid_number"), Lang.get("messages.invalid_country_number"), Lang.get("messages.too_short"), Lang.get("messages.too_long"), Lang.get("messages.invalid_number")],
                          r = window.intlTelInput(e, {
                              separateDialCode: !0,
                              geoIpLookup: function(e, t) {
                                  $.get("https://ipinfo.io", (function() {}), "jsonp").always((function(t) {
                                      var n = t && t.country ? t.country : "";
                                      e(n)
                                  }))
                              },
                              utilsScript: "../../public/assets/js/inttel/js/utils.min.js"
                          }),
                          i = function() {
                              e.classList.remove("error"), t.innerHTML = "", t.classList.add("d-none"), n.classList.add("d-none")
                          };
                      e.addEventListener("blur", (function() {
                          if (i(), e.value.trim())
                              if (r.isValidNumber()) n.classList.remove("d-none");
                              else {
                                  e.classList.add("error");
                                  var s = r.getValidationError();
                                  t.innerHTML = a[s], t.classList.remove("d-none")
                              }
                      })), e.addEventListener("change", i), e.addEventListener("keyup", i), "undefined" != typeof phoneNo && "" !== phoneNo && setTimeout((function() {
                          $("#phoneNumber").trigger("change")
                      }), 500);
                      $("#phoneNumber").on("blur keyup change countrychange", (function() {
                          "undefined" != typeof phoneNo && "" !== phoneNo && (r.setNumber("+" + phoneNo), phoneNo = "");
                          var e = r.selectedCountryData.dialCode;
                          $("#prefix_code").val(e)
                      }));
                      var s = r.selectedCountryData.dialCode;
                      $("#prefix_code").val(s);
                      var o = $("#phoneNumber").val().replace(/\s/g, "");
                      $("#phoneNumber").val(o), $("#phoneNumber").focus(), $("#phoneNumber").trigger("blur")
                  })(),
                  function() {
                      if (!$("#userCreateForm").length) return !1;
                      $("#userCreateForm").submit((function() {
                          if ("" !== $("#error-msg").text()) return $("#phoneNumber").focus(), !1
                      }))
                  }(),
                  function() {
                      if (!$("#userEditForm").length) return !1;
                      $("#userEditForm").submit((function() {
                          if ("" !== $("#error-msg").text()) return $("#phoneNumber").focus(), !1
                      }))
                  }(),
                  function() {
                      if (!$("#editForm").length) return !1;
                      $("#editForm").submit((function() {
                          if ("" !== $("#error-msg").text()) return $("#phoneNumber").focus(), !1
                      }))
                  }(),
                  function() {
                      if (!$("#createSetting").length) return !1;
                      $("#createSetting").submit((function() {
                          if ("" !== $("#error-msg").text()) return $("#phoneNumber").focus(), !1
                      }))
                  }()
              })), $(document).on("click", ".iti__country", (function() {
                  var e = $(".iti__selected-flag>.iti__flag").attr("class");
                  e = e.split(/\s+/)[1];
                  var t = $(".iti__selected-dial-code").text();
                  window.localStorage.setItem("flagClassLocal", e), window.localStorage.setItem("dialCodeValLocal", t)
              }))
          },
          2550: () => {
              listenKeyup("#menuSearch", (function() {
                  var e = $(this).val().toLowerCase();
                  $(".nav-item").filter((function() {
                      $(".no-record").addClass("d-none"), $(this).toggle($(this).text().toLowerCase().indexOf(e) > -1), 0 == $(".nav-item:visible").last().length && $(".no-record").removeClass("d-none")
                  }))
              })), listenClick(".sidebar-aside-toggle", (function() {
                  !0 === $(this).hasClass("active") ? $(".sidebar-search-box").addClass("d-none") : $(".sidebar-search-box").removeClass("d-none")
              }))
          },
          7619: () => {
              document.addEventListener("turbo:load", (function() {
                  if (!$("#adminChartData").length) return;
                  var a = JSON.parse($("#adminChartData").val());
                  t = [], e = [], n = 0, $.each(a, (function(a, r) {
                      t.push(a), e.push(r), n += r
                  })), r()
              }));
              var e = [],
                  t = [],
                  n = 0,
                  a = "area";

              function r() {
                  if ($("#appointmentChartId").length) {
                      $(".totalEarning").text(n), $("#appointmentChartId").remove(), $(".appointmentChart").append('<div id="appointmentChartId" style="height: 350px" class="card-rounded-bottom"></div>');
                      var r = document.getElementById("appointmentChartId");
                      r && new ApexCharts(r, {
                          series: [{
                              name: Lang.get("messages.doctor_appointment.amount"),
                              type: a,
                              stacked: !0,
                              data: e
                          }],
                          chart: {
                              fontFamily: "inherit",
                              stacked: !0,
                              type: a,
                              height: 350,
                              toolbar: {
                                  show: !1
                              },
                              background: dashboardChartBGColor
                          },
                          plotOptions: {
                              bar: {
                                  stacked: !0,
                                  horizontal: !1,
                                  borderRadius: 4,
                                  columnWidth: ["12%"]
                              }
                          },
                          legend: {
                              show: !1
                          },
                          dataLabels: {
                              enabled: !1
                          },
                          stroke: {
                              curve: "smooth",
                              show: !0,
                              width: 2,
                              colors: ["transparent"]
                          },
                          xaxis: {
                              categories: t,
                              axisBorder: {
                                  show: !1
                              },
                              axisTicks: {
                                  show: !1
                              },
                              labels: {
                                  style: {
                                      colors: dashboardChartFontColor,
                                      fontSize: "12px"
                                  }
                              }
                          },
                          yaxis: {
                              labels: {
                                  style: {
                                      colors: dashboardChartFontColor,
                                      fontSize: "12px"
                                  }
                              }
                          },
                          fill: {
                              opacity: 1
                          },
                          states: {
                              normal: {
                                  filter: {
                                      type: "none",
                                      value: 0
                                  }
                              },
                              hover: {
                                  filter: {
                                      type: "none",
                                      value: 0
                                  }
                              },
                              active: {
                                  allowMultipleDataPointsSelection: !1,
                                  filter: {
                                      type: "none",
                                      value: 0
                                  }
                              }
                          },
                          tooltip: {
                              style: {
                                  fontSize: "12px"
                              },
                              y: {
                                  formatter: function(e) {
                                      return currencyIcon + " " + e
                                  }
                              }
                          },
                          grid: {
                              borderColor: "--bs-gray-200",
                              strokeDashArray: 4,
                              yaxis: {
                                  lines: {
                                      show: !0
                                  }
                              },
                              padding: {
                                  top: 0,
                                  right: 0,
                                  bottom: 0,
                                  left: 0
                              }
                          },
                          theme: {
                              mode: "dark",
                              palette: "palette1",
                              monochrome: {
                                  enabled: !1,
                                  color: "#13151f",
                                  shadeTo: "dark",
                                  shadeIntensity: 0
                              }
                          }
                      }).render()
                  }
              }
              listenClick("#changeChart", (function() {
                  "area" == a ? (a = "bar", $(".chart").addClass("fa-chart-area"), $(".chart").removeClass("fa-chart-bar"), r()) : (a = "area", $(".chart").removeClass("fa-chart-area"), $(".chart").addClass("fa-chart-bar"), r())
              })), listenClick("#monthData", (function(e) {
                  e.preventDefault(), $.ajax({
                      url: route("patientData.dashboard"),
                      type: "GET",
                      data: {
                          month: "month"
                      },
                      success: function(e) {
                          e.success && ($("#monthlyReport").empty(), $(document).find("#week").removeClass("show active"), $(document).find("#day").removeClass("show active"), $(document).find("#month").addClass("show active"), "" != e.data.patients.data ? $.each(e.data.patients.data, (function(e, t) {
                              var n = [{
                                  image: t.profile,
                                  name: t.user.full_name,
                                  email: t.user.email,
                                  patientId: t.patient_unique_id,
                                  registered: moment.parseZone(t.user.created_at).format("Do MMM Y hh:mm A"),
                                  appointment_count: t.appointments_count,
                                  route: route("patients.show", t.id)
                              }];
                              $(document).find("#monthlyReport").append(prepareTemplateRender("#adminDashboardTemplate", n))
                          })) : $(document).find("#monthlyReport").append('<tr class="text-center">\n                                                    <td colspan="5" class="text-muted fw-bold">'.concat(noData, "</td>\n                                                </tr>")))
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), listenChange("#serviceId", (function(a) {
                  a.preventDefault();
                  var i = $("#serviceId").val(),
                      s = $("#dashboardDoctorId").val(),
                      o = $("#serviceCategoryId").val();
                  $(".totalEarning").text(""), $.ajax({
                      url: route("admin.dashboard"),
                      type: "GET",
                      data: {
                          serviceId: i,
                          dashboardDoctorId: s,
                          serviceCategoryId: o
                      },
                      success: function(a) {
                          a.success && (t = [], e = [], n = 0, $.each(a.data, (function(a, r) {
                              t.push(a), e.push(r), n += r
                          })), $(".totalEarning").text(n), r())
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), listenChange("#dashboardDoctorId", (function(a) {
                  a.preventDefault();
                  var i = $("#serviceId").val(),
                      s = $("#dashboardDoctorId").val(),
                      o = $("#serviceCategoryId").val();
                  $(".totalEarning").text(""), $.ajax({
                      url: route("admin.dashboard"),
                      type: "GET",
                      data: {
                          serviceId: i,
                          dashboardDoctorId: s,
                          serviceCategoryId: o
                      },
                      success: function(a) {
                          a.success && (t = [], e = [], n = 0, $.each(a.data, (function(a, r) {
                              t.push(a), e.push(r), n += r
                          })), $(".totalEarning").text(n), r())
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), listenChange("#serviceCategoryId", (function(a) {
                  a.preventDefault();
                  var i = $("#serviceId").val(),
                      s = $("#dashboardDoctorId").val(),
                      o = $("#serviceCategoryId").val();
                  $(".totalEarning").text(""), $.ajax({
                      url: route("admin.dashboard"),
                      type: "GET",
                      data: {
                          serviceId: i,
                          dashboardDoctorId: s,
                          serviceCategoryId: o
                      },
                      success: function(a) {
                          a.success && (t = [], e = [], n = 0, $.each(a.data, (function(a, r) {
                              t.push(a), e.push(r), n += r
                          })), $(".totalEarning").text(n), r())
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), listenClick("#dashboardResetBtn", (function() {
                  $("#serviceId").val("").trigger("change"), $("#dashboardDoctorId").val("").trigger("change"), $("#serviceCategoryId").val("").trigger("change"), hideDropdownManually($("#dashboardFilterBtn"), $(".dropdown-menu"))
              })), listenClick("#weekData", (function(e) {
                  e.preventDefault(), $.ajax({
                      url: route("patientData.dashboard"),
                      type: "GET",
                      data: {
                          week: "week"
                      },
                      success: function(e) {
                          e.success && ($("#weeklyReport").empty(), $(document).find("#month").removeClass("show active"), $(document).find("#day").removeClass("show active"), $(document).find("#week").addClass("show active"), "" != e.data.patients.data ? $.each(e.data.patients.data, (function(e, t) {
                              var n = [{
                                  image: t.profile,
                                  name: t.user.full_name,
                                  email: t.user.email,
                                  patientId: t.patient_unique_id,
                                  registered: moment.parseZone(t.user.created_at).format("Do MMM Y hh:mm A"),
                                  appointment_count: t.appointments_count,
                                  route: route("patients.show", t.id)
                              }];
                              $(document).find("#weeklyReport").append(prepareTemplateRender("#adminDashboardTemplate", n))
                          })) : $(document).find("#weeklyReport").append('<tr class="text-center">\n                                                    <td colspan="5" class="text-muted fw-bold">'.concat(noData, "</td>\n                                                </tr>")))
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), listenClick("#dayData", (function(e) {
                  e.preventDefault(), $.ajax({
                      url: route("patientData.dashboard"),
                      type: "GET",
                      data: {
                          day: "day"
                      },
                      success: function(e) {
                          e.success && ($("#dailyReport").empty(), $(document).find("#month").removeClass("show active"), $(document).find("#week").removeClass("show active"), $(document).find("#day").addClass("show active"), "" != e.data.patients.data ? $.each(e.data.patients.data, (function(e, t) {
                              var n = [{
                                  image: t.profile,
                                  name: t.user.full_name,
                                  email: t.user.email,
                                  patientId: t.patient_unique_id,
                                  registered: moment.parseZone(t.user.created_at).format("Do MMM Y hh:mm A"),
                                  appointment_count: t.appointments_count,
                                  route: route("patients.show", t.id)
                              }];
                              $(document).find("#dailyReport").append(prepareTemplateRender("#adminDashboardTemplate", n))
                          })) : $(document).find("#dailyReport").append('\n                    <tr class="text-center">\n                        <td colspan="5" class="text-muted fw-bold"> '.concat(noData, "</td>\n                    </tr>")))
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), listenClick(".dayData", (function() {
                  $(this).addClass("text-primary"), $(".weekData ,.monthData").removeClass("text-primary")
              })), listenClick(".weekData", (function() {
                  $(this).addClass("text-primary"), $(".dayData ,.monthData").removeClass("text-primary")
              })), listenClick(".monthData", (function() {
                  $(this).addClass("text-primary"), $(".weekData ,.dayData").removeClass("text-primary")
              }))
          },
          5925: () => {
              listenClick("#doctorMonthData", (function(e) {
                  e.preventDefault(), $.ajax({
                      url: route("doctors.appointment.dashboard"),
                      type: "GET",
                      data: {
                          month: "month"
                      },
                      success: function(e) {
                          e.success && ($("#doctorMonthlyReport").empty(), $(document).find("#week").removeClass("show active"), $(document).find("#day").removeClass("show active"), $(document).find("#month").addClass("show active"), "" != e.data.patients.data ? $.each(e.data.patients.data, (function(e, t) {
                              var n = [{
                                  image: t.patient.profile,
                                  name: t.patient.user.full_name,
                                  email: t.patient.user.email,
                                  patientId: t.patient.patient_unique_id,
                                  date: moment(t.date).format("Do MMM, Y"),
                                  from_time: t.from_time,
                                  from_time_type: t.from_time_type,
                                  to_time: t.to_time,
                                  to_time_type: t.to_time_type,
                                  route: route("doctors.patient.detail", t.patient_id)
                              }];
                              $(document).find("#doctorMonthlyReport").append(prepareTemplateRender("#doctorDashboardTemplate", n))
                          })) : $(document).find("#doctorMonthlyReport").append('\n                                                <tr>\n                                                    <td colspan="4" class="text-center fw-bold text-muted">'.concat(noData, "</td>\n                                                </tr>")))
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), listenClick("#doctorWeekData", (function(e) {
                  e.preventDefault(), $.ajax({
                      url: route("doctors.appointment.dashboard"),
                      type: "GET",
                      data: {
                          week: "week"
                      },
                      success: function(e) {
                          e.success && ($("#doctorWeeklyReport").empty(), $(document).find("#month").removeClass("show active"), $(document).find("#day").removeClass("show active"), $(document).find("#week").addClass("show active"), "" != e.data.patients.data ? $.each(e.data.patients.data, (function(e, t) {
                              var n = [{
                                  image: t.patient.profile,
                                  name: t.patient.user.full_name,
                                  email: t.patient.user.email,
                                  patientId: t.patient.patient_unique_id,
                                  date: moment(t.date).format("Do MMM, Y"),
                                  from_time: t.from_time,
                                  from_time_type: t.from_time_type,
                                  to_time: t.to_time,
                                  to_time_type: t.to_time_type,
                                  route: route("doctors.patient.detail", t.patient_id)
                              }];
                              $(document).find("#doctorWeeklyReport").append(prepareTemplateRender("#doctorDashboardTemplate", n))
                          })) : $(document).find("#doctorWeeklyReport").append('\n                                                <tr>\n                                                    <td colspan="4" class="text-center fw-bold text-muted">'.concat(noData, "</td>\n                                                </tr>")))
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), listenClick("#doctorDayData", (function(e) {
                  e.preventDefault(), $.ajax({
                      url: route("doctors.appointment.dashboard"),
                      type: "GET",
                      data: {
                          day: "day"
                      },
                      success: function(e) {
                          e.success && ($("#doctorDailyReport").empty(), $(document).find("#month").removeClass("show active"), $(document).find("#week").removeClass("show active"), $(document).find("#day").addClass("show active"), "" != e.data.patients.data ? $.each(e.data.patients.data, (function(e, t) {
                              var n = [{
                                  image: t.patient.profile,
                                  name: t.patient.user.full_name,
                                  email: t.patient.user.email,
                                  patientId: t.patient.patient_unique_id,
                                  date: moment(t.date).format("Do MMM, Y"),
                                  from_time: t.from_time,
                                  from_time_type: t.from_time_type,
                                  to_time: t.to_time,
                                  to_time_type: t.to_time_type,
                                  route: route("doctors.patient.detail", t.patient_id)
                              }];
                              $(document).find("#doctorDailyReport").append(prepareTemplateRender("#doctorDashboardTemplate", n))
                          })) : $(document).find("#doctorDailyReport").append('\n                                                <tr>\n                                                    <td colspan="4" class="text-center fw-bold text-muted">'.concat(noData, "</td>\n                                                </tr>")))
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), listenClick("#doctorDayData", (function() {
                  $(this).addClass("text-primary"), $("#doctorWeekData ,#doctorMonthData").removeClass("text-primary")
              })), listenClick("#doctorWeekData", (function() {
                  $(this).addClass("text-primary"), $("#doctorDayData ,#doctorMonthData").removeClass("text-primary")
              })), listenClick("#doctorMonthData", (function() {
                  $(this).addClass("text-primary"), $("#doctorWeekData ,#doctorDayData").removeClass("text-primary")
              }))
          },
          6411: () => {
              document.addEventListener("turbo:load", (function() {
                  m(), p()
              }));
              var e, t, n, a, r, i, s, o, l, d = !1,
                  c = null,
                  u = {
                      id: "",
                      uId: "",
                      eventName: "",
                      eventDescription: "",
                      eventStatus: "",
                      startDate: "",
                      endDate: "",
                      amount: 0,
                      service: "",
                      patientName: ""
                  };
              var m = function() {
                      if (null == this.usersRole || "doctor" == this.usersRole) {
                          var t = document.getElementById("doctorAppointmentCalendar");
                          if ($(t).length) {
                              var n = $(".currentLanguage").val();
                              (e = new FullCalendar.Calendar(t, {
                                  locale: n,
                                  themeSystem: "bootstrap5",
                                  height: 750,
                                  buttonText: {
                                      today: Lang.get("messages.datepicker.today"),
                                      month: Lang.get("messages.admin_dashboard.month")
                                  },
                                  headerToolbar: {
                                      left: "title",
                                      center: "prev,next today",
                                      right: "dayGridMonth"
                                  },
                                  initialDate: new Date,
                                  timeZone: "UTC",
                                  dayMaxEvents: !0,
                                  events: function(e, t, n) {
                                      $.ajax({
                                          url: route("doctors.appointments.calendar"),
                                          type: "GET",
                                          data: e,
                                          success: function(e) {
                                              e.success && t(e.data)
                                          },
                                          error: function(e) {
                                              displayErrorMessage(e.responseJSON.message), n()
                                          }
                                      })
                                  },
                                  eventMouseEnter: function(e) {
                                      h({
                                          id: e.event.id,
                                          title: e.event.title,
                                          startStr: e.event.startStr,
                                          endStr: e.event.endStr,
                                          description: e.event.extendedProps.description,
                                          status: e.event.extendedProps.status,
                                          amount: e.event.extendedProps.amount,
                                          uId: e.event.extendedProps.uId,
                                          service: e.event.extendedProps.service,
                                          patientName: e.event.extendedProps.patientName
                                      }), g(e.el)
                                  },
                                  eventMouseLeave: function() {
                                      f()
                                  },
                                  eventClick: function(e) {
                                      f(), c = e.event.id, h({
                                          id: e.event.id,
                                          title: e.event.title,
                                          startStr: e.event.startStr,
                                          endStr: e.event.endStr,
                                          description: e.event.extendedProps.description,
                                          status: e.event.extendedProps.status,
                                          amount: e.event.extendedProps.amount,
                                          uId: e.event.extendedProps.uId,
                                          service: e.event.extendedProps.service,
                                          patientName: e.event.extendedProps.patientName
                                      }), v()
                                  }
                              })).render()
                          }
                      }
                  },
                  p = function() {
                      if ($("#doctorAppointmentCalendarModal").length) {
                          var e = document.getElementById("doctorAppointmentCalendarModal");
                          i = new bootstrap.Modal(e), t = e.querySelector('[data-calendar="event_name"]'), e.querySelector('[data-calendar="event_description"]'), n = e.querySelector('[data-calendar="event_status"]'), l = e.querySelector('[data-calendar="event_amount"]'), o = e.querySelector('[data-calendar="event_uId"]'), s = e.querySelector('[data-calendar="event_service"]'), a = e.querySelector('[data-calendar="event_start_date"]'), r = e.querySelector('[data-calendar="event_end_date"]')
                      }
                  },
                  h = function(e) {
                      u.id = e.id, u.eventName = e.title, u.eventStatus = e.status, u.startDate = e.startStr, u.endDate = e.endStr, u.amount = e.amount, u.uId = e.uId, u.service = e.service, u.patientName = e.patientName
                  },
                  g = function(e) {
                      f();
                      var t = u.allDay ? moment(u.startDate).format("Do MMM, YYYY") : moment(u.startDate).format("Do MMM, YYYY - h:mm a"),
                          n = u.allDay ? moment(u.endDate).format("Do MMM, YYYY") : moment(u.endDate).format("Do MMM, YYYY - h:mm a");
                      u.patientName
                  },
                  f = function() {
                      d && (undefined.dispose(), d = !1)
                  },
                  v = function() {
                      var e, d;
                      $(".fc-popover").addClass("hide"), i.show();
                      var c = $("#bookCalenderConst").val(),
                          m = $("#checkInCalenderConst").val(),
                          p = $("#checkOutCalenderConst").val(),
                          h = $("#cancelCalenderConst").val();
                      e = moment(u.startDate).utc().format("Do MMM, YYYY - h:mm A"), d = moment(u.endDate).utc().format("Do MMM, YYYY - h:mm A"), r.innerText = ": " + d, a.innerText = ": " + e, t.innerText = "Patient: " + u.patientName, $(n).empty(), $(n).append('\n<option class="booked" disabled value="'.concat(c, '" ').concat(u.eventStatus == c ? "selected" : "", ">").concat(Lang.get("messages.appointment.booked"), '</option>\n<option value="').concat(m, '" ').concat(u.eventStatus == m ? "selected" : "", " ").concat(u.eventStatus == m ? "selected" : "", "\n    ").concat(u.eventStatus == h || u.eventStatus == p ? "disabled" : "", ">").concat(Lang.get("messages.appointment.check_in"), '</option>\n<option value="').concat(p, '" ').concat(u.eventStatus == p ? "selected" : "", "\n    ").concat(u.eventStatus == h || u.eventStatus == c ? "disabled" : "", ">").concat(Lang.get("messages.appointment.check_out"), '</option>\n<option value="').concat(h, '" ').concat(u.eventStatus == h ? "selected" : "", " ").concat(u.eventStatus == m ? "disabled" : "", "\n   ").concat(u.eventStatus == p ? "disabled" : "", ">").concat(Lang.get("messages.appointment.cancelled"), "</option>\n")), $(n).val(u.eventStatus).trigger("change"), l.innerText = addCommas(u.amount), o.innerText = u.uId, s.innerText = u.service
                  };
              listenChange(".doctor-apptnt-calendar-status-change", (function() {
                  if (!$(this).val()) return !1;
                  var t = $(this).val(),
                      n = c;
                  if (parseInt(t) === u.eventStatus) return !1;
                  $.ajax({
                      url: route("doctors.change-status", n),
                      type: "POST",
                      data: {
                          appointmentId: n,
                          appointmentStatus: t
                      },
                      success: function(t) {
                          displaySuccessMessage(t.message), $("#doctorAppointmentCalendarModal").modal("hide"), e.refetchEvents()
                      }
                  })
              }))
          },
          6759: () => {
              function e(t) {
                  return e = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function(e) {
                      return typeof e
                  } : function(e) {
                      return e && "function" == typeof Symbol && e.constructor === Symbol && e !== Symbol.prototype ? "symbol" : typeof e
                  }, e(t)
              }

              function t(t, n, a) {
                  var r;
                  return r = function(t, n) {
                      if ("object" != e(t) || !t) return t;
                      var a = t[Symbol.toPrimitive];
                      if (void 0 !== a) {
                          var r = a.call(t, n || "default");
                          if ("object" != e(r)) return r;
                          throw new TypeError("@@toPrimitive must return a primitive value.")
                      }
                      return ("string" === n ? String : Number)(t)
                  }(n, "string"), (n = "symbol" == e(r) ? r : r + "") in t ? Object.defineProperty(t, n, {
                      value: a,
                      enumerable: !0,
                      configurable: !0,
                      writable: !0
                  }) : t[n] = a, t
              }
              document.addEventListener("turbo:load", (function() {
                  if (!$(n).length) return;
                  var e = $("#doctorPanelAppointmentDate"),
                      a = moment().startOf("week"),
                      r = moment().endOf("week");

                  function i(e, t) {
                      $("#doctorPanelAppointmentDate").val(e.format("YYYY-MM-DD") + " - " + t.format("YYYY-MM-DD"))
                  }
                  e.daterangepicker({
                      startDate: a,
                      endDate: r,
                      opens: "left",
                      showDropdowns: !0,
                      locale: {
                          customRangeLabel: Lang.get("messages.common.custom"),
                          applyLabel: Lang.get("messages.common.apply"),
                          cancelLabel: Lang.get("messages.common.cancel"),
                          fromLabel: Lang.get("messages.common.from"),
                          toLabel: Lang.get("messages.common.to"),
                          monthNames: [Lang.get("messages.months.jan"), Lang.get("messages.months.feb"), Lang.get("messages.months.mar"), Lang.get("messages.months.apr"), Lang.get("messages.months.may"), Lang.get("messages.months.jun"), Lang.get("messages.months.jul"), Lang.get("messages.months.aug"), Lang.get("messages.months.sep"), Lang.get("messages.months.oct"), Lang.get("messages.months.nov"), Lang.get("messages.months.dec")],
                          daysOfWeek: [Lang.get("messages.weekdays.sun"), Lang.get("messages.weekdays.mon"), Lang.get("messages.weekdays.tue"), Lang.get("messages.weekdays.wed"), Lang.get("messages.weekdays.thu"), Lang.get("messages.weekdays.fri"), Lang.get("messages.weekdays.sat")]
                      },
                      ranges: t(t(t(t(t(t({}, Lang.get("messages.datepicker.today"), [moment(), moment()]), Lang.get("messages.datepicker.yesterday"), [moment().subtract(1, "days"), moment().subtract(1, "days")]), Lang.get("messages.datepicker.this_week"), [moment().startOf("week"), moment().endOf("week")]), Lang.get("messages.datepicker.last_30_days"), [moment().subtract(29, "days"), moment()]), Lang.get("messages.datepicker.this_month"), [moment().startOf("month"), moment().endOf("month")]), Lang.get("messages.datepicker.last_month"), [moment().subtract(1, "month").startOf("month"), moment().subtract(1, "month").endOf("month")])
                  }, i), i(a, r)
              }));
              var n = "#doctorPanelAppointmentDate";
              listenChange(".doctor-appointment-status-change", (function() {
                  var e = $(this).val(),
                      t = $(this).data("id"),
                      n = $(this);
                  $.ajax({
                      url: route("doctors.change-status", t),
                      type: "POST",
                      data: {
                          appointmentId: t,
                          appointmentStatus: e
                      },
                      success: function(e) {
                          $(n).children("option.booked").addClass("hide"), livewire.emit("refresh"), displaySuccessMessage(e.message)
                      }
                  })
              })), listenChange(".doctor-apptment-change-payment-status", (function() {
                  var e = $(this).val(),
                      t = $(this).data("id");
                  $("#doctorAppointmentPaymentStatusModal").modal("show").appendTo("body"), $("#doctorAppointmentPaymentStatus").val(e), $("#doctorAppointmentId").val(t)
              })), listenSubmit("#doctorAppointmentPaymentStatusForm", (function(e) {
                  e.preventDefault();
                  var t = $("#doctorAppointmentPaymentStatus").val(),
                      n = $("#doctorAppointmentId").val(),
                      a = $("#doctorPaymentType").val();
                  $.ajax({
                      url: route("doctors.change-payment-status", n),
                      type: "POST",
                      data: {
                          appointmentId: n,
                          paymentStatus: t,
                          paymentMethod: a,
                          loginUserId: currentLoginUserId
                      },
                      success: function(e) {
                          e.success && (displaySuccessMessage(e.message), $("#doctorAppointmentPaymentStatusModal").modal("hide"), location.reload())
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), listenChange("#doctorPanelAppointmentDate", (function() {
                  window.livewire.emit("changeDateFilter", $(this).val())
              })), listenChange("#doctorPanelPaymentType", (function() {
                  window.livewire.emit("changeDateFilter", $("#doctorPanelAppointmentDate").val()), window.livewire.emit("changePaymentTypeFilter", $(this).val())
              })), listenChange("#doctorPanelAppointmentStatus", (function() {
                  window.livewire.emit("changeDateFilter", $("#doctorPanelAppointmentDate").val()), window.livewire.emit("changeStatusFilter", $(this).val())
              })), listenClick("#doctorPanelApptmentResetFilter", (function() {
                  $("#doctorPanelPaymentType").val(0).trigger("change"), $("#doctorPanelAppointmentStatus").val(1).trigger("change"), n.data("daterangepicker").setStartDate(moment().startOf("week").format("MM/DD/YYYY")), n.data("daterangepicker").setEndDate(moment().endOf("week").format("MM/DD/YYYY")), hideDropdownManually($("#doctorPanelApptFilterBtn"), $(".dropdown-menu"))
              })), listenClick("#doctorPanelApptResetFilter", (function() {
                  $("#doctorPanelPaymentType").val(0).trigger("change"), $("#doctorPanelAppointmentStatus").val(1).trigger("change"), $("#doctorPanelAppointmentDate").data("daterangepicker").setStartDate(moment().startOf("week").format("MM/DD/YYYY")), $("#doctorPanelAppointmentDate").data("daterangepicker").setEndDate(moment().endOf("week").format("MM/DD/YYYY")), hideDropdownManually($("#doctorPanelApptFilterBtn"), $(".dropdown-menu"))
              })), document.addEventListener("livewire:load", (function() {
                  window.livewire.hook("message.processed", (function() {
                      $("#doctorPanelPaymentType").length && $("#doctorPanelPaymentType").select2(), $("#doctorPanelAppointmentStatus").length && $("#doctorPanelAppointmentStatus").select2(), $(".appointment-status").length && $(".appointment-status").select2(), $(".payment-status").length && $(".payment-status").select2()
                  }))
              }))
          },
          6037: () => {
              function e(t) {
                  return e = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function(e) {
                      return typeof e
                  } : function(e) {
                      return e && "function" == typeof Symbol && e.constructor === Symbol && e !== Symbol.prototype ? "symbol" : typeof e
                  }, e(t)
              }

              function t(t, n, a) {
                  var r;
                  return r = function(t, n) {
                      if ("object" != e(t) || !t) return t;
                      var a = t[Symbol.toPrimitive];
                      if (void 0 !== a) {
                          var r = a.call(t, n || "default");
                          if ("object" != e(r)) return r;
                          throw new TypeError("@@toPrimitive must return a primitive value.")
                      }
                      return ("string" === n ? String : Number)(t)
                  }(n, "string"), (n = "symbol" == e(r) ? r : r + "") in t ? Object.defineProperty(t, n, {
                      value: a,
                      enumerable: !0,
                      configurable: !0,
                      writable: !0
                  }) : t[n] = a, t
              }
              document.addEventListener("turbo:load", (function() {
                  ! function() {
                      if (!$("#holidayDateFilter").length) return;
                      var e = moment().startOf("week"),
                          n = moment().endOf("week");

                      function a(e, t) {
                          $("#holidayDateFilter").val(e.format("YYYY-MM-DD") + " - " + t.format("YYYY-MM-DD"))
                      }
                      $("#holidayDateFilter").daterangepicker({
                          startDate: e,
                          endDate: n,
                          opens: "left",
                          showDropdowns: !0,
                          locale: {
                              customRangeLabel: Lang.get("messages.common.custom"),
                              applyLabel: Lang.get("messages.common.apply"),
                              cancelLabel: Lang.get("messages.common.cancel"),
                              fromLabel: Lang.get("messages.common.from"),
                              toLabel: Lang.get("messages.common.to"),
                              monthNames: [Lang.get("messages.months.jan"), Lang.get("messages.months.feb"), Lang.get("messages.months.mar"), Lang.get("messages.months.apr"), Lang.get("messages.months.may"), Lang.get("messages.months.jun"), Lang.get("messages.months.jul"), Lang.get("messages.months.aug"), Lang.get("messages.months.sep"), Lang.get("messages.months.oct"), Lang.get("messages.months.nov"), Lang.get("messages.months.dec")],
                              daysOfWeek: [Lang.get("messages.weekdays.sun"), Lang.get("messages.weekdays.mon"), Lang.get("messages.weekdays.tue"), Lang.get("messages.weekdays.wed"), Lang.get("messages.weekdays.thu"), Lang.get("messages.weekdays.fri"), Lang.get("messages.weekdays.sat")]
                          },
                          ranges: t(t(t(t(t(t({}, Lang.get("messages.datepicker.today"), [moment(), moment()]), Lang.get("messages.datepicker.yesterday"), [moment().subtract(1, "days"), moment().subtract(1, "days")]), Lang.get("messages.datepicker.this_week"), [moment().startOf("week"), moment().endOf("week")]), Lang.get("messages.datepicker.last_30_days"), [moment().subtract(29, "days"), moment()]), Lang.get("messages.datepicker.this_month"), [moment().startOf("month"), moment().endOf("month")]), Lang.get("messages.datepicker.last_month"), [moment().subtract(1, "month").startOf("month"), moment().subtract(1, "month").endOf("month")])
                      }, a), a(e, n)
                  }();
                  var e = $(".currentLanguage").val();
                  if ($("#doctorHolidayDate").flatpickr({
                          locale: e,
                          minDate: (new Date).fp_incr(1),
                          disableMobile: !0
                      }), listenClick(".doctor-holiday-delete-btn", (function(e) {
                          var t = $(e.currentTarget).data("id");
                          deleteItem(route("holidays.destroy", t), Lang.get("messages.holiday.holiday"))
                      })), !$("#doctorHolidayDateFilter").length) return;
                  var n = moment().startOf("week"),
                      a = moment().endOf("week");

                  function r(e, t) {
                      $("#doctorHolidayDateFilter").val(e.format("YYYY-MM-DD") + " - " + t.format("YYYY-MM-DD"))
                  }
                  $("#doctorHolidayDateFilter").daterangepicker({
                      startDate: n,
                      endDate: a,
                      opens: "left",
                      showDropdowns: !0,
                      locale: {
                          customRangeLabel: Lang.get("messages.common.custom"),
                          applyLabel: Lang.get("messages.common.apply"),
                          cancelLabel: Lang.get("messages.common.cancel"),
                          fromLabel: Lang.get("messages.common.from"),
                          toLabel: Lang.get("messages.common.to"),
                          monthNames: [Lang.get("messages.months.jan"), Lang.get("messages.months.feb"), Lang.get("messages.months.mar"), Lang.get("messages.months.apr"), Lang.get("messages.months.may"), Lang.get("messages.months.jun"), Lang.get("messages.months.jul"), Lang.get("messages.months.aug"), Lang.get("messages.months.sep"), Lang.get("messages.months.oct"), Lang.get("messages.months.nov"), Lang.get("messages.months.dec")],
                          daysOfWeek: [Lang.get("messages.weekdays.sun"), Lang.get("messages.weekdays.mon"), Lang.get("messages.weekdays.tue"), Lang.get("messages.weekdays.wed"), Lang.get("messages.weekdays.thu"), Lang.get("messages.weekdays.fri"), Lang.get("messages.weekdays.sat")]
                      },
                      ranges: t(t(t(t(t(t({}, Lang.get("messages.datepicker.today"), [moment(), moment()]), Lang.get("messages.datepicker.yesterday"), [moment().subtract(1, "days"), moment().subtract(1, "days")]), Lang.get("messages.datepicker.this_week"), [moment().startOf("week"), moment().endOf("week")]), Lang.get("messages.datepicker.last_30_days"), [moment().subtract(29, "days"), moment()]), Lang.get("messages.datepicker.this_month"), [moment().startOf("month"), moment().endOf("month")]), Lang.get("messages.datepicker.last_month"), [moment().subtract(1, "month").startOf("month"), moment().subtract(1, "month").endOf("month")])
                  }, r), r(n, a)
              })), listenChange("#doctorHolidayStatus", (function() {
                  $("#doctorHolidayStatus").val($(this).val()), window.livewire.emit("changeStatusFilter", $(this).val())
              })), listenChange("#holidayDateFilter,#doctorHolidayDateFilter", (function() {
                  window.livewire.emit("changeDateFilter", $(this).val())
              })), listenClick(".holiday-delete-btn", (function(e) {
                  var t = $(e.currentTarget).data("id");
                  deleteItem(route("doctors.holiday-destroy", t), Lang.get("messages.holiday.holiday"))
              })), listenClick("#holidayDateResetFilter", (function() {
                  $("#holidayDateFilter").data("daterangepicker").setStartDate(moment().startOf("week").format("MM/DD/YYYY")), $("#holidayDateFilter").data("daterangepicker").setEndDate(moment().endOf("week").format("MM/DD/YYYY")), hideDropdownManually($("#holidayFilterBtn"), $(".dropdown-menu"))
              })), listenClick("#doctorHolidayResetFilter", (function() {
                  $("#doctorHolidayDateFilter").data("daterangepicker").setStartDate(moment().startOf("week").format("MM/DD/YYYY")), $("#doctorHolidayDateFilter").data("daterangepicker").setEndDate(moment().endOf("week").format("MM/DD/YYYY")), hideDropdownManually($("#doctorHolidayFilterBtn"), $(".dropdown-menu"))
              }))
          },
          2557: () => {
              document.addEventListener("turbo:load", (function() {
                  1 == !$("#doctorSessionIsEdit").val() && ($(".startTimeSlot").prop("disabled", !0), $(".endTimeSlot").prop("disabled", !0));
                  var e = $(".currentLanguage").val();
                  $("#addHolidayBtn").flatpickr({
                      locale: e,
                      disableMobile: !0,
                      minDate: new Date
                  }), $('select[name^="startTimes"]').each((function() {
                      var e = $(this)[0].selectedIndex,
                          t = $(this).closest(".add-slot").find('select[name^="endTimes"] option:selected')[0].index,
                          n = $(this).closest(".add-slot").find('select[name^="endTimes"] option');
                      e >= t && n.eq(e + 1).prop("selected", !0).trigger("change"), n.each((function(t) {
                          t <= e ? $(this).attr("disabled", !0) : $(this).attr("disabled", !1)
                      }))
                  })), $('select[name^="endTimes"]').each((function() {
                      var e = $(this)[0].selectedIndex;
                      $(this).closest(".timeSlot").next().find('select[name^="startTimes"] option').each((function(t) {
                          t <= e ? $(this).attr("disabled", !0) : $(this).attr("disabled", !1)
                      }))
                  }))
              })), listenChange("#selGap", (function() {
                  $(".startTimeSlot").prop("disabled", !1), $(".endTimeSlot").prop("disabled", !1)
              })), listenClick(".add-session-time", (function() {
                  if (1 == !$("#doctorSessionIsEdit").val() && "" == $("#selGap").val()) return !1;
                  var e = 0;
                  $(this).parent().prev().children(".session-times").find(".timeSlot:last-child").length > 0 && (e = $(this).parent().prev().children(".session-times").find(".timeSlot:last-child").children(".add-slot").find('select[name^="endTimes"] option:selected')[0].index);
                  var t = $(this).closest(".weekly-content").attr("data-day"),
                      n = $(this),
                      a = $(this).closest(".weekly-content"),
                      r = $("#selGap").val(),
                      i = $("#getSlotByGapUrl").val();
                  $.ajax({
                      url: i,
                      data: {
                          gap: r,
                          day: t
                      },
                      success: function(t) {
                          a.find(".unavailable-time").html(""), a.find('input[name="checked_week_days[]"').prop("checked", !0).prop("disabled", !1), n.closest(".weekly-content").find(".session-times").append(t.data), a.find('select[data-control="select2"]').select2(), $(".add-session-time").parent().prev().children(".session-times").find(".timeSlot:last-child").children(".add-slot").find('select[name^="startTimes"] option').each((function(t) {
                              t <= e ? $(this).attr("disabled", !0) : $(this).attr("disabled", !1)
                          }))
                      }
                  })
              })), listenClick(".copy-btn", (function() {
                  $(this).closest(".copy-card").removeClass("show"), $(".copy-dropdown").removeClass("show");
                  var e = $(this).closest(".weekly-content").find(".session-times").find("select");
                  if (0 == e.length) $(this).closest(".menu-content").find(".copy-label .form-check-input:checked").each((function() {
                      var e = $('.weekly-content[data-day="'.concat($(this).val(), '"]'));
                      $(e).find(".session-times").html(""), e.find(".weekly-row").find(".unavailable-time").remove(), e.find(".weekly-row").append('<div class="unavailable-time">Unavailable</div>'), $(e).find(".weekly-row").find('input[name="checked_week_days[]"').prop("checked", !1).prop("disabled", !0)
                  }));
                  else {
                      e.each((function() {
                          $(this).select2("destroy")
                      }));
                      var t = $(this).closest(".weekly-content").find(".session-times").find("select"),
                          n = $(this).closest(".weekly-content").find(".session-times").clone();
                      $(this).closest(".menu-content").find(".copy-label .form-check-input:checked").each((function() {
                          var e = n,
                              a = $(this).val(),
                              r = '.weekly-content[data-day="'.concat(a, '"]');
                          e.find('select[name^="startTimes"]').attr("name", "startTimes[".concat(a, "][]")), e.find('select[name^="endTimes"]').attr("name", "endTimes[".concat(a, "][]")), $(r).find(".unavailable-time").html(""), e.find(".error-msg").html(""), $(r).find(".session-times").html(e.html()), $(r).find(".session-times select").select2(), $(r).find('input[name="checked_week_days[]"').prop("disabled", !1).prop("checked", !0), $(t).each((function(e) {
                              $(r).find(".session-times").find("select").eq(e).val($(this).val()).trigger("change")
                          }))
                      })), $(this).closest(".weekly-content").find(".session-times").find("select").each((function() {
                          $(this).select2()
                      })), $(".copy-check-input").prop("checked", !1)
                  }
              })), listenClick(".deleteBtn", (function() {
                  var e = 0;
                  ($(this).closest(".timeSlot").prev().length > 0 && (e = $(this).closest(".timeSlot").prev().children(".add-slot").find('select[name^="endTimes"] option:selected')[0].index), 2 == $(this).closest(".weekly-row").find(".session-times").find("select").length) && ($(this).closest(".weekly-row").find('input[name="checked_week_days[]"').prop("checked", !1).prop("disabled", !0), $(this).closest(".weekly-row").append('<div class="unavailable-time">Unavailable</div>'));
                  $(this).closest(".timeSlot").next().children(".add-slot").find('select[name^="startTimes"] option').each((function(t) {
                      t <= e ? $(this).attr("disabled", !0) : $(this).attr("disabled", !1)
                  })), $(this).parent().siblings(".error-msg").remove(), $(this).parent().closest(".timeSlot").remove(), $(this).parent().remove()
              })), listenSubmit("#saveFormDoctor", (function(e) {
                  if (e.preventDefault(), !$('input[name="checked_week_days[]"]:checked').length) return displayErrorMessage("Please select any one day"), !1;
                  $(".weekly-content").find(".error-msg").text(""), $.ajax({
                      url: $(this).attr("action"),
                      type: "POST",
                      data: new FormData($(this)[0]),
                      processData: !1,
                      contentType: !1,
                      success: function(e) {
                          e.success && (displaySuccessMessage(e.message), setTimeout((function() {
                              location.href = $("#btnBack").attr("href")
                          }), 2e3))
                      },
                      error: function(e) {
                          var t = e.responseJSON.message,
                              n = t.day,
                              a = t.key;
                          $('.weekly-content[data-day="'.concat(n, '"]')).find(".error-msg").text(""), $('.weekly-content[data-day="'.concat(n, '"]')).find(".error-msg").eq(a).text("Slot timing is overlap with other slot timing")
                      },
                      complete: function() {}
                  })
              })), listenChange('select[name^="startTimes"]', (function(e) {
                  var t = $(this)[0].selectedIndex,
                      n = $(this).closest(".add-slot").find('select[name^="endTimes"] option'),
                      a = $(this).closest(".add-slot").find('select[name^="endTimes"] option:selected')[0].index;
                  t >= a && n.eq(t + 1).prop("selected", !0).trigger("change"), n.each((function(e) {
                      e <= t ? $(this).attr("disabled", !0) : $(this).attr("disabled", !1)
                  }))
              })), listenChange('select[name^="endTimes"]', (function(e) {
                  var t = $(this)[0].selectedIndex;
                  $(this).closest(".timeSlot").next().find('select[name^="startTimes"] option').each((function(e) {
                      e <= t ? $(this).attr("disabled", !0) : $(this).attr("disabled", !1)
                  }))
              })), listenClick("#addHolidayBtn", (function() {
                  $("#doctorSessionIsEdit").val()
              }))
          },
          5927: () => {
              listenClick(".doctor-session-delete-btn", (function(e) {
                  var t = $(e.currentTarget).data("id"),
                      n = $("#doctorSessionUrl").val();
                  deleteItem(n + "/" + t, Lang.get("messages.doctor_session.doctor_session"))
              }))
          },
          4900: (e, t, n) => {
              "use strict";
              n(6208);
              document.addEventListener("turbo:load", (function() {
                  ! function() {
                      var e = ".doctor-dob",
                          t = $(".currentLanguage").val();
                      if ($(".showQualification").slideUp(), !$(e).length) return;
                      if ($(e).flatpickr({
                              locale: t,
                              maxDate: new Date,
                              disableMobile: !0
                          }), !$("#doctorCountryId").val()) return;
                      $("#editDoctorCountryId").val($("#doctorCountryId").val()).trigger("change"), setTimeout((function() {
                          $("#editDoctorStateId").val($("#doctorStateId").val()).trigger("change")
                      }), 400), setTimeout((function() {
                          $("#editDoctorCityId").val($("#doctorCityId").val()).trigger("change")
                      }), 7e3)
                  }()
              }));
              var a, r, i, s, o, l = !1,
                  d = [],
                  c = [],
                  u = 1;
              $(".showQualification").hide(), listenClick("#addQualification", (function() {
                  l = !1, $(".degree").val(""), $(".university").val(""), $(".year").val("").trigger("change"), $(".showQualification").slideToggle(500)
              })), listenClick("#cancelQualification", (function() {
                  $(".showQualification").slideUp(500)
              })), listenClick("#ResetForm", (function() {
                  window.location.href = route("doctors.index")
              })), listenClick("#saveQualification", (function(e) {
                  e.preventDefault(), a = $(".degree").val(), r = $(".university").val(), i = $(".year").val();
                  var t = $("#doctorQualificationTbl tr:last-child td:first-child").data("value");
                  ++t && (u = t);
                  var n = {
                          id: o,
                          degree: a,
                          year: i,
                          university: r
                      },
                      d = {
                          id: u,
                          degree: a,
                          year: i,
                          university: r
                      },
                      m = "" === $(".degree").val().trim().replace(/ \r\n\t/g, ""),
                      p = "" === $(".university").val().trim().replace(/ \r\n\t/g, ""),
                      h = "" === $(".year").val().trim().replace(/ \r\n\t/g, "");
                  if (m) return displayErrorMessage(Lang.get("messages.flash.degree_required")), !1;
                  if (p) return displayErrorMessage(Lang.get("messages.flash.university_required")), !1;
                  if (h) return displayErrorMessage(Lang.get("messages.flash.year_required")), !1;
                  null == s ? c.push(n) : c[s - 1] = n;
                  var g = prepareTemplateRender("#qualificationTemplateData", d);
                  if (0 == l) $("tbody").append(g), u++;
                  else if (1 == l) {
                      var f = prepareTemplateRender("#qualificationTemplateData", {
                              id: s,
                              degree: a,
                              year: i,
                              university: r
                          }),
                          v = $("table tbody");
                      $(v).find("tr").each((function(e, t) {
                          (e += 1) == s && $("tbody").find(t).replaceWith(f)
                      }))
                  }
                  $(".showQualification").slideUp(500), $(".degree").val(""), $(".university").val(""), $(".year").val("")
              })), listenClick(".delete-btn-qualification", (function(e) {
                  $(".degree").val(""), $(".university").val(""), $(".year").val("").trigger("change"), c.pop([0]), $(".showQualification").slideUp(500);
                  var t = $(this),
                      n = $(this).data("id"),
                      a = Lang.get("messages.doctor.qualification");
                  swal({
                      title: Lang.get("messages.common.delete") + " !",
                      text: Lang.get("messages.common.are_you_sure") + ' "' + a + '" ?',
                      buttons: {
                          confirm: Lang.get("messages.common.yes"),
                          cancel: Lang.get("messages.common.no")
                      },
                      reverseButtons: !0,
                      icon: "warning"
                  }).then((function(e) {
                      1 == e && (d.push(n), $("#deletedQualifications").val(d), t.closest("tr")[0].remove(), swal({
                          icon: "success",
                          title: Lang.get("messages.common.deleted"),
                          text: a + Lang.get("messages.common.has_been"),
                          timer: 2e3
                      }))
                  }))
              })), listenClick(".edit-btn-qualification", (function() {
                  $(".degree").val(""), $(".university").val(""), $(".year").val(""), s = $(this).data("id"), o = $(this).data("primary-id");
                  var e = $(this).closest("tr"),
                      t = e.find("td:eq(1)").text(),
                      n = e.find("td:eq(2)").text(),
                      a = e.find("td:eq(3)").text();
                  $(".degree").val(t), $(".university").val(n), $(".year").val(a).trigger("change"), l = !0, $(".showQualification").slideToggle(500)
              })), listenSubmit("#editDoctorForm", (function(e) {
                  var t = $("#twitterUrl").val(),
                      n = $("#linkedinUrl").val(),
                      a = $("#instagramUrl").val(),
                      r = new RegExp(/^(https?:\/\/)?((m{1}\.)?)?((w{2,3}\.)?)twitter.[a-z]{2,3}\/?.*/i),
                      i = new RegExp(/^(https?:\/\/)?((w{2,3}\.)?)linkedin\.[a-z]{2,3}\/?.*/i),
                      s = new RegExp(/^(https?:\/\/)?((m{1}\.)?)?((w{2,3}\.)?)instagram.[a-z]{2,3}\/?.*/i);
                  if (!("" == t || !!t.match(r))) return displayErrorMessage(Lang.get("messages.flash.valid_twitter")), !1;
                  if (!("" == n || !!n.match(i))) return displayErrorMessage(Lang.get("messages.flash.valid_linkedin")), !1;
                  if (!("" == a || !!a.match(s))) return displayErrorMessage(Lang.get("messages.flash.valid_instagram")), !1;
                  if ("" !== $("#error-msg").text()) return $("#phoneNumber").focus(), displayErrorMessage("Contact number is " + $("#error-msg").text()), !1;
                  e.preventDefault();
                  var o = new FormData($(this)[0]),
                      l = $("#editDoctorId").val();
                  o.append("qualifications", JSON.stringify(c)), $.ajax({
                      url: route("doctors.update", l),
                      type: "POST",
                      data: o,
                      contentType: !1,
                      processData: !1,
                      success: function(e) {
                          e.success && (window.location.href = route("doctors.index"))
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), listenChange("input[type=radio][name=gender]", (function() {
                  var e = $("#profilePicture").val();
                  isEmpty(e) && (1 == this.value ? $(".image-input-wrapper").attr("style", "background-image:url(" + manAvatar + ")") : 2 == this.value && $(".image-input-wrapper").attr("style", "background-image:url(" + womanAvatar + ")"))
              })), listenChange("#editDoctorCountryId", (function() {
                  var e = $("#doctorIsEdit").val();
                  $.ajax({
                      url: route("get-state"),
                      type: "get",
                      dataType: "json",
                      data: {
                          data: $(this).val()
                      },
                      success: function(t) {
                          $("#editDoctorStateId").empty(), $("#editDoctorCityId").empty(), $("#editDoctorStateId").append($('<option value=""></option>').text(Lang.get("messages.common.select_state"))), $("#editDoctorCityId").append($('<option value=""></option>').text(Lang.get("messages.common.select_city"))), $.each(t.data, (function(e, t) {
                              $("#editDoctorStateId").append($("<option></option>").attr("value", e).text(t))
                          })), e && $("#doctorStateId").val() && $("#stateId").val($("#doctorStateId").val()).trigger("change")
                      }
                  })
              })), listenChange("#editDoctorStateId", (function() {
                  var e = $("#doctorIsEdit").val();
                  $.ajax({
                      url: route("get-city"),
                      type: "get",
                      dataType: "json",
                      data: {
                          state: $(this).val(),
                          country: $("#editDoctorCountryId").val()
                      },
                      success: function(t) {
                          $("#editDoctorCityId").empty(), $("#editDoctorCityId").append($('<option value=""></option>').text(Lang.get("messages.common.select_city"))), $.each(t.data, (function(e, t) {
                              $("#editDoctorCityId").append($("<option ></option>").attr("value", e).text(t))
                          })), e && $("#doctorCityId").val() && $("#cityId").val($("#doctorCityId").val()).trigger("change")
                      }
                  })
              })), $("#doctorIsEdit").val() && $("#doctorCountryId").val() && $("#editDoctorCountryId").val($("#doctorCountryId").val()).trigger("change"), listenKeyup("#twitterUrl", (function() {
                  this.value = this.value.toLowerCase()
              })), listenKeyup("#linkedinUrl", (function() {
                  this.value = this.value.toLowerCase()
              })), listenKeyup("#instagramUrl", (function() {
                  this.value = this.value.toLowerCase()
              })), listenSubmit("#createDoctorForm", (function() {
                  var e = $("#twitterUrl").val(),
                      t = $("#linkedinUrl").val(),
                      n = $("#instagramUrl").val(),
                      a = new RegExp(/^(https?:\/\/)?((m{1}\.)?)?((w{2,3}\.)?)twitter.[a-z]{2,3}\/?.*/i),
                      r = new RegExp(/^(https?:\/\/)?((w{2,3}\.)?)linkedin\.[a-z]{2,3}\/?.*/i),
                      i = new RegExp(/^(https?:\/\/)?((m{1}\.)?)?((w{2,3}\.)?)instagram.[a-z]{2,3}\/?.*/i);
                  return "" != e && !e.match(a) ? (displayErrorMessage(Lang.get("messages.flash.valid_twitter")), !1) : "" != t && !t.match(r) ? (displayErrorMessage(Lang.get("messages.flash.valid_linkedin")), !1) : "" == n || !!n.match(i) ? "" !== $("#error-msg").text() ? ($("#phoneNumber").focus(), displayErrorMessage("Contact number is " + $("#error-msg").text()), !1) : void 0 : (displayErrorMessage(Lang.get("messages.flash.valid_instagram")), !1)
              })), listenClick(".removeAvatarIcon", (function() {
                  $("#bgImage").css("background-image", ""), $("#bgImage").css("background-image", "url(" + backgroundImg + ")"), $("#removeAvatar").remove()
              }))
          },
          9658: () => {
              function e(t) {
                  return e = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function(e) {
                      return typeof e
                  } : function(e) {
                      return e && "function" == typeof Symbol && e.constructor === Symbol && e !== Symbol.prototype ? "symbol" : typeof e
                  }, e(t)
              }

              function t(t, n, a) {
                  var r;
                  return r = function(t, n) {
                      if ("object" != e(t) || !t) return t;
                      var a = t[Symbol.toPrimitive];
                      if (void 0 !== a) {
                          var r = a.call(t, n || "default");
                          if ("object" != e(r)) return r;
                          throw new TypeError("@@toPrimitive must return a primitive value.")
                      }
                      return ("string" === n ? String : Number)(t)
                  }(n, "string"), (n = "symbol" == e(r) ? r : r + "") in t ? Object.defineProperty(t, n, {
                      value: a,
                      enumerable: !0,
                      configurable: !0,
                      writable: !0
                  }) : t[n] = a, t
              }
              document.addEventListener("turbo:load", (function() {
                  if (!$("#doctorShowAppointmentDateFilter").length) return;
                  var e = moment().startOf("week"),
                      n = moment().endOf("week");

                  function a(e, t) {
                      $("#doctorShowAppointmentDateFilter").html(e.format("YYYY-MM-DD") + " - " + t.format("YYYY-MM-DD"))
                  }
                  $("#doctorShowAppointmentDateFilter").daterangepicker({
                      startDate: e,
                      endDate: n,
                      opens: "left",
                      showDropdowns: !0,
                      locale: {
                          customRangeLabel: Lang.get("messages.common.custom"),
                          applyLabel: Lang.get("messages.common.apply"),
                          cancelLabel: Lang.get("messages.common.cancel"),
                          fromLabel: Lang.get("messages.common.from"),
                          toLabel: Lang.get("messages.common.to"),
                          monthNames: [Lang.get("messages.months.jan"), Lang.get("messages.months.feb"), Lang.get("messages.months.mar"), Lang.get("messages.months.apr"), Lang.get("messages.months.may"), Lang.get("messages.months.jun"), Lang.get("messages.months.jul"), Lang.get("messages.months.aug"), Lang.get("messages.months.sep"), Lang.get("messages.months.oct"), Lang.get("messages.months.nov"), Lang.get("messages.months.dec")],
                          daysOfWeek: [Lang.get("messages.weekdays.sun"), Lang.get("messages.weekdays.mon"), Lang.get("messages.weekdays.tue"), Lang.get("messages.weekdays.wed"), Lang.get("messages.weekdays.thu"), Lang.get("messages.weekdays.fri"), Lang.get("messages.weekdays.sat")]
                      },
                      ranges: t(t(t(t(t(t({}, Lang.get("messages.datepicker.today"), [moment(), moment()]), Lang.get("messages.datepicker.yesterday"), [moment().subtract(1, "days"), moment().subtract(1, "days")]), Lang.get("messages.datepicker.this_week"), [moment().startOf("week"), moment().endOf("week")]), Lang.get("messages.datepicker.last_30_days"), [moment().subtract(29, "days"), moment()]), Lang.get("messages.datepicker.this_month"), [moment().startOf("month"), moment().endOf("month")]), Lang.get("messages.datepicker.last_month"), [moment().subtract(1, "month").startOf("month"), moment().subtract(1, "month").endOf("month")])
                  }, a), a(e, n)
              }));
              $("#doctorShowAppointmentDateFilter");
              listenClick(".doctor-show-apptment-delete-btn", (function(e) {
                  var t = $(e.currentTarget).data("id"),
                      n = isEmpty($("#patientRoleDoctorDetail").val()) ? route("appointments.destroy", t) : route("patients.appointments.destroy", t);
                  deleteItem(n, "Appointment")
              })), listenChange(".doctor-show-apptment-status", (function() {
                  var e = $(this).val(),
                      t = $(this).data("id"),
                      n = $(this);
                  $.ajax({
                      url: route("change-status", t),
                      type: "POST",
                      data: {
                          appointmentId: t,
                          appointmentStatus: e
                      },
                      success: function(e) {
                          $(n).children("option.booked").addClass("hide"), livewire.emit("refresh"), displaySuccessMessage(e.message)
                      }
                  })
              })), listenChange("#doctorShowAppointmentDateFilter", (function() {
                  window.livewire.emit("changeDateFilter", $(this).val())
              })), listenChange("#doctorShowAppointmentStatus", (function() {
                  window.livewire.emit("changeDateFilter", $("#doctorShowAppointmentDateFilter").val()), window.livewire.emit("changeStatusFilter", $(this).val())
              })), listenClick("#doctorShowApptmentResetFilter", (function() {
                  $("#doctorShowAppointmentStatus").val(1).trigger("change"), $("#doctorShowAppointmentDateFilter").val(moment().startOf("week").format("MM/DD/YYYY") + " - " + moment().endOf("week").format("MM/DD/YYYY")).trigger("change"), livewire.emit("refresh")
              })), document.addEventListener("livewire:load", (function() {
                  window.livewire.hook("message.processed", (function() {
                      $("#doctorShowAppointmentStatus").length && $("#doctorShowAppointmentStatus").select2(), $(".doctor-show-apptment-status").length && $(".doctor-show-apptment-status").select2()
                  }))
              }))
          },
          1415: () => {
              listenClick("#doctorResetFilter", (function() {
                  var e = moment(moment().startOf("week"), "MM/DD/YYYY").day(0).format("MM/DD/YYYY"),
                      t = moment(moment().endOf("week"), "MM/DD/YYYY").day(6).format("MM/DD/YYYY");
                  $("#doctorPanelAppointmentDate").val(e + " - " + t).trigger("change"), $("#doctorPanelPaymentType").val(0).trigger("change"), $("#doctorPanelAppointmentStatus").val(3).trigger("change"), $("#doctorStatus").val(2).trigger("change"), hideDropdownManually($("#doctorFilterBtn"), $(".dropdown-menu"))
              })), listenChange("#doctorStatus", (function() {
                  $("#doctorStatus").val($(this).val()), window.livewire.emit("changeStatusFilter", $(this).val())
              })), document.addEventListener("livewire:load", (function() {
                  window.livewire.hook("message.processed", (function() {
                      $("#doctorStatus").length && $("#doctorStatus").select2()
                  }))
              })), listenClick(".doctor-delete-btn", (function() {
                  var e = $(this).attr("data-id"),
                      t = route("doctors.destroy", e);
                  deleteItem(t, Lang.get("messages.doctor_session.doctor"))
              })), listenClick(".add-qualification", (function() {
                  var e = $(this).attr("data-id");
                  $("#qualificationID").val(e), $("#qualificationModal").modal("show")
              })), listenSubmit("#qualificationForm", (function(e) {
                  e.preventDefault(), $.ajax({
                      url: route("add.qualification"),
                      type: "POST",
                      data: $(this).serialize(),
                      success: function(e) {
                          e.success && (displaySuccessMessage(e.message), $("#year").val(null).trigger("change"), $("#qualificationModal").modal("hide"), livewire.emit("refresh"))
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), listen("hidden.bs.modal", "#qualificationModal", (function() {
                  resetModalForm("#qualificationForm"), $("#year").val(null).trigger("change")
              })), listenClick(".doctor-status", (function(e) {
                  var t = $(e.currentTarget).data("id");
                  $.ajax({
                      type: "PUT",
                      url: route("doctor.status"),
                      data: {
                          id: t
                      },
                      success: function(e) {
                          livewire.emit("refresh"), displaySuccessMessage(e.message)
                      }
                  })
              })), listenClick(".doctor-email-verification", (function(e) {
                  var t = $(e.currentTarget).data("id");
                  $.ajax({
                      type: "POST",
                      url: route("resend.email.verification", t),
                      success: function(e) {
                          displaySuccessMessage(e.message), setTimeout((function() {
                              Turbo.visit(window.location.href)
                          }), 5e3)
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), listenClick("#qualificationSaveBtn", (function() {
                  $("#qualificationForm").trigger("submit")
              })), listenChange(".doctor-email-verified", (function(e) {
                  var t = $(e.currentTarget).data("id"),
                      n = $(this).is(":checked") ? 1 : 0;
                  $.ajax({
                      type: "POST",
                      url: route("emailVerified"),
                      data: {
                          id: t,
                          value: n
                      },
                      success: function(e) {
                          livewire.emit("refresh"), displaySuccessMessage(e.message)
                      }
                  })
              }))
          },
          6709: () => {
              document.addEventListener("turbo:load", (function() {
                  if (!$("#templateAppointmentDate").length) return;
                  ! function() {
                      if (!$("#templateAppointmentDate").length) return;
                      $("#templateAppointmentDate").datepicker({
                          language: "es-es",
                          format: "yyyy-mm-dd",
                          minDate: new Date,
                          startDate: new Date,
                          todayHighlight: !0
                      })
                  }();
                  var e = $("#templateAppointmentDate").val();
                  "" != $("#appointmentDoctorId").val() && ($(a).removeAttr("disabled"), $.ajax({
                      url: route("get-service"),
                      type: "GET",
                      data: {
                          appointmentDoctorId: $("#appointmentDoctorId").val()
                      },
                      success: function(e) {
                          e.success && ($(a).removeAttr("disabled"), $("#FrontAppointmentServiceId").empty(), $("#FrontAppointmentServiceId").append($('<option value=""></option>').text("Select Service")), $.each(e.data, (function(e, t) {
                              $("#FrontAppointmentServiceId").append($("<option></option>").attr("value", t.id).text(t.name))
                          })))
                      }
                  }));
                  "" != $("#FrontAppointmentServiceId").val() && $("#FrontAppointmentServiceId").length && $.ajax({
                      url: route("get-charge"),
                      type: "GET",
                      data: {
                          chargeId: $("#FrontAppointmentServiceId").val()
                      },
                      success: function(e) {
                          e.success && ($("#payableAmountText").removeClass("d-none"), $("#payableAmount").text(currencyIcon + " " + getFormattedPrice(e.data.charges)), n = e.data.charges, e.data.charges)
                      }
                  });
                  if (!e) return !1;
                  $.ajax({
                      url: route("doctor-session-time"),
                      type: "GET",
                      data: {
                          adminAppointmentDoctorId: $("#appointmentDoctorId").val(),
                          date: e,
                          timezone_offset_minutes: t
                      },
                      success: function(e) {
                          e.success && ($(".appointment-slot-data").html(""), $.each(e.data.slots, (function(t, n) {
                              $(".no-time-slot").addClass("d-none"), null == e.data.bookedSlot ? $(".appointment-slot-data").append('<span class="badge badge-lg slots-item bg-success time-slot" data-id="' + n + '">' + n + "</span>") : -1 !== $.inArray(n, e.data.bookedSlot) ? $(".appointment-slot-data").append('<span class="badge badge-lg slots-item bg-success time-slot bookedSlot" data-id="' + n + '">' + n + "</span>") : $(".appointment-slot-data").append('<span class="badge badge-lg slots-item bg-success time-slot" data-id="' + n + '">' + n + "</span>")
                          })))
                      },
                      error: function(e) {
                          $(".appointment-slot-data").html(""), $(".book-appointment-message").css("display", "block");
                          var t = '<div class="gen alert alert-danger">' + e.responseJSON.message + "</div>";
                          $(".book-appointment-message").html(t).delay(5e3).hide("slow")
                      }
                  })
              }));
              var e, t = (new Date).getTimezoneOffset();
              t = 0 === t ? 0 : -t;
              var n = "",
                  a = "#templateAppointmentDate";
              listenChange("#isPatientAccount", (function() {
                  this.checked ? ($(".name-details").addClass("d-none"), $(".registered-patient").removeClass("d-none"), $("#template-medical-email").keyup((function() {
                      $("#patientName").val("");
                      var e = $("#template-medical-email").val();
                      $.ajax({
                          url: route("get-patient-name"),
                          type: "GET",
                          data: {
                              email: e
                          },
                          success: function(e) {
                              e.data && $("#patientName").val(e.data)
                          }
                      })
                  }))) : ($(".name-details").removeClass("d-none"), $(".registered-patient").addClass("d-none"))
              })), $(".no-time-slot").removeClass("d-none"), listenChange(a, (function() {
                  e = $(this).val(), $.ajax({
                      url: route("doctor-session-time"),
                      type: "GET",
                      data: {
                          adminAppointmentDoctorId: $("#appointmentDoctorId").val(),
                          date: e,
                          timezone_offset_minutes: t
                      },
                      success: function(e) {
                          e.success && ($(".appointment-slot-data").html(""), $.each(e.data.slots, (function(t, n) {
                              $(".no-time-slot").addClass("d-none"), null == e.data.bookedSlot ? $(".appointment-slot-data").append('<span class="badge badge-lg slots-item bg-success time-slot" data-id="' + n + '">' + n + "</span>") : -1 !== $.inArray(n, e.data.bookedSlot) ? $(".appointment-slot-data").append('<span class="badge badge-lg slots-item bg-success time-slot bookedSlot" data-id="' + n + '">' + n + "</span>") : $(".appointment-slot-data").append('<span class="badge badge-lg slots-item bg-success time-slot" data-id="' + n + '">' + n + "</span>")
                          })))
                      },
                      error: function(e) {
                          $(".appointment-slot-data").html(""), $(".book-appointment-message").css("display", "block");
                          var t = '<div class="gen alert alert-danger">' + e.responseJSON.message + "</div>";
                          $(".book-appointment-message").html(t).delay(5e3).hide("slow"), $(".no-time-slot").hasClass("d-none") && $(".no-time-slot").removeClass("d-none")
                      }
                  })
              })), listenClick(".time-slot", (function() {
                  $(".time-slot").hasClass("activeSlot") ? ($(".time-slot").removeClass("activeSlot"), $(this).addClass("activeSlot")) : $(this).addClass("activeSlot");
                  var e = $(this).attr("data-id").split("-"),
                      t = e[0],
                      n = e[1];
                  $("#timeSlot").val(""), $("#toTime").val(""), $("#timeSlot").val(t), $("#toTime").val(n)
              }));
              var r = $("#FrontAppointmentServiceId").val();

              function i(e) {
                  $.ajax({
                      type: "POST",
                      url: route("razorpay.failed"),
                      data: {
                          data: e
                      },
                      success: function(e) {
                          e.success && displaySuccessMessage(e.message)
                      },
                      error: function() {}
                  })
              }
              listenChange("#appointmentDoctorId", (function(e) {
                  e.preventDefault(), $("#payableAmountText").addClass("d-none"), $("#chargeId").val(""), $("#payableAmount").val(""), $("#templateAppointmentDate").val(""), $("#addFees").val(""), $(".appointment-slot-data").html(""), $(".no-time-slot").removeClass("d-none"), $(a).removeAttr("disabled"), $.ajax({
                      url: route("get-service"),
                      type: "GET",
                      data: {
                          appointmentDoctorId: $(this).val()
                      },
                      success: function(e) {
                          e.success && ($(a).removeAttr("disabled"), $("#FrontAppointmentServiceId").empty(), $("#FrontAppointmentServiceId").append($('<option value=""></option>').text("Select Service")), $.each(e.data, (function(e, t) {
                              $("#FrontAppointmentServiceId").append($("<option></option>").attr("value", t.id).attr("selected", t.id == r).text(t.name))
                          })), r && $("#FrontAppointmentServiceId").val() && $("#payableAmountText").removeClass("d-none"))
                      }
                  })
              })), listenChange("#FrontAppointmentServiceId", (function() {
                  "" != $(this).val() ? $.ajax({
                      url: route("get-charge"),
                      type: "GET",
                      data: {
                          chargeId: $(this).val()
                      },
                      success: function(e) {
                          e.success && ($("#payableAmountText").removeClass("d-none"), $("#payableAmount").text(currencyIcon + " " + getFormattedPrice(e.data.charges)), n = e.data.charges, e.data.charges)
                      }
                  }) : $("#payableAmountText").addClass("d-none")
              })), listenSubmit("#frontAppointmentBook", (function(e) {
                  e.preventDefault();
                  var t = $("#template-medical-first_name").val().trim(),
                      a = $("#template-medical-last_name").val().trim(),
                      r = $("#template-medical-email").val().trim(),
                      s = $("#appointmentDoctorId").val().trim(),
                      o = $("#FrontAppointmentServiceId").val().trim(),
                      l = $("#templateAppointmentDate").val().trim(),
                      d = $("#paymentMethod").val().trim();
                  if ($(".book-appointment-message").css("display", "block"), !$("#isPatientAccount").is(":checked")) {
                      if ("" == t) return m = '<div class="gen alert alert-danger">First name field is required. </div>', $(window).scrollTop($(".appointment-form").offset().top), $(".book-appointment-message").html(m).delay(5e3).hide("slow"), !1;
                      if ("" == a) return m = '<div class="gen alert alert-danger">Last name field is required. </div>', $(window).scrollTop($(".appointment-form").offset().top), $(".book-appointment-message").html(m).delay(5e3).hide("slow"), !1
                  }
                  if ("" == r) return m = '<div class="gen alert alert-danger">Email field is required. </div>', $(".book-appointment-message").html(m).delay(5e3).hide("slow"), $(window).scrollTop($(".appointment-form").offset().top), !1;
                  if ("" == s) return m = '<div class="gen alert alert-danger">Doctor field is required. </div>', $(".book-appointment-message").html(m).delay(5e3).hide("slow"), $(window).scrollTop($(".appointment-form").offset().top), !1;
                  if ("" == o) return m = '<div class="gen alert alert-danger">Services field is required. </div>', $(".book-appointment-message").html(m).delay(5e3).hide("slow"), $(window).scrollTop($(".appointment-form").offset().top), !1;
                  if ("" == l) return m = '<div class="gen alert alert-danger">Appointment date field is required. </div>', $(".book-appointment-message").html(m).delay(5e3).hide("slow"), $(window).scrollTop($(".appointment-form").offset().top), !1;
                  if ("" == d) return m = '<div class="gen alert alert-danger">Payment Method field is required. </div>', $(".book-appointment-message").html(m).delay(5e3).hide("slow"), $(window).scrollTop($(".appointment-form").offset().top), !1;
                  var c = $(this).find("#saveBtn");
                  setFrontBtnLoader(c);
                  var u = new FormData($(this)[0]);
                  u.append("payable_amount", n);
                  var m = '<div class="alert alert-warning alert-dismissable"> Processing.. </div>';
                  jQuery(this).find(".book-appointment-message").html(m).show("slow"), $.ajax({
                      url: $(this).attr("action"),
                      type: "POST",
                      data: u,
                      processData: !1,
                      contentType: !1,
                      success: function(e) {
                          if (e.success) {
                              var t = e.data.appointmentId;
                              if (m = '<div class="gen alert alert-success">' + e.message + "</div>", $(".book-appointment-message").html(m).delay(5e3).hide("slow"), $(window).scrollTop($(".appointment-form").offset().top), $("#frontAppointmentBook")[0].reset(), e.data.payment_type == manually && Turbo.visit(route("manually-payment", {
                                      appointmentId: t
                                  })), e.data.payment_type == paystack) return location.href = e.data.redirect_url;
                              if (e.data.payment_type == authorizeMethod && window.location.replace(route("authorize.init", {
                                      appointmentId: t
                                  })), e.data.payment_type == paytmMethod && window.location.replace(route("paytm.init", {
                                      appointmentId: t
                                  })), e.data.payment_type == paypal && $.ajax({
                                      type: "GET",
                                      url: route("paypal.init"),
                                      data: {
                                          appointmentId: t
                                      },
                                      success: function(e) {
                                          if (200 == e.status) {
                                              var t = "";
                                              location.href = e.link, $.each(e.result.links, (function(e, n) {
                                                  "approve" == n.rel && (t = n.href)
                                              })), location.href = t
                                          }
                                      },
                                      error: function(e) {},
                                      complete: function() {}
                                  }), e.data.payment_type == razorpayMethod && $.ajax({
                                      type: "POST",
                                      url: route("razorpay.init"),
                                      data: {
                                          _token: csrfToken,
                                          appointmentId: t
                                      },
                                      success: function(e) {
                                          if (e.success) {
                                              var n = e.data,
                                                  a = n.id,
                                                  r = n.amount,
                                                  s = n.name,
                                                  o = n.email,
                                                  l = n.contact;
                                              options.amount = r, options.order_id = a, options.prefill.name = s, options.prefill.email = o, options.prefill.contact = l, options.prefill.appointmentID = t;
                                              var d = new Razorpay(options);
                                              d.open(), d.on("payment.failed", i)
                                          }
                                      },
                                      error: function(e) {},
                                      complete: function() {}
                                  }), e.data.payment_type == stripeMethod) {
                                  var n = e.data[0].sessionId;
                                  stripe.redirectToCheckout({
                                      sessionId: n
                                  }).then((function(e) {
                                      manageAjaxErrors(e)
                                  }))
                              }
                              e.data === manually && setTimeout((function() {
                                  location.reload()
                              }), 1200)
                          }
                      },
                      error: function(e) {
                          $(".book-appointment-message").css("display", "block"), m = '<div class="gen alert alert-danger">' + e.responseJSON.message + "</div>", $(window).scrollTop($(".appointment-form").offset().top), $(".book-appointment-message").html(m).delay(5e3).hide("slow")
                      },
                      complete: function() {
                          setFrontBtnLoader(c)
                      }
                  })
              })), listenClick(".show-more-btn", (function() {
                  $(".question").hasClass("d-none") ? ($(".question").removeClass("d-none"), $(".show-more-btn").html("show less")) : ($(".show-content").addClass("d-none"), $(".show-more-btn").html("show more"))
              })), window.setFrontBtnLoader = function(e) {
                  if (e.attr("data-old-text")) return e.html(e.attr("data-old-text")).prop("disabled", !1), void e.removeAttr("data-old-text");
                  e.attr("data-old-text", e.text()), e.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>').prop("disabled", !0)
              }
          },
          6531: () => {
              document.addEventListener("turbo:load", (function() {
                  if ($("#cmsShortDescription").on("keyup", (function() {
                          $("#cmsShortDescription").attr("maxlength", 800)
                      })), $("#cmsShortDescription").attr("maxlength", 800), !$("#cmsTermConditionId").length) return;
                  var e = new Quill("#cmsTermConditionId", {
                      modules: {
                          toolbar: [
                              [{
                                  header: [1, 2, !1]
                              }],
                              ["bold", "italic", "underline"],
                              ["image", "code-block"]
                          ]
                      },
                      placeholder: Lang.get("messages.cms.terms_conditions"),
                      theme: "snow"
                  });
                  if (e.on("text-change", (function(t, n, a) {
                          0 === e.getText().trim().length && e.setContents([{
                              insert: ""
                          }])
                      })), !$("#cmsPrivacyPolicyId").length) return;
                  var t = new Quill("#cmsPrivacyPolicyId", {
                      modules: {
                          toolbar: [
                              [{
                                  header: [1, 2, !1]
                              }],
                              ["bold", "italic", "underline"],
                              ["image", "code-block"]
                          ]
                      },
                      placeholder: Lang.get("messages.cms.privacy_policy"),
                      theme: "snow"
                  });
                  t.on("text-change", (function(e, n, a) {
                      0 === t.getText().trim().length && t.setContents([{
                          insert: ""
                      }])
                  }));
                  var n = document.createElement("textarea");
                  n.innerHTML = $("#cmsTermConditionData").val(), e.root.innerHTML = n.value, n.innerHTML = $("#cmsPrivacyPolicyData").val(), t.root.innerHTML = n.value, listenSubmit("#addCMSForm", (function() {
                      var n = "" === $("#aboutTitleId").val().trim().replace(/ \r\n\t/g, ""),
                          a = "" === $("#cmsShortDescription").val().trim().replace(/ \r\n\t/g, "");
                      if (n) return displayErrorMessage("About Title field is not contain only white space"), !1;
                      if (a) return displayErrorMessage("About Short Description field is not contain only white space"), !1;
                      if ("" === $("#aboutExperience").val()) return displayErrorMessage("About Experience field is required."), !1;
                      var r = document.createElement("textarea"),
                          i = e.root.innerHTML;
                      r.innerHTML = i;
                      var s = t.root.innerHTML;
                      return 0 === e.getText().trim().length ? (displayErrorMessage("The Terms & Conditions is required."), !1) : 0 === t.getText().trim().length ? (displayErrorMessage("The Privacy Policy is required."), !1) : ($("#termData").val(JSON.stringify(i)), void $("#privacyData").val(JSON.stringify(s)))
                  }))
              }))
          },
          8606: () => {
              listenClick("#enquiryResetFilter", (function() {
                  var e = $("#allEnquiry").val();
                  $("#enquiriesStatus").val(e).trigger("change"), hideDropdownManually($("#enquiryFilterBtn"), $(".dropdown-menu"))
              })), listenChange("#enquiriesStatus", (function() {
                  window.livewire.emit("changeStatusFilter", $(this).val())
              })), listenClick(".enquiry-delete-btn", (function() {
                  var e = $(this).attr("data-id");
                  deleteItem(route("enquiries.destroy", e), Lang.get("messages.web.enquiry"))
              }))
          },
          4858: () => {
              listenClick(".faq-delete-btn", (function(e) {
                  var t = $(e.currentTarget).data("id");
                  deleteItem(route("faqs.destroy", t), Lang.get("messages.faqs"))
              }))
          },
          6736: () => {
              document.addEventListener("turbo:load", (function() {
                  var e = "#frontAppointmentDate";
                  if (!$(e).length) return;
                  $(e).datepicker({
                      format: "yyyy-mm-dd",
                      startDate: new Date,
                      todayHighlight: !0
                  })
              }))
          },
          9491: () => {
              document.addEventListener("turbo:load", (function() {
                  if (!$("#shortDescription").length) return;
                  $("#shortDescription").on("keyup", (function() {
                      $("#shortDescription").attr("maxlength", 111)
                  }))
              }))
          },
          7372: () => {
              listenClick(".front-testimonial-delete-btn", (function(e) {
                  var t = $(e.currentTarget).data("id");
                  deleteItem(route("front-patient-testimonials.destroy", t), Lang.get("messages.front_patient_testimonials"))
              }))
          },
          1769: () => {},
          4469: () => {
              document.addEventListener("turbo:load", (function() {
                  if (!$("#shortDescription").length) return;
                  if (listenKeyup("#shortDescription", (function() {
                          $("#sliderShortDescription").attr("maxlength", 55)
                      })), !$("#sliderShortDescription").length) return;
                  $("#sliderShortDescription").attr("maxlength", 55)
              }))
          },
          2363: () => {},
          6345: () => {
              listenSubmit("#subscribeForm", (function(e) {
                  e.preventDefault(), $.ajax({
                      url: route("subscribe.store"),
                      type: "POST",
                      data: $(this).serialize(),
                      success: function(e) {
                          e.success && ($(".subscribeForm-message").append('<div class="gen alert alert-success">' + e.message + "</div>").delay(5e3), setTimeout((function() {
                              $(".subscribeForm-message").empty(), $("#subscribeForm")[0].reset()
                          }), 3e3))
                      },
                      error: function(e) {
                          $(".subscribeForm-message").append('<div class="err alert alert-danger">' + e.responseJSON.message + "</div>").delay(5e3), setTimeout((function() {
                              $(".subscribeForm-message").empty(), $("#subscribeForm")[0].reset()
                          }), 3e3)
                      },
                      complete: function() {}
                  })
              }))
          },
          6219: () => {
              listenClick(".subscriber-delete-btn", (function() {
                  var e = $(this).attr("data-id");
                  deleteItem(route("subscribers.destroy", e), Lang.get("messages.subscribers"))
              }))
          },
          3183: () => {
              listenClick("#syncGoogleCalendar", (function() {
                  var e = $(this);
                  setAdminBtnLoader(e), $.ajax({
                      url: route("syncGoogleCalendarList"),
                      type: "GET",
                      success: function(e) {
                          e.success && (displaySuccessMessage(e.message), setTimeout((function() {
                              location.reload()
                          }), 1200))
                      },
                      complete: function() {
                          setAdminBtnLoader(e)
                      }
                  })
              })), listenSubmit("#googleCalendarForm", (function(e) {
                  if (e.preventDefault(), $(".google-calendar").is(":checked")) {
                      var t = "";
                      isEmpty($("#googleCalendarDoctorRole").val()) ? isEmpty($("#googleCalendarPatientRole").val()) || (t = route("patients.appointmentGoogleCalendar.store")) : t = route("doctors.appointmentGoogleCalendar.store"), $.ajax({
                          url: t,
                          type: "POST",
                          data: $(this).serialize(),
                          success: function(e) {
                              e.success && (displaySuccessMessage(e.message), setTimeout((function() {
                                  location.reload()
                              }), 1200))
                          },
                          error: function(e) {
                              displayErrorMessage(e.responseJSON.message)
                          }
                      })
                  } else displayErrorMessage("Please select a calendar.")
              }))
          },
          5947: () => {
              document.addEventListener("turbo:load", (function() {
                  if (!$("#consultationDate").length) return;
                  var e = $(".currentLanguage").val();
                  if ($("#consultationDate").flatpickr({
                          locale: e,
                          enableTime: !0,
                          minDate: new Date,
                          dateFormat: "Y-m-d H:i"
                      }), !$(".edit-consultation-date").length) return;
                  $(".edit-consultation-date").flatpickr({
                      locale: e,
                      enableTime: !0,
                      minDate: new Date,
                      dateFormat: "Y-m-d H:i"
                  })
              }));
              listenClick("#addLiveConsultationBtn", (function() {
                  resetModalForm("#addNewForm"), $("#addDoctorID").trigger("change");
                  var e = $(".currentLanguage").val();
                  $("#patientName").trigger("change"), $("#consultationDate").flatpickr({
                      locale: e,
                      enableTime: !0,
                      minDate: new Date,
                      dateFormat: "Y-m-d H:i",
                      disableMobile: "true"
                  }), $("#addModal").modal("show").appendTo("body")
              })), listenSubmit("#addNewForm", (function(e) {
                  e.preventDefault();
                  var t = jQuery(this).find("#btnSave");
                  t.button("loading"), setAdminBtnLoader(t), $.ajax({
                      url: route("doctors.live-consultations.store"),
                      type: "POST",
                      data: $(this).serialize(),
                      success: function(e) {
                          e.success && (displaySuccessMessage(e.message), $("#addModal").modal("hide"), livewire.emit("refresh"), setTimeout((function() {
                              t.button("reset")
                          }), 2500))
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message), setTimeout((function() {
                              t.button("reset")
                          }), 2e3)
                      },
                      complete: function() {
                          setAdminBtnLoader(t)
                      }
                  })
              })), listenClick("#liveConsultationResetFilter", (function() {
                  $("#statusArr").val(3).trigger("change")
              })), listenChange("#statusArr", (function() {
                  window.livewire.emit("changeStatusFilter", $(this).val())
              })), listenSubmit("#editForm", (function(e) {
                  e.preventDefault();
                  var t = jQuery(this).find("#btnEditSave");
                  t.button("loading"), setAdminBtnLoader(t);
                  var n = $("#liveConsultationId").val();
                  $.ajax({
                      url: route("doctors.live-consultations.destroy", n),
                      type: "PUT",
                      data: $(this).serialize(),
                      success: function(e) {
                          e.success && (displaySuccessMessage(e.message), $("#editModal").modal("hide"), livewire.emit("refresh"))
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      },
                      complete: function() {
                          setAdminBtnLoader(t), t.button("reset")
                      }
                  })
              })), listenChange(".consultation-change-status", (function(e) {
                  e.preventDefault();
                  var t = $(this).val();
                  $.ajax({
                      url: route("doctors.live.consultation.change.status"),
                      type: "POST",
                      data: {
                          statusId: t,
                          id: $(this).data("id")
                      },
                      success: function(e) {
                          e.success && (displaySuccessMessage(e.message), livewire.emit("refresh"))
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), listenClick(".start-btn", (function(e) {
                  var t = $(e.currentTarget).data("id");
                  startRenderData(t)
              })), listenClick(".live-consultation-edit-btn", (function(e) {
                  var t = $(e.currentTarget).data("id");
                  editRenderData(t)
              })), window.editRenderData = function(e) {
                  $.ajax({
                      url: route("doctors.live-consultations.edit", e),
                      type: "GET",
                      success: function(e) {
                          if (e.success) {
                              var t = e.data;
                              $("#liveConsultationId").val(t.id), $(".edit-consultation-title").val(t.consultation_title), $(".edit-consultation-date").val(moment(t.consultation_date).format("YYYY-MM-DD H:mm")), $(".edit-consultation-duration-minutes").val(t.consultation_duration_minutes), $(".edit-patient-name").val(t.patient_id).trigger("change"), $(".edit-doctor-name").val(t.doctor_id).trigger("change"), $(".host-enable,.host-disabled").prop("checked", !1), t.host_video, $('input[name="host_video"][value='.concat(t.host_video, "]")).prop("checked", !0), $(".client-enable,.client-disabled").prop("checked", !1), t.participant_video, $('input[name="participant_video"][value='.concat(t.participant_video, "]")).prop("checked", !0), $(".edit-consultation-type").val(t.type).trigger("change"), $(".edit-consultation-type-number").val(t.type_number).trigger("change"), $(".edit-description").val(t.description), $("#editModal").appendTo("body").modal("show")
                          }
                      },
                      error: function(e) {
                          manageAjaxErrors(e)
                      }
                  })
              }, window.startRenderData = function(e) {
                  $.ajax({
                      url: $("#doctorRole").val() ? route("doctors.live.consultation.get.live.status", e) : route("patients.live.consultation.get.live.status", e),
                      type: "GET",
                      success: function(e) {
                          if (e.success) {
                              var t = e.data;
                              $("#startLiveConsultationId").val(t.liveConsultation.id), $(".start-modal-title").text(t.liveConsultation.consultation_title), $(".host-name").text(t.liveConsultation.user.full_name), $(".date").text(moment(t.liveConsultation.consultation_date).format("LT") + ", " + moment(t.liveConsultation.consultation_date).format("Do MMM, Y")), $(".minutes").text(t.liveConsultation.consultation_duration_minutes), $("#startModal").find(".status").append("started" === t.zoomLiveData.data.status ? $(".status").text("Started") : $(".status").text("Awaited")), $(".start").attr("href", $("#patientRole").val() ? t.liveConsultation.meta.join_url : "started" === t.zoomLiveData.data.status ? $(".start").addClass("disabled") : t.liveConsultation.meta.start_url), $("#startModal").appendTo("body").modal("show")
                          }
                      },
                      error: function(e) {
                          manageAjaxErrors(e)
                      }
                  })
              }, listenClick(".live-consultation-delete-btn", (function(e) {
                  var t = $(e.currentTarget).data("id");
                  deleteItem(route("doctors.live-consultations.destroy", t), Lang.get("messages.live_consultations"))
              })), listenClick(".consultation-show-data", (function(e) {
                  var t = $(e.currentTarget).data("id");
                  $.ajax({
                      url: $("#doctorRole").val() ? route("doctors.live-consultations.show", t) : route("patients.live-consultations.show", t),
                      type: "GET",
                      success: function(e) {
                          if (e.success) {
                              var t = e.data.liveConsultation,
                                  n = $("#showModal");
                              $("#startLiveConsultationId").val(t.id), $("#consultationTitle").text(t.consultation_title), $("#consultationDates").text(moment(t.consultation_date).format("LT") + ", " + moment(t.consultation_date).format("Do MMM, Y")), $("#consultationDurationMinutes").text(t.consultation_duration_minutes), $("#consultationPatient").text(t.patient.user.full_name), $("#consultationDoctor").text(t.doctor.user.full_name), 0 === t.host_video ? $("#consultationHostVideo").text("Disable") : $("#consultationHostVideo").text("Enable"), 0 === t.participant_video ? $("#consultationParticipantVideo").text("Disable") : $("#consultationParticipantVideo").text("Enable"), isEmpty(t.description) ? $("#consultationDescription").text("N/A") : $("#consultationDescription").text(t.description), n.modal("show").appendTo("body")
                          }
                      },
                      error: function(e) {
                          manageAjaxErrors(e)
                      }
                  })
              })), listenClick("#doctorLiveConsultantResetFilter", (function() {
                  $("#doctorLiveConsultantStatus").val(3).trigger("change"), hideDropdownManually($("#doctorLiveConsultantFilterBtn"), $(".dropdown-menu"))
              }))
          },
          5752: () => {},
          4016: (e, t, n) => {
              "use strict";
              n(6208);
              document.addEventListener("turbo:load", (function() {
                  (function() {
                      var e = ".patient-dob",
                          t = $(".currentLanguage").val();
                      if (!$(e).length) return;
                      $(e).flatpickr({
                          locale: t,
                          maxDate: new Date,
                          disableMobile: !0
                      })
                  })(),
                  function() {
                      if (!$("#editPatientCountryId").length) return;
                      $("#patientCountryId").val($("#editPatientCountryId").val()).trigger("change"), setTimeout((function() {
                          $("#patientStateId").val($("#editPatientStateId").val()).trigger("change")
                      }), 400), setTimeout((function() {
                          $("#patientCityId").val($("#editPatientCityId").val()).trigger("change")
                      }), 700)
                  }()
              })), listenChange("input[type=radio][name=gender]", (function() {
                  var e = $("#profilePicture").val();
                  isEmpty(e) && (1 == this.value ? $(".image-input-wrapper").attr("style", "background-image:url(" + manAvatar + ")") : 2 == this.value && $(".image-input-wrapper").attr("style", "background-image:url(" + womanAvatar + ")"))
              })), listenChange("#patientCountryId", (function() {
                  $("#patientStateId").empty(), $("#patientCityId").empty(), $.ajax({
                      url: route("get-state"),
                      type: "get",
                      dataType: "json",
                      data: {
                          data: $(this).val()
                      },
                      success: function(e) {
                          $("#patientStateId").empty(), $("#patientCityId").empty(), $("#patientStateId").append($('<option value=""></option>').text("Select State")), $("#patientCityId").append($('<option value=""></option>').text("Select City")), $.each(e.data, (function(e, t) {
                              $("#patientStateId").append($("<option></option>").attr("value", e).text(t))
                          }))
                      }
                  })
              })), listenChange("#patientStateId", (function() {
                  $("#patientCityId").empty(), $.ajax({
                      url: route("get-city"),
                      type: "get",
                      dataType: "json",
                      data: {
                          state: $(this).val()
                      },
                      success: function(e) {
                          $("#patientCityId").empty(), $("#patientCityId").append($('<option value=""></option>').text("Select City")), $.each(e.data, (function(e, t) {
                              $("#patientCityId").append($("<option></option>").attr("value", e).text(t))
                          })), $("#patientIsEdit").val() && $("#editPatientCityId").val() && $("#patientCityId").val($("#editPatientCityId").val()).trigger("change")
                      }
                  })
              })), listenSubmit("#createPatientForm", (function() {
                  if ("" !== $("#error-msg").text()) return $("#phoneNumber").focus(), displayErrorMessage("Contact number is " + $("#error-msg").text()), !1
              })), listenSubmit("#editPatientForm", (function() {
                  if ("" !== $("#error-msg").text()) return $("#phoneNumber").focus(), displayErrorMessage("Contact number is " + $("#error-msg").text()), !1
              })), listenClick(".removeAvatarIcon", (function() {
                  var e = $("#patientBackgroundImg").val();
                  $("#bgImage").css("background-image", ""), $("#bgImage").css("background-image", "url(" + e + ")"), $("#removeAvatar").addClass("hide"), $("#tooltip287851").addClass("hide")
              }))
          },
          1878: () => {
              function e(t) {
                  return e = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function(e) {
                      return typeof e
                  } : function(e) {
                      return e && "function" == typeof Symbol && e.constructor === Symbol && e !== Symbol.prototype ? "symbol" : typeof e
                  }, e(t)
              }

              function t(t, n, a) {
                  var r;
                  return r = function(t, n) {
                      if ("object" != e(t) || !t) return t;
                      var a = t[Symbol.toPrimitive];
                      if (void 0 !== a) {
                          var r = a.call(t, n || "default");
                          if ("object" != e(r)) return r;
                          throw new TypeError("@@toPrimitive must return a primitive value.")
                      }
                      return ("string" === n ? String : Number)(t)
                  }(n, "string"), (n = "symbol" == e(r) ? r : r + "") in t ? Object.defineProperty(t, n, {
                      value: a,
                      enumerable: !0,
                      configurable: !0,
                      writable: !0
                  }) : t[n] = a, t
              }
              document.addEventListener("turbo:load", (function() {
                  if (!$("#patientShowPageAppointmentDate").length) return;
                  var e = moment().startOf("week"),
                      n = moment().endOf("week");

                  function a(e, t) {
                      $("#patientShowPageAppointmentDate").val(e.format("YYYY-MM-DD") + " - " + t.format("YYYY-MM-DD"))
                  }
                  $("#patientShowPageAppointmentDate").daterangepicker({
                      startDate: e,
                      endDate: n,
                      opens: "left",
                      showDropdowns: !0,
                      locale: {
                          customRangeLabel: Lang.get("messages.common.custom"),
                          applyLabel: Lang.get("messages.common.apply"),
                          cancelLabel: Lang.get("messages.common.cancel"),
                          fromLabel: Lang.get("messages.common.from"),
                          toLabel: Lang.get("messages.common.to"),
                          monthNames: [Lang.get("messages.months.jan"), Lang.get("messages.months.feb"), Lang.get("messages.months.mar"), Lang.get("messages.months.apr"), Lang.get("messages.months.may"), Lang.get("messages.months.jun"), Lang.get("messages.months.jul"), Lang.get("messages.months.aug"), Lang.get("messages.months.sep"), Lang.get("messages.months.oct"), Lang.get("messages.months.nov"), Lang.get("messages.months.dec")],
                          daysOfWeek: [Lang.get("messages.weekdays.sun"), Lang.get("messages.weekdays.mon"), Lang.get("messages.weekdays.tue"), Lang.get("messages.weekdays.wed"), Lang.get("messages.weekdays.thu"), Lang.get("messages.weekdays.fri"), Lang.get("messages.weekdays.sat")]
                      },
                      ranges: t(t(t(t(t(t({}, Lang.get("messages.datepicker.today"), [moment(), moment()]), Lang.get("messages.datepicker.yesterday"), [moment().subtract(1, "days"), moment().subtract(1, "days")]), Lang.get("messages.datepicker.this_week"), [moment().startOf("week"), moment().endOf("week")]), Lang.get("messages.datepicker.last_30_days"), [moment().subtract(29, "days"), moment()]), Lang.get("messages.datepicker.this_month"), [moment().startOf("month"), moment().endOf("month")]), Lang.get("messages.datepicker.last_month"), [moment().subtract(1, "month").startOf("month"), moment().subtract(1, "month").endOf("month")])
                  }, a), a(e, n)
              }));
              $("#patientShowPageAppointmentDate");
              listenClick(".patient-show-apptment-delete-btn", (function(e) {
                  var t = $(e.currentTarget).data("id"),
                      n = isEmpty($("#patientRolePatientDetail").val()) ? route("appointments.destroy", t) : route("patients.appointments.destroy", t);
                  deleteItem(n, "Appointment")
              })), listenChange(".patient-show-apptment-status-change", (function() {
                  var e = $(this).val(),
                      t = $(this).data("id"),
                      n = $(this);
                  $.ajax({
                      url: route("change-status", t),
                      type: "POST",
                      data: {
                          appointmentId: t,
                          appointmentStatus: e
                      },
                      success: function(e) {
                          $(n).children("option.booked").addClass("hide"), livewire.emit("refresh"), displaySuccessMessage(e.message)
                      }
                  })
              })), listenClick("#patientAppointmentResetFilter", (function() {
                  $("#patientShowPageAppointmentStatus").val(1).trigger("change"), $("#patientShowPageAppointmentDate").val(moment().startOf("week").format("MM/DD/YYYY") + " - " + moment().endOf("week").format("MM/DD/YYYY")).trigger("change")
              })), listenChange("#patientShowPageAppointmentDate", (function() {
                  window.livewire.emit("changeDateFilter", $(this).val())
              })), listenChange("#patientShowPageAppointmentStatus", (function() {
                  window.livewire.emit("changeDateFilter", $("#patientShowPageAppointmentDate").val()), window.livewire.emit("changeStatusFilter", $(this).val())
              })), document.addEventListener("livewire:load", (function() {
                  window.livewire.hook("message.processed", (function() {
                      $("#patientShowPageAppointmentStatus").length && $("#patientShowPageAppointmentStatus").select2(), $(".patient-show-apptment-status-change").length && $(".patient-show-apptment-status-change").select2()
                  }))
              }))
          },
          7192: () => {
              document.addEventListener("turbo:load", (function() {
                  if (!e.length) return;
                  var t = moment().startOf("week"),
                      n = moment().endOf("week");

                  function a(t, n) {
                      e.html(t.format("YYYY-MM-DD") + " - " + n.format("YYYY-MM-DD"))
                  }
                  e.daterangepicker({
                      startDate: t,
                      endDate: n,
                      ranges: {
                          Today: [moment(), moment()],
                          Yesterday: [moment().subtract(1, "days"), moment().subtract(1, "days")],
                          "This Week": [moment().startOf("week"), moment().endOf("week")],
                          "Last 30 Days": [moment().subtract(29, "days"), moment()],
                          "This Month": [moment().startOf("month"), moment().endOf("month")],
                          "Last Month": [moment().subtract(1, "month").startOf("month"), moment().subtract(1, "month").endOf("month")]
                      }
                  }, a), a(t, n)
              }));
              var e = $("#doctorAppointmentDateFilter");
              listenClick(".doctor-panel-delete-btn", (function(e) {
                  var t = $(e.currentTarget).data("id");
                  deleteItem(route("patients.appointments.destroy", t), "Appointment")
              })), listenChange(".doctor-panel-status-change", (function() {
                  var e = $(this).val(),
                      t = $(this).data("id"),
                      n = $(this);
                  $.ajax({
                      url: route("doctors.change-status", t),
                      type: "POST",
                      data: {
                          appointmentId: t,
                          appointmentStatus: e
                      },
                      success: function(e) {
                          $(n).children("option.booked").addClass("hide"), livewire.emit("refresh"), displaySuccessMessage(e.message)
                      }
                  })
              })), listenClick("#doctorPanelResetFilter", (function() {
                  $("#appointmentStatus").val(book).trigger("change"), $("#doctorAppointmentDateFilter").val(moment().format("MM/DD/YYYY") + " - " + moment().format("MM/DD/YYYY")).trigger("change")
              }))
          },
          5957: () => {
              listenClick(".patient-delete-btn", (function() {
                  var e = $(this).attr("data-id");
                  deleteItem(route("patients.destroy", e), Lang.get("messages.appointment.patient"))
              })), listenChange(".patient-email-verified", (function(e) {
                  var t = $(e.currentTarget).data("id"),
                      n = $(this).is(":checked") ? 1 : 0;
                  $.ajax({
                      type: "POST",
                      url: route("emailVerified"),
                      data: {
                          id: t,
                          value: n
                      },
                      success: function(e) {
                          livewire.emit("refresh"), displaySuccessMessage(e.message)
                      }
                  })
              })), listenClick(".patient-email-verification", (function(e) {
                  var t = $(e.currentTarget).data("id");
                  $.ajax({
                      type: "POST",
                      url: route("resend.email.verification", t),
                      success: function(e) {
                          displaySuccessMessage(e.message), setTimeout((function() {
                              Turbo.visit(window.location.href)
                          }), 5e3)
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              }))
          },
          2661: () => {
              listenSubmit("#profileForm", (function() {
                  if ("" !== $("#error-msg").text()) return $("#phoneNumber").focus(), displayErrorMessage("Contact number is " + $("#error-msg").text()), !1
              })), listenClick(".removeAvatarIcon", (function() {
                  $("#bgImage").css("background-image", ""), $("#bgImage").css("background-image", "url(" + backgroundImg + ")"), $("#removeAvatar").addClass("hide"), $("#tooltip287851").addClass("hide")
              }))
          },
          270: () => {
              listenChange("input[type=radio][name=gender]", (function() {
                  var e = $("#profilePicture").val();
                  isEmpty(e) && (1 == this.value ? $(".image-input-wrapper").attr("style", "background-image:url(" + manAvatar + ")") : 2 == this.value && $(".image-input-wrapper").attr("style", "background-image:url(" + womanAvatar + ")"))
              })), listenSubmit("#createQuestionForm", (function() {
                  if ("" !== $("#error-msg").text()) return $("#phoneNumber").focus(), displayErrorMessage("Contact number is " + $("#error-msg").text()), !1
              })), listenSubmit("#editQuestionForm", (function() {
                  if ("" !== $("#error-msg").text()) return $("#phoneNumber").focus(), displayErrorMessage("Contact number is " + $("#error-msg").text()), !1
              })), listenClick(".removeAvatarIcon", (function() {
                  $("#bgImage").css("background-image", ""), $("#bgImage").css("background-image", "url(" + backgroundImg + ")"), $("#removeAvatar").addClass("hide"), $("#tooltip287851").addClass("hide")
              }))
          },
          1437: () => {
              listenChange(".question-email-verified", (function(e) {
                  var t = $(e.currentTarget).data("id"),
                      n = $(this).is(":checked") ? 1 : 0;
                  $.ajax({
                      type: "POST",
                      url: route("emailVerified"),
                      data: {
                          id: t,
                          value: n
                      },
                      success: function(e) {
                          livewire.emit("refresh"), displaySuccessMessage(e.message)
                      }
                  })
              })), listenClick(".question-email-verification", (function(e) {
                  var t = $(e.currentTarget).data("id");
                  $.ajax({
                      type: "POST",
                      url: route("resend.email.verification", t),
                      success: function(e) {
                          livewire.emit("refresh"), displaySuccessMessage(e.message)
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              }))
          },
          3612: () => {
              document.addEventListener("turbo:load", (function() {
                  var e = $(".fill-ratings span").width();
                  $(".star-ratings").width(e)
              })), listenClick(".addReviewBtn", (function() {
                  var e = $(this).data("id");
                  $("#reviewDoctorId").val(e)
              })), listenSubmit("#addReviewForm", (function(e) {
                  e.preventDefault(), $.ajax({
                      url: route("patients.reviews.store"),
                      type: "POST",
                      data: $(this).serialize(),
                      success: function(e) {
                          e.success && (displaySuccessMessage(e.message), $("#addReviewModal").modal("hide"), setTimeout((function() {
                              location.reload()
                          }), 1200))
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), listenClick(".editReviewBtn", (function() {
                  var e = $(this).data("id");
                  $.ajax({
                      url: route("patients.reviews.edit", e),
                      type: "GET",
                      success: function(e) {
                          $("#editReviewModal").modal("show").appendTo("body"), $("#editDoctorId").val(e.data.doctor_id), $("#editReviewId").val(e.data.id), $("#editReview").val(e.data.review), $("#editRating-" + e.data.rating).attr("checked", !0)
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), listenSubmit("#editReviewForm", (function(e) {
                  e.preventDefault();
                  var t = $("#editReviewId").val();
                  $.ajax({
                      url: route("patients.reviews.update", t),
                      type: "PUT",
                      data: $(this).serialize(),
                      success: function(e) {
                          displaySuccessMessage(e.message), $("#editReviewModal").modal("hide"), setTimeout((function() {
                              location.reload()
                          }), 1200)
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), listenClick(".addReviewBtn", (function() {
                  $("#addReviewModal").modal("show").appendTo("body")
              })), listen("hidden.bs.modal", "#addReviewModal", (function() {
                  $("#reviewDoctorId").val(""), resetModalForm("#addReviewForm")
              })), listen("hidden.bs.modal", "#editReviewModal", (function() {
                  $("#editDoctorId").val(""), resetModalForm("#editReviewForm")
              }))
          },
          8805: () => {
              document.addEventListener("turbo:load", (function() {
                  var e = parseInt($("#totalPermissions").val() - 1),
                      t = $(".permission:checked").length;
                  1 == $("#roleIsEdit").val() && (t === e ? $("#checkAllPermission").prop("checked", !0) : $("#checkAllPermission").prop("checked", !1))
              })), listenClick("#checkAllPermission", (function() {
                  $("#checkAllPermission").is(":checked") ? $(".permission").each((function() {
                      $(this).prop("checked", !0)
                  })) : $(".permission").each((function() {
                      $(this).prop("checked", !1)
                  }))
              })), listenClick(".permission", (function() {
                  $(".permission:checked").length === parseInt($("#totalPermissions").val() - 1) ? $("#checkAllPermission").prop("checked", !0) : $("#checkAllPermission").prop("checked", !1)
              }))
          },
          3943: () => {
              listenClick(".role-delete-btn", (function(e) {
                  var t = $(e.currentTarget).data("id");
                  deleteItem(route("roles.destroy", t), Lang.get("messages.role.role"))
              }))
          },
          6217: () => {
              listenClick("#createServiceCategory", (function() {
                  $("#createServiceCategoryPageModal").modal("show").appendTo("body")
              })), listen("hidden.bs.modal", "#createServiceCategoryPageModal", (function() {
                  resetModalForm("#createServiceCategoryForm", "#createServiceCategoryValidationErrorsBox")
              })), listen("hidden.bs.modal", "#editServiceCategoryModal", (function() {
                  resetModalForm("#editServiceCategoryForm", "#editServiceCategoryValidationErrorsBox")
              })), listenClick(".service-category-edit-btn", (function(e) {
                  var t, n = $(e.currentTarget).data("id");
                  t = n, $.ajax({
                      url: route("service-categories.edit", t),
                      type: "GET",
                      success: function(e) {
                          $("#serviceCategoryID").val(e.data.id), $("#editServiceCategoryName").val(e.data.name), $("#editServiceCategoryModal").modal("show")
                      }
                  })
              })), listenSubmit("#createServiceCategoryForm", (function(e) {
                  e.preventDefault(), $.ajax({
                      url: route("service-categories.store"),
                      type: "POST",
                      data: $(this).serialize(),
                      success: function(e) {
                          e.success && (displaySuccessMessage(e.message), livewire.emit("refresh"), $("#createServiceCategoryPageModal").modal("hide"))
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), listenSubmit("#editServiceCategoryForm", (function(e) {
                  e.preventDefault();
                  var t = $("#serviceCategoryID").val();
                  $.ajax({
                      url: route("service-categories.update", t),
                      type: "PUT",
                      data: $(this).serialize(),
                      success: function(e) {
                          $("#editServiceCategoryModal").modal("hide"), displaySuccessMessage(e.message), livewire.emit("refresh")
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), listenClick(".service-category-delete-btn", (function(e) {
                  var t = $(e.currentTarget).data("id");
                  deleteItem(route("service-categories.destroy", t), Lang.get("messages.service_category.service_category"))
              }))
          },
          9454: () => {
              document.addEventListener("turbo:load", (function() {
                  if (!$(".price-input").length) return;
                  var e = $(".price-input").val();
                  if ("" === e) $(".price-input").val("");
                  else {
                      if (/[0-9]+(,[0-9]+)*$/.test(e)) return $(".price-input").val(getFormattedPrice(e)), !0;
                      $(".price-input").val(e.replace(/[^0-9 \,]/, ""))
                  }
              })), listenClick("#createServiceCategory", (function() {
                  $("#serviceCreateServiceCategoryModal").modal("show").appendTo("body")
              })), listenSubmit("#serviceCreateServiceCategoryForm", (function(e) {
                  e.preventDefault(), $.ajax({
                      url: route("service-categories.store"),
                      type: "POST",
                      data: $(this).serialize(),
                      success: function(e) {
                          if (e.success) {
                              displaySuccessMessage(e.message), $("#serviceCreateServiceCategoryModal").modal("hide");
                              var t = {
                                      id: e.data.id,
                                      name: e.data.name
                                  },
                                  n = new Option(t.name, t.id, !1, !0);
                              $("#serviceCategory").append(n).trigger("change")
                          }
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      },
                      complete: function() {
                          processingBtn("#serviceCreateServiceCategoryForm", "#btnSave")
                      }
                  })
              })), listen("hidden.bs.modal", "#serviceCreateServiceCategoryModal", (function() {
                  resetModalForm("#serviceCreateServiceCategoryForm", "#createServiceCategoryValidationErrorsBox")
              }))
          },
          6265: () => {
              listenClick("#serviceResetFilter", (function() {
                  $("#servicesStatus").val($("#allServices").val()).trigger("change")
              })), listenChange("#servicesStatus", (function() {
                  window.livewire.emit("changeStatusFilter", $(this).val())
              })), listenClick(".service-delete-btn", (function(e) {
                  var t = $(e.currentTarget).data("id");
                  deleteItem(route("services.destroy", t), Lang.get("messages.common.service"))
              })), listenClick(".service-statusbar", (function(e) {
                  var t = $(e.currentTarget).data("id");
                  $.ajax({
                      type: "PUT",
                      url: route("ethnicity.status"),
                      data: {
                          id: t
                      },
                      success: function(e) {
                          displaySuccessMessage(e.message)
                      }
                  })
              }))
          },
          6123: () => {
              document.addEventListener("turbo:load", (function() {
                  var t = $("#settingCountryId").val(),
                      n = $("#settingStateId").val(),
                      a = $("#settingCityId").val();
                  "" != t && ($("#settingCountryId").val(t).trigger("change"), setTimeout((function() {
                      $("#settingStateId").val(n).trigger("change")
                  }), 800), setTimeout((function() {
                      $("#settingCityId").val(a).trigger("change")
                  }), 400), e = !0);
                  if (!$("#generalSettingForm").length) return;
                  document.getElementById("generalSettingForm"), document.getElementById("phoneNumber").value, document.getElementById("prefix_code").value;
                  var r = document.querySelector("#defaultCountryData"),
                      i = window.intlTelInput(r, {
                          initialCountry: defaultCountryCodeValue,
                          separateDialCode: !0,
                          geoIpLookup: function(e, t) {
                              $.get("https://ipinfo.io", (function() {}), "jsonp").always((function(t) {
                                  var n = t && t.country ? t.country : "";
                                  e(n)
                              }))
                          },
                          utilsScript: "../../public/assets/js/inttel/js/utils.min.js"
                      }),
                      s = i.selectedCountryData.name + " +" + i.selectedCountryData.dialCode;
                  $("#defaultCountryData").val(s)
              }));
              var e = !1;
              listenKeyup("#defaultCountryData", (function() {
                  var e = $(this).val().slice(0, -1) + "";
                  return $(this).val(e)
              })), listenClick(".iti__standard", (function() {
                  var e = $(this).parent().parent().parent().next();
                  $(this).attr("data-country-code"), e.has("#defaultCountryCode") && $("#defaultCountryCode").val($(this).attr("data-country-code"));
                  var t = $(this).children(".iti__country-name").text() + " " + $(this).children(".iti__dial-code").text();
                  $("#defaultCountryData").val(t)
              })), listenChange("#settingCountryId", (function() {
                  $.ajax({
                      url: route("states-list"),
                      type: "get",
                      dataType: "json",
                      data: {
                          settingCountryId: $(this).val()
                      },
                      success: function(t) {
                          $("#settingStateId").empty(), $("#settingCityId").empty(), $("#settingStateId").append($('<option value=""></option>').text("Select State")), $("#settingCityId").append($('<option value=""></option>').text("Select City")), $.each(t.data.states, (function(n, a) {
                              $("#settingStateId").append($("<option ".concat(e || n != t.data.state_id ? "" : "selected", "></option>")).attr("value", n).text(a))
                          }))
                      }
                  })
              })), listenChange("#settingStateId", (function() {
                  $("#settingCityId").empty(), $.ajax({
                      url: route("cities-list"),
                      type: "get",
                      dataType: "json",
                      data: {
                          stateId: $(this).val()
                      },
                      success: function(t) {
                          $("#settingCityId").empty(), $("#settingCityId").append($('<option value=""></option>').text("Select City")), $.each(t.data.cities, (function(n, a) {
                              $("#settingCityId").append($("<option ".concat(e && n == t.data.city_id ? "selected" : "", "></option>")).attr("value", n).text(a))
                          }))
                      }
                  })
              })), listenClick("#settingSubmitBtn", (function() {
                  return $('input[name="payment_gateway[]"]:checked').length ? "" !== $("#error-msg").text() ? ($("#phoneNumber").focus(), displayErrorMessage("Contact number is " + $("#error-msg").text()), !1) : void $("#generalSettingForm")[0].submit() : (displayErrorMessage(Lang.get("messages.flash.select_payment")), !1)
              }))
          },
          1111: () => {
              listenClick("#createSpecialization", (function() {
                  $("#createSpecializationModal").modal("show").appendTo("body")
              })), listen("hidden.bs.modal", "#createSpecializationModal", (function() {
                  resetModalForm("#createSpecializationForm", "#createSpecializationValidationErrorsBox")
              })), listen("hidden.bs.modal", "#editSpecializationModal", (function() {
                  resetModalForm("#editSpecializationForm", "#editSpecializationValidationErrorsBox")
              })), listenClick(".specialization-edit-btn", (function(e) {
                  var t, n = $(e.currentTarget).data("id");
                  t = n, $.ajax({
                      url: route("specializations.edit", t),
                      type: "GET",
                      success: function(e) {
                          $("#specializationID").val(e.data.id), $("#editName").val(e.data.name), $("#editSpecializationModal").modal("show")
                      }
                  })
              })), listenSubmit("#createSpecializationForm", (function(e) {
                  e.preventDefault(), $.ajax({
                      url: route("specializations.store"),
                      type: "POST",
                      data: $(this).serialize(),
                      success: function(e) {
                          e.success && (displaySuccessMessage(e.message), $("#createSpecializationModal").modal("hide"), livewire.emit("refresh"))
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), listenSubmit("#editSpecializationForm", (function(e) {
                  e.preventDefault();
                  var t = $("#specializationID").val();
                  $.ajax({
                      url: route("specializations.update", t),
                      type: "PUT",
                      data: $(this).serialize(),
                      success: function(e) {
                          $("#editSpecializationModal").modal("hide"), displaySuccessMessage(e.message), livewire.emit("refresh")
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), listenClick(".specialization-delete-btn", (function(e) {
                  var t = $(e.currentTarget).data("id");
                  deleteItem(route("specializations.destroy", t), Lang.get("messages.specializations"))
              }))
          },
          7330: () => {
              listenChange("input[type=radio][name=gender]", (function() {
                  var e = $("#profilePicture").val();
                  isEmpty(e) && (1 == this.value ? $(".image-input-wrapper").attr("style", "background-image:url(" + manAvatar + ")") : 2 == this.value && $(".image-input-wrapper").attr("style", "background-image:url(" + womanAvatar + ")"))
              })), listenSubmit("#createStaffForm", (function() {
              })), listenSubmit("#editStaffForm", (function() {
              })), listenClick(".removeAvatarIcon", (function() {
                  $("#bgImage").css("background-image", ""), $("#bgImage").css("background-image", "url(" + backgroundImg + ")"), $("#removeAvatar").addClass("hide"), $("#tooltip287851").addClass("hide")
              }))
          },
          2707: () => {
              listenClick(".staff-delete-btn", (function(e) {
                  var t = $(e.currentTarget).data("id");
                  deleteItem(route("staffs.destroy", t), Lang.get("messages.staff.staff"))
              })), listenChange(".staff-email-verified", (function(e) {
                  var t = $(e.currentTarget).data("id"),
                      n = $(this).is(":checked") ? 1 : 0;
                  $.ajax({
                      type: "POST",
                      url: route("emailVerified"),
                      data: {
                          id: t,
                          value: n
                      },
                      success: function(e) {
                          livewire.emit("refresh"), displaySuccessMessage(e.message)
                      }
                  })
              })), listenClick(".staff-email-verification", (function(e) {
                  var t = $(e.currentTarget).data("id");
                  $.ajax({
                      type: "POST",
                      url: route("resend.email.verification", t),
                      success: function(e) {
                          livewire.emit("refresh"), displaySuccessMessage(e.message)
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              }))
          },
          441: () => {
              listenClick("#addState", (function() {
                  $("#addStateModal").modal("show").appendTo("body")
              })), listenSubmit("#addStateForm", (function(e) {
                  e.preventDefault(), $.ajax({
                      url: route("states.store"),
                      type: "POST",
                      data: $(this).serialize(),
                      success: function(e) {
                          e.success && (displaySuccessMessage(e.message), $("#addStateModal").modal("hide"), livewire.emit("refresh"))
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), listenClick(".state-edit-btn", (function(e) {
                  $("#editStateModal").modal("show").appendTo("body");
                  var t = $(e.currentTarget).data("id");
                  $("#editStateId").val(t), $.ajax({
                      url: route("states.edit", t),
                      type: "GET",
                      success: function(e) {
                          e.success && ($("#editStateName").val(e.data.name), $("#selectCountry").val(e.data.country_id).trigger("change"))
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), listenSubmit("#editStateForm", (function(e) {
                  e.preventDefault();
                  var t = $("#editStateId").val();
                  $.ajax({
                      url: route("states.update", t),
                      type: "PUT",
                      data: $(this).serialize(),
                      success: function(e) {
                          e.success && (displaySuccessMessage(e.message), $("#editStateModal").modal("hide"), livewire.emit("refresh"))
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), listen("hidden.bs.modal", "#addStateModal", (function(e) {
                  $("#addStateForm")[0].reset(), $("#countryState").val(null).trigger("change")
              })), listenClick(".state-delete-btn", (function(e) {
                  var t = $(e.currentTarget).data("id");
                  deleteItem(route("states.destroy", t), Lang.get("messages.common.state"))
              }))
          },
          1183: () => {
              document.addEventListener("turbo:load", (function() {
                  if (!$(e).length) return;
                  var t = $(e).DataTable({
                      processing: !0,
                      serverSide: !0,
                      searchDelay: 500,
                      language: {
                          lengthMenu: "Show _MENU_"
                      },
                      order: [
                          [0, "desc"]
                      ],
                      ajax: {
                          url: route("patients.transactions")
                      },
                      columnDefs: [{
                          targets: [0],
                          width: "50%"
                      }, {
                          targets: [1],
                          width: "18%"
                      }, {
                          targets: [3],
                          orderable: !1,
                          searchable: !1,
                          className: "text-center",
                          width: "8%"
                      }],
                      columns: [{
                          data: function(e) {
                              return '<span class="badge badge-light-info">'.concat(moment.parseZone(e.created_at).format("Do MMM, Y h:mm A"), "</span>")
                          },
                          name: "created_at"
                      }, {
                          data: function(e) {
                              return e.type == manuallyMethod ? manually : e.type == stripeMethod ? stripe : e.type == paystckMethod ? paystck : e.type == paypalMethod ? paypal : e.type == razorpayMethod ? razorpay : e.type == authorizeMethod ? authorize : e.type == paytmMethod ? paytm : ""
                          },
                          name: "type"
                      }, {
                          data: function(e) {
                              return currencyIcon + " " + getFormattedPrice(e.amount)
                          },
                          name: "amount"
                      }, {
                          data: function(e) {
                              var t = [{
                                  id: e.id,
                                  showUrl: route("patients.transactions.show", e.id)
                              }];
                              return prepareTemplateRender("#transactionsTemplate", t)
                          },
                          name: "id"
                      }]
                  });
                  handleSearchDatatable(t)
              }));
              var e = "#patientTransactionsTable";
              listenClick(".transaction-statusbar", (function(e) {
                  var t = $(e.currentTarget).data("id"),
                      n = currentLoginUserId;
                  $.ajax({
                      type: "PUT",
                      url: route("transaction.status"),
                      data: {
                          id: t,
                          acceptPaymentUserId: n
                      },
                      success: function(e) {
                          e.success && (livewire.emit("refresh"), displaySuccessMessage(e.message))
                      },
                      error: function(e) {
                          livewire.emit("refresh"), displayErrorMessage(e.responseJSON.message)
                      }
                  })
              }))
          },
          1995: () => {},
          1708: (e, t, n) => {
              "use strict";
              var a = {};
              n.r(a), n.d(a, {
                      FrameElement: () => m,
                      FrameLoadingStyle: () => s,
                      FrameRenderer: () => Z,
                      PageRenderer: () => ye,
                      PageSnapshot: () => ae,
                      StreamActions: () => Ce,
                      StreamElement: () => Je,
                      StreamSourceElement: () => He,
                      cache: () => Le,
                      clearCache: () => Ie,
                      connectStreamSource: () => Ae,
                      disconnectStreamSource: () => Pe,
                      navigator: () => Te,
                      registerAdapter: () => Ee,
                      renderStreamMessage: () => Oe,
                      session: () => Me,
                      setConfirmMethod: () => Re,
                      setFormMode: () => je,
                      setProgressBarDelay: () => Fe,
                      start: () => De,
                      visit: () => xe
                  }),
                  function() {
                      if (void 0 === window.Reflect || void 0 === window.customElements || window.customElements.polyfillWrapFlushCallback) return;
                      const e = HTMLElement,
                          t = function() {
                              return Reflect.construct(e, [], this.constructor)
                          };
                      window.HTMLElement = t, HTMLElement.prototype = e.prototype, HTMLElement.prototype.constructor = HTMLElement, Object.setPrototypeOf(HTMLElement, e)
                  }(),
                  function(e) {
                      function t(e, t, n) {
                          throw new e("Failed to execute 'requestSubmit' on 'HTMLFormElement': " + t + ".", n)
                      }
                      "function" != typeof e.requestSubmit && (e.requestSubmit = function(e) {
                          e ? (! function(e, n) {
                              e instanceof HTMLElement || t(TypeError, "parameter 1 is not of type 'HTMLElement'"), "submit" == e.type || t(TypeError, "The specified element is not a submit button"), e.form == n || t(DOMException, "The specified element is not owned by this form element", "NotFoundError")
                          }(e, this), e.click()) : ((e = document.createElement("input")).type = "submit", e.hidden = !0, this.appendChild(e), e.click(), this.removeChild(e))
                      })
                  }(HTMLFormElement.prototype);
              const r = new WeakMap;

              function i(e) {
                  const t = function(e) {
                      const t = e instanceof Element ? e : e instanceof Node ? e.parentElement : null,
                          n = t ? t.closest("input, button") : null;
                      return "submit" == (null == n ? void 0 : n.type) ? n : null
                  }(e.target);
                  t && t.form && r.set(t.form, t)
              }
              var s, o, l, d, c, u;
              ! function() {
                  if ("submitter" in Event.prototype) return;
                  let e = window.Event.prototype;
                  if ("SubmitEvent" in window && /Apple Computer/.test(navigator.vendor)) e = window.SubmitEvent.prototype;
                  else if ("SubmitEvent" in window) return;
                  addEventListener("click", i, !0), Object.defineProperty(e, "submitter", {
                      get() {
                          if ("submit" == this.type && this.target instanceof HTMLFormElement) return r.get(this.target)
                      }
                  })
              }(),
              function(e) {
                  e.eager = "eager", e.lazy = "lazy"
              }(s || (s = {}));
              class m extends HTMLElement {
                  static get observedAttributes() {
                      return ["disabled", "complete", "loading", "src"]
                  }
                  constructor() {
                      super(), this.loaded = Promise.resolve(), this.delegate = new m.delegateConstructor(this)
                  }
                  connectedCallback() {
                      this.delegate.connect()
                  }
                  disconnectedCallback() {
                      this.delegate.disconnect()
                  }
                  reload() {
                      return this.delegate.sourceURLReloaded()
                  }
                  attributeChangedCallback(e) {
                      "loading" == e ? this.delegate.loadingStyleChanged() : "complete" == e ? this.delegate.completeChanged() : "src" == e ? this.delegate.sourceURLChanged() : this.delegate.disabledChanged()
                  }
                  get src() {
                      return this.getAttribute("src")
                  }
                  set src(e) {
                      e ? this.setAttribute("src", e) : this.removeAttribute("src")
                  }
                  get loading() {
                      return function(e) {
                          if ("lazy" === e.toLowerCase()) return s.lazy;
                          return s.eager
                      }(this.getAttribute("loading") || "")
                  }
                  set loading(e) {
                      e ? this.setAttribute("loading", e) : this.removeAttribute("loading")
                  }
                  get disabled() {
                      return this.hasAttribute("disabled")
                  }
                  set disabled(e) {
                      e ? this.setAttribute("disabled", "") : this.removeAttribute("disabled")
                  }
                  get autoscroll() {
                      return this.hasAttribute("autoscroll")
                  }
                  set autoscroll(e) {
                      e ? this.setAttribute("autoscroll", "") : this.removeAttribute("autoscroll")
                  }
                  get complete() {
                      return !this.delegate.isLoading
                  }
                  get isActive() {
                      return this.ownerDocument === document && !this.isPreview
                  }
                  get isPreview() {
                      var e, t;
                      return null === (t = null === (e = this.ownerDocument) || void 0 === e ? void 0 : e.documentElement) || void 0 === t ? void 0 : t.hasAttribute("data-turbo-preview")
                  }
              }

              function p(e) {
                  return new URL(e.toString(), document.baseURI)
              }

              function h(e) {
                  let t;
                  return e.hash ? e.hash.slice(1) : (t = e.href.match(/#(.*)$/)) ? t[1] : void 0
              }

              function g(e, t) {
                  return p((null == t ? void 0 : t.getAttribute("formaction")) || e.getAttribute("action") || e.action)
              }

              function f(e) {
                  return (function(e) {
                      return function(e) {
                          return e.pathname.split("/").slice(1)
                      }(e).slice(-1)[0]
                  }(e).match(/\.[^.]*$/) || [])[0] || ""
              }

              function v(e, t) {
                  const n = function(e) {
                      return t = e.origin + e.pathname, t.endsWith("/") ? t : t + "/";
                      var t
                  }(t);
                  return e.href === p(n).href || e.href.startsWith(n)
              }

              function w(e, t) {
                  return v(e, t) && !!f(e).match(/^(?:|\.(?:htm|html|xhtml|php))$/)
              }

              function y(e) {
                  const t = h(e);
                  return null != t ? e.href.slice(0, -(t.length + 1)) : e.href
              }

              function b(e) {
                  return y(e)
              }
              class $ {
                  constructor(e) {
                      this.response = e
                  }
                  get succeeded() {
                      return this.response.ok
                  }
                  get failed() {
                      return !this.succeeded
                  }
                  get clientError() {
                      return this.statusCode >= 400 && this.statusCode <= 499
                  }
                  get serverError() {
                      return this.statusCode >= 500 && this.statusCode <= 599
                  }
                  get redirected() {
                      return this.response.redirected
                  }
                  get location() {
                      return p(this.response.url)
                  }
                  get isHTML() {
                      return this.contentType && this.contentType.match(/^(?:text\/([^\s;,]+\b)?html|application\/xhtml\+xml)\b/)
                  }
                  get statusCode() {
                      return this.response.status
                  }
                  get contentType() {
                      return this.header("Content-Type")
                  }
                  get responseText() {
                      return this.response.clone().text()
                  }
                  get responseHTML() {
                      return this.isHTML ? this.response.clone().text() : Promise.resolve(void 0)
                  }
                  header(e) {
                      return this.response.headers.get(e)
                  }
              }

              function _(e) {
                  if ("false" == e.getAttribute("data-turbo-eval")) return e;
                  {
                      const t = document.createElement("script"),
                          n = I("csp-nonce");
                      return n && (t.nonce = n), t.textContent = e.textContent, t.async = !1,
                          function(e, t) {
                              for (const {
                                      name: n,
                                      value: a
                                  }
                                  of t.attributes) e.setAttribute(n, a)
                          }(t, e), t
                  }
              }

              function k(e, {
                  target: t,
                  cancelable: n,
                  detail: a
              } = {}) {
                  const r = new CustomEvent(e, {
                      cancelable: n,
                      bubbles: !0,
                      composed: !0,
                      detail: a
                  });
                  return t && t.isConnected ? t.dispatchEvent(r) : document.documentElement.dispatchEvent(r), r
              }

              function S() {
                  return new Promise((e => requestAnimationFrame((() => e()))))
              }

              function C(e = "") {
                  return (new DOMParser).parseFromString(e, "text/html")
              }

              function M(e, ...t) {
                  const n = function(e, t) {
                          return e.reduce(((e, n, a) => e + n + (null == t[a] ? "" : t[a])), "")
                      }(e, t).replace(/^\n/, "").split("\n"),
                      a = n[0].match(/^\s+/),
                      r = a ? a[0].length : 0;
                  return n.map((e => e.slice(r))).join("\n")
              }

              function L() {
                  return Array.from({
                      length: 36
                  }).map(((e, t) => 8 == t || 13 == t || 18 == t || 23 == t ? "-" : 14 == t ? "4" : 19 == t ? (Math.floor(4 * Math.random()) + 8).toString(16) : Math.floor(15 * Math.random()).toString(16))).join("")
              }

              function T(e, ...t) {
                  for (const n of t.map((t => null == t ? void 0 : t.getAttribute(e))))
                      if ("string" == typeof n) return n;
                  return null
              }

              function D(...e) {
                  for (const t of e) "turbo-frame" == t.localName && t.setAttribute("busy", ""), t.setAttribute("aria-busy", "true")
              }

              function E(...e) {
                  for (const t of e) "turbo-frame" == t.localName && t.removeAttribute("busy"), t.removeAttribute("aria-busy")
              }

              function x(e, t = 2e3) {
                  return new Promise((n => {
                      const a = () => {
                          e.removeEventListener("error", a), e.removeEventListener("load", a), n()
                      };
                      e.addEventListener("load", a, {
                          once: !0
                      }), e.addEventListener("error", a, {
                          once: !0
                      }), setTimeout(n, t)
                  }))
              }

              function A(e) {
                  switch (e) {
                      case "replace":
                          return history.replaceState;
                      case "advance":
                      case "restore":
                          return history.pushState
                  }
              }

              function P(...e) {
                  const t = T("data-turbo-action", ...e);
                  return function(e) {
                      return "advance" == e || "replace" == e || "restore" == e
                  }(t) ? t : null
              }

              function O(e) {
                  return document.querySelector(`meta[name="${e}"]`)
              }

              function I(e) {
                  const t = O(e);
                  return t && t.content
              }

              function F(e, t) {
                  var n;
                  if (e instanceof Element) return e.closest(t) || F(e.assignedSlot || (null === (n = e.getRootNode()) || void 0 === n ? void 0 : n.host), t)
              }! function(e) {
                  e[e.get = 0] = "get", e[e.post = 1] = "post", e[e.put = 2] = "put", e[e.patch = 3] = "patch", e[e.delete = 4] = "delete"
              }(o || (o = {}));
              class R {
                  constructor(e, t, n, a = new URLSearchParams, r = null) {
                      this.abortController = new AbortController, this.resolveRequestPromise = e => {}, this.delegate = e, this.method = t, this.headers = this.defaultHeaders, this.body = a, this.url = n, this.target = r
                  }
                  get location() {
                      return this.url
                  }
                  get params() {
                      return this.url.searchParams
                  }
                  get entries() {
                      return this.body ? Array.from(this.body.entries()) : []
                  }
                  cancel() {
                      this.abortController.abort()
                  }
                  async perform() {
                      const {
                          fetchOptions: e
                      } = this;
                      this.delegate.prepareRequest(this), await this.allowRequestToBeIntercepted(e);
                      try {
                          this.delegate.requestStarted(this);
                          const t = await fetch(this.url.href, e);
                          return await this.receive(t)
                      } catch (e) {
                          if ("AbortError" !== e.name) throw this.willDelegateErrorHandling(e) && this.delegate.requestErrored(this, e), e
                      } finally {
                          this.delegate.requestFinished(this)
                      }
                  }
                  async receive(e) {
                      const t = new $(e);
                      return k("turbo:before-fetch-response", {
                          cancelable: !0,
                          detail: {
                              fetchResponse: t
                          },
                          target: this.target
                      }).defaultPrevented ? this.delegate.requestPreventedHandlingResponse(this, t) : t.succeeded ? this.delegate.requestSucceededWithResponse(this, t) : this.delegate.requestFailedWithResponse(this, t), t
                  }
                  get fetchOptions() {
                      var e;
                      return {
                          method: o[this.method].toUpperCase(),
                          credentials: "same-origin",
                          headers: this.headers,
                          redirect: "follow",
                          body: this.isSafe ? null : this.body,
                          signal: this.abortSignal,
                          referrer: null === (e = this.delegate.referrer) || void 0 === e ? void 0 : e.href
                      }
                  }
                  get defaultHeaders() {
                      return {
                          Accept: "text/html, application/xhtml+xml"
                      }
                  }
                  get isSafe() {
                      return this.method === o.get
                  }
                  get abortSignal() {
                      return this.abortController.signal
                  }
                  acceptResponseType(e) {
                      this.headers.Accept = [e, this.headers.Accept].join(", ")
                  }
                  async allowRequestToBeIntercepted(e) {
                      const t = new Promise((e => this.resolveRequestPromise = e));
                      k("turbo:before-fetch-request", {
                          cancelable: !0,
                          detail: {
                              fetchOptions: e,
                              url: this.url,
                              resume: this.resolveRequestPromise
                          },
                          target: this.target
                      }).defaultPrevented && await t
                  }
                  willDelegateErrorHandling(e) {
                      return !k("turbo:fetch-request-error", {
                          target: this.target,
                          cancelable: !0,
                          detail: {
                              request: this,
                              error: e
                          }
                      }).defaultPrevented
                  }
              }
              class j {
                  constructor(e, t) {
                      this.started = !1, this.intersect = e => {
                          const t = e.slice(-1)[0];
                          (null == t ? void 0 : t.isIntersecting) && this.delegate.elementAppearedInViewport(this.element)
                      }, this.delegate = e, this.element = t, this.intersectionObserver = new IntersectionObserver(this.intersect)
                  }
                  start() {
                      this.started || (this.started = !0, this.intersectionObserver.observe(this.element))
                  }
                  stop() {
                      this.started && (this.started = !1, this.intersectionObserver.unobserve(this.element))
                  }
              }
              class q {
                  static wrap(e) {
                      return "string" == typeof e ? new this(function(e) {
                          const t = document.createElement("template");
                          return t.innerHTML = e, t.content
                      }(e)) : e
                  }
                  constructor(e) {
                      this.fragment = function(e) {
                          for (const t of e.querySelectorAll("turbo-stream")) {
                              const e = document.importNode(t, !0);
                              for (const t of e.templateElement.content.querySelectorAll("script")) t.replaceWith(_(t));
                              t.replaceWith(e)
                          }
                          return e
                      }(e)
                  }
              }
              q.contentType = "text/vnd.turbo-stream.html",
                  function(e) {
                      e[e.initialized = 0] = "initialized", e[e.requesting = 1] = "requesting", e[e.waiting = 2] = "waiting", e[e.receiving = 3] = "receiving", e[e.stopping = 4] = "stopping", e[e.stopped = 5] = "stopped"
                  }(l || (l = {})),
                  function(e) {
                      e.urlEncoded = "application/x-www-form-urlencoded", e.multipart = "multipart/form-data", e.plain = "text/plain"
                  }(d || (d = {}));
              class N {
                  static confirmMethod(e, t, n) {
                      return Promise.resolve(confirm(e))
                  }
                  constructor(e, t, n, a = !1) {
                      this.state = l.initialized, this.delegate = e, this.formElement = t, this.submitter = n, this.formData = function(e, t) {
                          const n = new FormData(e),
                              a = null == t ? void 0 : t.getAttribute("name"),
                              r = null == t ? void 0 : t.getAttribute("value");
                          a && n.append(a, r || "");
                          return n
                      }(t, n), this.location = p(this.action), this.method == o.get && function(e, t) {
                          const n = new URLSearchParams;
                          for (const [e, a] of t) a instanceof File || n.append(e, a);
                          e.search = n.toString()
                      }(this.location, [...this.body.entries()]), this.fetchRequest = new R(this, this.method, this.location, this.body, this.formElement), this.mustRedirect = a
                  }
                  get method() {
                      var e;
                      return function(e) {
                          switch (e.toLowerCase()) {
                              case "get":
                                  return o.get;
                              case "post":
                                  return o.post;
                              case "put":
                                  return o.put;
                              case "patch":
                                  return o.patch;
                              case "delete":
                                  return o.delete
                          }
                      }(((null === (e = this.submitter) || void 0 === e ? void 0 : e.getAttribute("formmethod")) || this.formElement.getAttribute("method") || "").toLowerCase()) || o.get
                  }
                  get action() {
                      var e;
                      const t = "string" == typeof this.formElement.action ? this.formElement.action : null;
                      return (null === (e = this.submitter) || void 0 === e ? void 0 : e.hasAttribute("formaction")) ? this.submitter.getAttribute("formaction") || "" : this.formElement.getAttribute("action") || t || ""
                  }
                  get body() {
                      return this.enctype == d.urlEncoded || this.method == o.get ? new URLSearchParams(this.stringFormData) : this.formData
                  }
                  get enctype() {
                      var e;
                      return function(e) {
                          switch (e.toLowerCase()) {
                              case d.multipart:
                                  return d.multipart;
                              case d.plain:
                                  return d.plain;
                              default:
                                  return d.urlEncoded
                          }
                      }((null === (e = this.submitter) || void 0 === e ? void 0 : e.getAttribute("formenctype")) || this.formElement.enctype)
                  }
                  get isSafe() {
                      return this.fetchRequest.isSafe
                  }
                  get stringFormData() {
                      return [...this.formData].reduce(((e, [t, n]) => e.concat("string" == typeof n ? [
                          [t, n]
                      ] : [])), [])
                  }
                  async start() {
                      const {
                          initialized: e,
                          requesting: t
                      } = l, n = T("data-turbo-confirm", this.submitter, this.formElement);
                      if ("string" == typeof n) {
                          if (!await N.confirmMethod(n, this.formElement, this.submitter)) return
                      }
                      if (this.state == e) return this.state = t, this.fetchRequest.perform()
                  }
                  stop() {
                      const {
                          stopping: e,
                          stopped: t
                      } = l;
                      if (this.state != e && this.state != t) return this.state = e, this.fetchRequest.cancel(), !0
                  }
                  prepareRequest(e) {
                      if (!e.isSafe) {
                          const t = function(e) {
                              if (null != e) {
                                  const t = (document.cookie ? document.cookie.split("; ") : []).find((t => t.startsWith(e)));
                                  if (t) {
                                      const e = t.split("=").slice(1).join("=");
                                      return e ? decodeURIComponent(e) : void 0
                                  }
                              }
                          }(I("csrf-param")) || I("csrf-token");
                          t && (e.headers["X-CSRF-Token"] = t)
                      }
                      this.requestAcceptsTurboStreamResponse(e) && e.acceptResponseType(q.contentType)
                  }
                  requestStarted(e) {
                      var t;
                      this.state = l.waiting, null === (t = this.submitter) || void 0 === t || t.setAttribute("disabled", ""), this.setSubmitsWith(), k("turbo:submit-start", {
                          target: this.formElement,
                          detail: {
                              formSubmission: this
                          }
                      }), this.delegate.formSubmissionStarted(this)
                  }
                  requestPreventedHandlingResponse(e, t) {
                      this.result = {
                          success: t.succeeded,
                          fetchResponse: t
                      }
                  }
                  requestSucceededWithResponse(e, t) {
                      if (t.clientError || t.serverError) this.delegate.formSubmissionFailedWithResponse(this, t);
                      else if (this.requestMustRedirect(e) && function(e) {
                              return 200 == e.statusCode && !e.redirected
                          }(t)) {
                          const e = new Error("Form responses must redirect to another location");
                          this.delegate.formSubmissionErrored(this, e)
                      } else this.state = l.receiving, this.result = {
                          success: !0,
                          fetchResponse: t
                      }, this.delegate.formSubmissionSucceededWithResponse(this, t)
                  }
                  requestFailedWithResponse(e, t) {
                      this.result = {
                          success: !1,
                          fetchResponse: t
                      }, this.delegate.formSubmissionFailedWithResponse(this, t)
                  }
                  requestErrored(e, t) {
                      this.result = {
                          success: !1,
                          error: t
                      }, this.delegate.formSubmissionErrored(this, t)
                  }
                  requestFinished(e) {
                      var t;
                      this.state = l.stopped, null === (t = this.submitter) || void 0 === t || t.removeAttribute("disabled"), this.resetSubmitterText(), k("turbo:submit-end", {
                          target: this.formElement,
                          detail: Object.assign({
                              formSubmission: this
                          }, this.result)
                      }), this.delegate.formSubmissionFinished(this)
                  }
                  setSubmitsWith() {
                      if (this.submitter && this.submitsWith)
                          if (this.submitter.matches("button")) this.originalSubmitText = this.submitter.innerHTML, this.submitter.innerHTML = this.submitsWith;
                          else if (this.submitter.matches("input")) {
                          const e = this.submitter;
                          this.originalSubmitText = e.value, e.value = this.submitsWith
                      }
                  }
                  resetSubmitterText() {
                      if (this.submitter && this.originalSubmitText)
                          if (this.submitter.matches("button")) this.submitter.innerHTML = this.originalSubmitText;
                          else if (this.submitter.matches("input")) {
                          this.submitter.value = this.originalSubmitText
                      }
                  }
                  requestMustRedirect(e) {
                      return !e.isSafe && this.mustRedirect
                  }
                  requestAcceptsTurboStreamResponse(e) {
                      return !e.isSafe || function(e, ...t) {
                          return t.some((t => t && t.hasAttribute(e)))
                      }("data-turbo-stream", this.submitter, this.formElement)
                  }
                  get submitsWith() {
                      var e;
                      return null === (e = this.submitter) || void 0 === e ? void 0 : e.getAttribute("data-turbo-submits-with")
                  }
              }
              class Y {
                  constructor(e) {
                      this.element = e
                  }
                  get activeElement() {
                      return this.element.ownerDocument.activeElement
                  }
                  get children() {
                      return [...this.element.children]
                  }
                  hasAnchor(e) {
                      return null != this.getElementForAnchor(e)
                  }
                  getElementForAnchor(e) {
                      return e ? this.element.querySelector(`[id='${e}'], a[name='${e}']`) : null
                  }
                  get isConnected() {
                      return this.element.isConnected
                  }
                  get firstAutofocusableElement() {
                      for (const e of this.element.querySelectorAll("[autofocus]"))
                          if (null == e.closest("[inert], :disabled, [hidden], details:not([open]), dialog:not([open])")) return e;
                      return null
                  }
                  get permanentElements() {
                      return J(this.element)
                  }
                  getPermanentElementById(e) {
                      return B(this.element, e)
                  }
                  getPermanentElementMapForSnapshot(e) {
                      const t = {};
                      for (const n of this.permanentElements) {
                          const {
                              id: a
                          } = n, r = e.getPermanentElementById(a);
                          r && (t[a] = [n, r])
                      }
                      return t
                  }
              }

              function B(e, t) {
                  return e.querySelector(`#${t}[data-turbo-permanent]`)
              }

              function J(e) {
                  return e.querySelectorAll("[id][data-turbo-permanent]")
              }
              class H {
                  constructor(e, t) {
                      this.started = !1, this.submitCaptured = () => {
                          this.eventTarget.removeEventListener("submit", this.submitBubbled, !1), this.eventTarget.addEventListener("submit", this.submitBubbled, !1)
                      }, this.submitBubbled = e => {
                          if (!e.defaultPrevented) {
                              const t = e.target instanceof HTMLFormElement ? e.target : void 0,
                                  n = e.submitter || void 0;
                              t && function(e, t) {
                                  const n = (null == t ? void 0 : t.getAttribute("formmethod")) || e.getAttribute("method");
                                  return "dialog" != n
                              }(t, n) && function(e, t) {
                                  if ((null == t ? void 0 : t.hasAttribute("formtarget")) || e.hasAttribute("target")) {
                                      const n = (null == t ? void 0 : t.getAttribute("formtarget")) || e.target;
                                      for (const e of document.getElementsByName(n))
                                          if (e instanceof HTMLIFrameElement) return !1;
                                      return !0
                                  }
                                  return !0
                              }(t, n) && this.delegate.willSubmitForm(t, n) && (e.preventDefault(), e.stopImmediatePropagation(), this.delegate.formSubmitted(t, n))
                          }
                      }, this.delegate = e, this.eventTarget = t
                  }
                  start() {
                      this.started || (this.eventTarget.addEventListener("submit", this.submitCaptured, !0), this.started = !0)
                  }
                  stop() {
                      this.started && (this.eventTarget.removeEventListener("submit", this.submitCaptured, !0), this.started = !1)
                  }
              }
              class z {
                  constructor(e, t) {
                      this.resolveRenderPromise = e => {}, this.resolveInterceptionPromise = e => {}, this.delegate = e, this.element = t
                  }
                  scrollToAnchor(e) {
                      const t = this.snapshot.getElementForAnchor(e);
                      t ? (this.scrollToElement(t), this.focusElement(t)) : this.scrollToPosition({
                          x: 0,
                          y: 0
                      })
                  }
                  scrollToAnchorFromLocation(e) {
                      this.scrollToAnchor(h(e))
                  }
                  scrollToElement(e) {
                      e.scrollIntoView()
                  }
                  focusElement(e) {
                      e instanceof HTMLElement && (e.hasAttribute("tabindex") ? e.focus() : (e.setAttribute("tabindex", "-1"), e.focus(), e.removeAttribute("tabindex")))
                  }
                  scrollToPosition({
                      x: e,
                      y: t
                  }) {
                      this.scrollRoot.scrollTo(e, t)
                  }
                  scrollToTop() {
                      this.scrollToPosition({
                          x: 0,
                          y: 0
                      })
                  }
                  get scrollRoot() {
                      return window
                  }
                  async render(e) {
                      const {
                          isPreview: t,
                          shouldRender: n,
                          newSnapshot: a
                      } = e;
                      if (n) try {
                          this.renderPromise = new Promise((e => this.resolveRenderPromise = e)), this.renderer = e, await this.prepareToRenderSnapshot(e);
                          const n = new Promise((e => this.resolveInterceptionPromise = e)),
                              r = {
                                  resume: this.resolveInterceptionPromise,
                                  render: this.renderer.renderElement
                              };
                          this.delegate.allowsImmediateRender(a, r) || await n, await this.renderSnapshot(e), this.delegate.viewRenderedSnapshot(a, t), this.delegate.preloadOnLoadLinksForView(this.element), this.finishRenderingSnapshot(e)
                      } finally {
                          delete this.renderer, this.resolveRenderPromise(void 0), delete this.renderPromise
                      } else this.invalidate(e.reloadReason)
                  }
                  invalidate(e) {
                      this.delegate.viewInvalidated(e)
                  }
                  async prepareToRenderSnapshot(e) {
                      this.markAsPreview(e.isPreview), await e.prepareToRender()
                  }
                  markAsPreview(e) {
                      e ? this.element.setAttribute("data-turbo-preview", "") : this.element.removeAttribute("data-turbo-preview")
                  }
                  async renderSnapshot(e) {
                      await e.render()
                  }
                  finishRenderingSnapshot(e) {
                      e.finishRendering()
                  }
              }
              class W extends z {
                  missing() {
                      this.element.innerHTML = '<strong class="turbo-frame-error">Content missing</strong>'
                  }
                  get snapshot() {
                      return new Y(this.element)
                  }
              }
              class V {
                  constructor(e, t) {
                      this.clickBubbled = e => {
                          this.respondsToEventTarget(e.target) ? this.clickEvent = e : delete this.clickEvent
                      }, this.linkClicked = e => {
                          this.clickEvent && this.respondsToEventTarget(e.target) && e.target instanceof Element && this.delegate.shouldInterceptLinkClick(e.target, e.detail.url, e.detail.originalEvent) && (this.clickEvent.preventDefault(), e.preventDefault(), this.delegate.linkClickIntercepted(e.target, e.detail.url, e.detail.originalEvent)), delete this.clickEvent
                      }, this.willVisit = e => {
                          delete this.clickEvent
                      }, this.delegate = e, this.element = t
                  }
                  start() {
                      this.element.addEventListener("click", this.clickBubbled), document.addEventListener("turbo:click", this.linkClicked), document.addEventListener("turbo:before-visit", this.willVisit)
                  }
                  stop() {
                      this.element.removeEventListener("click", this.clickBubbled), document.removeEventListener("turbo:click", this.linkClicked), document.removeEventListener("turbo:before-visit", this.willVisit)
                  }
                  respondsToEventTarget(e) {
                      const t = e instanceof Element ? e : e instanceof Node ? e.parentElement : null;
                      return t && t.closest("turbo-frame, html") == this.element
                  }
              }
              class U {
                  constructor(e, t) {
                      this.started = !1, this.clickCaptured = () => {
                          this.eventTarget.removeEventListener("click", this.clickBubbled, !1), this.eventTarget.addEventListener("click", this.clickBubbled, !1)
                      }, this.clickBubbled = e => {
                          if (e instanceof MouseEvent && this.clickEventIsSignificant(e)) {
                              const t = e.composedPath && e.composedPath()[0] || e.target,
                                  n = this.findLinkFromClickTarget(t);
                              if (n && function(e) {
                                      if (e.hasAttribute("target")) {
                                          for (const t of document.getElementsByName(e.target))
                                              if (t instanceof HTMLIFrameElement) return !1;
                                          return !0
                                      }
                                      return !0
                                  }(n)) {
                                  const t = this.getLocationForLink(n);
                                  this.delegate.willFollowLinkToLocation(n, t, e) && (e.preventDefault(), this.delegate.followedLinkToLocation(n, t))
                              }
                          }
                      }, this.delegate = e, this.eventTarget = t
                  }
                  start() {
                      this.started || (this.eventTarget.addEventListener("click", this.clickCaptured, !0), this.started = !0)
                  }
                  stop() {
                      this.started && (this.eventTarget.removeEventListener("click", this.clickCaptured, !0), this.started = !1)
                  }
                  clickEventIsSignificant(e) {
                      return !(e.target && e.target.isContentEditable || e.defaultPrevented || e.which > 1 || e.altKey || e.ctrlKey || e.metaKey || e.shiftKey)
                  }
                  findLinkFromClickTarget(e) {
                      return F(e, "a[href]:not([target^=_]):not([download])")
                  }
                  getLocationForLink(e) {
                      return p(e.getAttribute("href") || "")
                  }
              }
              class G {
                  constructor(e, t) {
                      this.delegate = e, this.linkInterceptor = new U(this, t)
                  }
                  start() {
                      this.linkInterceptor.start()
                  }
                  stop() {
                      this.linkInterceptor.stop()
                  }
                  willFollowLinkToLocation(e, t, n) {
                      return this.delegate.willSubmitFormLinkToLocation(e, t, n) && e.hasAttribute("data-turbo-method")
                  }
                  followedLinkToLocation(e, t) {
                      const n = document.createElement("form");
                      for (const [e, a] of t.searchParams) n.append(Object.assign(document.createElement("input"), {
                          type: "hidden",
                          name: e,
                          value: a
                      }));
                      const a = Object.assign(t, {
                          search: ""
                      });
                      n.setAttribute("data-turbo", "true"), n.setAttribute("action", a.href), n.setAttribute("hidden", "");
                      const r = e.getAttribute("data-turbo-method");
                      r && n.setAttribute("method", r);
                      const i = e.getAttribute("data-turbo-frame");
                      i && n.setAttribute("data-turbo-frame", i);
                      const s = P(e);
                      s && n.setAttribute("data-turbo-action", s);
                      const o = e.getAttribute("data-turbo-confirm");
                      o && n.setAttribute("data-turbo-confirm", o);
                      e.hasAttribute("data-turbo-stream") && n.setAttribute("data-turbo-stream", ""), this.delegate.submittedFormLinkToLocation(e, t, n), document.body.appendChild(n), n.addEventListener("turbo:submit-end", (() => n.remove()), {
                          once: !0
                      }), requestAnimationFrame((() => n.requestSubmit()))
                  }
              }
              class K {
                  static async preservingPermanentElements(e, t, n) {
                      const a = new this(e, t);
                      a.enter(), await n(), a.leave()
                  }
                  constructor(e, t) {
                      this.delegate = e, this.permanentElementMap = t
                  }
                  enter() {
                      for (const e in this.permanentElementMap) {
                          const [t, n] = this.permanentElementMap[e];
                          this.delegate.enteringBardo(t, n), this.replaceNewPermanentElementWithPlaceholder(n)
                      }
                  }
                  leave() {
                      for (const e in this.permanentElementMap) {
                          const [t] = this.permanentElementMap[e];
                          this.replaceCurrentPermanentElementWithClone(t), this.replacePlaceholderWithPermanentElement(t), this.delegate.leavingBardo(t)
                      }
                  }
                  replaceNewPermanentElementWithPlaceholder(e) {
                      const t = function(e) {
                          const t = document.createElement("meta");
                          return t.setAttribute("name", "turbo-permanent-placeholder"), t.setAttribute("content", e.id), t
                      }(e);
                      e.replaceWith(t)
                  }
                  replaceCurrentPermanentElementWithClone(e) {
                      const t = e.cloneNode(!0);
                      e.replaceWith(t)
                  }
                  replacePlaceholderWithPermanentElement(e) {
                      const t = this.getPlaceholderById(e.id);
                      null == t || t.replaceWith(e)
                  }
                  getPlaceholderById(e) {
                      return this.placeholders.find((t => t.content == e))
                  }
                  get placeholders() {
                      return [...document.querySelectorAll("meta[name=turbo-permanent-placeholder][content]")]
                  }
              }
              class Q {
                  constructor(e, t, n, a, r = !0) {
                      this.activeElement = null, this.currentSnapshot = e, this.newSnapshot = t, this.isPreview = a, this.willRender = r, this.renderElement = n, this.promise = new Promise(((e, t) => this.resolvingFunctions = {
                          resolve: e,
                          reject: t
                      }))
                  }
                  get shouldRender() {
                      return !0
                  }
                  get reloadReason() {}
                  prepareToRender() {}
                  finishRendering() {
                      this.resolvingFunctions && (this.resolvingFunctions.resolve(), delete this.resolvingFunctions)
                  }
                  async preservingPermanentElements(e) {
                      await K.preservingPermanentElements(this, this.permanentElementMap, e)
                  }
                  focusFirstAutofocusableElement() {
                      const e = this.connectedSnapshot.firstAutofocusableElement;
                      (function(e) {
                          return e && "function" == typeof e.focus
                      })(e) && e.focus()
                  }
                  enteringBardo(e) {
                      this.activeElement || e.contains(this.currentSnapshot.activeElement) && (this.activeElement = this.currentSnapshot.activeElement)
                  }
                  leavingBardo(e) {
                      e.contains(this.activeElement) && this.activeElement instanceof HTMLElement && (this.activeElement.focus(), this.activeElement = null)
                  }
                  get connectedSnapshot() {
                      return this.newSnapshot.isConnected ? this.newSnapshot : this.currentSnapshot
                  }
                  get currentElement() {
                      return this.currentSnapshot.element
                  }
                  get newElement() {
                      return this.newSnapshot.element
                  }
                  get permanentElementMap() {
                      return this.currentSnapshot.getPermanentElementMapForSnapshot(this.newSnapshot)
                  }
              }
              class Z extends Q {
                  static renderElement(e, t) {
                      var n;
                      const a = document.createRange();
                      a.selectNodeContents(e), a.deleteContents();
                      const r = t,
                          i = null === (n = r.ownerDocument) || void 0 === n ? void 0 : n.createRange();
                      i && (i.selectNodeContents(r), e.appendChild(i.extractContents()))
                  }
                  constructor(e, t, n, a, r, i = !0) {
                      super(t, n, a, r, i), this.delegate = e
                  }
                  get shouldRender() {
                      return !0
                  }
                  async render() {
                      await S(), this.preservingPermanentElements((() => {
                          this.loadFrameElement()
                      })), this.scrollFrameIntoView(), await S(), this.focusFirstAutofocusableElement(), await S(), this.activateScriptElements()
                  }
                  loadFrameElement() {
                      this.delegate.willRenderFrame(this.currentElement, this.newElement), this.renderElement(this.currentElement, this.newElement)
                  }
                  scrollFrameIntoView() {
                      if (this.currentElement.autoscroll || this.newElement.autoscroll) {
                          const n = this.currentElement.firstElementChild,
                              a = (e = this.currentElement.getAttribute("data-autoscroll-block"), t = "end", "end" == e || "start" == e || "center" == e || "nearest" == e ? e : t),
                              r = function(e, t) {
                                  return "auto" == e || "smooth" == e ? e : t
                              }(this.currentElement.getAttribute("data-autoscroll-behavior"), "auto");
                          if (n) return n.scrollIntoView({
                              block: a,
                              behavior: r
                          }), !0
                      }
                      var e, t;
                      return !1
                  }
                  activateScriptElements() {
                      for (const e of this.newScriptElements) {
                          const t = _(e);
                          e.replaceWith(t)
                      }
                  }
                  get newScriptElements() {
                      return this.currentElement.querySelectorAll("script")
                  }
              }
              class X {
                  static get defaultCSS() {
                      return M`
    .turbo-progress-bar {
      position: fixed;
      display: block;
      top: 0;
      left: 0;
      height: 3px;
      background: #0076ff;
      z-index: 2147483647;
      transition:
        width ${X.animationDuration}ms ease-out,
        opacity ${X.animationDuration/2}ms ${X.animationDuration/2}ms ease-in;
      transform: translate3d(0, 0, 0);
    }
  `
                  }
                  /*constructor() {
                      this.hiding = !1, this.value = 0, this.visible = !1, this.trickle = () => {
                          this.setValue(this.value + Math.random() / 100)
                      }, this.stylesheetElement = this.createStylesheetElement(), this.progressElement = this.createProgressElement(), this.installStylesheetElement(), this.setValue(0)
                  }
                  show() {
                      this.visible || (this.visible = !0, this.installProgressElement(), this.startTrickling())
                  }
                  hide() {
                      this.visible && !this.hiding && (this.hiding = !0, this.fadeProgressElement((() => {
                          this.uninstallProgressElement(), this.stopTrickling(), this.visible = !1, this.hiding = !1
                      })))
                  }
                  setValue(e) {
                      this.value = e, this.refresh()
                  }*/
                  installStylesheetElement() {
                      document.head.insertBefore(this.stylesheetElement, document.head.firstChild)
                  }
                  installProgressElement() {
                      this.progressElement.style.width = "0", this.progressElement.style.opacity = "1", document.documentElement.insertBefore(this.progressElement, document.body), this.refresh()
                  }
                  fadeProgressElement(e) {
                      this.progressElement.style.opacity = "0", setTimeout(e, 1.5 * X.animationDuration)
                  }
                  uninstallProgressElement() {
                      this.progressElement.parentNode && document.documentElement.removeChild(this.progressElement)
                  }
                  startTrickling() {
                      this.trickleInterval || (this.trickleInterval = window.setInterval(this.trickle, X.animationDuration))
                  }
                  stopTrickling() {
                      window.clearInterval(this.trickleInterval), delete this.trickleInterval
                  }
                  refresh() {
                      requestAnimationFrame((() => {
                          this.progressElement.style.width = 10 + 90 * this.value + "%"
                      }))
                  }
                  createStylesheetElement() {
                      const e = document.createElement("style");
                      return e.type = "text/css", e.textContent = X.defaultCSS, this.cspNonce && (e.nonce = this.cspNonce), e
                  }
                  createProgressElement() {
                      /*const e = document.createElement("div");
                      return e.className = "turbo-progress-bar", e*/
                  }
                  get cspNonce() {
                      return I("csp-nonce")
                  }
              }
              X.animationDuration = 300;
              class ee extends Y {
                  constructor() {
                      super(...arguments), this.detailsByOuterHTML = this.children.filter((e => ! function(e) {
                          const t = e.localName;
                          return "noscript" == t
                      }(e))).map((e => function(e) {
                          e.hasAttribute("nonce") && e.setAttribute("nonce", "");
                          return e
                      }(e))).reduce(((e, t) => {
                          const {
                              outerHTML: n
                          } = t, a = n in e ? e[n] : {
                              type: te(t),
                              tracked: ne(t),
                              elements: []
                          };
                          return Object.assign(Object.assign({}, e), {
                              [n]: Object.assign(Object.assign({}, a), {
                                  elements: [...a.elements, t]
                              })
                          })
                      }), {})
                  }
                  get trackedElementSignature() {
                      return Object.keys(this.detailsByOuterHTML).filter((e => this.detailsByOuterHTML[e].tracked)).join("")
                  }
                  getScriptElementsNotInSnapshot(e) {
                      return this.getElementsMatchingTypeNotInSnapshot("script", e)
                  }
                  getStylesheetElementsNotInSnapshot(e) {
                      return this.getElementsMatchingTypeNotInSnapshot("stylesheet", e)
                  }
                  getElementsMatchingTypeNotInSnapshot(e, t) {
                      return Object.keys(this.detailsByOuterHTML).filter((e => !(e in t.detailsByOuterHTML))).map((e => this.detailsByOuterHTML[e])).filter((({
                          type: t
                      }) => t == e)).map((({
                          elements: [e]
                      }) => e))
                  }
                  get provisionalElements() {
                      return Object.keys(this.detailsByOuterHTML).reduce(((e, t) => {
                          const {
                              type: n,
                              tracked: a,
                              elements: r
                          } = this.detailsByOuterHTML[t];
                          return null != n || a ? r.length > 1 ? [...e, ...r.slice(1)] : e : [...e, ...r]
                      }), [])
                  }
                  getMetaValue(e) {
                      const t = this.findMetaElementByName(e);
                      return t ? t.getAttribute("content") : null
                  }
                  findMetaElementByName(e) {
                      return Object.keys(this.detailsByOuterHTML).reduce(((t, n) => {
                          const {
                              elements: [a]
                          } = this.detailsByOuterHTML[n];
                          return function(e, t) {
                              const n = e.localName;
                              return "meta" == n && e.getAttribute("name") == t
                          }(a, e) ? a : t
                      }), void 0)
                  }
              }

              function te(e) {
                  return function(e) {
                      const t = e.localName;
                      return "script" == t
                  }(e) ? "script" : function(e) {
                      const t = e.localName;
                      return "style" == t || "link" == t && "stylesheet" == e.getAttribute("rel")
                  }(e) ? "stylesheet" : void 0
              }

              function ne(e) {
                  return "reload" == e.getAttribute("data-turbo-track")
              }
              class ae extends Y {
                  static fromHTMLString(e = "") {
                      return this.fromDocument(C(e))
                  }
                  static fromElement(e) {
                      return this.fromDocument(e.ownerDocument)
                  }
                  static fromDocument({
                      head: e,
                      body: t
                  }) {
                      return new this(t, new ee(e))
                  }
                  constructor(e, t) {
                      super(e), this.headSnapshot = t
                  }
                  clone() {
                      const e = this.element.cloneNode(!0),
                          t = this.element.querySelectorAll("select"),
                          n = e.querySelectorAll("select");
                      for (const [e, a] of t.entries()) {
                          const t = n[e];
                          for (const e of t.selectedOptions) e.selected = !1;
                          for (const e of a.selectedOptions) t.options[e.index].selected = !0
                      }
                      for (const t of e.querySelectorAll('input[type="password"]')) t.value = "";
                      return new ae(e, this.headSnapshot)
                  }
                  get headElement() {
                      return this.headSnapshot.element
                  }
                  get rootLocation() {
                      var e;
                      return p(null !== (e = this.getSetting("root")) && void 0 !== e ? e : "/")
                  }
                  get cacheControlValue() {
                      return this.getSetting("cache-control")
                  }
                  get isPreviewable() {
                      return "no-preview" != this.cacheControlValue
                  }
                  get isCacheable() {
                      return "no-cache" != this.cacheControlValue
                  }
                  get isVisitable() {
                      return "reload" != this.getSetting("visit-control")
                  }
                  getSetting(e) {
                      return this.headSnapshot.getMetaValue(`turbo-${e}`)
                  }
              }! function(e) {
                  e.visitStart = "visitStart", e.requestStart = "requestStart", e.requestEnd = "requestEnd", e.visitEnd = "visitEnd"
              }(c || (c = {})),
              function(e) {
                  e.initialized = "initialized", e.started = "started", e.canceled = "canceled", e.failed = "failed", e.completed = "completed"
              }(u || (u = {}));
              const re = {
                  action: "advance",
                  historyChanged: !1,
                  visitCachedSnapshot: () => {},
                  willRender: !0,
                  updateHistory: !0,
                  shouldCacheSnapshot: !0,
                  acceptsStreamResponse: !1
              };
              var ie, se;
              ! function(e) {
                  e[e.networkFailure = 0] = "networkFailure", e[e.timeoutFailure = -1] = "timeoutFailure", e[e.contentTypeMismatch = -2] = "contentTypeMismatch"
              }(ie || (ie = {}));
              class oe {
                  constructor(e, t, n, a = {}) {
                      this.identifier = L(), this.timingMetrics = {}, this.followedRedirect = !1, this.historyChanged = !1, this.scrolled = !1, this.shouldCacheSnapshot = !0, this.acceptsStreamResponse = !1, this.snapshotCached = !1, this.state = u.initialized, this.delegate = e, this.location = t, this.restorationIdentifier = n || L();
                      const {
                          action: r,
                          historyChanged: i,
                          referrer: s,
                          snapshot: o,
                          snapshotHTML: l,
                          response: d,
                          visitCachedSnapshot: c,
                          willRender: m,
                          updateHistory: p,
                          shouldCacheSnapshot: h,
                          acceptsStreamResponse: g
                      } = Object.assign(Object.assign({}, re), a);
                      this.action = r, this.historyChanged = i, this.referrer = s, this.snapshot = o, this.snapshotHTML = l, this.response = d, this.isSamePage = this.delegate.locationWithActionIsSamePage(this.location, this.action), this.visitCachedSnapshot = c, this.willRender = m, this.updateHistory = p, this.scrolled = !m, this.shouldCacheSnapshot = h, this.acceptsStreamResponse = g
                  }
                  get adapter() {
                      return this.delegate.adapter
                  }
                  get view() {
                      return this.delegate.view
                  }
                  get history() {
                      return this.delegate.history
                  }
                  get restorationData() {
                      return this.history.getRestorationDataForIdentifier(this.restorationIdentifier)
                  }
                  get silent() {
                      return this.isSamePage
                  }
                  start() {
                      this.state == u.initialized && (this.recordTimingMetric(c.visitStart), this.state = u.started, this.adapter.visitStarted(this), this.delegate.visitStarted(this))
                  }
                  cancel() {
                      this.state == u.started && (this.request && this.request.cancel(), this.cancelRender(), this.state = u.canceled)
                  }
                  complete() {
                      this.state == u.started && (this.recordTimingMetric(c.visitEnd), this.state = u.completed, this.followRedirect(), this.followedRedirect || (this.adapter.visitCompleted(this), this.delegate.visitCompleted(this)))
                  }
                  fail() {
                      this.state == u.started && (this.state = u.failed, this.adapter.visitFailed(this))
                  }
                  changeHistory() {
                      var e;
                      if (!this.historyChanged && this.updateHistory) {
                          const t = A(this.location.href === (null === (e = this.referrer) || void 0 === e ? void 0 : e.href) ? "replace" : this.action);
                          this.history.update(t, this.location, this.restorationIdentifier), this.historyChanged = !0
                      }
                  }
                  issueRequest() {
                      this.hasPreloadedResponse() ? this.simulateRequest() : this.shouldIssueRequest() && !this.request && (this.request = new R(this, o.get, this.location), this.request.perform())
                  }
                  simulateRequest() {
                      this.response && (this.startRequest(), this.recordResponse(), this.finishRequest())
                  }
                  startRequest() {
                      this.recordTimingMetric(c.requestStart), this.adapter.visitRequestStarted(this)
                  }
                  recordResponse(e = this.response) {
                      if (this.response = e, e) {
                          const {
                              statusCode: t
                          } = e;
                          le(t) ? this.adapter.visitRequestCompleted(this) : this.adapter.visitRequestFailedWithStatusCode(this, t)
                      }
                  }
                  finishRequest() {
                      this.recordTimingMetric(c.requestEnd), this.adapter.visitRequestFinished(this)
                  }
                  loadResponse() {
                      if (this.response) {
                          const {
                              statusCode: e,
                              responseHTML: t
                          } = this.response;
                          this.render((async () => {
                              this.shouldCacheSnapshot && this.cacheSnapshot(), this.view.renderPromise && await this.view.renderPromise, le(e) && null != t ? (await this.view.renderPage(ae.fromHTMLString(t), !1, this.willRender, this), this.performScroll(), this.adapter.visitRendered(this), this.complete()) : (await this.view.renderError(ae.fromHTMLString(t), this), this.adapter.visitRendered(this), this.fail())
                          }))
                      }
                  }
                  getCachedSnapshot() {
                      const e = this.view.getCachedSnapshotForLocation(this.location) || this.getPreloadedSnapshot();
                      if (e && (!h(this.location) || e.hasAnchor(h(this.location))) && ("restore" == this.action || e.isPreviewable)) return e
                  }
                  getPreloadedSnapshot() {
                      if (this.snapshotHTML) return ae.fromHTMLString(this.snapshotHTML)
                  }
                  hasCachedSnapshot() {
                      return null != this.getCachedSnapshot()
                  }
                  loadCachedSnapshot() {
                      const e = this.getCachedSnapshot();
                      if (e) {
                          const t = this.shouldIssueRequest();
                          this.render((async () => {
                              this.cacheSnapshot(), this.isSamePage ? this.adapter.visitRendered(this) : (this.view.renderPromise && await this.view.renderPromise, await this.view.renderPage(e, t, this.willRender, this), this.performScroll(), this.adapter.visitRendered(this), t || this.complete())
                          }))
                      }
                  }
                  followRedirect() {
                      var e;
                      this.redirectedToLocation && !this.followedRedirect && (null === (e = this.response) || void 0 === e ? void 0 : e.redirected) && (this.adapter.visitProposedToLocation(this.redirectedToLocation, {
                          action: "replace",
                          response: this.response,
                          shouldCacheSnapshot: !1,
                          willRender: !1
                      }), this.followedRedirect = !0)
                  }
                  goToSamePageAnchor() {
                      this.isSamePage && this.render((async () => {
                          this.cacheSnapshot(), this.performScroll(), this.changeHistory(), this.adapter.visitRendered(this)
                      }))
                  }
                  prepareRequest(e) {
                      this.acceptsStreamResponse && e.acceptResponseType(q.contentType)
                  }
                  requestStarted() {
                      this.startRequest()
                  }
                  requestPreventedHandlingResponse(e, t) {}
                  async requestSucceededWithResponse(e, t) {
                      const n = await t.responseHTML,
                          {
                              redirected: a,
                              statusCode: r
                          } = t;
                      null == n ? this.recordResponse({
                          statusCode: ie.contentTypeMismatch,
                          redirected: a
                      }) : (this.redirectedToLocation = t.redirected ? t.location : void 0, this.recordResponse({
                          statusCode: r,
                          responseHTML: n,
                          redirected: a
                      }))
                  }
                  async requestFailedWithResponse(e, t) {
                      const n = await t.responseHTML,
                          {
                              redirected: a,
                              statusCode: r
                          } = t;
                      null == n ? this.recordResponse({
                          statusCode: ie.contentTypeMismatch,
                          redirected: a
                      }) : this.recordResponse({
                          statusCode: r,
                          responseHTML: n,
                          redirected: a
                      })
                  }
                  requestErrored(e, t) {
                      this.recordResponse({
                          statusCode: ie.networkFailure,
                          redirected: !1
                      })
                  }
                  requestFinished() {
                      this.finishRequest()
                  }
                  performScroll() {
                      this.scrolled || this.view.forceReloaded || ("restore" == this.action ? this.scrollToRestoredPosition() || this.scrollToAnchor() || this.view.scrollToTop() : this.scrollToAnchor() || this.view.scrollToTop(), this.isSamePage && this.delegate.visitScrolledToSamePageLocation(this.view.lastRenderedLocation, this.location), this.scrolled = !0)
                  }
                  scrollToRestoredPosition() {
                      const {
                          scrollPosition: e
                      } = this.restorationData;
                      if (e) return this.view.scrollToPosition(e), !0
                  }
                  scrollToAnchor() {
                      const e = h(this.location);
                      if (null != e) return this.view.scrollToAnchor(e), !0
                  }
                  recordTimingMetric(e) {
                      this.timingMetrics[e] = (new Date).getTime()
                  }
                  getTimingMetrics() {
                      return Object.assign({}, this.timingMetrics)
                  }
                  getHistoryMethodForAction(e) {
                      switch (e) {
                          case "replace":
                              return history.replaceState;
                          case "advance":
                          case "restore":
                              return history.pushState
                      }
                  }
                  hasPreloadedResponse() {
                      return "object" == typeof this.response
                  }
                  shouldIssueRequest() {
                      return !this.isSamePage && ("restore" == this.action ? !this.hasCachedSnapshot() : this.willRender)
                  }
                  cacheSnapshot() {
                      this.snapshotCached || (this.view.cacheSnapshot(this.snapshot).then((e => e && this.visitCachedSnapshot(e))), this.snapshotCached = !0)
                  }
                  async render(e) {
                      this.cancelRender(), await new Promise((e => {
                          this.frame = requestAnimationFrame((() => e()))
                      })), await e(), delete this.frame
                  }
                  cancelRender() {
                      this.frame && (cancelAnimationFrame(this.frame), delete this.frame)
                  }
              }

              function le(e) {
                  return e >= 200 && e < 300
              }
              /* class de {
                  constructor(e) {
                      this.progressBar = new X, this.showProgressBar = () => {
                          this.progressBar.show()
                      }, this.session = e
                  }
                  visitProposedToLocation(e, t) {
                      this.navigator.startVisit(e, (null == t ? void 0 : t.restorationIdentifier) || L(), t)
                  }
                  visitStarted(e) {
                      this.location = e.location, e.loadCachedSnapshot(), e.issueRequest(), e.goToSamePageAnchor()
                  }
                  visitRequestStarted(e) {
                      this.progressBar.setValue(0), e.hasCachedSnapshot() || "restore" != e.action ? this.showVisitProgressBarAfterDelay() : this.showProgressBar()
                  }
                  visitRequestCompleted(e) {
                      e.loadResponse()
                  }
                  visitRequestFailedWithStatusCode(e, t) {
                      switch (t) {
                          case ie.networkFailure:
                          case ie.timeoutFailure:
                          case ie.contentTypeMismatch:
                              return this.reload({
                                  reason: "request_failed",
                                  context: {
                                      statusCode: t
                                  }
                              });
                          default:
                              return e.loadResponse()
                      }
                  }
                  visitRequestFinished(e) {
                      this.progressBar.setValue(1), this.hideVisitProgressBar()
                  }
                  visitCompleted(e) {}
                  pageInvalidated(e) {
                      this.reload(e)
                  }
                  visitFailed(e) {}
                  visitRendered(e) {}
                  formSubmissionStarted(e) {
                      this.progressBar.setValue(0), this.showFormProgressBarAfterDelay()
                  }
                  formSubmissionFinished(e) {
                      this.progressBar.setValue(1), this.hideFormProgressBar()
                  }
                  showVisitProgressBarAfterDelay() {
                      this.visitProgressBarTimeout = window.setTimeout(this.showProgressBar, this.session.progressBarDelay)
                  }
                  hideVisitProgressBar() {
                      this.progressBar.hide(), null != this.visitProgressBarTimeout && (window.clearTimeout(this.visitProgressBarTimeout), delete this.visitProgressBarTimeout)
                  }
                  showFormProgressBarAfterDelay() {
                      null == this.formProgressBarTimeout && (this.formProgressBarTimeout = window.setTimeout(this.showProgressBar, this.session.progressBarDelay))
                  }
                  hideFormProgressBar() {
                      this.progressBar.hide(), null != this.formProgressBarTimeout && (window.clearTimeout(this.formProgressBarTimeout), delete this.formProgressBarTimeout)
                  }
                  reload(e) {
                      var t;
                      k("turbo:reload", {
                          detail: e
                      }), window.location.href = (null === (t = this.location) || void 0 === t ? void 0 : t.toString()) || window.location.href
                  }
                  get navigator() {
                      return this.session.navigator
                  }
              } */
              class ce {
                  constructor() {
                      this.selector = "[data-turbo-temporary]", this.deprecatedSelector = "[data-turbo-cache=false]", this.started = !1, this.removeTemporaryElements = e => {
                          for (const e of this.temporaryElements) e.remove()
                      }
                  }
                  start() {
                      this.started || (this.started = !0, addEventListener("turbo:before-cache", this.removeTemporaryElements, !1))
                  }
                  stop() {
                      this.started && (this.started = !1, removeEventListener("turbo:before-cache", this.removeTemporaryElements, !1))
                  }
                  get temporaryElements() {
                      return [...document.querySelectorAll(this.selector), ...this.temporaryElementsWithDeprecation]
                  }
                  get temporaryElementsWithDeprecation() {
                      const e = document.querySelectorAll(this.deprecatedSelector);
                      return e.length && console.warn(`The ${this.deprecatedSelector} selector is deprecated and will be removed in a future version. Use ${this.selector} instead.`), [...e]
                  }
              }
              class ue {
                  constructor(e, t) {
                      this.session = e, this.element = t, this.linkInterceptor = new V(this, t), this.formSubmitObserver = new H(this, t)
                  }
                  start() {
                      this.linkInterceptor.start(), this.formSubmitObserver.start()
                  }
                  stop() {
                      this.linkInterceptor.stop(), this.formSubmitObserver.stop()
                  }
                  shouldInterceptLinkClick(e, t, n) {
                      return this.shouldRedirect(e)
                  }
                  linkClickIntercepted(e, t, n) {
                      const a = this.findFrameElement(e);
                      a && a.delegate.linkClickIntercepted(e, t, n)
                  }
                  willSubmitForm(e, t) {
                      return null == e.closest("turbo-frame") && this.shouldSubmit(e, t) && this.shouldRedirect(e, t)
                  }
                  formSubmitted(e, t) {
                      const n = this.findFrameElement(e, t);
                      n && n.delegate.formSubmitted(e, t)
                  }
                  shouldSubmit(e, t) {
                      var n;
                      const a = g(e, t),
                          r = this.element.ownerDocument.querySelector('meta[name="turbo-root"]'),
                          i = p(null !== (n = null == r ? void 0 : r.content) && void 0 !== n ? n : "/");
                      return this.shouldRedirect(e, t) && w(a, i)
                  }
                  shouldRedirect(e, t) {
                      if (e instanceof HTMLFormElement ? this.session.submissionIsNavigatable(e, t) : this.session.elementIsNavigatable(e)) {
                          const n = this.findFrameElement(e, t);
                          return !!n && n != e.closest("turbo-frame")
                      }
                      return !1
                  }
                  findFrameElement(e, t) {
                      const n = (null == t ? void 0 : t.getAttribute("data-turbo-frame")) || e.getAttribute("data-turbo-frame");
                      if (n && "_top" != n) {
                          const e = this.element.querySelector(`#${n}:not([disabled])`);
                          if (e instanceof m) return e
                      }
                  }
              }
              class me {
                  constructor(e) {
                      this.restorationIdentifier = L(), this.restorationData = {}, this.started = !1, this.pageLoaded = !1, this.onPopState = e => {
                          if (this.shouldHandlePopState()) {
                              const {
                                  turbo: t
                              } = e.state || {};
                              if (t) {
                                  this.location = new URL(window.location.href);
                                  const {
                                      restorationIdentifier: e
                                  } = t;
                                  this.restorationIdentifier = e, this.delegate.historyPoppedToLocationWithRestorationIdentifier(this.location, e)
                              }
                          }
                      }, this.onPageLoad = async e => {
                          await Promise.resolve(), this.pageLoaded = !0
                      }, this.delegate = e
                  }
                  start() {
                      this.started || (addEventListener("popstate", this.onPopState, !1), addEventListener("load", this.onPageLoad, !1), this.started = !0, this.replace(new URL(window.location.href)))
                  }
                  stop() {
                      this.started && (removeEventListener("popstate", this.onPopState, !1), removeEventListener("load", this.onPageLoad, !1), this.started = !1)
                  }
                  push(e, t) {
                      this.update(history.pushState, e, t)
                  }
                  replace(e, t) {
                      this.update(history.replaceState, e, t)
                  }
                  update(e, t, n = L()) {
                      const a = {
                          turbo: {
                              restorationIdentifier: n
                          }
                      };
                      e.call(history, a, "", t.href), this.location = t, this.restorationIdentifier = n
                  }
                  getRestorationDataForIdentifier(e) {
                      return this.restorationData[e] || {}
                  }
                  updateRestorationData(e) {
                      const {
                          restorationIdentifier: t
                      } = this, n = this.restorationData[t];
                      this.restorationData[t] = Object.assign(Object.assign({}, n), e)
                  }
                  assumeControlOfScrollRestoration() {
                      var e;
                      this.previousScrollRestoration || (this.previousScrollRestoration = null !== (e = history.scrollRestoration) && void 0 !== e ? e : "auto", history.scrollRestoration = "manual")
                  }
                  relinquishControlOfScrollRestoration() {
                      this.previousScrollRestoration && (history.scrollRestoration = this.previousScrollRestoration, delete this.previousScrollRestoration)
                  }
                  shouldHandlePopState() {
                      return this.pageIsLoaded()
                  }
                  pageIsLoaded() {
                      return this.pageLoaded || "complete" == document.readyState
                  }
              }
              class pe {
                  constructor(e) {
                      this.delegate = e
                  }
                  proposeVisit(e, t = {}) {
                      this.delegate.allowsVisitingLocationWithAction(e, t.action) && (w(e, this.view.snapshot.rootLocation) ? this.delegate.visitProposedToLocation(e, t) : window.location.href = e.toString())
                  }
                  startVisit(e, t, n = {}) {
                      this.stop(), this.currentVisit = new oe(this, p(e), t, Object.assign({
                          referrer: this.location
                      }, n)), this.currentVisit.start()
                  }
                  submitForm(e, t) {
                      this.stop(), this.formSubmission = new N(this, e, t, !0), this.formSubmission.start()
                  }
                  stop() {
                      this.formSubmission && (this.formSubmission.stop(), delete this.formSubmission), this.currentVisit && (this.currentVisit.cancel(), delete this.currentVisit)
                  }
                  get adapter() {
                      return this.delegate.adapter
                  }
                  get view() {
                      return this.delegate.view
                  }
                  get history() {
                      return this.delegate.history
                  }
                  formSubmissionStarted(e) {
                      "function" == typeof this.adapter.formSubmissionStarted && this.adapter.formSubmissionStarted(e)
                  }
                  async formSubmissionSucceededWithResponse(e, t) {
                      if (e == this.formSubmission) {
                          const n = await t.responseHTML;
                          if (n) {
                              const a = e.isSafe;
                              a || this.view.clearSnapshotCache();
                              const {
                                  statusCode: r,
                                  redirected: i
                              } = t, s = {
                                  action: this.getActionForFormSubmission(e),
                                  shouldCacheSnapshot: a,
                                  response: {
                                      statusCode: r,
                                      responseHTML: n,
                                      redirected: i
                                  }
                              };
                              this.proposeVisit(t.location, s)
                          }
                      }
                  }
                  async formSubmissionFailedWithResponse(e, t) {
                      const n = await t.responseHTML;
                      if (n) {
                          const e = ae.fromHTMLString(n);
                          t.serverError ? await this.view.renderError(e, this.currentVisit) : await this.view.renderPage(e, !1, !0, this.currentVisit), this.view.scrollToTop(), this.view.clearSnapshotCache()
                      }
                  }
                  formSubmissionErrored(e, t) {
                      console.error(t)
                  }
                  formSubmissionFinished(e) {
                      "function" == typeof this.adapter.formSubmissionFinished && this.adapter.formSubmissionFinished(e)
                  }
                  visitStarted(e) {
                      this.delegate.visitStarted(e)
                  }
                  visitCompleted(e) {
                      this.delegate.visitCompleted(e)
                  }
                  locationWithActionIsSamePage(e, t) {
                      const n = h(e),
                          a = h(this.view.lastRenderedLocation),
                          r = "restore" === t && void 0 === n;
                      return "replace" !== t && y(e) === y(this.view.lastRenderedLocation) && (r || null != n && n !== a)
                  }
                  visitScrolledToSamePageLocation(e, t) {
                      this.delegate.visitScrolledToSamePageLocation(e, t)
                  }
                  get location() {
                      return this.history.location
                  }
                  get restorationIdentifier() {
                      return this.history.restorationIdentifier
                  }
                  getActionForFormSubmission({
                      submitter: e,
                      formElement: t
                  }) {
                      return P(e, t) || "advance"
                  }
              }! function(e) {
                  e[e.initial = 0] = "initial", e[e.loading = 1] = "loading", e[e.interactive = 2] = "interactive", e[e.complete = 3] = "complete"
              }(se || (se = {}));
              class he {
                  constructor(e) {
                      this.stage = se.initial, this.started = !1, this.interpretReadyState = () => {
                          const {
                              readyState: e
                          } = this;
                          "interactive" == e ? this.pageIsInteractive() : "complete" == e && this.pageIsComplete()
                      }, this.pageWillUnload = () => {
                          this.delegate.pageWillUnload()
                      }, this.delegate = e
                  }
                  start() {
                      this.started || (this.stage == se.initial && (this.stage = se.loading), document.addEventListener("readystatechange", this.interpretReadyState, !1), addEventListener("pagehide", this.pageWillUnload, !1), this.started = !0)
                  }
                  stop() {
                      this.started && (document.removeEventListener("readystatechange", this.interpretReadyState, !1), removeEventListener("pagehide", this.pageWillUnload, !1), this.started = !1)
                  }
                  pageIsInteractive() {
                      this.stage == se.loading && (this.stage = se.interactive, this.delegate.pageBecameInteractive())
                  }
                  pageIsComplete() {
                      this.pageIsInteractive(), this.stage == se.interactive && (this.stage = se.complete, this.delegate.pageLoaded())
                  }
                  get readyState() {
                      return document.readyState
                  }
              }
              class ge {
                  constructor(e) {
                      this.started = !1, this.onScroll = () => {
                          this.updatePosition({
                              x: window.pageXOffset,
                              y: window.pageYOffset
                          })
                      }, this.delegate = e
                  }
                  start() {
                      this.started || (addEventListener("scroll", this.onScroll, !1), this.onScroll(), this.started = !0)
                  }
                  stop() {
                      this.started && (removeEventListener("scroll", this.onScroll, !1), this.started = !1)
                  }
                  updatePosition(e) {
                      this.delegate.scrollPositionChanged(e)
                  }
              }
              class fe {
                  render({
                      fragment: e
                  }) {
                      K.preservingPermanentElements(this, function(e) {
                          const t = J(document.documentElement),
                              n = {};
                          for (const a of t) {
                              const {
                                  id: t
                              } = a;
                              for (const r of e.querySelectorAll("turbo-stream")) {
                                  const e = B(r.templateElement.content, t);
                                  e && (n[t] = [a, e])
                              }
                          }
                          return n
                      }(e), (() => document.documentElement.appendChild(e)))
                  }
                  enteringBardo(e, t) {
                      t.replaceWith(e.cloneNode(!0))
                  }
                  leavingBardo() {}
              }
              class ve {
                  constructor(e) {
                      this.sources = new Set, this.started = !1, this.inspectFetchResponse = e => {
                          const t = function(e) {
                              var t;
                              const n = null === (t = e.detail) || void 0 === t ? void 0 : t.fetchResponse;
                              if (n instanceof $) return n
                          }(e);
                          t && function(e) {
                              var t;
                              const n = null !== (t = e.contentType) && void 0 !== t ? t : "";
                              return n.startsWith(q.contentType)
                          }(t) && (e.preventDefault(), this.receiveMessageResponse(t))
                      }, this.receiveMessageEvent = e => {
                          this.started && "string" == typeof e.data && this.receiveMessageHTML(e.data)
                      }, this.delegate = e
                  }
                  start() {
                      this.started || (this.started = !0, addEventListener("turbo:before-fetch-response", this.inspectFetchResponse, !1))
                  }
                  stop() {
                      this.started && (this.started = !1, removeEventListener("turbo:before-fetch-response", this.inspectFetchResponse, !1))
                  }
                  connectStreamSource(e) {
                      this.streamSourceIsConnected(e) || (this.sources.add(e), e.addEventListener("message", this.receiveMessageEvent, !1))
                  }
                  disconnectStreamSource(e) {
                      this.streamSourceIsConnected(e) && (this.sources.delete(e), e.removeEventListener("message", this.receiveMessageEvent, !1))
                  }
                  streamSourceIsConnected(e) {
                      return this.sources.has(e)
                  }
                  async receiveMessageResponse(e) {
                      const t = await e.responseHTML;
                      t && this.receiveMessageHTML(t)
                  }
                  receiveMessageHTML(e) {
                      this.delegate.receivedMessageFromStream(q.wrap(e))
                  }
              }
              class we extends Q {
                  static renderElement(e, t) {
                      const {
                          documentElement: n,
                          body: a
                      } = document;
                      n.replaceChild(t, a)
                  }
                  async render() {
                      this.replaceHeadAndBody(), this.activateScriptElements()
                  }
                  replaceHeadAndBody() {
                      const {
                          documentElement: e,
                          head: t
                      } = document;
                      e.replaceChild(this.newHead, t), this.renderElement(this.currentElement, this.newElement)
                  }
                  activateScriptElements() {
                      for (const e of this.scriptElements) {
                          const t = e.parentNode;
                          if (t) {
                              const n = _(e);
                              t.replaceChild(n, e)
                          }
                      }
                  }
                  get newHead() {
                      return this.newSnapshot.headSnapshot.element
                  }
                  get scriptElements() {
                      return document.documentElement.querySelectorAll("script")
                  }
              }
              class ye extends Q {
                  static renderElement(e, t) {
                      document.body && t instanceof HTMLBodyElement ? document.body.replaceWith(t) : document.documentElement.appendChild(t)
                  }
                  get shouldRender() {
                      return this.newSnapshot.isVisitable && this.trackedElementsAreIdentical
                  }
                  get reloadReason() {
                      return this.newSnapshot.isVisitable ? this.trackedElementsAreIdentical ? void 0 : {
                          reason: "tracked_element_mismatch"
                      } : {
                          reason: "turbo_visit_control_is_reload"
                      }
                  }
                  async prepareToRender() {
                      await this.mergeHead()
                  }
                  async render() {
                      this.willRender && await this.replaceBody()
                  }
                  finishRendering() {
                      super.finishRendering(), this.isPreview || this.focusFirstAutofocusableElement()
                  }
                  get currentHeadSnapshot() {
                      return this.currentSnapshot.headSnapshot
                  }
                  get newHeadSnapshot() {
                      return this.newSnapshot.headSnapshot
                  }
                  get newElement() {
                      return this.newSnapshot.element
                  }
                  async mergeHead() {
                      const e = this.mergeProvisionalElements(),
                          t = this.copyNewHeadStylesheetElements();
                      this.copyNewHeadScriptElements(), await e, await t
                  }
                  async replaceBody() {
                      await this.preservingPermanentElements((async () => {
                          this.activateNewBody(), await this.assignNewBody()
                      }))
                  }
                  get trackedElementsAreIdentical() {
                      return this.currentHeadSnapshot.trackedElementSignature == this.newHeadSnapshot.trackedElementSignature
                  }
                  async copyNewHeadStylesheetElements() {
                      const e = [];
                      for (const t of this.newHeadStylesheetElements) e.push(x(t)), document.head.appendChild(t);
                      await Promise.all(e)
                  }
                  copyNewHeadScriptElements() {
                      for (const e of this.newHeadScriptElements) document.head.appendChild(_(e))
                  }
                  async mergeProvisionalElements() {
                      const e = [...this.newHeadProvisionalElements];
                      for (const t of this.currentHeadProvisionalElements) this.isCurrentElementInElementList(t, e) || document.head.removeChild(t);
                      for (const t of e) document.head.appendChild(t)
                  }
                  isCurrentElementInElementList(e, t) {
                      for (const [n, a] of t.entries()) {
                          if ("TITLE" == e.tagName) {
                              if ("TITLE" != a.tagName) continue;
                              if (e.innerHTML == a.innerHTML) return t.splice(n, 1), !0
                          }
                          if (a.isEqualNode(e)) return t.splice(n, 1), !0
                      }
                      return !1
                  }
                  removeCurrentHeadProvisionalElements() {
                      for (const e of this.currentHeadProvisionalElements) document.head.removeChild(e)
                  }
                  copyNewHeadProvisionalElements() {
                      for (const e of this.newHeadProvisionalElements) document.head.appendChild(e)
                  }
                  activateNewBody() {
                      document.adoptNode(this.newElement), this.activateNewBodyScriptElements()
                  }
                  activateNewBodyScriptElements() {
                      for (const e of this.newBodyScriptElements) {
                          const t = _(e);
                          e.replaceWith(t)
                      }
                  }
                  async assignNewBody() {
                      await this.renderElement(this.currentElement, this.newElement)
                  }
                  get newHeadStylesheetElements() {
                      return this.newHeadSnapshot.getStylesheetElementsNotInSnapshot(this.currentHeadSnapshot)
                  }
                  get newHeadScriptElements() {
                      return this.newHeadSnapshot.getScriptElementsNotInSnapshot(this.currentHeadSnapshot)
                  }
                  get currentHeadProvisionalElements() {
                      return this.currentHeadSnapshot.provisionalElements
                  }
                  get newHeadProvisionalElements() {
                      return this.newHeadSnapshot.provisionalElements
                  }
                  get newBodyScriptElements() {
                      return this.newElement.querySelectorAll("script")
                  }
              }
              class be {
                  constructor(e) {
                      this.keys = [], this.snapshots = {}, this.size = e
                  }
                  has(e) {
                      return b(e) in this.snapshots
                  }
                  get(e) {
                      if (this.has(e)) {
                          const t = this.read(e);
                          return this.touch(e), t
                      }
                  }
                  put(e, t) {
                      return this.write(e, t), this.touch(e), t
                  }
                  clear() {
                      this.snapshots = {}
                  }
                  read(e) {
                      return this.snapshots[b(e)]
                  }
                  write(e, t) {
                      this.snapshots[b(e)] = t
                  }
                  touch(e) {
                      const t = b(e),
                          n = this.keys.indexOf(t);
                      n > -1 && this.keys.splice(n, 1), this.keys.unshift(t), this.trim()
                  }
                  trim() {
                      for (const e of this.keys.splice(this.size)) delete this.snapshots[e]
                  }
              }
              class $e extends z {
                  constructor() {
                      super(...arguments), this.snapshotCache = new be(10), this.lastRenderedLocation = new URL(location.href), this.forceReloaded = !1
                  }
                  renderPage(e, t = !1, n = !0, a) {
                      const r = new ye(this.snapshot, e, ye.renderElement, t, n);
                      return r.shouldRender ? null == a || a.changeHistory() : this.forceReloaded = !0, this.render(r)
                  }
                  renderError(e, t) {
                      null == t || t.changeHistory();
                      const n = new we(this.snapshot, e, we.renderElement, !1);
                      return this.render(n)
                  }
                  clearSnapshotCache() {
                      this.snapshotCache.clear()
                  }
                  async cacheSnapshot(e = this.snapshot) {
                      if (e.isCacheable) {
                          this.delegate.viewWillCacheSnapshot();
                          const {
                              lastRenderedLocation: t
                          } = this;
                          await new Promise((e => setTimeout((() => e()), 0)));
                          const n = e.clone();
                          return this.snapshotCache.put(t, n), n
                      }
                  }
                  getCachedSnapshotForLocation(e) {
                      return this.snapshotCache.get(e)
                  }
                  get snapshot() {
                      return ae.fromElement(this.element)
                  }
              }
              class _e {
                  constructor(e) {
                      this.selector = "a[data-turbo-preload]", this.delegate = e
                  }
                  get snapshotCache() {
                      return this.delegate.navigator.view.snapshotCache
                  }
                  start() {
                      if ("loading" === document.readyState) return document.addEventListener("DOMContentLoaded", (() => {
                          this.preloadOnLoadLinksForView(document.body)
                      }));
                      this.preloadOnLoadLinksForView(document.body)
                  }
                  preloadOnLoadLinksForView(e) {
                      for (const t of e.querySelectorAll(this.selector)) this.preloadURL(t)
                  }
                  async preloadURL(e) {
                      const t = new URL(e.href);
                      if (!this.snapshotCache.has(t)) try {
                          const e = await fetch(t.toString(), {
                                  headers: {
                                      "VND.PREFETCH": "true",
                                      Accept: "text/html"
                                  }
                              }),
                              n = await e.text(),
                              a = ae.fromHTMLString(n);
                          this.snapshotCache.put(t, a)
                      } catch (e) {}
                  }
              }

              function ke(e) {
                  Object.defineProperties(e, Se)
              }
              const Se = {
                  absoluteURL: {
                      get() {
                          return this.toString()
                      }
                  }
              };
              const Ce = {
                      after() {
                          this.targetElements.forEach((e => {
                              var t;
                              return null === (t = e.parentElement) || void 0 === t ? void 0 : t.insertBefore(this.templateContent, e.nextSibling)
                          }))
                      },
                      append() {
                          this.removeDuplicateTargetChildren(), this.targetElements.forEach((e => e.append(this.templateContent)))
                      },
                      before() {
                          this.targetElements.forEach((e => {
                              var t;
                              return null === (t = e.parentElement) || void 0 === t ? void 0 : t.insertBefore(this.templateContent, e)
                          }))
                      },
                      prepend() {
                          this.removeDuplicateTargetChildren(), this.targetElements.forEach((e => e.prepend(this.templateContent)))
                      },
                      remove() {
                          this.targetElements.forEach((e => e.remove()))
                      },
                      replace() {
                          this.targetElements.forEach((e => e.replaceWith(this.templateContent)))
                      },
                      update() {
                          this.targetElements.forEach((e => {
                              e.innerHTML = "", e.append(this.templateContent)
                          }))
                      }
                  },
                  Me = new class {
                      /* constructor() {
                          this.navigator = new pe(this), this.history = new me(this), this.preloader = new _e(this), this.view = new $e(this, document.documentElement), this.adapter = new de(this), this.pageObserver = new he(this), this.cacheObserver = new ce, this.linkClickObserver = new U(this, window), this.formSubmitObserver = new H(this, document), this.scrollObserver = new ge(this), this.streamObserver = new ve(this), this.formLinkClickObserver = new G(this, document.documentElement), this.frameRedirector = new ue(this, document.documentElement), this.streamMessageRenderer = new fe, this.drive = !0, this.enabled = !0, this.progressBarDelay = 500, this.started = !1, this.formMode = "on"
                      }
                      start() {
                          this.started || (this.pageObserver.start(), this.cacheObserver.start(), this.formLinkClickObserver.start(), this.linkClickObserver.start(), this.formSubmitObserver.start(), this.scrollObserver.start(), this.streamObserver.start(), this.frameRedirector.start(), this.history.start(), this.preloader.start(), this.started = !0, this.enabled = !0)
                      }
                      disable() {
                          this.enabled = !1
                      }
                      stop() {
                          this.started && (this.pageObserver.stop(), this.cacheObserver.stop(), this.formLinkClickObserver.stop(), this.linkClickObserver.stop(), this.formSubmitObserver.stop(), this.scrollObserver.stop(), this.streamObserver.stop(), this.frameRedirector.stop(), this.history.stop(), this.started = !1)
                      }
                      registerAdapter(e) {
                          this.adapter = e
                      }
                      visit(e, t = {}) {
                          const n = t.frame ? document.getElementById(t.frame) : null;
                          n instanceof m ? (n.src = e.toString(), n.loaded) : this.navigator.proposeVisit(p(e), t)
                      }
                      connectStreamSource(e) {
                          this.streamObserver.connectStreamSource(e)
                      }
                      disconnectStreamSource(e) {
                          this.streamObserver.disconnectStreamSource(e)
                      }
                      renderStreamMessage(e) {
                          this.streamMessageRenderer.render(q.wrap(e))
                      }
                      clearCache() {
                          this.view.clearSnapshotCache()
                      }
                      setProgressBarDelay(e) {
                          this.progressBarDelay = e
                      }
                      setFormMode(e) {
                          this.formMode = e
                      }
                      get location() {
                          return this.history.location
                      }
                      get restorationIdentifier() {
                          return this.history.restorationIdentifier
                      }
                      historyPoppedToLocationWithRestorationIdentifier(e, t) {
                          this.enabled ? this.navigator.startVisit(e, t, {
                              action: "restore",
                              historyChanged: !0
                          }) : this.adapter.pageInvalidated({
                              reason: "turbo_disabled"
                          })
                      }
                      scrollPositionChanged(e) {
                          this.history.updateRestorationData({
                              scrollPosition: e
                          })
                      }
                      willSubmitFormLinkToLocation(e, t) {
                          return this.elementIsNavigatable(e) && w(t, this.snapshot.rootLocation)
                      }
                      submittedFormLinkToLocation() {}
                      willFollowLinkToLocation(e, t, n) {
                          return this.elementIsNavigatable(e) && w(t, this.snapshot.rootLocation) && this.applicationAllowsFollowingLinkToLocation(e, t, n)
                      }
                      followedLinkToLocation(e, t) {
                          const n = this.getActionForLink(e),
                              a = e.hasAttribute("data-turbo-stream");
                          this.visit(t.href, {
                              action: n,
                              acceptsStreamResponse: a
                          })
                      }
                      allowsVisitingLocationWithAction(e, t) {
                          return this.locationWithActionIsSamePage(e, t) || this.applicationAllowsVisitingLocation(e)
                      }
                      visitProposedToLocation(e, t) {
                          ke(e), this.adapter.visitProposedToLocation(e, t)
                      }
                      visitStarted(e) {
                          e.acceptsStreamResponse || D(document.documentElement), ke(e.location), e.silent || this.notifyApplicationAfterVisitingLocation(e.location, e.action)
                      }
                      visitCompleted(e) {
                          E(document.documentElement), this.notifyApplicationAfterPageLoad(e.getTimingMetrics())
                      }
                      locationWithActionIsSamePage(e, t) {
                          return this.navigator.locationWithActionIsSamePage(e, t)
                      }
                      visitScrolledToSamePageLocation(e, t) {
                          this.notifyApplicationAfterVisitingSamePageLocation(e, t)
                      }
                      willSubmitForm(e, t) {
                          const n = g(e, t);
                          return this.submissionIsNavigatable(e, t) && w(p(n), this.snapshot.rootLocation)
                      }
                      formSubmitted(e, t) {
                          this.navigator.submitForm(e, t)
                      }
                      pageBecameInteractive() {
                          this.view.lastRenderedLocation = this.location, this.notifyApplicationAfterPageLoad()
                      }
                      pageLoaded() {
                          this.history.assumeControlOfScrollRestoration()
                      }
                      pageWillUnload() {
                          this.history.relinquishControlOfScrollRestoration()
                      }
                      receivedMessageFromStream(e) {
                          this.renderStreamMessage(e)
                      }
                      viewWillCacheSnapshot() {
                          var e;
                          (null === (e = this.navigator.currentVisit) || void 0 === e ? void 0 : e.silent) || this.notifyApplicationBeforeCachingSnapshot()
                      }
                      allowsImmediateRender({
                          element: e
                      }, t) {
                          const n = this.notifyApplicationBeforeRender(e, t),
                              {
                                  defaultPrevented: a,
                                  detail: {
                                      render: r
                                  }
                              } = n;
                          return this.view.renderer && r && (this.view.renderer.renderElement = r), !a
                      }
                      viewRenderedSnapshot(e, t) {
                          this.view.lastRenderedLocation = this.history.location, this.notifyApplicationAfterRender()
                      }
                      preloadOnLoadLinksForView(e) {
                          this.preloader.preloadOnLoadLinksForView(e)
                      }
                      viewInvalidated(e) {
                          this.adapter.pageInvalidated(e)
                      }
                      frameLoaded(e) {
                          this.notifyApplicationAfterFrameLoad(e)
                      }
                      frameRendered(e, t) {
                          this.notifyApplicationAfterFrameRender(e, t)
                      }
                      applicationAllowsFollowingLinkToLocation(e, t, n) {
                          return !this.notifyApplicationAfterClickingLinkToLocation(e, t, n).defaultPrevented
                      }
                      applicationAllowsVisitingLocation(e) {
                          return !this.notifyApplicationBeforeVisitingLocation(e).defaultPrevented
                      }
                      notifyApplicationAfterClickingLinkToLocation(e, t, n) {
                          return k("turbo:click", {
                              target: e,
                              detail: {
                                  url: t.href,
                                  originalEvent: n
                              },
                              cancelable: !0
                          })
                      }
                      notifyApplicationBeforeVisitingLocation(e) {
                          return k("turbo:before-visit", {
                              detail: {
                                  url: e.href
                              },
                              cancelable: !0
                          })
                      }
                      notifyApplicationAfterVisitingLocation(e, t) {
                          return k("turbo:visit", {
                              detail: {
                                  url: e.href,
                                  action: t
                              }
                          })
                      }
                      notifyApplicationBeforeCachingSnapshot() {
                          return k("turbo:before-cache")
                      }
                      notifyApplicationBeforeRender(e, t) {
                          return k("turbo:before-render", {
                              detail: Object.assign({
                                  newBody: e
                              }, t),
                              cancelable: !0
                          })
                      }
                      notifyApplicationAfterRender() {
                          return k("turbo:render")
                      }
                      notifyApplicationAfterPageLoad(e = {}) {
                          return k("turbo:load", {
                              detail: {
                                  url: this.location.href,
                                  timing: e
                              }
                          })
                      }
                      notifyApplicationAfterVisitingSamePageLocation(e, t) {
                          dispatchEvent(new HashChangeEvent("hashchange", {
                              oldURL: e.toString(),
                              newURL: t.toString()
                          }))
                      }
                      notifyApplicationAfterFrameLoad(e) {
                          return k("turbo:frame-load", {
                              target: e
                          })
                      }
                      notifyApplicationAfterFrameRender(e, t) {
                          return k("turbo:frame-render", {
                              detail: {
                                  fetchResponse: e
                              },
                              target: t,
                              cancelable: !0
                          })
                      }
                      submissionIsNavigatable(e, t) {
                          if ("off" == this.formMode) return !1;
                          {
                              const n = !t || this.elementIsNavigatable(t);
                              return "optin" == this.formMode ? n && null != e.closest('[data-turbo="true"]') : n && this.elementIsNavigatable(e)
                          }
                      }
                      elementIsNavigatable(e) {
                          const t = F(e, "[data-turbo]"),
                              n = F(e, "turbo-frame");
                          return this.drive || n ? !t || "false" != t.getAttribute("data-turbo") : !!t && "true" == t.getAttribute("data-turbo")
                      }
                      getActionForLink(e) {
                          return P(e) || "advance"
                      }
                      get snapshot() {
                          return this.view.snapshot
                      } */
                  },
                  Le = new class {
                      constructor(e) {
                          this.session = e
                      }
                      clear() {
                          this.session.clearCache()
                      }
                      resetCacheControl() {
                          this.setCacheControl("")
                      }
                      exemptPageFromCache() {
                          this.setCacheControl("no-cache")
                      }
                      exemptPageFromPreview() {
                          this.setCacheControl("no-preview")
                      }
                      setCacheControl(e) {
                          ! function(e, t) {
                              let n = O(e);
                              n || (n = document.createElement("meta"), n.setAttribute("name", e), document.head.appendChild(n)), n.setAttribute("content", t)
                          }("turbo-cache-control", e)
                      }
                  }(Me),
                  {
                      navigator: Te
                  } = Me;

              function De() {
                  //Me.start()
              }

              function Ee(e) {
                  Me.registerAdapter(e)
              }

              function xe(e, t) {
                  Me.visit(e, t)
              }

              function Ae(e) {
                  Me.connectStreamSource(e)
              }

              function Pe(e) {
                  Me.disconnectStreamSource(e)
              }

              function Oe(e) {
                  Me.renderStreamMessage(e)
              }

              function Ie() {
                  console.warn("Please replace `Turbo.clearCache()` with `Turbo.cache.clear()`. The top-level function is deprecated and will be removed in a future version of Turbo.`"), Me.clearCache()
              }

              function Fe(e) {
                  Me.setProgressBarDelay(e)
              }

              function Re(e) {
                  N.confirmMethod = e
              }

              function je(e) {
                  Me.setFormMode(e)
              }
              var qe = Object.freeze({
                  __proto__: null,
                  navigator: Te,
                  session: Me,
                  cache: Le,
                  PageRenderer: ye,
                  PageSnapshot: ae,
                  FrameRenderer: Z,
                  start: De,
                  registerAdapter: Ee,
                  visit: xe,
                  connectStreamSource: Ae,
                  disconnectStreamSource: Pe,
                  renderStreamMessage: Oe,
                  clearCache: Ie,
                  setProgressBarDelay: Fe,
                  setConfirmMethod: Re,
                  setFormMode: je,
                  StreamActions: Ce
              });
              class Ne extends Error {}

              function Ye(e) {
                  if (null != e) {
                      const t = document.getElementById(e);
                      if (t instanceof m) return t
                  }
              }

              function Be(e, t) {
                  if (e) {
                      const a = e.getAttribute("src");
                      if (null != a && null != t && (n = t, p(a).href == p(n).href)) throw new Error(`Matching <turbo-frame id="${e.id}"> element has a source URL which references itself`);
                      if (e.ownerDocument !== document && (e = document.importNode(e, !0)), e instanceof m) return e.connectedCallback(), e.disconnectedCallback(), e
                  }
                  var n
              }
              class Je extends HTMLElement {
                  static async renderElement(e) {
                      await e.performAction()
                  }
                  async connectedCallback() {
                      try {
                          await this.render()
                      } catch (e) {
                          console.error(e)
                      } finally {
                          this.disconnect()
                      }
                  }
                  async render() {
                      var e;
                      return null !== (e = this.renderPromise) && void 0 !== e ? e : this.renderPromise = (async () => {
                          const e = this.beforeRenderEvent;
                          this.dispatchEvent(e) && (await S(), await e.detail.render(this))
                      })()
                  }
                  disconnect() {
                      try {
                          this.remove()
                      } catch (e) {}
                  }
                  removeDuplicateTargetChildren() {
                      this.duplicateChildren.forEach((e => e.remove()))
                  }
                  get duplicateChildren() {
                      var e;
                      const t = this.targetElements.flatMap((e => [...e.children])).filter((e => !!e.id)),
                          n = [...(null === (e = this.templateContent) || void 0 === e ? void 0 : e.children) || []].filter((e => !!e.id)).map((e => e.id));
                      return t.filter((e => n.includes(e.id)))
                  }
                  get performAction() {
                      if (this.action) {
                          const e = Ce[this.action];
                          if (e) return e;
                          this.raise("unknown action")
                      }
                      this.raise("action attribute is missing")
                  }
                  get targetElements() {
                      return this.target ? this.targetElementsById : this.targets ? this.targetElementsByQuery : void this.raise("target or targets attribute is missing")
                  }
                  get templateContent() {
                      return this.templateElement.content.cloneNode(!0)
                  }
                  get templateElement() {
                      if (null === this.firstElementChild) {
                          const e = this.ownerDocument.createElement("template");
                          return this.appendChild(e), e
                      }
                      if (this.firstElementChild instanceof HTMLTemplateElement) return this.firstElementChild;
                      this.raise("first child element must be a <template> element")
                  }
                  get action() {
                      return this.getAttribute("action")
                  }
                  get target() {
                      return this.getAttribute("target")
                  }
                  get targets() {
                      return this.getAttribute("targets")
                  }
                  raise(e) {
                      throw new Error(`${this.description}: ${e}`)
                  }
                  get description() {
                      var e, t;
                      return null !== (t = (null !== (e = this.outerHTML.match(/<[^>]+>/)) && void 0 !== e ? e : [])[0]) && void 0 !== t ? t : "<turbo-stream>"
                  }
                  get beforeRenderEvent() {
                      return new CustomEvent("turbo:before-stream-render", {
                          bubbles: !0,
                          cancelable: !0,
                          detail: {
                              newStream: this,
                              render: Je.renderElement
                          }
                      })
                  }
                  get targetElementsById() {
                      var e;
                      const t = null === (e = this.ownerDocument) || void 0 === e ? void 0 : e.getElementById(this.target);
                      return null !== t ? [t] : []
                  }
                  get targetElementsByQuery() {
                      var e;
                      const t = null === (e = this.ownerDocument) || void 0 === e ? void 0 : e.querySelectorAll(this.targets);
                      return 0 !== t.length ? Array.prototype.slice.call(t) : []
                  }
              }
              class He extends HTMLElement {
                  constructor() {
                      super(...arguments), this.streamSource = null
                  }
                  connectedCallback() {
                      this.streamSource = this.src.match(/^ws{1,2}:/) ? new WebSocket(this.src) : new EventSource(this.src), Ae(this.streamSource)
                  }
                  disconnectedCallback() {
                      this.streamSource && Pe(this.streamSource)
                  }
                  get src() {
                      return this.getAttribute("src") || ""
                  }
              }
              m.delegateConstructor = class {
                  constructor(e) {
                      this.fetchResponseLoaded = e => {}, this.currentFetchRequest = null, this.resolveVisitPromise = () => {}, this.connected = !1, this.hasBeenLoaded = !1, this.ignoredAttributes = new Set, this.action = null, this.visitCachedSnapshot = ({
                          element: e
                      }) => {
                          const t = e.querySelector("#" + this.element.id);
                          t && this.previousFrameElement && t.replaceChildren(...this.previousFrameElement.children), delete this.previousFrameElement
                      }, this.element = e, this.view = new W(this, this.element), this.appearanceObserver = new j(this, this.element), this.formLinkClickObserver = new G(this, this.element), this.linkInterceptor = new V(this, this.element), this.restorationIdentifier = L(), this.formSubmitObserver = new H(this, this.element)
                  }
                  connect() {
                      this.connected || (this.connected = !0, this.loadingStyle == s.lazy ? this.appearanceObserver.start() : this.loadSourceURL(), this.formLinkClickObserver.start(), this.linkInterceptor.start(), this.formSubmitObserver.start())
                  }
                  disconnect() {
                      this.connected && (this.connected = !1, this.appearanceObserver.stop(), this.formLinkClickObserver.stop(), this.linkInterceptor.stop(), this.formSubmitObserver.stop())
                  }
                  disabledChanged() {
                      this.loadingStyle == s.eager && this.loadSourceURL()
                  }
                  sourceURLChanged() {
                      this.isIgnoringChangesTo("src") || (this.element.isConnected && (this.complete = !1), (this.loadingStyle == s.eager || this.hasBeenLoaded) && this.loadSourceURL())
                  }
                  sourceURLReloaded() {
                      const {
                          src: e
                      } = this.element;
                      return this.ignoringChangesToAttribute("complete", (() => {
                          this.element.removeAttribute("complete")
                      })), this.element.src = null, this.element.src = e, this.element.loaded
                  }
                  completeChanged() {
                      this.isIgnoringChangesTo("complete") || this.loadSourceURL()
                  }
                  loadingStyleChanged() {
                      this.loadingStyle == s.lazy ? this.appearanceObserver.start() : (this.appearanceObserver.stop(), this.loadSourceURL())
                  }
                  async loadSourceURL() {
                      this.enabled && this.isActive && !this.complete && this.sourceURL && (this.element.loaded = this.visit(p(this.sourceURL)), this.appearanceObserver.stop(), await this.element.loaded, this.hasBeenLoaded = !0)
                  }
                  async loadResponse(e) {
                      (e.redirected || e.succeeded && e.isHTML) && (this.sourceURL = e.response.url);
                      try {
                          const t = await e.responseHTML;
                          if (t) {
                              const n = C(t);
                              ae.fromDocument(n).isVisitable ? await this.loadFrameResponse(e, n) : await this.handleUnvisitableFrameResponse(e)
                          }
                      } finally {
                          this.fetchResponseLoaded = () => {}
                      }
                  }
                  elementAppearedInViewport(e) {
                      this.proposeVisitIfNavigatedWithAction(e, e), this.loadSourceURL()
                  }
                  willSubmitFormLinkToLocation(e) {
                      return this.shouldInterceptNavigation(e)
                  }
                  submittedFormLinkToLocation(e, t, n) {
                      const a = this.findFrameElement(e);
                      a && n.setAttribute("data-turbo-frame", a.id)
                  }
                  shouldInterceptLinkClick(e, t, n) {
                      return this.shouldInterceptNavigation(e)
                  }
                  linkClickIntercepted(e, t) {
                      this.navigateFrame(e, t)
                  }
                  willSubmitForm(e, t) {
                      return e.closest("turbo-frame") == this.element && this.shouldInterceptNavigation(e, t)
                  }
                  formSubmitted(e, t) {
                      this.formSubmission && this.formSubmission.stop(), this.formSubmission = new N(this, e, t);
                      const {
                          fetchRequest: n
                      } = this.formSubmission;
                      this.prepareRequest(n), this.formSubmission.start()
                  }
                  prepareRequest(e) {
                      var t;
                      e.headers["Turbo-Frame"] = this.id, (null === (t = this.currentNavigationElement) || void 0 === t ? void 0 : t.hasAttribute("data-turbo-stream")) && e.acceptResponseType(q.contentType)
                  }
                  requestStarted(e) {
                      D(this.element)
                  }
                  requestPreventedHandlingResponse(e, t) {
                      this.resolveVisitPromise()
                  }
                  async requestSucceededWithResponse(e, t) {
                      await this.loadResponse(t), this.resolveVisitPromise()
                  }
                  async requestFailedWithResponse(e, t) {
                      await this.loadResponse(t), this.resolveVisitPromise()
                  }
                  requestErrored(e, t) {
                      console.error(t), this.resolveVisitPromise()
                  }
                  requestFinished(e) {
                      E(this.element)
                  }
                  formSubmissionStarted({
                      formElement: e
                  }) {
                      D(e, this.findFrameElement(e))
                  }
                  formSubmissionSucceededWithResponse(e, t) {
                      const n = this.findFrameElement(e.formElement, e.submitter);
                      n.delegate.proposeVisitIfNavigatedWithAction(n, e.formElement, e.submitter), n.delegate.loadResponse(t), e.isSafe || Me.clearCache()
                  }
                  formSubmissionFailedWithResponse(e, t) {
                      this.element.delegate.loadResponse(t), Me.clearCache()
                  }
                  formSubmissionErrored(e, t) {
                      console.error(t)
                  }
                  formSubmissionFinished({
                      formElement: e
                  }) {
                      E(e, this.findFrameElement(e))
                  }
                  allowsImmediateRender({
                      element: e
                  }, t) {
                      const n = k("turbo:before-frame-render", {
                              target: this.element,
                              detail: Object.assign({
                                  newFrame: e
                              }, t),
                              cancelable: !0
                          }),
                          {
                              defaultPrevented: a,
                              detail: {
                                  render: r
                              }
                          } = n;
                      return this.view.renderer && r && (this.view.renderer.renderElement = r), !a
                  }
                  viewRenderedSnapshot(e, t) {}
                  preloadOnLoadLinksForView(e) {
                      Me.preloadOnLoadLinksForView(e)
                  }
                  viewInvalidated() {}
                  willRenderFrame(e, t) {
                      this.previousFrameElement = e.cloneNode(!0)
                  }
                  async loadFrameResponse(e, t) {
                      const n = await this.extractForeignFrameElement(t.body);
                      if (n) {
                          const t = new Y(n),
                              a = new Z(this, this.view.snapshot, t, Z.renderElement, !1, !1);
                          this.view.renderPromise && await this.view.renderPromise, this.changeHistory(), await this.view.render(a), this.complete = !0, Me.frameRendered(e, this.element), Me.frameLoaded(this.element), this.fetchResponseLoaded(e)
                      } else this.willHandleFrameMissingFromResponse(e) && this.handleFrameMissingFromResponse(e)
                  }
                  async visit(e) {
                      var t;
                      const n = new R(this, o.get, e, new URLSearchParams, this.element);
                      return null === (t = this.currentFetchRequest) || void 0 === t || t.cancel(), this.currentFetchRequest = n, new Promise((e => {
                          this.resolveVisitPromise = () => {
                              this.resolveVisitPromise = () => {}, this.currentFetchRequest = null, e()
                          }, n.perform()
                      }))
                  }
                  navigateFrame(e, t, n) {
                      const a = this.findFrameElement(e, n);
                      a.delegate.proposeVisitIfNavigatedWithAction(a, e, n), this.withCurrentNavigationElement(e, (() => {
                          a.src = t
                      }))
                  }
                  proposeVisitIfNavigatedWithAction(e, t, n) {
                      if (this.action = P(n, t, e), this.action) {
                          const t = ae.fromElement(e).clone(),
                              {
                                  visitCachedSnapshot: n
                              } = e.delegate;
                          e.delegate.fetchResponseLoaded = a => {
                              if (e.src) {
                                  const {
                                      statusCode: r,
                                      redirected: i
                                  } = a, s = {
                                      response: {
                                          statusCode: r,
                                          redirected: i,
                                          responseHTML: e.ownerDocument.documentElement.outerHTML
                                      },
                                      visitCachedSnapshot: n,
                                      willRender: !1,
                                      updateHistory: !1,
                                      restorationIdentifier: this.restorationIdentifier,
                                      snapshot: t
                                  };
                                  this.action && (s.action = this.action), Me.visit(e.src, s)
                              }
                          }
                      }
                  }
                  changeHistory() {
                      if (this.action) {
                          const e = A(this.action);
                          Me.history.update(e, p(this.element.src || ""), this.restorationIdentifier)
                      }
                  }
                  async handleUnvisitableFrameResponse(e) {
                      console.warn(`The response (${e.statusCode}) from <turbo-frame id="${this.element.id}"> is performing a full page visit due to turbo-visit-control.`), await this.visitResponse(e.response)
                  }
                  willHandleFrameMissingFromResponse(e) {
                      this.element.setAttribute("complete", "");
                      const t = e.response;
                      return !k("turbo:frame-missing", {
                          target: this.element,
                          detail: {
                              response: t,
                              visit: async (e, t = {}) => {
                                  e instanceof Response ? this.visitResponse(e) : Me.visit(e, t)
                              }
                          },
                          cancelable: !0
                      }).defaultPrevented
                  }
                  handleFrameMissingFromResponse(e) {
                      this.view.missing(), this.throwFrameMissingError(e)
                  }
                  throwFrameMissingError(e) {
                      const t = `The response (${e.statusCode}) did not contain the expected <turbo-frame id="${this.element.id}"> and will be ignored. To perform a full page visit instead, set turbo-visit-control to reload.`;
                      throw new Ne(t)
                  }
                  async visitResponse(e) {
                      const t = new $(e),
                          n = await t.responseHTML,
                          {
                              location: a,
                              redirected: r,
                              statusCode: i
                          } = t;
                      return Me.visit(a, {
                          response: {
                              redirected: r,
                              statusCode: i,
                              responseHTML: n
                          }
                      })
                  }
                  findFrameElement(e, t) {
                      var n;
                      return null !== (n = Ye(T("data-turbo-frame", t, e) || this.element.getAttribute("target"))) && void 0 !== n ? n : this.element
                  }
                  async extractForeignFrameElement(e) {
                      let t;
                      const n = CSS.escape(this.id);
                      try {
                          if (t = Be(e.querySelector(`turbo-frame#${n}`), this.sourceURL), t) return t;
                          if (t = Be(e.querySelector(`turbo-frame[src][recurse~=${n}]`), this.sourceURL), t) return await t.loaded, await this.extractForeignFrameElement(t)
                      } catch (e) {
                          return console.error(e), new m
                      }
                      return null
                  }
                  formActionIsVisitable(e, t) {
                      return w(p(g(e, t)), this.rootLocation)
                  }
                  shouldInterceptNavigation(e, t) {
                      const n = T("data-turbo-frame", t, e) || this.element.getAttribute("target");
                      if (e instanceof HTMLFormElement && !this.formActionIsVisitable(e, t)) return !1;
                      if (!this.enabled || "_top" == n) return !1;
                      if (n) {
                          const e = Ye(n);
                          if (e) return !e.disabled
                      }
                      return !!Me.elementIsNavigatable(e) && !(t && !Me.elementIsNavigatable(t))
                  }
                  get id() {
                      return this.element.id
                  }
                  get enabled() {
                      return !this.element.disabled
                  }
                  get sourceURL() {
                      if (this.element.src) return this.element.src
                  }
                  set sourceURL(e) {
                      this.ignoringChangesToAttribute("src", (() => {
                          this.element.src = null != e ? e : null
                      }))
                  }
                  get loadingStyle() {
                      return this.element.loading
                  }
                  get isLoading() {
                      return void 0 !== this.formSubmission || void 0 !== this.resolveVisitPromise()
                  }
                  get complete() {
                      return this.element.hasAttribute("complete")
                  }
                  set complete(e) {
                      this.ignoringChangesToAttribute("complete", (() => {
                          e ? this.element.setAttribute("complete", "") : this.element.removeAttribute("complete")
                      }))
                  }
                  get isActive() {
                      return this.element.isActive && this.connected
                  }
                  get rootLocation() {
                      var e;
                      const t = this.element.ownerDocument.querySelector('meta[name="turbo-root"]');
                      return p(null !== (e = null == t ? void 0 : t.content) && void 0 !== e ? e : "/")
                  }
                  isIgnoringChangesTo(e) {
                      return this.ignoredAttributes.has(e)
                  }
                  ignoringChangesToAttribute(e, t) {
                      this.ignoredAttributes.add(e), t(), this.ignoredAttributes.delete(e)
                  }
                  withCurrentNavigationElement(e, t) {
                      this.currentNavigationElement = e, t(), delete this.currentNavigationElement
                  }
              }, void 0 === customElements.get("turbo-frame") && customElements.define("turbo-frame", m), void 0 === customElements.get("turbo-stream") && customElements.define("turbo-stream", Je), void 0 === customElements.get("turbo-stream-source") && customElements.define("turbo-stream-source", He), (() => {
                  let e = document.currentScript;
                  if (e && !e.hasAttribute("data-turbo-suppress-warning"))
                      for (e = e.parentElement; e;) {
                          if (e == document.body) return console.warn(M`
      You are loading Turbo from a <script> element inside the <body> element. This is probably not what you meant to do!

      Load your application’s JavaScript bundle inside the <head> element instead. <script> elements in <body> are evaluated with each page change.

      For more information, see: https://turbo.hotwired.dev/handbook/building#working-with-script-elements

      ——
      Suppress this warning by adding a "data-turbo-suppress-warning" attribute to: %s
    `, e.outerHTML);
                          e = e.parentElement
                      }
              })(), window.Turbo = qe, De(), window.Turbo = a, De()
          },
          556: () => {
              listenClick("#changePassword", (function() {
                  $("#changePasswordForm")[0].reset(), $(".pass-check-meter div.flex-grow-1").removeClass("active"), $("#changePasswordModal").modal("show").appendTo("body")
              })), listenClick("#changeLanguage", (function() {
                  $("#changeLanguageModal").modal("show").appendTo("body")
              })), listenClick("#passwordChangeBtn", (function() {
                  $.ajax({
                      url: changePasswordUrl,
                      type: "PUT",
                      data: $("#changePasswordForm").serialize(),
                      success: function(e) {
                          $("#changePasswordModal").modal("hide"), $("#changePasswordForm")[0].reset(), displaySuccessMessage(e.message), setTimeout((function() {
                              location.reload()
                          }), 1e3)
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), window.printErrorMessage = function(e, t) {
                  $(e).show().html(""), $(e).text(t.message)
              }, listenClick("#emailNotification", (function() {
                  $("#emailNotificationModal").modal("show").appendTo("body"), $("#emailNotificationForm").length && $("#emailNotificationForm")[0].reset()
              })), listenClick("#emailNotificationChange", (function() {
                  $.ajax({
                      url: route("emailNotification"),
                      type: "PUT",
                      data: $("#emailNotificationForm").serialize(),
                      success: function(e) {
                          $("#emailNotificationModal").modal("hide"), displaySuccessMessage(e.message)
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              })), listenClick("#languageChangeBtn", (function() {
                  $.ajax({
                      url: updateLanguageURL,
                      type: "POST",
                      data: $("#changeLanguageForm").serialize(),
                      success: function(e) {
                          $("#changeLanguageModal").modal("hide"), displaySuccessMessage(e.message), Turbo.visit(window.location.href)
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      }
                  })
              }))
          },
          262: (e, t, n) => {
              "use strict";
              n(6208);
              document.addEventListener("turbo:load", (function() {
                  var e = ".visit-date";
                  if (!$(e).length) return;
                  var t = $(".currentLanguage").val();
                  $(e).flatpickr({
                      locale: t,
                      disableMobile: !0
                  })
              })), listenSubmit("#saveForm", (function(e) {
                  e.preventDefault(), $("#btnSubmit").attr("disabled", !0), $("#saveForm")[0].submit()
              }))
          },
          7968: () => {
              listenClick(".doctor-visit-delete-btn", (function(e) {
                  var t = $(e.currentTarget).data("id");
                  deleteItem(route("doctors.visits.destroy", t), Lang.get("messages.visits"))
              }))
          },
          9270: () => {
              setTimeout((function() {
                  $(".visit-detail-width").parent().parent().addClass("visit-detail-width")
              }), 100), listenSubmit("#addVisitProblem", (function(e) {
                  if (e.preventDefault(), "" === $("#problemName").val().trim().replace(/ \r\n\t/g, "")) return displayErrorMessage("Problem field is not contain only white space"), !1;
                  var t = $(this).find("#problemSubmitBtn");
                  setAdminBtnLoader(t);
                  var n = $("#doctorLogin").val() ? route("doctors.visits.add.problem") : route("add.problem");
                  $.ajax({
                      url: n,
                      type: "POST",
                      data: $(this).serialize(),
                      dataType: "json",
                      success: function(e) {
                          $("ul#problemLists").empty(), e.data.length > 0 ? (displaySuccessMessage(e.message), $.each(e.data, (function(e, t) {
                              $("#problemName").val(""), $("#problemLists").append('<li class="list-group-item text-break text-wrap d-flex justify-content-between align-items-center py-5">'.concat(t.problem_name, '<span class="remove-problem" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Delete" data-id="').concat(t.id, '"><a href="javascript:void(0)"><i class="fas fa-trash text-danger"></i></a></span></li>'))
                          }))) : $("#problemLists").append('<p class="text-center fw-bold text-muted mt-3">'.concat($("#noRecordsFoundMSG").val(), "</p>"))
                      },
                      complete: function() {
                          $("#problemSubmitBtn").attr("disabled", !1)
                      }
                  })
              })), listenClick(".remove-problem", (function(e) {
                  e.preventDefault();
                  var t = $(this).attr("data-id"),
                      n = $("#doctorLogin").val() ? route("doctors.visits.delete.problem", t) : route("delete.problem", t);
                  $(this).closest("li").remove(), $.ajax({
                      url: n,
                      type: "POST",
                      dataType: "json",
                      success: function(e) {
                          e.success && ($("#problemLists li").length < 1 ? (displaySuccessMessage(e.message), $("#problemLists").append('<p class="text-center fw-bold mt-3 text-muted text-gray-600">'.concat($("#noRecordsFoundMSG").val(), "</p>"))) : displaySuccessMessage(e.message))
                      }
                  })
              })), listenSubmit("#addVisitObservation", (function(e) {
                  if (e.preventDefault(), "" === $("#observationName").val().trim().replace(/ \r\n\t/g, "")) return displayErrorMessage("Observation field is not contain only white space"), !1;
                  var t = $(this).find("#observationSubmitBtn");
                  setAdminBtnLoader(t);
                  var n = $("#doctorLogin").val() ? route("doctors.visits.add.observation") : route("add.observation");
                  $.ajax({
                      url: n,
                      type: "POST",
                      data: $(this).serialize(),
                      dataType: "json",
                      success: function(e) {
                          $("ul#observationLists").empty(), e.data.length > 0 ? (displaySuccessMessage(e.message), $.each(e.data, (function(e, t) {
                              $("#observationName").val(""), $("#observationLists").append('<li class="list-group-item text-break text-wrap d-flex justify-content-between align-items-center py-5">'.concat(t.observation_name, '<span class="remove-observation" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Delete" data-id="').concat(t.id, '"><a href="javascript:void(0)"><i class="fas fa-trash text-danger"></i></a></span></li>'))
                          }))) : $("#observationLists").append('<p class="text-center fw-bold text-muted mt-3">'.concat($("#noRecordsFoundMSG").val(), "</p>"))
                      },
                      complete: function() {
                          $("#observationSubmitBtn").attr("disabled", !1)
                      }
                  })
              })), listenClick(".remove-observation", (function(e) {
                  e.preventDefault();
                  var t = $(this).attr("data-id"),
                      n = $("#doctorLogin").val() ? route("doctors.visits.delete.observation", t) : route("delete.observation", t);
                  $(this).closest("li").remove(), $.ajax({
                      url: n,
                      type: "POST",
                      dataType: "json",
                      success: function(e) {
                          e.success && ($("#observationLists li").length < 1 ? (displaySuccessMessage(e.message), $("#observationLists").append('<p class="text-center fw-bold mt-3 text-muted text-gray-600">'.concat($("#noRecordsFoundMSG").val(), "</p>"))) : displaySuccessMessage(e.message))
                      }
                  })
              })), listenSubmit("#addVisitNote", (function(e) {
                  if (e.preventDefault(), "" === $("#noteName").val().trim().replace(/ \r\n\t/g, "")) return displayErrorMessage("Note field is not contain only white space"), !1;
                  var t = $(this).find("#noteSubmitBtn");
                  setAdminBtnLoader(t);
                  var n = $("#doctorLogin").val() ? route("doctors.visits.add.note") : route("add.note");
                  $.ajax({
                      url: n,
                      type: "POST",
                      data: $(this).serialize(),
                      dataType: "json",
                      success: function(e) {
                          $("ul#noteLists").empty(), e.data.length > 0 ? (displaySuccessMessage(e.message), $.each(e.data, (function(e, t) {
                              $("#noteName").val(""), $("#noteLists").append('<li class="list-group-item text-break text-wrap d-flex justify-content-between align-items-center py-5">'.concat(t.note_name, '<span class="remove-note" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Delete" data-id="').concat(t.id, '"><a href="javascript:void(0)"><i class="fas fa-trash text-danger"></i></a></span></li>'))
                          }))) : $("#noteLists").append('<p class="text-center fw-bold text-muted mt-3">'.concat($("#noRecordsFoundMSG").val(), "</p>"))
                      },
                      complete: function() {
                          $("#noteSubmitBtn").attr("disabled", !1)
                      }
                  })
              })), listenClick(".remove-note", (function(e) {
                  e.preventDefault();
                  var t = $(this).attr("data-id");
                  $(this).closest("li").remove();
                  var n = $("#doctorLogin").val() ? route("doctors.visits.delete.note", t) : route("delete.note", t);
                  $.ajax({
                      url: n,
                      type: "POST",
                      dataType: "json",
                      success: function(e) {
                          e.success && ($("#noteLists li").length < 1 ? (displaySuccessMessage(e.message), $("#noteLists").append('<p class="text-center fw-bold mt-3 text-muted text-gray-600">'.concat($("#noRecordsFoundMSG").val(), "</p>"))) : displaySuccessMessage(e.message))
                      }
                  })
              })), listenSubmit("#addPrescription", (function(e) {
                  e.preventDefault();
                  var t = $(this).find("#prescriptionSubmitBtn");
                  setAdminBtnLoader(t);
                  var n = $("#doctorLogin").val() ? route("doctors.visits.add.prescription") : route("add.prescription");
                  $.ajax({
                      url: n,
                      type: "POST",
                      data: $(this).serialize(),
                      dataType: "json",
                      success: function(e) {
                          $("#addPrescription")[0].reset(), $(".visit-prescriptions").empty(), $("#prescriptionId").val(""), $.each(e.data, (function(e, t) {
                              var n = [{
                                      id: t.id,
                                      name: t.prescription_name,
                                      frequency: t.frequency,
                                      duration: t.duration
                                  }],
                                  a = prepareTemplateRender("#visitsPrescriptionTblTemplate", n);
                              $(".visit-prescriptions").append(a)
                          })), $("#addVisitPrescription").removeClass("show"), displaySuccessMessage(e.message)
                      },
                      error: function(e) {
                          displayErrorMessage(e.responseJSON.message)
                      },
                      complete: function() {
                          $("#prescriptionSubmitBtn").attr("disabled", !1)
                      }
                  })
              })), listenClick(".edit-prescription-btn", (function() {
                  var e = $(this).attr("data-id");
                  $("#addVisitPrescription").hasClass("show") || $("#addVisitPrescription").addClass("show"),
                      function(e) {
                          var t = $("#doctorLogin").val() ? route("doctors.visits.edit.prescription", e) : route("edit.prescription", e);
                          $.ajax({
                              url: t,
                              type: "GET",
                              success: function(e) {
                                  $("#addPrescription")[0].reset(), $("#prescriptionId").val(e.data.id), $("#prescriptionNameId").val(e.data.prescription_name), $("#frequencyId").val(e.data.frequency), $("#durationId").val(e.data.duration), $("#descriptionId").val(e.data.description)
                              }
                          })
                      }(e)
              })), listenClick(".delete-prescription-btn", (function(e) {
                  e.preventDefault();
                  var t = $(this).attr("data-id");
                  $(this).closest("tr").remove();
                  var n = $("#doctorLogin").val() ? route("doctors.visits.delete.prescription", t) : route("delete.prescription", t);
                  $.ajax({
                      url: n,
                      type: "POST",
                      dataType: "json",
                      success: function(e) {
                          $("#addPrescription")[0].reset(), $("#prescriptionId").val(""), e.data.length < 1 ? ($("#addVisitPrescription").removeClass("show"), displaySuccessMessage(e.message), $(".visit-prescriptions").append('<tr><td colspan="4" class="text-center fw-bold  text-muted text-gray-600">No data available in table</td></tr>')) : ($("#addVisitPrescription").removeClass("show"), displaySuccessMessage(e.message))
                      }
                  })
              })), listenClick(".reset-form", (function() {
                  $("#addPrescription")[0].reset()
              }))
          },
          1513: () => {
              listenClick(".visit-delete-btn", (function(e) {
                  var t = $(e.currentTarget).data("id");
                  deleteItem(route("visits.destroy", t), Lang.get("messages.visits"))
              }))
          },
          6208: function(e, t) {
              ! function(e) {
                  "use strict";
                  var t = function() {
                          return t = Object.assign || function(e) {
                              for (var t, n = 1, a = arguments.length; n < a; n++)
                                  for (var r in t = arguments[n]) Object.prototype.hasOwnProperty.call(t, r) && (e[r] = t[r]);
                              return e
                          }, t.apply(this, arguments)
                      },
                      n = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      a = {
                          weekdays: {
                              shorthand: ["أحد", "اثنين", "ثلاثاء", "أربعاء", "خميس", "جمعة", "سبت"],
                              longhand: ["الأحد", "الاثنين", "الثلاثاء", "الأربعاء", "الخميس", "الجمعة", "السبت"]
                          },
                          months: {
                              shorthand: ["1", "2", "3", "4", "5", "6", "7", "8", "9", "10", "11", "12"],
                              longhand: ["يناير", "فبراير", "مارس", "أبريل", "مايو", "يونيو", "يوليو", "أغسطس", "سبتمبر", "أكتوبر", "نوفمبر", "ديسمبر"]
                          },
                          firstDayOfWeek: 6,
                          rangeSeparator: " إلى ",
                          weekAbbreviation: "Wk",
                          scrollTitle: "قم بالتمرير للزيادة",
                          toggleTitle: "اضغط للتبديل",
                          amPM: ["ص", "م"],
                          yearAriaLabel: "سنة",
                          monthAriaLabel: "شهر",
                          hourAriaLabel: "ساعة",
                          minuteAriaLabel: "دقيقة",
                          time_24hr: !1
                      };
                  n.l10ns.ar = a, n.l10ns;
                  var r = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      i = {
                          weekdays: {
                              shorthand: ["So", "Mo", "Di", "Mi", "Do", "Fr", "Sa"],
                              longhand: ["Sonntag", "Montag", "Dienstag", "Mittwoch", "Donnerstag", "Freitag", "Samstag"]
                          },
                          months: {
                              shorthand: ["Jän", "Feb", "Mär", "Apr", "Mai", "Jun", "Jul", "Aug", "Sep", "Okt", "Nov", "Dez"],
                              longhand: ["Jänner", "Februar", "März", "April", "Mai", "Juni", "Juli", "August", "September", "Oktober", "November", "Dezember"]
                          },
                          firstDayOfWeek: 1,
                          weekAbbreviation: "KW",
                          rangeSeparator: " bis ",
                          scrollTitle: "Zum Ändern scrollen",
                          toggleTitle: "Zum Umschalten klicken",
                          time_24hr: !0
                      };
                  r.l10ns.at = i, r.l10ns;
                  var s = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      o = {
                          weekdays: {
                              shorthand: ["B.", "B.e.", "Ç.a.", "Ç.", "C.a.", "C.", "Ş."],
                              longhand: ["Bazar", "Bazar ertəsi", "Çərşənbə axşamı", "Çərşənbə", "Cümə axşamı", "Cümə", "Şənbə"]
                          },
                          months: {
                              shorthand: ["Yan", "Fev", "Mar", "Apr", "May", "İyn", "İyl", "Avq", "Sen", "Okt", "Noy", "Dek"],
                              longhand: ["Yanvar", "Fevral", "Mart", "Aprel", "May", "İyun", "İyul", "Avqust", "Sentyabr", "Oktyabr", "Noyabr", "Dekabr"]
                          },
                          firstDayOfWeek: 1,
                          ordinal: function() {
                              return "."
                          },
                          rangeSeparator: " - ",
                          weekAbbreviation: "Hf",
                          scrollTitle: "Artırmaq üçün sürüşdürün",
                          toggleTitle: "Aç / Bağla",
                          amPM: ["GƏ", "GS"],
                          time_24hr: !0
                      };
                  s.l10ns.az = o, s.l10ns;
                  var l = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      d = {
                          weekdays: {
                              shorthand: ["Нд", "Пн", "Аў", "Ср", "Чц", "Пт", "Сб"],
                              longhand: ["Нядзеля", "Панядзелак", "Аўторак", "Серада", "Чацвер", "Пятніца", "Субота"]
                          },
                          months: {
                              shorthand: ["Сту", "Лют", "Сак", "Кра", "Тра", "Чэр", "Ліп", "Жні", "Вер", "Кас", "Ліс", "Сне"],
                              longhand: ["Студзень", "Люты", "Сакавік", "Красавік", "Травень", "Чэрвень", "Ліпень", "Жнівень", "Верасень", "Кастрычнік", "Лістапад", "Снежань"]
                          },
                          firstDayOfWeek: 1,
                          ordinal: function() {
                              return ""
                          },
                          rangeSeparator: " — ",
                          weekAbbreviation: "Тыд.",
                          scrollTitle: "Пракруціце для павелічэння",
                          toggleTitle: "Націсніце для пераключэння",
                          amPM: ["ДП", "ПП"],
                          yearAriaLabel: "Год",
                          time_24hr: !0
                      };
                  l.l10ns.be = d, l.l10ns;
                  var c = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      u = {
                          firstDayOfWeek: 1,
                          weekdays: {
                              shorthand: ["Ned", "Pon", "Uto", "Sri", "Čet", "Pet", "Sub"],
                              longhand: ["Nedjelja", "Ponedjeljak", "Utorak", "Srijeda", "Četvrtak", "Petak", "Subota"]
                          },
                          months: {
                              shorthand: ["Jan", "Feb", "Mar", "Apr", "Maj", "Jun", "Jul", "Avg", "Sep", "Okt", "Nov", "Dec"],
                              longhand: ["Januar", "Februar", "Mart", "April", "Maj", "Juni", "Juli", "Avgust", "Septembar", "Oktobar", "Novembar", "Decembar"]
                          },
                          time_24hr: !0
                      };
                  c.l10ns.bs = u, c.l10ns;
                  var m = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      p = {
                          weekdays: {
                              shorthand: ["Нд", "Пн", "Вт", "Ср", "Чт", "Пт", "Сб"],
                              longhand: ["Неделя", "Понеделник", "Вторник", "Сряда", "Четвъртък", "Петък", "Събота"]
                          },
                          months: {
                              shorthand: ["Яну", "Фев", "Март", "Апр", "Май", "Юни", "Юли", "Авг", "Сеп", "Окт", "Ное", "Дек"],
                              longhand: ["Януари", "Февруари", "Март", "Април", "Май", "Юни", "Юли", "Август", "Септември", "Октомври", "Ноември", "Декември"]
                          },
                          time_24hr: !0,
                          firstDayOfWeek: 1
                      };
                  m.l10ns.bg = p, m.l10ns;
                  var h = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      g = {
                          weekdays: {
                              shorthand: ["রবি", "সোম", "মঙ্গল", "বুধ", "বৃহস্পতি", "শুক্র", "শনি"],
                              longhand: ["রবিবার", "সোমবার", "মঙ্গলবার", "বুধবার", "বৃহস্পতিবার", "শুক্রবার", "শনিবার"]
                          },
                          months: {
                              shorthand: ["জানু", "ফেব্রু", "মার্চ", "এপ্রিল", "মে", "জুন", "জুলাই", "আগ", "সেপ্টে", "অক্টো", "নভে", "ডিসে"],
                              longhand: ["জানুয়ারী", "ফেব্রুয়ারী", "মার্চ", "এপ্রিল", "মে", "জুন", "জুলাই", "আগস্ট", "সেপ্টেম্বর", "অক্টোবর", "নভেম্বর", "ডিসেম্বর"]
                          }
                      };
                  h.l10ns.bn = g, h.l10ns;
                  var f = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      v = {
                          weekdays: {
                              shorthand: ["Dg", "Dl", "Dt", "Dc", "Dj", "Dv", "Ds"],
                              longhand: ["Diumenge", "Dilluns", "Dimarts", "Dimecres", "Dijous", "Divendres", "Dissabte"]
                          },
                          months: {
                              shorthand: ["Gen", "Febr", "Març", "Abr", "Maig", "Juny", "Jul", "Ag", "Set", "Oct", "Nov", "Des"],
                              longhand: ["Gener", "Febrer", "Març", "Abril", "Maig", "Juny", "Juliol", "Agost", "Setembre", "Octubre", "Novembre", "Desembre"]
                          },
                          ordinal: function(e) {
                              var t = e % 100;
                              if (t > 3 && t < 21) return "è";
                              switch (t % 10) {
                                  case 1:
                                  case 3:
                                      return "r";
                                  case 2:
                                      return "n";
                                  case 4:
                                      return "t";
                                  default:
                                      return "è"
                              }
                          },
                          firstDayOfWeek: 1,
                          rangeSeparator: " a ",
                          time_24hr: !0
                      };
                  f.l10ns.cat = f.l10ns.ca = v, f.l10ns;
                  var w = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      y = {
                          weekdays: {
                              shorthand: ["یەکشەممە", "دووشەممە", "سێشەممە", "چوارشەممە", "پێنجشەممە", "هەینی", "شەممە"],
                              longhand: ["یەکشەممە", "دووشەممە", "سێشەممە", "چوارشەممە", "پێنجشەممە", "هەینی", "شەممە"]
                          },
                          months: {
                              shorthand: ["ڕێبەندان", "ڕەشەمە", "نەورۆز", "گوڵان", "جۆزەردان", "پووشپەڕ", "گەلاوێژ", "خەرمانان", "ڕەزبەر", "گەڵاڕێزان", "سەرماوەز", "بەفرانبار"],
                              longhand: ["ڕێبەندان", "ڕەشەمە", "نەورۆز", "گوڵان", "جۆزەردان", "پووشپەڕ", "گەلاوێژ", "خەرمانان", "ڕەزبەر", "گەڵاڕێزان", "سەرماوەز", "بەفرانبار"]
                          },
                          firstDayOfWeek: 6,
                          ordinal: function() {
                              return ""
                          }
                      };
                  w.l10ns.ckb = y, w.l10ns;
                  var b = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      $ = {
                          weekdays: {
                              shorthand: ["Ne", "Po", "Út", "St", "Čt", "Pá", "So"],
                              longhand: ["Neděle", "Pondělí", "Úterý", "Středa", "Čtvrtek", "Pátek", "Sobota"]
                          },
                          months: {
                              shorthand: ["Led", "Ún", "Bře", "Dub", "Kvě", "Čer", "Čvc", "Srp", "Zář", "Říj", "Lis", "Pro"],
                              longhand: ["Leden", "Únor", "Březen", "Duben", "Květen", "Červen", "Červenec", "Srpen", "Září", "Říjen", "Listopad", "Prosinec"]
                          },
                          firstDayOfWeek: 1,
                          ordinal: function() {
                              return "."
                          },
                          rangeSeparator: " do ",
                          weekAbbreviation: "Týd.",
                          scrollTitle: "Rolujte pro změnu",
                          toggleTitle: "Přepnout dopoledne/odpoledne",
                          amPM: ["dop.", "odp."],
                          yearAriaLabel: "Rok",
                          time_24hr: !0
                      };
                  b.l10ns.cs = $, b.l10ns;
                  var _ = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      k = {
                          weekdays: {
                              shorthand: ["Sul", "Llun", "Maw", "Mer", "Iau", "Gwe", "Sad"],
                              longhand: ["Dydd Sul", "Dydd Llun", "Dydd Mawrth", "Dydd Mercher", "Dydd Iau", "Dydd Gwener", "Dydd Sadwrn"]
                          },
                          months: {
                              shorthand: ["Ion", "Chwef", "Maw", "Ebr", "Mai", "Meh", "Gorff", "Awst", "Medi", "Hyd", "Tach", "Rhag"],
                              longhand: ["Ionawr", "Chwefror", "Mawrth", "Ebrill", "Mai", "Mehefin", "Gorffennaf", "Awst", "Medi", "Hydref", "Tachwedd", "Rhagfyr"]
                          },
                          firstDayOfWeek: 1,
                          ordinal: function(e) {
                              return 1 === e ? "af" : 2 === e ? "ail" : 3 === e || 4 === e ? "ydd" : 5 === e || 6 === e ? "ed" : e >= 7 && e <= 10 || 12 == e || 15 == e || 18 == e || 20 == e ? "fed" : 11 == e || 13 == e || 14 == e || 16 == e || 17 == e || 19 == e ? "eg" : e >= 21 && e <= 39 ? "ain" : ""
                          },
                          time_24hr: !0
                      };
                  _.l10ns.cy = k, _.l10ns;
                  var S = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      C = {
                          weekdays: {
                              shorthand: ["søn", "man", "tir", "ons", "tors", "fre", "lør"],
                              longhand: ["søndag", "mandag", "tirsdag", "onsdag", "torsdag", "fredag", "lørdag"]
                          },
                          months: {
                              shorthand: ["jan", "feb", "mar", "apr", "maj", "jun", "jul", "aug", "sep", "okt", "nov", "dec"],
                              longhand: ["januar", "februar", "marts", "april", "maj", "juni", "juli", "august", "september", "oktober", "november", "december"]
                          },
                          ordinal: function() {
                              return "."
                          },
                          firstDayOfWeek: 1,
                          rangeSeparator: " til ",
                          weekAbbreviation: "uge",
                          time_24hr: !0
                      };
                  S.l10ns.da = C, S.l10ns;
                  var M = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      L = {
                          weekdays: {
                              shorthand: ["So", "Mo", "Di", "Mi", "Do", "Fr", "Sa"],
                              longhand: ["Sonntag", "Montag", "Dienstag", "Mittwoch", "Donnerstag", "Freitag", "Samstag"]
                          },
                          months: {
                              shorthand: ["Jan", "Feb", "Mär", "Apr", "Mai", "Jun", "Jul", "Aug", "Sep", "Okt", "Nov", "Dez"],
                              longhand: ["Januar", "Februar", "März", "April", "Mai", "Juni", "Juli", "August", "September", "Oktober", "November", "Dezember"]
                          },
                          firstDayOfWeek: 1,
                          weekAbbreviation: "KW",
                          rangeSeparator: " bis ",
                          scrollTitle: "Zum Ändern scrollen",
                          toggleTitle: "Zum Umschalten klicken",
                          time_24hr: !0
                      };
                  M.l10ns.de = L, M.l10ns;
                  var T = {
                          weekdays: {
                              shorthand: ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"],
                              longhand: ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"]
                          },
                          months: {
                              shorthand: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
                              longhand: ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"]
                          },
                          daysInMonth: [31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31],
                          firstDayOfWeek: 0,
                          ordinal: function(e) {
                              var t = e % 100;
                              if (t > 3 && t < 21) return "th";
                              switch (t % 10) {
                                  case 1:
                                      return "st";
                                  case 2:
                                      return "nd";
                                  case 3:
                                      return "rd";
                                  default:
                                      return "th"
                              }
                          },
                          rangeSeparator: " to ",
                          weekAbbreviation: "Wk",
                          scrollTitle: "Scroll to increment",
                          toggleTitle: "Click to toggle",
                          amPM: ["AM", "PM"],
                          yearAriaLabel: "Year",
                          monthAriaLabel: "Month",
                          hourAriaLabel: "Hour",
                          minuteAriaLabel: "Minute",
                          time_24hr: !1
                      },
                      D = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      E = {
                          firstDayOfWeek: 1,
                          rangeSeparator: " ĝis ",
                          weekAbbreviation: "Sem",
                          scrollTitle: "Rulumu por pligrandigi la valoron",
                          toggleTitle: "Klaku por ŝalti",
                          weekdays: {
                              shorthand: ["Dim", "Lun", "Mar", "Mer", "Ĵaŭ", "Ven", "Sab"],
                              longhand: ["dimanĉo", "lundo", "mardo", "merkredo", "ĵaŭdo", "vendredo", "sabato"]
                          },
                          months: {
                              shorthand: ["Jan", "Feb", "Mar", "Apr", "Maj", "Jun", "Jul", "Aŭg", "Sep", "Okt", "Nov", "Dec"],
                              longhand: ["januaro", "februaro", "marto", "aprilo", "majo", "junio", "julio", "aŭgusto", "septembro", "oktobro", "novembro", "decembro"]
                          },
                          ordinal: function() {
                              return "-a"
                          },
                          time_24hr: !0
                      };
                  D.l10ns.eo = E, D.l10ns;
                  var x = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      A = {
                          weekdays: {
                              shorthand: ["Dom", "Lun", "Mar", "Mié", "Jue", "Vie", "Sáb"],
                              longhand: ["Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"]
                          },
                          months: {
                              shorthand: ["Ene", "Feb", "Mar", "Abr", "May", "Jun", "Jul", "Ago", "Sep", "Oct", "Nov", "Dic"],
                              longhand: ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"]
                          },
                          ordinal: function() {
                              return "º"
                          },
                          firstDayOfWeek: 1,
                          rangeSeparator: " a ",
                          time_24hr: !0
                      };
                  x.l10ns.es = A, x.l10ns;
                  var P = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      O = {
                          weekdays: {
                              shorthand: ["P", "E", "T", "K", "N", "R", "L"],
                              longhand: ["Pühapäev", "Esmaspäev", "Teisipäev", "Kolmapäev", "Neljapäev", "Reede", "Laupäev"]
                          },
                          months: {
                              shorthand: ["Jaan", "Veebr", "Märts", "Apr", "Mai", "Juuni", "Juuli", "Aug", "Sept", "Okt", "Nov", "Dets"],
                              longhand: ["Jaanuar", "Veebruar", "Märts", "Aprill", "Mai", "Juuni", "Juuli", "August", "September", "Oktoober", "November", "Detsember"]
                          },
                          firstDayOfWeek: 1,
                          ordinal: function() {
                              return "."
                          },
                          weekAbbreviation: "Näd",
                          rangeSeparator: " kuni ",
                          scrollTitle: "Keri, et suurendada",
                          toggleTitle: "Klõpsa, et vahetada",
                          time_24hr: !0
                      };
                  P.l10ns.et = O, P.l10ns;
                  var I = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      F = {
                          weekdays: {
                              shorthand: ["یک", "دو", "سه", "چهار", "پنج", "جمعه", "شنبه"],
                              longhand: ["یک‌شنبه", "دوشنبه", "سه‌شنبه", "چهارشنبه", "پنچ‌شنبه", "جمعه", "شنبه"]
                          },
                          months: {
                              shorthand: ["ژانویه", "فوریه", "مارس", "آوریل", "مه", "ژوئن", "ژوئیه", "اوت", "سپتامبر", "اکتبر", "نوامبر", "دسامبر"],
                              longhand: ["ژانویه", "فوریه", "مارس", "آوریل", "مه", "ژوئن", "ژوئیه", "اوت", "سپتامبر", "اکتبر", "نوامبر", "دسامبر"]
                          },
                          firstDayOfWeek: 6,
                          ordinal: function() {
                              return ""
                          }
                      };
                  I.l10ns.fa = F, I.l10ns;
                  var R = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      j = {
                          firstDayOfWeek: 1,
                          weekdays: {
                              shorthand: ["su", "ma", "ti", "ke", "to", "pe", "la"],
                              longhand: ["sunnuntai", "maanantai", "tiistai", "keskiviikko", "torstai", "perjantai", "lauantai"]
                          },
                          months: {
                              shorthand: ["tammi", "helmi", "maalis", "huhti", "touko", "kesä", "heinä", "elo", "syys", "loka", "marras", "joulu"],
                              longhand: ["tammikuu", "helmikuu", "maaliskuu", "huhtikuu", "toukokuu", "kesäkuu", "heinäkuu", "elokuu", "syyskuu", "lokakuu", "marraskuu", "joulukuu"]
                          },
                          ordinal: function() {
                              return "."
                          },
                          time_24hr: !0
                      };
                  R.l10ns.fi = j, R.l10ns;
                  var q = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      N = {
                          weekdays: {
                              shorthand: ["Sun", "Mán", "Týs", "Mik", "Hós", "Frí", "Ley"],
                              longhand: ["Sunnudagur", "Mánadagur", "Týsdagur", "Mikudagur", "Hósdagur", "Fríggjadagur", "Leygardagur"]
                          },
                          months: {
                              shorthand: ["Jan", "Feb", "Mar", "Apr", "Mai", "Jun", "Jul", "Aug", "Sep", "Okt", "Nov", "Des"],
                              longhand: ["Januar", "Februar", "Mars", "Apríl", "Mai", "Juni", "Juli", "August", "Septembur", "Oktobur", "Novembur", "Desembur"]
                          },
                          ordinal: function() {
                              return "."
                          },
                          firstDayOfWeek: 1,
                          rangeSeparator: " til ",
                          weekAbbreviation: "vika",
                          scrollTitle: "Rulla fyri at broyta",
                          toggleTitle: "Trýst fyri at skifta",
                          yearAriaLabel: "Ár",
                          time_24hr: !0
                      };
                  q.l10ns.fo = N, q.l10ns;
                  var Y = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      B = {
                          firstDayOfWeek: 1,
                          weekdays: {
                              shorthand: ["dim", "lun", "mar", "mer", "jeu", "ven", "sam"],
                              longhand: ["dimanche", "lundi", "mardi", "mercredi", "jeudi", "vendredi", "samedi"]
                          },
                          months: {
                              shorthand: ["janv", "févr", "mars", "avr", "mai", "juin", "juil", "août", "sept", "oct", "nov", "déc"],
                              longhand: ["janvier", "février", "mars", "avril", "mai", "juin", "juillet", "août", "septembre", "octobre", "novembre", "décembre"]
                          },
                          ordinal: function(e) {
                              return e > 1 ? "" : "er"
                          },
                          rangeSeparator: " au ",
                          weekAbbreviation: "Sem",
                          scrollTitle: "Défiler pour augmenter la valeur",
                          toggleTitle: "Cliquer pour basculer",
                          time_24hr: !0
                      };
                  Y.l10ns.fr = B, Y.l10ns;
                  var J = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      H = {
                          weekdays: {
                              shorthand: ["Κυ", "Δε", "Τρ", "Τε", "Πέ", "Πα", "Σά"],
                              longhand: ["Κυριακή", "Δευτέρα", "Τρίτη", "Τετάρτη", "Πέμπτη", "Παρασκευή", "Σάββατο"]
                          },
                          months: {
                              shorthand: ["Ιαν", "Φεβ", "Μάρ", "Απρ", "Μάι", "Ιούν", "Ιούλ", "Αύγ", "Σεπ", "Οκτ", "Νοέ", "Δεκ"],
                              longhand: ["Ιανουάριος", "Φεβρουάριος", "Μάρτιος", "Απρίλιος", "Μάιος", "Ιούνιος", "Ιούλιος", "Αύγουστος", "Σεπτέμβριος", "Οκτώβριος", "Νοέμβριος", "Δεκέμβριος"]
                          },
                          firstDayOfWeek: 1,
                          ordinal: function() {
                              return ""
                          },
                          weekAbbreviation: "Εβδ",
                          rangeSeparator: " έως ",
                          scrollTitle: "Μετακυλήστε για προσαύξηση",
                          toggleTitle: "Κάντε κλικ για αλλαγή",
                          amPM: ["ΠΜ", "ΜΜ"],
                          yearAriaLabel: "χρόνος",
                          monthAriaLabel: "μήνας",
                          hourAriaLabel: "ώρα",
                          minuteAriaLabel: "λεπτό"
                      };
                  J.l10ns.gr = H, J.l10ns;
                  var z = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      W = {
                          weekdays: {
                              shorthand: ["א", "ב", "ג", "ד", "ה", "ו", "ש"],
                              longhand: ["ראשון", "שני", "שלישי", "רביעי", "חמישי", "שישי", "שבת"]
                          },
                          months: {
                              shorthand: ["ינו׳", "פבר׳", "מרץ", "אפר׳", "מאי", "יוני", "יולי", "אוג׳", "ספט׳", "אוק׳", "נוב׳", "דצמ׳"],
                              longhand: ["ינואר", "פברואר", "מרץ", "אפריל", "מאי", "יוני", "יולי", "אוגוסט", "ספטמבר", "אוקטובר", "נובמבר", "דצמבר"]
                          },
                          rangeSeparator: " אל ",
                          time_24hr: !0
                      };
                  z.l10ns.he = W, z.l10ns;
                  var V = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      U = {
                          weekdays: {
                              shorthand: ["रवि", "सोम", "मंगल", "बुध", "गुरु", "शुक्र", "शनि"],
                              longhand: ["रविवार", "सोमवार", "मंगलवार", "बुधवार", "गुरुवार", "शुक्रवार", "शनिवार"]
                          },
                          months: {
                              shorthand: ["जन", "फर", "मार्च", "अप्रेल", "मई", "जून", "जूलाई", "अग", "सित", "अक्ट", "नव", "दि"],
                              longhand: ["जनवरी ", "फरवरी", "मार्च", "अप्रेल", "मई", "जून", "जूलाई", "अगस्त ", "सितम्बर", "अक्टूबर", "नवम्बर", "दिसम्बर"]
                          }
                      };
                  V.l10ns.hi = U, V.l10ns;
                  var G = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      K = {
                          firstDayOfWeek: 1,
                          weekdays: {
                              shorthand: ["Ned", "Pon", "Uto", "Sri", "Čet", "Pet", "Sub"],
                              longhand: ["Nedjelja", "Ponedjeljak", "Utorak", "Srijeda", "Četvrtak", "Petak", "Subota"]
                          },
                          months: {
                              shorthand: ["Sij", "Velj", "Ožu", "Tra", "Svi", "Lip", "Srp", "Kol", "Ruj", "Lis", "Stu", "Pro"],
                              longhand: ["Siječanj", "Veljača", "Ožujak", "Travanj", "Svibanj", "Lipanj", "Srpanj", "Kolovoz", "Rujan", "Listopad", "Studeni", "Prosinac"]
                          },
                          time_24hr: !0
                      };
                  G.l10ns.hr = K, G.l10ns;
                  var Q = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      Z = {
                          firstDayOfWeek: 1,
                          weekdays: {
                              shorthand: ["V", "H", "K", "Sz", "Cs", "P", "Szo"],
                              longhand: ["Vasárnap", "Hétfő", "Kedd", "Szerda", "Csütörtök", "Péntek", "Szombat"]
                          },
                          months: {
                              shorthand: ["Jan", "Feb", "Már", "Ápr", "Máj", "Jún", "Júl", "Aug", "Szep", "Okt", "Nov", "Dec"],
                              longhand: ["Január", "Február", "Március", "Április", "Május", "Június", "Július", "Augusztus", "Szeptember", "Október", "November", "December"]
                          },
                          ordinal: function() {
                              return "."
                          },
                          weekAbbreviation: "Hét",
                          scrollTitle: "Görgessen",
                          toggleTitle: "Kattintson a váltáshoz",
                          rangeSeparator: " - ",
                          time_24hr: !0
                      };
                  Q.l10ns.hu = Z, Q.l10ns;
                  var X = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      ee = {
                          weekdays: {
                              shorthand: ["Կիր", "Երկ", "Երք", "Չրք", "Հնգ", "Ուրբ", "Շբթ"],
                              longhand: ["Կիրակի", "Եկուշաբթի", "Երեքշաբթի", "Չորեքշաբթի", "Հինգշաբթի", "Ուրբաթ", "Շաբաթ"]
                          },
                          months: {
                              shorthand: ["Հնվ", "Փտր", "Մար", "Ապր", "Մայ", "Հնս", "Հլս", "Օգս", "Սեպ", "Հոկ", "Նմբ", "Դեկ"],
                              longhand: ["Հունվար", "Փետրվար", "Մարտ", "Ապրիլ", "Մայիս", "Հունիս", "Հուլիս", "Օգոստոս", "Սեպտեմբեր", "Հոկտեմբեր", "Նոյեմբեր", "Դեկտեմբեր"]
                          },
                          firstDayOfWeek: 1,
                          ordinal: function() {
                              return ""
                          },
                          rangeSeparator: " — ",
                          weekAbbreviation: "ՇԲՏ",
                          scrollTitle: "Ոլորեք՝ մեծացնելու համար",
                          toggleTitle: "Սեղմեք՝ փոխելու համար",
                          amPM: ["ՄԿ", "ԿՀ"],
                          yearAriaLabel: "Տարի",
                          monthAriaLabel: "Ամիս",
                          hourAriaLabel: "Ժամ",
                          minuteAriaLabel: "Րոպե",
                          time_24hr: !0
                      };
                  X.l10ns.hy = ee, X.l10ns;
                  var te = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      ne = {
                          weekdays: {
                              shorthand: ["Min", "Sen", "Sel", "Rab", "Kam", "Jum", "Sab"],
                              longhand: ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"]
                          },
                          months: {
                              shorthand: ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"],
                              longhand: ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"]
                          },
                          firstDayOfWeek: 1,
                          ordinal: function() {
                              return ""
                          },
                          time_24hr: !0,
                          rangeSeparator: " - "
                      };
                  te.l10ns.id = ne, te.l10ns;
                  var ae = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      re = {
                          weekdays: {
                              shorthand: ["Sun", "Mán", "Þri", "Mið", "Fim", "Fös", "Lau"],
                              longhand: ["Sunnudagur", "Mánudagur", "Þriðjudagur", "Miðvikudagur", "Fimmtudagur", "Föstudagur", "Laugardagur"]
                          },
                          months: {
                              shorthand: ["Jan", "Feb", "Mar", "Apr", "Maí", "Jún", "Júl", "Ágú", "Sep", "Okt", "Nóv", "Des"],
                              longhand: ["Janúar", "Febrúar", "Mars", "Apríl", "Maí", "Júní", "Júlí", "Ágúst", "September", "Október", "Nóvember", "Desember"]
                          },
                          ordinal: function() {
                              return "."
                          },
                          firstDayOfWeek: 1,
                          rangeSeparator: " til ",
                          weekAbbreviation: "vika",
                          yearAriaLabel: "Ár",
                          time_24hr: !0
                      };
                  ae.l10ns.is = re, ae.l10ns;
                  var ie = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      se = {
                          weekdays: {
                              shorthand: ["Dom", "Lun", "Mar", "Mer", "Gio", "Ven", "Sab"],
                              longhand: ["Domenica", "Lunedì", "Martedì", "Mercoledì", "Giovedì", "Venerdì", "Sabato"]
                          },
                          months: {
                              shorthand: ["Gen", "Feb", "Mar", "Apr", "Mag", "Giu", "Lug", "Ago", "Set", "Ott", "Nov", "Dic"],
                              longhand: ["Gennaio", "Febbraio", "Marzo", "Aprile", "Maggio", "Giugno", "Luglio", "Agosto", "Settembre", "Ottobre", "Novembre", "Dicembre"]
                          },
                          firstDayOfWeek: 1,
                          ordinal: function() {
                              return "°"
                          },
                          rangeSeparator: " al ",
                          weekAbbreviation: "Se",
                          scrollTitle: "Scrolla per aumentare",
                          toggleTitle: "Clicca per cambiare",
                          time_24hr: !0
                      };
                  ie.l10ns.it = se, ie.l10ns;
                  var oe = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      le = {
                          weekdays: {
                              shorthand: ["日", "月", "火", "水", "木", "金", "土"],
                              longhand: ["日曜日", "月曜日", "火曜日", "水曜日", "木曜日", "金曜日", "土曜日"]
                          },
                          months: {
                              shorthand: ["1月", "2月", "3月", "4月", "5月", "6月", "7月", "8月", "9月", "10月", "11月", "12月"],
                              longhand: ["1月", "2月", "3月", "4月", "5月", "6月", "7月", "8月", "9月", "10月", "11月", "12月"]
                          },
                          time_24hr: !0,
                          rangeSeparator: " から ",
                          monthAriaLabel: "月",
                          amPM: ["午前", "午後"],
                          yearAriaLabel: "年",
                          hourAriaLabel: "時間",
                          minuteAriaLabel: "分"
                      };
                  oe.l10ns.ja = le, oe.l10ns;
                  var de = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      ce = {
                          weekdays: {
                              shorthand: ["კვ", "ორ", "სა", "ოთ", "ხუ", "პა", "შა"],
                              longhand: ["კვირა", "ორშაბათი", "სამშაბათი", "ოთხშაბათი", "ხუთშაბათი", "პარასკევი", "შაბათი"]
                          },
                          months: {
                              shorthand: ["იან", "თებ", "მარ", "აპრ", "მაი", "ივნ", "ივლ", "აგვ", "სექ", "ოქტ", "ნოე", "დეკ"],
                              longhand: ["იანვარი", "თებერვალი", "მარტი", "აპრილი", "მაისი", "ივნისი", "ივლისი", "აგვისტო", "სექტემბერი", "ოქტომბერი", "ნოემბერი", "დეკემბერი"]
                          },
                          firstDayOfWeek: 1,
                          ordinal: function() {
                              return ""
                          },
                          rangeSeparator: " — ",
                          weekAbbreviation: "კვ.",
                          scrollTitle: "დასქროლეთ გასადიდებლად",
                          toggleTitle: "დააკლიკეთ გადართვისთვის",
                          amPM: ["AM", "PM"],
                          yearAriaLabel: "წელი",
                          time_24hr: !0
                      };
                  de.l10ns.ka = ce, de.l10ns;
                  var ue = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      me = {
                          weekdays: {
                              shorthand: ["일", "월", "화", "수", "목", "금", "토"],
                              longhand: ["일요일", "월요일", "화요일", "수요일", "목요일", "금요일", "토요일"]
                          },
                          months: {
                              shorthand: ["1월", "2월", "3월", "4월", "5월", "6월", "7월", "8월", "9월", "10월", "11월", "12월"],
                              longhand: ["1월", "2월", "3월", "4월", "5월", "6월", "7월", "8월", "9월", "10월", "11월", "12월"]
                          },
                          ordinal: function() {
                              return "일"
                          },
                          rangeSeparator: " ~ ",
                          amPM: ["오전", "오후"]
                      };
                  ue.l10ns.ko = me, ue.l10ns;
                  var pe = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      he = {
                          weekdays: {
                              shorthand: ["អាទិត្យ", "ចន្ទ", "អង្គារ", "ពុធ", "ព្រហស.", "សុក្រ", "សៅរ៍"],
                              longhand: ["អាទិត្យ", "ចន្ទ", "អង្គារ", "ពុធ", "ព្រហស្បតិ៍", "សុក្រ", "សៅរ៍"]
                          },
                          months: {
                              shorthand: ["មករា", "កុម្ភះ", "មីនា", "មេសា", "ឧសភា", "មិថុនា", "កក្កដា", "សីហា", "កញ្ញា", "តុលា", "វិច្ឆិកា", "ធ្នូ"],
                              longhand: ["មករា", "កុម្ភះ", "មីនា", "មេសា", "ឧសភា", "មិថុនា", "កក្កដា", "សីហា", "កញ្ញា", "តុលា", "វិច្ឆិកា", "ធ្នូ"]
                          },
                          ordinal: function() {
                              return ""
                          },
                          firstDayOfWeek: 1,
                          rangeSeparator: " ដល់ ",
                          weekAbbreviation: "សប្តាហ៍",
                          scrollTitle: "រំកិលដើម្បីបង្កើន",
                          toggleTitle: "ចុចដើម្បីផ្លាស់ប្ដូរ",
                          yearAriaLabel: "ឆ្នាំ",
                          time_24hr: !0
                      };
                  pe.l10ns.km = he, pe.l10ns;
                  var ge = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      fe = {
                          weekdays: {
                              shorthand: ["Жс", "Дс", "Сc", "Ср", "Бс", "Жм", "Сб"],
                              longhand: ["Жексенбi", "Дүйсенбi", "Сейсенбi", "Сәрсенбi", "Бейсенбi", "Жұма", "Сенбi"]
                          },
                          months: {
                              shorthand: ["Қаң", "Ақп", "Нау", "Сәу", "Мам", "Мау", "Шiл", "Там", "Қыр", "Қаз", "Қар", "Жел"],
                              longhand: ["Қаңтар", "Ақпан", "Наурыз", "Сәуiр", "Мамыр", "Маусым", "Шiлде", "Тамыз", "Қыркүйек", "Қазан", "Қараша", "Желтоқсан"]
                          },
                          firstDayOfWeek: 1,
                          ordinal: function() {
                              return ""
                          },
                          rangeSeparator: " — ",
                          weekAbbreviation: "Апта",
                          scrollTitle: "Үлкейту үшін айналдырыңыз",
                          toggleTitle: "Ауыстыру үшін басыңыз",
                          amPM: ["ТД", "ТК"],
                          yearAriaLabel: "Жыл"
                      };
                  ge.l10ns.kz = fe, ge.l10ns;
                  var ve = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      we = {
                          weekdays: {
                              shorthand: ["S", "Pr", "A", "T", "K", "Pn", "Š"],
                              longhand: ["Sekmadienis", "Pirmadienis", "Antradienis", "Trečiadienis", "Ketvirtadienis", "Penktadienis", "Šeštadienis"]
                          },
                          months: {
                              shorthand: ["Sau", "Vas", "Kov", "Bal", "Geg", "Bir", "Lie", "Rgp", "Rgs", "Spl", "Lap", "Grd"],
                              longhand: ["Sausis", "Vasaris", "Kovas", "Balandis", "Gegužė", "Birželis", "Liepa", "Rugpjūtis", "Rugsėjis", "Spalis", "Lapkritis", "Gruodis"]
                          },
                          firstDayOfWeek: 1,
                          ordinal: function() {
                              return "-a"
                          },
                          rangeSeparator: " iki ",
                          weekAbbreviation: "Sav",
                          scrollTitle: "Keisti laiką pelės rateliu",
                          toggleTitle: "Perjungti laiko formatą",
                          time_24hr: !0
                      };
                  ve.l10ns.lt = we, ve.l10ns;
                  var ye = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      be = {
                          firstDayOfWeek: 1,
                          weekdays: {
                              shorthand: ["Sv", "Pr", "Ot", "Tr", "Ce", "Pk", "Se"],
                              longhand: ["Svētdiena", "Pirmdiena", "Otrdiena", "Trešdiena", "Ceturtdiena", "Piektdiena", "Sestdiena"]
                          },
                          months: {
                              shorthand: ["Jan", "Feb", "Mar", "Apr", "Mai", "Jūn", "Jūl", "Aug", "Sep", "Okt", "Nov", "Dec"],
                              longhand: ["Janvāris", "Februāris", "Marts", "Aprīlis", "Maijs", "Jūnijs", "Jūlijs", "Augusts", "Septembris", "Oktobris", "Novembris", "Decembris"]
                          },
                          rangeSeparator: " līdz ",
                          time_24hr: !0
                      };
                  ye.l10ns.lv = be, ye.l10ns;
                  var $e = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      _e = {
                          weekdays: {
                              shorthand: ["Не", "По", "Вт", "Ср", "Че", "Пе", "Са"],
                              longhand: ["Недела", "Понеделник", "Вторник", "Среда", "Четврток", "Петок", "Сабота"]
                          },
                          months: {
                              shorthand: ["Јан", "Фев", "Мар", "Апр", "Мај", "Јун", "Јул", "Авг", "Сеп", "Окт", "Ное", "Дек"],
                              longhand: ["Јануари", "Февруари", "Март", "Април", "Мај", "Јуни", "Јули", "Август", "Септември", "Октомври", "Ноември", "Декември"]
                          },
                          firstDayOfWeek: 1,
                          weekAbbreviation: "Нед.",
                          rangeSeparator: " до ",
                          time_24hr: !0
                      };
                  $e.l10ns.mk = _e, $e.l10ns;
                  var ke = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      Se = {
                          firstDayOfWeek: 1,
                          weekdays: {
                              shorthand: ["Да", "Мя", "Лх", "Пү", "Ба", "Бя", "Ня"],
                              longhand: ["Даваа", "Мягмар", "Лхагва", "Пүрэв", "Баасан", "Бямба", "Ням"]
                          },
                          months: {
                              shorthand: ["1-р сар", "2-р сар", "3-р сар", "4-р сар", "5-р сар", "6-р сар", "7-р сар", "8-р сар", "9-р сар", "10-р сар", "11-р сар", "12-р сар"],
                              longhand: ["Нэгдүгээр сар", "Хоёрдугаар сар", "Гуравдугаар сар", "Дөрөвдүгээр сар", "Тавдугаар сар", "Зургаадугаар сар", "Долдугаар сар", "Наймдугаар сар", "Есдүгээр сар", "Аравдугаар сар", "Арваннэгдүгээр сар", "Арванхоёрдугаар сар"]
                          },
                          rangeSeparator: "-с ",
                          time_24hr: !0
                      };
                  ke.l10ns.mn = Se, ke.l10ns;
                  var Ce = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      Me = {
                          weekdays: {
                              shorthand: ["Aha", "Isn", "Sel", "Rab", "Kha", "Jum", "Sab"],
                              longhand: ["Ahad", "Isnin", "Selasa", "Rabu", "Khamis", "Jumaat", "Sabtu"]
                          },
                          months: {
                              shorthand: ["Jan", "Feb", "Mac", "Apr", "Mei", "Jun", "Jul", "Ogo", "Sep", "Okt", "Nov", "Dis"],
                              longhand: ["Januari", "Februari", "Mac", "April", "Mei", "Jun", "Julai", "Ogos", "September", "Oktober", "November", "Disember"]
                          },
                          firstDayOfWeek: 1,
                          ordinal: function() {
                              return ""
                          }
                      };
                  Ce.l10ns;
                  var Le = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      Te = {
                          weekdays: {
                              shorthand: ["နွေ", "လာ", "ဂါ", "ဟူး", "ကြာ", "သော", "နေ"],
                              longhand: ["တနင်္ဂနွေ", "တနင်္လာ", "အင်္ဂါ", "ဗုဒ္ဓဟူး", "ကြာသပတေး", "သောကြာ", "စနေ"]
                          },
                          months: {
                              shorthand: ["ဇန်", "ဖေ", "မတ်", "ပြီ", "မေ", "ဇွန်", "လိုင်", "သြ", "စက်", "အောက်", "နို", "ဒီ"],
                              longhand: ["ဇန်နဝါရီ", "ဖေဖော်ဝါရီ", "မတ်", "ဧပြီ", "မေ", "ဇွန်", "ဇူလိုင်", "သြဂုတ်", "စက်တင်ဘာ", "အောက်တိုဘာ", "နိုဝင်ဘာ", "ဒီဇင်ဘာ"]
                          },
                          firstDayOfWeek: 1,
                          ordinal: function() {
                              return ""
                          },
                          time_24hr: !0
                      };
                  Le.l10ns.my = Te, Le.l10ns;
                  var De = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      Ee = {
                          weekdays: {
                              shorthand: ["zo", "ma", "di", "wo", "do", "vr", "za"],
                              longhand: ["zondag", "maandag", "dinsdag", "woensdag", "donderdag", "vrijdag", "zaterdag"]
                          },
                          months: {
                              shorthand: ["jan", "feb", "mrt", "apr", "mei", "jun", "jul", "aug", "sept", "okt", "nov", "dec"],
                              longhand: ["januari", "februari", "maart", "april", "mei", "juni", "juli", "augustus", "september", "oktober", "november", "december"]
                          },
                          firstDayOfWeek: 1,
                          weekAbbreviation: "wk",
                          rangeSeparator: " t/m ",
                          scrollTitle: "Scroll voor volgende / vorige",
                          toggleTitle: "Klik om te wisselen",
                          time_24hr: !0,
                          ordinal: function(e) {
                              return 1 === e || 8 === e || e >= 20 ? "ste" : "de"
                          }
                      };
                  De.l10ns.nl = Ee, De.l10ns;
                  var xe = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      Ae = {
                          weekdays: {
                              shorthand: ["Sø.", "Må.", "Ty.", "On.", "To.", "Fr.", "La."],
                              longhand: ["Søndag", "Måndag", "Tysdag", "Onsdag", "Torsdag", "Fredag", "Laurdag"]
                          },
                          months: {
                              shorthand: ["Jan", "Feb", "Mars", "Apr", "Mai", "Juni", "Juli", "Aug", "Sep", "Okt", "Nov", "Des"],
                              longhand: ["Januar", "Februar", "Mars", "April", "Mai", "Juni", "Juli", "August", "September", "Oktober", "November", "Desember"]
                          },
                          firstDayOfWeek: 1,
                          rangeSeparator: " til ",
                          weekAbbreviation: "Veke",
                          scrollTitle: "Scroll for å endre",
                          toggleTitle: "Klikk for å veksle",
                          time_24hr: !0,
                          ordinal: function() {
                              return "."
                          }
                      };
                  xe.l10ns.nn = Ae, xe.l10ns;
                  var Pe = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      Oe = {
                          weekdays: {
                              shorthand: ["Søn", "Man", "Tir", "Ons", "Tor", "Fre", "Lør"],
                              longhand: ["Søndag", "Mandag", "Tirsdag", "Onsdag", "Torsdag", "Fredag", "Lørdag"]
                          },
                          months: {
                              shorthand: ["Jan", "Feb", "Mar", "Apr", "Mai", "Jun", "Jul", "Aug", "Sep", "Okt", "Nov", "Des"],
                              longhand: ["Januar", "Februar", "Mars", "April", "Mai", "Juni", "Juli", "August", "September", "Oktober", "November", "Desember"]
                          },
                          firstDayOfWeek: 1,
                          rangeSeparator: " til ",
                          weekAbbreviation: "Uke",
                          scrollTitle: "Scroll for å endre",
                          toggleTitle: "Klikk for å veksle",
                          time_24hr: !0,
                          ordinal: function() {
                              return "."
                          }
                      };
                  Pe.l10ns.no = Oe, Pe.l10ns;
                  var Ie = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      Fe = {
                          weekdays: {
                              shorthand: ["ਐਤ", "ਸੋਮ", "ਮੰਗਲ", "ਬੁੱਧ", "ਵੀਰ", "ਸ਼ੁੱਕਰ", "ਸ਼ਨਿੱਚਰ"],
                              longhand: ["ਐਤਵਾਰ", "ਸੋਮਵਾਰ", "ਮੰਗਲਵਾਰ", "ਬੁੱਧਵਾਰ", "ਵੀਰਵਾਰ", "ਸ਼ੁੱਕਰਵਾਰ", "ਸ਼ਨਿੱਚਰਵਾਰ"]
                          },
                          months: {
                              shorthand: ["ਜਨ", "ਫ਼ਰ", "ਮਾਰ", "ਅਪ੍ਰੈ", "ਮਈ", "ਜੂਨ", "ਜੁਲਾ", "ਅਗ", "ਸਤੰ", "ਅਕ", "ਨਵੰ", "ਦਸੰ"],
                              longhand: ["ਜਨਵਰੀ", "ਫ਼ਰਵਰੀ", "ਮਾਰਚ", "ਅਪ੍ਰੈਲ", "ਮਈ", "ਜੂਨ", "ਜੁਲਾਈ", "ਅਗਸਤ", "ਸਤੰਬਰ", "ਅਕਤੂਬਰ", "ਨਵੰਬਰ", "ਦਸੰਬਰ"]
                          },
                          time_24hr: !0
                      };
                  Ie.l10ns.pa = Fe, Ie.l10ns;
                  var Re = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      je = {
                          weekdays: {
                              shorthand: ["Nd", "Pn", "Wt", "Śr", "Cz", "Pt", "So"],
                              longhand: ["Niedziela", "Poniedziałek", "Wtorek", "Środa", "Czwartek", "Piątek", "Sobota"]
                          },
                          months: {
                              shorthand: ["Sty", "Lut", "Mar", "Kwi", "Maj", "Cze", "Lip", "Sie", "Wrz", "Paź", "Lis", "Gru"],
                              longhand: ["Styczeń", "Luty", "Marzec", "Kwiecień", "Maj", "Czerwiec", "Lipiec", "Sierpień", "Wrzesień", "Październik", "Listopad", "Grudzień"]
                          },
                          rangeSeparator: " do ",
                          weekAbbreviation: "tydz.",
                          scrollTitle: "Przewiń, aby zwiększyć",
                          toggleTitle: "Kliknij, aby przełączyć",
                          firstDayOfWeek: 1,
                          time_24hr: !0,
                          ordinal: function() {
                              return "."
                          }
                      };
                  Re.l10ns.pl = je, Re.l10ns;
                  var qe = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      Ne = {
                          weekdays: {
                              shorthand: ["Dom", "Seg", "Ter", "Qua", "Qui", "Sex", "Sáb"],
                              longhand: ["Domingo", "Segunda-feira", "Terça-feira", "Quarta-feira", "Quinta-feira", "Sexta-feira", "Sábado"]
                          },
                          months: {
                              shorthand: ["Jan", "Fev", "Mar", "Abr", "Mai", "Jun", "Jul", "Ago", "Set", "Out", "Nov", "Dez"],
                              longhand: ["Janeiro", "Fevereiro", "Março", "Abril", "Maio", "Junho", "Julho", "Agosto", "Setembro", "Outubro", "Novembro", "Dezembro"]
                          },
                          rangeSeparator: " até ",
                          time_24hr: !0
                      };
                  qe.l10ns.pt = Ne, qe.l10ns;
                  var Ye = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      Be = {
                          weekdays: {
                              shorthand: ["Dum", "Lun", "Mar", "Mie", "Joi", "Vin", "Sâm"],
                              longhand: ["Duminică", "Luni", "Marți", "Miercuri", "Joi", "Vineri", "Sâmbătă"]
                          },
                          months: {
                              shorthand: ["Ian", "Feb", "Mar", "Apr", "Mai", "Iun", "Iul", "Aug", "Sep", "Oct", "Noi", "Dec"],
                              longhand: ["Ianuarie", "Februarie", "Martie", "Aprilie", "Mai", "Iunie", "Iulie", "August", "Septembrie", "Octombrie", "Noiembrie", "Decembrie"]
                          },
                          firstDayOfWeek: 1,
                          time_24hr: !0,
                          ordinal: function() {
                              return ""
                          }
                      };
                  Ye.l10ns.ro = Be, Ye.l10ns;
                  var Je = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      He = {
                          weekdays: {
                              shorthand: ["Вс", "Пн", "Вт", "Ср", "Чт", "Пт", "Сб"],
                              longhand: ["Воскресенье", "Понедельник", "Вторник", "Среда", "Четверг", "Пятница", "Суббота"]
                          },
                          months: {
                              shorthand: ["Янв", "Фев", "Март", "Апр", "Май", "Июнь", "Июль", "Авг", "Сен", "Окт", "Ноя", "Дек"],
                              longhand: ["Январь", "Февраль", "Март", "Апрель", "Май", "Июнь", "Июль", "Август", "Сентябрь", "Октябрь", "Ноябрь", "Декабрь"]
                          },
                          firstDayOfWeek: 1,
                          ordinal: function() {
                              return ""
                          },
                          rangeSeparator: " — ",
                          weekAbbreviation: "Нед.",
                          scrollTitle: "Прокрутите для увеличения",
                          toggleTitle: "Нажмите для переключения",
                          amPM: ["ДП", "ПП"],
                          yearAriaLabel: "Год",
                          time_24hr: !0
                      };
                  Je.l10ns.ru = He, Je.l10ns;
                  var ze = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      We = {
                          weekdays: {
                              shorthand: ["ඉ", "ස", "අ", "බ", "බ්‍ර", "සි", "සෙ"],
                              longhand: ["ඉරිදා", "සඳුදා", "අඟහරුවාදා", "බදාදා", "බ්‍රහස්පතින්දා", "සිකුරාදා", "සෙනසුරාදා"]
                          },
                          months: {
                              shorthand: ["ජන", "පෙබ", "මාර්", "අප්‍රේ", "මැයි", "ජුනි", "ජූලි", "අගෝ", "සැප්", "ඔක්", "නොවැ", "දෙසැ"],
                              longhand: ["ජනවාරි", "පෙබරවාරි", "මාර්තු", "අප්‍රේල්", "මැයි", "ජුනි", "ජූලි", "අගෝස්තු", "සැප්තැම්බර්", "ඔක්තෝබර්", "නොවැම්බර්", "දෙසැම්බර්"]
                          },
                          time_24hr: !0
                      };
                  ze.l10ns.si = We, ze.l10ns;
                  var Ve = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      Ue = {
                          weekdays: {
                              shorthand: ["Ned", "Pon", "Ut", "Str", "Štv", "Pia", "Sob"],
                              longhand: ["Nedeľa", "Pondelok", "Utorok", "Streda", "Štvrtok", "Piatok", "Sobota"]
                          },
                          months: {
                              shorthand: ["Jan", "Feb", "Mar", "Apr", "Máj", "Jún", "Júl", "Aug", "Sep", "Okt", "Nov", "Dec"],
                              longhand: ["Január", "Február", "Marec", "Apríl", "Máj", "Jún", "Júl", "August", "September", "Október", "November", "December"]
                          },
                          firstDayOfWeek: 1,
                          rangeSeparator: " do ",
                          time_24hr: !0,
                          ordinal: function() {
                              return "."
                          }
                      };
                  Ve.l10ns.sk = Ue, Ve.l10ns;
                  var Ge = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      Ke = {
                          weekdays: {
                              shorthand: ["Ned", "Pon", "Tor", "Sre", "Čet", "Pet", "Sob"],
                              longhand: ["Nedelja", "Ponedeljek", "Torek", "Sreda", "Četrtek", "Petek", "Sobota"]
                          },
                          months: {
                              shorthand: ["Jan", "Feb", "Mar", "Apr", "Maj", "Jun", "Jul", "Avg", "Sep", "Okt", "Nov", "Dec"],
                              longhand: ["Januar", "Februar", "Marec", "April", "Maj", "Junij", "Julij", "Avgust", "September", "Oktober", "November", "December"]
                          },
                          firstDayOfWeek: 1,
                          rangeSeparator: " do ",
                          time_24hr: !0,
                          ordinal: function() {
                              return "."
                          }
                      };
                  Ge.l10ns.sl = Ke, Ge.l10ns;
                  var Qe = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      Ze = {
                          weekdays: {
                              shorthand: ["Di", "Hë", "Ma", "Më", "En", "Pr", "Sh"],
                              longhand: ["E Diel", "E Hënë", "E Martë", "E Mërkurë", "E Enjte", "E Premte", "E Shtunë"]
                          },
                          months: {
                              shorthand: ["Jan", "Shk", "Mar", "Pri", "Maj", "Qer", "Kor", "Gus", "Sht", "Tet", "Nën", "Dhj"],
                              longhand: ["Janar", "Shkurt", "Mars", "Prill", "Maj", "Qershor", "Korrik", "Gusht", "Shtator", "Tetor", "Nëntor", "Dhjetor"]
                          },
                          firstDayOfWeek: 1,
                          rangeSeparator: " deri ",
                          weekAbbreviation: "Java",
                          yearAriaLabel: "Viti",
                          monthAriaLabel: "Muaji",
                          hourAriaLabel: "Ora",
                          minuteAriaLabel: "Minuta",
                          time_24hr: !0
                      };
                  Qe.l10ns.sq = Ze, Qe.l10ns;
                  var Xe = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      et = {
                          weekdays: {
                              shorthand: ["Ned", "Pon", "Uto", "Sre", "Čet", "Pet", "Sub"],
                              longhand: ["Nedelja", "Ponedeljak", "Utorak", "Sreda", "Četvrtak", "Petak", "Subota"]
                          },
                          months: {
                              shorthand: ["Jan", "Feb", "Mar", "Apr", "Maj", "Jun", "Jul", "Avg", "Sep", "Okt", "Nov", "Dec"],
                              longhand: ["Januar", "Februar", "Mart", "April", "Maj", "Jun", "Jul", "Avgust", "Septembar", "Oktobar", "Novembar", "Decembar"]
                          },
                          firstDayOfWeek: 1,
                          weekAbbreviation: "Ned.",
                          rangeSeparator: " do ",
                          time_24hr: !0
                      };
                  Xe.l10ns.sr = et, Xe.l10ns;
                  var tt = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      nt = {
                          firstDayOfWeek: 1,
                          weekAbbreviation: "v",
                          weekdays: {
                              shorthand: ["sön", "mån", "tis", "ons", "tor", "fre", "lör"],
                              longhand: ["söndag", "måndag", "tisdag", "onsdag", "torsdag", "fredag", "lördag"]
                          },
                          months: {
                              shorthand: ["jan", "feb", "mar", "apr", "maj", "jun", "jul", "aug", "sep", "okt", "nov", "dec"],
                              longhand: ["januari", "februari", "mars", "april", "maj", "juni", "juli", "augusti", "september", "oktober", "november", "december"]
                          },
                          rangeSeparator: " till ",
                          time_24hr: !0,
                          ordinal: function() {
                              return "."
                          }
                      };
                  tt.l10ns.sv = nt, tt.l10ns;
                  var at = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      rt = {
                          weekdays: {
                              shorthand: ["อา", "จ", "อ", "พ", "พฤ", "ศ", "ส"],
                              longhand: ["อาทิตย์", "จันทร์", "อังคาร", "พุธ", "พฤหัสบดี", "ศุกร์", "เสาร์"]
                          },
                          months: {
                              shorthand: ["ม.ค.", "ก.พ.", "มี.ค.", "เม.ย.", "พ.ค.", "มิ.ย.", "ก.ค.", "ส.ค.", "ก.ย.", "ต.ค.", "พ.ย.", "ธ.ค."],
                              longhand: ["มกราคม", "กุมภาพันธ์", "มีนาคม", "เมษายน", "พฤษภาคม", "มิถุนายน", "กรกฎาคม", "สิงหาคม", "กันยายน", "ตุลาคม", "พฤศจิกายน", "ธันวาคม"]
                          },
                          firstDayOfWeek: 1,
                          rangeSeparator: " ถึง ",
                          scrollTitle: "เลื่อนเพื่อเพิ่มหรือลด",
                          toggleTitle: "คลิกเพื่อเปลี่ยน",
                          time_24hr: !0,
                          ordinal: function() {
                              return ""
                          }
                      };
                  at.l10ns.th = rt, at.l10ns;
                  var it = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      st = {
                          weekdays: {
                              shorthand: ["Paz", "Pzt", "Sal", "Çar", "Per", "Cum", "Cmt"],
                              longhand: ["Pazar", "Pazartesi", "Salı", "Çarşamba", "Perşembe", "Cuma", "Cumartesi"]
                          },
                          months: {
                              shorthand: ["Oca", "Şub", "Mar", "Nis", "May", "Haz", "Tem", "Ağu", "Eyl", "Eki", "Kas", "Ara"],
                              longhand: ["Ocak", "Şubat", "Mart", "Nisan", "Mayıs", "Haziran", "Temmuz", "Ağustos", "Eylül", "Ekim", "Kasım", "Aralık"]
                          },
                          firstDayOfWeek: 1,
                          ordinal: function() {
                              return "."
                          },
                          rangeSeparator: " - ",
                          weekAbbreviation: "Hf",
                          scrollTitle: "Artırmak için kaydırın",
                          toggleTitle: "Aç/Kapa",
                          amPM: ["ÖÖ", "ÖS"],
                          time_24hr: !0
                      };
                  it.l10ns.tr = st, it.l10ns;
                  var ot = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      lt = {
                          firstDayOfWeek: 1,
                          weekdays: {
                              shorthand: ["Нд", "Пн", "Вт", "Ср", "Чт", "Пт", "Сб"],
                              longhand: ["Неділя", "Понеділок", "Вівторок", "Середа", "Четвер", "П'ятниця", "Субота"]
                          },
                          months: {
                              shorthand: ["Січ", "Лют", "Бер", "Кві", "Тра", "Чер", "Лип", "Сер", "Вер", "Жов", "Лис", "Гру"],
                              longhand: ["Січень", "Лютий", "Березень", "Квітень", "Травень", "Червень", "Липень", "Серпень", "Вересень", "Жовтень", "Листопад", "Грудень"]
                          },
                          time_24hr: !0
                      };
                  ot.l10ns.uk = lt, ot.l10ns;
                  var dt = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      ct = {
                          weekdays: {
                              shorthand: ["Якш", "Душ", "Сеш", "Чор", "Пай", "Жум", "Шан"],
                              longhand: ["Якшанба", "Душанба", "Сешанба", "Чоршанба", "Пайшанба", "Жума", "Шанба"]
                          },
                          months: {
                              shorthand: ["Янв", "Фев", "Мар", "Апр", "Май", "Июн", "Июл", "Авг", "Сен", "Окт", "Ноя", "Дек"],
                              longhand: ["Январ", "Феврал", "Март", "Апрел", "Май", "Июн", "Июл", "Август", "Сентябр", "Октябр", "Ноябр", "Декабр"]
                          },
                          firstDayOfWeek: 1,
                          ordinal: function() {
                              return ""
                          },
                          rangeSeparator: " — ",
                          weekAbbreviation: "Ҳафта",
                          scrollTitle: "Катталаштириш учун айлантиринг",
                          toggleTitle: "Ўтиш учун босинг",
                          amPM: ["AM", "PM"],
                          yearAriaLabel: "Йил",
                          time_24hr: !0
                      };
                  dt.l10ns.uz = ct, dt.l10ns;
                  var ut = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      mt = {
                          weekdays: {
                              shorthand: ["Ya", "Du", "Se", "Cho", "Pa", "Ju", "Sha"],
                              longhand: ["Yakshanba", "Dushanba", "Seshanba", "Chorshanba", "Payshanba", "Juma", "Shanba"]
                          },
                          months: {
                              shorthand: ["Yan", "Fev", "Mar", "Apr", "May", "Iyun", "Iyul", "Avg", "Sen", "Okt", "Noy", "Dek"],
                              longhand: ["Yanvar", "Fevral", "Mart", "Aprel", "May", "Iyun", "Iyul", "Avgust", "Sentabr", "Oktabr", "Noyabr", "Dekabr"]
                          },
                          firstDayOfWeek: 1,
                          ordinal: function() {
                              return ""
                          },
                          rangeSeparator: " — ",
                          weekAbbreviation: "Hafta",
                          scrollTitle: "Kattalashtirish uchun aylantiring",
                          toggleTitle: "O‘tish uchun bosing",
                          amPM: ["AM", "PM"],
                          yearAriaLabel: "Yil",
                          time_24hr: !0
                      };
                  ut.l10ns.uz_latn = mt, ut.l10ns;
                  var pt = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      ht = {
                          weekdays: {
                              shorthand: ["CN", "T2", "T3", "T4", "T5", "T6", "T7"],
                              longhand: ["Chủ nhật", "Thứ hai", "Thứ ba", "Thứ tư", "Thứ năm", "Thứ sáu", "Thứ bảy"]
                          },
                          months: {
                              shorthand: ["Th1", "Th2", "Th3", "Th4", "Th5", "Th6", "Th7", "Th8", "Th9", "Th10", "Th11", "Th12"],
                              longhand: ["Tháng một", "Tháng hai", "Tháng ba", "Tháng tư", "Tháng năm", "Tháng sáu", "Tháng bảy", "Tháng tám", "Tháng chín", "Tháng mười", "Tháng mười một", "Tháng mười hai"]
                          },
                          firstDayOfWeek: 1,
                          rangeSeparator: " đến "
                      };
                  pt.l10ns.vn = ht, pt.l10ns;
                  var gt = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      ft = {
                          weekdays: {
                              shorthand: ["周日", "周一", "周二", "周三", "周四", "周五", "周六"],
                              longhand: ["星期日", "星期一", "星期二", "星期三", "星期四", "星期五", "星期六"]
                          },
                          months: {
                              shorthand: ["一月", "二月", "三月", "四月", "五月", "六月", "七月", "八月", "九月", "十月", "十一月", "十二月"],
                              longhand: ["一月", "二月", "三月", "四月", "五月", "六月", "七月", "八月", "九月", "十月", "十一月", "十二月"]
                          },
                          rangeSeparator: " 至 ",
                          weekAbbreviation: "周",
                          scrollTitle: "滚动切换",
                          toggleTitle: "点击切换 12/24 小时时制"
                      };
                  gt.l10ns.zh = ft, gt.l10ns;
                  var vt = "undefined" != typeof window && void 0 !== window.flatpickr ? window.flatpickr : {
                          l10ns: {}
                      },
                      wt = {
                          weekdays: {
                              shorthand: ["週日", "週一", "週二", "週三", "週四", "週五", "週六"],
                              longhand: ["星期日", "星期一", "星期二", "星期三", "星期四", "星期五", "星期六"]
                          },
                          months: {
                              shorthand: ["一月", "二月", "三月", "四月", "五月", "六月", "七月", "八月", "九月", "十月", "十一月", "十二月"],
                              longhand: ["一月", "二月", "三月", "四月", "五月", "六月", "七月", "八月", "九月", "十月", "十一月", "十二月"]
                          },
                          rangeSeparator: " 至 ",
                          weekAbbreviation: "週",
                          scrollTitle: "滾動切換",
                          toggleTitle: "點擊切換 12/24 小時時制"
                      };
                  vt.l10ns.zh_tw = wt, vt.l10ns;
                  var yt = {
                      ar: a,
                      at: i,
                      az: o,
                      be: d,
                      bg: p,
                      bn: g,
                      bs: u,
                      ca: v,
                      ckb: y,
                      cat: v,
                      cs: $,
                      cy: k,
                      da: C,
                      de: L,
                      default: t({}, T),
                      en: T,
                      eo: E,
                      es: A,
                      et: O,
                      fa: F,
                      fi: j,
                      fo: N,
                      fr: B,
                      gr: H,
                      he: W,
                      hi: U,
                      hr: K,
                      hu: Z,
                      hy: ee,
                      id: ne,
                      is: re,
                      it: se,
                      ja: le,
                      ka: ce,
                      ko: me,
                      km: he,
                      kz: fe,
                      lt: we,
                      lv: be,
                      mk: _e,
                      mn: Se,
                      ms: Me,
                      my: Te,
                      nl: Ee,
                      nn: Ae,
                      no: Oe,
                      pa: Fe,
                      pl: je,
                      pt: Ne,
                      ro: Be,
                      ru: He,
                      si: We,
                      sk: Ue,
                      sl: Ke,
                      sq: Ze,
                      sr: et,
                      sv: nt,
                      th: rt,
                      tr: st,
                      uk: lt,
                      vn: ht,
                      zh: ft,
                      zh_tw: wt,
                      uz: ct,
                      uz_latn: mt
                  };
                  e.default = yt, Object.defineProperty(e, "__esModule", {
                      value: !0
                  })
              }(t)
          },
          6495: e => {
              ! function(t, n) {
                  var a = n.jQuery;
                  e.exports = a ? t(n, a) : function(e) {
                      if (e && !e.fn) throw "Provide jQuery or null";
                      return t(n, e)
                  }
              }((function(e, t) {
                  "use strict";
                  var n = !1 === t;
                  t = t && t.fn ? t : e.jQuery;
                  var a, r, i, s, o, l, d, c, u, m, p, h, g, f, v, w, y, b, $, _, k, S, C = "v1.0.14",
                      M = "_ocp",
                      L = /[ \t]*(\r\n|\n|\r)/g,
                      T = /\\(['"\\])/g,
                      D = /['"\\]/g,
                      E = /(?:\x08|^)(onerror:)?(?:(~?)(([\w$.]+):)?([^\x08]+))\x08(,)?([^\x08]+)/gi,
                      x = /^if\s/,
                      A = /<(\w+)[>\s]/,
                      P = /[\x00`><\"'&=]/,
                      O = /^on[A-Z]|^convert(Back)?$/,
                      I = /^\#\d+_`[\s\S]*\/\d+_`$/,
                      F = /[\x00`><"'&=]/g,
                      R = /[&<>]/g,
                      j = /&(amp|gt|lt);/g,
                      q = /\[['"]?|['"]?\]/g,
                      N = 0,
                      Y = {
                          "&": "&amp;",
                          "<": "&lt;",
                          ">": "&gt;",
                          "\0": "&#0;",
                          "'": "&#39;",
                          '"': "&#34;",
                          "`": "&#96;",
                          "=": "&#61;"
                      },
                      B = {
                          amp: "&",
                          gt: ">",
                          lt: "<"
                      },
                      J = "html",
                      H = "string",
                      z = "object",
                      W = "data-jsv-tmpl",
                      V = "jsvTmpl",
                      U = "For #index in nested block use #getIndex().",
                      G = {},
                      K = {},
                      Q = e.jsrender,
                      Z = Q && t && !t.render,
                      X = {
                          template: {
                              compile: function e(n, a, r, i) {
                                  function o(a) {
                                      var s, o;
                                      if (typeof a === H || a.nodeType > 0 && (l = a)) {
                                          if (!l && (/^\.?\/[^\\:*?"<>]*$/.test(a) ? (o = c[n = n || a]) ? a = o : l = document.getElementById(a) : "#" === a.charAt(0) && (l = document.getElementById(a.slice(1))), !l && t.fn && !h.rTmpl.test(a))) try {
                                              l = t(a, document)[0]
                                          } catch (e) {}
                                          l && ("SCRIPT" !== l.tagName && ke(a + ": Use script block, not " + l.tagName), i ? a = l.innerHTML : ((s = l.getAttribute(W)) && (s !== V ? (a = c[s], delete c[s]) : t.fn && (a = t.data(l)[V])), s && a || (n = n || (t.fn ? V : a), a = e(n, l.innerHTML, r, i)), a.tmplName = n = n || s, n !== V && (c[n] = a), l.setAttribute(W, n), t.fn && t.data(l, V, a))), l = void 0
                                      } else a.fn || (a = void 0);
                                      return a
                                  }
                                  var l, d, m = a = a || "";
                                  h._html = u.html, 0 === i && (i = void 0, m = o(m));
                                  (i = i || (a.markup ? a.bnds ? se({}, a) : a : {})).tmplName = i.tmplName || n || "unnamed", r && (i._parentTmpl = r);
                                  !m && a.markup && (m = o(a.markup)) && m.fn && (m = m.markup);
                                  if (void 0 !== m) return m.render || a.render ? m.tmpls && (d = m) : (a = ve(m, i), Ce(m.replace(D, "\\$&"), a)), d || (d = se((function() {
                                      return d.render.apply(d, arguments)
                                  }), a), function(e) {
                                      var t, n, a;
                                      for (t in X) e[n = t + "s"] && (a = e[n], e[n] = {}, s[n](a, e))
                                  }(d)), d
                              }
                          },
                          tag: {
                              compile: function(e, t, n) {
                                  var a, r, i, s = new h._tg;

                                  function o() {
                                      var t = this;
                                      t._ = {
                                          unlinked: !0
                                      }, t.inline = !0, t.tagName = e
                                  }
                                  l(t) ? t = {
                                      depends: t.depends,
                                      render: t
                                  } : typeof t === H && (t = {
                                      template: t
                                  });
                                  if (r = t.baseTag)
                                      for (i in t.flow = !!t.flow, (r = typeof r === H ? n && n.tags[r] || p[r] : r) || ke('baseTag: "' + t.baseTag + '" not found'), s = se(s, r), t) s[i] = te(r[i], t[i]);
                                  else s = se(s, t);
                                  void 0 !== (a = s.template) && (s.template = typeof a === H ? c[a] || c(a) : a);
                                  (o.prototype = s).constructor = s._ctr = o, n && (s._parentTmpl = n);
                                  return s
                              }
                          },
                          viewModel: {
                              compile: function(e, n) {
                                  var a, r, i, s = this,
                                      c = n.getters,
                                      u = n.extend,
                                      m = n.id,
                                      p = t.extend({
                                          _is: e || "unnamed",
                                          unmap: k,
                                          merge: _
                                      }, u),
                                      h = "",
                                      g = "",
                                      f = c ? c.length : 0,
                                      v = t.observable,
                                      w = {};

                                  function y(e) {
                                      r.apply(this, e)
                                  }

                                  function b() {
                                      return new y(arguments)
                                  }

                                  function $(e, t) {
                                      for (var n, a, r, i, o, l = 0; l < f; l++) n = void 0, typeof(r = c[l]) !== H && (r = (n = r).getter, o = n.parentRef), void 0 === (i = e[r]) && n && void 0 !== (a = n.defaultVal) && (i = ge(a, e)), t(i, n && s[n.type], r, o)
                                  }

                                  function _(e, t, n) {
                                      e = typeof e === H ? JSON.parse(e) : e;
                                      var a, r, i, s, l, c, u, p, h, g, f = 0,
                                          y = this;
                                      if (d(y)) {
                                          for (u = {}, h = [], r = e.length, i = y.length; f < r; f++) {
                                              for (p = e[f], c = !1, a = 0; a < i && !c; a++) u[a] || (l = y[a], m && (u[a] = c = typeof m === H ? p[m] && (w[m] ? l[m]() : l[m]) === p[m] : m(l, p)));
                                              c ? (l.merge(p), h.push(l)) : (h.push(g = b.map(p)), n && fe(g, n, t))
                                          }
                                          v ? v(y).refresh(h, !0) : y.splice.apply(y, [0, y.length].concat(h))
                                      } else
                                          for (s in $(e, (function(e, t, n, a) {
                                                  t ? y[n]().merge(e, y, a) : y[n]() !== e && y[n](e)
                                              })), e) s === o || w[s] || (y[s] = e[s])
                                  }

                                  function k() {
                                      var e, t, n, a, r = 0,
                                          i = this;

                                      function u(e) {
                                          for (var t = [], n = 0, a = e.length; n < a; n++) t.push(e[n].unmap());
                                          return t
                                      }
                                      if (d(i)) return u(i);
                                      for (e = {}; r < f; r++) n = void 0, typeof(t = c[r]) !== H && (t = (n = t).getter), a = i[t](), e[t] = n && a && s[n.type] ? d(a) ? u(a) : a.unmap() : a;
                                      for (t in i) !i.hasOwnProperty(t) || "_" === t.charAt(0) && w[t.slice(1)] || t === o || l(i[t]) || (e[t] = i[t]);
                                      return e
                                  }
                                  for (y.prototype = p, a = 0; a < f; a++) ! function(e) {
                                      e = e.getter || e, w[e] = a + 1;
                                      var t = "_" + e;
                                      h += (h ? "," : "") + e, g += "this." + t + " = " + e + ";\n", p[e] = p[e] || function(n) {
                                          if (!arguments.length) return this[t];
                                          v ? v(this).setProperty(e, n) : this[t] = n
                                      }, v && (p[e].set = p[e].set || function(e) {
                                          this[t] = e
                                      })
                                  }(c[a]);
                                  return g = new Function(h, g), r = function() {
                                      g.apply(this, arguments), (i = arguments[f + 1]) && fe(this, arguments[f], i)
                                  }, r.prototype = p, p.constructor = r, b.map = function(t) {
                                      t = typeof t === H ? JSON.parse(t) : t;
                                      var n, a, r, i, s = 0,
                                          l = t,
                                          u = [];
                                      if (d(t)) {
                                          for (n = (t = t || []).length; s < n; s++) u.push(this.map(t[s]));
                                          return u._is = e, u.unmap = k, u.merge = _, u
                                      }
                                      if (t) {
                                          for ($(t, (function(e, t) {
                                                  t && (e = t.map(e)), u.push(e)
                                              })), l = this.apply(this, u), s = f; s--;)
                                              if (r = u[s], (i = c[s].parentRef) && r && r.unmap)
                                                  if (d(r))
                                                      for (n = r.length; n--;) fe(r[n], i, l);
                                                  else fe(r, i, l);
                                          for (a in t) a === o || w[a] || (l[a] = t[a])
                                      }
                                      return l
                                  }, b.getters = c, b.extend = u, b.id = m, b
                              }
                          },
                          helper: {},
                          converter: {}
                      };

                  function ee(e, t) {
                      return function() {
                          var n, a = this,
                              r = a.base;
                          return a.base = e, n = t.apply(a, arguments), a.base = r, n
                      }
                  }

                  function te(e, t) {
                      return l(t) && ((t = ee(e ? e._d ? e : ee(re, e) : re, t))._d = (e && e._d || 0) + 1), t
                  }

                  function ne(e, t) {
                      var n, a = t.props;
                      for (n in a) !O.test(n) || e[n] && e[n].fix || (e[n] = "convert" !== n ? te(e.constructor.prototype[n], a[n]) : a[n])
                  }

                  function ae(e) {
                      return e
                  }

                  function re() {
                      return ""
                  }

                  function ie(e) {
                      this.name = (t.link ? "JsViews" : "JsRender") + " Error", this.message = e || this.name
                  }

                  function se(e, t) {
                      if (e) {
                          for (var n in t) e[n] = t[n];
                          return e
                      }
                  }

                  function oe() {
                      var e = this.get("item");
                      return e ? e.index : void 0
                  }

                  function le() {
                      return this.index
                  }

                  function de(e, t, n, a) {
                      var r, i, s, o = 0;
                      if (1 === n && (a = 1, n = void 0), t)
                          for (s = (i = t.split(".")).length; e && o < s; o++) r = e, e = i[o] ? e[i[o]] : e;
                      return n && (n.lt = n.lt || o < s), void 0 === e ? a ? re : "" : a ? function() {
                          return e.apply(r, arguments)
                      } : e
                  }

                  function ce(n, a, r) {
                      var i, s, o, d, c, u, p, g = this,
                          f = !S && arguments.length > 1,
                          v = g.ctx;
                      if (n) {
                          if (g._ || (c = g.index, g = g.tag), u = g, v && v.hasOwnProperty(n) || (v = m).hasOwnProperty(n)) {
                              if (o = v[n], "tag" === n || "tagCtx" === n || "root" === n || "parentTags" === n) return o
                          } else v = void 0;
                          if ((!S && g.tagCtx || g.linked) && (o && o._cxp || (g = g.tagCtx || l(o) ? g : !(g = g.scope || g).isTop && g.ctx.tag || g, void 0 !== o && g.tagCtx && (g = g.tagCtx.view.scope), v = g._ocps, (o = v && v.hasOwnProperty(n) && v[n] || o) && o._cxp || !r && !f || ((v || (g._ocps = g._ocps || {}))[n] = o = [{
                                  _ocp: o,
                                  _vw: u,
                                  _key: n
                              }], o._cxp = {
                                  path: M,
                                  ind: 0,
                                  updateValue: function(e, n) {
                                      return t.observable(o[0]).setProperty(M, e), this
                                  }
                              })), d = o && o._cxp)) {
                              if (arguments.length > 2) return (s = o[1] ? h._ceo(o[1].deps) : [M]).unshift(o[0]), s._cxp = d, s;
                              if (c = d.tagElse, p = o[1] ? d.tag && d.tag.cvtArgs ? d.tag.cvtArgs(c, 1)[d.ind] : o[1](o[0].data, o[0], h) : o[0]._ocp, f) return h._ucp(n, a, g, d), g;
                              o = p
                          }
                          return o && l(o) && (i = function() {
                              return o.apply(this && this !== e ? this : u, arguments)
                          }, se(i, o)), i || o
                      }
                  }

                  function ue(e, t) {
                      var n, a, r, i, s, o, l, c = this;
                      if (c.tagName) {
                          if (!(c = ((o = c).tagCtxs || [c])[e || 0])) return
                      } else o = c.tag;
                      if (s = o.bindFrom, i = c.args, (l = o.convert) && typeof l === H && (l = "true" === l ? void 0 : c.view.getRsc("converters", l) || ke("Unknown converter: '" + l + "'")), l && !t && (i = i.slice()), s) {
                          for (r = [], n = s.length; n--;) a = s[n], r.unshift(me(c, a));
                          t && (i = r)
                      }
                      if (l) {
                          if (void 0 === (l = l.apply(o, r || i))) return i;
                          if (n = (s = s || [0]).length, d(l) && (!1 === l.arg0 || 1 !== n && l.length === n && !l.arg0) || (l = [l], s = [0], n = 1), t) i = l;
                          else
                              for (; n--;) + (a = s[n]) === a && (i[a] = l[n])
                      }
                      return i
                  }

                  function me(e, t) {
                      return (e = e[+t === t ? "args" : "props"]) && e[t]
                  }

                  function pe(e) {
                      return this.cvtArgs(e, 1)
                  }

                  function he(e, t, n, a, r, i, s, o) {
                      var l, d, c, u = this,
                          m = "array" === t;
                      u.content = o, u.views = m ? [] : {}, u.data = a, u.tmpl = r, c = u._ = {
                          key: 0,
                          useKey: m ? 0 : 1,
                          id: "" + N++,
                          onRender: s,
                          bnds: {}
                      }, u.linked = !!s, u.type = t || "top", t && (u.cache = {
                          _ct: g._cchCt
                      }), n && "top" !== n.type || ((u.ctx = e || {}).root = u.data), (u.parent = n) ? (u.root = n.root || u, l = n.views, d = n._, u.isTop = d.scp, u.scope = (!e.tag || e.tag === n.ctx.tag) && !u.isTop && n.scope || u, d.useKey ? (l[c.key = "_" + d.useKey++] = u, u.index = U, u.getIndex = oe) : l.length === (c.key = u.index = i) ? l.push(u) : l.splice(i, 0, u), u.ctx = e || n.ctx) : t && (u.root = u)
                  }

                  function ge(e, t) {
                      return l(e) ? e.call(t) : e
                  }

                  function fe(e, t, n) {
                      Object.defineProperty(e, t, {
                          value: n,
                          configurable: !0
                      })
                  }

                  function ve(e, n) {
                      var a, r = f._wm || {},
                          i = {
                              tmpls: [],
                              links: {},
                              bnds: [],
                              _is: "template",
                              render: $e
                          };
                      return n && (i = se(i, n)), i.markup = e, i.htmlTag || (a = A.exec(e), i.htmlTag = a ? a[1].toLowerCase() : ""), (a = r[i.htmlTag]) && a !== r.div && (i.markup = t.trim(i.markup)), i
                  }

                  function we(e, t) {
                      var n = e + "s";
                      s[n] = function a(r, i, o) {
                          var l, d, c, u = h.onStore[e];
                          if (r && typeof r === z && !r.nodeType && !r.markup && !r.getTgt && !("viewModel" === e && r.getters || r.extend)) {
                              for (d in r) a(d, r[d], i);
                              return i || s
                          }
                          return r && typeof r !== H && (o = i, i = r, r = void 0), c = o ? "viewModel" === e ? o : o[n] = o[n] || {} : a, l = t.compile, void 0 === i && (i = l ? r : c[r], r = void 0), null === i ? r && delete c[r] : (l && ((i = l.call(c, r, i, o, 0) || {})._is = e), r && (c[r] = i)), u && u(r, i, o, l), i
                      }
                  }

                  function ye(e) {
                      v[e] = v[e] || function(t) {
                          return arguments.length ? (g[e] = t, v) : g[e]
                      }
                  }

                  function be(e) {
                      function t(t, n) {
                          this.tgt = e.getTgt(t, n), n.map = this
                      }
                      return l(e) && (e = {
                          getTgt: e
                      }), e.baseMap && (e = se(se({}, e.baseMap), e)), e.map = function(e, n) {
                          return new t(e, n)
                      }, e
                  }

                  function $e(e, t, n, a, r, s) {
                      var o, c, u, m, p, g, v, w = a,
                          y = "";
                      if (!0 === t ? (n = t, t = void 0) : typeof t !== z && (t = void 0), (u = this.tag) ? (this, m = (w = w || this.view)._getTmpl(u.template || this.tmpl), arguments.length || (e = u.contentCtx && l(u.contentCtx) ? e = u.contentCtx(e) : w)) : m = this, m) {
                          if (!a && e && "view" === e._is && (w = e), w && e === w && (e = w.data), p = !w, S = S || p, p && ((t = t || {}).root = e), !S || f.useViews || m.useViews || w && w !== i) y = _e(m, e, t, n, w, r, s, u);
                          else {
                              if (w ? (g = w.data, v = w.index, w.index = U) : (g = (w = i).data, w.data = e, w.ctx = t), d(e) && !n)
                                  for (o = 0, c = e.length; o < c; o++) w.index = o, w.data = e[o], y += m.fn(e[o], w, h);
                              else w.data = e, y += m.fn(e, w, h);
                              w.data = g, w.index = v
                          }
                          p && (S = void 0)
                      }
                      return y
                  }

                  function _e(e, t, n, a, r, i, s, o) {
                      var l, c, u, m, p, g, f, v, w, y, b, $, _, k = "";
                      if (o && (w = o.tagName, $ = o.tagCtx, n = n ? Ee(n, o.ctx) : o.ctx, e === r.content ? f = e !== r.ctx._wrp ? r.ctx._wrp : void 0 : e !== $.content ? e === o.template ? (f = $.tmpl, n._wrp = $.content) : f = $.content || r.content : f = r.content, !1 === $.props.link && ((n = n || {}).link = !1)), r && (s = s || r._.onRender, (_ = n && !1 === n.link) && r._.nl && (s = void 0), n = Ee(n, r.ctx), $ = !o && r.tag ? r.tag.tagCtxs[r.tagElse] : $), (y = $ && $.props.itemVar) && ("~" !== y[0] && Se("Use itemVar='~myItem'"), y = y.slice(1)), !0 === i && (g = !0, i = 0), s && o && o._.noVws && (s = void 0), v = s, !0 === s && (v = void 0, s = r._.onRender), b = n = e.helpers ? Ee(e.helpers, n) : n, d(t) && !a)
                          for ((u = g ? r : void 0 !== i && r || new he(n, "array", r, t, e, i, s, f))._.nl = _, r && r._.useKey && (u._.bnd = !o || o._.bnd && o, u.tag = o), l = 0, c = t.length; l < c; l++) m = new he(b, "item", u, t[l], e, (i || 0) + l, s, u.content), y && ((m.ctx = se({}, b))[y] = h._cp(t[l], "#data", m)), p = e.fn(t[l], m, h), k += u._.onRender ? u._.onRender(p, m) : p;
                      else u = g ? r : new he(b, w || "data", r, t, e, i, s, f), y && ((u.ctx = se({}, b))[y] = h._cp(t, "#data", u)), u.tag = o, u._.nl = _, k += e.fn(t, u, h);
                      return o && (u.tagElse = $.index, $.contentView = u), v ? v(k, u) : k
                  }

                  function ke(e) {
                      throw new h.Err(e)
                  }

                  function Se(e) {
                      ke("Syntax error\n" + e)
                  }

                  function Ce(e, t, n, a, i) {
                      function s(t) {
                          (t -= f) && _.push(e.substr(f, t).replace(L, "\\n"))
                      }

                      function o(t, n) {
                          t && (t += "}}", Se((n ? "{{" + n + "}} block has {{/" + t + " without {{" + t : "Unmatched or missing {{/" + t) + ", in template:\n" + e))
                      }
                      var l, d, c, u, m, p = g.allowCode || t && t.allowCode || !0 === v.allowCode,
                          h = [],
                          f = 0,
                          y = [],
                          _ = h,
                          k = [, , h];
                      if (p && t._is && (t.allowCode = p), n && (void 0 !== a && (e = e.slice(0, -a.length - 2) + b), e = w + e + $), o(y[0] && y[0][2].pop()[0]), e.replace(r, (function(r, l, d, m, h, g, v, w, b, $, S, C) {
                              (v && l || b && !d || w && ":" === w.slice(-1) || $) && Se(r), g && (h = ":", m = J);
                              var M, D, A, P = (l || n) && [
                                      []
                                  ],
                                  I = "",
                                  F = "",
                                  R = "",
                                  j = "",
                                  q = "",
                                  N = "",
                                  Y = "",
                                  B = "",
                                  H = !(b = b || n && !i) && !h;
                              d = d || (w = w || "#data", h), s(C), f = C + r.length, v ? p && _.push(["*", "\n" + w.replace(/^:/, "ret+= ").replace(T, "$1") + ";\n"]) : d ? ("else" === d && (x.test(w) && Se('For "{{else if expr}}" use "{{else expr}}"'), P = k[9] && [
                                  []
                              ], k[10] = e.substring(k[10], C), D = k[11] || k[0] || Se("Mismatched: " + r), k = y.pop(), _ = k[2], H = !0), w && Te(w.replace(L, " "), P, t, n).replace(E, (function(e, t, n, a, r, i, s, o) {
                                  return "this:" === a && (i = "undefined"), o && (A = A || "@" === o[0]), a = "'" + r + "':", s ? (F += n + i + ",", j += "'" + o + "',") : n ? (R += a + "j._cp(" + i + ',"' + o + '",view),', N += a + "'" + o + "',") : t ? Y += i : ("trigger" === r && (B += i), "lateRender" === r && (M = "false" !== o), I += a + i + ",", q += a + "'" + o + "',", u = u || O.test(r)), ""
                              })).slice(0, -1), P && P[0] && P.pop(), c = [d, m || !!a || u || "", H && [], Le(j || (":" === d ? "'#data'," : ""), q, N), Le(F || (":" === d ? "data," : ""), I, R), Y, B, M, A, P || 0], _.push(c), H && (y.push(k), (k = c)[10] = f, k[11] = D)) : S && (o(S !== k[0] && S !== k[11] && S, k[0]), k[10] = e.substring(k[10], C), k = y.pop()), o(!k && S), _ = k[2]
                          })), s(e.length), (f = h[h.length - 1]) && o(typeof f !== H && +f[10] === f[10] && f[0]), n) {
                          for (d = De(h, e, n), m = [], l = h.length; l--;) m.unshift(h[l][9]);
                          Me(d, m)
                      } else d = De(h, t);
                      return d
                  }

                  function Me(e, t) {
                      var n, a, r = 0,
                          i = t.length;
                      for (e.deps = [], e.paths = []; r < i; r++)
                          for (n in e.paths.push(a = t[r]), a) "_jsvto" !== n && a.hasOwnProperty(n) && a[n].length && !a[n].skp && (e.deps = e.deps.concat(a[n]))
                  }

                  function Le(e, t, n) {
                      return [e.slice(0, -1), t.slice(0, -1), n.slice(0, -1)]
                  }

                  function Te(e, n, a, r) {
                      var i, s, o, l, d, c = n && n[0],
                          u = {
                              bd: c
                          },
                          m = {
                              0: u
                          },
                          p = 0,
                          g = 0,
                          v = 0,
                          w = {},
                          y = 0,
                          b = {},
                          $ = {},
                          _ = {},
                          k = {
                              0: 0
                          },
                          S = {
                              0: ""
                          },
                          C = 0;
                      return "@" === e[0] && (e = e.replace(q, ".")), o = (e + (a ? " " : "")).replace(h.rPrm, (function(a, o, M, L, T, E, x, A, P, O, I, F, R, j, q, N, Y, B, J, H, z) {
                          L && !A && (T = L + T), E = E || "", R = R || "", M = M || o || R, T = T || P, O && (O = !/\)|]/.test(z[H - 1])) && (T = T.slice(1).split(".").join("^")), I = I || B || "";
                          var W, V, U, K, Q, Z, X, ee = H;
                          if (!d && !l) {
                              if (x && Se(e), Y && c) {
                                  if (W = _[v - 1], z.length - 1 > ee - (W || 0)) {
                                      if (W = t.trim(z.slice(W, ee + a.length)), V = s || m[v - 1].bd, (U = V[V.length - 1]) && U.prm) {
                                          for (; U.sb && U.sb.prm;) U = U.sb;
                                          K = U.sb = {
                                              path: U.sb,
                                              bnd: U.bnd
                                          }
                                      } else V.push(K = {
                                          path: V.pop()
                                      });
                                      U && U.sb === K && (S[v] = S[v - 1].slice(U._cpPthSt) + S[v], S[v - 1] = S[v - 1].slice(0, U._cpPthSt)), K._cpPthSt = k[v - 1], K._cpKey = W, S[v] += z.slice(C, H), C = H, K._cpfn = G[W] = G[W] || new Function("data,view,j", "//" + W + "\nvar v;\nreturn ((v=" + S[v] + ("]" === N ? ")]" : N) + ")!=null?v:null);"), S[v - 1] += $[g] && f.cache ? 'view.getCache("' + W.replace(D, "\\$&") + '"' : S[v], K.prm = u.bd, K.bnd = K.bnd || K.path && K.path.indexOf("^") >= 0
                                  }
                                  S[v] = ""
                              }
                              "[" === I && (I = "[j._sq("), "[" === M && (M = "[j._sq(")
                          }
                          return X = d ? (d = !j) ? a : R + '"' : l ? (l = !q) ? a : R + '"' : (M ? (b[++g] = !0, w[g] = 0, c && (_[v++] = ee++, u = m[v] = {
                              bd: []
                          }, S[v] = "", k[v] = 1), M) : "") + (J ? g ? "" : (p = z.slice(p, ee), (i ? (i = s = !1, "\b") : "\b,") + p + (p = ee + a.length, c && n.push(u.bd = []), "\b")) : A ? (v && Se(e), c && n.pop(), i = "_" + T, L, p = ee + a.length, c && ((c = u.bd = n[i] = []).skp = !L), T + ":") : T ? T.split("^").join(".").replace(h.rPath, (function(e, t, a, o, l, d, m, p) {
                              if (Q = "." === a, a && (T = T.slice(t.length), /^\.?constructor$/.test(p || T) && Se(e), Q || (e = (O ? (r ? "" : "(ltOb.lt=ltOb.lt||") + "(ob=" : "") + (o ? 'view.ctxPrm("' + o + '")' : l ? "view" : "data") + (O ? ")===undefined" + (r ? "" : ")") + '?"":view._getOb(ob,"' : "") + (p ? (d ? "." + d : o || l ? "" : "." + a) + (m || "") : (p = o ? "" : l ? d || "" : a, "")), e = t + ("view.data" === (e += p ? "." + p : "").slice(0, 9) ? e.slice(5) : e) + (O ? (r ? '"' : '",ltOb') + (I ? ",1)" : ")") : "")), c)) {
                                  if (V = "_linkTo" === i ? s = n._jsvto = n._jsvto || [] : u.bd, U = Q && V[V.length - 1]) {
                                      if (U._cpfn) {
                                          for (; U.sb;) U = U.sb;
                                          U.prm && (U.bnd && (T = "^" + T.slice(1)), U.sb = T, U.bnd = U.bnd || "^" === T[0])
                                      }
                                  } else V.push(T);
                                  I && !Q && (_[v] = ee, k[v] = S[v].length)
                              }
                              return e
                          })) + (I || E) : E || (N ? "]" === N ? ")]" : ")" : F ? ($[g] || Se(e), ",") : o ? "" : (d = j, l = q, '"'))), d || l || N && ($[g] = !1, g--), c && (d || l || (N && (b[g + 1] && (u = m[--v], b[g + 1] = !1), y = w[g + 1]), I && (w[g + 1] = S[v].length + (M ? 1 : 0), (T || N) && (u = m[++v] = {
                              bd: []
                          }, b[g + 1] = !0))), S[v] = (S[v] || "") + z.slice(C, H), C = H + a.length, d || l || ((Z = M && b[g + 1]) && (S[v - 1] += M, k[v - 1]++), "(" === I && Q && !K && (S[v] = S[v - 1].slice(y) + S[v], S[v - 1] = S[v - 1].slice(0, y))), S[v] += Z ? X.slice(1) : X), d || l || !I || (g++, T && "(" === I && ($[g] = !0)), d || l || !B || (c && (S[v] += I), X += I), X
                      })), c && (o = S[0]), !g && o || Se(e)
                  }

                  function De(e, t, n) {
                      var a, r, i, s, o, l, d, c, u, m, h, v, w, y, b, $, _, k, S, C, M, D, E, x, A, P, O, I, F, R, j, q, N, Y, B = 0,
                          z = f.useViews || t.useViews || t.tags || t.templates || t.helpers || t.converters,
                          W = "",
                          V = {},
                          U = e.length;
                      for (typeof t === H ? (_ = n ? 'data-link="' + t.replace(L, " ").slice(1, -1) + '"' : t, t = 0) : (_ = t.tmplName || "unnamed", t.allowCode && (V.allowCode = !0), t.debug && (V.debug = !0), m = t.bnds, $ = t.tmpls), a = 0; a < U; a++)
                          if (typeof(r = e[a]) === H) W += '+"' + r + '"';
                          else if ("*" === (i = r[0])) W += ";\n" + r[1] + "\nret=ret";
                      else {
                          if (s = r[1], C = !n && r[2], N = r[3], Y = v = r[4], o = "\n\tparams:{args:[" + N[0] + "],\n\tprops:{" + N[1] + "}" + (N[2] ? ",\n\tctx:{" + N[2] + "}" : "") + "},\n\targs:[" + Y[0] + "],\n\tprops:{" + Y[1] + "}" + (Y[2] ? ",\n\tctx:{" + Y[2] + "}" : ""), F = r[6], R = r[7], r[8] ? (j = "\nvar ob,ltOb={},ctxs=", q = ";\nctxs.lt=ltOb.lt;\nreturn ctxs;") : (j = "\nreturn ", q = ""), M = r[10] && r[10].replace(T, "$1"), (x = "else" === i) ? h && h.push(r[9]) : (O = r[5] || !1 !== g.debugMode && "undefined", m && (h = r[9]) && (h = [h], B = m.push(1))), z = z || v[1] || v[2] || h || /view.(?!index)/.test(v[0]), (A = ":" === i) ? s && (i = s === J ? ">" : s + i) : (C && ((k = ve(M, V)).tmplName = _ + "/" + i, k.useViews = k.useViews || z, De(C, k), z = k.useViews, $.push(k)), x || (S = i, z = z || i && (!p[i] || !p[i].flow), E = W, W = ""), D = (D = e[a + 1]) && "else" === D[0]), I = O ? ";\ntry{\nret+=" : "\n+", w = "", y = "", A && (h || F || s && s !== J || R)) {
                              if ((P = new Function("data,view,j", "// " + _ + " " + ++B + " " + i + j + "{" + o + "};" + q))._er = O, P._tag = i, P._bd = !!h, P._lr = R, n) return P;
                              Me(P, h), u = !0, w = (b = 'c("' + s + '",view,') + B + ",", y = ")"
                          }
                          if (W += A ? (n ? (O ? "try{\n" : "") + "return " : I) + (u ? (u = void 0, z = c = !0, b + (P ? (m[B - 1] = P, B) : "{" + o + "}") + ")") : ">" === i ? (d = !0, "h(" + v[0] + ")") : (!0, "((v=" + v[0] + ")!=null?v:" + (n ? "null)" : '"")'))) : (l = !0, "\n{view:view,content:false,tmpl:" + (C ? $.length : "false") + "," + o + "},"), S && !D) {
                              if (W = "[" + W.slice(0, -1) + "]", b = 't("' + S + '",view,this,', n || h) {
                                  if ((W = new Function("data,view,j", " // " + _ + " " + B + " " + S + j + W + q))._er = O, W._tag = S, h && Me(m[B - 1] = W, h), W._lr = R, n) return W;
                                  w = b + B + ",undefined,", y = ")"
                              }
                              W = E + I + b + (h && B || W) + ")", h = 0, S = 0
                          }
                          O && !D && (z = !0, W += ";\n}catch(e){ret" + (n ? "urn " : "+=") + w + "j._err(e,view," + O + ")" + y + ";}" + (n ? "" : "\nret=ret"))
                      }
                      W = "// " + _ + (V.debug ? "\ndebugger;" : "") + "\nvar v" + (l ? ",t=j._tag" : "") + (c ? ",c=j._cnvt" : "") + (d ? ",h=j._html" : "") + (n ? (r[8] ? ", ob" : "") + ";\n" : ',ret=""') + W + (n ? "\n" : ";\nreturn ret;");
                      try {
                          W = new Function("data,view,j", W)
                      } catch (e) {
                          Se("Compiled template code:\n\n" + W + '\n: "' + (e.message || e) + '"')
                      }
                      return t && (t.fn = W, t.useViews = !!z), W
                  }

                  function Ee(e, t) {
                      return e && e !== t ? t ? se(se({}, t), e) : e : t && se({}, t)
                  }

                  function xe(e, n) {
                      var a, r, i, s = n.tag,
                          o = n.props,
                          c = n.params.props,
                          u = o.filter,
                          m = o.sort,
                          p = !0 === m,
                          h = parseInt(o.step),
                          g = o.reverse ? -1 : 1;
                      if (!d(e)) return e;
                      if (p || m && typeof m === H ? ((a = e.map((function(e, t) {
                              return {
                                  i: t,
                                  v: typeof(e = p ? e : de(e, m)) === H ? e.toLowerCase() : e
                              }
                          }))).sort((function(e, t) {
                              return e.v > t.v ? g : e.v < t.v ? -g : 0
                          })), e = a.map((function(t) {
                              return e[t.i]
                          }))) : (m || g < 0) && !s.dataMap && (e = e.slice()), l(m) && (e = e.sort((function() {
                              return m.apply(n, arguments)
                          }))), g < 0 && (!m || l(m)) && (e = e.reverse()), e.filter && u && (e = e.filter(u, n), n.tag.onFilter && n.tag.onFilter(n)), c.sorted && (a = m || g < 0 ? e : e.slice(), s.sorted ? t.observable(s.sorted).refresh(a) : n.map.sorted = a), r = o.start, i = o.end, (c.start && void 0 === r || c.end && void 0 === i) && (r = i = 0), isNaN(r) && isNaN(i) || (r = +r || 0, i = void 0 === i || i > e.length ? e.length : +i, e = e.slice(r, i)), h > 1) {
                          for (r = 0, i = e.length, a = []; r < i; r += h) a.push(e[r]);
                          e = a
                      }
                      return c.paged && s.paged && $observable(s.paged).refresh(e), e
                  }

                  function Ae(e, n, a) {
                      var r = this.jquery && (this[0] || ke("Unknown template")),
                          i = r.getAttribute(W);
                      return $e.call(i && t.data(r)[V] || c(r), e, n, a)
                  }

                  function Pe(e) {
                      return Y[e] || (Y[e] = "&#" + e.charCodeAt(0) + ";")
                  }

                  function Oe(e, t) {
                      return B[t] || ""
                  }

                  function Ie(e) {
                      return null != e ? P.test(e) && ("" + e).replace(F, Pe) || e : ""
                  }
                  if (s = {
                          jsviews: C,
                          sub: {
                              rPath: /^(!*?)(?:null|true|false|\d[\d.]*|([\w$]+|\.|~([\w$]+)|#(view|([\w$]+))?)([\w$.^]*?)(?:[.[^]([\w$]+)\]?)?)$/g,
                              rPrm: /(\()(?=\s*\()|(?:([([])\s*)?(?:(\^?)(~?[\w$.^]+)?\s*((\+\+|--)|\+|-|~(?![\w$])|&&|\|\||===|!==|==|!=|<=|>=|[<>%*:?\/]|(=))\s*|(!*?(@)?[#~]?[\w$.^]+)([([])?)|(,\s*)|(?:(\()\s*)?\\?(?:(')|("))|(?:\s*(([)\]])(?=[.^]|\s*$|[^([])|[)\]])([([]?))|(\s+)/g,
                              View: he,
                              Err: ie,
                              tmplFn: Ce,
                              parse: Te,
                              extend: se,
                              extendCtx: Ee,
                              syntaxErr: Se,
                              onStore: {
                                  template: function(e, t) {
                                      null === t ? delete K[e] : e && (K[e] = t)
                                  }
                              },
                              addSetting: ye,
                              settings: {
                                  allowCode: !1
                              },
                              advSet: re,
                              _thp: ne,
                              _gm: te,
                              _tg: function() {},
                              _cnvt: function(e, t, n, a) {
                                  var r, i, s, o, l, d = "number" == typeof n && t.tmpl.bnds[n - 1];
                                  void 0 === a && d && d._lr && (a = "");
                                  void 0 !== a ? n = a = {
                                      props: {},
                                      args: [a]
                                  } : d && (n = d(t.data, t, h));
                                  if (d = d._bd && d, e || d) {
                                      if (r = (i = t._lc) && i.tag, n.view = t, !r) {
                                          if (r = se(new h._tg, {
                                                  _: {
                                                      bnd: d,
                                                      unlinked: !0,
                                                      lt: n.lt
                                                  },
                                                  inline: !i,
                                                  tagName: ":",
                                                  convert: e,
                                                  onArrayChange: !0,
                                                  flow: !0,
                                                  tagCtx: n,
                                                  tagCtxs: [n],
                                                  _is: "tag"
                                              }), (o = n.args.length) > 1)
                                              for (l = r.bindTo = []; o--;) l.unshift(o);
                                          i && (i.tag = r, r.linkCtx = i), n.ctx = Ee(n.ctx, (i ? i.view : t).ctx), ne(r, n)
                                      }
                                      r._er = a && s, r.ctx = n.ctx || r.ctx || {}, n.ctx = void 0, s = r.cvtArgs()[0], r._er = a && s
                                  } else s = n.args[0];
                                  return null != (s = d && t._.onRender ? t._.onRender(s, t, r) : s) ? s : ""
                              },
                              _tag: function(e, t, n, a, r, s) {
                                  function o(e) {
                                      var t = l[e];
                                      if (void 0 !== t)
                                          for (t = d(t) ? t : [t], v = t.length; v--;) F = t[v], isNaN(parseInt(F)) || (t[v] = parseInt(F));
                                      return t || [0]
                                  }
                                  var l, c, m, p, g, f, v, w, y, b, $, _, k, S, C, M, L, T, D, E, x, A, P, O, F, R, j, q, N, Y = 0,
                                      B = "",
                                      H = (t = t || i)._lc || !1,
                                      z = t.ctx,
                                      W = n || t.tmpl,
                                      V = "number" == typeof a && t.tmpl.bnds[a - 1];
                                  "tag" === e._is ? (e = (l = e).tagName, a = l.tagCtxs, l.template) : (c = t.getRsc("tags", e) || ke("Unknown tag: {{" + e + "}} ")).template;
                                  void 0 === s && V && (V._lr = c.lateRender && !1 !== V._lr || V._lr) && (s = "");
                                  void 0 !== s ? (B += s, a = s = [{
                                      props: {},
                                      args: [],
                                      params: {
                                          props: {}
                                      }
                                  }]) : V && (a = V(t.data, t, h));
                                  for (f = a.length; Y < f; Y++) M = (b = a[Y]).tmpl, (!H || !H.tag || Y && !H.tag.inline || l._er || M && +M === M) && (M && W.tmpls && (b.tmpl = b.content = W.tmpls[M - 1]), b.index = Y, b.ctxPrm = ce, b.render = $e, b.cvtArgs = ue, b.bndArgs = pe, b.view = t, b.ctx = Ee(Ee(b.ctx, c && c.ctx), z)), (n = b.props.tmpl) && (b.tmpl = t._getTmpl(n), b.content = b.content || b.tmpl), l ? H && H.fn._lr && (L = !!l.init) : (L = !!(l = new c._ctr).init, l.parent = g = z && z.tag, l.tagCtxs = a, H && (l.inline = !1, H.tag = l), l.linkCtx = H, (l._.bnd = V || H.fn) ? (l._.ths = b.params.props.this, l._.lt = a.lt, l._.arrVws = {}) : l.dataBoundOnly && ke(e + " must be data-bound:\n{^{" + e + "}}")), P = l.dataMap, b.tag = l, P && a && (b.map = a[Y].map), l.flow || ($ = b.ctx = b.ctx || {}, m = l.parents = $.parentTags = z && Ee($.parentTags, z.parentTags) || {}, g && (m[g.tagName] = g), m[l.tagName] = $.tag = l, $.tagCtx = b);
                                  if (!(l._er = s)) {
                                      for (ne(l, a[0]), l.rendering = {
                                              rndr: l.rendering
                                          }, Y = 0; Y < f; Y++) {
                                          if (A = (b = l.tagCtx = a[Y]).props, l.ctx = b.ctx, !Y) {
                                              if (L && (l.init(b, H, l.ctx), L = void 0), b.args.length || !1 === b.argDefault || !1 === l.argDefault || (b.args = E = [b.view.data], b.params.args = ["#data"]), k = o("bindTo"), void 0 !== l.bindTo && (l.bindTo = k), void 0 !== l.bindFrom ? l.bindFrom = o("bindFrom") : l.bindTo && (l.bindFrom = l.bindTo = k), S = l.bindFrom || k, j = k.length, R = S.length, l._.bnd && (q = l.linkedElement) && (l.linkedElement = q = d(q) ? q : [q], j !== q.length && ke("linkedElement not same length as bindTo")), (q = l.linkedCtxParam) && (l.linkedCtxParam = q = d(q) ? q : [q], R !== q.length && ke("linkedCtxParam not same length as bindFrom/bindTo")), S)
                                                  for (l._.fromIndex = {}, l._.toIndex = {}, w = R; w--;)
                                                      for (F = S[w], v = j; v--;) F === k[v] && (l._.fromIndex[v] = w, l._.toIndex[w] = v);
                                              H && (H.attr = l.attr = H.attr || l.attr || H._dfAt), p = l.attr, l._.noVws = p && p !== J
                                          }
                                          if (E = l.cvtArgs(Y), l.linkedCtxParam)
                                              for (x = l.cvtArgs(Y, 1), v = R, N = l.constructor.prototype.ctx; v--;)(_ = l.linkedCtxParam[v]) && (F = S[v], C = x[v], b.ctx[_] = h._cp(N && void 0 === C ? N[_] : C, void 0 !== C && me(b.params, F), b.view, l._.bnd && {
                                                  tag: l,
                                                  cvt: l.convert,
                                                  ind: v,
                                                  tagElse: Y
                                              }));
                                          (T = A.dataMap || P) && (E.length || A.dataMap) && ((D = b.map) && D.src === E[0] && !r || (D && D.src && D.unmap(), T.map(E[0], b, D, !l._.bnd), D = b.map), E = [D.tgt]), y = void 0, l.render && (y = l.render.apply(l, E), t.linked && y && !I.test(y) && ((n = {
                                              links: []
                                          }).render = n.fn = function() {
                                              return y
                                          }, y = _e(n, t.data, void 0, !0, t, void 0, void 0, l))), E.length || (E = [t]), void 0 === y && (O = E[0], l.contentCtx && (O = !0 === l.contentCtx ? t : l.contentCtx(O)), y = b.render(O, !0) || (r ? void 0 : "")), B = B ? B + (y || "") : void 0 !== y ? "" + y : void 0
                                      }
                                      l.rendering = l.rendering.rndr
                                  }
                                  l.tagCtx = a[0], l.ctx = l.tagCtx.ctx, l._.noVws && l.inline && (B = "text" === p ? u.html(B) : "");
                                  return V && t._.onRender ? t._.onRender(B, t, l) : B
                              },
                              _er: ke,
                              _err: function(e, t, n) {
                                  var a = void 0 !== n ? l(n) ? n.call(t.data, e, t) : n || "" : "{Error: " + (e.message || e) + "}";
                                  g.onError && void 0 !== (n = g.onError.call(t.data, e, n && a, t)) && (a = n);
                                  return t && !t._lc ? u.html(a) : a
                              },
                              _cp: ae,
                              _sq: function(e) {
                                  return "constructor" === e && Se(""), e
                              }
                          },
                          settings: {
                              delimiters: function e(t, n, a) {
                                  if (!t) return g.delimiters;
                                  if (d(t)) return e.apply(s, t);
                                  _ = a ? a[0] : _, /^(\W|_){5}$/.test(t + n + _) || ke("Invalid delimiters");
                                  return w = t[0], y = t[1], b = n[0], $ = n[1], g.delimiters = [w + y, b + $, _], t = "\\" + w + "(\\" + _ + ")?\\" + y, n = "\\" + b + "\\" + $, r = "(?:(\\w+(?=[\\/\\s\\" + b + "]))|(\\w+)?(:)|(>)|(\\*))\\s*((?:[^\\" + b + "]|\\" + b + "(?!\\" + $ + "))*?)", h.rTag = "(?:" + r + ")", r = new RegExp("(?:" + t + r + "(\\/)?|\\" + w + "(\\" + _ + ")?\\" + y + "(?:(?:\\/(\\w+))\\s*|!--[\\s\\S]*?--))" + n, "g"), h.rTmpl = new RegExp("^\\s|\\s$|<.*>|([^\\\\]|^)[{}]|" + t + ".*" + n), v
                              },
                              advanced: function(e) {
                                  return e ? (se(f, e), h.advSet(), v) : f
                              }
                          },
                          map: be
                      }, (ie.prototype = new Error).constructor = ie, oe.depends = function() {
                          return [this.get("item"), "index"]
                      }, le.depends = "index", he.prototype = {
                          get: function(e, t) {
                              t || !0 === e || (t = e, e = void 0);
                              var n, a, r, i, s = this,
                                  o = "root" === t;
                              if (e) {
                                  if (!(i = t && s.type === t && s))
                                      if (n = s.views, s._.useKey) {
                                          for (a in n)
                                              if (i = t ? n[a].get(e, t) : n[a]) break
                                      } else
                                          for (a = 0, r = n.length; !i && a < r; a++) i = t ? n[a].get(e, t) : n[a]
                              } else if (o) i = s.root;
                              else if (t)
                                  for (; s && !i;) i = s.type === t ? s : void 0, s = s.parent;
                              else i = s.parent;
                              return i || void 0
                          },
                          getIndex: le,
                          ctxPrm: ce,
                          getRsc: function(e, t) {
                              var n, a, r = this;
                              if (typeof t === H) {
                                  for (; void 0 === n && r;) n = (a = r.tmpl && r.tmpl[e]) && a[t], r = r.parent;
                                  return n || s[e][t]
                              }
                          },
                          _getTmpl: function(e) {
                              return e && (e.fn ? e : this.getRsc("templates", e) || c(e))
                          },
                          _getOb: de,
                          getCache: function(e) {
                              return g._cchCt > this.cache._ct && (this.cache = {
                                  _ct: g._cchCt
                              }), void 0 !== this.cache[e] ? this.cache[e] : this.cache[e] = G[e](this.data, this, h)
                          },
                          _is: "view"
                      }, h = s.sub, v = s.settings, !(Q || t && t.render)) {
                      for (a in X) we(a, X[a]);
                      if (u = s.converters, m = s.helpers, p = s.tags, h._tg.prototype = {
                              baseApply: function(e) {
                                  return this.base.apply(this, e)
                              },
                              cvtArgs: ue,
                              bndArgs: pe,
                              ctxPrm: ce
                          }, i = h.topView = new he, t) {
                          if (t.fn.render = Ae, o = t.expando, t.observable) {
                              if (C !== (C = t.views.jsviews)) throw "jquery.observable.js requires jsrender.js " + C;
                              se(h, t.views.sub), s.map = t.views.map
                          }
                      } else t = {}, n && (e.jsrender = t), t.renderFile = t.__express = t.compile = function() {
                          throw "Node.js: use npm jsrender, or jsrender-node.js"
                      }, t.isFunction = function(e) {
                          return "function" == typeof e
                      }, t.isArray = Array.isArray || function(e) {
                          return "[object Array]" === {}.toString.call(e)
                      }, h._jq = function(e) {
                          e !== t && (se(e, t), (t = e).fn.render = Ae, delete t.jsrender, o = t.expando)
                      }, t.jsrender = C;
                      for (k in (g = h.settings).allowCode = !1, l = t.isFunction, t.render = K, t.views = s, t.templates = c = s.templates, g) ye(k);
                      (v.debugMode = function(e) {
                          return void 0 === e ? g.debugMode : (g._clFns && g._clFns(), g.debugMode = e, g.onError = typeof e === H ? function() {
                              return e
                          } : l(e) ? e : void 0, v)
                      })(!1), f = g.advanced = {
                          cache: !0,
                          useViews: !1,
                          _jsv: !1
                      }, p({
                          if: {
                              render: function(e) {
                                  var t = this,
                                      n = t.tagCtx;
                                  return t.rendering.done || !e && (n.args.length || !n.index) ? "" : (t.rendering.done = !0, void(t.selected = n.index))
                              },
                              contentCtx: !0,
                              flow: !0
                          },
                          for: {
                              sortDataMap: be(xe),
                              init: function(e, t) {
                                  this.setDataMap(this.tagCtxs)
                              },
                              render: function(e) {
                                  var t, n, a, r, i, s = this,
                                      o = s.tagCtx,
                                      l = !1 === o.argDefault,
                                      c = o.props,
                                      u = l || o.args.length,
                                      m = "",
                                      p = 0;
                                  if (!s.rendering.done) {
                                      if (t = u ? e : o.view.data, l)
                                          for (l = c.reverse ? "unshift" : "push", r = +c.end, i = +c.step || 1, t = [], a = +c.start || 0;
                                              (r - a) * i > 0; a += i) t[l](a);
                                      void 0 !== t && (n = d(t), m += o.render(t, !u || c.noIteration), p += n ? t.length : 1), (s.rendering.done = p) && (s.selected = o.index)
                                  }
                                  return m
                              },
                              setDataMap: function(e) {
                                  for (var t, n, a, r = e.length; r--;) n = (t = e[r]).props, a = t.params.props, t.argDefault = void 0 === n.end || t.args.length > 0, n.dataMap = !1 !== t.argDefault && d(t.args[0]) && (a.sort || a.start || a.end || a.step || a.filter || a.reverse || n.sort || n.start || n.end || n.step || n.filter || n.reverse) && this.sortDataMap
                              },
                              flow: !0
                          },
                          props: {
                              baseTag: "for",
                              dataMap: be((function(e, n) {
                                  var a, r, i = n.map,
                                      s = i && i.propsArr;
                                  if (!s) {
                                      if (s = [], typeof e === z || l(e))
                                          for (a in e) r = e[a], a === o || !e.hasOwnProperty(a) || n.props.noFunctions && t.isFunction(r) || s.push({
                                              key: a,
                                              prop: r
                                          });
                                      i && (i.propsArr = i.options && s)
                                  }
                                  return xe(s, n)
                              })),
                              init: re,
                              flow: !0
                          },
                          include: {
                              flow: !0
                          },
                          "*": {
                              render: ae,
                              flow: !0
                          },
                          ":*": {
                              render: ae,
                              flow: !0
                          },
                          dbg: m.dbg = u.dbg = function(e) {
                              try {
                                  throw console.log("JsRender dbg breakpoint: " + e), "dbg breakpoint"
                              } catch (e) {}
                              return this.base ? this.baseApply(arguments) : e
                          }
                      }), u({
                          html: Ie,
                          attr: Ie,
                          encode: function(e) {
                              return typeof e === H ? e.replace(R, Pe) : e
                          },
                          unencode: function(e) {
                              return typeof e === H ? e.replace(j, Oe) : e
                          },
                          url: function(e) {
                              return null != e ? encodeURI("" + e) : null === e ? e : ""
                          }
                      })
                  }
                  return g = h.settings, d = (t || Q).isArray, v.delimiters("{{", "}}", "^"), Z && Q.views.sub._jq(t), t || Q
              }), window)
          },
          1715: () => {},
          978: () => {},
          6984: () => {},
          2978: () => {},
          8251: () => {}
      },
      __webpack_module_cache__ = {},
      deferred;

  function __webpack_require__(e) {
      var t = __webpack_module_cache__[e];
      if (void 0 !== t) return t.exports;
      var n = __webpack_module_cache__[e] = {
          exports: {}
      };
      return __webpack_modules__[e].call(n.exports, n, n.exports, __webpack_require__), n.exports
  }
  __webpack_require__.m = __webpack_modules__, deferred = [], __webpack_require__.O = (e, t, n, a) => {
      if (!t) {
          var r = 1 / 0;
          for (l = 0; l < deferred.length; l++) {
              for (var [t, n, a] = deferred[l], i = !0, s = 0; s < t.length; s++)(!1 & a || r >= a) && Object.keys(__webpack_require__.O).every((e => __webpack_require__.O[e](t[s]))) ? t.splice(s--, 1) : (i = !1, a < r && (r = a));
              if (i) {
                  deferred.splice(l--, 1);
                  var o = n();
                  void 0 !== o && (e = o)
              }
          }
          return e
      }
      a = a || 0;
      for (var l = deferred.length; l > 0 && deferred[l - 1][2] > a; l--) deferred[l] = deferred[l - 1];
      deferred[l] = [t, n, a]
  }, __webpack_require__.n = e => {
      var t = e && e.__esModule ? () => e.default : () => e;
      return __webpack_require__.d(t, {
          a: t
      }), t
  }, __webpack_require__.d = (e, t) => {
      for (var n in t) __webpack_require__.o(t, n) && !__webpack_require__.o(e, n) && Object.defineProperty(e, n, {
          enumerable: !0,
          get: t[n]
      })
  }, __webpack_require__.o = (e, t) => Object.prototype.hasOwnProperty.call(e, t), __webpack_require__.r = e => {
      "undefined" != typeof Symbol && Symbol.toStringTag && Object.defineProperty(e, Symbol.toStringTag, {
          value: "Module"
      }), Object.defineProperty(e, "__esModule", {
          value: !0
      })
  }, (() => {
      var e = {
          382: 0,
          866: 0,
          252: 0,
          317: 0,
          34: 0,
          399: 0
      };
      __webpack_require__.O.j = t => 0 === e[t];
      var t = (t, n) => {
              var a, r, [i, s, o] = n,
                  l = 0;
              if (i.some((t => 0 !== e[t]))) {
                  for (a in s) __webpack_require__.o(s, a) && (__webpack_require__.m[a] = s[a]);
                  if (o) var d = o(__webpack_require__)
              }
              for (t && t(n); l < i.length; l++) r = i[l], __webpack_require__.o(e, r) && e[r] && e[r][0](), e[r] = 0;
              return __webpack_require__.O(d)
          },
          n = self.webpackChunk = self.webpackChunk || [];
      n.forEach(t.bind(null, 0)), n.push = t.bind(null, n.push.bind(n))
  })(), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(1708))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(4824))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(2899))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(9648))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(2550))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(2661))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(1415))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(4900))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(9658))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(1878))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(7192))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(556))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(5957))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(4016))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(5635))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(441))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(9671))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(5927))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(2557))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(6217))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(1111))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(3943))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(8805))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(6123))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(6265))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(9454))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(4045))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(9185))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(5996))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(2707))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(7330))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(1437))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(270))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(7619))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(5925))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(6759))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(6411))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(6261))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(4377))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(695))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(1695))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(1513))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(262))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(7968))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(4348))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(9270))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(2363))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(4469))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(1769))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(6345))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(4858))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(7372))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(9491))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(8606))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(6219))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(6531))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(6709))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(5752))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(1995))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(1183))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(6736))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(3183))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(3612))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(3394))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(8458))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(5947))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(6037))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(978))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(6984))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(2978))), __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(8251)));
  var __webpack_exports__ = __webpack_require__.O(void 0, [866, 252, 317, 34, 399], (() => __webpack_require__(1715)));
  __webpack_exports__ = __webpack_require__.O(__webpack_exports__)
})();