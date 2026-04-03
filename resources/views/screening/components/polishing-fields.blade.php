<style>
  .accordion {
    max-width: 100%;
    margin: 20px auto;
  }
  .accordion-item {
    border-bottom: 1px solid #ccc;
  }
  .accordion-header {
    background-color: #f4f4f4;
    padding: 10px 20px;
    cursor: pointer;
  }
  .accordion-content {
    padding: 0 20px;
    display: none;
  }
  .swal2-popup {
    font-size: 1.6rem !important; /* Larger font size */
    width: 800px !important; /* Larger width */ 
  }
  .unlinked {
    color: inherit; 
    pointer-events: none;
    text-decoration: none;
    cursor: pointer; 
  }

#blockOverlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: transparent;
    z-index: 9998; /* Ensure it's below SweetAlert's z-index (9999) */
    display: none;
}
</style>
    <!-- <div class="row">
        <div class="col-md-12">
            <h3 class="collect-atya" style="background-color: yellow">Please collect ATYA and SPE </h3>
            <h3 class="collect-atya" style="background-color: yellow">Donor allergy : {{ $allergies_text}} </h3>
        </div>
        <hr>
    </div> -->
    <?php
        $screnningvisitor = App\Models\ScreeningVisitor::with('medical', 'samplesget')->where('visitId',$visitId)->first();
        // $screnningvisitorlast = App\Models\ScreeningVisitor::with('medical', 'samplesget')->where('donor_id',$screnningvisitor->donor_id)->orderby('id', 'desc')->first();
        // Mock data for expired status
        $isATYAExpired = checkIfExpired('3', $screnningvisitor->donor_id); // Function to check if ATYA is expired
        $isSPEExpired = checkIfExpired('4',$screnningvisitor->donor_id);  // Function to check if SPE is expired

        // Generate the dynamic message
        $message = '<h3 style="padding: 0.5%;">Please collect ';
        if (!$isATYAExpired && !$isSPEExpired) {
            $message .= 'ATYA and SPE';
        } elseif (!$isATYAExpired) {
            $message .= 'ATYA';
        } elseif (!$isSPEExpired) {
            $message .= 'SPE';
        } else {
            $message = ''; // No expired items
        }

        $message .= '</h3>';

        $checkifvalueornot = str_replace(['<h3 style="padding: 0.5%;">Please collect', '</h3>'], '', $message);
    ?>
    @if(!empty($checkifvalueornot) || !empty($allergies_text))
    <div class="row">
        <div class="col-md-12 bg-danger rounded" style="color:white;">
            <?php
                // Output the message if applicable
                if ($message) {
                    echo $message;
                }
            ?>
            @if(!empty($allergies_text))<h3 style="padding: 0.5%;">Donor allergy: {{ $allergies_text}} </h3>@endif
        </div>
        <hr>
    </div>
    @endif
    @php $type = request()->query('type') @endphp

    @if($type == 'sample')
        <form id="sampleForm" method="post" action="{{ route('donor.saveSamplePhlebotomy') }}">
            @csrf
            <div class="row">
                <div class="col-md-2 mb-5">
                    <?php

                        if($screnningvisitor->samplesget->isNotEmpty()){
                            foreach($screnningvisitor->samplesget as $collection){
                                if ($collection->type == '4') {
                                    $collectionDate = new DateTime($collection->collection_date);
                                    $currentDate = new DateTime(); // today's date
                                    $targetDate = (clone $collectionDate)->modify('+180 days');
                                    $daysRemaining = $targetDate > $currentDate ? $currentDate->diff($targetDate)->days : 0;
                    
                                    // if serum is not expired
                                    if(!empty($daysRemaining)){
                                        $ucn = $collection->ucn;
                                    }
                                    break;
                                }
                            }
                        }

                        if(empty($ucn)){
                            $ucn = !empty($phlebotomy->bleedlabel) ? $phlebotomy->bleedlabel : null;
                        }

                        dd($ucn);
                    ?>
                    {{ Form::label('bleedlabel','Bleed label'.':' ,['class' => 'form-label']) }}
                    <div class="input-group">
                        {{ Form::text('bleedlabel',$ucn,['class' => 'form-control bleed-label','id' => 'bleedlabel', 'placeholder' => 'scan Bleed label', 'data-field' => 'bleedlabel', !empty($ucn) ? 'readonly' : '', !empty($ucn) ? "style='background: #d1cfcf !important;'" : '']) }}
                        <div class="input-group-text">
                            <a class="fw-bolder cursor-pointer text-decoration-none btn_bleed_label_search" title="Click to verify bleed label"><i class="fa fa-search"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-2 mb-5">
                    {{ Form::label('arm_used','Arm Used'.':', ['class' => 'form-label required']) }}
                    <span class="is-valid">
                        <div class="mt-2">

                            <input class="form-check-input" type="radio" name="arm_used" value="1"
                                {{ !empty($phlebotomy->arm_used) && $phlebotomy->arm_used == "1" ? 'checked' : '' }} {{ !empty($phlebotomy->arm_used) ? 'disabled' : '' }}>
                            <label class="form-label">Left</label>&nbsp;&nbsp;
                            <input class="form-check-input" type="radio" name="arm_used" value="2"
                                {{ !empty($phlebotomy->arm_used) && $phlebotomy->arm_used == "2" ? 'checked' : '' }} {{ !empty($phlebotomy->arm_used) ? 'disabled' : '' }}>
                            <label class="form-label">Right</label>
                        </div>
                    </span>
                </div>

                <input type="hidden" name="phebotomist_name" id="phebotomist_name" value="{{ !empty($phlebotomy->phebotomist_name) ? $phlebotomy->phebotomist_name : Auth::user()->first_name . ' ' . Auth::user()->last_name }}" />


                <div class="col-md-2 mb-5">
                    {{ Form::label('phebotomist_number','Phebotomist Number'.':' ,['class' => 'form-label required required']) }}
                    {{ Form::number('phebotomist_number',!empty($phlebotomy->phebotomist_number) ? $phlebotomy->phebotomist_number : null,['class' => 'form-control', 'required', 'placeholder' => 'Phebotomist Number', !empty($phlebotomy->phebotomist_number) ? 'readonly' : '', !empty($phlebotomy->phebotomist_number) ? "style='background: #d1cfcf !important;'" : '']) }}
                </div>
                
                <?php /* <div class="col-md-2 mb-5">
                    {{ Form::label('phebotomist_name','Phebotomist Name'.':' ,['class' => 'form-label required']) }}
                    {{ Form::hidden('phebotomist_name',!empty($phlebotomy->phebotomist_name) ? $phlebotomy->phebotomist_name : null,['class' => 'form-control', 'required', 'placeholder' => 'Phebotomist Name', !empty($phlebotomy->phebotomist_name) ? 'readonly' : '', !empty($phlebotomy->phebotomist_name) ? "style='background: #d1cfcf !important;'" : '']) }} 
                </div> */ ?>

                @if($phlebotomy == "" && $phlebotomy == NULL)
                    <div class="col-md-2 mb-5">
                        {{ Form::label('spe_atya','Samples Collected'.':', ['class' => 'form-label required']) }}
                        <span class="is-valid">
                            <div class="mt-2">
                                <input class="form-check-input" type="checkbox" name="spe_atya[]" value="1"
                                        {{ !empty($phlebotomy->spe_atya) && ($phlebotomy->spe_atya == "1" || $phlebotomy->spe_atya == "3") ? 'checked' : 'checked' }} {{ !empty($phlebotomy->spe_atya) ? 'disabled' : '' }}>
                                <label class="form-label">SPE</label>&nbsp;&nbsp;
                                <input class="form-check-input" type="checkbox" name="spe_atya[]" value="2"
                                        {{ !empty($phlebotomy->spe_atya) && ($phlebotomy->spe_atya == "2" || $phlebotomy->spe_atya == "3") ? 'checked' : 'checked' }} {{ !empty($phlebotomy->spe_atya) ? 'disabled' : '' }}>
                                <label class="form-label">ATYA</label>
                            </div>
                        </span>
                    </div>
                @endif  
            </div>   
            
            <input type="hidden" name="visitorId" id="visitorId" value="{{$visitId}}">
            <input type="hidden" name="ucn" id="ucn" value="">

            <div>
                {{ Form::submit(__('messages.common.save'),['class' => 'btn btn-primary me-2', 'id' => 'btn_submit']) }}
                <a href="{{route('queue.index')}}" type="reset"
                class="btn btn-secondary">{{__('messages.common.discard')}}</a>
            </div>
        </form>
    @else
    <div class="form-check mb-5">
        <?php /*<input type="checkbox" class="form-check-input" id="acknowledgement_required" name="acknowledgement_required" {{ $screening_visitor->donor->acknowledgement_required ? 'checked' : '' }}> */ ?>
        <!-- <input type="checkbox" class="form-check-input" id="acknowledgement_required" name="acknowledgement_required" {{($screening_visitor->donor->acknowledgement_required == 1) ? 'checked' : ''}}> -->
        <!-- <label class="form-check-label" for="acknowledgement_required">Acknowledgement Required</label> @if(!empty($donorNotes->description)) [{{ $donorNotes->description }}] @endif -->
    </div>
    <div class="row" id="alias-id-section" @if( $screening_visitor->donor->acknowledgement_required == 0) style="display: none;" @endif>
        <div class="row">
            <!-- <div class="col-md-2 mb-5">
                {{ Form::label('bowl','Bowl'.':' ,['class' => 'form-label required']) }}
                {{ Form::text('bowl',!empty($donorCollection->bowl) ? $donorCollection->bowl : null,['class' => 'form-control','placeholder' => 'Scan Bowl']) }}
            </div>

            <div class="col-md-2 mb-5">
                {{ Form::label('harness','Harness'.':' ,['class' => 'form-label required']) }}
                {{ Form::text('harness',!empty($donorCollection->harness) ? $donorCollection->harness : null,['class' => 'form-control','placeholder' => 'Scan Harness label']) }}
            </div> -->

            <div class="col-md-2 mb-5">
                {{ Form::label('Batch Id','Batch Id'.':' ,['class' => 'form-label required']) }}
                {{ Form::text('plasma_container',!empty($donorCollection->plasma_container) ? $donorCollection->plasma_container : null,['required', 'class' => 'form-control','placeholder' => 'Alias ID', !empty($donorCollection->plasma_container) ? 'readonly' : '', !empty($donorCollection->plasma_container) ? "style='background: #d1cfcf !important;'" : '']) }}
            </div>

            
            <div class="col-md-2 mb-5">
                {{ Form::label('pH','pH'.':' ,['class' => 'form-label required']) }}
                {{ Form::number('plasma_container',null,['required', 'class' => 'form-control','placeholder' => 'pH', '',  '']) }}
            </div>
            <div class="col-md-2 mb-5">
                {{ Form::label('Method','Method'.':' ,['class' => 'form-label required']) }}
                {{ Form::text('plasma_container', null,['required', 'class' => 'form-control','placeholder' => 'Method', '',  '']) }}
            </div>

            <!-- <div class="col-md-2 mb-5">
                {{ Form::label('Impurity Profile','Impurity Profile'.':' ,['class' => 'form-label required']) }}
                {{ Form::text('plasma_container',!empty($donorCollection->plasma_container) ? $donorCollection->plasma_container : null,['required', 'class' => 'form-control','placeholder' => 'Alias ID', !empty($donorCollection->plasma_container) ? 'readonly' : '', !empty($donorCollection->plasma_container) ? "style='background: #d1cfcf !important;'" : '']) }}
            </div> -->

            <div class="col-md-2 mb-5">
                {{ Form::label('Yield Value','Yield Value'.':' ,['class' => 'form-label required']) }}
                {{ Form::number('plasma_container',null,['required', 'class' => 'form-control','placeholder' => 'Yield Value', '',  '']) }}
            </div>

            <div class="col-md-2 mb-5">
                {{ Form::label('Start Time','Start Time'.':' ,['class' => 'form-label required']) }}
                {{ Form::datetimeLocal('plasma_container', null,['required', 'class' => 'form-control','placeholder' => 'Start Time',  '', '']) }}
            </div>
            <div class="col-md-2 mb-5">
                {{ Form::label('End Time','End Time'.':' ,['class' => 'form-label required']) }}
                {{ Form::datetimeLocal('plasma_container', null,['required', 'class' => 'form-control','placeholder' => 'End Time',  '', '']) }}
            </div>
        </div>
    </div>

    <div class="modal fade" id="sampleCollections" tabindex="-1" aria-labelledby="sampleCollectionsLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Sample Collections scan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @if(!empty($medical->ucn))
                <div class="row d-none">
                    <div class="col">
                        <button type="button" name="btn_scan_phablotomy" id="btn_scan_phablotomy" class="btn btn-primary">Scan</button>
                    </div>
                    <!-- <div class="col">
                        <a target="_blank" href="{{url('admin/screening/download_code_pdf')}}" class="btn btn-primary">Show codes</a>
                    </div> -->
                </div>

                <div id="needtoscansamples"></div>
                
                <div class="row mt-4">
                    <div class="col-md-6 scan_sample">
                        <input type="text" name="scan_sample" id="scansampleforinventory" placeholder="Eg. XXA, XXS" class="form-control">
                    </div>
                    <div class="col scan_sample">
                        <button type="button" class="btn btn-warning pendingsamples">Scan Samples</button>
                    </div>
                </div>
                @endif
            </div>
            <div class="modal-footer">
            </div>
            </div>
        </div>
    </div>

    @include('screening.associate-form-modal')
    @endif
