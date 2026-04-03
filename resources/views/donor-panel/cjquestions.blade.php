@extends('fronts.layouts.survey')
@section('front-title')
    {{ __('messages.web.survey') }}
@endsection
<div class="row align-items-center bg-white px-5 mb-5 py-5">
    <div class="col-md-6 w-50">
        <img src="{{url('assets/image/bloodbank-logo.png')}}" alt="Logo" class="object-cover sidebar-app-logo">
    </div>
    <div class="col-md-6 w-50 text-end">
        <a href="{{url('donor/logout')}}" style="background-color: #000;color:#fff !important;padding:10px;border-radius: 10px;text-decoration: none;">Logout</a>
    </div>
</div>
@section('front-content')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/third-party.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/pages.css') }}">
    <!-- Add this in the head section of your HTML -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/plugins.css') }}">
    <style type="text/css">
        .form-check-input[type="radio"] {
            width: 20px; /* Adjust the width */
            height: 20px; /* Adjust the height */
        }

        /* Custom radio button label styles */
        .form-check-label {
            font-size: 16px; /* Adjust the font size */
            margin-left: 5px; /* Adjust the spacing between the radio button and label */
        }
    </style>
    @if(isset($complete))
        <div class="alert alert-success">
            <span class="text-white">{{$complete}}.</span>
        </div>
        @else
        <div class="">
            <div class="">
                <div class="card-header">
                    <div class="card-title">
                        <p>Donor Name: <b> {{$formgroupDonor->first_name.' '.$formgroupDonor->last_name  }}</b></p>
                        <p>Visit Id: <b>{{$visitId}}</b></p>
                    </div>
                </div>
                <br>

                <form action="{{ route('submit_donor_form') }}" method="POST">
                    <input type="hidden" name="" id="parent_question" value="">
                    @csrf
                    @foreach($questions as $question)
                        <div class="card-header">
                            <div class="row">
                                <div class="col-6 text-left"> <b>Q - </b> {{ $question->question }}</div>
                            </div>
                        </div>

                        <div class="card-body">
                            <!-- Modify your Blade template to ensure unique names for radio button groups -->
                            @foreach($questionFields as $questionField)
                                @if($questionField->question_id == $question->id)
                                    @php
                                    $allowedFormGroups = explode(',', $questionField->form_group);
                                    @endphp
                                    @if($donorIDCount == 1)
                                            <!-- <h1>CJ1</h1> -->
                                    @if($formgroupDonor->gender == 1)
                                        @if($questionField->form_group == 1)
                                            <div class="row">
                                                <div class="col-sm-12 mb-2">
                                                    <div class="form-group">
                                                        <div class="main_question">
                                                            <div class="row">
                                                                <div class="col-sm-8 text-left">
                                                                    <label for="question_"><b>Q - </b>.{{ $questionField->input }}</label>
                                                                    <button type="button" class="text-to-speech-btn" data-question="{{ $questionField->input }}" tabindex="-1" aria-hidden="true" style="padding-top: 3px;">
                                                                        <i class="fa fa-play-circle"></i>
                                                                    </button>
                                                                </div>
                                                                <div class="col-sm-4 text-right">
                                                                    <div class="form-check form-check-inline">
                                                                        <input class="form-check-input" type="radio" data-questionfield-id="{{ $questionField->id }}" name="answer_{{ $question->id }}_{{ $questionField->id }}" id="yes_{{ $question->id }}_{{ $questionField->id }}" value="yes" required >
                                                                        <label class="form-check-label" for="yes_{{ $question->id }}_{{ $questionField->id }}">Yes</label>
                                                                    </div>
                                                                    <div class="form-check form-check-inline">
                                                                        <input class="form-check-input" type="radio" name="answer_{{ $question->id }}_{{ $questionField->id }}" data-questionfield-id="{{ $questionField->id }}" id="no_{{ $question->id }}_{{ $questionField->id }}" value="no" required >
                                                                        <label class="form-check-label" for="no_{{ $question->id }}_{{ $questionField->id }}">No</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-12">
                                                                    <div class="message messageYes" id="subQuestionYes_{{ $questionField->id }}" style="display: none;">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        @if($questionField->ask_medication_list == '1')
                                                            @if($getmediticationdata->isNotEmpty())
                                                                <div class="row">
                                                                    <table>
                                                                        <thead>
                                                                        <tr>
                                                                            <th>Medication</th>
                                                                            <th>Dosage</th>
                                                                            <th>Deferral Type</th>
                                                                            <th>Comments</th>
                                                                            <th>Start Date</th>
                                                                            <th>End Date</th>
                                                                            <th>Follow-up Date</th>
                                                                            <th>Frequency</th>
                                                                        </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                        @foreach($getmediticationdata as $medication)
                                                                            <tr>
                                                                                <td>{{ $medication->medication }}</td>
                                                                                <td>{{ $medication->dosage }}</td>
                                                                                <td>{{ $medication->deferral_type }}</td>
                                                                                <td>{{ $medication->comments }}</td>
                                                                                <td>{{ $medication->start_date }}</td>
                                                                                <td>{{ $medication->end_date }}</td>
                                                                                <td>{{ $medication->followup_date }}</td>
                                                                                <td>{{ $medication->frequency }}</td>
                                                                            </tr>
                                                                        @endforeach
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            @endif
                                                        @endif
                                                        @if($questionField->form_id != '' && $questionField->form_id != NULL)

                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                    @elseif($formgroupDonor->gender == 2)
                                        @if($questionField->form_group == 2)
                                            <div class="row">
                                                <div class="col-sm-12 mb-2">
                                                    <div class="form-group">
                                                        <div class="main_question">
                                                            <div class="row">
                                                                <div class="col-sm-8 text-left">
                                                                    <label for="question_"><b>Q - </b>.{{ $questionField->input }}</label>
                                                                    <button type="button" class="text-to-speech-btn" data-question="{{ $questionField->input }}" tabindex="-1" aria-hidden="true" style="padding-top: 3px;">
                                                                        <i class="fa fa-play-circle"></i>
                                                                    </button>
                                                                </div>
                                                                <div class="col-sm-4 text-right">
                                                                    <div class="form-check form-check-inline">
                                                                        <input class="form-check-input" type="radio" data-questionfield-id="{{ $questionField->id }}" name="answer_{{ $question->id }}_{{ $questionField->id }}" id="yes_{{ $question->id }}_{{ $questionField->id }}" value="yes" required>
                                                                        <label class="form-check-label" for="yes_{{ $question->id }}_{{ $questionField->id }}">Yes</label>
                                                                    </div>
                                                                    <div class="form-check form-check-inline">
                                                                        <input class="form-check-input" type="radio" name="answer_{{ $question->id }}_{{ $questionField->id }}" data-questionfield-id="{{ $questionField->id }}" id="no_{{ $question->id }}_{{ $questionField->id }}" value="no" required>
                                                                        <label class="form-check-label" for="no_{{ $question->id }}_{{ $questionField->id }}">No</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-12">
                                                                    <div class="message messageYes" id="subQuestionYes_{{ $questionField->id }}" style="display: none;">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        @if($questionField->ask_medication_list == '1')
                                                            @if($getmediticationdata->isNotEmpty())
                                                                <div class="row">
                                                                    <table>
                                                                        <thead>
                                                                        <tr>
                                                                            <th>Medication</th>
                                                                            <th>Dosage</th>
                                                                            <th>Deferral Type</th>
                                                                            <th>Comments</th>
                                                                            <th>Start Date</th>
                                                                            <th>End Date</th>
                                                                            <th>Follow-up Date</th>
                                                                            <th>Frequency</th>
                                                                        </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                        @foreach($getmediticationdata as $medication)
                                                                            <tr>
                                                                                <td>{{ $medication->medication }}</td>
                                                                                <td>{{ $medication->dosage }}</td>
                                                                                <td>{{ $medication->deferral_type }}</td>
                                                                                <td>{{ $medication->comments }}</td>
                                                                                <td>{{ $medication->start_date }}</td>
                                                                                <td>{{ $medication->end_date }}</td>
                                                                                <td>{{ $medication->followup_date }}</td>
                                                                                <td>{{ $medication->frequency }}</td>
                                                                            </tr>
                                                                        @endforeach
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            @endif
                                                        @endif
                                                        @if($questionField->form_id != '' && $questionField->form_id != NULL)

                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            @endif

                                            @endif
                                        @elseif($donorIDCount > 1)
                                            @if($daysDifference > 122)
                                                @if($formgroupDonor->gender == 1)
                                                    @if($questionField->form_group == 5)
                                                        <div class="row">
                                                            <div class="col-sm-12 mb-2">
                                                                <div class="form-group">
                                                                    <div class="main_question">
                                                                        <div class="row">
                                                                            <div class="col-sm-8 text-left">
                                                                                <label for="question_"><b>Q - </b>.{{ $questionField->input }}</label>
                                                                                <button type="button" class="text-to-speech-btn" data-question="{{ $questionField->input }}" tabindex="-1" aria-hidden="true" style="padding-top: 3px;">
                                                                                    <i class="fa fa-play-circle"></i>
                                                                                </button>
                                                                            </div>
                                                                            <div class="col-sm-4 text-right">
                                                                                <div class="form-check form-check-inline">
                                                                                    <input class="form-check-input" type="radio" data-questionfield-id="{{ $questionField->id }}" name="answer_{{ $question->id }}_{{ $questionField->id }}" id="yes_{{ $question->id }}_{{ $questionField->id }}" value="yes" required>
                                                                                    <label class="form-check-label" for="yes_{{ $question->id }}_{{ $questionField->id }}">Yes</label>
                                                                                </div>
                                                                                <div class="form-check form-check-inline">
                                                                                    <input class="form-check-input" type="radio" name="answer_{{ $question->id }}_{{ $questionField->id }}" data-questionfield-id="{{ $questionField->id }}" id="no_{{ $question->id }}_{{ $questionField->id }}" value="no" required>
                                                                                    <label class="form-check-label" for="no_{{ $question->id }}_{{ $questionField->id }}">No</label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-12">
                                                                                <div class="message messageYes" id="subQuestionYes_{{ $questionField->id }}" style="display: none;">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    @if($questionField->ask_medication_list == '1')
                                                                        @if($getmediticationdata->isNotEmpty())
                                                                            <div class="row">
                                                                                <table>
                                                                                    <thead>
                                                                                    <tr>
                                                                                        <th>Medication</th>
                                                                                        <th>Dosage</th>
                                                                                        <th>Deferral Type</th>
                                                                                        <th>Comments</th>
                                                                                        <th>Start Date</th>
                                                                                        <th>End Date</th>
                                                                                        <th>Follow-up Date</th>
                                                                                        <th>Frequency</th>
                                                                                    </tr>
                                                                                    </thead>
                                                                                    <tbody>
                                                                                    @foreach($getmediticationdata as $medication)
                                                                                        <tr>
                                                                                            <td>{{ $medication->medication }}</td>
                                                                                            <td>{{ $medication->dosage }}</td>
                                                                                            <td>{{ $medication->deferral_type }}</td>
                                                                                            <td>{{ $medication->comments }}</td>
                                                                                            <td>{{ $medication->start_date }}</td>
                                                                                            <td>{{ $medication->end_date }}</td>
                                                                                            <td>{{ $medication->followup_date }}</td>
                                                                                            <td>{{ $medication->frequency }}</td>
                                                                                        </tr>
                                                                                    @endforeach
                                                                                    </tbody>
                                                                                </table>
                                                                            </div>
                                                                        @endif
                                                                    @endif
                                                                    @if($questionField->form_id != '' && $questionField->form_id != NULL)

                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif

                                                @elseif($formgroupDonor->gender == 2)
                                                    @if($questionField->form_group == 6)
                                                        <div class="row">
                                                            <div class="col-sm-12 mb-2">
                                                                <div class="form-group">
                                                                    <div class="main_question">
                                                                        <div class="row">
                                                                            <div class="col-sm-8 text-left">
                                                                                <label for="question_"><b>Q - </b>.{{ $questionField->input }}</label>
                                                                                <button type="button" class="text-to-speech-btn" data-question="{{ $questionField->input }}" tabindex="-1" aria-hidden="true" style="padding-top: 3px;">
                                                                                    <i class="fa fa-play-circle"></i>
                                                                                </button>
                                                                            </div>
                                                                            <div class="col-sm-4 text-right">
                                                                                <div class="form-check form-check-inline">
                                                                                    <input class="form-check-input" type="radio" data-questionfield-id="{{ $questionField->id }}" name="answer_{{ $question->id }}_{{ $questionField->id }}" id="yes_{{ $question->id }}_{{ $questionField->id }}" value="yes" required>
                                                                                    <label class="form-check-label" for="yes_{{ $question->id }}_{{ $questionField->id }}">Yes</label>
                                                                                </div>
                                                                                <div class="form-check form-check-inline">
                                                                                    <input class="form-check-input" type="radio" name="answer_{{ $question->id }}_{{ $questionField->id }}" data-questionfield-id="{{ $questionField->id }}" id="no_{{ $question->id }}_{{ $questionField->id }}" value="no" required>
                                                                                    <label class="form-check-label" for="no_{{ $question->id }}_{{ $questionField->id }}">No</label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-12">
                                                                                <div class="message messageYes" id="subQuestionYes_{{ $questionField->id }}" style="display: none;">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    @if($questionField->ask_medication_list == '1')
                                                                        @if($getmediticationdata->isNotEmpty())
                                                                            <div class="row">
                                                                                <table>
                                                                                    <thead>
                                                                                    <tr>
                                                                                        <th>Medication</th>
                                                                                        <th>Dosage</th>
                                                                                        <th>Deferral Type</th>
                                                                                        <th>Comments</th>
                                                                                        <th>Start Date</th>
                                                                                        <th>End Date</th>
                                                                                        <th>Follow-up Date</th>
                                                                                        <th>Frequency</th>
                                                                                    </tr>
                                                                                    </thead>
                                                                                    <tbody>
                                                                                    @foreach($getmediticationdata as $medication)
                                                                                        <tr>
                                                                                            <td>{{ $medication->medication }}</td>
                                                                                            <td>{{ $medication->dosage }}</td>
                                                                                            <td>{{ $medication->deferral_type }}</td>
                                                                                            <td>{{ $medication->comments }}</td>
                                                                                            <td>{{ $medication->start_date }}</td>
                                                                                            <td>{{ $medication->end_date }}</td>
                                                                                            <td>{{ $medication->followup_date }}</td>
                                                                                            <td>{{ $medication->frequency }}</td>
                                                                                        </tr>
                                                                                    @endforeach
                                                                                    </tbody>
                                                                                </table>
                                                                            </div>
                                                                        @endif
                                                                    @endif
                                                                    @if($questionField->form_id != '' && $questionField->form_id != NULL)

                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif

                                                @endif
                                            @else
                                                @if($formgroupDonor->gender == 1)
                                                    @if($questionField->form_group == 3)
                                                        <div class="row">
                                                            <div class="col-sm-12 mb-2">
                                                                <div class="form-group">
                                                                    <div class="main_question">
                                                                        <div class="row">
                                                                            <div class="col-sm-8 text-left">
                                                                                <label for="question_"><b>Q - </b>.{{ $questionField->input }}</label>
                                                                                <button type="button" class="text-to-speech-btn" data-question="{{ $questionField->input }}" tabindex="-1" aria-hidden="true" style="padding-top: 3px;">
                                                                                    <i class="fa fa-play-circle"></i>
                                                                                </button>
                                                                            </div>
                                                                            <div class="col-sm-4 text-right">
                                                                                <div class="form-check form-check-inline">
                                                                                    <input class="form-check-input" type="radio" data-questionfield-id="{{ $questionField->id }}" name="answer_{{ $question->id }}_{{ $questionField->id }}" id="yes_{{ $question->id }}_{{ $questionField->id }}" value="yes" required>
                                                                                    <label class="form-check-label" for="yes_{{ $question->id }}_{{ $questionField->id }}">Yes</label>
                                                                                </div>
                                                                                <div class="form-check form-check-inline">
                                                                                    <input class="form-check-input" type="radio" name="answer_{{ $question->id }}_{{ $questionField->id }}" data-questionfield-id="{{ $questionField->id }}" id="no_{{ $question->id }}_{{ $questionField->id }}" value="no" required>
                                                                                    <label class="form-check-label" for="no_{{ $question->id }}_{{ $questionField->id }}">No</label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-12">
                                                                                <div class="message messageYes" id="subQuestionYes_{{ $questionField->id }}" style="display: none;">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    @if($questionField->ask_medication_list == '1')
                                                                        @if($getmediticationdata->isNotEmpty())
                                                                            <div class="row">
                                                                                <table>
                                                                                    <thead>
                                                                                    <tr>
                                                                                        <th>Medication</th>
                                                                                        <th>Dosage</th>
                                                                                        <th>Deferral Type</th>
                                                                                        <th>Comments</th>
                                                                                        <th>Start Date</th>
                                                                                        <th>End Date</th>
                                                                                        <th>Follow-up Date</th>
                                                                                        <th>Frequency</th>
                                                                                    </tr>
                                                                                    </thead>
                                                                                    <tbody>
                                                                                    @foreach($getmediticationdata as $medication)
                                                                                        <tr>
                                                                                            <td>{{ $medication->medication }}</td>
                                                                                            <td>{{ $medication->dosage }}</td>
                                                                                            <td>{{ $medication->deferral_type }}</td>
                                                                                            <td>{{ $medication->comments }}</td>
                                                                                            <td>{{ $medication->start_date }}</td>
                                                                                            <td>{{ $medication->end_date }}</td>
                                                                                            <td>{{ $medication->followup_date }}</td>
                                                                                            <td>{{ $medication->frequency }}</td>
                                                                                        </tr>
                                                                                    @endforeach
                                                                                    </tbody>
                                                                                </table>
                                                                            </div>
                                                                        @endif
                                                                    @endif
                                                                    @if($questionField->form_id != '' && $questionField->form_id != NULL)

                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                @else
                                                    @if($questionField->form_group == 4)
                                                        <div class="row">
                                                            <div class="col-sm-12 mb-2">
                                                                <div class="form-group">
                                                                    <div class="main_question">
                                                                        <div class="row">
                                                                            <div class="col-sm-8 text-left">
                                                                                <label for="question_"><b>Q - </b>.{{ $questionField->input }}</label>
                                                                                <button type="button" class="text-to-speech-btn" data-question="{{ $questionField->input }}" tabindex="-1" aria-hidden="true" style="padding-top: 3px;">
                                                                                    <i class="fa fa-play-circle"></i>
                                                                                </button>
                                                                            </div>
                                                                            <div class="col-sm-4 text-right">
                                                                                <div class="form-check form-check-inline">
                                                                                    <input class="form-check-input" type="radio" data-questionfield-id="{{ $questionField->id }}" name="answer_{{ $question->id }}_{{ $questionField->id }}" id="yes_{{ $question->id }}_{{ $questionField->id }}" value="yes" required>
                                                                                    <label class="form-check-label" for="yes_{{ $question->id }}_{{ $questionField->id }}">Yes</label>
                                                                                </div>
                                                                                <div class="form-check form-check-inline">
                                                                                    <input class="form-check-input" type="radio" name="answer_{{ $question->id }}_{{ $questionField->id }}" data-questionfield-id="{{ $questionField->id }}" id="no_{{ $question->id }}_{{ $questionField->id }}" value="no" required>
                                                                                    <label class="form-check-label" for="no_{{ $question->id }}_{{ $questionField->id }}">No</label>
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-sm-12">
                                                                                <div class="message messageYes" id="subQuestionYes_{{ $questionField->id }}" style="display: none;">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    @if($questionField->ask_medication_list == '1')
                                                                        @if($getmediticationdata->isNotEmpty())
                                                                            <div class="row">
                                                                                <table>
                                                                                    <thead>
                                                                                    <tr>
                                                                                        <th>Medication</th>
                                                                                        <th>Dosage</th>
                                                                                        <th>Deferral Type</th>
                                                                                        <th>Comments</th>
                                                                                        <th>Start Date</th>
                                                                                        <th>End Date</th>
                                                                                        <th>Follow-up Date</th>
                                                                                        <th>Frequency</th>
                                                                                    </tr>
                                                                                    </thead>
                                                                                    <tbody>
                                                                                    @foreach($getmediticationdata as $medication)
                                                                                        <tr>
                                                                                            <td>{{ $medication->medication }}</td>
                                                                                            <td>{{ $medication->dosage }}</td>
                                                                                            <td>{{ $medication->deferral_type }}</td>
                                                                                            <td>{{ $medication->comments }}</td>
                                                                                            <td>{{ $medication->start_date }}</td>
                                                                                            <td>{{ $medication->end_date }}</td>
                                                                                            <td>{{ $medication->followup_date }}</td>
                                                                                            <td>{{ $medication->frequency }}</td>
                                                                                        </tr>
                                                                                    @endforeach
                                                                                    </tbody>
                                                                                </table>
                                                                            </div>
                                                                        @endif
                                                                    @endif
                                                                    @if($questionField->form_id != '' && $questionField->form_id != NULL)

                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                        @endif
                                                        @endif
                                                        @endif
                                                    @endif
                                                @endif
                                                @endforeach
                        </div>
                    @endforeach

                    <input type="hidden" value="{{$visitId}}" name="visitId" id="visitId">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    @endif
