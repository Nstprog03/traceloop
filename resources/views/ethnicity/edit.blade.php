@extends('layouts.app')
@section('title')
    {{__('messages.ethnicity.edit_ethnicity')}}
@endsection
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>@yield('title')</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('ethnicity.index') }}">{{ __('messages.common.back') }}</a>
        </div>

        <div class="col-12">
            @include('layouts.errors')
        </div>
        <div class="card">
            <div class="card-body">
                {{ Form::model($ethnicity, ['route' => ['ethnicity.update', $ethnicity->id], 'method' => 'PUT', 'files' => true]) }}
                    @include('ethnicity.fields')
                    {{ Form::close() }}
            </div>
        </div>
        @include('ethnicity.create-modal')
    </div>
@endsection
