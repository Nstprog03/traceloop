<style type="text/css">
    .float-right {
        float: right;
        margin-left: 5px;
    }
    .custom-bg {
        background: #d1cfcf !important;
    }
    .form-control[readOnly] {
        background: #d1cfcf !important;
    }
</style>
<link rel="stylesheet" href="{{asset('vendor/wickedpicker/dist/wickedpicker.min.css')}}">
@if(request()->has('show'))
    <p>Show parameter exists in the URL</p>
@endif

<?php
    $bodyParams = App\Models\BodyParameters::first();
?>

@if($screening_visitor->queueStatus->status==4 || $screening_visitor->queueStatus->status==3 || request()->has('show'))
<div class="row">
    <div class="col-md-12">
        <div method="post" id="frm_kisokchange">
        <?php /* <div action="{{ route('donor.changeKisok') }}" method="post" id="frm_kisokchange"> */ ?>
            <h3>Kiosk Questions Reviews</h3>
            <input type="hidden" name="" id="visitId" value="{{ $visitId }}">
            <hr>
            <table class="table table-responsive" id="kisokchange">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Question</th>
                        <th>Donor Answer</th>
                        <th>Switch</th>
                        <th>Deferrable Action</th>
                    </tr>
                </thead>
                <tbody>
                <!-- @if(!empty($data) && count($data) > 0)
                    @foreach($data as $qindex => $question)

                        @if(!empty($question) && count($question->fields) > 0)
                                @php $index = 1; @endphp
                                @foreach($question->fields as $fIndex => $field)
                                @php
                                    $surveyInput = $field->submition ? $field->submition->input : null;
                                    $surveyFormContent = $field->submition ? $field->submition->form_content : null;
                                    $surveyFormFields = $field->submition ? $field->submition->form_fields : null;
                                    $surveyFileRows = $field->submition ? $field->submition->file_rows : null;
                                    $slug = $field ? $field->slug : null;
                                    $submissionId = $field->submition ? $field->submition->id : null;
                                @endphp

                                    <tr style="{{ ($surveyInput=='yes' && !empty($field->deferral)) ?'background-color:#ebcbcb;font-weight:700':''}}">
                                        <td>{{ $field->id }}</td>
                                        <td>{{ $question->question }} {{ $field->input }}</td>
                                        <td>
                                            <input type="radio" disabled data-question_id="{{ $field->id }}" class='yesNoRadio question_{{ $field->id }} @error("answers.{$qindex}{$fIndex}.input") is-invalid @enderror' name="answers[{{$qindex}}{{ $fIndex }}][input]" value="yes"  {{$surveyInput=='yes' ? 'checked=checked':''}} style="height: 13px!important"> Yes
                                            <input type="radio" disabled data-question_id="{{ $field->id }}" class='yesNoRadio question_{{ $field->id }} @error("answers.{$qindex}{$fIndex}.input") is-invalid @enderror' name="answers[{{$qindex}}{{ $fIndex }}][input]" value="no"  {{$surveyInput=='no' ? 'checked=checked':''}} style="height: 13px!important"> No
                                        </td>
                                        <td><a class="editanswer" style="cursor:pointer"  data-id="{{$submissionId}}"><i class="fa fa-edit"></i></a></td>

                                        <td style=" {{ $field->deferral??'' !='' ? 'background-color: yellow;font-weight: 600;':''; }}">{{ $field->deferral??'-' }}</td>
                                    </tr>
                                    <tr id="comments_{{$submissionId}}" class="{{ empty($field->submition->comments) ? 'd-none':''}} ">
                                        <td colspan="1">
                                            <textarea name="comments[{{$submissionId}}]" id="" cols="70"  rows="2" placeholder="Comments">{{$field->submition ? $field->submition->comments : null}}</textarea>
                                        </td>
                                        <td>
                                            <button id="btnReviewkisok" class="btn btn-info text-right">Submit</button>
                                        </td>
                                        <td colspan="1">
                                            <input type="radio" class='yesNoRadio  nurseAnswer1' data-id="{{$submissionId}}"  name="answers[{{$submissionId}}]" value="yes" style="height: 13px!important" {{$field->submition->input_nurse=='yes' ? 'checked=checked':''}}> Yes
                                            <input type="radio" class='yesNoRadio nurseAnswer' name="answers[{{$submissionId}}]" value="no" style="height: 13px!important" {{$field->submition->input_nurse=='no' ? 'checked=checked':''}}> No
                                        </td>
                                    </tr>
                                @php  $index++; @endphp
                                @endforeach
                        @endif
                    @endforeach
                @endif -->
                @php $id = 1; @endphp
                @foreach($submitiondonoransdatas as $submitiondonorans)
                    <tr>
                        <td>{{ $id++ }}</td>
                        <td>
                            {{ $submitiondonorans->questionName }}
                            <input type="text" value="{{ $submitiondonorans->comments }}" class="comments form-control d-none" id="comment_{{ $submitiondonorans->id }}" />
                        </td>
                        <td>
                            <label>
                                <input name="name_{{ $submitiondonorans->id }}" class="answer_{{ $submitiondonorans->id }}" data-id="{{ $submitiondonorans->id }}" type="radio" value="1" disabled {{ $submitiondonorans->input == 'yes' ? 'checked' : '' }}> Yes
                            </label>
                            <label>
                                <input name="name_{{ $submitiondonorans->id }}" class="answer_{{ $submitiondonorans->id }}" data-id="{{ $submitiondonorans->id }}" type="radio" value="0" disabled {{ $submitiondonorans->input == 'no' ? 'checked' : '' }}> No
                            </label>
                        </td>
                        <td>
                            <a href="javascript:void(0)" class="edit_{{ $submitiondonorans->id }}" onclick="changeAnswer('{{ $submitiondonorans->id }}')">
                                <i class="fas fa-pencil"></i>
                            </a>
                        </td>
                        @if(strtolower($submitiondonorans->correct_answer) != $submitiondonorans->input)
                            <td style=" background-color: yellow;font-weight: 600;">
                                {{$submitiondonorans->deferral}}
                            </td>
                            @else
                            <td>
                                -
                            </td>
                        @endif
                    </tr>
                @endforeach
                </tbody>
            </table>
            <!-- <button id="btnReviewkisok" class="btn btn-info text-right">Submit</button> -->
            @if(!request()->has('show'))
            <button class="btn btn-success text-right btnReviewkisokaccept" type="button" data-value="1">Accept</button>
            @endif
            <!-- <button class="btn btn-danger text-right btnReviewkisokaccept" data-value="0">Reject</button> -->
        </div>
    </div>
