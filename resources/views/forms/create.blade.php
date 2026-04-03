@extends('layouts.app')
@section('title')
    {{__('messages.form.add_forms')}}
@endsection
@section('content')
    <style>
        table{
            width: 100%;
        }
    </style>
    <div class="container-fluid">
        <!-- <h1>asdla</h1> -->
        <div id="app">
            <create></create>
        </div>
    </div>
<!-- {{--    <div class="container-fluid">--}}
{{--        <div class="d-flex justify-content-between align-items-end mb-5">--}}
{{--            <h1>{{ __('messages.form.add_forms') }}</h1>--}}
{{--            <a class="btn btn-outline-primary float-end"--}}
{{--               href="{{ route('forms.index') }}">{{ __('messages.common.back') }}</a>--}}
{{--        </div>--}}

{{--        <div class="col-12">--}}
{{--            @include('layouts.errors')--}}
{{--        </div>--}}
{{--        <div class="card">--}}
{{--            <div class="card-body">--}}
{{--                {{ Form::open(['route' => ['forms.store'], 'method' => 'POST', 'files' => true,'id'=> 'createequipmentForm','enctype'=>"multipart/form-data"]) }}--}}
{{--                @include('forms.fields')--}}
{{--                {{ Form::close() }}--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}} -->
@endsection

@push('js-scripts')
    <script src="{{ asset('js/app.js') }}" type="text/javascript"></script>
@endpush