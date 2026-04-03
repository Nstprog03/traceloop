@extends('layouts.app')
@section('title')
    {{__('messages.whitelist_ip.add_whitelist_ip')}}
@endsection
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>{{ __('messages.whitelist_ip.add_whitelist_ip') }}</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('whitelist-IP.index') }}">{{ __('messages.common.back') }}</a>
        </div>

        <div class="col-12">
            @include('layouts.errors')
        </div>
        <div class="card">
            <div class="card-body">
                {{ Form::open(['route' => ['whitelist-IP.store'], 'method' => 'POST', 'files' => false, 'id'=> 'creatWhitelistIPForm']) }}
                @csrf
                    @include('whitelistedIp.components.fields')
                {{ Form::close() }}
            </div>
        </div>
    </div>
@endsection
@push('css-style')
    <style>
    </style>
@endpush
@push('js-scripts')
    <script>
    </script>
@endpush
