<div class="modal fade" id="showCommunicationLogsModal" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h3>{{__('messages.communication_log.show_communication_log')}}</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            {{ Form::open(['route' => ['physicalNote.updatePhysicalStatus'], 'method' => 'POST', 'files' => false,'id'=> 'showPhysicalNotesForm']) }}
            @csrf
            <div class="modal-body">
                <table class="table  table-striped">
                    <tbody>
                        <tr>
                            <th scope="row" width="30%">{{__('messages.communication_log.note_description')}}</th>
                            <td id="note_description"></td>
                        </tr>
                        <tr>
                            <th scope="row" width="30%">{{__('messages.communication_log.note_action')}}</th>
                            <td id="note_action"></td>
                        </tr>
                    </tbody>
                </table>
                <input type="hidden" name="physical_note_id" id="physical_note_id" class="form-control">
                <div class="mb-5">
                    {{ Form::label('physical_notes', __('messages.scheduleActivities.notes').':', ['class' => 'form-label']) }}
                    {{ Form::textarea('physical_notes', null, ['class' => 'form-control', 'id' => 'physical_notes', 'rows' => '2', 'placeholder' =>  __('messages.scheduleActivities.notes')]) }}
                </div>
            </div>
            <div class="modal-footer pt-0">
                {{ Form::button(__('messages.common.approve'),['class' => 'btn btn-success m-0', 'id' => 'approve-btn', 'data-approve' => '1']) }}
                {{ Form::button(__('messages.common.reject'),['class' => 'btn btn-danger my-0 ms-5 me-0', 'data-approve' => '0', 'id' => 'reject-btn']) }}
            </div>
            {{ Form::close() }}
        </div>
    </div>
</div>