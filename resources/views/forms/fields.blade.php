<div class="row">
    <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('form_name', __('messages.form.name').':', ['class' => 'form-label required']) }}
            {{ Form::text('form_name', isset($form) ? $form->form_name : null, ['class' => 'form-control', 'placeholder' => __('messages.form.name'), 'required']) }}
        </div>
    </div>

    <div class="col-lg-3">
        <div class="mb-5">
            {{ Form::label('form_id', __('messages.form.id').':', ['class' => 'form-label required']) }}
            {{ Form::text('form_id', isset($form) ? $form->form_id : null, ['class' => 'form-control', 'placeholder' => __('messages.form.id'), 'required']) }}
        </div>
    </div>
    
    <div class="col-lg-3">
        <div class="mb-5">
            {{ Form::label('form_id', __('messages.form.form_type').':', ['class' => 'form-label required']) }}
            {{ Form::select('type', ['1'=>'Normal','2'=>'Submission'] ,!empty($donor->type) ? $donor->type : null, ['class' => 'form-select io-select2', 'aria-label'=>"Select a Form Type",'data-control'=>'select2']) }}
        </div>
    </div>


    <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('form_data', __('messages.form.data').':', ['class' => 'form-label required']) }}
            {{ Form::textarea('form_data', isset($form) ? $form->form_data : null, ['class' => 'form-control','id'=>'form_data', 'placeholder' => __('messages.form.data'), 'required','onkeyup'=>"preview();",'style'=>"overflow: scroll;max-height: 250px;"]) }}
        </div>
    </div>  

    <div class="col-lg-6">
        <div class="mb-5">
            {{ Form::label('form_data', 'Form Preview', ['class' => 'form-label required','id'=>'basic-example']) }}
            <div id="preview_div">

            </div>
        </div>
    </div>   


    <div class="d-flex">
    {{ Form::submit(__('messages.common.save'),['class' => 'btn btn-primary me-2']) }}
        <a href="{{ route('forms.index') }}" type="reset"
           class="btn btn-secondary">{{__('messages.common.discard')}}</a>
    </div>
</div>

@push('css-style')

@endpush
@push('js-scripts')
    <script src="{{ asset('js/clinic_admin_fields.js') }}"></script>
    <script>
        function preview()
        {
            $("#preview_div").html($("#form_data").val());
        }
        preview();
    </script>
@endpush