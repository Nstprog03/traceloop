@extends('layouts.app')

@section('title')
    Deviation Details
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-end mb-5">
        <h1>Deviation Details</h1>
        <a class="btn btn-primary float-end" href="{{ route('deviation') }}">{{ __('messages.common.back') }}</a>
    </div>
    <div id="success-message" class="alert alert-success" style="display: none;">
        Record successfully updated.
    </div>

    <div id="error-message" class="alert alert-danger" style="display: none;">
        Failed to update record.
    </div>

    <div id="validation-error-message" class="alert alert-danger" style="display: none;">
        Immediate Action Taken is required.
    </div>

    <div class="card">
        <div class="card-body">
            <div class="text-center mb-4">
                <h1 style="font-size: xx-large;">Deviation - 000{{ $id }}</h1>
            </div>
            <input type="hidden" name="id" id="id" value="{{$id}}">
            <div class="row mb-3">
                <div class="col-md-2">
                    <strong>Creation Date</strong>
                </div>
                <div class="col-md-10">
                    {{ date('m/d/Y', strtotime($deviationdetails->created_at)) }}
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-2">
                    <strong>Creation User</strong>
                </div>
                <div class="col-md-10">
                    {{ $deviationdetails->first_name }} {{ $deviationdetails->last_name }}
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-2">
                    <strong>Issue Type</strong>
                </div>
                <div class="col-md-10">
                    {{$deviationdetails->donor_status == 'no_deferral' ? 'No Deferral' : '' }}
                    {{$deviationdetails->donor_status == 'temporary_deferral' ? 'Temporary Deferral' : '' }}
                    {{$deviationdetails->donor_status == 'permanent_deferral' ? 'Permanent Deferral' : '' }}
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-2">
                    <strong>Immediate Action Taken</strong>
                </div>
                <div class="col-md-8">
                    <textarea class="form-control" rows="4" id="immediateActionTaken">{{isset($deviationdetail->immediateActionTaken) ? $deviationdetail->immediateActionTaken : ''}} </textarea>
                </div>
                <div class="col-md-2">
                    @if(isset($deviationdetail->status) && $deviationdetail->status == '1')
                        <button class="btn btn-primary" onclick="saveImmediateAction()">Save</button>
                    @endif
                </div>
            </div>


            <div class="row mb-3">
                <div class="col-md-2">
                    <strong>Resolution and Validation</strong>
                </div>
                <div class="col-md-8">
                    <textarea class="form-control" rows="4" id="resolutionValidation">{{isset($deviationdetail->resolutionValidation) ? $deviationdetail->resolutionValidation : ''}}</textarea>
                </div>
                <div class="col-md-2">
                    @if(isset($deviationdetail->status) && $deviationdetail->status == '1')
                        <button class="btn btn-primary" onclick="saveResolutionValidation()">Save</button>
                    @endif
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-2">
                    <strong>Comments</strong>
                </div>
                <div class="col-md-8">
                    <textarea class="form-control" rows="4" id="comments">{{isset($deviationdetail->comments) ? $deviationdetail->comments : ''}}</textarea>
                </div>
                <div class="col-md-2">
                    @if(isset($deviationdetail->status) && $deviationdetail->status == '1')
                        <button class="btn btn-primary" onclick="saveComments()">Save</button>
                    @endif
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-2">
                    <strong>QA Review</strong>
                </div>
                <div class="col-md-8">
                    <input type="text" class="form-control" id="qaReview" value="{{isset($deviationdetail->qaReview) ? $deviationdetail->qaReview : ''}}">
                </div>
                <div class="col-md-2">
                    @if(isset($deviationdetail->status) && $deviationdetail->status == '1')
                        <button class="btn btn-primary" onclick="saveQAReview()">Save</button>
                    @endif
                </div>
            </div>
            <br>
            <div class="row mb-3">
                <div class="col-md-2">
                    <strong>QA</strong>
                </div>
                <div class="col-md-8">
                    @if(isset($deviationdetail->status) && $deviationdetail->status == '1')
                        <button class="btn btn-success" onclick="closeIssue()">Close Deviation</button>
                    @elseif(isset($deviationdetail->status) && $deviationdetail->status == '0')
                        <button class="btn btn-warning" onclick="reopenIssue()">Reopen Deviation</button>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <br><br>
    <div class="card">
        <div class="card-body">
            <div class="row mb-12" style="text-align: center;font-size: x-large;">
                <strong>Historical Log Of Information Saved on Deviation</strong>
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
            url: '{{ route("deviationdetailssave") }}',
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
            url: '{{ route("deviationdetailssave") }}',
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
            url: '{{ route("deviationdetailssave") }}',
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
            url: '{{ route("deviationdetailssave") }}',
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
            url: '{{ route("deviationdetailssave") }}', // Use the same route as deviationdetailssave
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
            url: '{{ route("deviationdetailssave") }}', // Use the same route as deviationdetailssave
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
@endpush
