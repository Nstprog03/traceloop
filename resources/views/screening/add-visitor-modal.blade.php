<div class="modal fade" id="addStateModal" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h3>{{ __('messages.screening.add_visitor') }}</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>
            {{ Form::open(['id' => 'addVisitorfrom'])}}
            @csrf
            <div class="modal-body">
                <div>
                    {{ Form::label('countryState', __('messages.screening.visitors').':', ['class' => 'form-label required']) }}
                    <!-- {{ Form::select('donor_id', $user, null, ['id' => 'countryState', 'class' => 'form-select', 'required', 'placeholder' => __('messages.screening.visitors')]) }} -->

                    {{ Form::select('donor_id', $user, null, ['id' => 'countryState', 'class' => 'form-select', 'required', 'placeholder' => __('messages.screening.visitors')]) }}


                    <!-- <select name="donor_id[]" id="countryState" class="form-select" multiple required>
                        @foreach($user as $userId => $userName)
                            <option value="{{ $userId }}">{{ $userName }}</option>
                        @endforeach
                    </select> -->

                </div>
            </div>
            <div class="modal-footer pt-0">
                    {{ Form::submit(__('messages.common.add'),['class' => 'btn btn-primary m-0']) }}
                    {{ Form::button(__('messages.common.discard'),['class' => 'btn btn-secondary my-0 ms-5 me-0','data-bs-dismiss'=>'modal']) }}
            </div>
            {{ Form::close() }}
        </div>
    </div>
</div>
