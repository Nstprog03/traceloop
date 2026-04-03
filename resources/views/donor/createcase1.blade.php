@extends('layouts.app')
@section('title')
    Create Case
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
            <h1>Create Case</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('donor.inventory') }}">Donor Inventory
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <form  method="post" action="{{ route('donor.inventory.storecase') }}">
                    @csrf
                    <div class="mb-3">
                        <!-- <label for="name" class="form-label">Select Applicant:</label> -->
                        <!-- <input type="text" class="form-control" id="name" name="name" placeholder="Enter task name here"> -->
                        <label for="forms" class="form-label">Select Applicant:</label>
                        <select class="form-select" id="donorID" name="donorID" >
                            <option value="">Select Applicant</option>
                            @foreach ($applicants as $applicant)
                               <option value="{{ $applicant->id }}">{{ $applicant->first_name }}{{ $applicant->last_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="forms" class="form-label">Select Qualifed:</label>
                        <select class="form-select" id="qualifed_status" name="qualifed_status" >
                            <option value="">Qualifed</option>
                            <option value="1">Yes</option>
                            <option value="2">No</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="forms" class="form-label">Select Waste:</label>
                        <select class="form-select" id="waste_type_id" name="waste_type_id" >
                            <option value="">Waste</option>
                            <option value="1">Type 1</option>
                            <option value="2">Type 2</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>

            </div>
        </div>
    </div>
@endsection
@push('js-scripts')
<script>
    $(document).ready(function() {
        $('#forms').select2();
    });
</script>
@endpush