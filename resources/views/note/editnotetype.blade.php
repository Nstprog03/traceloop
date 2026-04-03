@extends('layouts.app')
@section('title')
    Edit Note Type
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
            <h1>Edit Note Type</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('note.notetype') }}">{{ __('messages.common.back') }}
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <form  method="post" action="{{ route('note.updatenotetype') }}">
                @csrf
                    <div class="row">
                        <div class="mb-3  col-md-6">
                            <label for="name" class="form-label">Name:</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{$notetype->name}}" placeholder="Enter note type name here">
                        </div>

                        <div class="mb-3 col-md-6">
                            <label for="deferralCodeId" class="form-label">Deferral Code:</label>
                            <select class="form-control" id="deferralCodeId" name="deferralCodeId" placeholder="Deferral Code">
                                <option value="">Select Deferral Code</option>
                                @foreach($codes as $code)
                                    <option value="{{ $code->id }}" @if($code->id == $notetype->deferral_code_matrix_id) selected @endif>{{ $code->deferral_code_name }}</option>
                                @endforeach             
                            </select>
                        </div>

                        <input type="hidden" name="id" value="{{ $notetype->id }}">
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>

            </div>
        </div>
    </div>
@endsection