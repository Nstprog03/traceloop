@extends('layouts.app')
@section('title')
    Add Training
@endsection
@push('css-style')
<style>
    video{width:100%;height:auto;}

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
@endpush
@section('content')
    <div class="container-fluid">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>Add Training</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('setting.traininglist') }}">{{ __('messages.common.back') }}
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <form id="trainingForm" action="{{ route('setting.trainingstore') }}" method="post">
                    @csrf
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Select Option:</label><br>
                                <label>
                                    <input type="radio" name="staff_selection" value="faceid" id="faceIdOption" onclick="toggleSelection()"> Face ID
                                </label>
                                <label>
                                    <input type="radio" name="staff_selection" value="select_staff" id="selectStaffOption" onclick="toggleSelection()"> Select Staff
                                </label>
                            </div>

                            <!-- Staff dropdown -->
                            <div class="form-group" id="staffDropdown" style="display:none;">
                                <label for="staffListDropdown">Select Staff:</label>
                                <select class="form-control" id="staffListDropdown" name="staff_id">
                                    <option value="" disabled selected>Select Staff</option>
                                    @foreach($staffLists as $staff)
                                        <option value="{{ $staff->id }}">{{ $staff->first_name }} {{ $staff->last_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div id="video-container" style="display:none;">
                                <!-- <video id="video" width="720" height="560" autoplay muted></video> -->
                                <div id="face-cap">
                                </div>
                                <br>
                                <button id="capture" type="button" class="btn btn-primary">Detect Face</button>
                                <canvas id="canvas" width="600" style="height:auto !important;"></canvas>
                                
                                <!-- Add the loading overlay element here -->
                                <div id="loadingOverlay">
                                    <div id="loadingSpinner"></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="formGroupDropdown">Select Form Group:</label>
                                <select class="form-control" id="formGroupDropdown" name="form_group_id">
                                    <option value="" disabled selected>Select Form Group</option>
                                    @foreach($formGroups as $formGroup)
                                        <option value="{{ $formGroup->id }}">{{ $formGroup->form_group_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2" >
                            <button type="submit" class="btn btn-primary" style="margin-top: 10%;">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        </div>
@endsection
@push('js-scripts')
<script>
    function toggleSelection() {
        const staffDropdown = document.getElementById('staffDropdown');
        const faceIdIframe = document.getElementById('video-container');
        const selectStaffOption = document.getElementById('selectStaffOption');
        const faceIdOption = document.getElementById('faceIdOption');
        
        if (selectStaffOption.checked) {
            staffDropdown.style.display = 'block';
            faceIdIframe.style.display = 'none';
            stopVideoStream();
        } else if (faceIdOption.checked) {
            initializeVideoContainer();
            faceIdIframe.style.display = 'block';
            staffDropdown.style.display = 'none';
        }
    }
</script>
<script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs"></script>
<script defer src="{{ asset('js/face-api.js') }}"></script>
<script>

    let videoStream = null;
    function initializeVideoContainer() {
        const videoContainer = document.getElementById('face-cap');
        const video = document.createElement('video');
        video.id = 'video';
        video.autoplay = true;
        video.width = 574.55;
        video.height = 430.9;

        videoContainer.appendChild(video);
        startVideo();

        video.addEventListener('play', () => {
            const canvas = faceapi.createCanvasFromMedia(video);
            document.body.append(canvas);
            const displaySize = { width: video.width, height: video.height };
            faceapi.matchDimensions(canvas, displaySize);

            /* setInterval(async () => {
                const detections = await faceapi.detectAllFaces(video, new faceapi.TinyFaceDetectorOptions()).withFaceLandmarks().withFaceExpressions();

                if (detections.length > 0) {
                    const resizedDetections = faceapi.resizeResults(detections, displaySize);
                    canvas.getContext('2d').clearRect(0, 0, canvas.width, canvas.height);
                    faceapi.draw.drawDetections(canvas, resizedDetections);
                    faceapi.draw.drawFaceLandmarks(canvas, resizedDetections);
                    faceapi.draw.drawFaceExpressions(canvas, resizedDetections);
                }
            }, 100); */
        });
    }

    async function startVideo() {
        const video = document.getElementById('video');

        await Promise.all([
            faceapi.nets.tinyFaceDetector.loadFromUri('/js/facedetection/models'),
            faceapi.nets.faceLandmark68Net.loadFromUri('/js/facedetection/models'),
            faceapi.nets.faceRecognitionNet.loadFromUri('/js/facedetection/models'),
            faceapi.nets.faceExpressionNet.loadFromUri('/js/facedetection/models')
        ]);

        try {
            videoStream = await navigator.mediaDevices.getUserMedia({ video: true });
            video.srcObject = videoStream;
        } catch (error) {
            console.error('Error accessing camera:', error);
        }
    }

    function stopVideoStream() {
        if (videoStream) {
            // Stop all video tracks
            videoStream.getTracks().forEach(track => track.stop());
            videoStream = null;

            // Remove the video element
            const video = document.getElementById('video');
            if (video) {
                video.remove();
            }

            // Remove any canvases created for face detection
            const canvas = document.querySelector('canvas');
            if (canvas) {
                canvas.remove();
            }
        }
    }

    window.onload = () => {
        const captureButton = document.getElementById('capture');
        const resultDiv = document.getElementById('result');
        const loadingOverlay = document.getElementById('loadingOverlay');

        captureButton.addEventListener('click', () => {
            loadingOverlay.style.display = 'block';

            const video = document.getElementById('video');
            const canvas = document.createElement('canvas');
            const context = canvas.getContext('2d');
            context.drawImage(video, 0, 0, canvas.width, canvas.height);

            const imageData = canvas.toDataURL('image/jpeg');
            const base64Data = imageData.replace(/^data:image\/jpeg;base64,/, '');

            fetch('{{ route('findUserViaFaceDetection') }}', {
                method: 'POST',
                body: JSON.stringify({ image: base64Data }),
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.message) {
                    var staffId = data.message; // Assuming the ID is in data.message
            
                    // Reset the dropdown and select the option
                    if (!Number.isInteger(staffId)) {
                        alert(data.message);
                    } else {

                        stopVideoStream();
                        
                        $('#face-cap').hide();

                        $('#staffListDropdown option').each(function() {
                            $(this).prop('selected', false); // Deselect all options
                            if ($(this).val() == staffId) {
                                $(this).prop('selected', true); // Select the option matching staffId
                            }
                        });

                        $('.result').html('<h4>Trainee name :- '+$('#staffListDropdown').find('option:selected').html()+'</h4>');
                        $('#capture').hide();
                        
                    }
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
@endpush