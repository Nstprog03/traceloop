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



    @if(isset($donor))
        <input type="hidden" id="donorID" name="donorID" value="{{$donor->donorID}}">
        
        @if($donor->deferral_permanent != '1' && $nddr_cdcs_violationData !== null && $nddr_cdcs_violationData->is_NDDR == 1)
            <div class="col-md-12 mt-5">
                <div class="alert-warning" style="padding: 0.75rem 0.938rem; margin-bottom: 22px; border-radius: 25px;">
                    The donor SSN has been found in NDDR Registry. Would you like to mark it as permanent deferral?
                    {{ Form::button('Agree', ['class' => 'btn btn-danger', 'id' => 'agreeNDDR']) }}
                    {{ Form::button('Deny', ['class' => 'btn btn-secondary', 'id' => 'denyNDDR']) }}
                </div>
            </div>
        @endif

        @if($donor->deferral_temporary != '1' && $nddr_cdcs_violationData !== null && $nddr_cdcs_violationData->is_CDCS == 1)
            <div class="col-md-12 mt-5">
                <div class="alert-warning" style="padding: 0.75rem 0.938rem; margin-bottom: 22px; border-radius: 25px;">
                    The donor SSN has been found in CDCS Registry. Would you like to mark it as a deferral for a week?
                    {{ Form::button('Agree', ['class' => 'btn btn-danger', 'id' => 'agreeCDCS']) }}
                    {{ Form::button('Deny', ['class' => 'btn btn-secondary', 'id' => 'denyCDCS']) }}
                </div>
            </div>
        @endif
    @endif
    <!--<div class="col-md-2 mb-5">
        <label class="form-label">{{ __('messages.donor.salution').':' }}</label>
        {{ Form::select('salution', $getSaluation ,!empty($donor->salution) ? $donor->salution : null, ['placeholder' => __('messages.donor.salution'),'class' => 'form-select io-select2', 'aria-label'=>"Select a Salution",'data-control'=>'select2']) }}
    </div> -->
    <div class="col-md-2 mb-5">
        {{ Form::label('first_name',__('messages.donor.first_name').':' ,['class' => 'form-label required']) }}
        {{ Form::text('first_name',!empty($donor->first_name) ? $donor->first_name : null,['class' => 'form-control','placeholder' => __('messages.donor.first_name'),'required']) }}
    </div>
    <div class="col-md-2 mb-5">
        {{ Form::label('middle_name',__('messages.donor.middle_name').':' ,['class' => 'form-label']) }}
        {{ Form::text('middle_name',!empty($donor->middle_name) ? $donor->middle_name : null,['class' => 'form-control','placeholder' => __('messages.donor.last_name')]) }}
    </div>
    <div class="col-md-2 mb-5">
        {{ Form::label('last_name',__('messages.donor.last_name').':' ,['class' => 'form-label required']) }}
        {{ Form::text('last_name',!empty($donor->last_name) ? $donor->last_name : null,['class' => 'form-control','placeholder' => __('messages.donor.last_name'),'required']) }}
    </div>
    <div class="col-md-2 mb-5">
        @php
        if(!empty($donor->email)){
            $email = $donor->email;
        }
        else{
            $email = isset($_GET['email']) ? $_GET['email'] : '';
        }
        @endphp
        {{ Form::label('email',__('messages.donor.email').':' ,['class' => 'form-label required']) }}
        {{ Form::email('email',$email,['class' => 'form-control','placeholder' => __('messages.donor.email'),'required']) }}
    </div>
    <div class="col-md-2 mb-5">
        @php
        if(!empty($donor->phone)){
            $phone = $donor->phone;
        }
        else{
            $phone = isset($_GET['phone_number']) ? $_GET['phone_number'] : '';
        }
        @endphp
        {{ Form::label('phone',__('messages.donor.phone').':' ,['class' => 'form-label required']) }}
        {{ Form::text('phone',$phone,['class' => 'form-control','placeholder' => __('messages.donor.phone'),'required']) }}
    </div>
    <div class="col-md-2 mb-5">
        {{ Form::label('gender', __('messages.staff.gender').':', ['class' => 'form-label required']) }}
        <span class="is-valid">
            <div class="mt-2">
                <!-- <input class="form-check-input" type="radio" name="gender" value="1" checked
                        {{ !empty($donor->gender) && $donor->gender === 1 ? 'checked' : '' }} >
                <label class="form-label">{{ __('messages.staff.male') }}</label>&nbsp;&nbsp;
                <input class="form-check-input" type="radio" name="gender" value="2"
                        {{ !empty($donor->gender) && $donor->gender === 2 ? 'checked' : '' }} >
                <label class="form-label">{{ __('messages.staff.female') }}</label> -->
                <input class="form-check-input" type="radio" name="gender" value="1" checked
                        {{ !empty($donor->gender) && $donor->gender == '1' ? 'checked' : '' }} >
                <label class="form-label">{{ __('messages.staff.male') }}</label>&nbsp;&nbsp;
                <input class="form-check-input" type="radio" name="gender" value="2"
                        {{ !empty($donor->gender) && $donor->gender == '2' ? 'checked' : '' }} >
                <label class="form-label">{{ __('messages.staff.female') }}</label>

            </div>
        </span>
    </div>
    <div class="col-md-2 mb-5">
        {{ Form::label('dob',__('messages.donor.dob').':' ,['class' => 'form-label required']) }}
        {{ Form::date('date_of_birth', !empty($donor->date_of_birth) ? \Carbon\Carbon::parse($donor->date_of_birth)->format('Y-m-d') : '', ['class' => 'form-control', 'required', 'id' => 'doctor-dob', 'placeholder' => __('messages.donor.dob')]) }}
    </div>
    <!-- <div class="col-md-2 mb-5">
        {{ Form::label('address',__('messages.donor.address').':' ,['class' => 'form-label required']) }}
        {{ Form::text('address',!empty($donor->address) ? $donor->address : null,['class' => 'form-control','placeholder' => __('messages.donor.address'),'required']) }}
    </div> -->

    <div class="col-md-2 mb-5">
        {{ Form::label('address1',__('messages.donor.address1').':' ,['class' => 'form-label']) }}
        {{ Form::text('address1',!empty($donor->address1) ? $donor->address1 : null,['class' => 'form-control','placeholder' => __('messages.donor.address1'),'id'=>'address1']) }}
    </div>

    <!-- <div class="col-md-2 mb-5">
        {{ Form::label('street_no', __('Street Number').':', ['class' => 'form-label required']) }}
        {{ Form::number('street_no', !empty($donor->street_no) ? $donor->street_no : null, ['class' => 'form-control', 'placeholder' => __('Street Number'), 'required', 'id' => 'street_no']) }}
    </div>


    <div class="col-md-2 mb-5">
        {{ Form::label('street_name', __('Street Name').':', ['class' => 'form-label required']) }}
        {{ Form::text('street_name', !empty($donor->street_name) ? $donor->street_name : null, ['class' => 'form-control', 'placeholder' => __('Street Name'), 'required', 'id' => 'street_name']) }}
    </div> -->

    <div class="col-md-2 mb-5">
        {{ Form::label('street_no', __('Street Number').':', ['class' => 'form-label required']) }}
        {{ Form::number('street_no', !empty($donor->street_no) ? $donor->street_no : null, ['class' => 'form-control', 'placeholder' => __('Street Number'), 'required', 'id' => 'street_no']) }}
        <span id="street-error" style="color: red;"></span>
    </div>

    <div class="col-md-2 mb-5">
        {{ Form::label('street_name', __('Street Name').':', ['class' => 'form-label required']) }}
        {{ Form::text('street_name', !empty($donor->street_name) ? $donor->street_name : null, ['class' => 'form-control', 'placeholder' => __('Street Name'), 'required', 'id' => 'street_name']) }}
        <span id="street-name-error" style="color: red;"></span>
    </div>


    <div class="col-md-2 mb-5">
        {{ Form::label('city',__('messages.donor.city').':' ,['class' => 'form-label required']) }}
        {{ Form::text('city',!empty($donor->city) ? $donor->city : null,['class' => 'form-control','placeholder' => __('messages.donor.city'),'required', 'id' => 'city']) }}
    </div>

    <div class="col-md-2 mb-5">
        {{ Form::label('state',__('messages.donor.state').':' ,['class' => 'form-label required']) }}
        {{ Form::text('state',!empty($donor->state) ? $donor->state : null,['class' => 'form-control','id'=>'state','placeholder' => __('messages.donor.state'),'required']) }}
    </div>

    <div class="col-md-2 mb-5">
        {{ Form::label('country',__('messages.donor.country').':' ,['class' => 'form-label required']) }}
        {{ Form::text('country',!empty($donor->country) ? $donor->country : null,['class' => 'form-control','id'=>'country','placeholder' => __('messages.donor.country'),'required']) }}
    </div>

    <!-- <div class="col-md-2 mb-5">
        {{ Form::label('zip',__('messages.donor.zip').':' ,['class' => 'form-label required']) }}
        {{ Form::text('zip',!empty($donor->zip) ? $donor->zip : null,['class' => 'form-control','placeholder' => __('messages.donor.zip'),'required']) }}
    </div> -->
    <div class="col-md-2 mb-5">
        {{ Form::label('zip', __('messages.donor.zip').':', ['class' => 'form-label required']) }}
        {{ Form::text('zip', !empty($donor->zip) ? $donor->zip : null, ['class' => 'form-control', 'placeholder' => __('messages.donor.zip'), 'required', 'id' => 'zip']) }}
        <span id="zipcode-error" style="color: red;"></span>
    </div>


    <div class="col-md-2 mb-5">
        <label class="form-label required">{{ __('messages.donor.ethnicity').':' }}</label>
        {{ Form::select('ethnicity_id', $getEthnicity ,!empty($donor->ethnicity_id) ? $donor->ethnicity_id : null, ['placeholder' => __('messages.donor.ethnicity'),'class' => 'form-select io-select2', 'aria-label'=>"Select a Ethnicity",'data-control'=>'select2','required']) }}
    </div>

    <div class="col-md-2 mb-5">
        <label class="form-label required">{{ __('messages.donor.language').':' }}</label>
        {{ Form::select('language_id', $getLanguage ,!empty($donor->language_id) ? $donor->language_id : null, ['placeholder' => __('messages.donor.language'),'class' => 'form-select io-select2', 'aria-label'=>"Select a Language",'data-control'=>'select2','required']) }}
    </div>

    <!-- <div class="col-md-2 mb-5">
        <label class="form-label required">{{ __('messages.donor.donorprogram').':' }}</label>
        {{ Form::select('donor_program_id', $getDonorprogram ,!empty($donor->donor_program_id) ? $donor->donor_program_id : null, ['placeholder' => __('messages.donor.donorprogram'),'class' => 'form-select io-select2', 'aria-label'=>"Select a donor program",'data-control'=>'select2','required']) }}
    </div> -->
    <div class="col-md-2 mb-5">
        <label class="form-label required">{{ __('messages.donor.donorprogram').':' }}</label>
        {{ Form::select('donor_program_id', $getDonorprogram, !empty($donor->donor_program_id) ? $donor->donor_program_id : 1, ['placeholder' => __('messages.donor.donorprogram'), 'class' => 'form-select io-select2', 'aria-label' => "Select a donor program", 'data-control' => 'select2', 'required']) }}
    </div>


    <div class="col-md-2 mb-5">
        <label class="form-label">{{ __('messages.donor.allergies').':' }}</label>
        {{ Form::select('allergies[]', $getAllergies ,!empty($donor->allergies) ? $donor->allergies : null, ['class' => 'form-select','id'=>'allergies_select', 'multiple'=>'','data-control'=>'select2']) }}
        <!-- {{ Form::select('allergies', [1 => 'Latex', 2 => 'Iodine', 3 => 'Adhesives'], !empty($donor->allergies) ? $donor->allergies : null, ['class' => 'form-control', 'placeholder' => __('Select Donor Allergies'), 'required', 'id' => 'allergies']) }} -->
    </div>
    <!-- <div class="col-md-2 mb-5">
        {{ Form::label('note',__('messages.donor.note').':' ,['class' => 'form-label ']) }}
        {{ Form::textarea('note',!empty($donor->note) ? $donor->note : null,['class' => 'form-control','placeholder' => __('messages.donor.note'),'rows'=>'2']) }}
    </div> -->

    <div class="col-md-2 mb-5">
        <label class="form-label">{{ __('messages.donor.doc_type').':' }}</label>
        {{ Form::select('doc_type', $getdocumentType ,!empty($donor->doc_type) ? $donor->doc_type : 'SSN', ['class' => 'form-select io-select2', 'aria-label'=>"Select a Salution",'data-control'=>'select2']) }}
    </div>

    <!-- <div class="col-md-2 mb-5">
        {{ Form::label('ssn_passport_number',__('messages.donor.ssn_passport_number').':' ,['class' => 'form-label required']) }}
        {{ Form::text('ssn_passport_number',!empty($donor->ssn_passport_number) ? $donor->ssn_passport_number : null,['class' => 'form-control','placeholder' => __('messages.donor.ssn_passport_number'),'required']) }}
    </div> -->

    <div class="col-md-2 mb-5">
        {{ Form::label('ssn_passport_number', __('messages.donor.ssn_passport_number').':', ['class' => 'form-label required']) }}
        {{ Form::text('ssn_passport_number', !empty($donor->ssn_passport_number) ? $donor->ssn_passport_number : null, ['class' => 'form-control', 'placeholder' => __('messages.donor.ssn_passport_number'), 'required', 'id' => 'ssn_passport_number', 'oninput' => 'formatSSN(this)']) }}
        <div id="ssn_passport_number-error" class="invalid-feedback"></div>
    </div>
    <!-- <div class="col-md-2 mb-5">
        {{ Form::label('ssn_passport_number', __('messages.donor.ssn_passport_number').':', ['class' => 'form-label required']) }}
        {{ Form::text('ssn_passport_number', !empty($donor->ssn_passport_number) ? $donor->ssn_passport_number : null, ['class' => 'form-control is-invalid', 'placeholder' => __('messages.donor.ssn_passport_number'), 'required', 'id' => 'ssn_passport_number']) }}
        <div id="ssn_passport_number-error" class="invalid-feedback"></div>
    </div> -->


    <div class="col-md-2 mb-5">
        {{ Form::label('ssn_passport_number_confirmation', 'Confirm Document Number:', ['class' => 'form-label required']) }}
        {{ Form::text('ssn_passport_number_confirmation', null, ['class' => 'form-control', 'placeholder' => 'Confirm Document Number', 'required', 'id' => 'ssn_passport_number_confirmation', 'oninput' => 'formatSSN(this)']) }}
        <span id="confirmation-error" style="color: red;"></span>
        <button type="button" id="apiCallBtn" class="" style="margin-top:2%;" onclick="callApi()">
            <i class="fa fa-paper-plane-o"></i>
        </button>
    </div>

    <!-- <div class="col-md-2 mb-5">
        <button id="apiCallBtn" class="" style="margin-top:10%;" onclick="callApi()">
            <i class="fa fa-paper-plane-o"></i>
            
        </button>
    </div> -->

    <div class="col-md-2 mb-5">
        {{ Form::label('marketing_campaign', __('Marketing Campaign').':', ['class' => 'form-label required']) }}
        {{ Form::text('marketing_campaign', !empty($donor->marketing_campaign) ? $donor->marketing_campaign : null, ['class' => 'form-control', 'placeholder' => __('Marketing Campaign'), 'required', 'id' => 'marketing_campaign']) }}
    </div>

    @if(!empty($donor->last_donation_volume))
        <div class="col-md-2 mb-5">
            {{ Form::label('last_donation_volume', __('Last Donation Volume').':', ['class' => 'form-label required']) }}
            {{ Form::text('last_donation_volume', !empty($donor->last_donation_volume) ? $donor->last_donation_volume : null, ['class' => 'form-control', 'placeholder' => __('Last Donation Volume'), 'required', 'id' => 'last_donation_volume', 'disabled' => true]) }}
        </div>
    @endif

    <!-- <div class="col-md-2 mb-5">
        {{ Form::label('kiosk_form_group', __('Form Group').':', ['class' => 'form-label required']) }}
        {{ Form::select('kiosk_form_group', [
                '1' => 'First time questionnaire: Men',
                '2' => 'First time questionnaire: Women',
                '3' => 'Returning questionnaire: Men',
                '4' => 'Returning questionnaire: Women',
                '5' => 'Every 4 months thereafter: Men',
                '6' => 'Every 4 months thereafter: Women'
            ],
            isset($donor) ? $donor->kiosk_form_group : null,
            ['class' => 'form-control', 'placeholder' => __('Form Group'), 'required']
        ) }}
        <span id="form-group-error" style="color: red;"></span>
    </div> -->
