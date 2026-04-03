@extends('layouts.app')
@section('title')
    {{__('messages.language.add_language')}}
@endsection
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>{{ __('messages.language.add_language') }}</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('language.index') }}">{{ __('messages.common.back') }}</a>
        </div>

        <div class="col-12">
            @include('layouts.errors')
        </div>
        <div class="card">
            <div class="card-body">
                {{ Form::open(['route' => ['language.store'], 'method' => 'POST', 'files' => true,'id'=> 'createadd_languageForm']) }}
                @csrf
                @include('language.fields')
                {{ Form::close() }}
            </div>
        </div>
    </div>
@endsection
