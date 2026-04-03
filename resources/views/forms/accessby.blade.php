@extends('layouts.app')
@section('title')
    Form Access By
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
            <h1>Form Access By</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('forms.index') }}">{{ __('messages.common.back') }}
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <form method="post" action="{{ route('forms.accessbyupdate') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Select Roles:</label>
                        @php
                            $sortedRoles = $roles->sortBy('name');
                        @endphp
                        @foreach($sortedRoles as $role)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="role_{{ $role->id }}" name="roles[]" value="{{ $role->id }}" 
                                    @if(in_array($role->id, explode(',', $formData->accessBy))) checked @endif>
                                <label class="form-check-label" for="role_{{ $role->id }}">{{ strtoupper($role->name) }}</label>
                            </div>
                        @endforeach
                    </div>

                    <!-- Add other form elements or buttons as needed -->
                    <input type="hidden" name="formId" id="formId" value="{{$id}}">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>

            </div>
        </div>
    </div>
@endsection