</div>
<div class="row">
    <div class="col-md-1 mb-5">
        <div class="mb-3 snapshot" io-image-input="true"  data-type="document"  style="cursor: pointer;">
            <label for="exampleInputImage" class="form-label">{{__('messages.donor.docuemnt')}}:</label>
            <div class="d-block">
                <div class="image-picker">
                    <div class="image previewImage" id="previewdocument" style="background-image: url({{ !empty($donor->doucment) ? $donor->doucment : asset('web/media/avatars/camera.png') }})">
                    </div>
                    <span class="picker-edit rounded-circle text-gray-500 fs-small" data-bs-toggle="tooltip"
                        data-placement="top" data-bs-original-title="Click to Capture Image">
                        <label>
                            <i class="fa-solid fa-camera" id="profileImageIcon"></i>
                            <input type="hidden" name="doucment" id="datadocument" class="image-upload d-none profile-validation" accept="image/*"  value="{{ isset($_POST['doucment']) ? $_POST['doucment']:'';}}" />
                        </label>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <!-- <div class="col-md-1 mb-5">
        <div class="mb-3" io-image-input="true">
            <label for="previewimage" class="form-label">{{__('messages.donor.image')}}:</label>
            <div class="d-block">
                <div class="image-picker snapshot" data-type="image"  style="cursor: pointer;">
                    <div class="image previewImage snapshot" data-type="image" id="previewimage" style="background-image: url({{ !empty($donor->image) ? $donor->image : (isset($_POST['image']) ? $_POST['image']:asset('web/media/avatars/camera.png')) }})">
                    </div>
                    <span class="picker-edit rounded-circle text-gray-500 fs-small" data-bs-toggle="tooltip"
                        data-placement="top" data-bs-original-title="Click to Capture Image">
                        <label class="snapshot" data-type="image">
                            <i class="fa-solid fa-camera"></i>
                            <input type="hidden" name="image" id="dataimage" class="image-upload d-none profile-validation" value="{{ isset($_POST['image']) ? $_POST['image']:'';}}" >
                        </label>
                    </span>
                </div>
            </div>
        </div>
    </div> -->

    <div class="col-md-1 mb-5">

        <div id="uploadSection">
            <label for="image" class="form-label">{{__('messages.donor.image')}}:</label>
            <div class="d-block">
                <div class="image-picker" style="cursor: pointer;">
                    <div class="image previewImage" id="previewImageDonor" style="background-image: url({{ !empty($donor->image) ? asset('uploads/donor-faces/'.$donor->image) : asset('web/media/avatars/camera.png') }})">
                    </div>
                    <span class="picker-edit rounded-circle text-gray-500 fs-small" id="snapshotmodal_open">
                        <label>
                            <i class="fa-solid fa-camera" id="profileImageIcon"></i>
                            <input type="hidden" name="donor_image_base" id="donor_image_base" class="image-upload d-none profile-validation" accept="image/*"  value="{{ isset($_POST['doucment']) ? $_POST['doucment']:'';}}" />
                        </label>
                    </span>
                </div>
                <input type="file" name="image" id="dataimage" class="d-block mt-2" accept=".png, .jpg, .jpeg">
            </div>
        </div>

        <div id="captureSection" style="display: none;">
            <button type="button" class="btn btn-primary" id="snapshotmodal_open">Open Camera</button>
        </div>

        <div class="modal fade" id="snapshotmodalDonor" tabindex="-1" aria-modal="true" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="request_title">Take Snapshot</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="" method="post" id="">
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div id="my_camera_donor" class="camera_img"></div>                          
                                </div>

                                <div class="col-md-6">
                                    <div class="snapshotpicshow" style="margin-top:45px">
                                        <div id="results_donor" src=""></div> 
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-secondary" onClick="clear_capture_donor()">Clear</button>
                            <button type="button" class="btn btn-success" onClick="take_snapshot_donor()">Take Snapshot</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div>
        {{ Form::submit(__('messages.common.save'),['class' => 'btn btn-primary me-2']) }}
        <a href="{{route('donor.index')}}" type="reset"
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

