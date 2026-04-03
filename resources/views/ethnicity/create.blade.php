@extends('layouts.app')
@section('title')
    {{__('messages.ethnicity.add_ethnicity')}}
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
                {{ Form::open(['route' => 'ethnicity.store', 'files' => true]) }}
                @csrf
                    @include('ethnicity.fields')
                    {{ Form::close() }}
            </div>
        </div>
    </div>
    @include('ethnicity.create-modal')
@endsection
