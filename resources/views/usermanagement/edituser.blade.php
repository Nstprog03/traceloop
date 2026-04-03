@extends('layouts.app')
@section('title')
    Edit User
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
            <h1>Edit User</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('users.list') }}">{{ __('messages.common.back') }}
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <form  method="post" id="edituserform" action="{{ route('users.updateuser') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" value="{{ $user->id }}">
                    <div class="mb-3">
                        <label for="first_name" class="form-label">First Name:</label>
                        <input type="text" class="form-control" id="first_name" name="first_name" value="{{$user->first_name}}" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="last_name" class="form-label">Last Name:</label>
                        <input type="text" class="form-control" id="last_name" name="last_name" value="{{$user->last_name}}" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email:</label>
                        <input type="text" class="form-control" id="email" name="email" value="{{$user->email}}" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="face_login_photo" class="form-label">Face Login Photo (JPG/PNG only):</label>
                        <input type="file" class="form-control" id="face_login_photo" name="face_login_photo" accept=".jpg, .jpeg, .png" required>
                    </div>

                    <!-- Add other form elements or buttons as needed -->
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>

            </div>
        </div>
    </div>
@endsection
@push('js-scripts')
<!-- Include jQuery library -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<!-- Include jQuery Validation Plugin -->
<script src="https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js"></script>

    <script>
        $(document).ready(function () {
            // Add custom validation method for file extension
            $.validator.addMethod("extension", function(value, element, param) {
                return this.optional(element) || (value.match(/\.(jpg|jpeg|png)$/i) !== null);
            }, "Please choose a valid file type (JPG, JPEG, PNG).");

            // Initialize the form validation
            $("#edituserform").validate({
                rules: {
                    face_login_photo: {
                        required: true,
                        extension: "jpg|jpeg|png"
                    }
                    // Add more rules for your other form fields if needed
                },
                messages: {
                    face_login_photo: {
                        required: "Please choose a file",
                        extension: "Please choose a valid file type (JPG, JPEG, PNG)"
                    }
                    // Add more messages for your other form fields if needed
                },
                errorClass: 'text-danger', // Set the class for error messages to red color
                errorElement: 'div', // Wrap error messages in a div element
                submitHandler: function (form) {
                    // Your form submission logic goes here
                    form.submit();
                }
            });
        });
    </script>


@endpush