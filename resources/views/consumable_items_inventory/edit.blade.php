@extends('layouts.app')
@section('title')
    {{__('messages.consumable_items.edit_consumable_items')}}
@endsection
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>{{ __('messages.consumable_items.edit_consumable_items') }}</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('consumable-items-inventory.index') }}">{{ __('messages.common.back') }}</a>
        </div>

        <div class="col-12">
            @include('layouts.errors')
        </div>
        <div class="card">
            <div class="card-body">
                {{ Form::open(['route' => ['consumable-items-inventory.update', $consumableItems->id], 'method' => 'PUT', 'files' => true,'id'=> 'editConsumableItemsForm']) }}
                @csrf
                {{ Form::hidden('is_edit', true,['id' => 'consumableItemsIsEdit']) }}
                    @include('consumable_items_inventory.components.fields')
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
