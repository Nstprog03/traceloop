<div class="row">
    <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('name', __('messages.language.name').':', ['class' => 'form-label required']) }}
            {{ Form::text('name', isset($language) ? $language->name : null, ['class' => 'form-control', 'placeholder' => __('messages.language.name'), 'required']) }}
        </div>
    </div>


    <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('status', __('messages.common.status').':', ['class' => 'form-label required']) }}
            {{ Form::select('status', $status, isset($language) ? $language->status : null, ['class' => 'form-select io-select2','required','data-control'=>'select2','placeholder' => __('messages.common.status')]) }}
        </div>
    </div>      



    <div class="d-flex">
    {{ Form::submit(__('messages.common.save'),['class' => 'btn btn-primary me-2']) }}
        <a href="{{ route('language.index') }}" type="reset"
           class="btn btn-secondary">{{__('messages.common.discard')}}</a>
    </div>
</div>
