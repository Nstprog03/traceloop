@extends('layouts.app')
@section('title')
    Add Field List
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
            <h1>Add Field List</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('setting.field_list') }}">{{ __('messages.common.back') }}
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <form  method="post" action="{{ route('setting.storefieldlist') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Name:</label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Enter issue type name here">
                    </div>
                    <div class="mb-3">
                        <label for="type" class="form-label">Type :</label>
                        <select class="form-select" id="type" name="type" onchange="toggleOtherInput()">
                            <option value="">Select Collection Event</option>
                            @foreach ($fieldsLists as $fieldsList)
                                <option value="{{ $fieldsList->type }}">{{ $fieldsList->type }}</option>
                            @endforeach
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="mb-3" id="otherInput" style="display: none;">
                        <label for="otherType" class="form-label">Other Type:</label>
                        <input type="text" class="form-control" id="otherType" name="otherType" placeholder="Enter other type">
                    </div>
                    <!-- Add other form elements or buttons as needed -->
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>

            </div>
        </div>
    </div>
@endsection
@push('js-scripts')
<script>
    function toggleOtherInput() {
        var typeSelect = document.getElementById("type");
        var otherInput = document.getElementById("otherInput");

        if (typeSelect.value === "other") {
            otherInput.style.display = "block";
        } else {
            otherInput.style.display = "none";
        }
    }
</script>
@endpush