</div>
@else
    <input type="hidden" name="gender" id="gender" value="{{ $screening_visitor->donor->gender }}" />

    @if( $screening_visitor->donor->acknowledgement_required == true)
        <div class="form-check">
            <?php /* <input type="checkbox" class="form-check-input" id="acknowledgement_required" name="acknowledgement_required" {{ $screening_visitor->donor->acknowledgement_required ? 'checked' : '' }}> */ ?>
            <input type="checkbox" class="form-check-input" id="acknowledgement_required" name="acknowledgement_required">
            <label class="form-check-label" for="acknowledgement_required">Acknowledgement Required</label> @if(!empty($donorNotes->description)) [{{ $donorNotes->description }}] @endif
        </div>
    @endif

    @if(!empty($medical->impairment_acknowledgement) &&
        $screening_visitor->donor->acknowledgement_required == true &&
        $medical->impairment_acknowledgement == "1")
        <div class="col-md-3 mb-5">
            <input type="checkbox" id="staff_acknowledges_impairment" name="staff_acknowledges_impairment" class="form-check-input" required >

            {{ Form::label('staff_acknowledges_impairment', "Staff Acknowledges Donor's Impairment" ,['class' => 'form-label']) }}
            <p>
                @if($screening_visitor->donor->donor_category_text != "" || $screening_visitor->donor->donor_category_text != NULL)
                    {{$screening_visitor->donor->donor_category_text}}
                @else
                    -
                @endif
            </p>
        </div>
    @endif
