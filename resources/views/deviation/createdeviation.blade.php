@extends('layouts.app')
@section('title')
    Create Deviation
@endsection

@section('content')
    <div class="container-fluid">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>Create Deviation</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('deviation') }}">{{ __('messages.common.back') }}
           </a>
        </div>
        <div class="card">
            <div class="card-body">
            <div class="container mt-5">
            <form action="{{ isset($deviation) ? route('deviation.update', $deviation->id) : route('deviation.store') }}" method="POST">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="" class="form-label">Deviation Date</label>
                            <input type="date" class="form-control" readonly name="deviation_date" id="deviation_date" value="{{ isset($deviation) ? \Carbon\Carbon::parse($deviation->deviation_date)->format('Y-m-d') : \Carbon\Carbon::now()->format('Y-m-d') }}" />
                        </div>

                        <div class="col-md-4">
                            <label for="" class="form-label">Created By</label>
                            <input type="text" class="form-control" readonly value="{{ isset($deviation) ? $deviation->getUser->first_name.' '.$deviation->getUser->last_name : Auth::user()->first_name . ' ' . Auth::user()->last_name }}" />
                        </div>
                        <div class="col-md-4 mt-auto">
                            <label class="form-label mb-0"><input type="checkbox" id="major_devation" {{ isset($deviation) && ($deviation->deviation_category == 'Major CLIA' || $deviation->deviation_category == 'Major') ? 'checked' : '' }}> Major Deviation</label>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="error_code" class="form-label">Error Code</label>
                            <input type="text" id="errorCode" name="error_code" value="{{ isset($deviation) && $deviation->error_code ? str_replace('<br>', ' ', $deviation->error_code) : '' }}" class="form-control">
                        </div>

                        <div class="col-md-6 d-none">
                            <label for="deviation_category" class="form-label">Deviation Category</label>
                            <select class="form-control" v-model="selectedCategory" id="deviation_category" name="deviation_category">
                                <option value="">Select Category</option>
                                <option value="Major" hidden {{ isset($deviation) && $deviation->deviation_category == 'Major' ? 'selected' : '' }}>Major</option>
                                <option value="Minor" {{ isset($deviation) && $deviation->deviation_category == 'Minor' ? 'selected' : '' }}>Minor</option>
                                <option value="Major CLIA" hidden {{ isset($deviation) && $deviation->deviation_category == 'Major CLIA' ? 'selected' : '' }}>Major CLIA</option>
                                <option value="Minor CLIA" {{ isset($deviation) && $deviation->deviation_category == 'Minor CLIA' ? 'selected' : '' }}>Minor CLIA</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="clia_task" class="form-label">CLIA Impact</label>
                            <select class="form-control" id="clia_task" name="clia_task">
                                <option value="">Select CLIA</option>
                                <option value="yes" {{ isset($deviation) && $deviation->clia_task == 'yes' ? 'selected' : '' }}>Yes</option>
                                <option value="no" {{ isset($deviation) && $deviation->clia_task == 'no' ? 'selected' : '' }}>No</option>
                            </select>
                        </div>
                        <div class="col-md-6 mt-4">
                            <label for="visitId" class="form-label">Create deviation for</label>
                            <select class="form-control" id="visitId" name="visitId" required>
                                <option value="">Select VisitId</option>
                                @foreach($visitors as $visitor)
                                    @if(!empty($visitor->donor))
                                        <option value="{{$visitor->visitId}}">({{$visitor->donor->first_name.' '.$visitor->donor->last_name}}) {{$visitor->visitId}}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Investigation Detail -->
                    <div class="mb-3">
                        <label for="investigationDetail" class="form-label">Investigation Detail</label>
                        <textarea class="form-control" id="investigationDetail" name="investigation_detail" rows="3">{{ isset($deviation) ? $deviation->investigation_detail : old('investigation_detail') }}</textarea>
                    </div>

                    <div class="open_mejor_deviation" style="{{ isset($deviation) && ($deviation->deviation_category == 'Major CLIA' || $deviation->deviation_category == 'Major') ? 'display:block;' : 'display:none;' }}">

                        <!-- Root Cause Dropdown -->
                        <div class="mb-4">
                            <label for="rootCause" class="form-label">Select appropriate Root Cause:</label>
                            <select id="rootCause" name="root_cause" class="form-select" onchange="showOtherExplanation(this)" required>
                                <option value="">Select</option>
                                @foreach(Config::get('deviation_options')['root_cause'] as $key => $deviation_options)
                                    <option value="{{$key}}">{{$deviation_options}}</option>
                                @endforeach
                            </select>
                            <div id="previousCapaDropdown"></div>
                        </div>

                        <!-- Other Explanation Field (conditionally displayed) -->
                        <div id="otherExplanation" class="mb-4" style="display: none;">
                            <label for="otherExplanationDetails" class="form-label">Please explain:</label>
                            <textarea id="otherExplanationDetails" name="other_explaination_details" class="form-control" rows="3" disabled></textarea>
                        </div>

                        <!-- Final Product Status Dropdown -->
                        <div class="mb-3">
                            <label for="final_product_status" class="form-label">Final Product Status</label>
                            <select class="form-select" id="final_product_status" name="final_product_status">
                                <option value="destroyed" {{ isset($deviation) && $deviation->final_product_status == 'destroyed' ? 'selected' : '' }}>Destroyed at center</option>
                                <option value="released" {{ isset($deviation) && $deviation->final_product_status == 'released' ? 'selected' : '' }}>Released for distribution</option>
                                <option value="customer_notification" {{ isset($deviation) && $deviation->final_product_status == 'customer_notification' ? 'selected' : '' }}>Customer Notification</option>
                                <option value="other" {{ isset($deviation) && $deviation->final_product_status == 'other' ? 'selected' : '' }}>Other (Multiple Dispositions)</option>
                            </select>
                        </div>

                        <!-- Donor Status Dropdown -->
                        <div class="mb-3">
                            <label for="donor_status" class="form-label">Donor Status</label>
                            <select class="form-select" id="donor_status" name="donor_status">
                                <option value="no_deferral" {{ isset($deviation) && $deviation->donor_status == 'no_deferral' ? 'selected' : '' }}>No Deferral</option>
                                <option value="temporary_deferral" {{ isset($deviation) && $deviation->donor_status == 'temporary_deferral' ? 'selected' : '' }}>Temporary Deferral</option>
                                <option value="permanent_deferral" {{ isset($deviation) && $deviation->donor_status == 'permanent_deferral' ? 'selected' : '' }}>Permanent Deferral</option>
                            </select>
                        </div>

                        <!-- Equipment Status Dropdown -->
                        <div class="mb-3">
                            <label for="equipment_status" class="form-label">Equipment Status</label>
                            <select class="form-select" id="equipment_status" name="equipment_status">
                                <option value="permanently_removed" {{ isset($deviation) && $deviation->equipment_status == 'permanently_removed' ? 'selected' : '' }}>Permanently Removed</option>
                                <option value="returned_to_service" {{ isset($deviation) && $deviation->equipment_status == 'returned_to_service' ? 'selected' : '' }}>Returned to Service</option>
                            </select>
                        </div>

                        <!-- CAPA Requirement Dropdown -->
                        <div class="mb-3">
                            <label for="capa_requirement" class="form-label">CAPA Requirement</label>
                            <select class="form-select" id="capa_requirement" name="capa_requirement">
                                <option value="yes" {{ isset($deviation) && $deviation->capa_requirement == 'yes' ? 'selected' : '' }}>Yes</option>
                                <option value="no" {{ isset($deviation) && $deviation->capa_requirement == 'no' ? 'selected' : '' }}>No</option>
                            </select>
                        </div>

                        <!-- Signoff Dropdown -->
                        <div class="mb-3">
                            <label for="signoff" class="form-label">Signoff</label>
                            <select class="form-select" id="signoff" name="signoff">
                                <option value="work_in_process" {{ isset($deviation) && $deviation->signoff == 'work_in_process' ? 'selected' : '' }}>Work in Process</option>
                                <option value="data_complete" {{ isset($deviation) && $deviation->signoff == 'data_complete' ? 'selected' : '' }}>Data Complete</option>
                            </select>
                        </div>

                        <!-- Employee Error Section -->
                        <div class="mb-3">
                            <h5>Employee Error</h5>
                            <label class="form-label">Did the error occur due to an employee error?</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="employee_error" id="employeeErrorYes" value="yes" {{ isset($deviation) && $deviation->employee_error == 'yes' ? 'checked' : '' }} onchange="handleYesNoSelection(this, 'employeeErrorDetails')">
                                    <label class="form-check-label" for="employeeErrorYes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="employee_error" id="employeeErrorNo" value="no" {{ isset($deviation) && $deviation->employee_error == 'no' ? 'checked' : '' }} onchange="handleYesNoSelection(this, 'employeeErrorDetails')">
                                    <label class="form-check-label" for="employeeErrorNo">No</label>
                                </div>
                            </div>
                            <label for="employeeErrorDetails" class="form-label mt-2">Investigation Details:</label>
                            <textarea id="employeeErrorDetails" name="employee_error_details" class="form-control" rows="3" 
                                {{ isset($deviation) && $deviation->employee_error == 'yes' ? '' : 'disabled' }} 
                                {{ isset($deviation) && $deviation->employee_error == 'yes' ? 'required' : '' }}>{{ isset($deviation) ? $deviation->employee_error_details : old('employee_error_details') }}</textarea>
                        </div>

                        <!-- Product Discrepancy Section -->
                        <div class="mb-3">
                            <h5>Product Discrepancy</h5>
                            <label class="form-label">Did the error occur due to a product discrepancy?</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="product_discrepancy" id="productDiscrepancyYes" value="yes" {{ isset($deviation) && $deviation->product_discrepancy == 'yes' ? 'checked' : '' }} onchange="handleYesNoSelection(this, 'productDiscrepancyDetails')">
                                    <label class="form-check-label" for="productDiscrepancyYes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="product_discrepancy" id="productDiscrepancyNo" value="no" {{ isset($deviation) && $deviation->product_discrepancy == 'no' ? 'checked' : '' }} onchange="handleYesNoSelection(this, 'productDiscrepancyDetails')">
                                    <label class="form-check-label" for="productDiscrepancyNo">No</label>
                                </div>
                            </div>
                            <label for="productDiscrepancyDetails" class="form-label mt-2">Investigation Details:</label>
                            <textarea id="productDiscrepancyDetails" name="product_discrepancy_details" class="form-control" rows="3" 
                                {{ isset($deviation) && $deviation->product_discrepancy == 'yes' ? '' : 'disabled' }} 
                                {{ isset($deviation) && $deviation->product_discrepancy == 'yes' ? 'required' : '' }}>{{ isset($deviation) ? $deviation->product_discrepancy_details : old('product_discrepancy_details') }}</textarea>
                        </div>

                        <!-- Equipment Discrepancy Section -->
                        <div class="mb-3">
                            <h5>Equipment Discrepancy</h5>
                            <label class="form-label">Did the error occur due to equipment discrepancy?</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="equipment_discrepancy" id="equipmentDiscrepancyYes" value="yes" {{ isset($deviation) && $deviation->equipment_discrepancy == 'yes' ? 'checked' : '' }} onchange="handleYesNoSelection(this, 'equipmentDiscrepancyDetails')">
                                    <label class="form-check-label" for="equipmentDiscrepancyYes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="equipment_discrepancy" id="equipmentDiscrepancyNo" value="no" {{ isset($deviation) && $deviation->equipment_discrepancy == 'no' ? 'checked' : '' }} onchange="handleYesNoSelection(this, 'equipmentDiscrepancyDetails')">
                                    <label class="form-check-label" for="equipmentDiscrepancyNo">No</label>
                                </div>
                            </div>
                            <label for="equipmentDiscrepancyDetails" class="form-label mt-2">Investigation Details:</label>
                            <textarea id="equipmentDiscrepancyDetails" name="equipment_discrepancy_details" class="form-control" rows="3" 
                                {{ isset($deviation) && $deviation->equipment_discrepancy == 'yes' ? '' : 'disabled' }} 
                                {{ isset($deviation) && $deviation->equipment_discrepancy == 'yes' ? 'required' : '' }}>{{ isset($deviation) ? $deviation->equipment_discrepancy_details : old('equipment_discrepancy_details') }}</textarea>
                        </div>

                        <!-- Procedural Discrepancy Section -->
                        <div class="mb-3">
                            <h5>Procedural Discrepancy</h5>
                            <label class="form-label">Did the error occur due to a procedural discrepancy?</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="procedural_discrepancy" id="proceduralDiscrepancyYes" value="yes" {{ isset($deviation) && $deviation->procedural_discrepancy == 'yes' ? 'checked' : '' }} onchange="handleYesNoSelection(this, 'proceduralDiscrepancyDetails')">
                                    <label class="form-check-label" for="proceduralDiscrepancyYes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="procedural_discrepancy" id="proceduralDiscrepancyNo" value="no" {{ isset($deviation) && $deviation->procedural_discrepancy == 'no' ? 'checked' : '' }} onchange="handleYesNoSelection(this, 'proceduralDiscrepancyDetails')">
                                    <label class="form-check-label" for="proceduralDiscrepancyNo">No</label>
                                </div>
                            </div>
                            <label for="proceduralDiscrepancyDetails" class="form-label mt-2">Investigation Details:</label>
                            <textarea id="proceduralDiscrepancyDetails" name="procedural_discrepancy_details" class="form-control" rows="3" 
                                {{ isset($deviation) && $deviation->procedural_discrepancy == 'yes' ? '' : 'disabled' }} 
                                {{ isset($deviation) && $deviation->procedural_discrepancy == 'yes' ? 'required' : '' }}>{{ isset($deviation) ? $deviation->procedural_discrepancy_details : old('procedural_discrepancy_details') }}</textarea>
                        </div>

                        <!-- Other Investigation Details -->
                        <div class="mb-3">
                            <h5>Other Investigation Details</h5>
                            <label for="otherInvestigationDetail" class="form-label">Other Investigation Details:</label>
                            <textarea id="otherInvestigationDetail" name="other_investigation_detail" class="form-control" rows="3">{{ isset($deviation) ? $deviation->other_investigation_detail : old('other_investigation_detail') }}</textarea>
                        </div>
                        
                        <!-- Other Investigation Details -->
                        <div class="mb-3">
                            <label for="capa_prompt_testing" class="form-label"><h5>CAPA PROMPT TESTING</h5></label>
                            <textarea id="capa_prompt_testing" name="capa_prompt_testing" class="form-control" rows="3">{{ isset($deviation) ? $deviation->capa_prompt_testing : old('capa_prompt_testing') }}</textarea>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Submit</button>
            </form>
            </div>
                <!-- <form method="post" action="{{ route('storedeviation') }}">
                    @csrf

                    <div class="row">
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="" class="form-label">Deviation Date</label>
                                <input type="text" class="form-control" readonly value="{{ date('Y-m-d') }}" />
                            </div>

                            <div class="col-md-4">
                                <label for="" class="form-label">Created By</label>
                                <input type="text" class="form-control" readonly value="{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}" />
                            </div>
                            <div class="col-md-4 mt-auto">
                                <label class="form-label mb-0"><input type="checkbox" id="major_devation"> Major Deviation</label>
                            </div>
                        </div>

                        <div class="open_mejor_deviation" style="display:none;">
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="product_impacted" class="form-label">Donor Center Product Impacted?</label>
                                    <select class="form-control" id="product_impacted" name="product_impacted">
                                        <option value="">Donor Center Product Impacted?</option>
                                        <option value="1">Yes</option>
                                        <option value="0">No</option>
                                    </select>
                                </div>

                                <div class="col-md-4" id="ucnDiv" style="display: none;">
                                    <label for="ucn" class="form-label">UCN</label>
                                    <input type="text" class="form-control" id="ucn" name="ucn" />
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="equipment_impacted" class="form-label">Donor Center Equipment Impacted?</label>
                                    <select class="form-control" id="equipment_impacted" name="equipment_impacted">
                                        <option value="">Donor Center Equipment Impacted?</option>
                                        <option value="1">Yes</option>
                                        <option value="0">No</option>
                                    </select>
                                </div>

                                <div class="col-md-4" id="aliasIdDiv" style="display: none;">
                                    <label for="aliasId" class="form-label">Alias ID</label>
                                    <input type="text" class="form-control" id="aliasId" name="aliasId" />
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="product_suitability" class="form-label">Donor Suitability Impacted?</label>
                                    <select class="form-control" id="product_suitability" name="product_suitability">
                                        <option value="">Donor Suitability Impacted?</option>
                                        <option value="1">Yes</option>
                                        <option value="0">No</option>
                                    </select>
                                </div>

                                <div class="col-md-4" id="physcSubDiv" style="display: none;">
                                    <label for="physcSub" class="form-label">Physc Sub</label>
                                    <input type="text" class="form-control" id="physcSub" name="physcSub" />
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="product_safety" class="form-label">Donor Safety Impacted?</label>
                                    <select class="form-control" id="product_safety" name="product_safety">
                                        <option value="">Donor Safety Impacted?</option>
                                        <option value="1">Yes</option>
                                        <option value="0">No</option>
                                    </select>
                                </div>

                                <div class="col-md-4" id="finalReviewDiv" style="display: none;">
                                    <label for="finalReview" class="form-label">Final Review</label>
                                    <input type="text" class="form-control" id="finalReview" name="finalReview" />
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="supersoft_records" class="form-label">TraceLoop Records Need Updated?</label>
                                    <select class="form-control" id="supersoft_records" name="supersoft_records">
                                        <option value="">TraceLoop Records Need Updated?</option>
                                        <option value="1">Yes</option>
                                        <option value="0">No</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="employee_id" class="form-label">Employee Involved</label>
                                    <select class="form-control" id="employee_id" name="employee_id">
                                        <option value="">Select Employee</option>
                                        @foreach($users as $user)
                                            <option value="{{$user->id}}">{{$user->first_name}} {{$user->last_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="error_code" class="form-label">Error Code</label>
                                    <select class="form-control" id="error_code" name="error_code">
                                        <option value="">Select Error Code</option>
                                        <option value="Inventory has Unit State">Inventory has Unit State</option>
                                        <option value="Inventory has Release Status">Inventory has Release Status</option>
                                        <option value="Hold Status">Hold Status</option>
                                        <option value="Hazardous Status">Hazardous Status</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="error_code" class="form-label">Deviation Category</label>
                                    <select class="form-control" id="deviation_category" name="deviation_category">
                                        <option value="">Select Category</option>
                                        <option value="Major CLIA">Major CLIA</option>
                                        <option value="Minor CLIA">Minor CLIA</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="error_code" class="form-label">CLIA Impact</label>
                                    <select class="form-control" id="clia_impact" name="clia_impact">
                                        <option value="">Select CLIA Impact</option>
                                        <option value="Yes">Yes</option>
                                        <option value="No">No</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="immediate_action_taken" class="form-label">Immediate Action Taken</label>
                                <textarea class="form-control" id="immediate_action_taken" name="immediate_action_taken" rows="3"></textarea>
                            </div>
                        </div>

                        <?php /* <div class="mb-3">
                            <label for="resolution_and_validation" class="form-label">Resolution and Validation</label>
                            <textarea class="form-control" id="resolution_and_validation" name="resolution_and_validation" rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="comments" class="form-label">Comments</label>
                            <textarea class="form-control" id="comments" name="comments" rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="qa_review" class="form-label">QA Review</label>
                            <textarea class="form-control" id="qa_review" name="qa_review" rows="3"></textarea>
                        </div> */ ?>                    
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form> -->
            </div>
        </div>
    </div>
@endsection

@push('js-scripts')
    <script>

        document.getElementById('major_devation').addEventListener('change', function() {
            var majorOption = document.querySelector('option[value="Major"]');
            var majorCliaOption = document.querySelector('option[value="Major CLIA"]');
            var minorOption = document.querySelector('option[value="Minor"]');
            var minorCliaOption = document.querySelector('option[value="Minor CLIA"]');
            
            if (this.checked) {
                // Show Major and Major CLIA, hide Minor and Minor CLIA
                majorOption.removeAttribute('hidden');
                majorCliaOption.removeAttribute('hidden');
                minorOption.setAttribute('hidden', 'hidden');
                minorCliaOption.setAttribute('hidden', 'hidden');
                
                // If Minor or Minor CLIA is selected, reset select value
                var select = document.getElementById('deviation_category');
                if (select.value === 'Minor' || select.value === 'Minor CLIA') {
                    select.value = ''; // Reset to default option
                }
            } else {
                // Show Minor and Minor CLIA, hide Major and Major CLIA
                majorOption.setAttribute('hidden', 'hidden');
                majorCliaOption.setAttribute('hidden', 'hidden');
                minorOption.removeAttribute('hidden');
                minorCliaOption.removeAttribute('hidden');
                
                // If Major or Major CLIA is selected, reset select value
                var select = document.getElementById('deviation_category');
                if (select.value === 'Major' || select.value === 'Major CLIA') {
                    select.value = ''; // Reset to default option
                }
            }
        });

        $('#product_impacted').change(function() {
            var value = $(this).val();
            $('#ucnDiv').hide();
            if(value == 1) {
                $('#ucnDiv').show();
            }
        });

        $('#equipment_impacted').change(function() {
            var value = $(this).val();
            $('#aliasIdDiv').hide();
            if(value == 1) {
                $('#aliasIdDiv').show();
            }
        });

        $('#product_suitability').change(function() {
            var value = $(this).val();
            $('#physcSubDiv').hide();
            if(value == 1) {
                $('#physcSubDiv').show();
            }
        });

        $('#product_safety').change(function() {
            var value = $(this).val();
            $('#finalReviewDiv').hide();
            if(value == 1) {
                $('#finalReviewDiv').show();
            }
        });

        $('#major_devation').click(function(){
            if($(this).is(':checked') == true){
                $('.open_mejor_deviation').show();
            }
            else{
                $('.open_mejor_deviation').hide();
            }
        });

        function submitForm(){
            var formSubmitUrl = $('#deviation_update').attr('action');
            $.ajax({
                url : formSubmitUrl,
                type : 'POST',
                data : $('#deviation_update').serialize(),
                success : function(){

                }
            })
        }
    </script>
    <script>
        function toggleRequired(fieldId, condition) {
            const field = document.getElementById(fieldId);
            field.required = condition;
            field.disabled = !condition;
        }

        function handleYesNoSelection(field, detailFieldId) {
            toggleRequired(detailFieldId, field.value === 'yes');
        }

        function showOtherExplanation(field) {
            const otherExplanationField = document.getElementById('otherExplanation');
            otherExplanationField.style.display = field.value === 'Other' ? 'block' : 'none';
            toggleRequired('otherExplanationDetails', field.value === 'Other');
        }

        document.getElementById('rootCause').addEventListener('change', function() {
            var rootCause = this.value;
            var error_code = document.getElementById('errorCode').value;

            if (rootCause) {
                $.ajax({
                    url: '{{ route("deviation.checkPreviousCAPA") }}',
                    type: 'GET',
                    data: { root_cause: rootCause, 'error_code' : error_code },
                    beforeSend : function(){
                        loaderShow();
                    },
                    success: function(response) {
                        loaderShow(1);
                        if (response.exists) {
                            //$('#previousCapaDropdown').html(response.capa_link); // Assuming response provides HTML options.
                            $('#previousCapaDropdown').html('Previous CAPA found form is visible after deviation create'); // Assuming response provides HTML options.
                            //$('button').prop('disabled', true);
                        } else {
                            //$('button').prop('disabled', false);
                            $('#previousCapaDropdown').html('No previous CAPA found');
                        }
                    }
                });
            }
        });
    </script>
@endpush