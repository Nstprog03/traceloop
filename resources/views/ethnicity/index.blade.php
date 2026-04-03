@extends('layouts.app')
@section('title')
    {{__('messages.ethnicities')}}
@endsection
@section('content')
    <div class="container-fluid">
        @include('flash::message')
        <div class="d-flex flex-column">
            <livewire:ethnicity-table/>
            {{ Form::hidden('is_edit', \App\Models\Ethnicity::ALL,['id' => 'allServices']) }}
        </div>
    </div>
   
@endsection
@push('js-scripts')
    <script>
        var isEventHandling = false;

        listenClick('.ethnicity-delete-btn', function (event) {
            let questionRecordId = $(event.currentTarget).data('id')
            deleteItem(route('ethnicity.destroy', questionRecordId), Lang.get('messages.ethnicity.ethnicity'))
        })

        listenClick('.ethnicity-statusbar', function (event) {
            if (isEventHandling) {
                return; // Ignore the event if it's already being handled
            }
            isEventHandling = true;
            let recordId = $(event.currentTarget).data('id');
            $.ajax({
                type: 'PUT',
                url: route('ethnicity.status'),
                data: { id: recordId },
                success: function (result) {
                    displaySuccessMessage(result.message)
                },
                complete: function () {
                    isEventHandling = false;
                }
            })
        })

    </script>
@endpush