@endsection

@push('js-scripts')
<script>
    $(document).ready(function () {
        $('.text-to-speech-btn').on('click', function () {
            var questionText = $(this).data('question');
            speak(questionText);
        });

        function speak(text) {
            var synth = window.speechSynthesis;
            var utterance = new SpeechSynthesisUtterance(text);
            synth.speak(utterance);
        }
    });
</script>

<script type="text/javascript">
    $(document).ready(function() {
        $(document).on('change','input[type="radio"]',function(){
            var questionfield_id = $(this).data('questionfield-id');
            var value = $(this).val();
            var parent_question = $("#parent_question").val();

            if(parent_question == "") {
                $("#parent_question").val(questionfield_id);
                var parent_question_id = questionfield_id;
            } else {
                var parent_question_id = parent_question;
            }

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                }
            });

            $.ajax({
                type: 'POST',
                url: "{{ route('front.survey.getSubQuestionaries') }}",
                dataType: 'json',
                data: { type: value, field_id: questionfield_id },
                success: function(response) {
                    var items = response.data;
                    var questions = '';

                    if (items.length > 0) {
                        questions += '<ul>';
                        items.forEach(item => {
                            var subQuestionFieldId = item.question_id; // Unique identifier for sub-question radio buttons
                        questions += `
                    <li>
                        <div class="row">
                                <div class="col-sm-8">` + item.question_name +
									`</div>
                        <div class="col-sm-4 text-right">
                                <div class="form-check form-check-inline">
                                <input required class="form-check-input" type="radio" data-questionfield-id="` + subQuestionFieldId + `" name="answer_` + questionfield_id + `_` + subQuestionFieldId + `" id="yes_` + questionfield_id + `_` + subQuestionFieldId + `" value="yes">
                                <label class="form-check-label" for="yes_` + questionfield_id + `_` + subQuestionFieldId + `">Yes</label>
                                </div>
                                <div class="form-check form-check-inline">
                                <input required class="form-check-input" type="radio" name="answer_` + questionfield_id + `_` + subQuestionFieldId + `" data-questionfield-id="` + subQuestionFieldId + `" id="no_` + questionfield_id + `_` + subQuestionFieldId + `" value="no">
                                <label class="form-check-label" for="no_` + questionfield_id + `_` + subQuestionFieldId + `">No</label>
                                </div>
                                </div>
                                </div>
                                </li>`;
                    });
                        questions += '</ul>';
                        $('#subQuestionYes_' + questionfield_id).html(questions);
                        // $('#subQuestionYes_' + questionfield_id).toggle(value === 'yes' || value === 'no');
                    } else {
                        $('#subQuestionYes_' + questionfield_id).html('');
                    }
                    $('#subQuestionYes_' + questionfield_id).toggle(value === 'yes' || value === 'no');
                },
                error: function(error) {
                    console.log(error);
                }
            });
        });

        $(document).on('change','input[type="radio1"]',function(){
            var questionfield_id = $(this).data('questionfield-id');
            var value = $(this).val();
            var parent_question_id = $("#parent_question").val();

            if(parent_question_id == "") {
                $("#parent_question").val(questionfield_id);
                parent_question_id = questionfield_id;
            }

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                }
            });

            $.ajax({
                type: 'POST',
                url: "{{ route('front.survey.getSubQuestionaries') }}",
                dataType: 'json',
                data: { type: value, field_id: questionfield_id },
                success: function(response) {
                    var items = response.data;
                    var questions = '';

                    if (items.length > 0) {
                        questions += '<ul>';
                        items.forEach(item => {
                            var subQuestionFieldId = item.question_id; // Unique identifier for sub-question radio buttons
                        questions += `
                    <li>
                        <div class="row">
                                <div class="col-sm-8">` + item.question_name +
									`</div>
                        <div class="col-sm-4 text-right">
                                <div class="form-check form-check-inline">
                                <input required class="form-check-input" type="radio" data-questionfield-id="` + subQuestionFieldId + `" name="answer_` + questionfield_id + `_` + subQuestionFieldId + `" id="yes_` + questionfield_id + `_` + subQuestionFieldId + `" value="yes">
                                <label class="form-check-label" for="yes_` + questionfield_id + `_` + subQuestionFieldId + `">Yes</label>
                                </div>
                                <div class="form-check form-check-inline">
                                <input required class="form-check-input" type="radio" name="answer_` + questionfield_id + `_` + subQuestionFieldId + `" data-questionfield-id="` + subQuestionFieldId + `" id="no_` + questionfield_id + `_` + subQuestionFieldId + `" value="no">
                                <label class="form-check-label" for="no_` + questionfield_id + `_` + subQuestionFieldId + `">No</label>
                                </div>
                                </div>
                                </div>
                                </li>`;
                    });
                        console.log(questions);
                        questions += '</ul>';
                        //$('#subQuestionYes_' + parent_question_id).append(questions); // Update the content regardless of the value
                        $('#subQuestionYes_' + parent_question_id).html(questions); // Update the content regardless of the value
                        $('#subQuestionYes_' + parent_question_id).toggle(value === 'yes' || value === 'no'); // Show or hide based on the value

                        //$('#subQuestionYes_' + questionfield_id).append(questions); // Update the content regardless of the value
                        //$('#subQuestionYes_' + questionfield_id).toggle(value === 'yes' || value === 'no');
                    } else {
                        $('#subQuestionYes_' + questionfield_id).html(''); // Clear content if there are no sub-questions
                    }
                },
                error: function(error) {
                    console.log(error);
                }
            });
        });

        function charlySubQuestionAjax(){

        }
        $(document).on('change', 'input[type="radio"][data-subquestionfield-id]', function() {
            var subQuestionfield_id = $(this).data('subquestionfield-id');

            var value = $(this).val();

            // Perform AJAX call to fetch sub-questions when a sub-question radio button is clicked
            $.ajax({
                type: 'POST',
                url: "{{ route('front.survey.getSubQuestionaries') }}",
                dataType: 'json',
                data: { type: value, field_id: subQuestionfield_id },
                success: function(response) {
                    var items = response.data;
                    var questions = '';
                    console.log(response);
                    if (items.length > 0) {
                        // Process sub-question data and update UI as needed
                        // This part should be similar to what you've already implemented
                    }
                },
                error: function(error) {
                    console.log(error);
                }
            });
        });
    });