<br>
<div class="row" id="alias-id-section" @if( $screening_visitor->donor->acknowledgement_required == true) style="display: none;" @endif>
    <!-- <div class="col-md-3 mb-5">
        {{ Form::label('station','STATION (booth/location)'.':' ,['class' => 'form-label required']) }}
        {{ Form::select('station', $station,!empty($medical->station) ? $medical->station : null, ['class' => 'form-select io-select2','required','data-control'=>'select2','placeholder' => 'STATION (booth/location)', !empty($medical->station) ? 'disabled' : '', !empty($medical->station) ? "style='background: #d1cfcf !important;'" : '']) }}
        <input type="hidden" name="" id="visitId" value="{{ $visitId }}">
        <input type="hidden" name="station" id="station" value="{{ !empty($medical->station) ? $medical->station : null }}">
    </div> -->

    <form>

    <div class="col-md-3 mb-5">
        {!! Form::label('station', 'STATION (booth/location):', ['class' => 'form-label required']) !!}
        {!! Form::select('station', $station, !empty($medical->station) ? $medical->station : null, ['class' => 'form-select io-select2', 'required', 'data-control' => 'select2', 'placeholder' => 'STATION (booth/location)', !empty($medical->station) ? 'disabled' : '', !empty($medical->station) ? "style='background: #d1cfcf !important;'" : '']) !!}
        <input type="hidden" name="visitId" id="visitId" value="{{ $visitId }}">
        <input type="hidden" name="station_1" id="station_1" value="{{ !empty($medical->station) ? $medical->station : null }}">
    </div>

    <!-- <div class="col-md-3 mb-5">
    {{ Form::label('CDCS_result','CDCS Check'.':' ,['class' => 'form-label required']) }}
        <div class="input-group">
        {{ Form::text('CDCS_result',!empty($medical->CDCS_result) ? $medical->CDCS_result : null,['class' => 'form-control','placeholder' => 'CDCS Check Result','required']) }}
            <div class="input-group-text">
                <a id="btn_cdcscheck" class="fw-bolder cursor-pointer  text-decoration-none" title="Click to run CDCS check"><i class="fa fa-refresh"></i></a>
            </div>
        </div>
    </div> -->

    <!-- <div class="col-md-3 mb-5">
        {{ Form::label('CDCS_result', 'CDCS Check' . ':', ['class' => 'form-label required']) }}
        <div class="input-group">
            {{ Form::text('CDCS_result', !empty($medical->CDCS_result) ? $medical->CDCS_result : null, ['class' => 'form-control', 'placeholder' => 'CDCS Check Result', 'required']) }}
            <div class="input-group-text">
                <a id="btn_cdcscheck" class="fw-bolder cursor-pointer text-decoration-none" title="Click to run CDCS check"><i class="fa fa-refresh"></i></a>
            </div>
        </div>

        <span id="cdcsMessage" class="text-danger" style="display: none;"></span>
    </div> -->
    <!-- <div class="col-md-3 mb-5">
        {{ Form::label('CDCS_result', 'CDCS Check' . ':', ['class' => 'form-label required']) }}
        <div class="input-group">
            {{ Form::text('CDCS_result', !empty($medical->CDCS_result) ? $medical->CDCS_result : null, ['class' => 'form-control', 'placeholder' => 'CDCS Check Result', 'required']) }}
            <div class="input-group-text">
                <a id="btn_cdcscheck" class="fw-bolder cursor-pointer text-decoration-none" title="Click to run CDCS check"><i class="fa fa-refresh"></i></a>
            </div>
        </div>
        <span id="cdcsMessage" class="text-danger" style="display: none;"></span>
    </div> -->

    <div class="col-md-3 mb-5">
        {{ Form::label('CDCS_result', 'CDCS Check' . ':', ['class' => 'form-label required']) }}
        <div class="input-group">
            {{ Form::text('CDCS_result', !empty($medical->CDCS_result) ? $medical->CDCS_result : null, [
                'class' => 'form-control',
                'placeholder' => 'CDCS Check Result',
                'required',
                'readonly' => 'readonly',
                !empty($medical->CDCS_result) || $queueStatusvisit->status > 5 ? 'disabled' : '',
                'style' => !empty($medical->CDCS_result) || $queueStatusvisit->status > 5 ? 'background: #d1cfcf !important;' : 'background: white !important;'
            ]) }}
            @if(empty($medical->CDCS_result) && $queueStatusvisit->status <= 5)
            <div class="input-group-text">
                <a id="btn_cdcscheck" class="fw-bolder cursor-pointer text-decoration-none" title="Click to run CDCS check">
                    <i class="fa fa-refresh"></i>
                </a>
            </div>
            @endif
        </div>
        <!-- Add a new span element to display the message -->
        <span id="cdcsMessage" class="text-danger" style="display: none;"></span>
    </div>



    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="resultModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="resultModalLabel">CDCS Check Result</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="modalContent">
                        <!-- Content will be dynamically added here -->
                    </div>
                </div>
                <!-- <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div> -->
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-5">
        {{ Form::label('CDCS_data','CDCS Notes'.':' ,['class' => 'form-label']) }}

    </div>
    <!-- <div class="col-md-3 mb-5">
        {{ Form::label('impairment_acknowledgement','Acknowledgement'.':' ,['class' => 'form-label']) }}
        {{ Form::textarea('impairment_acknowledgement',!empty($medical->impairment_acknowledgement) ? $medical->impairment_acknowledgement : null,['class' => 'form-control','placeholder' => 'Acknowledgement Notes','rows'=>'2']) }}
    </div> -->

    <?php /* @if($screening_visitor->donor->acknowledgement_required == 1)
        <div class="col-md-3 mb-5">
            <input type="checkbox" name="staff_acknowledges_impairment" class="form-check-input" required @if(!empty($medical->impairment_acknowledgement) && $medical->impairment_acknowledgement == "1") checked disabled @endif>

            {{ Form::label('staff_acknowledges_impairment', "Staff Acknowledges Donor's Impairment" ,['class' => 'form-label']) }}
            <p>
                @if($screening_visitor->donor->donor_category_text != "" || $screening_visitor->donor->donor_category_text != NULL)
                    {{$screening_visitor->donor->donor_category_text}}
                @else
                    -
                @endif
            </p>
        </div>
    @endif */ ?>


    <div class="col-md-3 mb-5">
        {{ Form::label('appearance_check','Appearance Check'.':', ['class' => 'form-label required']) }}
        <span class="is-valid">
            <div class="mt-2">
                <input class="form-check-input" type="radio" name="appearance_check" value="1"
                    {{ (!empty($medical->appearance_check) && $medical->appearance_check == "1") ? "checked" : "" }}
                    {{ (!empty($medical->appearance_check)) ? "disabled" : "" }}
                    {{ (empty($medical->appearance_check)) ? "required" : "" }}>
                <label class="form-label">Pass</label>&nbsp;&nbsp;
                <input class="form-check-input" type="radio" name="appearance_check" value="2"
                    {{ (!empty($medical->appearance_check) && $medical->appearance_check == "2") ? "checked" : "" }}
                    {{ (!empty($medical->appearance_check)) ? "disabled" : "" }}
                    {{ (empty($medical->appearance_check)) ? "required" : "" }}>
                <label class="form-label">Fail</label>
            </div>
        </span>
    </div>

    <div class="col-md-3 mb-5">
        {{ Form::label('arm_check','Arm Check'.':', ['class' => 'form-label required']) }}
        <span class="is-valid">
            <div class="mt-2">
                <input class="form-check-input" type="radio" name="arm_check" value="1"
                    {{ (!empty($medical->arm_check) && $medical->arm_check == "1") ? "checked" : "" }}
                    {{ (!empty($medical->arm_check)) ? "disabled" : "" }}
                    {{ (empty($medical->arm_check)) ? "required" : "" }}>
                <label class="form-label">Pass</label>&nbsp;&nbsp;
                <input class="form-check-input" type="radio" name="arm_check" value="2"
                    {{ (!empty($medical->arm_check) && $medical->arm_check == "2") ? "checked" : "" }}
                    {{ (!empty($medical->arm_check)) ? "disabled" : "" }}
                    {{ (empty($medical->arm_check)) ? "required" : "" }}>
                <label class="form-label">Fail</label>
            </div>
        </span>
    </div>

    <div class="col-md-3 mb-5">
        {{ Form::label('weight', 'Weight:', ['class' => 'form-label required']) }}
        @if($check_finger_stick_time_field)
        <!-- <a href="javascript:void(0)" id="weightEdit" class="float-right" style="float: right;" onclick="addNote('Weight')">Edit</a>&nbsp; -->
        @endif

        <a href="javascript:void(0)" class="float-right" style="float: right;" onclick="showAddNoteModal()">Range</a>
        <!-- {{ Form::number('weight', !empty($medical->weight) ? $medical->weight : rand(110, 400), ['id' => 'weight', 'required', 'class' => 'form-control', 'placeholder' => 'Weight (110 lbs-400 lbs)', !empty($medical->weight) ? 'readonly' : '', !empty($medical->weight) ? "style='background: #d1cfcf !important;'" : '']) }} -->
        <input type="number"
           name="weight"
           id="weight"
           class="form-control"
           placeholder="Weight (110 lbs-400 lbs)"
           value="{{ isset($medical->weight) ? $medical->weight : '' }}"
           {{ isset($medical->weight) ? 'readonly' : '' }}
           style="{{ isset($medical->weight) ? 'background: #d1cfcf !important;' : '' }}">
    </div>

    <div class="col-md-3 mb-5">
        {{ Form::label('finger_stick_time', 'Finger Stick Time (hh:mm):', ['class' => 'form-label required']) }}
        @if($check_finger_stick_time_field)
        <!-- <a href="javascript:void(0)" id="finger_stick_timeEdit" class="float-right" style="float: right;" onclick="addNote('Finger Stick Time')">Edit</a>&nbsp; -->
        @endif
        <a href="javascript:void(0)" class="float-right" style="float: right;" onclick="showAddNoteModal()">Range</a>
        <input type="text"
           name="finger_stick_time"
           id="finger_stick_time"
           class="form-control"
           placeholder="Finger Stick Time (hh:mm)"
           value="{{ isset($medical->finger_stick_time) ? $medical->finger_stick_time : '' }}"
           {{ (isset($medical->finger_stick_time) && !empty(trim($medical->finger_stick_time))) ? 'readonly' : '' }}
           style="{{ (isset($medical->finger_stick_time) && !empty(trim($medical->finger_stick_time))) ? 'background: #d1cfcf !important;' : '' }}">
    </div>

    <div class="col-md-3 mb-5">
        {{ Form::label('hematocrit', 'Hematocrit:', ['class' => 'form-label required']) }}
        @if($check_hematocrit_field)
        <!-- <a href="javascript:void(0)" id="hematocritEdit" class="float-right" style="float: right;" onclick="addNote('Hematocrit')">Edit</a>&nbsp; -->
        @endif
        <a href="javascript:void(0)" class="float-right" style="float: right;" onclick="showAddNoteModal()">Range</a>
        <!-- {{ Form::number('hematocrit', !empty($medical->hematocrit) ? $medical->hematocrit : rand(39, 54), ['id' => 'hematocrit', 'class' => 'form-control', 'required', 'placeholder' => 'Hematocrit', !empty($medical->hematocrit) ? 'readonly' : '', !empty($medical->hematocrit) ? "style='background: #d1cfcf !important;'" : '']) }} -->
        <input type="number"
           name="hematocrit"
           id="hematocrit"
           class="form-control"
           placeholder="Hematocrit"
           value="{{ isset($medical->hematocrit) ? $medical->hematocrit : '' }}"
           {{ isset($medical->hematocrit) ? 'readonly' : '' }}
           style="{{ isset($medical->hematocrit) ? 'background: #d1cfcf !important;' : '' }}">
    </div>

    <!-- <div class="col-md-3 mb-5">
        {{ Form::label('total_protein','Total Protein'.':' ,['class' => 'form-label required']) }}
        {{ Form::number('total_protein',!empty($medical->total_protein) ? $medical->total_protein : null,['class' => 'form-control','placeholder' => 'g/dL']) }}
    </div> -->
    <!-- <div class="col-md-3 mb-5">
        {{ Form::label('total_protein', 'Total Protein:', ['class' => 'form-label']) }}
        <a href="javascript:void(0)" class="float-right" style="float: right;" onclick="showAddNoteModal()">Range</a>
        {{ Form::number('total_protein', !empty($medical->total_protein) ? $medical->total_protein : null, ['class' => 'form-control', 'placeholder' => 'g/dL', 'step' => '0.01', !empty($medical->total_protein) ? 'readonly' : '', !empty($medical->total_protein) ? "style='background: #d1cfcf !important;'" : '']) }}
    </div>

    <div class="col-md-3 mb-5">
        {{ Form::label('blood_pressure','BP systolic'.':' ,['class' => 'form-label']) }}
        <a href="javascript:void(0)" class="float-right" style="float: right;" onclick="addNote('BP systolic')">Edit</a>&nbsp
        <a href="javascript:void(0)" class="float-right" style="float: right;" onclick="showAddNoteModal()">Range</a>&nbsp&nbsp
        {{ Form::number('blood_pressure',!empty($medical->blood_pressure) ? $medical->blood_pressure : null,['class' => 'form-control','placeholder' => 'mmHG', !empty($medical->blood_pressure) ? 'readonly' : '', !empty($medical->blood_pressure) ? "style='background: #d1cfcf !important;'" : '']) }}
    </div>
    <div class="col-md-3 mb-5">
        {{ Form::label('blood_diastolic','BP Diastolic'.':' ,['class' => 'form-label']) }}
        <a href="javascript:void(0)" class="float-right" style="float: right;" onclick="addNote('BP Diastolic')">Edit</a>&nbsp
        <a href="javascript:void(0)" class="float-right" style="float: right;" onclick="showAddNoteModal()">Range</a>&nbsp&nbsp
        {{ Form::number('blood_diastolic',!empty($medical->blood_diastolic) ? $medical->blood_diastolic : null,['class' => 'form-control','placeholder' => 'mmHG', !empty($medical->blood_diastolic) ? 'readonly' : '', !empty($medical->blood_diastolic) ? "style='background: #d1cfcf !important;'" : '']) }}
    </div> -->

    <div class="col-md-4 mb-5">
        {{ Form::label('total_protein', 'Total Protein:', ['class' => 'form-label required']) }}
        @if($check_total_protein_field)
        <!-- <a href="javascript:void(0)" id="total_proteinEdit" class="float-right" style="float: right;" onclick="addNote('Total Protein')">Edit</a>&nbsp; -->
        @endif
        <a href="javascript:void(0)" class="float-right" style="float: right;" onclick="showAddNoteModal()">Range</a>
        <!-- {{ Form::number('total_protein', !empty($medical->total_protein) ? $medical->total_protein : rand(6, 9), ['id' => 'total_protein', 'required', 'class' => 'form-control', 'placeholder' => 'g/dL', 'step' => '0.01', !empty($medical->total_protein) && $medical->total_protein != 0 ? 'readonly' : '', !empty($medical->total_protein) && $medical->total_protein != 0 ? "style='background: #d1cfcf !important;'" : '']) }} -->
        <input type="number"
           name="total_protein"
           id="total_protein"
           class="form-control"
           placeholder="g/dL"
           step="0.01"
           value="{{ isset($medical->total_protein) && $medical->total_protein != 0 ? $medical->total_protein : '' }}"
           {{ isset($medical->total_protein) && $medical->total_protein != 0 ? 'readonly' : '' }}
           style="{{ isset($medical->total_protein) && $medical->total_protein != 0 ? 'background: #d1cfcf !important;' : '' }}">
    </div>

    <div class="col-md-4 mb-5">
        {{ Form::label('temp', 'Temp:', ['class' => 'form-label required']) }}
        @if($check_temp_field)
        <!-- <a href="javascript:void(0)" id="tempEdit" class="float-right" style="float: right;" onclick="addNote('Temp')">Edit</a>&nbsp; -->
        @endif

        <a href="javascript:void(0)" class="float-right" style="float: right;" onclick="showAddNoteModal()">Range</a>
        <!-- {{ Form::number('temp', !empty($medical->temp) ? $medical->temp : rand(96, 99), ['id' => 'temp', 'class' => 'form-control', 'placeholder' => 'Temp', 'required', 'step' => '0.01', !empty($medical->temp) ? 'readonly' : '', !empty($medical->temp) ? "style='background: #d1cfcf !important;'" : '']) }} -->
        <input type="number"
           name="temp"
           id="temp"
           class="form-control"
           placeholder="Temp"
           step="0.01"
           required
           value="{{ isset($medical->temp) ? $medical->temp : '' }}"
           {{ isset($medical->temp) ? 'readonly' : '' }}
           style="{{ isset($medical->temp) ? 'background: #d1cfcf !important;' : '' }}">
    </div>

    <div class="col-md-4 mb-5 d-none">
        {{ Form::label('ucn', 'UCN:', ['class' => 'form-label required']) }}
        <div class="input-group">
            <input type="text" class="form-label form-control" value="{{ $modifiedCode }}" name="ucn" id="ucn" readonly>
            @if(empty($medical->ucn))
                <!-- <div class="input-group-text"> -->
                    <!-- <a id="btn_UCNgenerate" class="fw-bolder cursor-pointer text-decoration-none" title="Click to Generate UCN"><i class="fas fa-refresh"></i></a> -->
                <!-- </div> -->
            @endif
        </div>
    </div>

    <div class="col-md-3 mb-5">
        {{ Form::label('blood_pressure', 'BP Systolic:', ['class' => 'form-label required']) }}
        @if($check_systolic_field)
        <a href="javascript:void(0)" id="blood_pressureEdit" class="float-right" style="float: right;" onclick="addNote('BP systolic')">Edit</a>&nbsp;
        @endif
        <a href="javascript:void(0)" class="float-right" style="float: right;" onclick="showAddNoteModal()">Range</a>&nbsp;&nbsp;
        <!-- {{ Form::number('blood_pressure', !empty($medical->blood_pressure) ? $medical->blood_pressure : rand(90, 180), [
            'id' => 'blood_pressure',
            'class' => 'form-control' . (!empty($medical->blood_pressure) ? ' custom-bg' : ''),
            'placeholder' => 'mmHG',
            'required' => true,
            !empty($medical->blood_pressure) ? 'readonly' : ''
        ]) }} -->
        <input type="number"
           name="blood_pressure"
           id="blood_pressure"
           class="form-control{{ isset($medical->blood_pressure) ? ' custom-bg' : '' }}"
           placeholder="mmHG"
           required
           value="{{ isset($medical->blood_pressure) ? $medical->blood_pressure : '' }}"
           {{ isset($medical->blood_pressure) ? 'readonly' : '' }}>

    </div>

    <div class="col-md-3 mb-5">
        {{ Form::label('blood_diastolic', 'BP Diastolic:', ['class' => 'form-label required']) }}
        @if($check_diastolic_field)
        <a href="javascript:void(0)" id="blood_diastolicEdit" class="float-right" style="float: right;" onclick="addNote('BP Diastolic')">Edit</a>&nbsp;
        @endif
        <a href="javascript:void(0)" class="float-right" style="float: right;" onclick="showAddNoteModal()">Range</a>&nbsp;&nbsp;
        <!-- {{ Form::number('blood_diastolic', !empty($medical->blood_diastolic) ? $medical->blood_diastolic : rand(50, 100), [
            'id' => 'blood_diastolic',
            'class' => 'form-control' . (!empty($medical->blood_diastolic) ? ' custom-bg' : ''),
            'placeholder' => 'mmHG',
            'required' => true,
            !empty($medical->blood_diastolic) ? 'readonly' : ''
        ]) }} -->
        <input type="number"
           name="blood_diastolic"
           id="blood_diastolic"
           class="form-control{{ isset($medical->blood_diastolic) ? ' custom-bg' : '' }}"
           placeholder="mmHG"
           required
           value="{{ isset($medical->blood_diastolic) ? $medical->blood_diastolic : '' }}"
           {{ isset($medical->blood_diastolic) ? 'readonly' : '' }}>
    </div>

    <!-- <div class="col-md-3 mb-5">
        {{ Form::label('pulse','Pulse'.':' ,['class' => 'form-label']) }}
        <a href="javascript:void(0)" style="float: right;" onclick="addNote('Pulse')">Edit</a>
        {{ Form::number('pulse',!empty($medical->pulse) ? $medical->pulse : null,['class' => 'form-control','placeholder' => 'bpm', !empty($medical->pulse) ? 'readonly' : '', !empty($medical->pulse) ? "style='background: #d1cfcf !important;'" : '']) }}
    </div> -->
    <!-- <div class="col-md-3 mb-5">
        {{ Form::label('pulse', 'Pulse:', ['class' => 'form-label']) }}
        <a href="javascript:void(0)" class="float-right" style="float: right;" onclick="addNote('Pulse')">Edit</a>&nbsp
        <a href="javascript:void(0)" class="float-right" style="float: right;" onclick="showAddNoteModal()">Range</a>&nbsp&nbsp

        {{ Form::number('pulse', !empty($medical->pulse) ? $medical->pulse : null, ['id' => 'pulse', 'class' => 'form-control pulse', 'placeholder' => 'bpm', !empty($medical->pulse) ? 'readonly' : '', !empty($medical->pulse) ? "style='background: #d1cfcf !important;'" : '']) }}
    </div> -->

    <!-- <div class="col-md-3 mb-5">
        {{ Form::label('temp','Temp'.':' ,['class' => 'form-label required']) }}
        {{ Form::number('temp',!empty($medical->temp) ? $medical->temp : null,['class' => 'form-control','placeholder' => 'Temp']) }}
    </div> -->
    <!-- <div class="col-md-3 mb-5">
        {{ Form::label('temp', 'Temp:', ['class' => 'form-label']) }}
        <a href="javascript:void(0)" class="float-right" style="float: right;" onclick="showAddNoteModal()">Range</a>
        {{ Form::number('temp', !empty($medical->temp) ? $medical->temp : null, ['class' => 'form-control', 'placeholder' => 'Temp', 'step' => '0.01', !empty($medical->temp) ? 'readonly' : '', !empty($medical->temp) ? "style='background: #d1cfcf !important;'" : '']) }}
    </div> -->

    <!-- <div class="col-md-3 mb-5">
        {{ Form::label('ucn','UCN'.':' ,['class' => 'form-label required']) }}
        <div class="input-group">

        <input type="text" class="form-label form-control" value="{{$modifiedCode}}" name="ucn" id="ucn" readonly>
            @if(empty($medical->ucn))

            @endif
        </div>
    </div> -->

    <div class="col-md-3 mb-5">
        {{ Form::label('pulse', 'Pulse:', ['class' => 'form-label required']) }}
        @if($check_pulse_field)
            <a href="javascript:void(0)" id="pulseEdit" class="float-right" style="float: right;" onclick="addNote('Pulse')">Edit</a>&nbsp;
        @endif
        <a href="javascript:void(0)" class="float-right" style="float: right;" onclick="showAddNoteModal()">Range</a>&nbsp;&nbsp;
        <!-- {{ Form::number('pulse', !empty($medical->pulse) ? $medical->pulse : rand(50, 100), [
            'id' => 'pulse',
            'class' => 'form-control' . (!empty($medical->pulse) ? ' custom-bg' : ''),
            'placeholder' => 'bpm',
            'required' => true,
            !empty($medical->pulse) ? 'readonly' : ''
        ]) }} -->
        <input type="number"
           name="pulse"
           id="pulse"
           class="form-control{{ isset($medical->pulse) ? ' custom-bg' : '' }}"
           placeholder="bpm"
           required
           value="{{ isset($medical->pulse) ? $medical->pulse : '' }}"
           {{ isset($medical->pulse) ? 'readonly' : '' }}>
    </div>

    <div>
        {{ Form::submit(__('messages.common.save'),['class' => 'btn btn-primary me-2']) }}
        <a href="{{route('queue.index')}}" type="reset"
        class="btn btn-secondary">{{__('messages.common.discard')}}</a>
    </div>