@push('js-scripts')
<script src="//rawgit.com/kabachello/jQuery-Scanner-Detection/master/jquery.scannerdetection.js"></script>
<script src="{{ asset('js/clinic_admin_phlebotomy_screening_fields.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {

        $('#alias-id-section').show();

        // Function to show/hide the section based on checkbox state
        // function toggleAliasSection() {
        //     if ($('#acknowledgement_required').is(':checked')) {
        //     } else {
        //         $('#alias-id-section').hide();
        //     }
        // }

        // // toggleAliasSection();

        // $('#acknowledgement_required').change(function() {
        //     toggleAliasSection();
        // });
    });
</script>
<script>
    $(document).ready(function() {
        $('.openmodal').click(function(){
            $($(this).data('target')).modal('toggle');
        });
        const visitId = "{{ $visitId }}";
        const fields = ['start_time', 'phebotomist_number', 'phebotomist_name', 'program_volume', 'collected_volume', 'actual_volume', 'end_time', 'needle_lot_number', 'disconnect_name'];
        const fields1 = ['ac', 'bottle', 'fenwal_kit', 'saline_lot_number', 'collection_exceptions'];

        fields.forEach(field => {
            $('#' + field).on('blur', function() {
                const value = $(this).val();
                $.ajax({
                    url: '{{ route("screening.updatephlebotomyFieldcj") }}',
                    method: 'POST',
                    data: {
                        field: field,
                        value: value,
                        visitId: visitId,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        console.log(response.message);
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                    }
                });
            });
        });

        fields1.forEach(field => {
            $('#' + field).on('blur', function() {
                const value = $(this).val();
                $.ajax({
                    url: '{{ route("screening.updateDonorCollectionFieldcj") }}',
                    method: 'POST',
                    data: {
                        field: field,
                        value: value,
                        donorId: $('#donor_id').val(),
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        console.log(response.message);
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                    }
                });
            });
        });
    });
