@extends('layouts.app')
@section('title')
    {{__('messages.question_categories')}}
@endsection
@section('content')
    <div class="container-fluid">
        @include('flash::message')
        <div class="d-flex flex-column">
            <livewire:language-table/>
        </div>
    </div>
@endsection
@push('js-scripts')
    <script>
         listenClick('.language-statusbar', function (event) {
            let recordId = $(event.currentTarget).data('id')

            $.ajax({
                type: 'PUT',
                url: route('language.status'),
                data: { id: recordId },
                success: function (result) {
                    displaySuccessMessage(result.message)
                },
            })
        })
        listenClick('.language-delete-btn', function (event) {
            let question_categoryRecordId = $(event.currentTarget).data('id')
            deleteItem(route('language.destroy', question_categoryRecordId), Lang.get('messages.language.language'))
        })

    </script>
@endpush