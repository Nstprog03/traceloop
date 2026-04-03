<div class="modal fade" id="openSlotsPopup" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Update Booking Slots Limit</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>
            {{ Form::open(['id' => 'updateSlostsLimit']) }}
            @csrf
            <div class="modal-body">
                <div class="mb-5">
                    {{ Form::label('name', 'Booking Slots Limit', ['class' => 'required form-label']) }}
                    {{ Form::number('value', null, ['class' => 'form-control', 'placeholder' =>  'Enter slots per minute limit eg: 4 or 5','required', 'id' => 'booking_slots_value']) }}
                </div>
            </div>
            <div class="modal-footer pt-0">
                {{ Form::submit(__('messages.common.save'),['class' => 'btn btn-primary m-0']) }}
                {{ Form::button(__('messages.common.discard'),['class' => 'btn btn-secondary my-0 ms-5 me-0','data-bs-dismiss'=>'modal']) }}
            </div>
            {{ Form::close() }}
        </div>
    </div>
</div>