</script>
<script>
    function applyDeferrals() {
        $.ajax({
            url: "{{ route('phlebotomy.changeDeffral') }}",
            type: "POST",
            dataType: "json",
            data: {
                _token: '{{ csrf_token() }}',
                donor_id: $('#donor_id').val()
            },
            success: function(response){
                // console.log(response);
                // location.reload();  
            },
            error: function(xhr, status, error){
                // Handle errors
                console.error(xhr.responseText);
            }
        });
    }

    function createManifest() {
        event.preventDefault(); // Prevent the default action of the anchor tag
            
        var visitorId = $('#visitorId').val();
        $.ajax({
            url: "{{ route('screening.manifestidcreate') }}",
            type: "GET",
            dataType: "json",
            data: {
                _token: '{{ csrf_token() }}',
                visitorId: visitorId,  // Include donorId in the data
            },
            beforeSend : function(){
                loaderShow();
            },
            success: function(response){
                loaderShow(1);
                // Handle the response from the server
                // console.log(response);
            },
            error: function(xhr, status, error){
                loaderShow(1);
                // Handle errors
                console.error(xhr.responseText);
            }
        });
    }
</script>
<script>
    $(document).ready(function () {
        // Attach a change event listener to the checkbox
        $('#acknowledgement_required1').change(function () {
            // Check if the checkbox is checked
            var isChecked = $(this).is(':checked');

            // Prepare data to be sent in the AJAX request
            var requestData = {
                'acknowledgement_required': isChecked ? 1 : 0
            };
            var donorId = $('#donor_id').val();
            // console.log(donorId);
            // Make the AJAX call
            $.ajax({
                url: '{{ route('donor.acknowledgementrequired') }}', // Replace with your actual AJAX endpoint
                type: 'POST',
                data: {
                        _token: '{{ csrf_token() }}',
                        donor_id: donorId,  // Include donorId in the data
                        requestData: requestData,
                    },
                success: function (response) {
                    // Handle the success response
                    // console.log(response);

                    // Show a success message
                    alert('Record updated successfully');

                    // Reload the page
                    location.reload();
                },
                error: function (error) {
                    // Handle the error response
                    console.error(error);

                    // Show an error message
                    alert('Error updating record');

                    // Optionally, reload the page on error
                    // location.reload();
                }
            });
        });
    });
</script>

