@extends('layouts.app')
@section('title')
    {{__('messages.questions')}}
@endsection
@section('content')
    <div class="container-fluid">
        @include('flash::message')
        <div class="d-flex flex-column">
            <livewire:question-table/>
        </div>
    </div>
@endsection
@push('js-scripts')
    <script>
        listenClick('.question-delete-btn', function (event) {
            let questionRecordId = $(event.currentTarget).data('id')
            deleteItem(route('questions.destroy', questionRecordId), Lang.get('messages.question.question'))
        })

    </script>
@endpush