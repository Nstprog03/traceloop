<div class="row">
    <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('name', __('messages.question_category.name').':', ['class' => 'form-label required']) }}
            {{ Form::text('name', isset($question_category) ? $question_category->name : null, ['class' => 'form-control', 'placeholder' => __('messages.question_category.name'), 'required']) }}
        </div>
    </div>

    <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('sequence', __('messages.question_category.sequence').':', ['class' => 'form-label required']) }}
            {{ Form::number('sequence', isset($question_category) ? $question_category->sequence : $next_sequence, ['class' => 'form-control', 'placeholder' => __('messages.question_category.sequence'), 'required']) }}
        </div>
    </div>


    <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('status', __('messages.common.status').':', ['class' => 'form-label required']) }}
            {{ Form::select('status', $status, isset($question_category) ? $question_category->status : null, ['class' => 'form-select io-select2','required','data-control'=>'select2','placeholder' => __('messages.common.status')]) }}
        </div>
    </div>      

    <div class="d-flex">
    {{ Form::submit(__('messages.common.save'),['class' => 'btn btn-primary me-2']) }}
        <a href="{{ route('question-categories.index') }}" type="reset"
           class="btn btn-secondary">{{__('messages.common.discard')}}</a>
    </div>
</div>