<script type="text/javascript">
    $(document).ready(function () {
        var selectedValues = {
            new_super_soft_collection_exceptions: [],
            submitted_collection_events: [],
            new_note: [],
        };

        $('#addValuesBtn1').click(function () {
            var collectionEventId = $('#collection_event').val();
            var collection_notesId = $('#collection_notes').val();
            var superSoftCollectionExceptionId = $('#super_soft_collection_exception').val();
            var note = $('#note').val(); // Add this line to get the value of the "note" field
            var collectionEventName = $('#collection_event option:selected').text();
            var superSoftCollectionExceptionName = $('#super_soft_collection_exception option:selected').text();

            // Add the selected values to the arrays
            selectedValues.new_super_soft_collection_exceptions.push(superSoftCollectionExceptionId);
            selectedValues.submitted_collection_events.push(collectionEventId);
            selectedValues.new_note.push(note); // Add this line to push the note value to the array

            // Display the selected values in the table
            addSelectedValuesToTable(collectionEventName, superSoftCollectionExceptionName, note);
        });

        $('#addValuesBtn').click(function () {
            Swal.fire({
                html: '<h5>Loading...</h5>',
                showConfirmButton: false,
                allowOutsideClick: false,
                allowEscapeKey: false,
            });
            var collectionEventId = $('#collection_event_id').val();
            var superSoftCollectionExceptionId = $('#collection_exceptions').val();

            var note = $('#note').val(); // Add this line to get the value of the "note" field
            var collectionEventName = $('#collection_event_id option:selected').text();
            var superSoftCollectionExceptionName = $('#collection_exceptions option:selected').text();

            // Add the selected values to the arrays
            selectedValues.new_super_soft_collection_exceptions.push(superSoftCollectionExceptionId);
            selectedValues.submitted_collection_events.push(collectionEventId);
            selectedValues.new_note.push(note); // Add this line to push the note value to the array

            // Display the selected values in the table
            addSelectedValuesToTable(collectionEventName, superSoftCollectionExceptionName, note, collectionEventId, superSoftCollectionExceptionId);
        });

        function addSelectedValuesToTable(collectionEventName, superSoftCollectionExceptionName, note, collectionEventId, superSoftCollectionExceptionId) {
            if(collectionEventId != '' && superSoftCollectionExceptionId != '') {
                $.ajax({
                    url: "{{ route('phlebotomy.getData') }}",
                    type: "POST",
                    dataType: "json",
                    data: { 
                        _token: '{{ csrf_token() }}',
                        collectionEventId: collectionEventId,
                        visitId: $('#visitorId').val(),
                        donorId : $('#donor_id').val(),
                        superSoftCollectionExceptionId: superSoftCollectionExceptionId,
                        note : $('#note').val()
                    },
                    success: function(response) {
                        if(response.statusCode == 200) {
                            $('#selectedValuesTable').show();
                            var rowHtml = '<tr class="removecollection'+response.collectionSId+'" >' +
                                '<td><input type="text" class="form-control" value="' + collectionEventName.trim() + '"></td>' +
                                '<td><input type="text" class="form-control" value="' + superSoftCollectionExceptionName.trim() + '"></td>' +
                                '<td><input type="text" class="form-control" value="' + note.trim() + '"></td>' + // Add this line to display the note in the table
                                '<td style="text-align:right !important;font-size:large;"><button type="button" class="btn text-danger removeRowBtn"  style="padding: 0;padding-top: 5px;padding-right: 5px;" data-id="'+response.collectionSId+'" data-collectionid='+response.collectionexceptioneventid+'><i class="fa fa-trash"><i></button></td>' +
                                '</tr>';

                            $('#selectedValuesBody').append(rowHtml);
                        
                            var rowHtml = `
                                <tr class="removecollection` + response.collectionSId + `">
                                    <td colspan="4">
                                        <div class="accordion" id="accordion` + response.collectionSId + `">
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="headingSOP` + response.collectionSId + `">
                                                    <button class="accordion-button text-black bg-transparent"  style="box-shadow:none;" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSOP` + response.collectionSId + `" aria-expanded="false" aria-controls="collapseSOP` + response.collectionSId + `">
                                                        <h1>SOP</h1>
                                                    </button>
                                                </h2>
                                                <div id="collapseSOP` + response.collectionSId + `" class="accordion-collapse collapse" aria-labelledby="headingSOP` + response.collectionSId + `" data-bs-parent="#accordion` + response.collectionSId + `">
                                                    <div class="accordion-body" style="overflow:scroll; height:500px">
                                                        `;
                                                        if (response.collectionExceptions[0]['form_id'] !== '' && response.collectionExceptions[0]['form_id'] !== null) {
                                                            var formId = response.collectionExceptions[0]['form_id'];
                                                            var src = "{{ url('admin/forms/') }}/" + formId + '/' + '{{$visitId}}';
                                                            rowHtml += `<iframe src="` + src + `" scrolling="yes" frameborder="0" style="border: none; width: 100%; height: 100%;"></iframe>`;
                                                        } else {
                                                            rowHtml += `No SOP Available`;
                                                        }
                                rowHtml += `
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="headingTasks` + response.collectionSId + `">
                                                    <button class="accordion-button text-black bg-transparent"  style="box-shadow:none;" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTasks` + response.collectionSId + `" aria-expanded="false" aria-controls="collapseTasks` + response.collectionSId + `">
                                                        <h1>Tasks</h1>
                                                    </button>
                                                </h2>
                                                <div id="collapseTasks` + response.collectionSId + `" class="accordion-collapse collapse" aria-labelledby="headingTasks` + response.collectionSId + `" data-bs-parent="#accordion` + response.collectionSId + `">
                                                    <div class="accordion-body" style="overflow:scroll; height:500px">
                                                        `;
                                                        if (typeof response.allExceptionstasks['task'] !== 'undefined') {
                                                            for (var key in response.allExceptionstasks['task']) {
                                                                if (response.allExceptionstasks['task'].hasOwnProperty(key)) {
                                                                    var value = response.allExceptionstasks['task'][key];
                                                                    if (typeof value[0] !== 'undefined') {
                                                                        rowHtml += `Task Name: ` + value[0].name;

                                                                        if (value[0].form_id !== '') {
                                                                            var formId = value[0].form_id;
                                                                            var src = "{{ url('admin/forms/') }}/" + formId;
                                                                            rowHtml += `<iframe src="` + src + `" scrolling="yes" frameborder="0" style="border: none; width: 100%; height: 100%;"></iframe><hr />`;
                                                                        }
                                                                    }
                                                                }
                                                            }
                                                        } else {
                                                            rowHtml += `No tasks found`;
                                                        }
                                rowHtml += `
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>`;
                            $('#selectedValuesBody').append(rowHtml);
                            //$('body iframe section').css({'overflow': 'scroll', 'height' : '100%'});
                            Swal.close();
                        } else {
                            Swal.close();
                            Swal.fire(response.message);
                        }
                    },
                    error: function(xhr, status, error){
                        console.error(xhr.responseText);
                    }
                }); 
            } else {
                Swal.close();
                Swal.fire("Please select 'Collection Event' or 'Collection Exception'!");
            }
        }

        // Add an event listener to the remove buttons
        $(document).ready(function() {
            $('body').on('click', '.removeRowBtn', function () {
                var id = $(this).data('id');
                var collectionid = $(this).data('collectionid');

                Swal.fire({
                    title: "Are you sure?",
                    text: "Once deleted, you will not be able to recover this record!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes, delete it!",
                    cancelButtonText: "No, keep it"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '{{url("admin/remove_collection_screening")}}',
                            data : {id : id, collectioneventid : collectionid},
                            type: 'POST',
                            beforeSend: function() {
                                loaderShow();
                            },
                            success: function(response) {
                                $('.removecollection' + id).remove();
                                loaderShow(1);
                                Swal.fire(
                                    "Deleted!",
                                    "Your record has been deleted.",
                                    "success"
                                );
                            },
                            error: function() {
                                loaderShow(1);
                                Swal.fire(
                                    "Error!",
                                    "Something went wrong.",
                                    "error"
                                );
                            }
                        });
                    }
                });
            });
        });

        $('form').submit(function () {
            // Remove previously added hidden fields
            $('input[name^="new_super_soft_collection_exceptions"]').remove();
            $('input[name^="submitted_collection_events"]').remove();

            // Attach the arrays to the form data before submission
            for (var i = 0; i < selectedValues.new_super_soft_collection_exceptions.length; i++) {
                // $(this).append('<input type="hidden" name="new_super_soft_collection_exceptions[]" value="' + selectedValues.new_super_soft_collection_exceptions[i] + '">');
                // $(this).append('<input type="hidden" name="submitted_collection_events[]" value="' + selectedValues.submitted_collection_events[i] + '">');
                // $(this).append('<input type="hidden" name="new_note[]" value="' + selectedValues.new_note[i] + '">');
            }

            $('#selectedValuesTable tbody tr').each(function() {
                $(this).find('td').each(function(j) {
                    var cellValue = $(this).find('input').val();
                    if (j === 0) {
                        $(this).append('<input type="hidden" name="submitted_collection_events[]" value="' + cellValue + '">');
                    } else if (j === 1) {
                        $(this).append('<input type="hidden" name="new_super_soft_collection_exceptions[]" value="' + cellValue + '">');
                    } else if (j === 2) {
                        $(this).append('<input type="hidden" name="new_note[]" value="' + cellValue + '">');
                    }
                });
            });
            // Continue with the form submission
            return true;
        });
    });


