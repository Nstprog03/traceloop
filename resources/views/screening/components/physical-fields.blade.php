@if($screening_visitor->queueStatus->status==6)
<div class="row">
    <div class="col-md-12">
        <div action="{{ route('donor.changeKisok') }}" method="post" id="frm_kisokchange">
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
                                    $slug = $field->category ? $field->category->slug : null;
                                    $submissionId = $field->submition ? $field->submition->id : null;

                                    // if(true || $surveyInput=='yes') {
                                @endphp

                                    <tr style="{{ ($surveyInput=='yes' && !empty($field->deferral)) ?'background-color:#ebcbcb;font-weight:700':''}}">
                                        <td>{{ $field->id }}</td>
                                        <td>{{ $question->question }} {{ $field->input }}</td>
                                        <td> <input type="radio" readonly data-question_id="{{ $field->id }}" class='yesNoRadio question_{{ $field->id }} @error("answers.{$qindex}{$fIndex}.input") is-invalid @enderror' name="answers[{{$qindex}}{{ $fIndex }}][input]" value="yes"  {{$surveyInput=='yes' ? 'checked=checked':''}} style="height: 13px!important"> Yes
                                            <input type="radio" readonly data-question_id="{{ $field->id }}" class='yesNoRadio question_{{ $field->id }} @error("answers.{$qindex}{$fIndex}.input") is-invalid @enderror' name="answers[{{$qindex}}{{ $fIndex }}][input]" value="no"  {{$surveyInput=='no' ? 'checked=checked':''}} style="height: 13px!important"> No</td>
                                        <td><a class="editanswer" style="cursor:pointer"  data-id="{{$submissionId}}"><i class="fa fa-edit"></i></a></td>

                                        <td style=" {{ $field->deferral??'' !='' ? 'background-color: yellow;font-weight: 600;':''; }}">{{ $field->deferral??'-' }}</td>
                                    </tr>
                                    <tr id="comments_{{$submissionId}}" class="{{ empty($field->submition->comments) ? 'd-none':''}} ">
                                        <td></td>
                                        <td colspan="1">
                                            <textarea name="comments[{{$submissionId}}]" id="" cols="70"  rows="2" placeholder="Comments">{{$field->submition ? $field->submition->comments : null}}</textarea>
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
                                    <input name="name_{{ $submitiondonorans->id }}" class="answer_{{ $submitiondonorans->id }}" data-id="{{ $submitiondonorans->id }}" type="radio" value="1" readonly {{ $submitiondonorans->input == 'yes' ? 'checked' : '' }}> Yes
                                </label>
                                <label>
                                    <input name="name_{{ $submitiondonorans->id }}" class="answer_{{ $submitiondonorans->id }}" data-id="{{ $submitiondonorans->id }}" type="radio" value="0" readonly {{ $submitiondonorans->input == 'no' ? 'checked' : '' }}> No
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
            <button id="btnReviewkisok" class="btn btn-info text-right">Submit</button>
            <button class="btn btn-success text-right btnReviewkisokaccept" data-value="1">Accept</button>
            <button class="btn btn-danger text-right btnReviewkisokreject" data-value="0">Reject</button>
        </div>
    </div>
