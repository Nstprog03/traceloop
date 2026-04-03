@extends('layouts.app')
@section('title')
    View Deviation
@endsection
@push('css-style')
<style>
    .signature-pad{
        background-color:#fff;
        border:1px solid #000;
    }
</style>
@endpush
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
            <h1>View Deviation</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('deviation') }}">{{ __('messages.common.back') }}
           </a>
        </div>
        <div class="card">
            <div class="card-body">
            <div class="container mt-5">
                <form id="deviation_update" action="{{ isset($deviation) ? route('deviation.update', $deviation->id) : route('deviation.store') }}" method="POST">
                    @csrf
                    @if(isset($deviation))
                        @method('PUT')
                    @endif

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="" class="form-label">Deviation Date</label>
                            <input type="date" class="form-control" readonly name="deviation_date" id="deviation_date" value="{{ isset($deviation) ? \Carbon\Carbon::parse($deviation->deviation_date)->format('Y-m-d') : \Carbon\Carbon::now()->format('Y-m-d') }}" />
                        </div>

                        <div class="col-md-4">
                            <label for="" class="form-label">Created By</label>
                            <input type="text" class="form-control" readonly value="{{ isset($deviation) ? $deviation->getUser->first_name.' '.$deviation->getUser->last_name : Auth::user()->first_name . ' ' . Auth::user()->last_name }}" />
                        </div>
                        <!-- <div class="col-md-4 mt-auto">
                            <label class="form-label mb-0"><input type="checkbox" id="major_devation" {{ isset($deviation) && ($deviation->deviation_category == 'Major CLIA' || $deviation->deviation_category == 'Major') ? 'checked' : '' }}> Major Deviation</label>
                        </div> -->
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="error_code" class="form-label">Error Code</label>
                            <input type="text" name="error_code" value="{{ isset($deviation) && $deviation->error_code ? str_replace('<br>', ' ', $deviation->error_code) : '' }}" class="form-control">
                        </div>

                        <div class="col-md-6 d-none">
                            <label for="deviation_category" class="form-label">Deviation Category</label>
                            <select class="form-control" v-model="selectedCategory" id="deviation_category" name="deviation_category">
                                <option value="">Select Category</option>
                                @if(stripos($deviation->deviation_category, 'Major') === 0)<option value="Major" {{ isset($deviation) && $deviation->deviation_category == 'Major' ? 'selected' : '' }}>Major</option>@endif
                                @if(stripos($deviation->deviation_category, 'Minor') === 0)<option value="Minor" {{ isset($deviation) && $deviation->deviation_category == 'Minor' ? 'selected' : '' }}>Minor</option>@endif
                                @if(stripos($deviation->deviation_category, 'Major') === 0)<option value="Major CLIA" {{ isset($deviation) && $deviation->deviation_category == 'Major CLIA' ? 'selected' : '' }}>Major CLIA</option>@endif
                                @if(stripos($deviation->deviation_category, 'Minor') === 0)<option value="Minor CLIA" {{ isset($deviation) && $deviation->deviation_category == 'Minor CLIA' ? 'selected' : '' }}>Minor CLIA</option>@endif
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
                                <?php
                                $root_cause_val = '';
                                if(isset($deviation) && $deviation->root_cause){
                                    $root_cause_val = $deviation->root_cause;
                                }
                                ?>
                                @foreach(Config::get('deviation_options')['root_cause'] as $key => $deviation_options)
                                    <option value="{{$key}}" {{($key == $root_cause_val) ? 'selected="selected"' : ''}}>{{$deviation_options}}</option>
                                @endforeach
                            </select>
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
                    
                    <!-- <button type="submit" class="btn btn-primary">Submit</button> -->
                </form>

                <!-- ChatGPT button -->
                @if(isset($deviation) && ($deviation->deviation_category == 'Major CLIA' || $deviation->deviation_category == 'Major'))
                    @if(!isset($deviation->fetchSubmittedForm->is_submitted))
                    <div class="mb-3">
                        @if(!isset($deviation->fetchSubmittedForm->is_submitted))<button type="button" id="ask_chatgpt" data-check="{{!empty($deviation->chatgpt_response) ? 'second' : 'first'}}" class="btn btn-primary">SuperAI Generator &nbsp;<i class="fa fa-message"></i></button>@endif
                            @if(empty($deviation->chatgpt_response))
                                <script> setTimeout(function(){
                                    document.getElementById('ask_chatgpt').click();
                                }, 1000) </script>
                            @endif
                        <div id="answer_display" style="font-size:20px;" class="mt-5">{!! view('deviation.chatgpt_response', compact('checkformExist')) !!}</div>
                    </div>
                    @else
                    @php 
                    $fetchCapaForm = App\Models\CapaFormsSubmitted::where('deviations_second_id', $deviation->id)->first();
                    $capaForms = App\Models\CapaFormsSubmittedValues::where('capa_forms_submitted_id', $fetchCapaForm->id)->pluck('field_value', 'field_id')->toArray();
                    @endphp
                        {!!view('deviation.submitted_form', compact('capaForms', 'checkformExist'))!!}
                    @endif
                @endif
                <!-- Launch Approvals -->
                <!-- <div class="mb-3">
                    <label for="launch_approval_management" class="form-label">Launch Approvals</label>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Management First</th>
                                <th>LP if CLIA Impact</th>
                                <th>Quality Review</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Approve/Reject with Notes</td>
                                <td>Approve/Reject with Notes</td>
                                <td>Approve and Close Deviation</td>
                            </tr>
                        </tbody>
                    </table>
                </div> -->
                <div class="card">
                    <div class="card-body">
                    @if(!empty($collectionexceptionissuedetails->forms_id))
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th style="width: 100%;">SOP</th>
                                            <!-- <th style="width: 15%;">Status</th> -->
                                            <!-- <th style="text-align-last: center;">Form</th> -->
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <iframe src="{{ route('forms.show', ['form' => $collectionexceptionissuedetails->forms_id, 'visitid' => $collectionexceptionissuedetails->visitId]) }}" 
                                                    scrolling="yes" 
                                                    frameborder="0" 
                                                    style="border: none; width: 100%; height: 100%; min-height: 500px; overflow: auto;">
                                                </iframe>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @else
                        <h1>No SOP Found!</h1>
                        @endif
                        <div class="row">
                            <div class="col-md-12">
                                <h4>Task IDs and Statuses:</h4>
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th style="width: 100%;">Task Name</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @for($i = 1; $i <= 10; $i++)
                                        @if(!empty($issueCollectionException))
                                        @if($issueCollectionException["task_id_$i"])
                                            @foreach($tasks as $task)
                                            @if($task->id == $issueCollectionException["task_id_$i"])
                                                <tr>
                                                <td>

                                                    {{ $task["name"] }}
                                                    @if(!empty($task['form_id']))
                                                    <hr />
                                                    @if(empty($task->mapping) || empty($task->mapping->form_submission_id))
                                                        <iframe src="{{ url('admin/forms/').'/'.$task['form_id'] }}/tasks/{{ $donorcollection->id }}-{{ $task->id }}-{{ $deviation->collection_exception_id }}" scrolling="yes"  frameborder="0" style="border: none; width: 100%; height:300px;max-height: 500px;"></iframe>
                                                    @else
                                                        <iframe src="{{ route('forms.show_single', $task->form_id) }}" scrolling="yes"  frameborder="0" style="border: none; width: 100%; height:300px;max-height: 500px;"></iframe>
                                                    @endif
                                                    @endif

                                                </td>
                                                <!-- <td> -->
                                                    <!-- <span class="pass-label">Pass</span>  -->
                                                    <!-- <button class="btn btn-success">Mark as done</button> -->
                                                <!-- </td> -->
                                                </tr>
                                            @endif
                                            @endforeach
                                        @endif
                                        @endif
                                    @endfor
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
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

        /* document.getElementById('major_devation').addEventListener('change', function() {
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
        }); */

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

        $('#ask_chatgpt').click(function(){
            var question = $('input[name="error_code"]').val();
            var check_gpt = $(this).attr('data-check');

            submitForm();

            if(check_gpt === 'second'){
                Swal.fire({
                    title: 'Select an Action',
                    html: `
                        <div>
                            <label>
                                <input type="radio" name="action" value="new_response" style="margin-right: 5px;">
                                Create New Response
                            </label>
                            <br>
                            <label>
                                <input type="radio" name="action" value="add_inputs" style="margin-right: 5px;">
                                Add Inputs to Existing
                            </label>
                        </div>
                    `,
                    showCancelButton: true,
                    confirmButtonText: 'Proceed',
                    cancelButtonText: 'Cancel',
                    preConfirm: () => {
                        var selectedOption = document.querySelector('input[name="action"]:checked');
                        if (!selectedOption) {
                            Swal.showValidationMessage('Please select an action');
                        }
                        return selectedOption ? selectedOption.value : null;
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#ask_chatgpt').prop('disabled', true);
                        loaderShow();
                        var action = result.value;
                        $.ajax({
                            url: '{{route('ask-chatgpt')}}',
                            type: 'POST',
                            data: {
                                deviation_id : '{{$deviation->id}}',
                                check_content : result.value,
                                _token: $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                if(response.error){
                                    //alert(response.error);
                                }
                                else{
                                    loaderShow(1);
                                    $('#answer_display').empty().html(response);
                                    $('#ask_chatgpt').prop('disabled', false);
                                    signaturePad();
                                }
                            },
                            complete: function() {
                                $('#ask_chatgpt').prop('disabled', false);
                                loaderShow(1);
                            }
                        });
                    }
                });
            }
            else{
                $('#ask_chatgpt').prop('disabled', true);
                loaderShow();
                $.ajax({
                    url: '{{route('ask-chatgpt')}}',
                    type: 'POST',
                    data: {
                        deviation_id : '{{$deviation->id}}',
                        check_content : 'new_response',
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if(response.error){
                            //alert(response.error);
                        }
                        else{
                            loaderShow(1);
                            $('#answer_display').empty().html(response);
                            $('#ask_chatgpt').prop('disabled', false);
                            $('#ask_chatgpt').attr('data-check', 'second');
                            signaturePad();
                        }
                    },
                    complete: function() {
                        $('#ask_chatgpt').prop('disabled', false);
                        $('#ask_chatgpt').attr('data-check', 'second');
                        loaderShow(1);
                    }
                });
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
    </script>
    <script>
        signaturePad();
        function signaturePad(){
            (function() {
                window.requestAnimFrame = (function(callback) {
                    return window.requestAnimationFrame ||
                            window.webkitRequestAnimationFrame ||
                            window.mozRequestAnimationFrame ||
                            window.oRequestAnimationFrame ||
                            window.msRequestAnimaitonFrame ||
                            function(callback) {
                                window.setTimeout(callback, 1000 / 60);
                            };
                })();

                var canvasSecond = document.querySelector(".signature-pad");
                var ctxSecond = canvasSecond.getContext("2d");
                ctxSecond.strokeStyle = "#222222";
                ctxSecond.lineWidth = 4;

                var drawing = false;
                var mousePos = {
                    x: 0,
                    y: 0
                };
                var lastPos = mousePos;

                canvasSecond.addEventListener("mousedown", function(e) {
                    drawing = true;
                    lastPos = getMousePos(canvasSecond, e);
                }, false);

                canvasSecond.addEventListener("mouseup", function(e) {
                    drawing = false;
                }, false);

                canvasSecond.addEventListener("mousemove", function(e) {
                    mousePos = getMousePos(canvasSecond, e);
                }, false);

                // Add touch event support for mobile
                canvasSecond.addEventListener("touchstart", function(e) {

                }, false);

                canvasSecond.addEventListener("touchmove", function(e) {
                    var touch = e.touches[0];
                    var me = new MouseEvent("mousemove", {
                        clientX: touch.clientX,
                        clientY: touch.clientY
                    });
                    canvasSecond.dispatchEvent(me);
                }, false);

                canvasSecond.addEventListener("touchstart", function(e) {
                    mousePos = getTouchPos(canvasSecond, e);
                    var touch = e.touches[0];
                    var me = new MouseEvent("mousedown", {
                        clientX: touch.clientX,
                        clientY: touch.clientY
                    });
                    canvasSecond.dispatchEvent(me);
                }, false);

                canvasSecond.addEventListener("touchend", function(e) {
                    var me = new MouseEvent("mouseup", {});
                    canvasSecond.dispatchEvent(me);
                }, false);

                function getMousePos(canvasSecondDom, mouseEvent) {
                    var rect = canvasSecondDom.getBoundingClientRect();
                    return {
                        x: mouseEvent.clientX - rect.left,
                        y: mouseEvent.clientY - rect.top
                    }
                }

                function getTouchPos(canvasSecondDom, touchEvent) {
                    var rect = canvasSecondDom.getBoundingClientRect();
                    return {
                        x: touchEvent.touches[0].clientX - rect.left,
                        y: touchEvent.touches[0].clientY - rect.top
                    }
                }

                function renderCanvasSecond() {
                    if (drawing) {
                        ctxSecond.moveTo(lastPos.x, lastPos.y);
                        ctxSecond.lineTo(mousePos.x, mousePos.y);
                        ctxSecond.stroke();
                        lastPos = mousePos;
                    }
                }

                // Prevent scrolling when touching the canvasSecond
                document.body.addEventListener("touchstart", function(e) {
                    if (e.target == canvasSecond) {
                        e.preventDefault();
                    }
                }, false);
                document.body.addEventListener("touchend", function(e) {
                    if (e.target == canvasSecond) {
                        e.preventDefault();
                    }
                }, false);
                document.body.addEventListener("touchmove", function(e) {
                    if (e.target == canvasSecond) {
                        e.preventDefault();
                    }
                }, false);

                (function drawLoop() {
                    requestAnimFrame(drawLoop);
                    renderCanvasSecond();
                })();

                function clearCanvasSecond() {
                    canvasSecond.width = canvasSecond.width;
                }

                // Set up the UI
                var sigText = document.getElementById("sig-dataUrl");
                var sigImage = document.getElementById("sig-image");
            })();
        }
    </script>
@endpush