</script>

<style>
    textarea[name="sigRawData"],
    textarea[name="sigImageData"] {
        display: none;
    }
</style>

<script type="text/javascript">
    var imgWidth;
    var imgHeight;
    function StartSign()
    {
        var canvasObj = document.getElementById('cnv');
        canvasObj.getContext('2d').clearRect(0, 0, canvasObj.width, canvasObj.height);
        document.FORM1.sigRawData.value = "Signature Raw Data: ";
        document.FORM1.sigImageData.value = "Signature Image Data: ";
        imgWidth = canvasObj.width;
        imgHeight = canvasObj.height;
        var message = { "firstName": "", "lastName": "", "eMail": "", "location": "", "imageFormat": 1, "imageX": imgWidth, "imageY": imgHeight, "imageTransparency": false, "imageScaling": false, "maxUpScalePercent": 0.0, "rawDataFormat": "ENC", "minSigPoints": 25 };

        document.addEventListener('SigCaptureWeb_SignResponse', SignResponse, false);
        var messageData = JSON.stringify(message);
        var element = document.createElement("SigCaptureWeb_ExtnDataElem");
        element.setAttribute("SigCaptureWeb_MsgAttribute", messageData);
        document.documentElement.appendChild(element);
        var evt = document.createEvent("Events");
        evt.initEvent("SigCaptureWeb_SignStartEvent", true, false);
        element.dispatchEvent(evt);
    }
    function SignResponse(event)
    {
        alert("clicked on checkbox");

        try{
            var str = event.target.getAttribute("SigCaptureWeb_msgAttri");
            var obj = JSON.parse(str);
            SetValues(obj, imgWidth, imgHeight);
        }catch(e){
            alert("error");
        }
    }
    function SetValues(objResponse, imageWidth, imageHeight)
    {
        var obj = JSON.parse(JSON.stringify(objResponse));
        var ctx = document.getElementById('cnv').getContext('2d');

        if (obj.errorMsg != null && obj.errorMsg!="" && obj.errorMsg!="undefined")
        {
            alert(obj.errorMsg);
        }
        else
        {
            if (obj.isSigned)
            {
                document.FORM1.sigRawData.value += obj.rawData;
                document.FORM1.sigImageData.value += obj.imageData;
                var img = new Image();
                img.onload = function ()
                {
                    ctx.drawImage(img, 0, 0, imageWidth, imageHeight);
                }
                img.src = "data:image/png;base64," + obj.imageData;
            }
        }
    }

    function ClearFormData()
    {
        document.FORM1.sigRawData.value = "Signature Raw Data: ";
        document.FORM1.sigImageData.value = "Signature Image Data: ";

    }
</script>

<script>
    function saveSignature() {
        // Retrieve signature raw data and image data from the textareas
        var sigRawData = document.getElementsByName("sigRawData")[0].value;
        var sigImageData = document.getElementsByName("sigImageData")[0].value;

        // Send an AJAX request to your Laravel route
        $.ajax({
            type: "POST",
            url: "{{ route('epad.signatureDatasave') }}",
            contentType: "application/json",
            data: JSON.stringify({
                _token: '{{ csrf_token() }}',
                sigRawData: sigRawData,
                sigImageData: sigImageData
            }),
            success: function(response) {
                // Handle the response from the server if needed
                console.log(response);
            },
            error: function(xhr, status, error) {
                // Handle errors if needed
                console.error(xhr.responseText);
            }
        });
    }
</script>
@endpush