</form>
</div>

<!-- Modal -->
<div class="modal fade" id="showrangeModal" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Body Parameters List</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-5">
                    <table class="table" id="parameterTable2">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Min Range</th>
                                <th>Max Range</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Weight</td>
                                <td>{{$bodyParams->weight_min}} Pounds</td>
                                <td>{{$bodyParams->weight_max}} Pounds</td>
                            </tr>
                            <tr>
                                <td>Hematocrit</td>
                                <td>Male: {{$bodyParams->man_hematocrit_min}}%; Female: {{$bodyParams->woman_hematocrit_min}}%</td>
                                <td>Male: {{$bodyParams->man_hematocrit_max}}%; Female: {{$bodyParams->woman_hematocrit_max}}%</td>
                            </tr>
                            <tr>
                                <td>Pulse</td>
                                <td>{{$bodyParams->pulse_min}} bpm</td>
                                <td>{{$bodyParams->pulse_max}} bpm</td>
                            </tr>
                            <tr>
                                <td>BP Systolic</td>
                                <td>{{$bodyParams->systolic_min}} mmHg</td>
                                <td>{{$bodyParams->systolic_max}} mmHg</td>
                            </tr>
                            <tr>
                                <td>BP Diastolic</td>
                                <td>{{$bodyParams->diastolic_min}} mmHg</td>
                                <td>{{$bodyParams->diastolic_max}} mmHg</td>
                            </tr>
                            <!-- <tr>
                                <td>BP Diastolic</td>
                                <td>6.0 gm%</td>
                                <td>9.0 gm%</td>
                            </tr> -->
                            <tr>
                                <td>Temp</td>
                                <td>{{$bodyParams->temperature_min}} F</td>
                                <td>{{$bodyParams->temperature_max}} F.</td>
                            </tr>
                            <tr>
                                <td>Total Protien</td>
                                <td>{{$bodyParams->total_protein_min}}</td>
                                <td>{{$bodyParams->total_protein_max}} (1 day)</td>
                            </tr>
                            <!-- <tr>
                                <td>BP Diastolic</td>
                                <td>101.5 +2 week</td>
                                <td>101.5 +2 week</td>
                            </tr> -->
                        </tbody>
                    </table>

                    <table class="table d-none" id="parameterTable1">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Min Range</th>
                                <th>Max Range</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Table rows will be dynamically populated here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Structure -->
