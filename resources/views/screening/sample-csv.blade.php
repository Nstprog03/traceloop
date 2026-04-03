@extends('layouts.app')
@section('title')
    {{ __('messages.donor.add_sample_csv') }}
@endsection
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>{{ __('messages.upload_csv.add_csv') }}</h1>
            <a class="btn btn-primary float-end"
                href="{{ asset('sample/sample.csv') }}" download>{{ __('messages.common.download_sample_csv') }}</a>
            <a class="btn btn-outline-primary float-end"
                href="{{ route('queue.index') }}">{{ __('messages.common.back') }}</a>
        </div>

        <div class="col-12">
            @include('flash::message')
            @include('layouts.errors')
        </div>
        <div class="card">
            <div class="card-body">
                {{ Form::open(['route' => ['screening.upload-csv'], 'method' => 'POST', 'files' => true, 'id' => 'createStaffForm']) }}
                @csrf
                <div class="row">
                <div class="col-lg-6">
                        <div class="mb-5">
                            {{ Form::label('CSV upload', __('messages.donor.csv') . ':', ['class' => 'form-label required']) }}
                            {{ Form::file('file',['id' => 'csvupload', 'accept'=>'.csv', 'class' => 'form-control']) }}
                            <span class="invalid-feedback d-block" role="alert"> <strong> {{ __('messages.sample.upload_notes') }} </strong> </span>
                        </div>
                    </div>
                </div>
                <div class="d-flex">
                    {{ Form::submit(__('messages.common.upload_csv'),['class' => 'btn btn-primary me-2']) }}
                        <a href="{{ route('queue.index') }}" type="reset"
                           class="btn btn-secondary">{{__('messages.common.discard')}}</a>
                </div>
            </div>
            
            {{ Form::close() }}
        </div>
    </div>
@endsection
