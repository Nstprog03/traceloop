@extends('layouts.app')
@section('title')
    {{__('messages.equipment.add_equipment')}}
@endsection
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>{{ __('messages.equipment.add_equipment') }}</h1>
            <a class="btn btn-outline-primary float-end" href="{{ route('equipments.index') }}">{{ __('messages.common.back') }}</a>
        </div>

        <div class="col-12">
            @include('layouts.errors')
        </div>
        <div class="card">
            <div class="card-body">
                {{ Form::open(['route' => ['equipments.store'], 'method' => 'POST', 'files' => true,'id'=> 'createequipmentForm']) }}
                @csrf
                @include('equipments.fields')
                {{ Form::close() }}
            </div>
        </div>
    </div>
@endsection

@push('js-scripts')
    <script>
    </script>
@endpush