<div class="modal fade" id="failureModal" tabindex="-1" aria-labelledby="failureModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content text-center">
      <div class="modal-header d-block">
        <div class="mx-auto">
          <i class="fas fa-exclamation-circle fa-5x text-danger"></i>
        </div>
        <h5 class="modal-title mt-3" id="failureModalLabel">VISIT FAILED</h5>
      </div>
      <div class="modal-body">
        <p>ONE DAY TEMPORARY DEFERRAL IS APPLIED.</p>
      </div>
      <div class="modal-footer d-block" style="padding-top: 0px !important;">
        <button type="button" class="btn btn-primary mx-auto" id="modalOkBtn">OK</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="addNoteModal" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Add note for <span id="type"></span> </h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            {{ Form::open(['id' => 'addNote'])}}
            @csrf
            <input type="hidden" name="donor_id" id="donor_id" value="{{ $screening_visitor->donor->id }}" />
            <input type="hidden" name="visit_id" id="visit_id" value="{{ $visitId }}" />
            <input type="hidden" name="field" id="field" value="" />

            <div class="modal-body">
                <div class="mb-5">
                    {{ Form::label('note', 'Note:', ['class' => 'form-label required']) }}
                    <textarea class="form-control" name="note" id="note"></textarea>
                </div>
            </div>
            <div class="modal-footer pt-0">
                {{ Form::button(__('messages.common.save'),['id' => 'submitNote', 'class' => 'btn btn-primary m-0']) }}
                {{ Form::button(__('messages.common.discard'),['class' => 'btn btn-secondary my-0 ms-5 me-0','data-bs-dismiss'=>'modal']) }}
            </div>
            {{ Form::close() }}
        </div>
    </div>
