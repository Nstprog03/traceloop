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
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        #video-container {
            text-align: center;
        }

       #video {
    width: 100%;
    height: 400px;
    margin-bottom: 10px;
    background: #fff;
    padding: 20px;
    box-shadow: 0px 0px 14px 0px rgba(0, 0, 0, 0.08) !important;
    border-radius: 0.938rem;
    float: none;
    display: inline-block;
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
    </style>
    <div class="col-12 text-center">
        <a href="{{ route('login') }}" class="image mb-2 ">
            <img alt="Logo" src="{{ asset(getAppLogo()) }}" class="img-fluid" style="width:90px;"><br/>              
            <span class="logo_con">superherobio</span>
        </a>
    </div>
    <div id="video-container">
        <h1>Face Detection</h1>
        <!-- <video id="video" autoplay></video> -->
        <video id="video" height="480" autoplay playsinline></video>
      
        <button id="capture" class="btn btn-primary">Capture</button>
        <!-- <a class="btn btn-primary"
           href="{{ route('login') }}">{{ __('messages.common.back') }}
       </a> -->
        <canvas id="canvas" width="640" height="480"></canvas>
        <div id="result"></div>
    </div>

    <!-- Add this to your HTML -->
    <div id="loadingOverlay" style="display: none;">
        <div id="loadingSpinner"></div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script>
        // $(document).ready(function () {
        //     const video = document.getElementById('video');
        //     const canvas = document.getElementById('canvas');
        //     const context = canvas.getContext('2d');
        //     const captureButton = document.getElementById('capture');
        //     const resultDiv = document.getElementById('result');
        //     const loadingOverlay = document.getElementById('loadingOverlay');

        //     navigator.mediaDevices.getUserMedia({ video: true })
        //         .then(stream => {
        //             video.srcObject = stream;
        //         })
        //         .catch(error => {
        //             console.error('Error accessing webcam:', error);
        //         });

        //     captureButton.addEventListener('click', () => {
        //         // Show the loading overlay
        //         loadingOverlay.style.display = 'block';

        //         context.drawImage(video, 0, 0, canvas.width, canvas.height);
        //         const imageData = canvas.toDataURL('image/jpeg');
        //         const base64Data = imageData.replace(/^data:image\/jpeg;base64,/, '');

        //         fetch('{{ route('faceDetection') }}', {
        //             method: 'POST',
        //             body: JSON.stringify({ image: base64Data }),
        //             headers: {
        //                 'Content-Type': 'application/json',
        //                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        //             }
        //         })
        //         .then(response => response.json())
        //         .then(data => {
        //             // Process the response data
        //             resultDiv.textContent = data.message;

        //             if (data.message.includes('Logged in as super admin')) {
        //                 // Redirect to the admin dashboard
        //                 window.location.href = '{{ route('admin.dashboard') }}';
        //             }
        //         })
        //         .catch(error => {
        //             console.error('Error processing image:', error);
        //         })
        //         .finally(() => {
        //             // Hide the loading overlay when the request is complete
        //             loadingOverlay.style.display = 'none';
        //         });
        //     });
        // });

        $(document).ready(function () {
            const video = document.getElementById('video');
            const canvas = document.getElementById('canvas');
            const context = canvas.getContext('2d');
            const captureButton = document.getElementById('capture');
            const resultDiv = document.getElementById('result');
            const loadingOverlay = document.getElementById('loadingOverlay');

            // navigator.mediaDevices.getUserMedia({ video: true })
            navigator.mediaDevices.getUserMedia({video: {facingMode:'user'}})
                .then(stream => {
                    video.srcObject = stream;
                })
                .catch(error => {
                    console.error('Error accessing webcam:', error);
                });

            captureButton.addEventListener('click', () => {
                // Show the loading overlay
                loadingOverlay.style.display = 'block';

                context.drawImage(video, 0, 0, canvas.width, canvas.height);
                const imageData = canvas.toDataURL('image/jpeg');
                const base64Data = imageData.replace(/^data:image\/jpeg;base64,/, '');

                fetch('{{ route('faceDetection') }}', {
                    method: 'POST',
                    body: JSON.stringify({ image: base64Data }),
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    // Process the response data
                    resultDiv.textContent = data.message;

                    if (data.message.includes('Logged in as')) {
                        // Redirect to the admin dashboard using the named route
                        window.location.href = '{{ route('admin.dashboard') }}';
                    }
                })
                .catch(error => {
                    console.error('Error processing image:', error);
                })
                .finally(() => {
                    // Hide the loading overlay when the request is complete
                    loadingOverlay.style.display = 'none';
                });
            });
        });


    </script>
@endsection
