@extends('layouts.app')
@section('title')
    Training List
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
            <h1>Training List</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('setting.addtraining') }}">Add Training
           </a>            
        </div>
        <!-- <div class="card">
            <div class="card-body">
                <form id="trainingForm" action="{{ route('setting.trainingstore') }}" method="post">
                    @csrf
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="staffListDropdown">Select Staff:</label>
                                <select class="form-control" id="staffListDropdown" name="staff_id">
                                    <option value="" disabled selected>Select Staff</option>
                                    @foreach($staffLists as $staff)
                                        <option value="{{ $staff->id }}">{{ $staff->first_name }} {{ $staff->last_name }}</option>
                                    @endforeach
                                </select>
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
        </div> -->
        <div class="card mt-4">
            <div class="card-body">
                <!-- <h3>Training Data</h3> -->
                <livewire:training-data-table />
            </div>
        </div>
    </div>

@endsection
@push('js-scripts')
    <script>
        $(document).ready(function () {
            $('#trainingTable').DataTable();

            $('#submitBtn').on('click', function () {
                var formData = $('#trainingForm').serialize();

                $.ajax({
                    url: '{{ route('setting.trainingstore') }}',
                    type: 'POST',
                    data: formData,
                    success: function (response) {
                        // Handle success response
                        console.log(response);
                        alert(response.message);

                        // Reload the page after showing the alert
                        location.reload();
                    },
                    error: function (error) {
                        // Handle error response
                        console.error(error);
                        // You may want to show an error message
                    }
                });
            });
        });
    </script>
@endpush