</div>
@endif

@push('js-scripts')
<script src="{{ asset('js/clinic_admin_medical_screening_fields.js') }}"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        function toggleAliasSection() {
            var ackRequiredChecked = $('#acknowledgement_required').is(':checked');
            var staffAckExists = $('#staff_acknowledges_impairment').length > 0;
            var staffAckChecked = $('#staff_acknowledges_impairment').is(':checked');

            if (ackRequiredChecked && (!staffAckExists || (staffAckExists && staffAckChecked))) {
                $('#alias-id-section').show();
            } else {
                $('#alias-id-section').hide();
            }
        }

        // toggleAliasSection();

        $('#acknowledgement_required').change(function() {
            toggleAliasSection();
        });

        if ($('#staff_acknowledges_impairment').length > 0) {
            $('#staff_acknowledges_impairment').change(function() {
                toggleAliasSection();
            });
        }
    });
</script>
<script src="{{asset('vendor/wickedpicker/dist/wickedpicker.min.js')}}"></script>
<script>
    $(document).ready(function () {
        if($('#finger_stick_time').attr('readonly') !== 'readonly'){
            $('#finger_stick_time').wickedpicker();
        }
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
<script>
    $(document).ready(function() {
        // Function to show the modal
        function showFailureModal() {
            $('#failureModal').modal('show');
        }

        // Add event listeners to the radio buttons
        $('input[name="appearance_check"], input[name="arm_check"]').on('change', function() {
            if ($(this).val() == "2") { // Check if 'Fail' is selected
                var visitId = "{{ $visitId }}";
                showFailureModal();
            }
        });

        // Handle the "OK" button click in the modal
        $('#modalOkBtn').on('click', function() {
            var visitId = "{{ $visitId }}";
            $.ajax({
                url: '{{ route("screening.onedaytemporarydeferralmedicalfail") }}', // Replace with your actual endpoint
                method: 'POST',
                data: {
                    visitId: visitId,
                    _token: '{{ csrf_token() }}' // Include CSRF token for security
                },
                success: function(response) {
                    // Redirect to the dashboard
                    window.location.href = '{{ route("admin.dashboard") }}';
                },
                error: function(xhr) {
                    // Handle errors here
                    console.error(xhr.responseText);
                }
            });
        });
    });
</script>





<!-- <script>
    $(document).ready(function() {
        $('#weight').on('blur', function() {
            var weight = $(this).val();
            var visitId = "{{ $visitId }}";
            // console.log("CJ");
            // return false;
            // Perform the AJAX request
            $.ajax({
                url: '{{ route("screening.updateMedicalScreeningcj") }}', // Replace with your actual endpoint
                method: 'POST',
                data: {
                    weight: weight,
                    visitId: visitId,
                    _token: '{{ csrf_token() }}' // Include CSRF token for security
                },
                success: function(response) {
                    // Handle the response here
                    console.log(response);
                },
                error: function(xhr) {
                    // Handle errors here
                    console.error(xhr.responseText);
                }
            });
        });
    });
</script> -->

<!-- <script>
    $(document).ready(function() {
        const visitId = "{{ $visitId }}";
        const fields = ['weight', 'finger_stick_time', 'hematocrit', 'total_protein', 'blood_pressure', 'blood_diastolic', 'pulse', 'temp', 'ucn'];

        $('input[name="appearance_check"]').change(function() {
            ajaxCall('appearance_check', $(this).val(), visitId);
        });

        $('input[name="arm_check"]').change(function() {
            ajaxCall('arm_check', $(this).val(), visitId);
        });

        fields.forEach(field => {
            $('#' + field).on('blur', function() {
                var gender = $('#gender').val();
                const value = $(this).val();

                if(field == 'hematocrit') {
                    if(gender == '1') {
                        if (value < 39 || value > 54) {
                            Swal.fire({
                                title: "Proceed?",
                                text: "Value is outside of acceptable ranges, so you wish to proceed?",
                                icon: "warning",
                                showCancelButton: true,
                                confirmButtonColor: "#3085d6",
                                cancelButtonColor: "#d33",
                                confirmButtonText: "Yes",
                                cancelButtonText: "No"
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    ajaxCall(field, value, visitId, true);
                                }
                            });
                        }
                    } else {
                        if (value < 38 || value > 54) {
                            Swal.fire({
                                title: "Proceed?",
                                text: "Value is outside of acceptable ranges, so you wish to proceed?",
                                icon: "warning",
                                showCancelButton: true,
                                confirmButtonColor: "#3085d6",
                                cancelButtonColor: "#d33",
                                confirmButtonText: "Yes",
                                cancelButtonText: "No"
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    ajaxCall(field, value, visitId, true);
                                }
                            });
                        }
                    }
                } else if(field == 'temp' && (value < 96.0 || value > 99.5)) {
                    Swal.fire({
                        title: "Proceed?",
                        text: "Value is outside of acceptable ranges, so you wish to proceed?",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Yes",
                        cancelButtonText: "No"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            ajaxCall(field, value, visitId, true);
                        }
                    });
                } else if(field == 'blood_pressure' && (value < 90 || value > 180)) {
                    Swal.fire({
                        title: "Proceed?",
                        text: "Value is outside of acceptable ranges, so you wish to proceed?",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Yes",
                        cancelButtonText: "No"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            ajaxCall(field, value, visitId, true);
                        }
                    });
                } else if(field == 'blood_diastolic' && (value < 50 || value > 100)) {
                    Swal.fire({
                        title: "Proceed?",
                        text: "Value is outside of acceptable ranges, so you wish to proceed?",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Yes",
                        cancelButtonText: "No"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            ajaxCall(field, value, visitId, true);
                        }
                    });
                } else if(field == 'pulse' && (value < 50 || value > 100)) {
                    Swal.fire({
                        title: "Proceed?",
                        text: "Value is outside of acceptable ranges, so you wish to proceed?",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Yes",
                        cancelButtonText: "No"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            ajaxCall(field, value, visitId, true);
                        }
                    });
                } else if(field == 'weight' && (value < 110 || value > 400)) {
                    Swal.fire({
                        title: "Proceed?",
                        text: "Value is outside of acceptable ranges, so you wish to proceed?",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Yes",
                        cancelButtonText: "No"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            ajaxCall(field, value, visitId, true);
                        }
                    });
                } else if(field == 'total_protein' && (value < 6 || value > 9)) {
                    Swal.fire({
                        title: "Proceed?",
                        text: "Value is outside of acceptable ranges, so you wish to proceed?",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Yes",
                        cancelButtonText: "No"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            ajaxCall(field, value, visitId, true);
                        }
                    });
                } else {
                    ajaxCall(field, value, visitId);
                }
            });
        });
    });

    function ajaxCall(field, value, visitId, isDeferral = false) {
        $.ajax({
            url: '{{ route("screening.updateMedicalScreeningcj") }}',
            method: 'POST',
            data: {
                field: field,
                value: value,
                visitId: visitId,
                ucn: $('#ucn').val(),
                isDeferral: isDeferral,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                console.log(response.message);
            },
            error: function(xhr) {
                console.error(xhr.responseText);
            }
        });
    }
