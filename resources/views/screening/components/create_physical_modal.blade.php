<div class="modal fade" id="pyhysicalModal" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h4>{{__('messages.screening.physical_screening')}}</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            {{ Form::open(['id'=> 'pyhysicalForm']) }}
            @csrf
                <div class="modal-body">
                    <div>
                        <h3>Is inspector or chaperone present?</h3>
                        <input type="hidden" name="" id="visitId" value="{{ $visitId }}">
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    {{ Form::button(__('messages.screening.yes'),['class' => 'btn btn-primary m-0', 'id' => 'confirm-btn', 'onclick' => 'sendUpdateValue(true)']) }}
                    {{ Form::button(__('messages.screening.no'),['class' => 'btn btn-secondary my-0 ms-5 me-0','id' => 'cancel-btn', 'onclick' => 'sendUpdateValue(false)']) }}
                </div>
            {{ Form::close() }}
        </div>
    </div>
</div>