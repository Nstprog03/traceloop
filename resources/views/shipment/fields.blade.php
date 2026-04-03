<style type="text/css">
    .error-field {
        border-color: #dc3545 !important;
        background-color: #f8d7da !important;
        color: #dc3545 !important;
    }

</style>
<div class="row">
    <div class="modal fade" id="matchModal" tabindex="-1" role="dialog" aria-labelledby="matchModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="matchModalLabel">MATCH Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th style="text-align: center;">Attribute</th>
                                <th style="text-align: center;">Value</th>
                            </tr>
                        </thead>
                        <tbody id="matchTableBody">
                            <!-- Data will be dynamically inserted here -->
                        </tbody>
                    </table>
                </div>
                <!-- <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div> -->
            </div>
        </div>
    </div>



                    @if(isset($shipment))
                    <input type="hidden" id="id" name="id" value="{{$shipment->id}}">
                    @endif

                    <div class="col-md-3 mb-5">
                        <label class="form-label required">{{ __('messages.shipment.shipment_type').':' }}</label>
                        {{ Form::select('shipment_type', $shipmentTypes ,!empty($shipment->shipment_type) ? $shipment->shipment_type : null, ['placeholder' => __('messages.shipment.shipment_type'),'class' => 'form-select io-select2', 'aria-label'=>"Select a Shipment Type",'data-control'=>'select2','required']) }}
                    </div>

                    <div class="col-md-3 mb-5">
                        <label class="form-label required">{{ __('messages.shipment.destination').':' }}</label>
                        {{ Form::select('destination', $destinations ,!empty($shipment->destination) ? $shipment->destination : null, ['placeholder' => __('messages.shipment.destination'),'class' => 'form-select io-select2', 'aria-label'=>"Select Destination",'data-control'=>'select2','required']) }}
                    </div>
                    <div class="col-md-3 mb-5">
                        {{ Form::label('tagret_ship_date',__('messages.shipment.tagret_ship_date').':' ,['class' => 'form-label required']) }}
                        {{ Form::date('tagret_ship_date',!empty($shipment->tagret_ship_date) ? $shipment->tagret_ship_date : null,['class' => 'form-control', 'required','id' => 'tagret_ship_date', 'placeholder' => __('messages.shipment.tagret_ship_date')]) }}
                    </div>
                    <div class="col-md-3 mb-5">
                        <label class="form-label required">{{ __('messages.shipment.carrier').':' }}</label>
                        {{ Form::select('carrier', $destinations ,!empty($shipment->carrier) ? $shipment->carrier : null, ['placeholder' => __('messages.shipment.carrier'),'class' => 'form-select io-select2', 'aria-label'=>"Select Destination",'data-control'=>'select2','required']) }}
                    </div>
                    <div class="col-md-3 mb-5">
                        {{ Form::label('bol_number',__('messages.shipment.bol_number').':' ,['class' => 'form-label']) }}
                        {{ Form::text('bol_number',!empty($shipment->bol_number) ? $shipment->bol_number : null,['class' => 'form-control','placeholder' => __('messages.shipment.bol_number')]) }}
                    </div>

                    <div class="mb-5 col-md-3">
                        <label class="form-label">Packed case</label>
                        @php $packed_case_ids = explode(',', $shipment->packed_case_ids); @endphp
                        <select wire:model.lazy="packed_case" name="packed_case[]" data-control="select2" data-select2-id="packedcase" class="form-control io-select2 border border-2 p-2" multiple id="packed_case" data-placeholder="Select cases">
                            @foreach($fetchpacked_case as $cases)
                                @php $select = ''; @endphp
                                @if(in_array($cases->id, $packed_case_ids))
                                    @php $select = 'selected'; @endphp
                                @endif
                                <option value="{{$cases->id}}" {{$select}}>{{$cases->ucn}}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        {{ Form::submit(__('messages.common.save'),['class' => 'btn btn-primary me-2']) }}
                        <a href="{{route('shipment.shipmentList')}}" type="reset"
                        class="btn btn-secondary">{{__('messages.common.discard')}}</a>
                    </div>
                    <div class="modal fade" id="apiResponseModal" tabindex="-1" aria-labelledby="apiResponseModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="apiResponseModalLabel">API Response</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <p id="apiResponseMessage"></p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                @push('js-scripts')
                <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_API_KEY') }}&callback=initAutocomplete&libraries=places" defer ></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.25/webcam.min.js"></script>

                <!-- <script>
                    $(document).ready(function () {
                        // Add an event listener to the confirmation input field
                        $('#ssn_passport_number_confirmation').on('input', function () {
                            // Get the values of both input fields
                            var originalValue = $('#ssn_passport_number').val();
                            var confirmationValue = $(this).val();

                            // Check if the values match
                            if (originalValue !== confirmationValue) {
                                // Display an error message
                                $('#confirmation-error').text('The document numbers do not match.');
                            } else {
                                // Clear the error message if the values match
                                $('#confirmation-error').text('');
                            }
                        });
                    });
                </script> -->

                <script type="text/javascript">

                    $('#matchModal .close').click(function () {
                        // Hide the modal when the close button inside matchModal is clicked
                        $('#matchModal').modal('hide');
                    });

                </script>
                <script type="text/javascript">
                        $('#tagret_ship_date').flatpickr({
                            // maxDate: new Date('1990-12-31'),
                            disableMobile: true,
                        })

                </script>
                @endpush