</script> -->

<script>
    $(document).ready(function() {
        const visitId = "{{ $visitId }}";
        const fields = ['weight', 'finger_stick_time', 'hematocrit', 'total_protein', 'blood_pressure', 'blood_diastolic', 'pulse', 'temp', 'ucn'];

        $('input[name="appearance_check"]').change(function() {
            ajaxCall('appearance_check', $(this).val(), visitId);
        });

        $('input[name="arm_check"]').change(function() {
            ajaxCall('arm_check', $(this).val(), visitId);
        });

        fields.forEach(field => {
            $('#' + field).on('change', function() {
                var gender = $('#gender').val();
                const value = $(this).val();

                if(field == 'hematocrit') {
                    if(gender == '1') {
                        if (value < {{$bodyParams->man_hematocrit_min}} || value > {{$bodyParams->man_hematocrit_max}}) {
                            showAlert(field, value, visitId);
                        } else {
                            ajaxCall(field, value, visitId);
                        }
                    } else {
                        if (value < {{$bodyParams->woman_hematocrit_min}} || value > {{$bodyParams->woman_hematocrit_max}}) {
                            showAlert(field, value, visitId);
                        } else {
                            ajaxCall(field, value, visitId);
                        }
                    }
                } else if(field == 'temp' && (value < {{$bodyParams->temperature_min}} || value > {{$bodyParams->temperature_max}})) {
                    showAlert(field, value, visitId);
                } else if(field == 'blood_pressure' && (value < {{$bodyParams->systolic_min}} || value > {{$bodyParams->systolic_max}})) {
                    showAlert(field, value, visitId);
                } else if(field == 'blood_diastolic' && (value < {{$bodyParams->diastolic_min}} || value > {{$bodyParams->diastolic_max}})) {
                    showAlert(field, value, visitId);
                } else if(field == 'pulse' && (value < {{$bodyParams->pulse_min}} || value > {{$bodyParams->pulse_max}})) {
                    showAlert(field, value, visitId);
                } else if(field == 'weight' && (value < {{$bodyParams->weight_min}} || value > {{$bodyParams->weight_max}})) {
                    showAlert(field, value, visitId);
                } else if(field == 'total_protein' && (value < {{$bodyParams->total_protein_min}} || value > {{$bodyParams->total_protein_max}})) {
                    showAlert(field, value, visitId);
                } else {
                    ajaxCall(field, value, visitId);
                }
            });
        });

        function showAlert(field, value, visitId) {
            if(value !== ''){
                Swal.fire({
                    title: "Proceed?",
                    text: "Value is outside of acceptable ranges, do you wish to proceed?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes",
                    cancelButtonText: "No"
                }).then((result) => {
                    if (result.isConfirmed) {
                        if (field == 'blood_pressure' || field == 'blood_diastolic' || field == 'pulse') {
                            ajaxCall(field, value, visitId);
                        } else {
                            ajaxCall(field, value, visitId, true);
                            showFailureModal();
                        }
                    }
                });
            }
        }

        function ajaxCall(field, value, visitId, isDeferral = false) {
            isDeferral = false;
            $.ajax({
                url: '{{ route("screening.updateMedicalScreeningcj") }}',
                method: 'POST',
                data: {
                    field: field,
                    value: value,
                    visitId: visitId,
                    ucn: $('#ucn').val(),
                    isDeferral: isDeferral,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    console.log(response.message);
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                }
            });
        }

        // Function to show the modal
        function showFailureModal() {
            $('#failureModal').modal('show');
        }

        // Add event listeners to the radio buttons
        $('input[name="appearance_check"], input[name="arm_check"]').on('change', function() {
            if ($(this).val() == "2") { // Check if 'Fail' is selected
                var visitId = "{{ $visitId }}";
                showFailureModal();
            }
        });

        // Handle the "OK" button click in the modal
        $('#modalOkBtn').on('click', function() {
            var visitId = "{{ $visitId }}";
            $.ajax({
                url: '{{ route("screening.onedaytemporarydeferralmedicalfail") }}', // Replace with your actual endpoint
                method: 'POST',
                data: {
                    visitId: visitId,
                    _token: '{{ csrf_token() }}' // Include CSRF token for security
                },
                success: function(response) {
                    // Redirect to the dashboard
                    window.location.href = '{{ route("admin.dashboard") }}';
                },
                error: function(xhr) {
                    // Handle errors here
                    console.error(xhr.responseText);
                }
            });
        });
    });