<script>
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
    
    $('#snapshotmodal_open').click(function(){
        var type = currentEl= $(this).data('type');
        $("#snapshotmodalDonor #title_type").text(type);
        $("#snapshotmodalDonor #results_donor").html("").hide();
        Webcam.set({
            width: 350,
            height: 350,
            image_format: 'jpeg',
            jpeg_quality: 90
        });
        Webcam.attach( '#snapshotmodalDonor #my_camera_donor' );
        $('#snapshotmodalDonor .camera_img').show();
        $('#snapshotmodalDonor .camera_imgbtn').show();
        $('#snapshotmodalDonor').modal('show');
    })

    function toggleImageInput() {
        const uploadSection = document.getElementById('uploadSection');
        const captureSection = document.getElementById('captureSection');
        const isUpload = document.getElementById('upload_option').checked;

        if (isUpload) {
            uploadSection.style.display = 'block';
            captureSection.style.display = 'none';
        } else {
            uploadSection.style.display = 'none';
            captureSection.style.display = 'block';
        }
    }

    document.getElementById('dataimage').addEventListener('change', function(event) {
        const previewImage = document.getElementById('previewImageDonor');
        const file = event.target.files[0];

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.style.backgroundImage = `url(${e.target.result})`;
            }
            reader.readAsDataURL(file);
        }
    });
