@extends('layouts.app')
@section('title')
    Add Communication
@endsection
@push('css-style')
@endpush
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
            <h1>Add Communication</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('nurse.comm.view',['commId' => $commId]) }}">{{ __('messages.common.back') }}
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <form  method="post" action="{{ route('nurse.commlog.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="description" class="form-label">Description:</label>
                        <input type="text" class="form-control" id="description" name="description" placeholder="Enter description here">
                    </div>
                    <input type="hidden" name="commId" id="commId" value="{{$commId}}">
                    
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>

            </div>
        </div>
    </div>
@endsection
@push('js-scripts')
@endpush