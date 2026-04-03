@extends('layouts.app')
@section('title')
    Communication
@endsection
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
            <h1>Communication</h1>
            <!-- <a class="btn btn-outline-primary float-end"
               href="{{ route('nurse.commlog.add',['commId' => $commId]) }}">Add Communication
           </a> -->
           <a class="btn btn-outline-primary float-end"
               href="{{ route('nurse.comm.list') }}">{{ __('messages.common.back') }}
           </a>
        </div>
        
        @if($viewnursecommlogs->isNotEmpty())
            <div class="card mb-4">
                <!-- <div class="card-header">
                    Main Point
                </div> -->
                <div class="card-body">
                    @if($viewnursecommlogs[0]->type == 5)
                        <h3 class="card-title">{{ $viewnursecommlogs[0]->description }}
                            <i class="fas fa-stethoscope" title="Physician"></i>
                        </h3>
                    @elseif($viewnursecommlogs[0]->type == 6)
                        <h3 class="card-title">{{ $viewnursecommlogs[0]->description }}
                            <i class="fas fa-user-nurse" title="Nurse"></i>
                        </h3>
                    @endif
                    
                    <p class="card-text">Created by: {{ $viewnursecommlogs[0]->first_name }} {{ $viewnursecommlogs[0]->last_name }}</p>
                    <p class="card-text">Created at: {{ date('m/d/Y H:i:s', strtotime($viewnursecommlogs[0]->created_at)) }}</p>
                </div>
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <h2>Responses</h2>
                <hr>
                <div class="response-container">
                    @foreach($viewnursecommlogs->skip(1) as $viewnursecommlog)
                        <div class="response">
                            <div class="response-content">
                                @if($viewnursecommlog->type == 5)
                                    <!-- <i class="fas fa-user-md" title="Physician"></i> -->
                                    <p class="response-description">{{ $viewnursecommlog->description }}
                                        <i class="fas fa-stethoscope" title="Physician"></i>
                                    </p>
                                @elseif($viewnursecommlog->type == 6)
                                    <p class="response-description">{{ $viewnursecommlog->description }}
                                        <i class="fas fa-user-nurse" title="Nurse"></i>
                                    </p>
                                @endif
                                <p class="response-info" style="font-size: x-small;">Created by: {{ $viewnursecommlog->first_name }} {{ $viewnursecommlog->last_name }} | {{ date('m/d/Y H:i:s', strtotime($viewnursecommlog->created_at)) }}</p>
                            </div>
                        </div>
                        <hr>
                    @endforeach
                </div>
                <form id="addResponseForm">
                    @csrf
                    <div class="mb-3">
                        <label for="description" class="form-label">Add Response:</label>
                        <input type="text" class="form-control" id="description" name="description" placeholder="Enter description here">
                    </div>
                    <input type="hidden" name="commId" id="commId" value="{{$commId}}">
                    <button type="submit" class="btn btn-primary">Save</button>
                </form>
            </div>
        </div>

    </div>
@endsection

@push('js-scripts')

    <script>
        $(document).ready(function () {
            // Handle form submission
            $('#addResponseForm').submit(function (e) {
                e.preventDefault(); // Prevent the form from submitting normally
                
                var formData = $(this).serialize(); // Serialize form data
                
                // Send AJAX request to store the response
                $.ajax({
                    type: 'POST',
                    url: '{{ route("nurse.commlog.store") }}',
                    data: formData,
                    success: function (response) {
                        // If the response indicates success, reload the page
                        if (response.success) {
                            location.reload();
                        } else {
                            // Show error message if the response indicates failure
                            alert('Something went wrong: ' + response.error);
                        }
                    },
                    error: function (xhr, status, error) {
                        // Handle AJAX errors if any
                        console.error(xhr.responseText);
                    }
                });
            });
        });
    </script>
    <!-- <script>
        $(document).ready(function () {
            $('#nursecommListTable').DataTable();
        });
    </script> -->
@endpush
