@extends('layouts.app')
@section('title')
    {{__('messages.equipment.edit_equipment')}}
@endsection

@section('content')
    <style>
        table{
            width: 100%;
        }
    </style>
    <div class="container-fluid">
        <div id="app"
             data-action="edit"
             data-id="{!! $form->id !!}"
             data-get-route="{!! route('forms.api_edit', $form->id) !!}"
             data-update-route="{!! route('forms.api_update', $form->id) !!}"
        >
            <create></create>
        </div>
    </div>
<!-- {{--    <div class="container-fluid">--}}
{{--        <div class="d-flex justify-content-between align-items-end mb-5">--}}
{{--            <h1>@yield('title')</h1>--}}
{{--            <a class="btn btn-outline-primary float-end"--}}
{{--               href="{{ route('forms.index') }}">{{ __('messages.common.back') }}</a>--}}
{{--        </div>--}}

{{--        <div class="col-12">--}}
{{--            @include('layouts.errors')--}}
{{--        </div>--}}
{{--        <div class="card">--}}
{{--            <div class="card-body">--}}
{{--                {{ Form::open(['route' => ['forms.update', $form->id], 'method' => 'put','files' => 'true','id' => 'editequipmentForm']) }}--}}
{{--                {{ Form::hidden('is_edit', true,['id' => 'equipmentIsEdit']) }}--}}
{{--                    @include('forms.fields')--}}
{{--                {{ Form::close() }}--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}} -->
@endsection

@push('js-scripts')
    <script src="{{ asset('js/app.js') }}" type="text/javascript"></script>
@endpush

