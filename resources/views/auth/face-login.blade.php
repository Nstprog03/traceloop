@extends('layouts.auth')
@section('title')
    {{__('messages.Face_authentication')}}
@endsection
@php
    session()->flash('message', 'Error accessing webcam:');
@endphp
@section('content')
    <div class="d-flex flex-column flex-column-fluid align-items-center justify-content-center p-4">
        <div class="col-12 text-center">
            <a href="{{ url('/') }}" class="image mb-7 mb-sm-10">
                <img alt="Logo" src="{{ asset(getAppLogo()) }}" class="img-fluid" style="width:90px;">
            </a>
        </div>
        <div class="width-540">
            @include('flash::message')
            @include('layouts.errors')
            <div class="alert alert-danger error" style="display:none;">
                <div>
                    <span><i class="fa-solid fa-face-frown me-5"></i></span>
                    <span class="error_message"></span>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-15 shadow-md width-540 px-5 px-sm-7 py-10 mx-auto">
            <h1 class="text-center mb-5">{{__('auth.face_authentication')}}</h1>
            <video id="video" width="485" height="400" autoplay></video>
            <canvas id="canvas" width="485" height="400" style="display: none;"></canvas>

            <div class="row">
                <div class="form-group col-sm-12">
                    <a href="{{ route('login') }}"
                        class="btn btn-secondary my-0 ms-5 me-0" style="float:right;">{{__('messages.common.cancel')}}</a>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs"></script>
<script src="https://cdn.jsdelivr.net/npm/@tensorflow-models/blazeface"></script>
<script type="text/javascript">
    // Get references to the video and canvas elements
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const context = canvas.getContext('2d');

    // Load the BlazeFace model
    let model;
    let isDetectingFace = true;
        
    blazeface.load().then(mdl => {
        model = mdl;
        // Access the user's webcam
        navigator?.mediaDevices?.getUserMedia({
            video: true
        })
        .then(stream => {
            video.srcObject = stream;
            video.onloadedmetadata = () => {
                video.play();
                detectFace();
            };
        })
        .catch(e => {
            $('.error').show();
            $('.error_message').text('Error accessing webcam Permission denied');
        });
    });

    // Function to detect faces in the video frames
    function detectFace() {
        if (!isDetectingFace) {
            return;
        }
        
        // Scale the video element to match the canvas size
        const videoRatio = video.videoWidth / video.videoHeight;
        const canvasRatio = canvas.width / canvas.height;
        const scaleFactor = videoRatio < canvasRatio ?
            canvas.height / video.videoHeight :
            canvas.width / video.videoWidth;
        const scaledWidth = video.videoWidth * scaleFactor;
        const scaledHeight = video.videoHeight * scaleFactor;
        const offsetX = (canvas.width - scaledWidth) / 2;
        const offsetY = (canvas.height - scaledHeight) / 2;

        // Draw the video frame onto the canvas
        context.drawImage(video, offsetX, offsetY, scaledWidth, scaledHeight);

        // Detect faces using BlazeFace
        model.estimateFaces(video).then(predictions => {
            if (predictions.length > 0) {
                context.drawImage(video, 0, 0, canvas.width, canvas.height);
                const imgData = canvas.toDataURL('image/png');

                var blob = base64ToBlob(imgData);

                // Create a new File object from the Blob
                var file = new File([blob], 'image.png', {
                    type: 'image/png'
                });

                // Create a new FormData object
                var formData = new FormData();

                // Append the File object to the FormData object
                formData.append('imageFile', file);

                // Perform any desired action when a face is detected
                fetch('/face-authentication', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if(data) {
                        if(data.data.success == true) {
                            // Stop the face detection process after successfully detecting a face
                            stopFaceDetection();
                            window.location.href = "{{ route('admin.dashboard')}}";
                        } else {
                            // start the face detection process after failed face detection
                            isDetectingFace = true;
                            requestAnimationFrame(detectFace);
                        }
                    }
                })
                .catch(error => console.log(response.json()))
                .catch(error => {
                });
            } else {
                requestAnimationFrame(detectFace);
            }
        });
    }

    // Helper function to convert Base64 to Blob
    function base64ToBlob(base64) {
        var binaryString = window.atob(base64.split(',')[1]);
        var length = binaryString.length;
        var bytes = new Uint8Array(length);

        for (var i = 0; i < length; i++) {
            bytes[i] = binaryString.charCodeAt(i);
        }

        return new Blob([bytes], {
            type: 'image/png'
        });
    }

    // Stop the face detection API
    function stopFaceDetection() {
        isDetectingFace = false;
    }

</script>
@endsection
