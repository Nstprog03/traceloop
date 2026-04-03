@extends('layouts.app')
@section('title')
    {{__('messages.question_category.add_question_category')}}
@endsection
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>{{ __('messages.question_category.add_question_category') }}</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('question-categories.index') }}">{{ __('messages.common.back') }}</a>
        </div>

        <div class="col-12">
            @include('layouts.errors')
        </div>
        <div class="card">
            <div class="card-body">
                {{ Form::open(['route' => ['question-categories.store'], 'method' => 'POST', 'files' => true,'id'=> 'createquestion_categoryForm']) }}
                @csrf
                @include('question-categories.fields')
                {{ Form::close() }}
            </div>
        </div>
    </div>
@endsection
