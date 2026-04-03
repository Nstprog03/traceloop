@extends('layouts.app')
@section('title')
{{ isset($data) ? 'Edit' : 'Add' }} Kiosk Questions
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
        <h1>{{ isset($data) ? 'Edit' : 'Add' }} Kiosk Questions</h1>
        <a class="btn btn-outline-primary float-end"
            href="{{ route('kioskQuestions.kioskQuestionsList') }}">{{ __('messages.common.back') }}
        </a>
    </div>
    <div class="card">
        <div class="card-body">
            <form method="post" action="{{ route('kioskQuestions.storeKioskQuestions') }}">
                @csrf
                <input type="hidden" name="id" value="{{ isset($data) ? $data->id : null }}" />
                <div class="row">
                    <div class="col-lg-6">
                        <div class="mb-5">
                            <label for="input" class="form-label required">Input:</label>
                            <input type="text" class="form-control" id="input" name="input" placeholder="Enter Input here" value="{{ isset($data) ? $data->input : null }}">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="mb-5">
                            <label for="type" class="form-label required">Type:</label>
                            <!-- <input type="text" class="form-control" id="type" name="type" placeholder="Enter Type here" value="{{ isset($data) ? $data->type : null }}"> -->
                            <select class="form-control" id="type" name="type">
                                <option value="">Select Form</option>
                                <option value="1" {{ ($data ?? null) !== null && $data->type == '1' ? 'selected' : '' }}>Yes</option>
                                <option value="2" {{ ($data ?? null) !== null && $data->type == '2' ? 'selected' : '' }}>No</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="mb-5">
                            <label for="correct_answer" class="form-label">Correct Answer:</label>
                            <select class="form-control" id="correct_answer" name="correct_answer">
                            <option value="Yes" {{ ($data ?? null) !== null && $data->correct_answer == 'Yes' ? 'selected' : '' }}>Yes</option>
                            <option value="No" {{ ($data ?? null) !== null && $data->correct_answer == 'No' ? 'selected' : '' }}>No</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="mb-5">
                            <label for="deferral" class="form-label">Deferral:</label>
                            <input type="text" class="form-control" id="deferral" name="deferral" placeholder="Enter Deferral here" value="{{ isset($data) ? $data->deferral : null }}">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="mb-5">
                            <label for="form_id" class="form-label">Form:</label>
                            <select class="form-control" id="form_id" name="form_id">
                                <option value="">Select Form</option>
                                @foreach($forms as $form)
                                    <!-- <option value="{{ $form->id }}">{{ $form->form_name }} </option> -->
                                    <option value="{{ $form->id }}" @if($form->id == $selectedFormId) selected @endif>{{ $form->form_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="mb-5">
                            <label for="form_group" class="form-label">Form Group:</label>
                            <select class="form-control" id="form_group" name="form_group[]" multiple>
                                <option value="">Select Form</option>
                                <option value="1" {{ ($data ?? null) !== null && is_array($data->form_group) && in_array('1', $data->form_group) ? 'selected' : '' }}>First time questionnaire: Men</option>
                                <option value="2" {{ ($data ?? null) !== null && is_array($data->form_group) && in_array('2', $data->form_group) ? 'selected' : '' }}>First time questionnaire: Women</option>
                                <option value="3" {{ ($data ?? null) !== null && is_array($data->form_group) && in_array('3', $data->form_group) ? 'selected' : '' }}>Returning questionnaire:  Men</option>
                                <option value="4" {{ ($data ?? null) !== null && is_array($data->form_group) && in_array('4', $data->form_group) ? 'selected' : '' }}>Returning questionnaire: Women</option>
                                <option value="5" {{ ($data ?? null) !== null && is_array($data->form_group) && in_array('5', $data->form_group) ? 'selected' : '' }}>Every 4 months thereafter: Men</option>
                                <option value="6" {{ ($data ?? null) !== null && is_array($data->form_group) && in_array('6', $data->form_group) ? 'selected' : '' }}>Every 4 months thereafter: Women</option>
                            </select>
                        </div>
                    </div>


                </div>

                <div class="row">
                    <div class="col-lg-6">
                        <div class="mb-3">
                            <!-- <label class="form-label">Ask another question if answer is "Yes"</label> -->
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="ask_if_yes" name="ask_if_yes" value="1" {{ ($data ?? null) !== null && $data->ask_if_yes ? 'checked' : '' }}>
                                <label class="form-check-label" for="ask_if_yes">Ask another question if answer is "Yes"</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="mb-3">
                            <!-- <label class="form-label">Ask another question if answer is "No"</label> -->
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="ask_if_no" name="ask_if_no" value="1" {{ ($data ?? null) !== null && $data->ask_if_no ? 'checked' : '' }}>
                                <label class="form-check-label" for="ask_if_no">Ask another question if answer is "No"</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="ask_medication_list" name="ask_medication_list" value="1" {{ ($data ?? null) !== null && $data->ask_medication_list ? 'checked' : '' }}>
                            <label class="form-check-label" for="ask_medication_list">Ask Medication List</label>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-6" id="questionDropdown" style="display: none;">
                        <div class="mb-5">
                            <label for="questionYes" class="form-label required">Select Question if "Yes":</label>
                            <select class="form-control" id="questionYes" name="questionYes[]" multiple>
                                <option value="">Select a Question</option>
                                @foreach($questionfields as $question)
                                    @php
                                        $selectedQuestions = isset($data) ? explode(',', $data->questionYes) : [];
                                    @endphp
                                    <option value="{{ $question->id }}" {{ in_array($question->id, $selectedQuestions) ? 'selected' : '' }}>{{ $question->input }}</option>
                                @endforeach
                            </select>

                        </div>
                    </div>
                    <div class="col-lg-6" id="questionDropdownNo" style="display: none;">
                        <div class="mb-5">
                            <label for="questionNo" class="form-label required">Select Question if "No":</label>
                            <select class="form-control" id="questionNo" name="questionNo[]" multiple>
                                <option value="">Select a Question</option>
                                @foreach($questionfields as $question)
                                    @php
                                        $selectedQuestions = isset($data) ? explode(',', $data->questionNo) : [];
                                    @endphp
                                    <option value="{{ $question->id }}" {{ in_array($question->id, $selectedQuestions) ? 'selected' : '' }}>{{ $question->input }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
    </div>
</div>
@endsection
@push('js-scripts')
<script>
    $(document).ready(function() {
        $('#questionYes').select2();
        $('#questionNo').select2();
        $('#form_group').select2();
    });
</script>
<script>
    document.getElementById('zipcode').addEventListener('input', function(event) {
      var value = event.target.value;
      if (value.length > 5) {
        event.target.value = value.slice(0, 5); // Trim the input to 5 digits
      }
    });
</script>

<script>
    $(document).ready(function() {
        $('#ask_if_yes').change(function() {
            if($(this).is(":checked")) {
                $('#questionDropdown').show();
            } else {
                $('#questionDropdown').hide();
            }
        });

        // Initialize visibility based on checkbox state
        if ($('#ask_if_yes').is(":checked")) {
            $('#questionDropdown').show();
        }

        $('#ask_if_no').change(function() {
            if($(this).is(":checked")) {
                $('#questionDropdownNo').show();
            } else {
                $('#questionDropdownNo').hide();
            }
        });

        // Initialize visibility based on checkbox state
        if ($('#ask_if_no').is(":checked")) {
            $('#questionDropdownNo').show();
        }
    });
</script>
@endpush