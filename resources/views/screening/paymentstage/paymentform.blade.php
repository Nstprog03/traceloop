@extends('layouts.app')
@section('title')
    Payment Stage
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
            <h1>Payment Stage</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('screening.paymentstagelog', ['visitId' => $visitId]) }}">{{ __('messages.common.back') }}
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="col-md-12">
                    <strong>Donor Name  : </strong> {{ $donorData->first_name }} {{ $donorData->last_name }}<br/>
                    <strong>Visit Date  : </strong> {{ $donorData->visit_datetime }}<br/>
                    <strong>Visit Id  : </strong> {{ $visitId }}
                </div>
                <hr>
            </div>
            <div class="card-body">
                <form  method="post" action="{{ route('screening.paymentstagestore', ['visitId' => $visitId]) }}">
                    @csrf
                    <div class="mb-3">
                        <label for="amount" class="form-label">Amount:</label>
                        <input type="number" step="any" class="form-control" id="amount" name="amount" placeholder="Enter Amount">
                    </div>
                    <div class="mb-3">
                        <label for="note" class="form-label">Note:</label>
                        <textarea class="form-control" id="note" name="note" placeholder="Enter Note"></textarea>
                    </div>
                    <input type="hidden" name="visitId" id="visitId" value="{{$visitId}}">
                    
                    <!-- Add other form elements or buttons as needed -->
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>

            </div>
        </div>
    </div>
@endsection