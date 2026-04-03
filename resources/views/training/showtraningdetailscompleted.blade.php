@extends('layouts.app')
@section('title')
    Training Details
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
            <h1>Training Details</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('setting.traininglist') }}">{{ __('messages.common.back') }}
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <form id="submitForm" action="{{ route('setting.traningdetailsstore') }}" method="POST">
                    @csrf

                    @php
                        $userRole = auth()->user()->roles; // Assuming you have role information in your user model
                        foreach($userRole as $role){
                            $rolesarr[] = $role->name;
                        }
                    @endphp
                    <table class="table" id="trainingTable" name="trainingTable">
                        <thead>
                            <tr>
                                <th>Form Name</th>
                                <th>Action</th>
                                <th>User Training Status</th>
                                @if(in_array('management', $rolesarr) || in_array('super_admin', $rolesarr))
                                    <th>Management Review</th>
                                @endif
                                @if(in_array('qa', $rolesarr) || in_array('super_admin', $rolesarr))
                                    <th>QA Review</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody id="trainingDataBody">
                            @php $srno = 1; @endphp 
                            @foreach($formGroupForms as $formGroupForm)
                                @if(isset($formGroupForm) && $formGroupForm['status'] == 1) <!-- Only show completed forms -->
                                    <tr>
                                        <input type="hidden" name="selectedForms[]" value="{{ $formGroupForm['id'] }}">
                                        <td>
                                            {{ $formGroupForm['form_name'] }}
                                            @isset($formGroupForm['form_submissions_id'])
                                                <span class="badge bg-blue-300">Submitted</span>
                                            @endif
                                        </td>
                                        <td>
                                            @isset($formGroupForm['form_submissions_id'])
                                                <!-- Completed form: Use the eye icon for viewing -->
                                                <a href="{{ route('forms.submissions.show', $formGroupForm['form_submissions_id'] ) }}" class="">
                                                    <i class="fa fa-eye"></i> <!-- Eye icon for viewing completed forms -->
                                                </a>
                                            @else
                                                <!-- Completed form: Use the eye icon for viewing -->
                                                <a target="_blank" href="{{ route('forms.submissions.show', $formGroupForm['form_submission_id']) }}">
                                                    <i class="fa fa-eye"></i> <!-- Eye icon for completed forms -->
                                                </a>
                                            @endif
                                        </td>
                                        <td
                                            style="background-color: rgba(173, 216, 230, 0.5);">
                                            Completed
                                        </td>
                                        @if(in_array('management', $rolesarr) || in_array('super_admin', $rolesarr))
                                        <td>
                                            @if(isset($trainingData[$srno-1]))
                                                @if($trainingData[$srno-1]->qa_management_review == 1)
                                                    Approved
                                                @elseif($trainingData[$srno-1]->qa_management_review == 0)
                                                    Rejected
                                                @else
                                                    Form is pending
                                                @endif
                                            @else
                                                Form is pending
                                            @endif
                                        </td>
                                        @endif
                                        @if(in_array('qa', $rolesarr) || in_array('super_admin', $rolesarr))
                                        <td>
                                            @if(isset($trainingData[$srno-1]))
                                                @if($trainingData[$srno-1]->qa_review == 1)
                                                    Approved
                                                @elseif($trainingData[$srno-1]->qa_review == 0)
                                                    Rejected
                                                @else
                                                    Form is pending
                                                @endif
                                            @else
                                                Form is pending
                                            @endif
                                        </td>
                                        @endif
                                    </tr>
                                @endif
                                @php $srno++; @endphp
                            @endforeach
                        </tbody>
                    </table>

                    <br>
                    <br>
                    <input type="hidden" name="training_id" value="{{ $id }}">
                    <input type="hidden" name="userId" value="{{ $userId }}">
                    <?php /* <button type="submit" class="btn btn-primary">Submit</button> */ ?>
                </form>

            </div>
        </div>
    </div>

@endsection