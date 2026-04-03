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
            position: absolute;    top: 20%;

        }
#video-container {
    text-align: center;
    width: 100%;
    float: left;
    
}
.face-cap{
    width: 100%;
    float: left;
    background: #fff;
    padding: 15px;
    box-shadow: 0px 0px 14px 0px rgba(0, 0, 0, 0.08) !important;
    border-radius: 0.938rem;margin-bottom: 15px;
}
#video {
    width: 100%;
    height: 350px;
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

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .img-fluid{width:30% !important;}

        @media (max-width:767px){
            .img-fluid{width:100% !important;}
        }
    </style>

    <script defer src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs"></script>
    <script defer src="{{ asset('js/face-api.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <div class="col-12 text-center">
        <a href="{{ route('login') }}" class="image mb-2 ">
            <img alt="Logo" src="{{ asset(getAppLogo()) }}" class="img-fluid" style="width:60% !important; height:100% !important;">
        </a>
    </div>

    <div id="video-container">
        <!-- <video id="video" width="720" height="560" autoplay muted></video> -->
        <div class="face-cap">
            <video id="video" width="600" height="350" autoplay playsinline></video>
        </div>
        <br>
        <button id="capture" class="btn btn-primary">Face Detection</button>
        <canvas id="canvas" width="600" height="350"></canvas>
        <div id="result"></div>
        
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

            video.addEventListener('play', () => {
                const canvas = faceapi.createCanvasFromMedia(video);
                document.body.append(canvas);
                const displaySize = { width: video.width, height: video.height };
                faceapi.matchDimensions(canvas, displaySize);
                
                setInterval(async () => {
                    const detections = await faceapi.detectAllFaces(video, new faceapi.TinyFaceDetectorOptions()).withFaceLandmarks().withFaceExpressions();
                    
                    /* if (detections.length > 0) {
                        // Faces detected, update canvas
                        const resizedDetections = faceapi.resizeResults(detections, displaySize);
                        canvas.getContext('2d').clearRect(0, 0, canvas.width, canvas.height);
                        faceapi.draw.drawDetections(canvas, resizedDetections);
                        faceapi.draw.drawFaceLandmarks(canvas, resizedDetections);
                        faceapi.draw.drawFaceExpressions(canvas, resizedDetections);
                    } */
                }, 100);
            });

            const captureButton = document.getElementById('capture');
            const resultDiv = document.getElementById('result');
            const loadingOverlay = document.getElementById('loadingOverlay');
            
            captureButton.addEventListener('click', () => {
                loadingOverlay.style.display = 'block';

                const canvas = document.getElementById('canvas');
                const context = canvas.getContext('2d');
                context.drawImage(video, 0, 0, canvas.width, canvas.height);

                const imageData = canvas.toDataURL('image/jpeg');
                const base64Data = imageData;

                fetch('{{ route('faceDetection') }}', {
                    method: 'POST',
                    body: JSON.stringify({ image: base64Data, url : 'donor-login' }),
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    resultDiv.textContent = data.message;

                    if (data.message.includes('Logged in as')) {
                        window.location.href = '{{ route('donor_form') }}';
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