</script>

<!-- <script type="text/javascript">
   $(document).ready(function () {
        var selectedValues = {
            new_super_soft_collection_exceptions: [],
            submitted_collection_events: []
        };

        $('#addValuesBtn').click(function () {
            var collectionEvent = $('#collection_event option:selected').text();
            var superSoftCollectionException = $('#super_soft_collection_exception option:selected').text();

            // Add the selected values to the arrays
            selectedValues.new_super_soft_collection_exceptions.push(superSoftCollectionException);
            selectedValues.submitted_collection_events.push(collectionEvent);

            // Display the selected values in the table
            addSelectedValuesToTable();
        });

        function addSelectedValuesToTable() {
            $('#selectedValuesTable').show();

            // Clear existing rows
            $('#selectedValuesBody').empty();

            // Append the selected values to the table with a remove button
            for (var i = 0; i < selectedValues.new_super_soft_collection_exceptions.length; i++) {
                var rowHtml = '<tr>' +
                    '<td><input type="text" class="form-control" value="' + selectedValues.submitted_collection_events[i] + '" readonly></td>' +
                    '<td><input type="text" class="form-control" value="' + selectedValues.new_super_soft_collection_exceptions[i] + '" readonly></td>' +
                    '<td><button class="fa fa-trash text-danger removeRowBtn"></button></td>' +
                    '</tr>';

                $('#selectedValuesBody').append(rowHtml);
            }

            // Add an event listener to the remove buttons
            $('.removeRowBtn').click(function () {
                // Find the index of the clicked row
                var index = $(this).closest('tr').index();

                // Remove the corresponding values from the arrays
                selectedValues.new_super_soft_collection_exceptions.splice(index, 1);
                selectedValues.submitted_collection_events.splice(index, 1);

                // Redraw the table
                addSelectedValuesToTable();
            });
        }

        $('form').submit(function () {
            // Remove previously added hidden fields
            $('input[name^="new_super_soft_collection_exceptions"]').remove();
            $('input[name^="submitted_collection_events"]').remove();

            // Attach the arrays to the form data before submission
            for (var i = 0; i < selectedValues.new_super_soft_collection_exceptions.length; i++) {
                $(this).append('<input type="hidden" name="new_super_soft_collection_exceptions[]" value="' + selectedValues.new_super_soft_collection_exceptions[i] + '">');
                $(this).append('<input type="hidden" name="submitted_collection_events[]" value="' + selectedValues.submitted_collection_events[i] + '">');
            }

            // Continue with the form submission
            return true;
        });
    });