</script>


<script>
    function showAddNoteModal() {
        $.ajax({
            url: '{{ route("setting.body_parameters_list_ajax") }}',
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                console.log('Data received:', data.length); // Log received data
                if (data && data.length > 0) {
                    console.log('Data received:', data.length);
                    var tableBody = $('#parameterTable tbody');
                    tableBody.empty(); // Clear existing rows
                    data.forEach(function(parameter) {
                        tableBody.append(
                            '<tr>' +
                            '<td>' + parameter.parameter_name + '</td>' +
                            '<td>' + parameter.min_value + '</td>' +
                            '<td>' + parameter.max_value + '</td>' +
                            '</tr>'
                        );
                    });
                } else {
                    console.log('No data received or empty.');
                }
                $('#showrangeModal').modal('show');
            },
            error: function(xhr, status, error) {
                console.error('Error fetching data:', error);
            }
        });
    }
</script>

<script>
    function handlePulseInput(input) {
        var value = parseFloat(input.val());
        if (value < 40 || value > 120) {
            input.prop('readonly', true).css('background', '#d1cfcf');
        } else {
            input.prop('readonly', false).css('background', 'initial');
        }
    }

    $(document).ready(function() {
        $('.pulse').on('blur', function() {
            handlePulseInput($(this));
        });
    });
</script>
<!-- <script type="text/javascript">
    $(document).on("click", ".editanswer", function() {
    var id = $(this).data('id');
    console.log(id);

    // Fetch the value of the main radio button
    var mainRadioValue = $("input[name='answers[" + id + "]']:checked").val();
    console.log(mainRadioValue);
    // Check if mainRadioValue is not undefined before proceeding
    if (mainRadioValue !== undefined) {
        // Fetch the value of the nurse radio button
        var nurseRadioValue = $("input[data-id='" + id + "'][name='answers[" + id + "]']:checked").val();

        // Update the nurse radio button based on the main radio button value
        if (mainRadioValue == 'yes') {
            $("input[data-id='" + id + "'].nurseAnswer1").prop('checked', true);
            $("input[data-id='" + id + "'].nurseAnswer").prop('checked', false);
        } else {
            $("input[data-id='" + id + "'].nurseAnswer1").prop('checked', false);
            $("input[data-id='" + id + "'].nurseAnswer").prop('checked', true);
        }

        // Show the comments section if necessary
        $("#comments_" + id).removeClass('d-none');
    } else {
        console.log('No main radio button selected.');
    }
});
</script> -->
<script>
    function addNote(type) {
        $('#type').text(type);
        $('#field').val(type);
        $('#addNoteModal').modal('show').appendTo('body')
    }

    $(document).on("click",".editanswer",function(){
        var id=$(this).data('id');
        $("#comments_"+id).removeClass('d-none');
    })

    function changeAnswer(id) {
        $('.answer_' + id).prop('disabled', false);
        $('.edit_' + id).html('<i class="fas fa-save" onclick="saveAnswer(\'' + id + '\')"></i>');
        $('#comment_' + id).removeClass('d-none');
    }

    function saveAnswer(id) {
        var value = $('.answer_' + id + ':checked').val();
        $.ajax({
            url: '{{ route("setting.saveAnswer") }}',
            type: 'POST',
            data: {comment: $('#comment_' + id).val(), value: value, id:id, _token: '{{ csrf_token() }}',},
            dataType: 'json',
            success: function(data) {
                location.reload();
            },
            error: function(xhr, status, error) {
                console.error('Error fetching data:', error);
            }
        });
    }

    $('#submitNote').click(function() {
        var note = $('#addNoteModal #note').val();
        if(note != '') {
            var formData = new FormData($('#addNote')[0]);
            formData.append('_token', '{{ csrf_token() }}');
            formData.append('donor_id', $('#donor_id').val());
            formData.append('visit_id', $('#visit_id').val());
            formData.append('field', $('#field').val());
            formData.append('note', $('#note').val());

            $.ajax({
                url: '{{ route("medicalScreeningNotes.store") }}',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(data) {
                    var isShow = data.isShow;
                    $('#addNoteModal').modal('hide');

                    if($('#field').val() == 'Pulse') {
                        if(isShow === false) {
                            $('#pulse').attr('readonly');
                            $('#pulse').addClass('custom-bg');
                            $('#pulseEdit').addClass('d-none');
                        } else {
                            $('#pulse').removeAttr('readonly');
                            $('#pulse').removeClass('custom-bg');
                            $('#pulseEdit').removeClass('d-none');
                        }
                    }

                    if($('#field').val() == 'BP Diastolic') {
                        if(isShow === false) {
                            $('#blood_diastolic').attr('readonly');
                            $('#blood_diastolic').addClass('custom-bg');
                            $('#blood_diastolicEdit').addClass('d-none');
                        } else {
                            $('#blood_diastolic').removeAttr('readonly');
                            $('#blood_diastolic').removeClass('custom-bg');
                            $('#blood_diastolicEdit').removeClass('d-none');
                        }
                    }

                    if($('#field').val() == 'BP systolic') {
                        if(isShow === false) {
                            $('#blood_pressure').attr('readonly');
                            $('#blood_pressure').addClass('custom-bg');
                            $('#blood_pressureEdit').addClass('d-none');
                        } else {
                            $('#blood_pressure').removeAttr('readonly');
                            $('#blood_pressure').removeClass('custom-bg');
                            $('#blood_pressureEdit').removeClass('d-none');
                        }
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching data:', error);
                }
            });
        } else {
            alert("Note must not be empty");
        }
    });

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
</script>
@endpush