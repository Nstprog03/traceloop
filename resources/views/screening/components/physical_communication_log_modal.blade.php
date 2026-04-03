<div class="modal fade" id="createCommunicationLogModal" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h3>{{__('messages.communication_log.create_communication_log')}}</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            {{ Form::open(['route' => 'physicalNote.store','id' => 'createCommunicationLogForm']) }}
            @csrf
                <div class="modal-body">
                    <input type="hidden" value="{{ ($screening_visitor && $screening_visitor->donor) ? $screening_visitor->donor->donorID : '' }}" name="donor_id" />
                    <input type="hidden" value="{{ $screening_visitor ? $screening_visitor->visitId : '' }}" name="visitId" />
                    <div class="col-md-12">
                        {{ Form::label('note_type', __('messages.communication_log.note_type').':', ['class' => 'form-label required']) }}
                        {{ Form::select('note_type', $physical_type_notes ? $physical_type_notes : [] , null, ['class' => 'form-select','id'=>'note_type_select', 'required', 'multiple'=>'false','data-control'=>'select2']) }}
                    </div>
                    <div class="col-md-12 mt-3">
                        {{ Form::label('note_description', __('messages.communication_log.note_description').':', ['class' => 'form-label required']) }}
                        {{ Form::textarea('note_description', null, ['class' => 'form-control', 'rows' => '4', 'id' => 'note_description', 'required', 'placeholder' => __('messages.communication_log.note_description')]) }}
                    </div>
                    <div class="col-md-12 mt-3">
                        {{ Form::label('note_action', __('messages.communication_log.note_action').':', ['class' => 'form-label']) }}
                        {{ Form::text('note_action', null, ['class' => 'form-control', 'id' => 'note_action', 'placeholder' => __('messages.communication_log.note_action')]) }}
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button type="submit"  class="btn btn-primary m-0" id="save-btn">{{ __('messages.common.save') }}</button>
                    <button type="button" class="btn btn-secondary my-0 ms-5 me-0" id="cancel-btn" data-bs-dismiss="modal">{{ __('messages.common.cancel') }}</button>
                </div>
            {{ Form::close() }}
        </div>
    </div>
</div>