</script> -->

<!-- <script>
    $(document).ready(function () {
        // Counter for unique IDs
        var counter = 1;

        // Add an event listener to the icon
        $('#addValuesBtn').click(function () {
            // Get the selected values from the fields
            var collectionEvent = $('#collection_event option:selected').text();
            var superSoftCollectionException = $('#super_soft_collection_exception option:selected').text();

            // Create unique IDs for the new input fields
            var newCollectionEventId = 'new_collection_event_' + counter;
            var newSuperSoftCollectionExceptionId = 'new_super_soft_collection_exception_' + counter;

            // Create new input fields and append them to the container
            var newInputFieldsHtml = '<div class="form-group">' +
                '<label for="' + newCollectionEventId + '">New Collection Event:</label>' +
                '<input type="text" class="form-control" id="' + newCollectionEventId + '" value="' + collectionEvent + '" readonly>' +
                '</div>' +
                '<div class="form-group">' +
                '<label for="' + newSuperSoftCollectionExceptionId + '">New Super Soft Collection Exception:</label>' +
                '<input type="text" class="form-control" id="' + newSuperSoftCollectionExceptionId + '" value="' + superSoftCollectionException + '" readonly>' +
                '</div>';

            $('#dynamicInputFieldsContainer').append(newInputFieldsHtml);

            // Show the dynamic input fields container
            $('#dynamicInputFieldsContainer').show();

            // Add the selected values to the table
            addSelectedValuesToTable(newCollectionEventId, newSuperSoftCollectionExceptionId);

            // Increment the counter for unique IDs
            counter++;
        });

        // Function to add selected values to the table
        function addSelectedValuesToTable(collectionEventId, superSoftCollectionExceptionId) {
            // Show the table if hidden
            $('#selectedValuesTable').show();

            // Append the selected values to the table with a remove button
            var rowHtml = '<tr><td><input type="text" class="form-control" value="' + $('#' + collectionEventId).val() + '" readonly></td>' +
                '<td><input type="text" class="form-control" value="' + $('#' + superSoftCollectionExceptionId).val() + '" readonly></td>' +
                '<td><button class="fa fa-trash text-danger removeRowBtn"></button></td></tr>';

            $('#selectedValuesBody').append(rowHtml);

            // Add an event listener to the remove button
            $('.removeRowBtn').click(function () {
                // Remove the corresponding row
                $(this).closest('tr').remove();

                // Hide the table if no rows are left
                if ($('#selectedValuesBody tr').length === 0) {
                    $('#selectedValuesTable').hide();
                }

                // Remove the corresponding input fields
                $('#' + collectionEventId).parent().remove();
                $('#' + superSoftCollectionExceptionId).parent().remove();
            });
        }
    });
</script> -->

<!-- <script>
    $(document).ready(function () {
        // Add an event listener to the icon
        $('#addValuesBtn').click(function () {
            // Get the selected values from the fields
            var collectionEvent = $('#collection_event option:selected').text();
            var superSoftCollectionException = $('#super_soft_collection_exception option:selected').text();

            // Add the selected values to the table
            addSelectedValuesToTable(collectionEvent, superSoftCollectionException);
        });

        // Function to add selected values to the table
        function addSelectedValuesToTable(collectionEvent, superSoftCollectionException) {
            // Show the table if hidden
            $('#selectedValuesTable').show();

            // Append the selected values to the table with a remove button
            var rowHtml = '<tr><td>' + collectionEvent + '</td><td>' + superSoftCollectionException + '</td><td><button class="fa fa-trash text-danger removeRowBtn "></button></td></tr>';
            $('#selectedValuesBody').append(rowHtml);

            // Add an event listener to the remove button
            $('.removeRowBtn').click(function () {
                // Remove the corresponding row
                $(this).closest('tr').remove();

                if ($('#selectedValuesBody tr').length === 0) {
                    $('#selectedValuesTable').hide();
                }
            });
        }
    });
</script> -->


<!-- <script>
    $(document).ready(function () {
        // Add an event listener to the button
        $('#addValuesBtn').click(function () {
            // Get the selected values from the fields
            var collectionEvent = $('#collection_event option:selected').text();
            var superSoftCollectionException = $('#super_soft_collection_exception option:selected').text();

            // Add the selected values to the table
            addSelectedValuesToTable(collectionEvent, superSoftCollectionException);
            return false;
        });

        // Function to add selected values to the table
        function addSelectedValuesToTable(collectionEvent, superSoftCollectionException) {
            // Show the table if hidden
            $('#selectedValuesTable').show();

            // Append the selected values to the table
            $('#selectedValuesBody').append('<tr><td>' + collectionEvent + '</td><td>' + superSoftCollectionException + '</td></tr>');
        }
    });
</script> -->

<script>
    $(document).ready(function() {
        $('#collection_event_id').change();
    });

    $('#collection_event_id').change(function() {
        var collection_event_id = $(this).val();
        $.ajax({
            url: "{{ route('screening.getSuperSoftCollection') }}",
            type: "POST",
            dataType: "json",
            data: {
                _token: '{{ csrf_token() }}',
                collection_event_id: collection_event_id,
            },
            success: function(response){
                if(response.statusCode == 200) {
                    var select = $('#collection_exceptions');
                    select.empty();
                    
                    $.each(response.data, function(index, item) {
                        select.append('<option value="' + item.id + '">' + item.collection_exception_name + '</option>');
                    });
                }
            },
            error: function(xhr, status, error){
                console.error(xhr.responseText);
            }
        });
    });

    $(document).scannerDetection({
	    timeBeforeScanTest: 200,
	    avgTimeByChar: 100,
    	onComplete: function(barcode, qty){
            $( document.activeElement ).val(barcode)
        }
    });
    $(document).on("click",".editanswer",function(){
        var id=$(this).data('id');
        $("#comments_"+id).removeClass('d-none');
    });
</script>

