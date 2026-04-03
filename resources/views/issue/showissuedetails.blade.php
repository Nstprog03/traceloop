@extends('layouts.app')
@section('title')
    Show Issue Details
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
            <h1>Show Issue Details</h1>
            <!-- <a class="btn btn-outline-primary float-end"
               href="{{ route('issue.issuetype') }}">{{ __('messages.common.back') }}
           </a> -->
        </div>
        <div class="card">
            <div class="card-body">
                <form  method="post" action="{{ route('issue.storeissuetype') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Equipment:</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{$issues->equipmentsName}}" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="name" class="form-label">Created Date:</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{date('m/d/Y H:i:s', strtotime($issues->date))}}" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="name" class="form-label">Note:</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{$issues->note}}" readonly>
                    </div>
                    <!-- Add other form elements or buttons as needed -->
                    <!-- <button type="submit" class="btn btn-primary">Submit</button> -->
                </form>

            </div>
        </div>
    </div>
@endsection