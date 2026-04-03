<div class="row">
    <div class="col-lg-7">
        <div class="mb-5">
            {{ Form::label('question', __('messages.question.question').':', ['class' => 'form-label required']) }}
            {{ Form::text('question', isset($question) ? $question->question : null, ['class' => 'form-control', 'placeholder' => __('messages.question.question'), 'required']) }}
        </div>
    </div>

    <div class="col-lg-3">
        <div class="mb-5">
            {{ Form::label('category_id', __('messages.question.category_id').':', ['class' => 'form-label required']) }}
            {{ Form::select('category_id', $categories, isset($question) ? $question->category_id : null, ['class' => 'form-select io-select2','required','data-control'=>'select2','placeholder' => __('messages.question.category_id')]) }}
        </div>
    </div>

    <div class="col-lg-2">
        <div class="mb-5">
            {{ Form::label('sequence', __('messages.question_category.sequence').':', ['class' => 'form-label required']) }}
            {{ Form::number('sequence', isset($question_category) ? $question_category->sequence : $next_sequence, ['class' => 'form-control', 'placeholder' => __('messages.question_category.sequence'), 'required']) }}
        </div>
    </div>
    
    @include('questions.form-fields')

    <div class="d-flex">
    {{ Form::submit(__('messages.common.save'),['class' => 'btn btn-primary me-2']) }}
        <a href="{{ route('questions.index') }}" type="reset"
           class="btn btn-secondary">{{__('messages.common.discard')}}</a>
    </div>
</div>

@push('css-style')

@endpush
@push('js-scripts')
    <script src="{{ asset('js/clinic_admin_fields.js') }}"></script>
    <script>
        var formsOptions = {!! json_encode($forms ? $forms : []) !!};
    </script>
@endpush