</script>
<!-- <script type="text/javascript">
    $(document).ready(function () {
        // Add an event listener to the confirmation input field
        $('#ssn_passport_number_confirmation').on('input', function () {
            // Get the value of the confirmation input field
            var confirmationValue = $(this).val();

            // Check if the input contains exactly 9 digits and only numeric characters
            if (/^\d{9}$/.test(confirmationValue)) {
                // Clear any previous error message
                $('#confirmation-error').text('');
            } else {
                // Display an error message
                $('#confirmation-error').text('Please enter exactly 9 digits and only numeric characters.');
            }
        });
    });

</script> -->
<!-- <script>
    function callApi() {
        $.ajax({
            type: 'GET',
            url: '{{ route("donor.searchBugApi") }}',
            dataType: 'json',
            success: function(response) {
                // Handle the API response here
                console.log(response);
            },
            error: function(error) {
                // Handle the error here
                console.error(error);
            }
        });
    }
</script> -->

<!-- <script>
    function callApi() {
        var firstName = $('#first_name').val();
        var lastName = $('#last_name').val();
        var ssnPassportNumber = $('#ssn_passport_number').val();

        $.ajax({
            type: 'POST',
            url: '{{ route("donor.searchBugApi") }}',
            data: {
                first_name: firstName,
                last_name: lastName,
                ssn_passport_number: ssnPassportNumber
            },
            dataType: 'json',
            success: function(response) {
                // Handle the API response here
                if (response.Status === 'Success') {
                    // Show success popup
                    showAlert('Success', 'API call was successful: ' + JSON.stringify(response.Data));
                } else {
                    // Show error popup
                    showAlert('Error', 'API call failed: ' + response.Error);
                }
            },
            error: function(error) {
                // Handle the error here
                console.error(error);
                showAlert('Error', 'An error occurred during the API call.');
            }
        });
    }

    function showAlert(title, message) {
        // You can use a library like Bootstrap's modal or any other modal library to display the popup
        // Here, I'm using a simple alert, you may need to replace this with the actual modal code
        alert(title + ': ' + message);
    }
