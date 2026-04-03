@extends('layouts.app')
@section('title')
    {{ __('messages.donor_suitability_form.upload_suitability_form') }}
@endsection
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>{{ __('messages.donor_suitability_form.upload_suitability_form') }}</h1>
            <a class="btn btn-outline-primary float-end"
                href="{{ route('donor.list') }}">{{ __('messages.common.back') }}</a>
        </div>

        <div class="col-12">
            @include('flash::message')
            @include('layouts.errors')
        </div>
        <div class="card">
            <div class="card-body">
                {{ Form::open(['route' => ['screening.upload-donor-suitability-form'], 'method' => 'POST', 'files' => true, 'id' => 'uploadSuitabilityForm']) }}
                @csrf
                <div class="row">
                    <div class="col-lg-6">
                        <div class="mb-5">
                            <input type="hidden" value="{{ $visitId }}" name="visitId" id="visitId">
                            {{ Form::label('upload_suitability_form', __('messages.common.upload') . ':', ['class' => 'form-label required']) }}
                            {{ Form::file('file',['id' => 'donor_suitability_upload', 'accept'=>'image/*', 'class' => 'form-control']) }}
                            <span class="invalid-feedback d-block" role="alert"> <strong> {{ __('messages.associate_forms.upload_notes') }} </strong> </span>
                        </div>
                    </div>
                </div>
                <div class="d-flex">
                    {{ Form::submit(__('messages.common.save'),['class' => 'btn btn-primary me-2']) }}
                    <a href="{{ route('donor.list') }}" type="reset" class="btn btn-secondary">{{__('messages.common.discard')}}</a>
                </div>
            </div>
            {{ Form::close() }}
        </div>
    </div>
@endsection
