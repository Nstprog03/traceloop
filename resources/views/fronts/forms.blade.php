<!-- <head>
      <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
      <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head> -->
<style>
    table {
        width: 100% !important;
    }

    .container-fluid {
        margin-bottom: 20px;
    }

    #signature-container {
        position: relative;
        margin-top: 20px;
    }

    #signature-pad {
        border: 1px solid #ccc;
        margin-top: 10px;
    }

    #clear-signature {
        margin-top: 10px;
        padding: 5px 10px;
/*        background-color: #fff;*/
        border: 1px solid #ccc;
        cursor: pointer;
    }

    #approval-section {
        margin-top: 20px;
    }
</style>
<div class="container-fluid">
    <div id="app"
        data-action="preview"
        data-id="{!! $form->id !!}"
        data-get-route="{!! route('forms.api_edit', $form->id) !!}"
        data-update-route="{!! route('forms.api_update', $form->id) !!}"
        data-user-id="{!! auth()->id() !!}"
        data-task-id="{!! Request::route()->parameter('taskId') ?? null !!}"
        data-training-id="{!! (!empty(Request::route()->parameter('trainingId'))) ? Request::route()->parameter('trainingId') : Request::route()->parameter('taskId') ?? null !!}"
        data-id="{!! $form->id !!}"
        data-get-route="{!! route('forms.api_edit', $form->id) !!}"
        data-update-route="{!! route('forms.api_update', $form->id) !!}"
        data-user-id="{!! Auth()->user()->id !!}"
        data-activity-id="{!! $activity_id !!}"
        data-associated_form-id="{!! $associate_form_id !!}"
        data-donor-name="{!! $donorName !!}"
        data-collection-exception="{!! $associatedForm && $associatedForm->collectionExceptions !== null ? $associatedForm->collectionExceptions->name : '' !!}"
        data-user-type="{!! Auth()->user()->type !!}"
        data-visit-id="{!! $visitId !!}"
    >
    </div>
    <div class="container-fluid">
        @isset($user->signature)
        <div id="approval-section">
            <h4>Approval Section:</h4>
            <div id="signature-container">
                <img src="{{ $user->signature }}"/>
                <p>This SOP is Approved by Medical Director Fan Zhou :______________________________________</p>

                <!--<canvas id="signature-pad" class="signature-pad" width="400" height="200"></canvas>
                <br>
                <button id="clear-signature">Clear Signature</button> */ ?>-->
            </div>
        </div>
        @endisset
        @if(isset($formId) && ($formId == 358 || $formId == 390))
            <!-- <button id="clear-signature" class="btn btn-success me-2">Click here to request signature</button> -->
            <button id="SignBtn" name="SignBtn" value="Sign"  onclick="StartSign()" class="btn btn-success me-2">Click here to request signature</button>
            <!-- <input id="SignBtn" name="SignBtn" type="button" value="Sign"  onclick="StartSign()"/> -->
            <div id="epad_signature">
                <!-- <h2>Test Signature Page </h2> -->
                <br>
                <table border="1" cellpadding="0"  width="500">
                    <tr>
                        <td height="100" width="500">
                            <canvas id="cnv" name="cnv" width="500" height="100"></canvas>
                        </td>
                    </tr>
                </table>
                <button id="saveSignatureBtn" class="btn btn-primary" onclick="saveSignature()">Save Signature</button>
                <!-- div class="container-fluid">
                    <div class="row">
                        <div class="col-md-6">
                            <canvas id="cnv" name="cnv" width="500" height="100"></canvas>
                        </div>
                    </div>
                </div> -->


                <canvas name="SigImg" id="SigImg" width="500" height="100"></canvas>
                <form action="#" name=FORM1>
                    <p>
                        <!-- <input id="SignBtn" name="SignBtn" type="button" value="Sign"  onclick="StartSign()"/>&nbsp;&nbsp;&nbsp;&nbsp; -->
                        <INPUT TYPE=HIDDEN NAME="bioSigData">
                        <INPUT TYPE=HIDDEN NAME="sigImgData">
                        <BR>
                        <!-- <BR> -->
                        <TEXTAREA NAME="sigRawData" ROWS="20" COLS="50">Signature Raw Data: </TEXTAREA>
                        <TEXTAREA NAME="sigImageData" ROWS="20" COLS="50">Signature Image Data: </TEXTAREA>
                    </p>
                </form>
                <br /><br />
            </div>
        @endif
    </div>
