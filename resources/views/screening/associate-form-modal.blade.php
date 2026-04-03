<div class="modal fade" id="associateFormModal" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4>{{__('messages.collection_events.associate_forms')}}</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            {{ Form::open(['id'=> 'associateForm']) }}
            @csrf
                <div class="modal-body">
                    <div class="col-md-12 mb-5">
                        <input type="hidden" id="collection_event_id" value="{{ !empty($medical->collection_event_id) ? $medical->collection_event_id : null }}">

                        <input type="hidden" id="collection_exception_id" value="{{ !empty($medical->collection_exception_id) ? $medical->collection_exception_id : null }}">

                        <input type="hidden" id="visitId" value="{{ !empty($visitId) ? $visitId : null }}">

                        <input type="hidden" id="users" value="{{ isset($nurseUser) ? $nurseUser->id : null }}">

                        {{ Form::label('super_soft_collection_exception_1','Super Soft Collection exception'.':', ['class' => 'form-label required']) }}
                        <select class="form-select" name="super_soft_collection_exception_1" id="super_soft_collection_exception_1" data-control="select2" disabled></select>
                    </div>  

                    <div class="col-md-12 mb-5">
                        {{ Form::label('forms',__('messages.forms').':', ['class' => 'form-label required']) }}
                        {{ Form::select('forms', $forms , null, ['id' => 'forms','class' => 'form-select','required', 'disabled']) }}
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    {{ Form::button(__('messages.common.save'),['class' => 'btn btn-primary m-0', 'id' => 'submit-btn']) }}
                    {{ Form::button(__('messages.common.cancel'),['class' => 'btn btn-secondary my-0 ms-5 me-0','id' => 'cancels-btn','data-bs-dismiss'=>'modal']) }}
                </div>
            {{ Form::close() }}
        </div>
    </div>
</div>