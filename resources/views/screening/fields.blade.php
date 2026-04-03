<div class="row">
    <div class="col-md-3 mb-5">
        <label class="form-label">{{ __('messages.donor.salution').':' }}</label>
        {{ Form::select('salution', $getSaluation ,!empty($donor->salution) ? $donor->salution : null, ['placeholder' => __('messages.donor.salution'),'class' => 'form-select io-select2', 'aria-label'=>"Select a Salution",'data-control'=>'select2']) }}
    </div>
    <div class="col-md-3 mb-5">
        {{ Form::label('first_name',__('messages.donor.first_name').':' ,['class' => 'form-label required']) }}
        {{ Form::text('first_name',!empty($donor->first_name) ? $donor->first_name : null,['class' => 'form-control','placeholder' => __('messages.donor.first_name'),'required']) }}
    </div>
    <div class="col-md-3 mb-5">
        {{ Form::label('middle_name',__('messages.donor.middle_name').':' ,['class' => 'form-label required']) }}
        {{ Form::text('middle_name',!empty($donor->middle_name) ? $donor->middle_name : null,['class' => 'form-control','placeholder' => __('messages.donor.last_name'),'required']) }}
    </div>
    <div class="col-md-3 mb-5">
        {{ Form::label('last_name',__('messages.donor.last_name').':' ,['class' => 'form-label required']) }}
        {{ Form::text('last_name',!empty($donor->last_name) ? $donor->last_name : null,['class' => 'form-control','placeholder' => __('messages.donor.last_name'),'required']) }}
    </div>
    <div class="col-md-3 mb-5">
        {{ Form::label('email',__('messages.donor.email').':' ,['class' => 'form-label required']) }}
        {{ Form::email('email',!empty($donor->email) ? $donor->email : null,['class' => 'form-control','placeholder' => __('messages.donor.email'),'required']) }}
    </div>
    <div class="col-md-3 mb-5">
        {{ Form::label('phone',__('messages.donor.phone').':' ,['class' => 'form-label required']) }}
        {{ Form::text('phone',!empty($donor->phone) ? $donor->phone : null,['class' => 'form-control','placeholder' => __('messages.donor.phone'),'required']) }}
    </div>
    <div class="col-md-3 mb-5">
        {{ Form::label('gender', __('messages.staff.gender').':', ['class' => 'form-label required']) }}
        <span class="is-valid">
            <div class="mt-2">
                <input class="form-check-input" type="radio" name="gender" value="1" checked
                        {{ !empty($donor->gender) && $donor->gender === 1 ? 'checked' : '' }} >
                <label class="form-label">{{ __('messages.staff.male') }}</label>&nbsp;&nbsp;
                <input class="form-check-input" type="radio" name="gender" value="2"
                        {{ !empty($donor->gender) && $donor->gender === 2 ? 'checked' : '' }} >
                <label class="form-label">{{ __('messages.staff.female') }}</label>
            </div>
        </span>
    </div>
    <div class="col-md-3 mb-5">
        {{ Form::label('dob',__('messages.donor.dob').':' ,['class' => 'form-label']) }}
        {{ Form::text('date_of_birth',!empty($donor->date_of_birth) ? $donor->date_of_birth : null,['class' => 'form-control doctor-dob','id' => __('messages.donor.dob'), 'placeholder' => __('messages.donor.dob')]) }}
    </div>
    <div class="col-md-3 mb-5">
        {{ Form::label('address',__('messages.donor.address').':' ,['class' => 'form-label required']) }}
        {{ Form::text('address',!empty($donor->address) ? $donor->address : null,['class' => 'form-control','placeholder' => __('messages.donor.address'),'required']) }}
    </div>

    <div class="col-md-3 mb-5">
        {{ Form::label('address1',__('messages.donor.address1').':' ,['class' => 'form-label required']) }}
        {{ Form::text('address1',!empty($donor->address1) ? $donor->address1 : null,['class' => 'form-control','placeholder' => __('messages.donor.address1'),'required','id'=>'address1']) }}
    </div>
    
    <div class="col-md-3 mb-5">
        {{ Form::label('city',__('messages.donor.city').':' ,['class' => 'form-label required']) }}
        {{ Form::text('city',!empty($donor->city) ? $donor->city : null,['class' => 'form-control','placeholder' => __('messages.donor.city'),'required']) }}
    </div>

    <div class="col-md-3 mb-5">
        {{ Form::label('state',__('messages.donor.state').':' ,['class' => 'form-label required']) }}
        {{ Form::text('state',!empty($donor->state) ? $donor->state : null,['class' => 'form-control','id'=>'state','placeholder' => __('messages.donor.state'),'required']) }}
    </div>

    <div class="col-md-3 mb-5">
        {{ Form::label('country',__('messages.donor.country').':' ,['class' => 'form-label required']) }}
        {{ Form::text('country',!empty($donor->country) ? $donor->country : null,['class' => 'form-control','id'=>'country','placeholder' => __('messages.donor.country'),'required']) }}
    </div>
    
    <div class="col-md-3 mb-5">
        {{ Form::label('zip',__('messages.donor.zip').':' ,['class' => 'form-label required']) }}
        {{ Form::text('zip',!empty($donor->zip) ? $donor->zip : null,['class' => 'form-control','placeholder' => __('messages.donor.zip'),'required']) }}
    </div>

    <div class="col-md-3 mb-5">
        <label class="form-label">{{ __('messages.donor.ethnicity').':' }}</label>
        {{ Form::select('ethnicity_id', $getEthnicity ,!empty($donor->ethnicity_id) ? $donor->ethnicity_id : null, ['placeholder' => __('messages.donor.ethnicity'),'class' => 'form-select io-select2', 'aria-label'=>"Select a Ethnicity",'data-control'=>'select2']) }}
    </div>

    <div class="col-md-3 mb-5">
        <label class="form-label">{{ __('messages.donor.language').':' }}</label>
        {{ Form::select('language_id', $getLanguage ,!empty($donor->language_id) ? $donor->language_id : null, ['placeholder' => __('messages.donor.language'),'class' => 'form-select io-select2', 'aria-label'=>"Select a Language",'data-control'=>'select2']) }}
    </div>

    <div class="col-md-3 mb-5">
        <label class="form-label">{{ __('messages.donor.donorprogram').':' }}</label>
        {{ Form::select('donor_program_id', $getLanguage ,!empty($donor->donor_program_id) ? $donor->donor_program_id : null, ['placeholder' => __('messages.donor.donorprogram'),'class' => 'form-select io-select2', 'aria-label'=>"Select a donor program",'data-control'=>'select2']) }}
    </div>

    <div class="col-md-3 mb-5">
        <label class="form-label">{{ __('messages.donor.allergies').':' }}</label>
        {{ Form::select('allergies', $getAllergies ,!empty($donor->allergies) ? $donor->allergies : null, ['class' => 'form-select','id'=>'allergies_select', 'multiple'=>'','data-control'=>'select2']) }}
    </div>
    <div class="col-md-3 mb-5">
        {{ Form::label('note',__('messages.donor.note').':' ,['class' => 'form-label required']) }}
        {{ Form::textarea('note',!empty($donor->note) ? $donor->note : null,['class' => 'form-control','placeholder' => __('messages.donor.note'),'required','rows'=>'2']) }}
    </div>

    <div class="col-md-3 mb-5">
        <label class="form-label">{{ __('messages.donor.doc_type').':' }}</label>
        {{ Form::select('doc_type', $getdocumentType ,!empty($donor->doc_type) ? $donor->doc_type : null, ['class' => 'form-select io-select2', 'aria-label'=>"Select a Salution",'data-control'=>'select2']) }}
    </div>

    <div class="col-md-3 mb-5">
        {{ Form::label('ssn_passport_number',__('messages.donor.ssn_passport_number').':' ,['class' => 'form-label required']) }}
        {{ Form::text('ssn_passport_number',!empty($donor->ssn_passport_number) ? $donor->ssn_passport_number : null,['class' => 'form-control','placeholder' => __('messages.donor.ssn_passport_number'),'required']) }}
    </div>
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
                            <input type="hidden" name="doucment" id="datadocument" class="image-upload d-none profile-validation" accept="image/*" /> 
                        </label> 
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-1"></div>
    <div class="col-md-1 mb-5">
        <div class="mb-3" io-image-input="true">
            <label for="previewimage" class="form-label">{{__('messages.donor.image')}}:</label>
            <div class="d-block">
                <div class="image-picker snapshot" data-type="image"  style="cursor: pointer;">
                    <div class="image previewImage snapshot" data-type="image" id="previewimage" style="background-image: url({{ !empty($donor->image) ? $donor->image : asset('web/media/avatars/camera.png') }})">
                    </div>
                    <span class="picker-edit rounded-circle text-gray-500 fs-small" data-bs-toggle="tooltip"
                        data-placement="top" data-bs-original-title="Click to Capture Image">
                        <label class="snapshot" data-type="image"> 
                            <i class="fa-solid fa-camera"></i> 
                            <input type="hidden" name="image" id="dataimage" class="image-upload d-none profile-validation" > 
                        </label> 
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div>
        {{ Form::submit(__('messages.common.save'),['class' => 'btn btn-primary me-2']) }}
        <a href="{{route('donor.index')}}" type="reset"
        class="btn btn-secondary">{{__('messages.common.discard')}}</a>
    </div>
</div>

@push('js-scripts')
<script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_API_KEY') }}&callback=initAutocomplete&libraries=places" defer ></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.25/webcam.min.js"></script>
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
        console.log(component);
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
            case "country":
                document.querySelector("#country").value = component.long_name;
                break;
            }
        }

        address1Field.value = address1;
        // address3Field.value = address1;
        postalField.value = postcode;
        // address2Field.focus();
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

        function clear_capture(){
            $("#data"+currentEl).val('')
            $("#preview"+currentEl).attr('style','background-image: url('+APP_URL+'/web/media/avatars/camera.png)')
            $("#results").html("").hide();   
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
                tags: true
            })
        }, 500);
    
</script>
@endpush