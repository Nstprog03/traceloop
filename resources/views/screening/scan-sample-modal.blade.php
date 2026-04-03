<div class="modal fade" id="scanSampleModal" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h3>{{ __('messages.sample.add_sample') }}</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            {{ Form::open(['id'=> 'addScanSampleform']) }}
            @csrf
            <div class="modal-body">
                <div>
                    {{ Form::label('ucn', __('messages.sample.ucn').':', ['class' => 'form-label required']) }}
                    {{ Form::text('ucn', null, ['class' => 'form-control', 'id' => 'ucn', 'placeholder' => __('messages.sample.ucn') , 'required']) }}
                </div>

                <!-- <div class="mt-2">
                    {{ Form::label('type', __('messages.sample.type').':', ['class' => 'form-label required']) }}
                    {{ Form::select('type', $sampleTypes , null, ['id' => 'type','class' => 'form-select','required','data-control'=>"select2", 'placeholder' => __('messages.sample.type')]) }}
                </div> -->
            </div>
            <div class="modal-footer pt-0">
                    {{ Form::submit(__('messages.screening.scan_sample'),['class' => 'btn btn-primary m-0']) }}
                    {{ Form::button(__('messages.common.discard'),['class' => 'btn btn-secondary my-0 ms-5 me-0','data-bs-dismiss'=>'modal']) }}
            </div>
            {{ Form::close() }}
        </div>
    </div>
</div>
