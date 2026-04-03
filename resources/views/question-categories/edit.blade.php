@extends('layouts.app')
@section('title')
    {{__('messages.question_category.edit_question_category')}}
@endsection
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>@yield('title')</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('question-categories.index') }}">{{ __('messages.common.back') }}</a>
        </div>

        <div class="col-12">
            @include('layouts.errors')
        </div>
        <div class="card">
            <div class="card-body">
                {{ Form::open(['route' => ['question-categories.update', $question_category->id], 'method' => 'put','files' => 'true','id' => 'editquestion_categoryForm']) }}
                @csrf
                {{ Form::hidden('is_edit', true,['id' => 'question_categoryIsEdit']) }}
                    @include('question-categories.fields')
                {{ Form::close() }}
            </div>
        </div>
    </div>
@endsection
