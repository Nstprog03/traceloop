<style>
    .response-container {
        width: 100%;
        margin: 20px auto;
        padding: 20px;
        border: 1px solid #ddd;
        border-radius: 8px;
        background-color: #f9f9f9;
    }
    .response-container p, .response-container ul {
        margin-bottom: 15px;
    }
    .response-container ul {
        list-style-type: disc;
        padding-left: 20px;
    }
</style>
<div class="response-container">
    <h3>SuperAI Response</h3>

    <form id="capa_form" action="{{route('submit_capa', $checkformExist->id)}}" method="post" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="deviation_id" value="{{$checkformExist->id}}">
        <input type="hidden" name="visit_id" value="{{$checkformExist->visitId}}">
        @if(empty($checkformExist->second_response))
            {!!$checkformExist->chatgpt_response!!}
        @else
            {!!$checkformExist->second_response!!}
        @endif
        <input type="hidden" name="signature" id="signature">
        @if(!empty($checkformExist->chatgpt_response))
        <br/><button type="submit" class="btn btn-primary">Submit</button>
        @endif
    </form>
</div>

<script>
    /* document.addEventListener("DOMContentLoaded", function() {
        // Get all input elements in the form (excluding hidden inputs)
        var formElements = document.querySelectorAll('.response-container input:not([type="hidden"])');
        
        formElements.forEach(function(input, index) {
            // Set a dynamic name for each input based on its index or other criteria
            input.name = 'dynamic_name_' + index;  // Example: dynamic_name_0, dynamic_name_1, etc.
        });
    }); */
</script>
<script>
    (function() {
        // Check if the canvas element exists before proceeding
        var canvasSecond = document.querySelector(".signature-pad");

        if (canvasSecond) {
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

            var ctxSecond = canvasSecond.getContext("2d");
            ctxSecond.strokeStyle = "#222222";
            ctxSecond.lineWidth = 4;

            var drawing = false;
            var mousePos = {
                x: 0,
                y: 0
            };
            var lastPos = mousePos;

            canvasSecond.addEventListener("mousedown", function(e) {
                drawing = true;
                lastPos = getMousePos(canvasSecond, e);
            }, false);

            canvasSecond.addEventListener("mouseup", function(e) {
                drawing = false;
            }, false);

            canvasSecond.addEventListener("mousemove", function(e) {
                mousePos = getMousePos(canvasSecond, e);
            }, false);

            // Add touch event support for mobile
            canvasSecond.addEventListener("touchstart", function(e) {

            }, false);

            canvasSecond.addEventListener("touchmove", function(e) {
                var touch = e.touches[0];
                var me = new MouseEvent("mousemove", {
                    clientX: touch.clientX,
                    clientY: touch.clientY
                });
                canvasSecond.dispatchEvent(me);
            }, false);

            canvasSecond.addEventListener("touchstart", function(e) {
                mousePos = getTouchPos(canvasSecond, e);
                var touch = e.touches[0];
                var me = new MouseEvent("mousedown", {
                    clientX: touch.clientX,
                    clientY: touch.clientY
                });
                canvasSecond.dispatchEvent(me);
            }, false);

            canvasSecond.addEventListener("touchend", function(e) {
                var me = new MouseEvent("mouseup", {});
                canvasSecond.dispatchEvent(me);
            }, false);

            function getMousePos(canvasSecondDom, mouseEvent) {
                var rect = canvasSecondDom.getBoundingClientRect();
                return {
                    x: mouseEvent.clientX - rect.left,
                    y: mouseEvent.clientY - rect.top
                }
            }

            function getTouchPos(canvasSecondDom, touchEvent) {
                var rect = canvasSecondDom.getBoundingClientRect();
                return {
                    x: touchEvent.touches[0].clientX - rect.left,
                    y: touchEvent.touches[0].clientY - rect.top
                }
            }

            function renderCanvasSecond() {
                if (drawing) {
                    ctxSecond.moveTo(lastPos.x, lastPos.y);
                    ctxSecond.lineTo(mousePos.x, mousePos.y);
                    ctxSecond.stroke();
                    lastPos = mousePos;
                }
            }

            // Prevent scrolling when touching the canvasSecond
            document.body.addEventListener("touchstart", function(e) {
                if (e.target == canvasSecond) {
                    e.preventDefault();
                }
            }, false);
            document.body.addEventListener("touchend", function(e) {
                if (e.target == canvasSecond) {
                    e.preventDefault();
                }
            }, false);
            document.body.addEventListener("touchmove", function(e) {
                if (e.target == canvasSecond) {
                    e.preventDefault();
                }
            }, false);

            (function drawLoop() {
                requestAnimFrame(drawLoop);
                renderCanvasSecond();
            })();

            function clearCanvasSecond() {
                canvasSecond.width = canvasSecond.width;
            }

            // Set up the UI
            var sigText = document.getElementById("sig-dataUrl");
            var sigImage = document.getElementById("sig-image");

            $('#capa_form').submit(function() {
                var dataUrlSave = canvasSecond.toDataURL();
                $('#capa_form #signature').val(dataUrlSave);
            });
        }
    })();
</script>