</script> -->

<script type="text/javascript">

    $('#matchModal .close').click(function () {
        // Hide the modal when the close button inside matchModal is clicked
        $('#matchModal').modal('hide');
    });

    function callApi() {
    var firstName = $('#first_name').val();
    var lastName = $('#last_name').val();
    var ssnPassportNumber = $('#ssn_passport_number').val();

    $.ajax({
        type: 'POST',
        url: '{{ route("donor.searchBugApi") }}',
        data: {
            first_name: firstName,
            last_name: lastName,
            ssn_passport_number: ssnPassportNumber
        },
        dataType: 'json',
        success: function(response) {
            // Handle the API response here
            if (response.data.Status === 'Success') {
                // Check the myMATCH value
                if (response.data.Data.myMATCH === 'DO NOT Match') {
                    // Display validation message under the ssn_passport_number field
                    $('#ssn_passport_number').addClass('is-invalid');
                    $('#ssn_passport_number-error').html('Record does not match.');
                } else if (response.data.Data.myMATCH === 'MATCH') {
                    // Show modal popup
                    $('#matchModal').modal('show');

                    // Clear previous table content
                    // Clear previous table content
                    $('#matchTableBody').empty();

                    var propertyMappings = {
                        'mySSNformated': 'SSN Formatted',
                        'match': 'Match',
                        'ssnSTATE': 'State',
                        'ssnYear': 'Year',
                        'ssnFNAME': 'First Name',
                        'ssnLNAME': 'Last Name',
                        'ssnDOB': 'Date of Birth'
                        // Add more mappings as needed
                    };

                    // Iterate through data and append rows with display names
                    $.each(response.data.Data, function(key, value) {
                        if (value !== null && typeof value !== 'object' && propertyMappings[key]) {
                            // Append row to the table body with display names
                            $('#matchTableBody').append('<tr><td>' + propertyMappings[key] + '</td><td>' + value + '</td></tr>');
                        }
                    });
                    saveDataToTable(response.data.Data);
                } else {
                    // Remove validation message if myMATCH is not 'DO NOT Match'
                    $('#ssn_passport_number').removeClass('is-invalid');
                    $('#ssn_passport_number-error').html('');
                }
            } else {
                // Show error popup
                console.error(response.data.Error);
            }
        },



        error: function(error) {
            // Handle the error here
            console.error(error);
            
        }
    });
}

