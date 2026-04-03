@extends('layouts.auth')

@section('title')
    {{ __('messages.Face_authentication') }}
@endsection

@php
    session()->flash('message', 'Error accessing webcam:');
@endphp

@section('content')
    <style>
        body {
            margin: 0;
            padding: 0;
            width: 100vw;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        canvas {
            position: absolute;    top: 7%;

        }
#video-container {
    /* text-align: center;
    width: 100%; */
    /* float: left; */
    text-align: center;
    
}
.face-cap{
    /* width: 100%;
    float: left;
    background: #fff;
    padding: 15px;
    box-shadow: 0px 0px 14px 0px rgba(0, 0, 0, 0.08) !important;
    border-radius: 0.938rem;margin-bottom: 15px; */
    text-align: center;
}

#video {
    width: fit-content;
    height: 350px;
    margin:0 auto;
    box-shadow: 0px 0px 14px 0px rgba(0, 0, 0, 0.08) !important;
    border-radius: 0.938rem;
}
button#capture {
    width:auto;
    float: none;
    display: inline-block;
}
footer {
    width: 100%;
}
        #canvas {
            display: none;
        }

        #loadingOverlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.8);
            z-index: 9999;
        }

        #loadingSpinner {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            border: 8px solid #f3f3f3;
            border-top: 8px solid #3498db;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
        }

        .img-fluid-logo{width:50% !important;}

        @media (max-width:767px){
            .img-fluid-logo{width:100% !important;}
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>

    <script defer src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs"></script>
    <script defer src="{{ asset('js/face-api.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <a href="{{ route('login') }}" class="mb-2 text-center">
        <img alt="Logo" src="{{ asset(getAppLogo()) }}" class="img-fluid-logo"/>
    </a>

    <div id="video-container">
        <!-- <video id="video" width="720" height="560" autoplay muted></video> -->
        <div class="face-cap">
            <video id="video" width="600" height="350" autoplay playsinline></video>
        </div>
        <br>
        <button id="capture" class="btn btn-primary">Face Detection</button>
        <canvas id="canvas" width="600" height="350"></canvas>
        <div id="result" style="font-size:25px;" class="mt-4"></div>
        
        <!-- Add the loading overlay element here -->
        <div id="loadingOverlay" style="display: none;">
            <div id="loadingSpinner"></div>
        </div>
    </div>

    <script>
        const video = document.getElementById('video');

        async function startVideo() {
            await Promise.all([
                faceapi.nets.tinyFaceDetector.loadFromUri('/js/facedetection/models'),
                faceapi.nets.faceLandmark68Net.loadFromUri('/js/facedetection/models'),
                faceapi.nets.faceRecognitionNet.loadFromUri('/js/facedetection/models'),
                faceapi.nets.faceExpressionNet.loadFromUri('/js/facedetection/models')
            ]);

            try {
                const stream = await navigator.mediaDevices.getUserMedia({ video: true });
                video.srcObject = stream;
                navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: 'user' // Use the front-facing camera on iPhone
                    }
                })

            } catch (error) {
                console.error('Error accessing camera:', error);
            }
        }

        window.onload = () => {
            startVideo();

            const video = document.getElementById('video'); // Ensure this element exists in your HTML
            const captureButton = document.getElementById('capture');
            const resultDiv = document.getElementById('result');
            const loadingOverlay = document.getElementById('loadingOverlay');
            const canvas = document.getElementById('canvas');
            let currentExpressions = {}; // Declare at the top level

            video.addEventListener('play', () => {
                const faceCanvas = faceapi.createCanvasFromMedia(video);
                document.body.append(faceCanvas);
                const displaySize = { width: video.width, height: video.height };
                faceapi.matchDimensions(faceCanvas, displaySize);

                setInterval(async () => {
                    const detections = await faceapi.detectAllFaces(video, new faceapi.TinyFaceDetectorOptions())
                        .withFaceLandmarks()
                        .withFaceExpressions();

                    if (detections.length > 0) {
                        // Update canvas with resized detections
                        const resizedDetections = faceapi.resizeResults(detections, displaySize);
                        faceCanvas.getContext('2d').clearRect(0, 0, faceCanvas.width, faceCanvas.height);
                        faceapi.draw.drawDetections(faceCanvas, resizedDetections);
                        faceapi.draw.drawFaceLandmarks(faceCanvas, resizedDetections);
                        faceapi.draw.drawFaceExpressions(faceCanvas, resizedDetections);

                        // Extract strongest expression
                        const expressions = detections[0].expressions;
                        const maxExpression = Object.keys(expressions).reduce((prev, curr) => 
                            expressions[prev] > expressions[curr] ? prev : curr
                        );
                        currentExpressions = { expression: maxExpression, probabilities: expressions };
                    }
                }, 100);
            });

            captureButton.addEventListener('click', () => {
                loadingOverlay.style.display = 'block';

                const context = canvas.getContext('2d');
                context.drawImage(video, 0, 0, canvas.width, canvas.height);

                const imageData = canvas.toDataURL('image/jpeg');
                const base64Data = imageData.replace(/^data:image\/jpeg;base64,/, '');

                fetch('{{ route('faceDetection') }}', {
                    method: 'POST',
                    body: JSON.stringify({
                        image: base64Data,
                        expression: currentExpressions.expression || 'none', // Default value if undefined
                    }),
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    resultDiv.textContent = data.message;

                    if (data.message.includes('Welcome')) {
                        window.location.href = '{{ route('admin.dashboard') }}';
                    }
                })
                .catch(error => {
                    console.error('Error processing image:', error);
                })
                .finally(() => {
                    loadingOverlay.style.display = 'none';
                });
            });
        };
    </script>
@endsection