</div>

<hr>
<br><br>

<!-- <div class="container-fluid">
        <p>This SOP is Approved by Medical Director Fan Zhou : </p>
</div> -->

<script src="{{ asset('js/app.js') }}" type="text/javascript"></script>
<script src="https://cdn.jsdelivr.net/npm/signature_pad@2.3.2"></script>
<script src="https://cdn.rawgit.com/szimek/signature_pad/gh-pages/signature_pad.js"></script>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<!-- <script src="{{ asset('js/app.js') }}" type="text/javascript"></script> -->
<style>
    textarea[name="sigRawData"],
    textarea[name="sigImageData"] {
        display: none;
    }
</style>

<script type="text/javascript">
    var imgWidth;
    var imgHeight;
    function StartSign()
     {
        var canvasObj = document.getElementById('cnv');
        canvasObj.getContext('2d').clearRect(0, 0, canvasObj.width, canvasObj.height);
        document.FORM1.sigRawData.value = "Signature Raw Data: ";
        document.FORM1.sigImageData.value = "Signature Image Data: ";
        imgWidth = canvasObj.width;
        imgHeight = canvasObj.height;
        var message = { "firstName": "", "lastName": "", "eMail": "", "location": "", "imageFormat": 1, "imageX": imgWidth, "imageY": imgHeight, "imageTransparency": false, "imageScaling": false, "maxUpScalePercent": 0.0, "rawDataFormat": "ENC", "minSigPoints": 25 };

        document.addEventListener('SigCaptureWeb_SignResponse', SignResponse, false);
        var messageData = JSON.stringify(message);
        var element = document.createElement("SigCaptureWeb_ExtnDataElem");
        element.setAttribute("SigCaptureWeb_MsgAttribute", messageData);
        document.documentElement.appendChild(element);
        var evt = document.createEvent("Events");
        evt.initEvent("SigCaptureWeb_SignStartEvent", true, false);
        element.dispatchEvent(evt);
    }
    function SignResponse(event)
    {
        alert("clicked on checkbox");

        try{
            var str = event.target.getAttribute("SigCaptureWeb_msgAttri");
            var obj = JSON.parse(str);
            SetValues(obj, imgWidth, imgHeight);
        }catch(e){
            alert("error");
        }
    }
    function SetValues(objResponse, imageWidth, imageHeight)
    {
        var obj = JSON.parse(JSON.stringify(objResponse));
        var ctx = document.getElementById('cnv').getContext('2d');

            if (obj.errorMsg != null && obj.errorMsg!="" && obj.errorMsg!="undefined")
            {
                alert(obj.errorMsg);
            }
            else
            {
                if (obj.isSigned)
                {
                    document.FORM1.sigRawData.value += obj.rawData;
                    document.FORM1.sigImageData.value += obj.imageData;
                    var img = new Image();
                    img.onload = function ()
                    {
                        ctx.drawImage(img, 0, 0, imageWidth, imageHeight);
                    }
                    img.src = "data:image/png;base64," + obj.imageData;
                }
            }
    }

    function ClearFormData()
    {
         document.FORM1.sigRawData.value = "Signature Raw Data: ";
         document.FORM1.sigImageData.value = "Signature Image Data: ";

    }
</script>

<script>
    function saveSignature() {
        // Retrieve signature raw data and image data from the textareas
        var sigRawData = document.getElementsByName("sigRawData")[0].value;
        var sigImageData = document.getElementsByName("sigImageData")[0].value;

        // Send an AJAX request to your Laravel route
        $.ajax({
            type: "POST",
            url: "{{ route('epad.signatureDatasave') }}",
            contentType: "application/json",
            data: JSON.stringify({
                _token: '{{ csrf_token() }}',
                sigRawData: sigRawData,
                sigImageData: sigImageData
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


<script>
    /*$(document).ready(function () {
        console.log('Document is ready.');

        var canvas = document.getElementById('signature-pad');
        console.log('Canvas element:', canvas);

        var signaturePad = new SignaturePad(canvas);
        console.log('SignaturePad instance:', signaturePad);

        $('#clear-signature').click(function () {
            console.log('Clear Signature button clicked.');
            signaturePad.clear();
        });
    });*/
</script>

