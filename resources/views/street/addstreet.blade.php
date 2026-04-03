@extends('layouts.app')
@section('title')
    Add Street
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
            <h1>Add Street</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('street.streetList') }}">{{ __('messages.common.back') }}
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <form  method="post" action="{{ route('street.storestreet') }}">
                @csrf
                    <div class="mb-3">
                        <label for="street_no" class="form-label">Street No:</label>
                        <input type="number" class="form-control" id="street_no" name="street_no" placeholder="Enter Street No here">
                    </div>

                    <div class="mb-3">
                        <label for="street_name" class="form-label">Street Name:</label>
                        <input type="text" class="form-control" id="street_name" name="street_name" placeholder="Enter Street Name here">
                    </div>

                    <!-- <div class="mb-3">
                        <label for="street_zipcode" class="form-label">Zipcode:</label>
                        <input type="number" class="form-control" id="street_zipcode" name="street_zipcode" placeholder="Enter ZipCode here">
                    </div> -->

                    <!-- Add other form elements or buttons as needed -->
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>

            </div>
        </div>
    </div>
@endsection