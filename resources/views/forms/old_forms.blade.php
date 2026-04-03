@extends('layouts.app')
@section('title')
    {{__('messages.forms')}}
@endsection
@section('content')
    <div class="container-fluid">
        @include('flash::message')
        <div class="d-flex flex-column">
            <livewire:forms-table/>
        </div>
    </div>
@endsection
@push('js-scripts')
    <script>
        
        listenClick('.forms-delete-btn', function (event) {
            let questionRecordId = $(event.currentTarget).data('id')
            deleteItem(route('forms.destroy', questionRecordId), 'Form')
        })

        listenClick('.forms-statusbar', function (event) {
            let recordId = $(event.currentTarget).data('id')

            $.ajax({
                type: 'PUT',
                url: route('forms.status'),
                data: { id: recordId },
                success: function (result) {
                    displaySuccessMessage(result.message)
                },
            })
        })
        listenClick('.forms-qrcode-btn', function (event) {
            let recordId = $(event.currentTarget).data('id')

            $.ajax({
                type: 'POST',
                url: route('forms.qrcode'),
                data: { id: recordId },
                success: function (result) {
                    livewire.emit('refresh')
                    displaySuccessMessage(result.message)
                },
            })
        })

        listenClick('#regerateAll', function (event) {
            let recordId = $(event.currentTarget).data('id')

            $.ajax({
                type: 'POST',
                url: route('forms.qrcode'),
                data: { id: 'ALL' },
                success: function (result) {
                    livewire.emit('refresh')
                    displaySuccessMessage(result.message)
                },
            })
        })

    </script>
@endpush