<script>
    $(document).ready(function(){
        openme();
        function openme() {
            var accordions = document.querySelectorAll('.accordion');
            accordions.forEach(function(accordion) {
                accordion.addEventListener('click', function(event) {
                    var target = event.target;
                    if (!target.classList.contains('accordion-header')) return;

                    var item = target.closest('.accordion-item');
                    if (!item) return;

                    var allContents = accordion.querySelectorAll('.accordion-content');
                    allContents.forEach(function(otherContent) {
                        if (otherContent !== content && otherContent.style.display === 'block') {
                            otherContent.style.display = 'none';
                        }
                    });

                    var content = item.querySelector('.accordion-content');
                    if (content.style.display === 'block') {
                        content.style.display = 'none';
                    } else {
                        content.style.display = 'block';
                    }
                });
            });
        }
        
    //   var accordions = document.querySelectorAll('.accordion');

    //   accordions.forEach(function(accordion) {
    //     var items = accordion.querySelectorAll('.accordion-item');

    //     items.forEach(function(item) {
    //       var header = item.querySelector('.accordion-header');

    //       header.addEventListener('click', function() {
    //         var content = item.querySelector('.accordion-content');
    //         console.log(content);

    //         if (content.style.display === 'block') {
    //           content.style.display = 'none';
    //         } else {
    //           content.style.display = 'block';
    //         }
    //       });
    //     });
    //   });

        $('#disconnectNameBtn').click(function() {
            $('#end_time').val("{{ date('H:i') }}");
            let name = "{{ Auth::user()->first_name . ' ' . Auth::user()->last_name }}";
            $('#disconnect_name').val(name);
            $('#disconnectName').removeClass('d-none');
            $('#disconnectNameBtn').addClass('d-none');
        });

        $('#startTimer, #restartTimer').click(function(){
            startTimer();
        });

        $('#restrictTimer').click(function(){
            restrictTimer();
        });
        
        function startTimer() {
            $('#restrictTimer').removeClass('unlinked');
            $('#restartTimer').removeClass('unlinked');
            $('#startTimer').addClass('unlinked');
            $('#program_volume').removeAttr('style');
            $('#collected_volume').removeAttr('style');
            $('#actual_volume').removeAttr('style');

            $('#program_volume').removeAttr('readonly');
            $('#collected_volume').removeAttr('readonly');
            $('#actual_volume').removeAttr('readonly');

            $.ajax({
                url: "{{ route('server-time') }}",
                method: 'POST',
                success: function(response) {
                    $('#start_time').val(response.time);
                    function countdown(duration, title, callback) {

                        if (!document.getElementById('blockOverlay')) {
                            const overlay = document.createElement('div');
                            overlay.id = 'blockOverlay';
                            document.body.appendChild(overlay);
                        }

                        // Show the overlay
                        const overlay = document.getElementById('blockOverlay');
                        overlay.style.display = 'block';

                        setTimeout(function() {
                            let timerInterval;
                            Swal.fire({
                                title: title,
                                html: 'Time remaining: <strong></strong>',
                                timer: duration,
                                timerProgressBar: true,
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                                allowEnterKey: false,
                                showConfirmButton: false,
                                didOpen: () => {
                                    const content = Swal.getHtmlContainer();
                                    const strong = content.querySelector('strong');
                                    strong.textContent = Math.ceil(duration / 1000) + ' seconds';

                                    timerInterval = setInterval(() => {
                                        let remainingTime = Swal.getTimerLeft();
                                        if (remainingTime !== undefined) {
                                            remainingTime = Math.ceil(remainingTime / 1000);
                                            if (remainingTime >= 0) {
                                                strong.textContent = remainingTime + ' seconds';
                                            } else {
                                                strong.textContent = '0 seconds';
                                            }
                                        } else {
                                            // When timer is undefined or not accessible
                                            strong.textContent = '0 seconds';
                                            clearInterval(timerInterval);
                                        }
                                    }, 1000);
                                },
                                willClose: () => {
                                    clearInterval(timerInterval);
                                    overlay.style.display = 'none'; // Hide the overlay
                                    if (callback) callback();
                                }
                            });
                        }, 1000);
                        
                    }

                    countdown(5000, 'Start In', () => {
                        countdown(30000, 'Scrub time', () => {
                            countdown(30000, 'Dry time', () => {
                                console.log('Dry time completed');
                            });
                        });
                    });
                },
                error: function() {
                    $('#serverTime').text('Failed to get server time.');
                }
            });
        }

        function restrictTimer() {
            $.ajax({
                url: "{{ route('server-time') }}",
                method: 'POST',
                success: function(response) {
                    $('#restrict_start_time').val(response.time);

                    Swal.fire({
                        title: "Needle lot number",
                        input: "text",
                        inputAttributes: {
                            autocapitalize: "off"
                        },
                        showCancelButton: true,
                        confirmButtonText: "Submit",
                        showLoaderOnConfirm: true,
                        allowOutsideClick: () => !Swal.isLoading()
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: "{{ route('consumable-items.verify-fields') }}",
                                method: 'POST',
                                data: {
                                    fields: 'needle_lot_number',
                                    value: result.value,
                                    visitId: "{{ $visitId }}"
                                },
                                success: function(response) {
                                    if(response.success == true) {
                                        Swal.fire({
                                            title: 'Verification successful!',
                                            text: 'Click the button to start the timer.',
                                            icon: 'success',
                                            showCancelButton: false,
                                            confirmButtonText: 'Start Timer'
                                        }).then((timerResult) => {
                                            if (timerResult.isConfirmed) {
                                                $('#restrict_needle_lot').val(result.value);
                                                countdown(5000, 'Start In', () => {
                                                    countdown(30000, 'Scrub time', () => {
                                                        countdown(30000, 'Dry time', () => {
                                                            Swal.fire({
                                                                title: 'Enter Arm Used',
                                                                input: 'text',
                                                                inputLabel: 'Arm Used [Left OR Right]',
                                                                showCancelButton: true,
                                                                confirmButtonText: 'Submit',
                                                                preConfirm: (value) => {
                                                                    if (!value) {
                                                                        Swal.showValidationMessage('You need to write something!');
                                                                    } else if(value.toLowerCase() == 'left' || value.toLowerCase() == 'right') {
                                                                        $('#restrict_arm_check').val(value);
                                                                    } else {
                                                                        Swal.showValidationMessage('Wrong value entered!');
                                                                    }
                                                                    return value;
                                                                }
                                                            }).then((result) => {
                                                                if (result.isConfirmed) {
                                                                    console.log('User input:', result.value);
                                                                }
                                                            });
                                                        });
                                                    });
                                                });
                                            }
                                        });
                                    } else {
                                        Swal.fire({
                                            title: 'Error!',
                                            text: 'Verification failed. Please try again.',
                                            icon: 'error',
                                            confirmButtonText: 'Retry'
                                        });
                                    }
                                }
                            });
                        } else {
                            Swal.fire({
                                title: 'Error!',
                                text: 'Something went wrong. Please try again later.',
                                icon: 'error',
                                confirmButtonText: 'Retry'
                            });
                        }
                    });

                    function countdown(duration, title, callback) {
                        setTimeout(function() {
                            let timerInterval;
                            Swal.fire({
                                title: title,
                                html: 'Time remaining: <strong></strong>',
                                timer: duration,
                                timerProgressBar: true,
                                allowOutsideClick: false,
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                                allowEnterKey: false,
                                showConfirmButton: false,
                                didOpen: () => {
                                    const content = Swal.getHtmlContainer();
                                    const strong = content.querySelector('strong');
                                    strong.textContent = Math.ceil(duration / 1000) + ' seconds'; // Set the initial value

                                    timerInterval = setInterval(() => {
                                        let remainingTime = Swal.getTimerLeft();
                                        if (remainingTime !== undefined) {
                                            remainingTime = Math.ceil(remainingTime / 1000);
                                            if (remainingTime >= 0) {
                                                strong.textContent = remainingTime + ' seconds';
                                            } else {
                                                strong.textContent = '0 seconds';
                                            }
                                        } else {
                                            // When timer is undefined or not accessible
                                            strong.textContent = '0 seconds';
                                            clearInterval(timerInterval);
                                        }
                                    }, 1000);
                                },
                                willClose: () => {
                                    clearInterval(timerInterval);
                                    if (callback) callback();
                                }
                            });
                        }, 1000);
                        
                    }
                },
                error: function() {
                    $('#serverTime').text('Failed to get server time.');
                }
            });
        }

        function BleedlabelBlur() {
            var donorId = "{{ ($screening_visitor && $screening_visitor->donor) ? $screening_visitor->donor->id : '' }}";

            $.ajaxSetup({
                headers: {
                    'X-CSRF-Token': '{{ csrf_token() }}'
                }
            });

            $.ajax({
                type: 'POST',
                url: "{{ route('addDonorInventory') }}",
                data: {donorId: donorId, ucn: $('#bleedlabel').val(), 'visitId': '{{ $visitId }}'},
                success: function (response) {
                    console.log(response);
                },
                error: function (error) {
                    console.log(error);
                }
            });
        }
    });
    
    $('.btn_bleed_label_search').one('click', function() {
        var bleedLabel = $(this).closest('.col-md-2').find('.bleed-label');
        if (bleedLabel.prop('readOnly')) {
            return;
        }
        BleedlabelBlur();
        handleBleedLabelEvent(bleedLabel);
    });

    $('.bleed-label').on('blur', function() {
        if ($(this).prop('readOnly')) {
            return;
        }
        BleedlabelBlur();
        handleBleedLabelEvent($(this));
    });

    // Debounce function to delay the execution of a function
    function debounce(func, wait) {
        let timeout;
        return function() {
            const context = this, args = arguments;
            clearTimeout(timeout);
            timeout = setTimeout(function() {
                func.apply(context, args);
            }, wait);
        };
    }

    // Change border color for text inputs when filled
    document.querySelectorAll('.form-control').forEach(input => {
        input.addEventListener('input', function () {
            this.style.borderColor = this.value ? '#0076D6' : ''; // Set or reset border color
        });
    });

    // Change border color for Select2 elements when an option is selected
    $('.form-select').on('change', function () {
        let hasValue = !!$(this).val();
        let select2Element = $(this).next('.select2-container').find('.select2-selection');
        select2Element.css('border-color', hasValue ? '#0076D6' : ''); // Set or reset border color
    });

    $('body').on('click', '#btn_scan_phablotomy', function () {
        if($('#pheblotomy').val() !== ''){
            $('.scan_sample').removeClass('d-none');
            $('#btn_scan_phablotomy').prop('disabled', true);
            needtoscansamples();
        }
        else{
            $('.scan_sample').addClass('d-none');
            $('#btn_scan_phablotomy').prop('disabled', false);
        }
    });

    $('#sampleCollections').on('show.bs.modal', function(){
        needtoscansamples();
    });

    $('.pendingsamples').click(function(){
        var getucn = $('.bleed-label').val();
        var samplename = $('#scansampleforinventory').val();

        $.ajax({
            url : '{{url('admin/cases/scansample')}}?type=phlebotomy',
            method : "POST",
            data : {'ucn' : getucn, 'sample' : samplename, '_token' : '{{csrf_token()}}'},
            beforeSend : function(){
            },
            success : function(){
                needtoscansamples();
            }
        });
    });

    function needtoscansamples(){
        var value = $('body').find('.bleed-label').val();
        $.ajax({
            url : '{{url('admin/cases/sample_movements')}}/'+value+'?type=phlebotomy',
            type : 'GET',
            beforeSend : function (){
                $('#btn_scan_phablotomy').prop('disabled', true);
            },
            success : function(response){
                var confirmedCount = (response.match(/Added/g) || []).length;

                // If "Confirmed" is found 3 times, execute the logic
                if (confirmedCount >= 3) {
                    $('.scan_sample').addClass('d-none');
                }
                $('#needtoscansamples').html(response);
            }
        });
    }
</script>
@endpush