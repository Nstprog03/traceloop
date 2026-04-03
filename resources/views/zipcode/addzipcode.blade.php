@extends('layouts.app')
@section('title')
    Add Zip Code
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
            <h1>Add Zip Code</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('zipcode.zipcodeList') }}">{{ __('messages.common.back') }}
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <form  method="post" action="{{ route('zipcode.storezipcode') }}">
                @csrf
                    <div class="mb-3">
                        <label for="zipcode" class="form-label">Zipcode:</label>
                        <input type="number" class="form-control" id="zipcode" name="zipcode" placeholder="Enter ZipCode here" pattern="\d{5}" title="Please enter exactly 5 digits" minlength="10000">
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
    document.getElementById('zipcode').addEventListener('input', function(event) {
        var value = event.target.value;
        if (value.length > 5) {
            event.target.value = value.slice(0, 5); // Trim the input to 5 digits
        }
    });
</script>
@endpush