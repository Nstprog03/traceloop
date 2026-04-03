@extends('fronts.layouts.survey')
@section('front-content')
    <form action="{{url('form_submit')}}" class="container" method="post">
        @csrf
        <input type="hidden" name="form_name" value="{{Request::segment(1)}}">
        <input type="hidden" name="next_form" value="form-dq">
        <div class="row align-items-center">
            <div class="col-12">
                <div class="row no-gutters justify-content-center">
                    <!---->
                    <div class="row">
                        <div class="col-md-12 mb-5">
                            <div class="d-flex float-end">
                                <div>
                                    <button class="btn btn-success me-2" type="submit"> Submit Data </button>
                                </div>
                                <!---->
                            </div>
                        </div>
                        <div class="col-md-12" style="display: none;">
                            <h2 class="h3 mb-4 text-center"> of  form submission</h2>
                            <div class="col-md-12 mb-3 mt-3" style="display: none;">
                                <textarea name="notes_by_nurse" class="form-control" placeholder="Notes" id="notes_by_nurse" rows="3"></textarea>
                            </div>
                            <div class="col-md-12 mb-3 mt-3" style="display: none;">
                                <textarea name="notes_by_qa" class="form-control" placeholder="Notes" id="notes_by_qa" rows="3"></textarea>
                            </div>
                            <div class="col-md-12 mb-3 mt-3" style="display: none;">
                                <textarea name="notes_by_cmo" class="form-control" placeholder="Notes" id="notes_by_cmo" rows="3"></textarea>
                            </div>
                        </div>
                        <div class="drop-target">
                            <meta content="text/html; charset=UTF-8" http-equiv="content-type">
                            <style type="text/css">@import url(https://themes.googleusercontent.com/fonts/css?kit=JpwRW-6JgAz2BLtpzHgK_VThsKCZ2hb3HG0eq-MRgk4);ol{margin:0;padding:0}table td,table th{padding:0}.c9{border-right-style:solid;padding:5pt 5pt 5pt 5pt;border-bottom-color:#000000;border-top-width:1pt;border-right-width:1pt;border-left-color:#000000;vertical-align:top;border-right-color:#000000;border-left-width:1pt;border-top-style:solid;border-left-style:solid;border-bottom-width:1pt;width:180pt;border-top-color:#000000;border-bottom-style:solid}.c10{padding-top:1pt;border-top-width:3pt;border-top-color:#622423;padding-bottom:0pt;line-height:1.0;orphans:2;border-top-style:solid;widows:2;text-align:left}.c1{padding-top:0pt;padding-bottom:0pt;line-height:1.15;orphans:2;widows:2;text-align:left;height:11pt}.c0{color:#000000;font-weight:400;text-decoration:none;vertical-align:baseline;font-size:11pt;font-family:"Arial";font-style:normal}.c2{padding-top:0pt;padding-bottom:0pt;line-height:1.15;orphans:2;widows:2;text-align:center;height:11pt}.c13{color:#000000;font-weight:700;text-decoration:none;vertical-align:baseline;font-size:16pt;font-family:"Arial";font-style:italic}.c12{padding-top:0pt;padding-bottom:0pt;line-height:1.15;orphans:2;widows:2;text-align:left}.c4{padding-top:0pt;padding-bottom:0pt;line-height:1.15;orphans:2;widows:2;text-align:center}.c3{padding-top:0pt;padding-bottom:0pt;line-height:1.1500000000000001;orphans:2;widows:2;text-align:left}.c7{color:#000000;text-decoration:none;vertical-align:baseline;font-size:11pt;font-style:normal}.c15{padding-top:0pt;padding-bottom:0pt;line-height:1.0;text-align:left;height:11pt}.c5{padding-top:0pt;padding-bottom:0pt;line-height:1.0;text-align:center}.c17{border-spacing:0;border-collapse:collapse;margin-right:auto}.c8{padding-top:12pt;padding-bottom:0pt;line-height:0.06;text-align:left}.c18{background-color:#ffffff;max-width:540pt;padding:36pt 36pt 36pt 36pt}.c11{font-weight:700;font-family:"Cambria"}.c6{font-weight:700;font-family:"Calibri"}.c14{height:0pt}.c16{font-weight:700}.c19{height:11pt}.title{padding-top:0pt;color:#000000;font-size:26pt;padding-bottom:3pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}.subtitle{padding-top:0pt;color:#666666;font-size:15pt;padding-bottom:16pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}li{color:#000000;font-size:11pt;font-family:"Arial"}p{margin:0;color:#000000;font-size:11pt;font-family:"Arial"}h1{padding-top:20pt;color:#000000;font-size:20pt;padding-bottom:6pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h2{padding-top:18pt;color:#000000;font-size:16pt;padding-bottom:6pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h3{padding-top:16pt;color:#434343;font-size:14pt;padding-bottom:4pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h4{padding-top:14pt;color:#666666;font-size:12pt;padding-bottom:4pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h5{padding-top:12pt;color:#666666;font-size:11pt;padding-bottom:4pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h6{padding-top:12pt;color:#666666;font-size:11pt;padding-bottom:4pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;font-style:italic;orphans:2;widows:2;text-align:left}</style>
                            <div>
                                <p class="c8 c19">
                                    <span class="c13"></span>
                                </p>
                                <p class="c8">
                                    <span class="c13">Prior to Donation HIV/AIDS &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; FORM-Y</span>
                                </p>
                                <p class="c8">
                                    <span class="c13">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Concealment Crime Disclosure</span>
                                </p>
                            </div>
                            <p class="c1">
                                <span class="c0"></span>
                            </p>
                            <p class="c12">
                                <span class="c16">Instructions</span>
                                <span class="c0">: The purpose of this form is to inform the donor on State specific requirements in California. By signing the form the donor submits an understanding to the information contained herein.</span>
                            </p>
                            <p class="c1">
                                <span class="c0"></span>
                            </p>
                            <p class="c1">
                                <span class="c0"></span>
                            </p>
                            <p class="c4">
                                <span class="c0">Dear Donor,</span>
                            </p>
                            <p class="c4">
                                <span class="c0">SuperHero Biologics, Inc. performs a screening test for the Human Immunodeficiency Virus (HIV) on every plasma donation you make.</span>
                            </p>
                            <p class="c2">
                                <span class="c0"></span>
                            </p>
                            <p class="c4">
                                <span class="c0">At SuperHero Biologics, Inc. we must report Donor information to the local health department if you test positive for HIV. </span>
                            </p>
                            <p class="c2">
                                <span class="c0"></span>
                            </p>
                            <p class="c4">
                                <span class="c0">In the State of California, you commit a misdemeanor that may be punishable by the authorities with imprisonment if you donate and have tested positive to HIV or been diagnosed with Acquired Immunodeficiency Syndrome (AIDS).</span>
                            </p>
                            <p class="c2">
                                <span class="c0"></span>
                            </p>
                            <p class="c4">
                                <span class="c0">By signing the consent, I (the donor), admit to the best of my knowledge have never tested positive for HIV or Aids.</span>
                            </p>
                            <p class="c1">
                                <span class="c0"></span>
                            </p>
                            <p class="c1">
                                <span class="c0"></span>
                            </p>
                            <a id="t.d02280b849af74f5de38344b49d00ce3b359f11f"></a>
                            <a id="t.0"></a>
                            <table class="c17">
                                <tbody>
                                <tr class="c14">
                                    <td class="c9" colspan="1" rowspan="1" data-name="text" data-id="id-1715846732229">
                                        <div data-v-app="">
                                            <div data-v-2f8f7cc0="" class="position-relative input-wrapper pt-4">
                                                <!---->
                                                <input type="text" required name="donor_name" class="form-control rounded-0 mb-3 border-end-0 border-start-0" style="background-color: rgb(244, 250, 255);">
                                            </div>
                                            <div class="modal fade" tabindex="-1" id="modal-id-1715846732229">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    <div class="mb-3">
                                                                        <label for="tdBgColor" class="form-label"> Table Data Cell Color </label>
                                                                        <input type="color" class="form-control form-control-color" id="tdBgColor" title="Choose your color">
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="mb-3">
                                                                        <label for="textFieldColor-id-1715846732229" class="form-label"> Input background color </label>
                                                                        <input type="color" class="form-control form-control-color" id="textFieldColor-id-1715846732229" title="Choose your color">
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="mb-3">
                                                                        <label for="textFieldPlaceholder-id-1715846732229" class="form-label">Placeholder</label>
                                                                        <input type="text" class="form-control" id="textFieldPlaceholder-id-1715846732229">
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="mb-3">
                                                                        <label for="textFieldName-id-1715846732229" class="form-label"> Name </label>
                                                                        <input type="text" class="form-control" id="textFieldName-id-1715846732229">
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="mb-3">
                                                                        <label for="textFieldValue-id-1715846732229" class="form-label">Value</label>
                                                                        <input type="text" class="form-control" id="textFieldValue-id-1715846732229">
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="mb-3">
                                                                        <label for="textFieldMaxLength-id-1715846732229" class="form-label">Max Length</label>
                                                                        <input type="number" class="form-control" id="textFieldMaxLength-id-1715846732229">
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="form-check text-start">
                                                                        <input class="form-check-input" type="checkbox" id="textFieldRequired-id-1715846732229">
                                                                        <label class="form-check-label" for="textFieldRequired-id-1715846732229"> Required </label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="c9" colspan="1" rowspan="1" data-name="signature" data-id="id-1715846737386">
                                        <div data-v-app="">
                                            <div data-v-2f8f7cc0="" class="position-relative input-wrapper pt-4">
                                                <!---->
                                                <h6 class="text-center">Enter your signature here</h6>
                                                <div>
                                                    <div style="width: 250px; height: 250px; margin: 0px auto; background: rgba(239, 239, 239, 0.63);">
                                                        <canvas id="sig-canvas" width="250" height="250">
                                                            Get a better browser, bro.
                                                        </canvas>
                                                    </div>
                                                    <div class="p-2 d-flex justify-content-center align-items-center">
                                                        <button class="me-2" id="sig-clearBtn">Clear</button>
                                                        <button class="saveSignature" onclick="saveSignature()">Save</button>
                                                    </div>
                                                </div>
                                            </div>
                                            <!---->
                                        </div>
                                    </td>
                                    <td class="c9" colspan="1" rowspan="1" data-name="datepicker" data-id="id-1715846738786">
                                        <div data-v-app="">
                                            <div data-v-2f8f7cc0="" class="position-relative input-wrapper pt-4">
                                                <!---->
                                                <input name="date" required class="form-control mb-3 border-end-0 border-start-0 rounded-0" type="date">
                                            </div>
                                            <div class="modal fade" tabindex="-1" id="modal-id-1715846738786">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    <div class="mb-3">
                                                                        <label for="tdBgColor" class="form-label"> Table Data Cell Color </label>
                                                                        <input type="color" class="form-control form-control-color" id="tdBgColor" title="Choose your color">
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="mb-3">
                                                                        <label for="dateName-id-1715846738786" class="form-label"> Name </label>
                                                                        <input type="text" class="form-control" id="dateName-id-1715846738786">
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="form-check text-start mb-3">
                                                                        <input class="form-check-input" type="checkbox" id="dateRequired-id-1715846738786">
                                                                        <label class="form-check-label" for="dateRequired-id-1715846738786"> Required </label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="form-check text-start mb-3">
                                                                        <input class="form-check-input" type="checkbox" id="dateTime-id-1715846738786">
                                                                        <label class="form-check-label" for="dateTime-id-1715846738786"> Date and Time </label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="c14">
                                    <td class="c9" colspan="1" rowspan="1">
                                        <p class="c5">
                                            <span class="c0">Donor Name:</span>
                                        </p>
                                    </td>
                                    <td class="c9" colspan="1" rowspan="1">
                                        <p class="c5">
                                            <span class="c0">Donor Signature:</span>
                                        </p>
                                    </td>
                                    <td class="c9" colspan="1" rowspan="1">
                                        <p class="c5">
                                            <span class="c0">Date:</span>
                                        </p>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                            <p class="c1">
                                <span class="c0"></span>
                            </p>
                            <div>
                                <p class="c10">
                                    <span class="c6">FORM-Y Page </span>
                                    <span class="c11">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;Effective 31Jan24</span>
                                </p>
                                <p class="c3">
                                    <span class="c0">Refer to SC-F &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;SuperHero Biologics</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
@push('js-scripts')
<script>
    (function() {
        window.requestAnimFrame = (function(callback) {
            return window.requestAnimationFrame ||
                    window.webkitRequestAnimationFrame ||
                    window.mozRequestAnimationFrame ||
                    window.oRequestAnimationFrame ||
                    window.msRequestAnimaitonFrame ||
                    function(callback) {
                        window.setTimeout(callback, 1000 / 60);
                    };
        })();

        var canvas = document.getElementById("sig-canvas");
        var ctx = canvas.getContext("2d");
        ctx.strokeStyle = "#222222";
        ctx.lineWidth = 4;

        var drawing = false;
        var mousePos = {
            x: 0,
            y: 0
        };
        var lastPos = mousePos;

        canvas.addEventListener("mousedown", function(e) {
            drawing = true;
            lastPos = getMousePos(canvas, e);
        }, false);

        canvas.addEventListener("mouseup", function(e) {
            drawing = false;
        }, false);

        canvas.addEventListener("mousemove", function(e) {
            mousePos = getMousePos(canvas, e);
        }, false);

        // Add touch event support for mobile
        canvas.addEventListener("touchstart", function(e) {

        }, false);

        canvas.addEventListener("touchmove", function(e) {
            var touch = e.touches[0];
            var me = new MouseEvent("mousemove", {
                clientX: touch.clientX,
                clientY: touch.clientY
            });
            canvas.dispatchEvent(me);
        }, false);

        canvas.addEventListener("touchstart", function(e) {
            mousePos = getTouchPos(canvas, e);
            var touch = e.touches[0];
            var me = new MouseEvent("mousedown", {
                clientX: touch.clientX,
                clientY: touch.clientY
            });
            canvas.dispatchEvent(me);
        }, false);

        canvas.addEventListener("touchend", function(e) {
            var me = new MouseEvent("mouseup", {});
            canvas.dispatchEvent(me);
        }, false);

        function getMousePos(canvasDom, mouseEvent) {
            var rect = canvasDom.getBoundingClientRect();
            return {
                x: mouseEvent.clientX - rect.left,
                y: mouseEvent.clientY - rect.top
            }
        }

        function getTouchPos(canvasDom, touchEvent) {
            var rect = canvasDom.getBoundingClientRect();
            return {
                x: touchEvent.touches[0].clientX - rect.left,
                y: touchEvent.touches[0].clientY - rect.top
            }
        }

        function renderCanvas() {
            if (drawing) {
                ctx.moveTo(lastPos.x, lastPos.y);
                ctx.lineTo(mousePos.x, mousePos.y);
                ctx.stroke();
                lastPos = mousePos;
            }
        }

        // Prevent scrolling when touching the canvas
        document.body.addEventListener("touchstart", function(e) {
            if (e.target == canvas) {
                e.preventDefault();
            }
        }, false);
        document.body.addEventListener("touchend", function(e) {
            if (e.target == canvas) {
                e.preventDefault();
            }
        }, false);
        document.body.addEventListener("touchmove", function(e) {
            if (e.target == canvas) {
                e.preventDefault();
            }
        }, false);

        (function drawLoop() {
            requestAnimFrame(drawLoop);
            renderCanvas();
        })();

        function clearCanvas() {
            canvas.width = canvas.width;
        }

        // Set up the UI
        var sigText = document.getElementById("sig-dataUrl");
        var sigImage = document.getElementById("sig-image");
        var clearBtn = document.getElementById("sig-clearBtn");
        var submitBtn = document.getElementById("sig-submitBtn");
        clearBtn.addEventListener("click", function(e) {
            clearCanvas();
            sigText.innerHTML = "Data URL for your signature will go here!";
            sigImage.setAttribute("src", "");
        }, false);
        submitBtn.addEventListener("click", function(e) {
            var dataUrl = canvas.toDataURL();
            sigText.innerHTML = dataUrl;
            sigImage.setAttribute("src", dataUrl);
        }, false);

    })();


    function saveSignature() {
        // Retrieve signature raw data and image data from the textareas
        var sigRawData = document.getElementById("sig-canvas").value;
        var dataUrlSave = document.getElementById("sig-canvas").toDataURL();
        var sigImageData = dataUrlSave;

        // Send an AJAX request to your Laravel route
        $.ajax({
            type: "POST",
            url: "{{url('signature_datasave_user')}}",
            contentType: "application/json",
            data: JSON.stringify({
                _token: '{{csrf_token()}}',
                sigRawData: sigRawData,
                sigImageData: sigImageData,
                form_id : 'form-y'
            }),
            success: function(response) {
                // Handle the response from the server if needed
                console.log(response);
            },
            error: function(xhr, status, error) {
                // Handle errors if needed
                console.error(xhr.responseText);
            }
        });
    }

</script>
@endpush