<div class="modal fade" id="adddummydonorModal" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Add Dummy Donor</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>
            {{ Form::open(['id' => 'addDummyDonorfrom'])}}
            @csrf
            <div class="modal-body">
                <div>
                    <?php $donors = App\Models\Donor::select('donors.*')
                    ->join('screening_visitors', 'screening_visitors.donor_id', '=', 'donors.id')
                    ->join('queue_statuses', 'queue_statuses.visitId', '=', 'screening_visitors.visitId')
                    ->where('queue_statuses.status', '=', 15)
                    ->where('screening_visitors.visitor_active_status', '!=', 1)
                    ->where('deferral_permanent', 0)->latest()->get(); ?>
                    <select class="select2 mb-5" name="donor">
                        <option value="">Select existing donor</option>
                        @foreach ($donors as $donor)
                            <option value="{{$donor->id}}">{{$donor->first_name.' '. $donor->last_name}}</option>
                        @endforeach
                    </select>
                    {{ Form::label('countryState', __('Select Stage').':', ['class' => 'form-label required mt-5']) }}
                    <!-- {{ Form::select('donor_id', $user, null, ['id' => 'countryState', 'class' => 'form-select', 'required', 'placeholder' => __('messages.screening.visitors')]) }} -->
                    <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="stage[]" value="Kisok" id="kisok">
                        <label class="form-check-label" for="kisok">
                            Kiosk
                        </label>
                    </div>
                    <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="stage[]" value="Medical" id="medical">
                        <label class="form-check-label" for="medical">
                            Medical
                        </label>
                    </div>
                    <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="stage[]" value="Physical" id="physical">
                        <label class="form-check-label" for="physical">
                            Physical
                        </label>
                    </div>
                    <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="stage[]" value="Phlebotomy" id="phlebotomy">
                        <label class="form-check-label" for="phlebotomy">
                            Phlebotomy
                        </label>
                    </div>
                    <!-- <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="stage[]" value="add_test_data" id="add_test_data">
                        <label class="form-check-label" for="add_test_data">
                            Add Test Data
                        </label>
                    </div>
                    <div class="test_data_div" style="display: none;">
                    <?php $donor_test_parameter = App\Models\Donortestparameter::select('*')->orderBy('id','desc')->get(); ?>
                        @foreach($donor_test_parameter as $test)
                            @php
                                $testType = $test->parameter_name;
                            @endphp
                                <div class="col-md-12">
                                    <label class="form-label" for="{{ $testType }}">
                                        {{ $testType }}
                                    </label>
                                    <input class="form-control" type="input" name="{{ $testType }}" id="{{ $testType }}">
                                </div>
                        @endforeach
                    </div> -->
                    <strong>Note: Please check the stages which should be completed for dummy donor.</strong>

                    <!-- <select name="donor_id[]" id="countryState" class="form-select" multiple required>
                        @foreach($user as $userId => $userName)
                            <option value="{{ $userId }}">{{ $userName }}</option>
                        @endforeach
                    </select> -->

                </div>
            </div>
            <div class="modal-footer pt-0">
                    {{ Form::submit(__('Add Donor'),['class' => 'btn btn-primary m-0']) }}
                    {{ Form::button(__('messages.common.discard'),['class' => 'btn btn-secondary my-0 ms-5 me-0','data-bs-dismiss'=>'modal']) }}
            </div>
            {{ Form::close() }}
        </div>
    </div>
</div>