function saveDataToTable(data) {
    console.log(data); 
    $.ajax({
        type: 'POST',
        url: '{{ route("donor.savesearchbugapidata") }}',
        data: {
            // Pass the relevant data to be saved in the table
            ssnFormatted: data.mySSNformated,
            ssnFNAME: data.ssnFNAME,
            ssnMNAME: data.ssnMNAME,
            ssnLNAME: data.ssnLNAME,
            ssnDOB: data.ssnDOB.DOB,
            ssnState: data.ssnSTATE,
            ssnYear: data.ssnYear,
            // Add more data as needed
        },
        dataType: 'json',
        success: function(response) {
            // Handle the response if needed
            console.log(response);
        },
        error: function(error) {
            // Handle the error if needed
            console.error(error);
        }
    });
}

</script>




    
<script type="text/javascript">
    $(document).ready(function () {
        var blacklistedZipcodes = @json($blacklistedZipcodes);
        var blacklistedStreetNumbers = @json($blacklistedStreetNumbers);
        var blacklistedStreetNames = @json($blacklistedStreetNames);
        var blacklistedStreetZipcode = @json($blacklistedStreetZipcode);

        $('#zip').on('input', function () {
            var enteredZipcode = parseInt($(this).val()); // Convert to integer

            if ($.inArray(enteredZipcode, blacklistedZipcodes) !== -1) {
                $('#zipcode-error').text('');
                // if ($.inArray(enteredZipcode, blacklistedStreetZipcode) !== -1) {
                //     $('#zipcode-error').text('This zipcode is not allowable.');
                // } else {
                //     $('#zipcode-error').text('');
                // }
            } else {
                $('#zipcode-error').text('This zipcode is not allowable.');
            }

            
        });

        function checkStreetValidity() {
            var enteredStreetNo = parseInt($('#street_no').val());
            var enteredStreetName = $('#street_name').val();
            
            // Check if both fields have values
            if (enteredStreetNo && enteredStreetName) {
                // Check if both values are in the blacklisted arrays
                if ($.inArray(enteredStreetNo, blacklistedStreetNumbers) !== -1 && $.inArray(enteredStreetName, blacklistedStreetNames) !== -1) {
                    $('#street-error').text('This Street no and Street Name are not allowable.');
                    $('#street-name-error').text('This Street no and Street Name are not allowable.');
                } else {
                    $('#street-error').text('');
                    $('#street-name-error').text('');
                }
            } else {
                // If either field is empty, clear the error messages
                $('#street-error').text('');
                $('#street-name-error').text('');
            }
        }

        $('#street_no, #street_name').on('input', function () {
            checkStreetValidity();
        });

        // $('#street_no').on('input', function () {
        //     var enteredStreetNo = parseInt($('#street_no').val());
            
        //     if ($.inArray(enteredStreetNo, blacklistedStreetNumbers) !== -1) {
        //         $('#street-error').text('This Strret no is not allowable.');
        //     } else {
        //         $('#street-error').text('');
        //     }
        // });

        // $('#street_name').on('input', function () {
        //     var enteredStreetName = $('#street_name').val();
            
        //     if ($.inArray(enteredStreetName, blacklistedStreetNames) !== -1) {
        //         $('#street-name-error').text('This Street Name is not allowable.');    
        //     } else {
        //         $('#street-name-error').text('');
        //     }
        // });
    });
