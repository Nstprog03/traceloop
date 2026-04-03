@extends('layouts.app')
@section('title')
    {{__('messages.question_categories')}}
@endsection
@section('content')
    <div class="container-fluid">
        @include('flash::message')
        <div class="d-flex flex-column">
            <livewire:question-category-table/>
        </div>
    </div>
@endsection
@push('js-scripts')
    <script>
        listenClick('.question_category-delete-btn', function (event) {
            let question_categoryRecordId = $(event.currentTarget).data('id')
            deleteItem(route('question-categories.destroy', question_categoryRecordId), Lang.get('messages.question_category.question_category'))
        })

    </script>
@endpush