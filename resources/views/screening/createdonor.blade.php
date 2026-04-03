@extends('layouts.app')
@section('title')
    {{ __('messages.donor.add') }}
@endsection
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>Create Donor</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('donor.index') }}">{{ __('messages.common.back') }}</a>
        </div>

        <div class="col-12">
            @include('layouts.errors')
        </div>
        <div class="card">
            <div class="card-body">
                {{ Form::open(['route' => 'donor.store','files' => 'true','id' => 'createPatientForm']) }}
                @csrf
                {{ Form::hidden('is_edit', false,['id' => 'patientIsEdit']) }}
                {{ Form::hidden('backgroundImg',asset('web/media/avatars/male.png'),['id' => 'patientBackgroundImg']) }}
                @include('donor.fields')
               

                {{ Form::close() }}
                @include('donor.sanp')
            </div>
        </div>
    </div>
@endsection