</script>

<!-- <script type="text/javascript">
    $(document).ready(function () {
        var blacklistedZipcodes = @json($blacklistedZipcodes);

        $('#zip').on('input', function () {
            var enteredZipcode = parseInt($(this).val()); // Convert to integer
            console.log(enteredZipcode);

            if ($.inArray(enteredZipcode, blacklistedZipcodes) !== -1) {
                $('#zipcode-error').text('');
            } else {
                $('#zipcode-error').text('This zipcode is not allowable.');
            }
        });
    });

</script> -->
<script>
    $(document).ready(function () {


        // Attach click event to Agree buttons
        $('#agreeNDDR').click(function () {
            var donorID = $('#donorID').val();

            // Make Ajax call to updatedeferralpermanent route
            $.ajax({
                url: "{{ route('donor.updatedeferralpermanent') }}",
                method: 'POST',
                dataType: 'json',
                data: {
                    donorID: donorID, // Pass the donor ID
                    // Include any additional data you want to send to the server
                },
                success: function (response) {
                    // Handle success response
                    console.log(response);

                    if (response.success) {
                        // Hide the section
                        $('#agreeNDDR').closest('.col-md-12').hide();
                        // Display success message
                        alert(response.message);
                    } else {
                        // Handle failure case (optional)
                        alert(response.message);
                    }
                },
                error: function (xhr, status, error) {
                    // Handle error response
                    console.error(xhr.responseText);
                }
            });
        });

        $('#agreeCDCS').click(function () {
            var donorID = $('#donorID').val();

            // Make Ajax call to updatedeferraltemporary route
            $.ajax({
                url: "{{ route('donor.updatedeferraltemporary') }}",
                method: 'POST',
                dataType: 'json',
                data: {
                    donorID: donorID, // Pass the donor ID
                    // Include any additional data you want to send to the server
                },
                success: function (response) {
                    // Handle success response
                    console.log(response);

                    if (response.success) {
                        // Hide the section
                        $('#agreeCDCS').closest('.col-md-12').hide();
                        // Display success message
                        alert(response.message);
                    } else {
                        // Handle failure case (optional)
                        alert(response.message);
                    }
                },
                error: function (xhr, status, error) {
                    // Handle error response
                    console.error(xhr.responseText);
                }
            });
        });
        $('#denyNDDR, #denyCDCS').click(function () {
            // Hide the respective section
            $(this).closest('.col-md-12').hide();
        });
    });
</script>



