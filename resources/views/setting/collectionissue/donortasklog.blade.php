@extends('layouts.app')

@section('title')
    View Issue
@endsection
@section('content')
    <style>
        .pass-label {
            display: inline;
            padding: .2em .6em .3em;
            font-size: 100%;
            font-weight: 700;
            line-height: 1;
            color: #fff; /* You can define @label-color here */
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: .25em;
            background-color: #337ab7; /* Background color */
        }
    </style>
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
            <h1 style="font-size:40px;">View Issue</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('setting.collectionissue') }}">{{ __('messages.common.back') }}
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h3>Collection Exception: </h3>{{ $issueCollectionException["collection_exception_name"] ?? "" }}
                    </div>
                    <div class="col-md-6">
                        <h3>Collection Event: </h3>{{ $issueCollectionException["collection_event_name"] ?? "" }}
                    </div>
                    <div class="col-md-6 mt-5 ">
                        <h3>Donor Name: </h3>{{ $donor->first_name ?? "" }} {{ $donor->last_name ?? "" }}
                    </div>
                    <div class="col-md-6 mt-5"> 
                        <h3>Donor Number: </h3>{{ $donor->uniqueDonorID ?? "" }}
                    </div>
                    <?php /* <div class="col-md-6 mt-5">
                        <h3>Collection Data: </h3>{{ $issueCollectionException["collection_exception_name"] ?? "" }}
                    </div> */ ?>
                    <div class="col-md-6 mt-5">
                        <h3>UCN: </h3>{{ $donor->ucn ?? "" }}
                    </div>
                </div>
            </div>
        </div>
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

                                        <!-- Check form sumbissions for sop this is required to check after form sumbission -->
                                         <?php
                                            $formsubmissioncheck = App\Models\FormSubmission::where('issue_id', $collectionexceptionissuedetails->id)->where('visit_id', $collectionexceptionissuedetails->visitId)->where('form_id', $collectionexceptionissuedetails->forms_id)->first();
                                         ?>
                                            @if(empty($formsubmissioncheck))
                                                <iframe src="{{ url('admin/forms/'.$collectionexceptionissuedetails->forms_id.'/tasks/'.$collectionexceptionissuedetails->visitId.'-'.'collection_exception_event'.'-'.$collectionexceptionissuedetails->id) }}" scrolling="yes"  frameborder="0" style="border: none; width: 100%; height: 100%; min-height: 500px; overflow: auto;"></iframe>
                                            @else 
                                                <iframe src="{{ route('forms.submissions.load', $formsubmissioncheck->id) }}" scrolling="yes"  frameborder="0" style="border: none; width: 100%; height: 100%; min-height: 500px; overflow: auto;"></iframe>
                                            @endif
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
                                    <!-- <th style="width: 15%;">Status</th> -->
                                    <!-- <th style="text-align-last: center;">Form</th> -->
                                </tr>
                            </thead>
                            <?php
                            $getDonorTasks = [];
                            foreach($donorcollectionAll as $collections){
                                if(!empty($collections['task_id'])){
                                    $getDonorTasks[$collections['task_id']] = $collections['id'];
                                }
                            }
                            ?>
                            <tbody>
                              @for($i = 1; $i <= 10; $i++)
                                @if(isset($issueCollectionException))
                                  @if($issueCollectionException["task_id_$i"])
                                    @foreach($tasks as $task)
                                      @if($task->id == $issueCollectionException["task_id_$i"])
                                          @if(isset($getDonorTasks[$task->id]))
                                            <tr>
                                              <td>
                                                @php
                                                  $routeParameters = Route::current()->parameters();
                                                  $visitid = array_values($routeParameters)[1];
                                                  $collection_exception_id = array_values($routeParameters)[0];
                                                @endphp

                                                <h2>{{ $task["name"] }}</h2>
                                                @if(!empty($task['form_id']))
                                                  <hr />
                                                  @if((empty($task['mapping']) || empty($task['mapping']->form_submission_id)) && isset($getDonorTasks[$task->id]))
                                                    <iframe src="{{ url('admin/forms/'.$task['form_id'].'/tasks/'.$visitid.'-'.$task->id.'-'.'donor_collection_issue_task_log'.'-'.$getDonorTasks[$task->id]) }}" scrolling="yes"  frameborder="0" style="border: none; width: 100%; height:300px;max-height: 500px;"></iframe>
                                                  @else 
                                                    @if(isset($task['mapping']->form_submission_id))
                                                        <iframe src="{{ route('forms.submissions.load', $task['mapping']->form_submission_id) }}" scrolling="yes"  frameborder="0" style="border: none; width: 100%; height:300px;max-height: 300px;"></iframe>
                                                    @endif
                                                  @endif
                                                @endif

                                              </td>
                                              <!-- <td> -->
                                                  <!-- <span class="pass-label">Pass</span>  -->
                                                  <!-- <button class="btn btn-success">Mark as done</button> -->
                                              <!-- </td> -->
                                            </tr>
                                        @endif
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

        @if(!empty($collectionexceptionissuedetails->id))
        <div class="card">
            <div class="card-body">
                <div class="text-center mb-4">
                    <h1 style="font-size: xx-large;">ISSUE - 000{{ $collectionexceptionissuedetails->id }}</h1>
                </div>
                <input type="hidden" name="id" id="id" value="{{$collectionexceptionissuedetails->id}}">
                <div class="row mb-3">
                    <div class="col-md-2">
                        <strong>Creation Date</strong>
                    </div>
                    <div class="col-md-10">
                        {{ date('m/d/Y', strtotime($collectionexceptionissuedetails->created_at)) }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-2">
                        <strong>Creation User</strong>
                    </div>
                    <div class="col-md-10">
                        {{ $collectionexceptionissuedetails->first_name }} {{ $collectionexceptionissuedetails->last_name }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-2">
                        <strong>Issue Type</strong>
                    </div>
                    <div class="col-md-10">
                        Collection Issue <!-- Replace with actual content -->
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-2">
                        <strong>Immediate Action Taken</strong>
                    </div>
                    <div class="col-md-8">
                        <textarea class="form-control" rows="4" id="immediateActionTaken">{{!empty($collectionissuedetail->immediateActionTaken) ? $collectionissuedetail->immediateActionTaken : ''}} </textarea>
                    </div>
                    <div class="col-md-2">
                        @if(!empty($collectionissuedetail->status) && $collectionissuedetail->status == '1')
                            <button class="btn btn-primary" onclick="saveImmediateAction()">Save</button>
                        @endif
                    </div>
                </div>


                <div class="row mb-3">
                    <div class="col-md-2">
                        <strong>Resolution and Validation</strong>
                    </div>
                    <div class="col-md-8">
                        <textarea class="form-control" rows="4" id="resolutionValidation">{{!empty($collectionissuedetail->resolutionValidation) ? $collectionissuedetail->resolutionValidation : ''}}</textarea>
                    </div>
                    <div class="col-md-2">
                        @if(!empty($collectionissuedetail->status) && $collectionissuedetail->status == '1')
                            <button class="btn btn-primary" onclick="saveResolutionValidation()">Save</button>
                        @endif
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-2">
                        <strong>Comments</strong>
                    </div>
                    <div class="col-md-8">
                        <textarea class="form-control" rows="4" id="comments">{{!empty($collectionissuedetail->comments) ? $collectionissuedetail->comments : ''}}</textarea>
                    </div>
                    <div class="col-md-2">
                        @if(!empty($collectionissuedetail->status) && $collectionissuedetail->status == '1')
                            <button class="btn btn-primary" onclick="saveComments()">Save</button>
                        @endif
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-2">
                        <strong>QA Review</strong>
                    </div>
                    <div class="col-md-8">
                        <input type="text" class="form-control" id="qaReview" value="{{isset($collectionissuedetail->qaReview) ? $collectionissuedetail->qaReview : ''}}">
                    </div>
                    <div class="col-md-2">
                        @if(isset($collectionissuedetail->status) && $collectionissuedetail->status == '1')
                            <button class="btn btn-primary" onclick="saveQAReview()">Save</button>
                        @endif
                    </div>
                </div>
                @if(isset($collectionissuedetail->status) )
                <br>
                <div class="row mb-3">
                    <div class="col-md-2">
                        <strong>QA</strong>
                    </div>
                    <div class="col-md-8">
                        @if(isset($collectionissuedetail->status) && $collectionissuedetail->status == '1')
                            <button class="btn btn-success" onclick="closeIssue()">Close Issue</button>
                        @elseif(isset($collectionissuedetail->status) && $collectionissuedetail->status == '0')
                            <button class="btn btn-warning" onclick="reopenIssue()">Reopen Issue</button>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>
        <br><br>
        @endif
        <div class="card">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="row mb-12" style="text-align: center;font-size: x-large;">
                            <strong>Historical log of information saved on issue</strong>
                        </div>
                        <table class="table">
                            <thead>
                                <tr>
                                    <!-- <th>Sr.</th> -->
                                    <th>Created Date</th>
                                    <th>Log Information</th>
                                    <th>Created By</th>
                                    <!-- Add additional columns based on your data structure -->
                                    <!-- For example: <th>Date</th> -->
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $srno = 0;
                                @endphp
                                @foreach ($collectionissuelogs as $collectionissuelog)
                                    <tr>
                                        <!-- <td style="text-align:left;">{{ ++$srno }}</td> -->
                                        <td style="text-align:left;"> {{ date('m/d/Y h:m A', strtotime($collectionissuelog->created_at)) }}</td>
                                        <td style="text-align:left;">{{ $collectionissuelog->note }}</td>
                                        <td style="text-align:left;">{{ $collectionissuelog->first_name }} {{ $collectionissuelog->last_name }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <div class="row mb-12" style="text-align: center;font-size: x-large;">
                            <strong>Donor information </strong>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <strong>Donor Name</strong>
                            </div>
                            <div class="col-md-8">
                                {{$donor->first_name}} {{$donor->last_name}}
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <strong>Issue Name</strong>
                            </div>
                            <div class="col-md-8">
                                {{$donor->issue_collection_exception_name}}
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <strong>Collection Event</strong>
                            </div>
                            <div class="col-md-8">
                                {{$donor->collectionEventsName}}
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <strong>Collection Exception</strong>
                            </div>
                            <div class="col-md-8">
                                {{$donor->collectionExceptionsName}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js-scripts')
<script>
    function saveImmediateAction() {
        // Add AJAX call to save Immediate Action Taken
        var immediateActionTakenValue = $('#immediateActionTaken').val();
        var idValue = $('#id').val();
        // console.log(immediateActionTakenValue);
        // return false;
        $.ajax({
            url: '{{ route("collectionissuedetailssave") }}',
            method: 'POST',
            data: {
                immediateActionTaken: immediateActionTakenValue,
                id: idValue,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                // Hide previous messages
                $('#success-message').hide();
                $('#error-message').hide();
                $('#validation-error-message').hide();

                // Display success or error message
                if(response.success) {
                    $('#success-message').html(response.message).show();
                } else {
                    $('#error-message').html(response.message).show();
                }

                // Reload the page after 4 seconds if success
                if(response.success) {
                    setTimeout(function() {
                        location.reload();
                    }, 2000);
                }
            },
            error: function(error) {
                // Hide previous messages
                $('#success-message').hide();
                $('#error-message').hide();
                $('#validation-error-message').hide();

                // Display validation error message if present
                if(error.responseJSON && error.responseJSON.errors && error.responseJSON.errors.immediateActionTaken) {
                    $('#validation-error-message').show();
                } else {
                    // Display generic error message
                    $('#error-message').show();
                }

                // Reload the page after 4 seconds
                setTimeout(function() {
                    location.reload();
                }, 2000);
            }
        });
    }

    function saveResolutionValidation() {
        var resolutionValidationValue = $('#resolutionValidation').val();
        var idValue = $('#id').val();

        $.ajax({
            url: '{{ route("collectionissuedetailssave") }}',
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            data: {
                resolutionValidation: resolutionValidationValue,
                id: idValue
            },
            success: function(response) {
                console.log(response);

                // Hide previous messages
                $('#success-message').hide();
                $('#error-message').hide();
                $('#validation-error-message').hide();

                // Display success or error message
                if(response.success) {
                    $('#success-message').html(response.message).show();
                } else {
                    $('#error-message').html(response.message).show();
                }

                // Reload the page after 4 seconds if success
                if(response.success) {
                    setTimeout(function() {
                        location.reload();
                    }, 2000);
                }
            },
            error: function(error) {
                console.error(error);

                // Hide previous messages
                $('#success-message').hide();
                $('#error-message').hide();
                $('#validation-error-message').hide();

                // Display validation error message if present
                if(error.responseJSON && error.responseJSON.errors && error.responseJSON.errors.resolutionValidation) {
                    $('#validation-error-message').show();
                } else {
                    // Display generic error message
                    $('#error-message').show();
                }

                // Reload the page after 4 seconds
                setTimeout(function() {
                    location.reload();
                }, 2000);
            }
        });
    }



    function saveComments() {
        var commentsValue = $('#comments').val();
        var idValue = $('#id').val();

        $.ajax({
            url: '{{ route("collectionissuedetailssave") }}',
            method: 'POST',
            data: {
                comments: commentsValue,
                id: idValue,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                // Hide previous messages
                $('#success-message').hide();
                $('#error-message').hide();
                $('#validation-error-message').hide();

                // Display success or error message
                if(response.success) {
                    $('#success-message').html(response.message).show();
                } else {
                    $('#error-message').html(response.message).show();
                }

                // Reload the page after 4 seconds if success
                if(response.success) {
                    setTimeout(function() {
                        location.reload();
                    }, 2000);
                }
            },
            error: function(error) {
                // Hide previous messages
                $('#success-message').hide();
                $('#error-message').hide();
                $('#validation-error-message').hide();

                // Display validation error message if present
                if(error.responseJSON && error.responseJSON.errors && error.responseJSON.errors.comments) {
                    $('#validation-error-message').show();
                } else {
                    // Display generic error message
                    $('#error-message').show();
                }

                // Reload the page after 4 seconds
                setTimeout(function() {
                    location.reload();
                }, 2000);
            }
        });
    }

    function saveQAReview() {
        var qaReviewValue = $('#qaReview').val();
        var idValue = $('#id').val();

        $.ajax({
            url: '{{ route("collectionissuedetailssave") }}',
            method: 'POST',
            data: {
                qaReview: qaReviewValue,
                id: idValue,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                // Hide previous messages
                $('#success-message').hide();
                $('#error-message').hide();
                $('#validation-error-message').hide();

                // Display success or error message
                if(response.success) {
                    $('#success-message').html(response.message).show();
                } else {
                    $('#error-message').html(response.message).show();
                }

                // Reload the page after 4 seconds if success
                if(response.success) {
                    setTimeout(function() {
                        location.reload();
                    }, 2000);
                }
            },
            error: function(error) {
                // Hide previous messages
                $('#success-message').hide();
                $('#error-message').hide();
                $('#validation-error-message').hide();

                // Display validation error message if present
                if(error.responseJSON && error.responseJSON.errors && error.responseJSON.errors.qaReview) {
                    $('#validation-error-message').show();
                } else {
                    // Display generic error message
                    $('#error-message').show();
                }

                // Reload the page after 4 seconds
                setTimeout(function() {
                    location.reload();
                }, 2000);
            }
        });
    }

    function closeIssue() {
        var idValue = $('#id').val();

        $.ajax({
            url: '{{ route("collectionissuedetailssave") }}', // Use the same route as collectionissuedetailssave
            method: 'POST',
            data: {
                closeIssue: true, // Add a parameter to indicate it's a closeIssue request
                id: idValue,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                // Hide previous messages
                $('#success-message').hide();
                $('#error-message').hide();
                $('#validation-error-message').hide();

                // Display success or error message
                if (response.success) {
                    $('#success-message').html(response.message).show();
                } else {
                    $('#error-message').html(response.message).show();
                }

                // Reload the page after 4 seconds if success
                if (response.success) {
                    setTimeout(function () {
                        location.reload();
                    }, 2000);
                }
            },
            error: function (error) {
                // Hide previous messages
                $('#success-message').hide();
                $('#error-message').hide();
                $('#validation-error-message').hide();

                // Display generic error message
                $('#error-message').show();

                // Reload the page after 4 seconds
                setTimeout(function () {
                    location.reload();
                }, 2000);
            }
        });
    }


    function reopenIssue() {
        var idValue = $('#id').val();

        $.ajax({
            url: '{{ route("collectionissuedetailssave") }}', // Use the same route as collectionissuedetailssave
            method: 'POST',
            data: {
                reopenIssue: true, // Add a parameter to indicate it's a reopenIssue request
                id: idValue,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                // Hide previous messages
                $('#success-message').hide();
                $('#error-message').hide();
                $('#validation-error-message').hide();

                // Display success or error message
                if (response.success) {
                    $('#success-message').html(response.message).show();
                } else {
                    $('#error-message').html(response.message).show();
                }

                // Reload the page after 4 seconds if success
                if (response.success) {
                    setTimeout(function () {
                        location.reload();
                    }, 2000);
                }
            },
            error: function (error) {
                // Hide previous messages
                $('#success-message').hide();
                $('#error-message').hide();
                $('#validation-error-message').hide();

                // Display generic error message
                $('#error-message').show();

                // Reload the page after 4 seconds
                setTimeout(function () {
                    location.reload();
                }, 2000);
            }
        });
    }

</script>
<script>
    function adjustIframeHeight(iframe) {
        console.log(iframe, iframe.contentWindow, iframe.contentWindow.document);
        if (iframe && iframe.contentWindow && iframe.contentWindow.document) {
            iframe.style.height = iframe.contentWindow.document.documentElement.scrollHeight + 'px';
        }
    }
</script>
@endpush