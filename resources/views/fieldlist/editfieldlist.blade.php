@extends('layouts.app')
@section('title')
    Edit Field List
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
            <h1>Edit Field List</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('setting.field_list') }}">{{ __('messages.common.back') }}
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <form method="post" action="{{ route('setting.updatefieldlist', $selectfieldsLists->id) }}">
                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <label for="name" class="form-label">Name:</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ $selectfieldsLists->name }}" placeholder="Enter issue type name here">
                    </div>
                    <div class="mb-3">
                        <label for="type" class="form-label">Type :</label>
                        <select class="form-select" id="type" name="type" onchange="toggleOtherInput()">
                            <option value="">Select Collection Event</option>
                            @foreach ($fieldsLists as $fieldsList)
                                <option value="{{ $fieldsList->type }}" @if ($fieldsList->type == $selectfieldsLists->type) selected @endif>{{ $fieldsList->type }}</option>
                            @endforeach
                            <option value="other" @if ($selectfieldsLists->type == 'other') selected @endif>Other</option>
                        </select>
                    </div>
                    <div class="mb-3" id="otherInput" style="@if ($selectfieldsLists->type != 'other') display: none; @endif">
                        <label for="otherType" class="form-label">Other Type:</label>
                        <input type="text" class="form-control" id="otherType" name="otherType" value="{{ $selectfieldsLists->otherType }}" placeholder="Enter other type">
                    </div>
                    <!-- Add other form elements or buttons as needed -->
                    <input type="hidden" name="id" value="{{ $selectfieldsLists->id }}">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>

            </div>
        </div>
    </div>
@endsection
@push('js-scripts')
<script>
    $(document).ready(function() {
        // Function to toggle the display of the "Other Type" input
        function toggleOtherInput() {
            var typeSelect = $("#type");
            var otherInput = $("#otherInput");

            if (typeSelect.val() === "other") {
                otherInput.show();
            } else {
                otherInput.hide();
            }
        }

        // Call the toggle function on page load and when the "Type" dropdown changes
        toggleOtherInput(); // Initial state on page load
        $("#type").on("change", toggleOtherInput);
    });
</script>
@endpush