<script>
    document.getElementById('phone').addEventListener('input', function (e) {
        var x = e.target.value.replace(/\D/g, '').match(/(\d{0,3})(\d{0,3})(\d{0,4})/);
        e.target.value = !x[2] ? x[1] : '(' + x[1] + ') ' + x[2] + (x[3] ? '-' + x[3] : '');
    });
    let autocomplete;
    let address1Field;
    let address2Field;
    let address3Field;
    let postalField;

    function initAutocomplete() {
        address1Field = document.querySelector("#address");
        address3Field = document.querySelector("#address1");
        address2Field = document.querySelector("#street");
        postalField = document.querySelector("#zip");
        autocomplete = new google.maps.places.Autocomplete(address1Field, {
            componentRestrictions: { country: ["us", "in"] },
            fields: ["address_components", "geometry"],
            types: ["address"],
        });
        autocomplete.addListener("place_changed", fillInAddress);
    }

    function fillInAddress() {
        $("#city,#state,#country,#zip").val('');
        const place = autocomplete.getPlace();
        let address1 = "";
        let postcode = "";

        for (const component of place.address_components) {
            const componentType = component.types[0];

            switch (componentType) {
                case "street_number": {
                    address1 = `${component.long_name} ${address1}`;
                    // address3Field.value = `${component.long_name} ${address1}`
                    break;
                }
                case "route": {
                    address1 += component.long_name;
                    break;
                }
                case "postal_code": {
                    postcode = `${component.long_name}${postcode}`;
                    break;
                }
                case "postal_code_suffix": {
                    postcode = `${postcode}-${component.long_name}`;
                    break;
                }
                case "locality":
                    document.querySelector("#city").value = component.long_name;
                    break;
                case "administrative_area_level_1": {
                    document.querySelector("#state").value = component.long_name;
                    break;
                }
                case "country": {
                    document.querySelector("#country").value = component.long_name;
                    break;
                }
            }

            address1Field.value = address1;
            // address3Field.value = address1;
            postalField.value = postcode;
            // address2Field.focus();
        }
    }

    window.initAutocomplete = initAutocomplete;
        var APP_URL = {!! json_encode(url('/')) !!}
        var currentEl='';
        $('#snapshotmodal').on('hidden.bs.modal', function () {
            Webcam.reset();
        })
        $('#snapshotmodal').on('hidden.modal', function () {
            Webcam.reset();
        })
        $(document).on('click', '.snapshot', function() {
            var type = currentEl= $(this).data('type');
            $("#title_type").text(type);
            $("#results").html("").hide();
            Webcam.set({
                width: 350,
                height: 350,
                image_format: 'jpeg',
                jpeg_quality: 90
            });
            Webcam.attach( '#my_camera' );
            $('.camera_img').show();
            $('.camera_imgbtn').show();
            $('#snapshotmodal').modal('show');
        });
        function take_snapshot() {
            Webcam.snap( function(data_uri) {
                $("#data"+currentEl).val(data_uri)
                $("#preview"+currentEl).attr('style','background-image: url('+data_uri+')')
                $("#results").css("display", "block");
                document.getElementById('results').innerHTML = '<img src="'+data_uri+'" width="300" height="250"/>';
            });
        }

        function take_snapshot_donor() {
            Webcam.snap( function(data_uri) {
                $("#snapshotmodalDonor #data"+currentEl).val(data_uri)
                $("#previewImageDonor").attr('style','background-image: url('+data_uri+')')
                $("#snapshotmodalDonor #results_donor").css("display", "block");
                $('#snapshotmodalDonor #results_donor').html('<img src="'+data_uri+'" width="300" height="250"/>');
                $('#donor_image_base').val(data_uri);
                $('#dataimage').prop('disabled', true);
            });
        }

        function clear_capture(){
            $("#data"+currentEl).val('')
            $("#preview"+currentEl).attr('style','background-image: url('+APP_URL+'/web/media/avatars/camera.png)')
            $("#results").html("").hide();
        }
        
        function clear_capture_donor(){
            $("#snapshotmodalDonor #data"+currentEl).val('')
            $("#previewImageDonor").attr('style','background-image: url('+APP_URL+'/web/media/avatars/camera.png)')
            $("#snapshotmodalDonor #results_donor").html("").hide();
            $('#dataimage').prop('disabled', false);
        }

        function close_snapshot(){
            Webcam.reset();
            $('#snapshotmodal').modal('hide');
        }
        function save_snapshot(){
            Webcam.reset();
            $('#snapshotmodal').modal('hide');
        }
        setTimeout(() => {

            $("#allergies_select").select2({
                tags: true,
                createTag: function (params) {
                var term = $.trim(params.term);
                if (term === '') {
                    return null;
                }
                return {
                    id: term,
                    text: term,
                    newTag: true
                }
            }
            }).on("select2:select", function (e) {
                if (e.params.data.tag == false) {
                    return;
                }
                var select2element = $(this);
                if (e.params.data.newTag === true) {

                    $.ajax({
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        },
                        dataType: 'json',
                        cache: false,
                        beforeSend: function(){
                            loaderShow()
                        },
                        url: '{{route("donor.newAllergies")}}',
                        data: {name:e.params.data.text},
                        success: function(result){
                            var selection = select2element.val();
                            var index = selection.indexOf(result.data.text);
                            var data = $("#allergies_select").select2('data');
                            if (index !== -1) {
                                selection[index] = result.data.id.toString();
                                data[index].id = result.data.id.toString();
                                // data[index].selected=true;
                            }
                            $("#allergies_select").select2({
                                data: data
                            })

                                $('option#' + result.data.text, select2element).attr('id', result.data.id);

                                select2element.trigger("change");
                            loaderShow(1)
                        },
                        error: function(){

                        },
                    });


                }
            })
        }, 500);

        $('#doctor-dob').flatpickr({
            dateFormat: "m/d/Y",
            // maxDate: new Date('1990-12-31'),
            disableMobile: true,
            defaultDate: "{{\Carbon\Carbon::now()->subYears(30)->format('m/d/Y')}}"
        })

</script>
@endpush