</div>
@else
<div class="row">
    <input type="hidden" name="" id="visitId" value="{{ $visitId }}">
    <input type="hidden" name="" id="donorId" value="{{ ($screening_visitor && $screening_visitor->donor) ? $screening_visitor->donor->donorID : '' }}">
    <input type="hidden" name="donor_id" id="donor_id" value="{{ ($screening_visitor && $screening_visitor->donor) ? $screening_visitor->donor->id : '' }}">
    <div class="col-md-12 mb-5">
        <h4>Donor Suitability</h4>
        <hr>
    </div>
    <div class="col-md-12 mb-5">
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="acknowledgement_required" name="acknowledgement_required" {{ $screening_visitor->donor->acknowledgement_required ? 'checked readonly' : '' }}>
            <label class="form-check-label" for="acknowledgement_required">Acknowledgement Required</label>
        </div>
        <p>
            @if($screening_visitor->donor->donor_category_text != "" || $screening_visitor->donor->donor_category_text != NULL)
                {{$screening_visitor->donor->donor_category_text}}
            @else
                -
            @endif
        </p>
    </div>
    <div class="col-md-12 mb-5">
        {{ Form::label('is_donor_suitability', 'Is requested for Donor Suitability form? '.':', ['class' => 'form-label required']) }}
        <span class="is-valid">
            <div class="mt-2">
                <input class="form-check-input" type="radio" name="is_donor_suitability" id="is_donor_suitability_yes" value="1" {{ !empty($medical->is_donor_suitability) && $medical->is_donor_suitability == 1 ? 'checked' : '' }} required {{ !empty($medical->is_donor_suitability) ? "disabled" : '' }}>
                <label class="form-label">Yes</label>&nbsp;&nbsp;
                <input class="form-check-input" type="radio" name="is_donor_suitability" value="0" id="is_donor_suitability_no" {{ (isset($medical->is_donor_suitability) && $medical->is_donor_suitability == '0') ? 'checked' : '' }} required {{ (isset($medical->is_donor_suitability) && $medical->is_donor_suitability == '0') ? "disabled" : '' }}>
                <label class="form-label">No</label>&nbsp;&nbsp;
            </div>
        </span>
    </div>

    <div class="{{isset($medical->is_donor_suitability) && $medical->is_donor_suitability == 1 ? 'd-none' : ''}}" id="physical_section">
        <div class="col-md-12 mb-5">
            <h4>Inspector or Chaperone</h4>
            <hr>
        </div>
        <div class="col-md-12 mb-5">
            {{ Form::label('is_inspector_present','Is inspector or chaperone present? '.':', ['class' => 'form-label required']) }}
            <span class="is-valid">
                <div class="mt-2">
                    <input class="form-check-input" type="radio" name="is_inspector_present" value="1" {{ !empty($medical->is_inspector_present) && $medical->is_inspector_present == 1 ? 'checked' : '' }} required {{ !empty($medical->is_inspector_present) ? "disabled" : '' }}>
                    <label class="form-label">Yes</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="is_inspector_present" value="0" {{ !empty($medical->is_inspector_present) && $medical->is_inspector_present == 0 ? 'checked' : '' }} required {{ !empty($medical->is_inspector_present) ? "disabled" : '' }}>
                    <label class="form-label">No</label>&nbsp;&nbsp;
                </div>
            </span>
            <div class="col-md-6 mb-5 {{ !empty($medical->is_inspector_present) && $medical->is_inspector_present == 1 ? '' : 'd-none' }}" id="inspector_present_note">
                {{ Form::textarea('inspector_present_note', !empty($medical->inspector_present_note) ? $medical->inspector_present_note : null, ['class' => 'form-control', 'rows' => '1', 'placeholder' => 'Notes', 'required' => !empty($medical->is_inspector_present) && $medical->is_inspector_present == 1 ? 'required' : '', !empty($medical->inspector_present_note) ? "disabled" : '', !empty($medical->inspector_present_note) ? "style='background: #d1cfcf !important;'" : '']) }}
            </div>
            <div class="col-md-6 mb-5 {{ !empty($medical->is_inspector_present) && $medical->is_inspector_present == 1 ? '' : 'd-none' }}" id="canvas_container">
                <div class="mb-5" style="border: 1px solid black; padding: 5px;width:fit-content;">
                    <?php
                        $img = @imagecreatefromstring(base64_decode(!empty($medical->inspector_sign) ? str_replace('data:image/png;base64', '', $medical->inspector_sign) : ''));
                        
                        if ($img === false) {
                            // Failed to create an image, show the canvas
                            ?>
                            <canvas id="cnv" name="cnv" width="500" height="100"></canvas>
                        <?php 
                        } else {
                            // Image created successfully, show the image
                        ?>
                            <img src="{{ $medical->inspector_sign }}" id="inspector_sign_img" class="img-fluid" width="500" height="100">
                            <canvas id="cnv" name="cnv" width="500" height="100" style="display:none;"></canvas>
                        <?php 
                            }
                        ?>
                </div>
                <button type="button" class="me-2" id="sig-clearBtnSecond" {{!empty($medical->inspector_sign) ? 'disabled' : ''}}>Clear</button>
                <input type="hidden" name="is_inspector_present_sig" id="is_inspector_present_sig" value="{{isset($medical->inspector_sign) ? $medical->inspector_sign : ''}}">
            </div>
        </div>

        <div class="col-md-12 mb-5">
            <h4>Medications</h4>
            <hr>
        </div>
        <div class="col-md-12 mb-5">
            {{ Form::label('medications','Presription or daily over the counter medications in the past 60 days '.':', ['class' => 'form-label']) }}
            <span class="is-valid">
                <div class="mt-2">
                    <input class="form-check-input" type="radio" name="medication_status" value="1"
                            {{ !empty($medical->medication_status) && $medical->medication_status == "1" ? 'checked' : '' }} required {{ !empty($medical->medication_status) ? "disabled" : '' }}>
                    <label class="form-label">Approved</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="medication_status" value="2"
                            {{ !empty($medical->medication_status) && $medical->medication_status == "2" ? 'checked' : '' }} required {{ !empty($medical->medication_status) ? "disabled" : '' }}>
                    <label class="form-label">Doctor Approval</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="medication_status" value="3"
                            {{ !empty($medical->medication_status) && $medical->medication_status == "3" ? 'checked' : '' }} required {{ !empty($medical->medication_status) ? "disabled" : '' }}>
                    <label class="form-label">History</label>
                </div>
            </span>
            <div class="row {{ !empty($medical->medication_status) && $medical->medication_status == '3' ? '' : 'd-none' }}" id="medical_history">
            <div id="medicationsData" data-medications="{{ json_encode($medications) }}" style="display: none;"></div>
                <table class="table d-none" id="medical_table">
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-md-6 mb-5">
            {{ Form::label('general_appearance','General Appearance '.':', ['class' => 'form-label required']) }}
            <span class="is-valid">
                <div class="mt-2">
                    <input class="form-check-input" type="radio" name="general_appearance" value="1"
                            {{ !empty($medical->general_appearance) && $medical->general_appearance == "1" ? 'checked' : '' }} required {{ !empty($medical->general_appearance) ? "disabled" : '' }}>
                    <label class="form-label">Pass</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="general_appearance" value="2"
                            {{ !empty($medical->general_appearance) && $medical->general_appearance == "2" ? 'checked' : '' }} required {{ !empty($medical->general_appearance) ? "disabled" : '' }}>
                    <label class="form-label">Pass with note</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="general_appearance" value="3"
                            {{ !empty($medical->general_appearance) && $medical->general_appearance == "3" ? 'checked' : '' }} required {{ !empty($medical->general_appearance) ? "disabled" : '' }}>
                    <label class="form-label">Fail</label>
                </div>
            </span>
            <div class="col-md-6 mb-5 {{ !empty($medical->general_appearance) && $medical->general_appearance == '2' ? '' : 'd-none' }}" id="general_appearance_note">
                {{ Form::textarea('general_appearance_note',!empty($medical->general_appearance_note) ? $medical->general_appearance_note : null,['id' => 'general_appearance_note_textarea', 'class' => 'form-control','rows'=>'1','placeholder' => 'Notes'], !empty($medical->general_appearance_note) ? "disabled" : '', !empty($medical->general_appearance_note) ? "style='background: #d1cfcf !important;'" : '') }}
            </div>
        </div>

        <div class="col-md-6 mb-5">
            {{ Form::label('neurological','Neurological'.':', ['class' => 'form-label required']) }}
            <span class="is-valid">
                <div class="mt-2">
                    <input class="form-check-input" type="radio" name="neurological" value="1"
                        {{ !empty($medical->neurological) && $medical->neurological == "1" ? 'checked' : '' }} required  {{ !empty($medical->neurological) ? "disabled" : '' }}>
                    <label class="form-label">Pass</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="neurological" value="2"
                        {{ !empty($medical->neurological) && $medical->neurological == "2" ? 'checked' : '' }} required  {{ !empty($medical->neurological) ? "disabled" : '' }}>
                    <label class="form-label">Pass with note</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="neurological" value="3"
                        {{ !empty($medical->neurological) && $medical->neurological == "3" ? 'checked' : '' }} required  {{ !empty($medical->neurological) ? "disabled" : '' }}>
                    <label class="form-label">Fail</label>
                </div>
            </span>
            <!-- <div class="col-md-6 mb-5 {{ !empty($medical->neurological) && $medical->neurological == '2' ? '' : 'd-none' }}" id="neurological_note">
                {{ Form::textarea('neurological_note',!empty($medical->neurological_note) ? $medical->neurological_note : null,['class' => 'form-control','rows'=>'1','placeholder' => 'Notes', !empty($medical->neurological_note) ? "disabled" : '', !empty($medical->neurological_note) ? "style='background: #d1cfcf !important;'" : '']) }}
            </div> -->
            <div class="col-md-6 mb-5 {{ !empty($medical->neurological) && $medical->neurological == '2' ? '' : 'd-none' }}" id="neurological_note">
                {{ Form::textarea('neurological_note',!empty($medical->neurological_note) ? $medical->neurological_note : null,['id' => 'neurological_note_textarea', 'class' => 'form-control','rows'=>'1','placeholder' => 'Notes'], !empty($medical->neurological_note) ? "disabled" : '', !empty($medical->neurological_note) ? "style='background: #d1cfcf !important;'" : '') }}
            </div>
        </div>

        <div class="col-md-6 mb-5">
            {{ Form::label('psychiatric','Psychiatric'.':', ['class' => 'form-label required']) }}
            <span class="is-valid">
                <div class="mt-2">
                    <input class="form-check-input" type="radio" name="psychiatric" value="1"
                            {{ !empty($medical->psychiatric) && $medical->psychiatric == "1" ? 'checked' : '' }} required {{ !empty($medical->psychiatric) ? "disabled" : '' }}>
                    <label class="form-label">Pass</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="psychiatric" value="2"
                            {{ !empty($medical->psychiatric) && $medical->psychiatric == "2" ? 'checked' : '' }} required {{ !empty($medical->psychiatric) ? "disabled" : '' }}>
                    <label class="form-label">Pass with note</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="psychiatric" value="3"
                            {{ !empty($medical->psychiatric) && $medical->psychiatric == "3" ? 'checked' : '' }} required {{ !empty($medical->psychiatric) ? "disabled" : '' }}>
                    <label class="form-label">Fail</label>
                </div>
            </span>
            <!-- <div class="col-md-6 mb-5 {{ !empty($medical->psychiatric) && $medical->psychiatric == '2' ? '' : 'd-none' }}" id="psychiatric_note">
                {{ Form::textarea('psychiatric_note',!empty($medical->psychiatric_note) ? $medical->psychiatric_note : null,['class' => 'form-control','rows'=>'1','placeholder' => 'Notes', !empty($medical->psychiatric_note) ? "disabled" : '', !empty($medical->psychiatric_note) ? "style='background: #d1cfcf !important;'" : '']) }}
            </div> -->
            <div class="col-md-6 mb-5 {{ !empty($medical->psychiatric) && $medical->psychiatric == '2' ? '' : 'd-none' }}" id="psychiatric_note">
                {{ Form::textarea('psychiatric_note',!empty($medical->psychiatric_note) ? $medical->psychiatric_note : null,['id' => 'psychiatric_note_textarea', 'class' => 'form-control','rows'=>'1','placeholder' => 'Notes'], !empty($medical->psychiatric_note) ? "disabled" : '', !empty($medical->psychiatric_note) ? "style='background: #d1cfcf !important;'" : '') }}
            </div>
        </div>

        <div class="col-md-12 mb-5">
            <h4>Musculoskeletal & the Question highlighter</h4>
            <hr>
        </div>

        <div class="col-md-6 mb-5">
            {{ Form::label('donor_walk','Watching donor walk (Gate) '.':', ['class' => 'form-label required']) }}
            <span class="is-valid">
                <div class="mt-2">
                    <input class="form-check-input" type="radio" name="donor_walk" value="1"
                        {{ !empty($medical->donor_walk) && $medical->donor_walk == "1" ? "checked" : "" }} required {{ !empty($medical->donor_walk) ? "disabled" : '' }}>
                    <label class="form-label">Pass</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="donor_walk" value="2"
                        {{ !empty($medical->donor_walk) && $medical->donor_walk == "2" ? 'checked' : '' }} required {{ !empty($medical->donor_walk) ? "disabled" : '' }}>
                    <label class="form-label">Pass with note</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="donor_walk" value="3"
                        {{ !empty($medical->donor_walk) && $medical->donor_walk == "3" ? "checked" : "" }} required {{ !empty($medical->donor_walk) ? "disabled" : '' }}>
                    <label class="form-label">Fail</label>
                </div>
            </span>
            <!-- <div class="col-md-6 mb-5 {{ !empty($medical->donor_walk) && $medical->donor_walk == '2' ? '' : 'd-none' }}" id="donor_walk_note">
                {{ Form::textarea('donor_walk_note',!empty($medical->donor_walk_note) ? $medical->donor_walk_note : null,['class' => 'form-control','rows'=>'1','placeholder' => 'Notes', !empty($medical->donor_walk_note) ? "disabled" : '', !empty($medical->donor_walk_note) ? "style='background: #d1cfcf !important;'" : '']) }}
            </div> -->
            <div class="col-md-6 mb-5 {{ !empty($medical->donor_walk) && $medical->donor_walk == '2' ? '' : 'd-none' }}" id="donor_walk_note">
                {{ Form::textarea('donor_walk_note',!empty($medical->donor_walk_note) ? $medical->donor_walk_note : null,['id' => 'donor_walk_note_textarea', 'class' => 'form-control','rows'=>'1','placeholder' => 'Notes'], !empty($medical->donor_walk_note) ? "disabled" : '', !empty($medical->donor_walk_note) ? "style='background: #d1cfcf !important;'" : '') }}
            </div>
        </div>

        <div class="col-md-6 mb-5">
            {{ Form::label('rashes','Arm checks, rashes, needle marks, open wounds, bruises, Check between fingers'.':', ['class' => 'form-label required']) }}
            <span class="is-valid">
                <div class="mt-2">
                    <input class="form-check-input" type="radio" name="rashes" value="1" {{ !empty($medical->rashes) && $medical->rashes == "1" ? "checked" : "" }} required {{ !empty($medical->rashes) ? "disabled" : '' }}>
                    <label class="form-label">Pass</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="rashes" value="2" {{ !empty($medical->rashes) && $medical->rashes == "2" ? "checked" : "" }} required {{ !empty($medical->rashes) ? "disabled" : '' }}>
                    <label class="form-label">Pass with notes</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="rashes" value="3" {{ !empty($medical->rashes) && $medical->rashes == "3" ? "checked" : "" }} required {{ !empty($medical->rashes) ? "disabled" : '' }}>
                    <label class="form-label">Fail</label>
                </div>
            </span>
            <!-- <div class="col-md-6 mb-5 {{ !empty($medical->rashes) && $medical->rashes == '2' ? '' : 'd-none' }}" id="rashes_note">
                {{ Form::textarea('rashes_note',!empty($medical->rashes_note) ? $medical->rashes_note : null,['class' => 'form-control','rows'=>'1','placeholder' => 'Notes', !empty($medical->rashes_note) ? "disabled" : '', !empty($medical->rashes_note) ? "style='background: #d1cfcf !important;'" : '']) }}
                @if($errors->has('rashes'))
                    <div class="invalid-feedback" style="display:block;">{{ $errors->first('rashes') }}</div>
                @endif
            </div> -->
            <div class="col-md-6 mb-5 {{ !empty($medical->rashes) && $medical->rashes == '2' ? '' : 'd-none' }}" id="rashes_note">
                {{ Form::textarea('rashes_note',!empty($medical->rashes_note) ? $medical->rashes_note : null,['id' => 'rashes_note_textarea', 'class' => 'form-control','rows'=>'1','placeholder' => 'Notes'], !empty($medical->rashes_note) ? "disabled" : '', !empty($medical->rashes_note) ? "style='background: #d1cfcf !important;'" : '') }}
                @if($errors->has('rashes'))
                    <div class="invalid-feedback" style="display:block;">{{ $errors->first('rashes') }}</div>
                @endif
            </div>
        </div>

        <div class="col-md-6 mb-5">
            {{ Form::label('heart_sounds','Heart Sounds (checking for irregular rhythms) Aortic, Pulmonic,'.':', ['class' => 'form-label required']) }}
            <span class="is-valid">
                <div class="mt-2">
                    <input class="form-check-input" type="radio" name="heart_sounds" value="1"
                            {{ !empty($medical->heart_sounds) && $medical->heart_sounds == "1" ? 'checked' : '' }} required {{ !empty($medical->heart_sounds) ? "disabled" : '' }}>
                    <label class="form-label">Pass</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="heart_sounds" value="2"
                            {{ !empty($medical->heart_sounds) && $medical->heart_sounds == "2" ? 'checked' : '' }} required {{ !empty($medical->heart_sounds) ? "disabled" : '' }}>
                    <label class="form-label">Pass with notes</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="heart_sounds" value="3"
                            {{ !empty($medical->heart_sounds) && $medical->heart_sounds == "3" ? 'checked' : '' }} required {{ !empty($medical->heart_sounds) ? "disabled" : '' }}>
                    <label class="form-label">Fail</label>
                </div>
            </span>
            <!-- <div class="col-md-6 mb-5 {{ !empty($medical->heart_sounds) && $medical->heart_sounds == '2' ? '' : 'd-none' }}" id="heart_sounds_note">
                {{ Form::textarea('heart_sounds_note',!empty($medical->heart_sounds_note) ? $medical->heart_sounds_note : null,['class' => 'form-control','rows'=>'1','placeholder' => 'Notes', !empty($medical->heart_sounds_note) ? "disabled" : '', !empty($medical->heart_sounds_note) ? "style='background: #d1cfcf !important;'" : '']) }}
            </div> -->
            <div class="col-md-6 mb-5 {{ !empty($medical->heart_sounds) && $medical->heart_sounds == '2' ? '' : 'd-none' }}" id="heart_sounds_note">
                {{ Form::textarea('heart_sounds_note',!empty($medical->heart_sounds_note) ? $medical->heart_sounds_note : null,['id' => 'heart_sounds_note_textarea', 'class' => 'form-control','rows'=>'1','placeholder' => 'Notes'], !empty($medical->heart_sounds_note) ? "disabled" : '', !empty($medical->heart_sounds_note) ? "style='background: #d1cfcf !important;'" : '') }}
            </div>
        </div>

        <div class="col-md-6 mb-5">
            {{ Form::label('lungs_upper','Lungs Upper lobes/Side lung sounds'.':', ['class' => 'form-label required']) }}
            <span class="is-valid">
                <div class="mt-2">
                    <input class="form-check-input" type="radio" name="lungs_upper" value="1"
                            {{ !empty($medical->lungs_upper) && $medical->lungs_upper == "1" ? 'checked' : '' }} required {{ !empty($medical->lungs_upper) ? "disabled" : '' }}>
                    <label class="form-label">Pass</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="lungs_upper" value="2"
                            {{ !empty($medical->lungs_upper) && $medical->lungs_upper == "2" ? 'checked' : '' }} required {{ !empty($medical->lungs_upper) ? "disabled" : '' }}>
                    <label class="form-label">Pass with notes</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="lungs_upper" value="3"
                            {{ !empty($medical->lungs_upper) && $medical->lungs_upper == "3" ? 'checked' : '' }} required {{ !empty($medical->lungs_upper) ? "disabled" : '' }}>
                    <label class="form-label">Fail</label>
                </div>
            </span>
            <!-- <div class="col-md-6 mb-5 {{ !empty($medical->lungs_upper) && $medical->lungs_upper == '2' ? '' : 'd-none' }}" id="lungs_upper_note">
                {{ Form::textarea('lungs_upper_note',!empty($medical->lungs_upper_note) ? $medical->lungs_upper_note : null,['class' => 'form-control','rows'=>'1','placeholder' => 'Notes', !empty($medical->lungs_upper_note) ? "disabled" : '', !empty($medical->lungs_upper_note) ? "style='background: #d1cfcf !important;'" : '']) }}
            </div> -->
            <div class="col-md-6 mb-5 {{ !empty($medical->lungs_upper) && $medical->lungs_upper == '2' ? '' : 'd-none' }}" id="lungs_upper_note">
                {{ Form::textarea('lungs_upper_note',!empty($medical->lungs_upper_note) ? $medical->lungs_upper_note : null,['id' => 'lungs_upper_note_textarea', 'class' => 'form-control','rows'=>'1','placeholder' => 'Notes'], !empty($medical->lungs_upper_note) ? "disabled" : '', !empty($medical->lungs_upper_note) ? "style='background: #d1cfcf !important;'" : '') }}
            </div>
        </div>

        <div class="col-md-6 mb-5">
            {{ Form::label('upper_quadrants','Upper quadrants in the back and lower lung sounds '.':', ['class' => 'form-label required']) }}
            <span class="is-valid">
                <div class="mt-2">
                    <input class="form-check-input" type="radio" name="upper_quadrants" value="1"
                            {{ !empty($medical->upper_quadrants) && $medical->upper_quadrants == "1" ? 'checked' : '' }} required {{ !empty($medical->upper_quadrants) ? "disabled" : '' }}>
                    <label class="form-label">Pass</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="upper_quadrants" value="2"
                            {{ !empty($medical->upper_quadrants) && $medical->upper_quadrants == "2" ? 'checked' : '' }} required {{ !empty($medical->upper_quadrants) ? "disabled" : '' }}>
                    <label class="form-label">Pass with notes</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="upper_quadrants" value="3"
                            {{ !empty($medical->upper_quadrants) && $medical->upper_quadrants == "3" ? 'checked' : '' }} required {{ !empty($medical->upper_quadrants) ? "disabled" : '' }}>
                    <label class="form-label">Fail</label>
                </div>
            </span>
            <!-- <div class="col-md-6 mb-5 {{ !empty($medical->upper_quadrants) && $medical->upper_quadrants == '2' ? '' : 'd-none' }}" id="upper_quadrants_note">
                {{ Form::textarea('upper_quadrants_note',!empty($medical->upper_quadrants_note) ? $medical->upper_quadrants_note : null,['class' => 'form-control','rows'=>'1','placeholder' => 'Notes', !empty($medical->upper_quadrants_note) ? "disabled" : '', !empty($medical->upper_quadrants_note) ? "style='background: #d1cfcf !important;'" : '']) }}
            </div> -->
            <div class="col-md-6 mb-5 {{ !empty($medical->upper_quadrants) && $medical->upper_quadrants == '2' ? '' : 'd-none' }}" id="upper_quadrants_note">
                {{ Form::textarea('upper_quadrants_note',!empty($medical->upper_quadrants_note) ? $medical->upper_quadrants_note : null,['id' => 'upper_quadrants_note_textarea', 'class' => 'form-control','rows'=>'1','placeholder' => 'Notes'], !empty($medical->upper_quadrants_note) ? "disabled" : '', !empty($medical->upper_quadrants_note) ? "style='background: #d1cfcf !important;'" : '') }}
            </div>
        </div>

        <div class="col-md-6 mb-5">
            {{ Form::label('palpate_abdomen','Palpate Abdomen all 4 quadrants'.':', ['class' => 'form-label required']) }}
            <span class="is-valid">
                <div class="mt-2">
                    <input class="form-check-input" type="radio" name="palpate_abdomen" value="1"
                            {{ !empty($medical->palpate_abdomen) && $medical->palpate_abdomen == "1" ? 'checked' : '' }} required {{ !empty($medical->palpate_abdomen) ? "disabled" : '' }}>
                    <label class="form-label">Pass</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="palpate_abdomen" value="2"
                            {{ !empty($medical->palpate_abdomen) && $medical->palpate_abdomen == "2" ? 'checked' : '' }} required {{ !empty($medical->palpate_abdomen) ? "disabled" : '' }}>
                    <label class="form-label">Pass with notes</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="palpate_abdomen" value="3"
                            {{ !empty($medical->palpate_abdomen) && $medical->palpate_abdomen == "3" ? 'checked' : '' }} required {{ !empty($medical->palpate_abdomen) ? "disabled" : '' }}>
                    <label class="form-label">Fail</label>
                </div>
            </span>
            <!-- <div class="col-md-6 mb-5 {{ !empty($medical->palpate_abdomen) && $medical->palpate_abdomen == '2' ? '' : 'd-none' }}" id="palpate_abdomen_note">
                {{ Form::textarea('palpate_abdomen_note',!empty($medical->palpate_abdomen_note) ? $medical->palpate_abdomen_note : null,['class' => 'form-control','rows'=>'1','placeholder' => 'Notes', !empty($medical->palpate_abdomen_note) ? "disabled" : '', !empty($medical->palpate_abdomen_note) ? "style='background: #d1cfcf !important;'" : '']) }}
            </div> -->
            <div class="col-md-6 mb-5 {{ !empty($medical->palpate_abdomen) && $medical->palpate_abdomen == '2' ? '' : 'd-none' }}" id="palpate_abdomen_note">
                {{ Form::textarea('palpate_abdomen_note',!empty($medical->palpate_abdomen_note) ? $medical->palpate_abdomen_note : null,['id' => 'palpate_abdomen_note_textarea', 'class' => 'form-control','rows'=>'1','placeholder' => 'Notes'], !empty($medical->palpate_abdomen_note) ? "disabled" : '', !empty($medical->palpate_abdomen_note) ? "style='background: #d1cfcf !important;'" : '') }}
            </div>
        </div>

        <div class="col-md-6 mb-5">
            {{ Form::label('palpate_liver_spleen','Palpate Liver and Spleen '.':', ['class' => 'form-label required']) }}
            <span class="is-valid">
                <div class="mt-2">
                    <input class="form-check-input" type="radio" name="palpate_liver_spleen" value="1"
                            {{ !empty($medical->palpate_liver_spleen) && $medical->palpate_liver_spleen == "1" ? 'checked' : '' }} required {{ !empty($medical->palpate_liver_spleen) ? "disabled" : '' }}>
                    <label class="form-label">Pass</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="palpate_liver_spleen" value="2"
                            {{ !empty($medical->palpate_liver_spleen) && $medical->palpate_liver_spleen == "2" ? 'checked' : '' }} required {{ !empty($medical->palpate_liver_spleen) ? "disabled" : '' }}>
                    <label class="form-label">Pass with notes</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="palpate_liver_spleen" value="3"
                            {{ !empty($medical->palpate_liver_spleen) && $medical->palpate_liver_spleen == "3" ? 'checked' : '' }} required {{ !empty($medical->palpate_liver_spleen) ? "disabled" : '' }}>
                    <label class="form-label">Fail</label>
                </div>
            </span>
            <!-- <div class="col-md-6 mb-5 {{ !empty($medical->palpate_liver_spleen) && $medical->palpate_liver_spleen == '2' ? '' : 'd-none' }}" id="palpate_liver_spleen_note">
                {{ Form::textarea('palpate_liver_spleen_note',!empty($medical->palpate_liver_spleen_note) ? $medical->palpate_liver_spleen_note : null,['class' => 'form-control','rows'=>'1','placeholder' => 'Notes', !empty($medical->palpate_liver_spleen_note) ? "disabled" : '', !empty($medical->palpate_liver_spleen_note) ? "style='background: #d1cfcf !important;'" : '']) }}
            </div> -->
            <div class="col-md-6 mb-5 {{ !empty($medical->palpate_liver_spleen) && $medical->palpate_liver_spleen == '2' ? '' : 'd-none' }}" id="palpate_liver_spleen_note">
                {{ Form::textarea('palpate_liver_spleen_note',!empty($medical->palpate_liver_spleen_note) ? $medical->palpate_liver_spleen_note : null,['id' => 'palpate_liver_spleen_note_textarea', 'class' => 'form-control','rows'=>'1','placeholder' => 'Notes'], !empty($medical->palpate_liver_spleen_note) ? "disabled" : '', !empty($medical->palpate_liver_spleen_note) ? "style='background: #d1cfcf !important;'" : '') }}
            </div>
        </div>

        <div class="col-md-6 mb-5">
            {{ Form::label('inspect_ankles','Inspect ankles for Swelling Pitting Edema '.':', ['class' => 'form-label required']) }}
            <span class="is-valid">
                <div class="mt-2">
                    <input class="form-check-input" type="radio" name="inspect_ankles" value="1"
                            {{ !empty($medical->inspect_ankles) && $medical->inspect_ankles == "1" ? 'checked' : '' }} required {{ !empty($medical->inspect_ankles) ? "disabled" : '' }}>
                    <label class="form-label">Pass</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="inspect_ankles" value="2"
                            {{ !empty($medical->inspect_ankles) && $medical->inspect_ankles == "2" ? 'checked' : '' }} required {{ !empty($medical->inspect_ankles) ? "disabled" : '' }}>
                    <label class="form-label">Pass with notes</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="inspect_ankles" value="3"
                            {{ !empty($medical->inspect_ankles) && $medical->inspect_ankles == "3" ? 'checked' : '' }} required {{ !empty($medical->inspect_ankles) ? "disabled" : '' }}>
                    <label class="form-label">Fail</label>
                </div>
            </span>
            <!-- <div class="col-md-6 mb-5 {{ !empty($medical->inspect_ankles) && $medical->inspect_ankles == '2' ? '' : 'd-none' }}" id="inspect_ankles_note">
                {{ Form::textarea('inspect_ankles_note',!empty($medical->inspect_ankles_note) ? $medical->inspect_ankles_note : null,['class' => 'form-control','rows'=>'1','placeholder' => 'Notes', !empty($medical->inspect_ankles_note) ? "disabled" : '', !empty($medical->inspect_ankles_note) ? "style='background: #d1cfcf !important;'" : '']) }}
            </div> -->
            <div class="col-md-6 mb-5 {{ !empty($medical->inspect_ankles) && $medical->inspect_ankles == '2' ? '' : 'd-none' }}" id="inspect_ankles_note">
                {{ Form::textarea('inspect_ankles_note',!empty($medical->inspect_ankles_note) ? $medical->inspect_ankles_note : null,['id' => 'inspect_ankles_note_textarea', 'class' => 'form-control','rows'=>'1','placeholder' => 'Notes'], !empty($medical->inspect_ankles_note) ? "disabled" : '', !empty($medical->inspect_ankles_note) ? "style='background: #d1cfcf !important;'" : '') }}
            </div>
        </div>

        <div class="col-md-12 mb-5">
            <h4>Head, Neck & Throat + Questions with Hr</h4>
            <hr>
        </div>

        <div class="col-md-6 mb-5">
            {{ Form::label('pupils','Check Pupils '.':', ['class' => 'form-label required']) }}
            <span class="is-valid">
                <div class="mt-2">
                    <input class="form-check-input" type="radio" name="pupils" value="1"
                            {{ !empty($medical->pupils) && $medical->pupils == "1" ? 'checked' : '' }} required {{ !empty($medical->pupils) ? "disabled" : '' }}>
                    <label class="form-label">Pass</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="pupils" value="2"
                            {{ !empty($medical->pupils) && $medical->pupils == "2" ? 'checked' : '' }} required {{ !empty($medical->pupils) ? "disabled" : '' }}>
                    <label class="form-label">Pass with notes</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="pupils" value="3"
                            {{ !empty($medical->pupils) && $medical->pupils == "3" ? 'checked' : '' }} required {{ !empty($medical->pupils) ? "disabled" : '' }}>
                    <label class="form-label">Fail</label>
                </div>
            </span>
            <!-- <div class="col-md-6 mb-5 {{ !empty($medical->pupils) && $medical->pupils == '2' ? '' : 'd-none' }}" id="pupils_note">
                {{ Form::textarea('pupils_note',!empty($medical->pupils_note) ? $medical->pupils_note : null,['class' => 'form-control','rows'=>'1','placeholder' => 'Notes', !empty($medical->pupils_note) ? "disabled" : '', !empty($medical->pupils_note) ? "style='background: #d1cfcf !important;'" : '']) }}
            </div> -->
            <div class="col-md-6 mb-5 {{ !empty($medical->pupils) && $medical->pupils == '2' ? '' : 'd-none' }}" id="pupils_note">
                {{ Form::textarea('pupils_note',!empty($medical->pupils_note) ? $medical->pupils_note : null,['id' => 'pupils_note_textarea', 'class' => 'form-control','rows'=>'1','placeholder' => 'Notes'], !empty($medical->pupils_note) ? "disabled" : '', !empty($medical->pupils_note) ? "style='background: #d1cfcf !important;'" : '') }}
            </div>
        </div>

        <div class="col-md-6 mb-5">
            {{ Form::label('former_ears_nose_throat','Former Ears, Nose, Throat. Modified for questionnaire asking for any swelling tenderness'.':', ['class' => 'form-label required']) }}
            <span class="is-valid">
                <div class="mt-2">
                    <input class="form-check-input" type="radio" name="former_ears_nose_throat" value="1"
                            {{ !empty($medical->former_ears_nose_throat) && $medical->former_ears_nose_throat == "1" ? 'checked' : '' }} required {{ !empty($medical->former_ears_nose_throat) ? "disabled" : '' }}>
                    <label class="form-label">Pass</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="former_ears_nose_throat" value="2"
                            {{ !empty($medical->former_ears_nose_throat) && $medical->former_ears_nose_throat == "2" ? 'checked' : '' }} required {{ !empty($medical->former_ears_nose_throat) ? "disabled" : '' }}>
                    <label class="form-label">Pass with notes</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="former_ears_nose_throat" value="3"
                            {{ !empty($medical->former_ears_nose_throat) && $medical->former_ears_nose_throat == "3" ? 'checked' : '' }} required {{ !empty($medical->former_ears_nose_throat) ? "disabled" : '' }}>
                    <label class="form-label">Fail</label>
                </div>
            </span>
            <!-- <div class="col-md-6 mb-5 {{ !empty($medical->former_ears_nose_throat) && $medical->former_ears_nose_throat == '2' ? '' : 'd-none' }}" id="former_ears_nose_throat_note">
                {{ Form::textarea('former_ears_nose_throat_note',!empty($medical->former_ears_nose_throat_note) ? $medical->former_ears_nose_throat_note : null,['class' => 'form-control','rows'=>'1','placeholder' => 'Notes', !empty($medical->former_ears_nose_throat_note) ? "disabled" : '', !empty($medical->former_ears_nose_throat_note) ? "style='background: #d1cfcf !important;'" : '']) }}
            </div> -->
            <div class="col-md-6 mb-5 {{ !empty($medical->former_ears_nose_throat) && $medical->former_ears_nose_throat == '2' ? '' : 'd-none' }}" id="former_ears_nose_throat_note">
                {{ Form::textarea('former_ears_nose_throat_note',!empty($medical->former_ears_nose_throat_note) ? $medical->former_ears_nose_throat_note : null,['id' => 'former_ears_nose_throat_note_textarea', 'class' => 'form-control','rows'=>'1','placeholder' => 'Notes'], !empty($medical->former_ears_nose_throat_note) ? "disabled" : '', !empty($medical->former_ears_nose_throat_note) ? "style='background: #d1cfcf !important;'" : '') }}
            </div>
        </div>

        <div class="col-md-6 mb-5">
            {{ Form::label('palpate_scalp','Palpate scalp for tenderness, lumps, abrasions, contusions or deformities '.':', ['class' => 'form-label required']) }}
            <span class="is-valid">
                <div class="mt-2">
                    <input class="form-check-input" type="radio" name="palpate_scalp" value="1"
                            {{ !empty($medical->palpate_scalp) && $medical->palpate_scalp == "1" ? 'checked' : '' }} required {{ !empty($medical->palpate_scalp) ? "disabled" : '' }}>
                    <label class="form-label">Pass</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="palpate_scalp" value="2"
                            {{ !empty($medical->palpate_scalp) && $medical->palpate_scalp == "2" ? 'checked' : '' }} required {{ !empty($medical->palpate_scalp) ? "disabled" : '' }}>
                    <label class="form-label">Pass with notes</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="palpate_scalp" value="3"
                            {{ !empty($medical->palpate_scalp) && $medical->palpate_scalp == "3" ? 'checked' : '' }} required {{ !empty($medical->palpate_scalp) ? "disabled" : '' }}>
                    <label class="form-label">Fail</label>
                </div>
            </span>
            <!-- <div class="col-md-6 mb-5 {{ !empty($medical->palpate_scalp) && $medical->palpate_scalp == '2' ? '' : 'd-none' }}" id="palpate_scalp_note">
                {{ Form::textarea('palpate_scalp_note',!empty($medical->palpate_scalp_note) ? $medical->palpate_scalp_note : null,['class' => 'form-control','rows'=>'1','placeholder' => 'Notes', !empty($medical->palpate_scalp_note) ? "disabled" : '', !empty($medical->palpate_scalp_note) ? "style='background: #d1cfcf !important;'" : '']) }}
            </div> -->
            <div class="col-md-6 mb-5 {{ !empty($medical->palpate_scalp) && $medical->palpate_scalp == '2' ? '' : 'd-none' }}" id="palpate_scalp_note">
                {{ Form::textarea('palpate_scalp_note',!empty($medical->palpate_scalp_note) ? $medical->palpate_scalp_note : null,['id' => 'palpate_scalp_note_textarea', 'class' => 'form-control','rows'=>'1','placeholder' => 'Notes'], !empty($medical->palpate_scalp_note) ? "disabled" : '', !empty($medical->palpate_scalp_note) ? "style='background: #d1cfcf !important;'" : '') }}
            </div>
        </div>

        <div class="col-md-6 mb-5">
            {{ Form::label('palpate_lymph','Palpate Lymph nodes (Video showing how to) 1 side at a time'.':', ['class' => 'form-label required']) }}
            <span class="is-valid">
                <div class="mt-2">
                    <input class="form-check-input" type="radio" name="palpate_lymph" value="1"
                            {{ !empty($medical->palpate_lymph) && $medical->palpate_lymph == "1" ? 'checked' : '' }} required {{ !empty($medical->palpate_lymph) ? "disabled" : '' }}>
                    <label class="form-label">Pass</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="palpate_lymph" value="2"
                            {{ !empty($medical->palpate_lymph) && $medical->palpate_lymph == "2" ? 'checked' : '' }} required {{ !empty($medical->palpate_lymph) ? "disabled" : '' }}>
                    <label class="form-label">Pass with notes</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="palpate_lymph" value="3"
                            {{ !empty($medical->palpate_lymph) && $medical->palpate_lymph == "3" ? 'checked' : '' }} required {{ !empty($medical->palpate_lymph) ? "disabled" : '' }}>
                    <label class="form-label">Fail</label>
                </div>
            </span>
            <!-- <div class="col-md-6 mb-5 {{ !empty($medical->palpate_lymph) && $medical->palpate_lymph == '2' ? '' : 'd-none' }}" id="palpate_lymph_note">
                {{ Form::textarea('palpate_lymph_note',!empty($medical->palpate_lymph_note) ? $medical->palpate_lymph_note : null,['class' => 'form-control','rows'=>'1','placeholder' => 'Notes', !empty($medical->palpate_lymph_note) ? "disabled" : '', !empty($medical->palpate_lymph_note) ? "style='background: #d1cfcf !important;'" : '']) }}
            </div> -->
            <div class="col-md-6 mb-5 {{ !empty($medical->palpate_lymph) && $medical->palpate_lymph == '2' ? '' : 'd-none' }}" id="palpate_lymph_note">
                {{ Form::textarea('palpate_lymph_note',!empty($medical->palpate_lymph_note) ? $medical->palpate_lymph_note : null,['id' => 'palpate_lymph_note_textarea', 'class' => 'form-control','rows'=>'1','placeholder' => 'Notes'], !empty($medical->palpate_lymph_note) ? "disabled" : '', !empty($medical->palpate_lymph_note) ? "style='background: #d1cfcf !important;'" : '') }}
            </div>
        </div>

        <div class="col-md-6 mb-5">
            {{ Form::label('body_art_interview', 'Body Art Interview: ', ['class' => 'form-label required']) }}
            <span class="is-valid">
                <div class="mt-2">
                    <input class="form-check-input" type="radio" name="body_art_interview" value="1"
                        {{ (isset($medical->body_art_interview) && $medical->body_art_interview == "1") ? 'checked' : '' }} required {{ !empty($medical->body_art_interview) ? "disabled" : '' }}>
                    <label class="form-label">Pass</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="body_art_interview" value="0"
                        {{ (isset($medical->body_art_interview) && $medical->body_art_interview == "0") ? 'checked' : '' }} required {{ !empty($medical->body_art_interview) ? "disabled" : '' }}>
                    <label class="form-label">Fail</label>
                </div>
            </span>
            <div class="col-md-6 mb-5" id="body_art_interview_note_container">
                {{ Form::textarea('body_art_interview_note', (!empty($medical->body_art_interview_note) && $medical->body_art_interview == "0") ? $medical->body_art_interview_note : null, ['class' => 'form-control', 'rows' => '3', 'placeholder' => 'Notes', !empty($medical->body_art_interview_note) ? "disabled" : '', !empty($medical->body_art_interview_note) ? "style='background: #d1cfcf !important;'" : '']) }}
            </div>
        </div>
        <hr>

        <!-- Form Ds start -->
        <!-- <div class="col-md-6 mb-5">
            {{ Form::label('form_ds_check', 'Form DS: ', ['class' => 'form-label required']) }}
            <span class="is-valid">
                <div class="mt-2">
                    <input class="form-check-input" type="radio" name="form_ds_check" value="1"
                        {{ (isset($medical->form_ds_check) && $medical->form_ds_check == "1") ? 'checked' : '' }} required {{ !empty($medical->form_ds_check) ? "disabled" : '' }}>
                    <label class="form-label">Pass</label>&nbsp;&nbsp;
                    <input class="form-check-input" type="radio" name="form_ds_check" value="2"
                        {{ (isset($medical->form_ds_check) && $medical->form_ds_check == "2") ? 'checked' : '' }} required {{ !empty($medical->form_ds_check) ? "disabled" : '' }}>
                    <label class="form-label">Fail</label>
                </div>
            </span>
            <div class="mb-5 {{ (isset($medical->form_ds_check) && $medical->form_ds_check == "2") ? '' : 'd-none' }}" id="form_ds_check_note">
                <div class="row align-items-center">
                    <div class="col-12">
                        <div class="row no-gutters justify-content-center">
                            <input type="hidden" name="form_ds[form_name]" value="form-ds">
                            <div class="row">
                                <div class="col-md-12" style="display: none;">
                                    <h2 class="h3 mb-4 text-center"> of  form submission</h2>
                                    <div class="col-md-12 mb-3 mt-3" style="display: none;">
                                        <textarea name="notes_by_nurse" class="form-control" placeholder="Notes" id="notes_by_nurse" rows="3"></textarea>
                                    </div>
                                    <div class="col-md-12 mb-3 mt-3" style="display: none;">
                                        <textarea name="notes_by_qa" class="form-control" placeholder="Notes" id="notes_by_qa" rows="3"></textarea>
                                    </div>
                                    <div class="col-md-12 mb-3 mt-3" style="display: none;">
                                        <textarea name="notes_by_cmo" class="form-control" placeholder="Notes" id="notes_by_cmo" rows="3"></textarea>
                                    </div>
                                </div>
                                <div class="drop-target">
                                    <meta content="text/html; charset=UTF-8" http-equiv="content-type">
                                    <style type="text/css">@import url(https://themes.googleusercontent.com/fonts/css?kit=JpwRW-6JgAz2BLtpzHgK_VThsKCZ2hb3HG0eq-MRgk4);ol{margin:0;padding:0}table td,table th{padding:0}.c3{padding-top:1pt;border-top-width:3pt;border-top-color:#622423;padding-bottom:0pt;line-height:1.0;orphans:2;border-top-style:solid;widows:2;text-align:left}.c1{color:#000000;font-weight:400;text-decoration:none;vertical-align:baseline;font-size:10.5pt;font-family:"Arial";font-style:normal}.c9{padding-top:0pt;padding-bottom:0pt;line-height:1.1500000000000001;orphans:2;widows:2;text-align:left}.c0{padding-top:0pt;padding-bottom:0pt;line-height:1.15;orphans:2;widows:2;text-align:left}.c11{padding-top:0pt;padding-bottom:0pt;line-height:1.15;orphans:2;widows:2;text-align:center}.c14{color:#000000;text-decoration:none;vertical-align:baseline;font-size:11pt;font-style:normal}.c4{color:#000000;text-decoration:none;vertical-align:baseline;font-family:"Arial";font-style:normal}.c8{background-color:#ffffff;max-width:540pt;padding:36pt 36pt 36pt 36pt}.c13{font-weight:700;font-family:"Calibri"}.c15{font-weight:400;font-family:"Arial"}.c10{font-weight:400;font-size:11pt}.c12{font-weight:700;font-size:16pt}.c5{font-weight:700;font-family:"Cambria"}.c2{font-size:10.5pt;font-weight:700}.c6{font-size:10.5pt}.c7{height:11pt}.title{padding-top:0pt;color:#000000;font-size:26pt;padding-bottom:3pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}.subtitle{padding-top:0pt;color:#666666;font-size:15pt;padding-bottom:16pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}li{color:#000000;font-size:11pt;font-family:"Arial"}p{margin:0;color:#000000;font-size:11pt;font-family:"Arial"}h1{padding-top:20pt;color:#000000;font-size:20pt;padding-bottom:6pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h2{padding-top:18pt;color:#000000;font-size:16pt;padding-bottom:6pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h3{padding-top:16pt;color:#434343;font-size:14pt;padding-bottom:4pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h4{padding-top:14pt;color:#666666;font-size:12pt;padding-bottom:4pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h5{padding-top:12pt;color:#666666;font-size:11pt;padding-bottom:4pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h6{padding-top:12pt;color:#666666;font-size:11pt;padding-bottom:4pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;font-style:italic;orphans:2;widows:2;text-align:left}</style>
                                    <div>
                                        <p class="c0">
                                            <span class="c4 c12">Informed Consent Educational Primer &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;FORM-DS</span>
                                        </p>
                                    </div>
                                    <p class="c11">
                                        <span class="c1">Venipuncture is the placement of the needle in your vein. </span>
                                    </p>
                                    <p class="c11">
                                        <span class="c1">Venipuncture is necessary for plasma donation or to collect a blood sample. </span>
                                    </p>
                                    <p class="c0">
                                        <span>Possible Side effects or Adverse Reactions Related to Plasmapheresis (Plasma Donation) </span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">1. The protein and/or red blood cell levels in your blood may be reduced. This may require a temporary deferral from the donation program until acceptable levels are restored. </span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">2. There is a chance that all of your red blood cells may not be returned to you for various reasons. If this blood loss happens, you should drink plenty of water and eat healthy foods. In addition, you may not be able to donate blood/plasma for two (2) months. </span>
                                    </p>
                                    <p class="c0">
                                            <span class="c1">3. Some people experience nausea, vomiting, lightheadedness/dizziness, fainting, low blood pressure, confusion and/or seizures (convulsions), due to a change in blood volume during or immediately after the donation.
                                                <br>4. Potential complications related to venipuncture: &nbsp;Hematomas or bruises - this happens when blood leaks from the vein where the needle went into the arm. &nbsp;Scarring &nbsp;Infection &nbsp;Nerve irritation
                                                </span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">5. Citrate is used to keep the blood from clotting before it is returned to you. Some people may have a Citrate Reaction. This consists of tingling feeling in the lips or fingers, hand/feet spasms or muscle cramping. A more severe Citrate Reaction would be muscle cramps, chest pain, shortness of breath, low blood pressure, or confusion. </span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">6. Allergic reactions are extremely rare. Allergic reactions could show up as flushing, itching, or a rash (such as hives). A severe allergic reaction might include wheezing, shortness of breath, stomach cramps or chest pain. Severe allergic reactions could be life-threatening. </span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">7. Rare side effects from donation may include chills, air embolism (air entering the vein), or red urine, due to break up of red blood cells in the machine. </span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">It is very important that you notify a Donor Center employee immediately if you begin to experience any of these symptoms. </span>
                                    </p>
                                    <p class="c0">
                                        <span>What questions do you have about: </span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">The plasmapheresis procedure? &nbsp;Possible side effects or adverse reactions? &nbsp;</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">How often you can donate? &nbsp;</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Donating at only one plasma center? &nbsp;</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Testing performed on your plasma? &nbsp;</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">The Informed Consent document? &nbsp;</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">The HIV/AIDS Information document? </span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Do you have any other questions?</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">&nbsp;</span>
                                    </p>
                                    <p class="c0">
                                        <span>Risks to Plasma</span>
                                        <span class="c1">&nbsp;</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">The following are risks to plasma, due to possible infections: </span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">If you EVER: &nbsp;Had HIV/AIDS or hepatitis &nbsp;</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Had a positive test for HIV (AIDS virus) &nbsp;</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Had a positive test for hepatitis &nbsp;</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Used needles to take drugs, steroids or anything not prescribed by your doctor &nbsp;</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Had a transplant, such as organ, bone marrow, cornea or dura matter graft &nbsp;</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Received bone, tissue, skin or live cells, from an animal, during surgery &nbsp;</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Taken Human Growth Hormone &nbsp;</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Had Ebola or Ebola-like (Sudan, Bundibugyo, and Taï Forest) virus infection or disease &nbsp;Received money, drugs or other payment for sex </span>
                                    </p>
                                    <p class="c0">
                                        <span>(Male Donors</span>
                                        <span class="c6">)</span>
                                        <span class="c1">&nbsp;Had sexual contact (sex) with another male, even once </span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">If you, in the last 12 months: &nbsp;</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Have you given money, drugs or other payment for sex &nbsp;</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Had a history of or been treated for syphilis &nbsp;</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Had a history of or been treated for gonorrhea</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">“Lived with” a person who has hepatitis (lived at same residence and shared kitchen and bathroom)</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Had a blood transfusion or received other blood products</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Had an accidental needle-stick involving exposure to blood</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Had contact with someone else’s blood</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Got a tattoo or a touch-up</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Got an ear or body piercing</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Been raped or sexually assaulted</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Have been in lock-up or jail or juvenile detention or prison for more than 3 consecutive days &nbsp;</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Received bone or tissue from another person, during surgery </span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Had sex with anyone who: </span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Has HIV/AIDS</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Has a positive test for HIV (AIDS virus) </span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Has hepatitis or syphilis</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Used needles to take drugs, steroids or anything not prescribed by his/her doctor </span>
                                    </p>
                                    <p class="c0">
                                        <span class="c6">(</span>
                                        <span>Female donors</span>
                                        <span class="c1">) Had sex with male who had sex with another male, even once Plasma </span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">To ensure your understanding of Risks to Plasma, please name 3 examples discussed today. </span>
                                    </p>
                                    <p class="c0">
                                        <span class="c4">Allergies</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Please tell me now if you have any allergies to latex, rubber, tapes (adhesives) or iodine.</span>
                                    </p>
                                    <p class="c0">
                                        <span>Post-Donation Donor Self-Exclusion</span>
                                    </p>
                                    <p class="c0">
                                        <span>If you are concerned about your suitability as a plasma donor after this or any donation:</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Contact the Donor Center</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Talk with the Donor Center Management to have your plasma destroyed</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">You may be deferred based on the information provided.</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Providing post-donation information will ensure that only the highest quality plasma is made into life saving medicine.</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c4">CONFIDENTIALITY &nbsp;</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Information provided to SuperHero Biologics, Inc. will be kept private, to the extent allowed by law. &nbsp;Regulatory agencies (such as the Food and Drug Administration [FDA] or companies that use collected plasma) may look at your information. &nbsp;</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Therefore, understand that absolute confidentiality cannot be guaranteed. </span>
                                    </p>
                                    <p class="c0">
                                        <span class="c4">Summary</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">We have reviewed the information regarding: </span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Donation Process, as described in the Donor Binder Possible Side Effects or Adverse Reactions Related to Plasmapheresis </span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Risks to Plasma </span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Post-donation Information </span>
                                    </p>
                                    <p class="c0">
                                        <span>Confidentiality </span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Do not donate if any of the items in the Risk to Plasma section are relevant to you. </span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Remember – you can stop donating at any time without explanation &nbsp;</span>
                                    </p>
                                    <p class="c0">
                                        <span class="c1">Do you have any questions? Do you still want to donate?</span>
                                    </p>
                                    <div>
                                        <p class="c3">
                                            <span class="c13">FORM-DS Page </span>
                                            <span class="c5">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Effective 31Jan24</span>
                                        </p>
                                        <div data-v-app="">
                                            <div data-v-2f8f7cc0="" class="position-relative input-wrapper pt-4">
                                                <input type="text" name="form_ds[text-input-1715328976386]" class="form-control rounded-0 mb-3 border-end-0 border-start-0" style="background-color: rgb(244, 250, 255);">
                                            </div>
                                            <div class="modal fade" tabindex="-1" id="modal-id-1715328976386">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    <div class="mb-3">
                                                                        <label for="tdBgColor" class="form-label"> Table Data Cell Color </label>
                                                                        <input type="color" class="form-control form-control-color" id="tdBgColor" title="Choose your color">
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="mb-3">
                                                                        <label for="textFieldColor-id-1715328976386" class="form-label"> Input background color </label>
                                                                        <input type="color" class="form-control form-control-color" id="textFieldColor-id-1715328976386" title="Choose your color">
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="mb-3">
                                                                        <label for="textFieldPlaceholder-id-1715328976386" class="form-label">Placeholder</label>
                                                                        <input type="text" class="form-control" id="textFieldPlaceholder-id-1715328976386">
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="mb-3">
                                                                        <label for="textFieldName-id-1715328976386" class="form-label"> Name </label>
                                                                        <input type="text" class="form-control" id="textFieldName-id-1715328976386">
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="mb-3">
                                                                        <label for="textFieldValue-id-1715328976386" class="form-label">Value</label>
                                                                        <input type="text" class="form-control" id="textFieldValue-id-1715328976386">
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="mb-3">
                                                                        <label for="textFieldMaxLength-id-1715328976386" class="form-label">Max Length</label>
                                                                        <input type="number" class="form-control" id="textFieldMaxLength-id-1715328976386">
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="form-check text-start">
                                                                        <input class="form-check-input" type="checkbox" id="textFieldRequired-id-1715328976386">
                                                                        <label class="form-check-label" for="textFieldRequired-id-1715328976386"> Required </label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div data-v-app="">
                                            <div data-v-2f8f7cc0="" class="position-relative input-wrapper pt-4">
                                                {{--<div data-v-2f8f7cc0="" class="btn-wrapper">
                                                    <button data-v-2f8f7cc0="" class="control-btn me-2">
                                                        <img data-v-2f8f7cc0="" src="/images/edit_icon.svg?eb7bc5aaeacf365ab9b099dc872f227e" alt="edit">
                                                    </button>
                                                    <button data-v-2f8f7cc0="" class="control-btn me-1">
                                                        <img data-v-2f8f7cc0="" src="/images/remove_icon.svg?6af010327c10a01672900f26b9d06c67" alt="edit">
                                                    </button>
                                                </div>--}}
                                                <input type="text" name="form_ds[text-input-1715328976386_second]" placeholder="" class="form-control rounded-0 mb-3 border-end-0 border-start-0" style="background-color: rgb(244, 250, 255);">
                                            </div>
                                            <div class="modal fade" tabindex="-1" id="modal-id-1715328976386">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    <div class="mb-3">
                                                                        <label for="tdBgColor" class="form-label"> Table Data Cell Color </label>
                                                                        <input type="color" class="form-control form-control-color" id="tdBgColor" title="Choose your color">
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="mb-3">
                                                                        <label for="textFieldColor-id-1715328976386" class="form-label"> Input background color </label>
                                                                        <input type="color" class="form-control form-control-color" id="textFieldColor-id-1715328976386" title="Choose your color">
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="mb-3">
                                                                        <label for="textFieldPlaceholder-id-1715328976386" class="form-label">Placeholder</label>
                                                                        <input type="text" class="form-control" id="textFieldPlaceholder-id-1715328976386">
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="mb-3">
                                                                        <label for="textFieldName-id-1715328976386" class="form-label"> Name </label>
                                                                        <input type="text" class="form-control" id="textFieldName-id-1715328976386">
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="mb-3">
                                                                        <label for="textFieldValue-id-1715328976386" class="form-label">Value</label>
                                                                        <input type="text" class="form-control" id="textFieldValue-id-1715328976386">
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="mb-3">
                                                                        <label for="textFieldMaxLength-id-1715328976386" class="form-label">Max Length</label>
                                                                        <input type="number" class="form-control" id="textFieldMaxLength-id-1715328976386">
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="form-check text-start">
                                                                        <input class="form-check-input" type="checkbox" id="textFieldRequired-id-1715328976386">
                                                                        <label class="form-check-label" for="textFieldRequired-id-1715328976386"> Required </label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
        <!-- Form Ds end
        <hr> -->
        <!-- Form y start 
        <input type="hidden" name="form_y[form_name]" value="form-y">
        <input type="hidden" name="form_y[sigImageData]" id="sigImageData">
        <div class="row align-items-center">
            <div class="col-12">
                <div class="row no-gutters justify-content-center">
                    <div class="row">
                        <div class="col-md-12" style="display: none;">
                            <h2 class="h3 mb-4 text-center"> of  form submission</h2>
                            <div class="col-md-12 mb-3 mt-3" style="display: none;">
                                <textarea name="notes_by_nurse" class="form-control" placeholder="Notes" id="notes_by_nurse" rows="3"></textarea>
                            </div>
                            <div class="col-md-12 mb-3 mt-3" style="display: none;">
                                <textarea name="notes_by_qa" class="form-control" placeholder="Notes" id="notes_by_qa" rows="3"></textarea>
                            </div>
                            <div class="col-md-12 mb-3 mt-3" style="display: none;">
                                <textarea name="notes_by_cmo" class="form-control" placeholder="Notes" id="notes_by_cmo" rows="3"></textarea>
                            </div>
                        </div>
                        <div class="drop-target">
                            <meta content="text/html; charset=UTF-8" http-equiv="content-type">
                            <style type="text/css">@import url(https://themes.googleusercontent.com/fonts/css?kit=JpwRW-6JgAz2BLtpzHgK_VThsKCZ2hb3HG0eq-MRgk4);ol{margin:0;padding:0}table td,table th{padding:0}.c9{border-right-style:solid;padding:5pt 5pt 5pt 5pt;border-bottom-color:#000000;border-top-width:1pt;border-right-width:1pt;border-left-color:#000000;vertical-align:top;border-right-color:#000000;border-left-width:1pt;border-top-style:solid;border-left-style:solid;border-bottom-width:1pt;width:180pt;border-top-color:#000000;border-bottom-style:solid}.c10{padding-top:1pt;border-top-width:3pt;border-top-color:#622423;padding-bottom:0pt;line-height:1.0;orphans:2;border-top-style:solid;widows:2;text-align:left}.c1{padding-top:0pt;padding-bottom:0pt;line-height:1.15;orphans:2;widows:2;text-align:left;height:11pt}.c0{color:#000000;font-weight:400;text-decoration:none;vertical-align:baseline;font-size:11pt;font-family:"Arial";font-style:normal}.c2{padding-top:0pt;padding-bottom:0pt;line-height:1.15;orphans:2;widows:2;text-align:center;height:11pt}.c13{color:#000000;font-weight:700;text-decoration:none;vertical-align:baseline;font-size:16pt;font-family:"Arial";font-style:italic}.c12{padding-top:0pt;padding-bottom:0pt;line-height:1.15;orphans:2;widows:2;text-align:left}.c4{padding-top:0pt;padding-bottom:0pt;line-height:1.15;orphans:2;widows:2;text-align:center}.c3{padding-top:0pt;padding-bottom:0pt;line-height:1.1500000000000001;orphans:2;widows:2;text-align:left}.c7{color:#000000;text-decoration:none;vertical-align:baseline;font-size:11pt;font-style:normal}.c15{padding-top:0pt;padding-bottom:0pt;line-height:1.0;text-align:left;height:11pt}.c5{padding-top:0pt;padding-bottom:0pt;line-height:1.0;text-align:center}.c17{border-spacing:0;border-collapse:collapse;margin-right:auto}.c8{padding-top:12pt;padding-bottom:0pt;line-height:0.06;text-align:left}.c18{background-color:#ffffff;max-width:540pt;padding:36pt 36pt 36pt 36pt}.c11{font-weight:700;font-family:"Cambria"}.c6{font-weight:700;font-family:"Calibri"}.c14{height:0pt}.c16{font-weight:700}.c19{height:11pt}.title{padding-top:0pt;color:#000000;font-size:26pt;padding-bottom:3pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}.subtitle{padding-top:0pt;color:#666666;font-size:15pt;padding-bottom:16pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}li{color:#000000;font-size:11pt;font-family:"Arial"}p{margin:0;color:#000000;font-size:11pt;font-family:"Arial"}h1{padding-top:20pt;color:#000000;font-size:20pt;padding-bottom:6pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h2{padding-top:18pt;color:#000000;font-size:16pt;padding-bottom:6pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h3{padding-top:16pt;color:#434343;font-size:14pt;padding-bottom:4pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h4{padding-top:14pt;color:#666666;font-size:12pt;padding-bottom:4pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h5{padding-top:12pt;color:#666666;font-size:11pt;padding-bottom:4pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h6{padding-top:12pt;color:#666666;font-size:11pt;padding-bottom:4pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;font-style:italic;orphans:2;widows:2;text-align:left}</style>
                            <div>
                                <p>
                                    <span class="c13">Prior to Donation HIV/AIDS &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; FORM-Y</span>
                                </p>
                                <p>
                                    <span class="c13">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Concealment Crime Disclosure</span>
                                </p>
                            </div>
                            <p class="c1">
                                <span class="c0"></span>
                            </p>
                            <p class="c12">
                                <span class="c16">Instructions</span>
                                <span class="c0">: The purpose of this form is to inform the donor on State specific requirements in California. By signing the form the donor submits an understanding to the information contained herein.</span>
                            </p>
                            <p class="c1">
                                <span class="c0"></span>
                            </p>
                            <p class="c1">
                                <span class="c0"></span>
                            </p>
                            <p class="c4">
                                <span class="c0">Dear Donor,</span>
                            </p>
                            <p class="c4">
                                <span class="c0">SuperHero Biologics, Inc. performs a screening test for the Human Immunodeficiency Virus (HIV) on every plasma donation you make.</span>
                            </p>
                            <p class="c4">
                                <span class="c0">At SuperHero Biologics, Inc. we must report Donor information to the local health department if you test positive for HIV. </span>
                            </p>
                            <p class="c4">
                                <span class="c0">In the State of California, you commit a misdemeanor that may be punishable by the authorities with imprisonment if you donate and have tested positive to HIV or been diagnosed with Acquired Immunodeficiency Syndrome (AIDS).</span>
                            </p>
                            <p class="c4">
                                <span class="c0">By signing the consent, I (the donor), admit to the best of my knowledge have never tested positive for HIV or Aids.</span>
                            </p>
                            <a id="t.d02280b849af74f5de38344b49d00ce3b359f11f"></a>
                            <a id="t.0"></a>
                            <table class="c17">
                                <tbody>
                                <tr class="c14">
                                    <td class="c9" colspan="1" rowspan="1" data-name="text" data-id="id-1715846732229">
                                        <div data-v-app="">
                                            <div data-v-2f8f7cc0="" class="position-relative input-wrapper pt-4">
                                                <input type="text" name="form_y[donor_name]" class="form-control rounded-0 mb-3 border-end-0 border-start-0" style="background-color: rgb(244, 250, 255);">
                                            </div>
                                            <div class="modal fade" tabindex="-1" id="modal-id-1715846732229">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    <div class="mb-3">
                                                                        <label for="tdBgColor" class="form-label"> Table Data Cell Color </label>
                                                                        <input type="color" class="form-control form-control-color" id="tdBgColor" title="Choose your color">
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="mb-3">
                                                                        <label for="textFieldColor-id-1715846732229" class="form-label"> Input background color </label>
                                                                        <input type="color" class="form-control form-control-color" id="textFieldColor-id-1715846732229" title="Choose your color">
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="mb-3">
                                                                        <label for="textFieldPlaceholder-id-1715846732229" class="form-label">Placeholder</label>
                                                                        <input type="text" class="form-control" id="textFieldPlaceholder-id-1715846732229">
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="mb-3">
                                                                        <label for="textFieldName-id-1715846732229" class="form-label"> Name </label>
                                                                        <input type="text" class="form-control" id="textFieldName-id-1715846732229">
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="mb-3">
                                                                        <label for="textFieldValue-id-1715846732229" class="form-label">Value</label>
                                                                        <input type="text" class="form-control" id="textFieldValue-id-1715846732229">
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="mb-3">
                                                                        <label for="textFieldMaxLength-id-1715846732229" class="form-label">Max Length</label>
                                                                        <input type="number" class="form-control" id="textFieldMaxLength-id-1715846732229">
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="form-check text-start">
                                                                        <input class="form-check-input" type="checkbox" id="textFieldRequired-id-1715846732229">
                                                                        <label class="form-check-label" for="textFieldRequired-id-1715846732229"> Required </label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="c9" colspan="1" rowspan="1" data-name="signature" data-id="id-1715846737386">
                                        <div data-v-app="">
                                            <div data-v-2f8f7cc0="" class="position-relative input-wrapper pt-4">
                                                <h6 class="text-center">Enter your signature here</h6>
                                                <div>
                                                    <div style="width: 250px; height: 250px; margin: 0px auto; background: rgba(239, 239, 239, 0.63);">
                                                        <canvas id="sig-canvas" width="250" height="250">
                                                            Get a better browser, bro.
                                                        </canvas>
                                                    </div>
                                                    <div class="p-2 d-flex justify-content-center align-items-center">
                                                        <button type="button" class="me-2" id="sig-clearBtn">Clear</button>
                                                        <button type="button" class="saveSignature" id='sig-submitBtn' onclick="saveSignature()">Save</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="c9" colspan="1" rowspan="1" data-name="datepicker" data-id="id-1715846738786">
                                        <div data-v-app="">
                                            <div data-v-2f8f7cc0="" class="position-relative input-wrapper pt-4">
                                                <input name="form_y[date]" class="form-control mb-3 border-end-0 border-start-0 rounded-0" type="date">
                                            </div>
                                            <div class="modal fade" tabindex="-1" id="modal-id-1715846738786">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    <div class="mb-3">
                                                                        <label for="tdBgColor" class="form-label"> Table Data Cell Color </label>
                                                                        <input type="color" class="form-control form-control-color" id="tdBgColor" title="Choose your color">
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="mb-3">
                                                                        <label for="dateName-id-1715846738786" class="form-label"> Name </label>
                                                                        <input type="text" class="form-control" id="dateName-id-1715846738786">
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="form-check text-start mb-3">
                                                                        <input class="form-check-input" type="checkbox" id="dateRequired-id-1715846738786">
                                                                        <label class="form-check-label" for="dateRequired-id-1715846738786"> Required </label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="form-check text-start mb-3">
                                                                        <input class="form-check-input" type="checkbox" id="dateTime-id-1715846738786">
                                                                        <label class="form-check-label" for="dateTime-id-1715846738786"> Date and Time </label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="c14">
                                    <td class="c9" colspan="1" rowspan="1">
                                        <p class="c5">
                                            <span class="c0">Donor Name:</span>
                                        </p>
                                    </td>
                                    <td class="c9" colspan="1" rowspan="1">
                                        <p class="c5">
                                            <span class="c0">Donor Signature:</span>
                                        </p>
                                    </td>
                                    <td class="c9" colspan="1" rowspan="1">
                                        <p class="c5">
                                            <span class="c0">Date:</span>
                                        </p>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                            <p class="c1">
                                <span class="c0"></span>
                            </p>
                            <div>
                                <p class="">
                                    <span>FORM-Y Page </span>
                                    <span class="c11">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;Effective 31Jan24</span>
                                </p>
                                <p class="c3">
                                    <span class="c0">Refer to SC-F &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;SuperHero Biologics</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        Form y end
        <hr> -->
        <!-- form dm start
        <div class="row align-items-center">
            <input type="hidden" name="form_dm[form_name]" value="form-dm">
            <div class="col-12">
                <div class="row no-gutters justify-content-center">
                    <div class="row">
                        <div class="col-md-12" style="display: none;">
                            <h2 class="h3 mb-4 text-center"> of  form submission</h2>
                            <div class="col-md-12 mb-3 mt-3" style="display: none;">
                                <textarea name="notes_by_nurse" class="form-control" placeholder="Notes" id="notes_by_nurse" rows="3"></textarea>
                            </div>
                            <div class="col-md-12 mb-3 mt-3" style="display: none;">
                                <textarea name="notes_by_qa" class="form-control" placeholder="Notes" id="notes_by_qa" rows="3"></textarea>
                            </div>
                            <div class="col-md-12 mb-3 mt-3" style="display: none;">
                                <textarea name="notes_by_cmo" class="form-control" placeholder="Notes" id="notes_by_cmo" rows="3"></textarea>
                            </div>
                        </div>
                        <div class="drop-target">
                            <meta content="text/html; charset=UTF-8" http-equiv="content-type">
                            <style type="text/css">@import url(https://themes.googleusercontent.com/fonts/css?kit=JpwRW-6JgAz2BLtpzHgK_VThsKCZ2hb3HG0eq-MRgk4);ul.lst-kix_7zszp9b0sh3-4{list-style-type:none}.lst-kix_2c7zd1e36zvl-6>li:before{content:"\0025cf   "}.lst-kix_2c7zd1e36zvl-7>li:before{content:"\0025cb   "}.lst-kix_7zszp9b0sh3-2>li:before{content:"  "}.lst-kix_7zszp9b0sh3-3>li:before{content:"\0025cf   "}ul.lst-kix_7zszp9b0sh3-5{list-style-type:none}ul.lst-kix_7zszp9b0sh3-6{list-style-type:none}ul.lst-kix_7zszp9b0sh3-7{list-style-type:none}.lst-kix_2c7zd1e36zvl-5>li:before{content:"\0025a0   "}ul.lst-kix_7zszp9b0sh3-8{list-style-type:none}.lst-kix_2c7zd1e36zvl-8>li:before{content:"\0025a0   "}.lst-kix_7zszp9b0sh3-0>li:before{content:"  "}.lst-kix_7zszp9b0sh3-4>li:before{content:"\0025cb   "}ul.lst-kix_2c7zd1e36zvl-8{list-style-type:none}.lst-kix_2c7zd1e36zvl-3>li:before{content:"\0025cf   "}.lst-kix_2c7zd1e36zvl-2>li:before{content:"\0025a0   "}.lst-kix_2c7zd1e36zvl-4>li:before{content:"\0025cb   "}ul.lst-kix_7zszp9b0sh3-0{list-style-type:none}.lst-kix_7zszp9b0sh3-1>li:before{content:"  "}ul.lst-kix_7zszp9b0sh3-1{list-style-type:none}ul.lst-kix_7zszp9b0sh3-2{list-style-type:none}ul.lst-kix_7zszp9b0sh3-3{list-style-type:none}.lst-kix_2c7zd1e36zvl-0>li:before{content:"  "}.lst-kix_2c7zd1e36zvl-1>li:before{content:"  "}.lst-kix_7zszp9b0sh3-8>li:before{content:"\0025a0   "}ul.lst-kix_2c7zd1e36zvl-7{list-style-type:none}ul.lst-kix_2c7zd1e36zvl-6{list-style-type:none}.lst-kix_7zszp9b0sh3-6>li:before{content:"\0025cf   "}.lst-kix_7zszp9b0sh3-7>li:before{content:"\0025cb   "}ul.lst-kix_2c7zd1e36zvl-5{list-style-type:none}ul.lst-kix_2c7zd1e36zvl-4{list-style-type:none}ul.lst-kix_2c7zd1e36zvl-3{list-style-type:none}ul.lst-kix_2c7zd1e36zvl-2{list-style-type:none}.lst-kix_7zszp9b0sh3-5>li:before{content:"\0025a0   "}ul.lst-kix_2c7zd1e36zvl-1{list-style-type:none}ul.lst-kix_2c7zd1e36zvl-0{list-style-type:none}ol{margin:0;padding:0}table td,table th{padding:0}.c2{border-right-style:solid;padding-top:5pt;border-top-width:0pt;border-right-width:0pt;padding-left:11pt;padding-bottom:0pt;line-height:1.15;border-left-width:0pt;border-top-style:solid;border-left-style:solid;border-bottom-width:0pt;border-bottom-style:solid;orphans:2;widows:2;text-align:left;padding-right:0pt}.c3{border-right-style:solid;padding-top:5pt;border-top-width:0pt;border-right-width:0pt;padding-left:11pt;padding-bottom:0pt;line-height:1.2;border-left-width:0pt;border-top-style:solid;border-left-style:solid;border-bottom-width:0pt;border-bottom-style:solid;orphans:2;widows:2;text-align:center;padding-right:0pt}.c8{border-right-style:solid;padding-top:3pt;border-top-width:0pt;border-right-width:0pt;padding-left:10pt;padding-bottom:0pt;line-height:1.15;border-left-width:0pt;border-top-style:solid;border-left-style:solid;border-bottom-width:0pt;border-bottom-style:solid;orphans:2;widows:2;text-align:left;padding-right:0pt}.c1{border-right-style:solid;padding-top:0pt;border-top-width:0pt;border-right-width:0pt;padding-bottom:0pt;line-height:1.0;border-top-style:solid;border-bottom-width:0pt;border-bottom-style:solid;orphans:2;widows:2;text-align:left;padding-right:0pt}.c16{border-right-style:solid;padding-top:0pt;border-top-width:0pt;border-right-width:0pt;padding-bottom:0pt;line-height:1.0;border-top-style:solid;border-bottom-width:0pt;border-bottom-style:solid;orphans:2;widows:2;text-align:center;padding-right:0pt}.c6{padding-top:1pt;border-top-width:3pt;border-top-color:#622423;padding-bottom:0pt;line-height:1.0;orphans:2;border-top-style:solid;widows:2;text-align:left}.c7{padding-top:0pt;padding-bottom:0pt;line-height:1.15;orphans:2;widows:2;text-align:left;height:11pt}.c0{color:#000000;font-weight:400;text-decoration:none;vertical-align:baseline;font-size:11pt;font-family:"Arial";font-style:normal}.c20{-webkit-text-decoration-skip:none;color:#ff0000;text-decoration:underline;vertical-align:baseline;text-decoration-skip-ink:none;font-family:"Arial";font-style:normal}.c5{color:#000000;text-decoration:none;vertical-align:baseline;font-size:11pt;font-family:"Arial";font-style:normal}.c19{padding-top:0pt;padding-bottom:0pt;line-height:1.15;orphans:2;widows:2;text-align:left}.c10{padding-top:0pt;padding-bottom:0pt;line-height:1.1500000000000001;orphans:2;widows:2;text-align:left}.c9{color:#000000;text-decoration:none;vertical-align:baseline;font-size:11pt;font-family:"Calibri";font-style:normal}.c13{color:#000000;text-decoration:none;vertical-align:baseline;font-size:16pt;font-family:"Arial";font-style:italic}.c11{padding-top:12pt;padding-bottom:0pt;line-height:0.06;text-align:left}.c15{background-color:#ffffff;max-width:540pt;padding:36pt 36pt 36pt 36pt}.c14{background-color:#ffffff;font-size:16pt;font-style:italic}.c18{height:11pt}.c17{font-size:11pt}.c12{font-family:"Calibri"}.c4{font-weight:700}.c21{font-family:"Cambria"}.title{padding-top:0pt;color:#000000;font-size:26pt;padding-bottom:3pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}.subtitle{padding-top:0pt;color:#666666;font-size:15pt;padding-bottom:16pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}li{color:#000000;font-size:11pt;font-family:"Arial"}p{margin:0;color:#000000;font-size:11pt;font-family:"Arial"}h1{padding-top:20pt;color:#000000;font-size:20pt;padding-bottom:6pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h2{padding-top:18pt;color:#000000;font-size:16pt;padding-bottom:6pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h3{padding-top:16pt;color:#434343;font-size:14pt;padding-bottom:4pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h4{padding-top:14pt;color:#666666;font-size:12pt;padding-bottom:4pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h5{padding-top:12pt;color:#666666;font-size:11pt;padding-bottom:4pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h6{padding-top:12pt;color:#666666;font-size:11pt;padding-bottom:4pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;font-style:italic;orphans:2;widows:2;text-align:left}</style>
                            <div>
                                <p class="c11">
                                    <span class="c4 c14">HIV &amp; Aids Disclosure &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;FORM-DM</span>
                                </p>
                            </div>
                            <p class="c19">
                                <span class="c4">Instructions</span>
                                <span class="c0">: The purpose of this form is to give an understanding of the requirements by donors to disclose any information regarding the risks of HIV and Aids. This form is to be administered during every donation.</span>
                            </p>
                            <p>
                                <span class="c0">HIV is the Human Immunodeficiency Virus that causes AIDS (Acquired Immunodeficiency Syndrome). HIV/AIDS is an illness that damages the immune system. The immune system protects the body from infection and disease.</span>
                            </p>
                            <p>
                                <span class="c0">SuperHero Biologics, Inc. (SHB) is committed to collecting safe plasma which is free of infection. SHB also needs your help to keep the plasma safe.</span>
                            </p>
                            <h2 class="c3" id="h.k8hxpiefx844">
                                <span class="c4 c5">Listed below are items associated with HIV/AIDS. </span>
                            </h2>
                            <h2 class="c3" id="h.sofijlm6sqsi">
                                <span class="c4 c17">If any of the items listed below apply to you then please do not donate plasma.</span>
                            </h2>
                            <p class="c1">
                                <span class="c0">Had a positive test for HIV or AIDS.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">Have HIV/AIDS signs or symptoms:</span>
                            </p>
                            <p class="c1">
                                <span class="c0">Had a positive test for HIV or AIDS.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">Have HIV/AIDS signs or symptoms:</span>
                            </p>
                            <p class="c1">
                                <span class="c0">Unexplained weight loss.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">Night sweats.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">Blue or purple spots in your mouth or skin.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">Swollen lymph nodes for more than 1 month.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">White spots or unusual sores in your mouth.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">Temperature more than 100.5 F for more than 10 days.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">Cough that won’t go away.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">Shortness of breath.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">Diarrhea that won’t go away.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">Sore throat.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">Used needles to take drugs, steroids or anything not prescribed by your doctor.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">Had a positive test for hepatitis.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">Had a transplant such as organ, bone marrow, cornea or dura mater graft.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">Received bone, tissue, skin or live cells, from an animal during surgery.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">(Male donors) Had sexual contact with another male even once.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">Received money, drugs or other payment for sex.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">Had sex with anyone described above, during the past 12 months.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">Had a history of or been treated for syphilis or gonorrhea during the past 12 months.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">Had a blood transfusion or received other blood products during the past 12 months.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">Receipt of a FDA-licensed plasma derivative other than a clotting factor concentrate (e.g., ALBUMIN (HUMAN)) is not a basis for exclusion.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">In jail, prison, lock-up, or juvenile detention for more than 3 consecutive days during the past 12 months.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">Rape or sexual assault during the past 12 months.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">Had an accidental needle-stick involving contact with blood during the past 12 months.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">It is important that you do not donate if any of the above items apply to you. </span>
                            </p>
                            <p class="c1">
                                <span class="c4">Do not donate</span>
                                <span class="c0">&nbsp;for the purpose being tested for HIV/AIDS. Contact the local health department if you want HIV/AIDS testing.</span>
                            </p>
                            <p class="c16">
                                <span class="c5 c4">FACTS ABOUT HIV/AIDS TESTS</span>
                            </p>
                            <p class="c1">
                                <span class="c0">Every unit of blood or plasma you donate will be tested for HIV/AIDS virus and antibodies to HIV/AIDS.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">Antibodies may develop in response to exposure to the HIV/AIDS virus. Tests for antibodies do not detect the actual HIV/AIDS virus.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">The tests done on your blood are screening tests required by the Food and Drug Administration (FDA) to qualify you as a donor.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">These screening tests are NOT diagnostic tests.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">You will not be allowed to donate blood or plasma with a positive test for HIV/AIDS virus or antibodies.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">If additional testing does not prove you have an infection, you still cannot donate.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">Any test can have a false positive result. False positive means the test result is positive but you do not have the infection.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">If a test for HIV/AIDS is positive, SHB will mail a notice to you at the address you have provided, requesting you to return to the donor center to discuss test results.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">Your name will be entered on a national list of permanently deferred donors.</span>
                            </p>
                            <p class="c1">
                                <span class="c0">There is a time between exposure to the virus and when the infection can be identified by a test. This is called the window period. During the window period, HIV/AIDS can be passed to others even though the HIV testing is negative.</span>
                            </p>
                            <div class="mt-5 pt-3">
                                <p>
                                    <span class="c4 c12">FORM-DM Page </span>
                                    <span class="c4 c21">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;Effective 31Jan24</span>
                                </p>
                                <p data-name="text" data-id="id-1715718877341">
                                <div data-v-app="">
                                    <div data-v-2f8f7cc0="" class="position-relative input-wrapper pt-4">
                                        <input type="text" name="form_dm[text-input-17157188773413]" class="form-control rounded-0 mb-3 border-end-0 border-start-0" style="background-color: rgb(244, 250, 255);">
                                    </div>
                                    <div class="modal fade" tabindex="-1" id="modal-id-1715718877341">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="tdBgColor" class="form-label"> Table Data Cell Color </label>
                                                                <input type="color" class="form-control form-control-color" id="tdBgColor" title="Choose your color">
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="textFieldColor-id-1715718877341" class="form-label"> Input background color </label>
                                                                <input type="color" class="form-control form-control-color" id="textFieldColor-id-1715718877341" title="Choose your color">
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="textFieldPlaceholder-id-1715718877341" class="form-label">Placeholder</label>
                                                                <input type="text" class="form-control" id="textFieldPlaceholder-id-1715718877341">
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="textFieldName-id-1715718877341" class="form-label"> Name </label>
                                                                <input type="text" class="form-control" id="textFieldName-id-1715718877341">
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="textFieldValue-id-1715718877341" class="form-label">Value</label>
                                                                <input type="text" class="form-control" id="textFieldValue-id-1715718877341">
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="textFieldMaxLength-id-1715718877341" class="form-label">Max Length</label>
                                                                <input type="number" class="form-control" id="textFieldMaxLength-id-1715718877341">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="form-check text-start">
                                                                <input class="form-check-input" type="checkbox" id="textFieldRequired-id-1715718877341">
                                                                <label class="form-check-label" for="textFieldRequired-id-1715718877341"> Required </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div data-v-app="">
                                    <div data-v-2f8f7cc0="" class="position-relative input-wrapper pt-4">
                                        <input type="text" name="form_dm[text-input-1715718877341]" placeholder="" class="form-control rounded-0 mb-3 border-end-0 border-start-0" style="background-color: rgb(244, 250, 255);">
                                    </div>
                                    <div class="modal fade" tabindex="-1" id="modal-id-1715718877341">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="tdBgColor" class="form-label"> Table Data Cell Color </label>
                                                                <input type="color" class="form-control form-control-color" id="tdBgColor" title="Choose your color">
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="textFieldColor-id-1715718877341" class="form-label"> Input background color </label>
                                                                <input type="color" class="form-control form-control-color" id="textFieldColor-id-1715718877341" title="Choose your color">
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="textFieldPlaceholder-id-1715718877341" class="form-label">Placeholder</label>
                                                                <input type="text" class="form-control" id="textFieldPlaceholder-id-1715718877341">
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="textFieldName-id-1715718877341" class="form-label"> Name </label>
                                                                <input type="text" class="form-control" id="textFieldName-id-1715718877341">
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="textFieldValue-id-1715718877341" class="form-label">Value</label>
                                                                <input type="text" class="form-control" id="textFieldValue-id-1715718877341">
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="textFieldMaxLength-id-1715718877341" class="form-label">Max Length</label>
                                                                <input type="number" class="form-control" id="textFieldMaxLength-id-1715718877341">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="form-check text-start">
                                                                <input class="form-check-input" type="checkbox" id="textFieldRequired-id-1715718877341">
                                                                <label class="form-check-label" for="textFieldRequired-id-1715718877341"> Required </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        form dm end 
        <hr>-->
        <!-- form dq start
        <div class="row align-items-center">
            <input type="hidden" name="form_dq[form_name]" value="form-dq">
            <div class="col-12">
                <div class="row no-gutters justify-content-center">
                    <div class="row">
                        <div class="col-md-12" style="display: none;">
                            <h2 class="h3 mb-4 text-center"> of  form submission</h2>
                            <div class="col-md-12 mb-3 mt-3" style="display: none;">
                                <textarea name="notes_by_nurse" class="form-control" placeholder="Notes" id="notes_by_nurse" rows="3"></textarea>
                            </div>
                            <div class="col-md-12 mb-3 mt-3" style="display: none;">
                                <textarea name="notes_by_qa" class="form-control" placeholder="Notes" id="notes_by_qa" rows="3"></textarea>
                            </div>
                            <div class="col-md-12 mb-3 mt-3" style="display: none;">
                                <textarea name="notes_by_cmo" class="form-control" placeholder="Notes" id="notes_by_cmo" rows="3"></textarea>
                            </div>
                        </div>
                        <div class="drop-target">
                            <meta content="text/html; charset=UTF-8" http-equiv="content-type">
                            <style type="text/css">@import url(https://themes.googleusercontent.com/fonts/css?kit=JpwRW-6JgAz2BLtpzHgK_VThsKCZ2hb3HG0eq-MRgk4);.lst-kix_89kf9j5u1xt4-0>li:before{content:"  "}.lst-kix_89kf9j5u1xt4-3>li:before{content:"\0025cf   "}.lst-kix_89kf9j5u1xt4-1>li:before{content:"\0025cb   "}.lst-kix_89kf9j5u1xt4-2>li:before{content:"\0025a0   "}ul.lst-kix_89kf9j5u1xt4-2{list-style-type:none}ul.lst-kix_89kf9j5u1xt4-1{list-style-type:none}.lst-kix_89kf9j5u1xt4-7>li:before{content:"\0025cb   "}.lst-kix_89kf9j5u1xt4-8>li:before{content:"\0025a0   "}ul.lst-kix_89kf9j5u1xt4-4{list-style-type:none}ul.lst-kix_89kf9j5u1xt4-3{list-style-type:none}ul.lst-kix_89kf9j5u1xt4-0{list-style-type:none}.lst-kix_89kf9j5u1xt4-4>li:before{content:"\0025cb   "}ul.lst-kix_89kf9j5u1xt4-6{list-style-type:none}.lst-kix_89kf9j5u1xt4-5>li:before{content:"\0025a0   "}ul.lst-kix_89kf9j5u1xt4-5{list-style-type:none}.lst-kix_89kf9j5u1xt4-6>li:before{content:"\0025cf   "}ul.lst-kix_89kf9j5u1xt4-8{list-style-type:none}ul.lst-kix_89kf9j5u1xt4-7{list-style-type:none}ol{margin:0;padding:0}table td,table th{padding:0}.c2{border-right-style:solid;padding:5pt 5pt 5pt 5pt;border-bottom-color:#000000;border-top-width:1pt;border-right-width:1pt;border-left-color:#000000;vertical-align:top;border-right-color:#000000;border-left-width:1pt;border-top-style:solid;border-left-style:solid;border-bottom-width:1pt;width:414pt;border-top-color:#000000;border-bottom-style:solid}.c7{border-right-style:solid;padding:5pt 5pt 5pt 5pt;border-bottom-color:#000000;border-top-width:1pt;border-right-width:1pt;border-left-color:#000000;vertical-align:top;border-right-color:#000000;border-left-width:1pt;border-top-style:solid;border-left-style:solid;border-bottom-width:1pt;width:102.8pt;border-top-color:#000000;border-bottom-style:solid}.c8{padding-top:1pt;border-top-width:3pt;border-top-color:#622423;padding-bottom:0pt;line-height:1.0;orphans:2;border-top-style:solid;widows:2;text-align:left}.c18{color:#000000;font-weight:700;text-decoration:none;vertical-align:baseline;font-size:11pt;font-family:"Calibri";font-style:normal}.c1{padding-top:0pt;padding-bottom:0pt;line-height:1.15;orphans:2;widows:2;text-align:left;height:11pt}.c0{color:#000000;font-weight:400;text-decoration:none;vertical-align:baseline;font-size:10pt;font-family:"Arial";font-style:normal}.c5{color:#000000;font-weight:700;text-decoration:none;vertical-align:baseline;font-size:16pt;font-family:"Arial";font-style:normal}.c25{padding-top:0pt;padding-bottom:0pt;line-height:1.15;orphans:2;widows:2;text-align:left}.c9{padding-top:0pt;padding-bottom:0pt;line-height:1.1500000000000001;orphans:2;widows:2;text-align:left}.c6{color:#000000;text-decoration:none;vertical-align:baseline;font-family:"Arial";font-style:normal}.c4{padding-top:0pt;padding-bottom:0pt;line-height:1.0;text-align:left}.c21{border-spacing:0;border-collapse:collapse;margin-right:auto}.c11{background-color:#ffffff;max-width:525.6pt;padding:43.2pt 43.2pt 43.2pt 43.2pt}.c12{font-weight:400;font-size:11pt}.c22{font-weight:700;font-family:"Calibri"}.c3{font-size:10pt;font-weight:700}.c16{font-weight:700;font-family:"Cambria"}.c23{height:101.7pt}.c13{height:36pt}.c19{font-size:10pt}.c15{height:24pt}.c24{height:86.5pt}.c14{height:67.2pt}.c17{height:93.5pt}.c10{height:81pt}.c20{height:0pt}.title{padding-top:0pt;color:#000000;font-size:26pt;padding-bottom:3pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}.subtitle{padding-top:0pt;color:#666666;font-size:15pt;padding-bottom:16pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}li{color:#000000;font-size:11pt;font-family:"Arial"}p{margin:0;color:#000000;font-size:11pt;font-family:"Arial"}h1{padding-top:20pt;color:#000000;font-size:20pt;padding-bottom:6pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h2{padding-top:18pt;color:#000000;font-size:16pt;padding-bottom:6pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h3{padding-top:16pt;color:#434343;font-size:14pt;padding-bottom:4pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h4{padding-top:14pt;color:#666666;font-size:12pt;padding-bottom:4pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h5{padding-top:12pt;color:#666666;font-size:11pt;padding-bottom:4pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;orphans:2;widows:2;text-align:left}h6{padding-top:12pt;color:#666666;font-size:11pt;padding-bottom:4pt;font-family:"Arial";line-height:1.15;page-break-after:avoid;font-style:italic;orphans:2;widows:2;text-align:left}</style>
                            <div>
                                <p class="c25">
                                    <span class="c5">Plasmapheresis: Informed Consent &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;FORM-DQ</span>
                                </p>
                            </div>
                            <p class="c1">
                                <span class="c0"></span>
                            </p>
                            <a id="t.5511b24ee64e251ce62fc4109d7a4edb11585c46"></a>
                            <a id="t.0"></a>
                            <table class="c21">
                                <tbody>
                                <tr class="c13">
                                    <td class="c7" colspan="1" rowspan="1">
                                        <p class="c4">
                                            <span>What is Blood Plasma?</span>
                                        </p>
                                    </td>
                                    <td class="c2" colspan="1" rowspan="1">
                                        <p class="c4">
                                            <span class="c0">Blood is made of: Red blood cells, White blood cells, platelets and plasma. </span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">Plasma contains proteins that are used to make life-saving medicines.</span>
                                        </p>
                                    </td>
                                </tr>
                                <tr class="c14">
                                    <td class="c7" colspan="1" rowspan="1">
                                        <p class="c4">
                                            <span>Plasmapheresis</span>
                                        </p>
                                    </td>
                                    <td class="c2" colspan="1" rowspan="1">
                                        <p class="c4">
                                            <span class="c3">I understand</span>
                                            <span class="c0">&nbsp;that during plasmapheresis (plasma donation): • Blood is taken out of my body by a machine. • The blood is separated into plasma and red blood cells by the machine. • Plasma is collected and • All blood components except the plasma are returned to me by the machine. The amount of plasma that I will be allowed to donate is based on my weight, as regulated by law. I will be compensated for my donation.</span>
                                        </p>
                                    </td>
                                </tr>
                                <tr class="c23">
                                    <td class="c7" colspan="1" rowspan="1">
                                        <p class="c4">
                                            <span>Donation Frequency</span>
                                        </p>
                                    </td>
                                    <td class="c2" colspan="1" rowspan="1">
                                        <p class="c4">
                                            <span class="c0">There must be 2 days between each plasma donation. Only 2 plasma donations are allowed in any 7-day period. </span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">If you donate more than 2 times in any 7-day period you will be deferred. A deferral is a time when I cannot donate plasma, in order to protect my health. </span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">A minimum of 2 donations is required for my plasma to be used to make medicines. &nbsp;</span>
                                        </p>
                                        <p class="c4">
                                            <span class="c3">I understand</span>
                                            <span class="c0">&nbsp;that I should not participate in any other plasma or blood donation programs while donating. </span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">If I participate in multiple programs, this could result in a permanent deferral.</span>
                                        </p>
                                    </td>
                                </tr>
                                <tr class="c24">
                                    <td class="c7" colspan="1" rowspan="1">
                                        <p class="c4">
                                            <span>Donor Evaluation </span>
                                        </p>
                                    </td>
                                    <td class="c2" colspan="1" rowspan="1">
                                        <p class="c4">
                                            <span class="c0">I understand that I must meet all donor criteria each time I want to donate. Donor criteria is set by regulatory agencies. If I do not meet all donor criteria, I may be temporarily or permanently deferred. I will be asked questions before each donation to determine if: &nbsp;</span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">I meet donor criteria. &nbsp;</span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">There is a potential risk to the plasma I donate. &nbsp;</span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">I have a condition that might not make it safe for me to donate plasma. </span>
                                        </p>
                                        <p class="c4">
                                            <span class="c3">I understand </span>
                                            <span class="c0">that I must answer all screening questions truthfully. This is to make sure the donation process is safe for me and the plasma is also safe. </span>
                                        </p>
                                    </td>
                                </tr>
                                <tr class="c13">
                                    <td class="c7" colspan="1" rowspan="1">
                                        <p class="c4">
                                            <span>Assessment Before Donation </span>
                                        </p>
                                    </td>
                                    <td class="c2" colspan="1" rowspan="1">
                                        <p class="c4">
                                            <span class="c0">Before donation, screening assessment includes: &nbsp;Answering health and medical questions. &nbsp;Vital signs (temperature, pulse, blood pressure, and weight). &nbsp;Blood tests for protein and hematocrit (red blood cell level). &nbsp;</span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">Donor suitability examination as required by law. </span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">I will be deferred if any screening assessment is out of range. </span>
                                        </p>
                                        <p class="c4">
                                            <span class="c3">I understand</span>
                                            <span class="c0">&nbsp;that I can only donate plasma when all screening assessments are within established ranges.</span>
                                        </p>
                                    </td>
                                </tr>
                                <tr class="c17">
                                    <td class="c7" colspan="1" rowspan="1">
                                        <p class="c4">
                                            <span>Possible Side Effects And Adverse Reactions </span>
                                        </p>
                                    </td>
                                    <td class="c2" colspan="1" rowspan="1">
                                        <p class="c4">
                                            <span class="c0">I realize that plasma donation could result in: &nbsp;</span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">Scarring related to venipuncture. &nbsp;</span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">A hematoma or bruising at the venipuncture site. &nbsp;</span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">Changes to my hematocrit and/or protein levels. &nbsp;</span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">Infection at the venipuncture site. &nbsp;</span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">Nerve irritation. &nbsp;</span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">Nausea, vomiting, light-headedness/dizziness, fainting, low blood pressure, confusion or seizures (convulsions). &nbsp;</span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">An 8-week deferral when there is blood loss or failure to return red blood cells. </span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">Air embolism (air entering vein). &nbsp;</span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">A tingling feeling in the lips or fingers, hand/feet spasms or muscle cramping due to the citrate anticoagulant used in the plasmapheresis procedure. &nbsp;</span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">Allergic reactions such as flushing, itching, hives, stomach cramps, chest pain, and wheezing, shortness of breath, which may vary in severity from mild to life threatening.</span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">Red urine due to break up of red cells in the machine. </span>
                                        </p>
                                        <p class="c4">
                                            <span class="c3">I will notify donor center staff</span>
                                            <span class="c0">&nbsp;immediately if any of the above occurs. </span>
                                        </p>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="c7" colspan="1" rowspan="1">
                                        <p class="c4">
                                            <span>Post-Donation Donor Self Exclusion </span>
                                        </p>
                                    </td>
                                    <td class="c2" colspan="1" rowspan="1">
                                        <p class="c4">
                                            <span class="c0">If I am concerned about my suitability as a plasma donor after this (or any) donation I will: &nbsp;Call the Donor Center. &nbsp;Talk with Center Management to have my plasma destroyed.</span>
                                        </p>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="c7" colspan="1" rowspan="1">
                                        <p class="c4">
                                            <span>Donor Confidentiality</span>
                                        </p>
                                    </td>
                                    <td class="c2" colspan="1" rowspan="1">
                                        <p class="c4">
                                            <span class="c0">I understand that my information will be kept private, to the extent allowed by law: &nbsp;Information is kept in a secure electronic or hard copy format. </span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">Only authorized staff has access to this information. &nbsp;</span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">Regulatory agencies (such as the Food and Drug Administration [FDA]) or companies that use collected plasma may look at my information. &nbsp;</span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">Donor test result information may be provided to a healthcare professional treating an employee after a blood exposure incident. </span>
                                        </p>
                                        <p class="c4">
                                            <span class="c19">Therefore,</span>
                                            <span class="c3">&nbsp;I understand</span>
                                            <span class="c0">&nbsp;that absolute confidentiality cannot be guaranteed.</span>
                                        </p>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="c7" colspan="1" rowspan="1">
                                        <p class="c4">
                                            <span>Donor Screening Evaluation Protocol</span>
                                        </p>
                                    </td>
                                    <td class="c2" colspan="1" rowspan="1">
                                        <p class="c4">
                                            <span class="c0">As a part of the plasma donation, my blood/plasma will be tested for: &nbsp;</span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">Hepatitis (types A, B and C). &nbsp;</span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">Human Immunodeficiency Virus (HIV)/Acquired Immunodeficiency Syndrome (AIDS). &nbsp;Parvovirus. &nbsp;</span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">Syphilis. &nbsp;</span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">Protein profile (serum protein electrophoresis (SPE) (at least every 4 months). &nbsp;Blood type, if needed. &nbsp;</span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">Atypical red blood cell antibodies (ATYA). &nbsp;</span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">Other blood/plasma or viral disease tests as needed. </span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">My blood may be tested by both licensed and research (investigational) tests. A licensed test is approved by the Food and Drug Administration (FDA). </span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">A research test is still in development and has not been approved by the FDA. </span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">If I have a positive or unsuitable result for any of the tests listed above: &nbsp;</span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">Donor Center Licensed Physician or Physician Substitute will talk to me about the results and what it means to me. &nbsp;I may be referred to my Health Care Provider for further evaluation and testing. &nbsp;I may be deferred (temporary or permanent). &nbsp;The company may add my name to a national list of deferred donors. &nbsp;The company will report my name to the health department and other plasma companies, if required. </span>
                                        </p>
                                        <p class="c4">
                                            <span class="c3">I understand</span>
                                            <span class="c0">&nbsp;that I will not donate plasma just to be tested for HIV/AIDS, hepatitis or syphilis. The testing completed on my blood/plasma is not used to diagnose disease. </span>
                                        </p>
                                    </td>
                                </tr>
                                <tr >
                                    <td class="c7" colspan="1" rowspan="1">
                                        <p class="c4">
                                            <span>Donor Understanding </span>
                                        </p>
                                    </td>
                                    <td class="c2" colspan="1" rowspan="1">
                                        <p class="c4">
                                            <span class="c3">I understand</span>
                                            <span class="c0">: &nbsp;The plasmapheresis (plasma donation) process. &nbsp;The possible side effects and adverse reactions associated with plasma donation. &nbsp;Testing done on my blood/plasma. &nbsp;</span>
                                        </p>
                                        <p class="c4">
                                            <span class="c3">I will not</span>
                                            <span class="c0">&nbsp;donate plasma just to be tested for HIV/AIDS, hepatitis or syphilis. &nbsp;I may be deferred due to blood/plasma screening test results or a screening assessment prior to donation. &nbsp;</span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">I will be compensated for my donated plasma. &nbsp;</span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">I have been given an opportunity to ask questions and all of my questions have been answered to my satisfaction. &nbsp;</span>
                                        </p>
                                        <p class="c4">
                                            <span class="c0">I may withdraw my consent at any time and stop donating plasma.</span>
                                        </p>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="c7" colspan="1" rowspan="1">
                                        <p class="c4">
                                            <span>Donor Consent </span>
                                        </p>
                                    </td>
                                    <td class="c2" colspan="1" rowspan="1">
                                        <p class="c4">
                                            <span class="c3">By signing</span>
                                            <span class="c0">: &nbsp;I confirm all my questions have been answered. &nbsp;I agree to donate plasma targeted to make medicines. &nbsp;I consent to donate plasma at SuperHero Biologics, Inc</span>
                                        </p>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                            <div>
                                <p>
                                    <span class="c22">FORM-DQ Page </span>
                                    <span class="c16">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;Effective 31Jan24</span>
                                </p>
                                <p data-name="text" data-id="id-1715320094522">
                                <div data-v-app="">
                                    <div data-v-2f8f7cc0="" class="position-relative input-wrapper pt-4">
                                        <input type="text" name="form_dq[text-input-1715320094522]" class="form-control rounded-0 mb-3 border-end-0 border-start-0" style="background-color: rgb(244, 250, 255);">
                                    </div>
                                    <div class="modal fade" tabindex="-1" id="modal-id-1715320094522">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="tdBgColor" class="form-label"> Table Data Cell Color </label>
                                                                <input type="color" class="form-control form-control-color" id="tdBgColor" title="Choose your color">
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="textFieldColor-id-1715320094522" class="form-label"> Input background color </label>
                                                                <input type="color" class="form-control form-control-color" id="textFieldColor-id-1715320094522" title="Choose your color">
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="textFieldPlaceholder-id-1715320094522" class="form-label">Placeholder</label>
                                                                <input type="text" class="form-control" id="textFieldPlaceholder-id-1715320094522">
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="textFieldName-id-1715320094522" class="form-label"> Name </label>
                                                                <input type="text" class="form-control" id="textFieldName-id-1715320094522">
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="textFieldValue-id-1715320094522" class="form-label">Value</label>
                                                                <input type="text" class="form-control" id="textFieldValue-id-1715320094522">
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="textFieldMaxLength-id-1715320094522" class="form-label">Max Length</label>
                                                                <input type="number" class="form-control" id="textFieldMaxLength-id-1715320094522">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="form-check text-start">
                                                                <input class="form-check-input" type="checkbox" id="textFieldRequired-id-1715320094522">
                                                                <label class="form-check-label" for="textFieldRequired-id-1715320094522"> Required </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                </p>
                                <div data-v-app="">
                                    <div data-v-2f8f7cc0="" class="position-relative input-wrapper pt-4">
                                        <input type="text" name="form_dq[text-input-1715320094522_second]" placeholder="" class="form-control rounded-0 mb-3 border-end-0 border-start-0" id="id-1715320094522" style="background-color: rgb(244, 250, 255);">
                                    </div>
                                    <div class="modal fade" tabindex="-1" id="modal-id-1715320094522">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="tdBgColor" class="form-label"> Table Data Cell Color </label>
                                                                <input type="color" class="form-control form-control-color" id="tdBgColor" title="Choose your color">
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="textFieldColor-id-1715320094522" class="form-label"> Input background color </label>
                                                                <input type="color" class="form-control form-control-color" id="textFieldColor-id-1715320094522" title="Choose your color">
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="textFieldPlaceholder-id-1715320094522" class="form-label">Placeholder</label>
                                                                <input type="text" class="form-control" id="textFieldPlaceholder-id-1715320094522">
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="textFieldName-id-1715320094522" class="form-label"> Name </label>
                                                                <input type="text" class="form-control" id="textFieldName-id-1715320094522">
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="textFieldValue-id-1715320094522" class="form-label">Value</label>
                                                                <input type="text" class="form-control" id="textFieldValue-id-1715320094522">
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="textFieldMaxLength-id-1715320094522" class="form-label">Max Length</label>
                                                                <input type="number" class="form-control" id="textFieldMaxLength-id-1715320094522">
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="form-check text-start">
                                                                <input class="form-check-input" type="checkbox" id="textFieldRequired-id-1715320094522">
                                                                <label class="form-check-label" for="textFieldRequired-id-1715320094522"> Required </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <p></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        form dq end -->

    </div>
    <div>
        {{ Form::submit(__('messages.common.save'),['class' => 'btn btn-primary me-2']) }}
        <a href="{{route('queue.index')}}" type="reset"
        class="btn btn-secondary">{{__('messages.common.discard')}}</a>
    </div>
</div>

@endif

@push('css-style')
    <style>
        thead, tbody, tfoot, tr, td, th {
            border-style: none;
        }
        .table > :not(caption) > * > * {
            border-bottom-width: 0px;
        }
    </style>
@endpush

@push('js-scripts')
<script src="{{ asset('js/clinic_admin_physical_fields.js') }}"></script>
<script>
    function changeAnswer(id) {
        $('.answer_' + id).prop("disabled", false);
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

    // jQuery code to show/hide the text box and set the required attribute based on the selected radio button value
    $(document).ready(function() {
        $('input[name="is_inspector_present"]').change(function() {
            if ($(this).val() == '1') {
                $('#canvas_container').removeClass('d-none');
            } else {
                $('#canvas_container').addClass('d-none');
            }
        });
    });
    $(document).ready(function() {
        $('input[name="is_inspector_present"]').change(function() {
            if ($(this).val() == '1') {
                $('#inspector_present_note').removeClass('d-none');
                $('#inspector_present_note textarea').attr('required', 'required');
            } else {
                $('#inspector_present_note').addClass('d-none');
                $('#inspector_present_note textarea').removeAttr('required');
            }
        });
    });
</script>
<script>
    $(document).ready(function() {
        function toggleGeneralAppearanceNote() {
            if ($('input[name="general_appearance"]:checked').val() == "2") {
                $('#general_appearance_note').removeClass('d-none');
                $('#general_appearance_note_textarea').attr('required', 'required');
            } else {
                $('#general_appearance_note').addClass('d-none');
                $('#general_appearance_note_textarea').removeAttr('required');
            }
        }

        $('input[name="general_appearance"]').change(toggleGeneralAppearanceNote);

        // Initial call to set the correct state on page load
        toggleGeneralAppearanceNote();
    });
</script>

<script>
    $(document).ready(function() {
        function toggleGeneralAppearanceNote() {
            if ($('input[name="neurological"]:checked').val() == "2") {
                $('#neurological_note').removeClass('d-none');
                $('#neurological_note_textarea').attr('required', 'required');
            } else {
                $('#neurological_note').addClass('d-none');
                $('#neurological_note_textarea').removeAttr('required');
            }
        }

        $('input[name="neurological"]').change(toggleGeneralAppearanceNote);
        toggleGeneralAppearanceNote();
    });
</script>
<script>
    $(document).ready(function() {
        function toggleGeneralAppearanceNote() {
            if ($('input[name="psychiatric"]:checked').val() == "2") {
                $('#psychiatric_note').removeClass('d-none');
                $('#psychiatric_note_textarea').attr('required', 'required');
            } else {
                $('#psychiatric_note').addClass('d-none');
                $('#psychiatric_note_textarea').removeAttr('required');
            }
        }

        $('input[name="psychiatric"]').change(toggleGeneralAppearanceNote);
        toggleGeneralAppearanceNote();
    });
</script>


<script>
    $(document).ready(function() {
        function toggleGeneralAppearanceNote() {
            if ($('input[name="donor_walk"]:checked').val() == "2") {
                $('#donor_walk_note').removeClass('d-none');
                $('#donor_walk_note_textarea').attr('required', 'required');
            } else {
                $('#donor_walk_note').addClass('d-none');
                $('#donor_walk_note_textarea').removeAttr('required');
            }
        }

        $('input[name="donor_walk"]').change(toggleGeneralAppearanceNote);
        toggleGeneralAppearanceNote();
    });
</script>
<script>
    $(document).ready(function() {
        function toggleGeneralAppearanceNote() {
            if ($('input[name="rashes"]:checked').val() == "2") {
                $('#rashes_note').removeClass('d-none');
                $('#rashes_note_textarea').attr('required', 'required');
            } else {
                $('#rashes_note').addClass('d-none');
                $('#rashes_note_textarea').removeAttr('required');
            }
        }

        $('input[name="rashes"]').change(toggleGeneralAppearanceNote);

        // Initial call to set the correct state on page load
        toggleGeneralAppearanceNote();
    });
</script>
<script>
    $(document).ready(function() {
        function toggleGeneralAppearanceNote() {
            if ($('input[name="heart_sounds"]:checked').val() == "2") {
                $('#heart_sounds_note').removeClass('d-none');
                $('#heart_sounds_note_textarea').attr('required', 'required');
            } else {
                $('#heart_sounds_note').addClass('d-none');
                $('#heart_sounds_note_textarea').removeAttr('required');
            }
        }

        $('input[name="heart_sounds"]').change(toggleGeneralAppearanceNote);
        toggleGeneralAppearanceNote();
    });
</script>
<script>
    $(document).ready(function() {
        function toggleGeneralAppearanceNote() {
            if ($('input[name="lungs_upper"]:checked').val() == "2") {
                $('#lungs_upper_note').removeClass('d-none');
                $('#lungs_upper_note_textarea').attr('required', 'required');
            } else {
                $('#lungs_upper_note').addClass('d-none');
                $('#lungs_upper_note_textarea').removeAttr('required');
            }
        }

        $('input[name="lungs_upper"]').change(toggleGeneralAppearanceNote);

        // Initial call to set the correct state on page load
        toggleGeneralAppearanceNote();
    });
</script>
<script>
    $(document).ready(function() {
        function toggleGeneralAppearanceNote() {
            if ($('input[name="upper_quadrants"]:checked').val() == "2") {
                $('#upper_quadrants_note').removeClass('d-none');
                $('#upper_quadrants_note_textarea').attr('required', 'required');
            } else {
                $('#upper_quadrants_note').addClass('d-none');
                $('#upper_quadrants_note_textarea').removeAttr('required');
            }
        }

        $('input[name="upper_quadrants"]').change(toggleGeneralAppearanceNote);

        // Initial call to set the correct state on page load
        toggleGeneralAppearanceNote();
    });
</script>
<script>
    $(document).ready(function() {
        function toggleGeneralAppearanceNote() {
            if ($('input[name="palpate_abdomen"]:checked').val() == "2") {
                $('#palpate_abdomen_note').removeClass('d-none');
                $('#palpate_abdomen_note_textarea').attr('required', 'required');
            } else {
                $('#palpate_abdomen_note').addClass('d-none');
                $('#palpate_abdomen_note_textarea').removeAttr('required');
            }
        }

        $('input[name="palpate_abdomen"]').change(toggleGeneralAppearanceNote);

        // Initial call to set the correct state on page load
        toggleGeneralAppearanceNote();
    });
</script>
<script>
    $(document).ready(function() {
        function toggleGeneralAppearanceNote() {
            if ($('input[name="palpate_liver_spleen"]:checked').val() == "2") {
                $('#palpate_liver_spleen_note').removeClass('d-none');
                $('#palpate_liver_spleen_note_textarea').attr('required', 'required');
            } else {
                $('#palpate_liver_spleen_note').addClass('d-none');
                $('#palpate_liver_spleen_note_textarea').removeAttr('required');
            }
        }

        $('input[name="palpate_liver_spleen"]').change(toggleGeneralAppearanceNote);

        // Initial call to set the correct state on page load
        toggleGeneralAppearanceNote();
    });
</script>
<script>
    $(document).ready(function() {
        function toggleGeneralAppearanceNote() {
            if ($('input[name="inspect_ankles"]:checked').val() == "2") {
                $('#inspect_ankles_note').removeClass('d-none');
                $('#inspect_ankles_note_textarea').attr('required', 'required');
            } else {
                $('#inspect_ankles_note').addClass('d-none');
                $('#inspect_ankles_note_textarea').removeAttr('required');
            }
        }

        $('input[name="inspect_ankles"]').change(toggleGeneralAppearanceNote);

        // Initial call to set the correct state on page load
        toggleGeneralAppearanceNote();
    });
</script>
<script>
    $(document).ready(function() {
        function toggleGeneralAppearanceNote() {
            if ($('input[name="pupils"]:checked').val() == "2") {
                $('#pupils_note').removeClass('d-none');
                $('#pupils_note_textarea').attr('required', 'required');
            } else {
                $('#pupils_note').addClass('d-none');
                $('#pupils_note_textarea').removeAttr('required');
            }
        }

        $('input[name="pupils"]').change(toggleGeneralAppearanceNote);

        // Initial call to set the correct state on page load
        toggleGeneralAppearanceNote();
    });
</script>
<script>
    $(document).ready(function() {
        function toggleGeneralAppearanceNote() {
            if ($('input[name="former_ears_nose_throat"]:checked').val() == "2") {
                $('#former_ears_nose_throat_note').removeClass('d-none');
                $('#former_ears_nose_throat_note_textarea').attr('required', 'required');
            } else {
                $('#former_ears_nose_throat_note').addClass('d-none');
                $('#former_ears_nose_throat_note_textarea').removeAttr('required');
            }
        }

        $('input[name="former_ears_nose_throat"]').change(toggleGeneralAppearanceNote);

        // Initial call to set the correct state on page load
        toggleGeneralAppearanceNote();
    });
</script>
<script>
    $(document).ready(function() {
        function toggleGeneralAppearanceNote() {
            if ($('input[name="palpate_scalp"]:checked').val() == "2") {
                $('#palpate_scalp_note').removeClass('d-none');
                $('#palpate_scalp_note_textarea').attr('required', 'required');
            } else {
                $('#palpate_scalp_note').addClass('d-none');
                $('#palpate_scalp_note_textarea').removeAttr('required');
            }
        }

        $('input[name="palpate_scalp"]').change(toggleGeneralAppearanceNote);

        // Initial call to set the correct state on page load
        toggleGeneralAppearanceNote();
    });
</script>
<script>
    $(document).ready(function() {
        function toggleGeneralAppearanceNote() {
            if ($('input[name="palpate_lymph"]:checked').val() == "2") {
                $('#palpate_lymph_note').removeClass('d-none');
                $('#palpate_lymph_note_textarea').attr('required', 'required');
            } else {
                $('#palpate_lymph_note').addClass('d-none');
                $('#palpate_lymph_note_textarea').removeAttr('required');
            }
        }

        $('input[name="palpate_lymph"]').change(toggleGeneralAppearanceNote);

        // Initial call to set the correct state on page load
        toggleGeneralAppearanceNote();
    });
</script>

<script>
    $(document).ready(function () {
        // Attach a change event listener to the checkbox
        $('#acknowledgement_required').change(function () {
            // Check if the checkbox is checked
            var isChecked = $(this).is(':checked');

            // Prepare data to be sent in the AJAX request
            var requestData = {
                'acknowledgement_required': isChecked ? 1 : 0
            };
            var donorId = $('#donor_id').val();
            console.log(donorId);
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
                    console.log(response);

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
    $(document).ready(function () {
        // Initially hide the notes container based on the selected radio button
        $('#body_art_interview_note_container').toggle($('input[name="body_art_interview"]:checked').val() === '0');

        // Attach change event to radio buttons
        $('input[name="body_art_interview"]').change(function () {
            var selectedValue = $(this).val();

            // Show/hide notes container based on selected value
            $('#body_art_interview_note_container').toggle(selectedValue === '0');
        });
    });
</script>
<script>
    $("input[type='radio']").click(function(){
        var id = $(this).attr('name');
        var  val = $(this).val();
        if(val==2){
            $("#"+id+"_note").removeClass("{{ !empty($medical->appearance_check) && $medical->appearance_check == "1" ? "" : "d-none" }}")
        } else {
            $("#"+id+"_note").addClass("{{ !empty($medical->appearance_check) && $medical->appearance_check == "1" ? "" : "d-none" }}")
        }
    });

    $(document).on("click",".editanswer",function(){
        var id=$(this).data('id');
        $("#comments_"+id).removeClass('{{ !empty($medical->appearance_check) && $medical->appearance_check == "1" ? "" : "d-none" }}');
    });

    $('input[name="is_donor_suitability"]').change(function(){
        $('#physical_section').find('input').removeAttr('required');
        $('#physical_section').find('textarea').removeAttr('required');
    });

    /* (function() {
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

        var canvas = document.getElementById("sig-canvas");
        var ctx = canvas.getContext("2d");
        ctx.strokeStyle = "#222222";
        ctx.lineWidth = 4;

        var drawing = false;
        var mousePos = {
            x: 0,
            y: 0
        };
        var lastPos = mousePos;

        canvas.addEventListener("mousedown", function(e) {
            drawing = true;
            lastPos = getMousePos(canvas, e);
        }, false);

        canvas.addEventListener("mouseup", function(e) {
            drawing = false;
        }, false);

        canvas.addEventListener("mousemove", function(e) {
            mousePos = getMousePos(canvas, e);
        }, false);

        // Add touch event support for mobile
        canvas.addEventListener("touchstart", function(e) {

        }, false);

        canvas.addEventListener("touchmove", function(e) {
            var touch = e.touches[0];
            var me = new MouseEvent("mousemove", {
                clientX: touch.clientX,
                clientY: touch.clientY
            });
            canvas.dispatchEvent(me);
        }, false);

        canvas.addEventListener("touchstart", function(e) {
            mousePos = getTouchPos(canvas, e);
            var touch = e.touches[0];
            var me = new MouseEvent("mousedown", {
                clientX: touch.clientX,
                clientY: touch.clientY
            });
            canvas.dispatchEvent(me);
        }, false);

        canvas.addEventListener("touchend", function(e) {
            var me = new MouseEvent("mouseup", {});
            canvas.dispatchEvent(me);
        }, false);

        function getMousePos(canvasDom, mouseEvent) {
            var rect = canvasDom.getBoundingClientRect();
            return {
                x: mouseEvent.clientX - rect.left,
                y: mouseEvent.clientY - rect.top
            }
        }

        function getTouchPos(canvasDom, touchEvent) {
            var rect = canvasDom.getBoundingClientRect();
            return {
                x: touchEvent.touches[0].clientX - rect.left,
                y: touchEvent.touches[0].clientY - rect.top
            }
        }

        function renderCanvas() {
            if (drawing) {
                ctx.moveTo(lastPos.x, lastPos.y);
                ctx.lineTo(mousePos.x, mousePos.y);
                ctx.stroke();
                lastPos = mousePos;
            }
        }

        // Prevent scrolling when touching the canvas
        document.body.addEventListener("touchstart", function(e) {
            if (e.target == canvas) {
                e.preventDefault();
            }
        }, false);
        document.body.addEventListener("touchend", function(e) {
            if (e.target == canvas) {
                e.preventDefault();
            }
        }, false);
        document.body.addEventListener("touchmove", function(e) {
            if (e.target == canvas) {
                e.preventDefault();
            }
        }, false);

        (function drawLoop() {
            requestAnimFrame(drawLoop);
            renderCanvas();
        })();

        function clearCanvas() {
            canvas.width = canvas.width;
        }

        // Set up the UI
        var sigText = document.getElementById("sig-dataUrl");
        var sigImage = document.getElementById("sig-image");
        var clearBtn = document.getElementById("sig-clearBtn");
        clearBtn.addEventListener("click", function(e) {
            e.preventDefault();
            clearCanvas();
            $('#sigImageData').val('');
        }, false);
    })();


    function saveSignature() {
        // Retrieve signature raw data and image data from the textareas
        var dataUrlSave = document.getElementById("sig-canvas").toDataURL();

        $('#sigImageData').val(dataUrlSave);
    } */

    //for inspector chaperone sign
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

        var canvasSecond = document.getElementById("cnv");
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
        var clearBtnSecond = document.getElementById("sig-clearBtnSecond");
        clearBtnSecond.addEventListener("click", function(e) {
            e.preventDefault();
            clearCanvasSecond();
            $('#is_inspector_present_sig').val('');
            $('#inspector_sign_img').hide();
            $('#cnv').show();
        }, false);

        $('form').submit(function(){
            var dataUrlSave = document.getElementById("cnv").toDataURL();

            $('#is_inspector_present_sig').val(dataUrlSave);
        });
    })();

</script>
@endpush