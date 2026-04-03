@extends('layouts.app')
@section('title')
    {{ucwords(str_replace('-',' ',$slug))}}
@endsection
@push('css-style')
<style>
    .error {
        border: 1px solid red;
    }
</style>
@endpush
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>{{ucwords(str_replace('-',' ',$slug))}}</h1>
            <div class="d-flex">
                @if($slug == 'physical')
                    <a href="#" class="btn btn-primary" id="openModal" style="margin-right: 15px;">Add Notes</a>
                    <a type="button" class="btn btn-primary float-end" style="margin-right: 15px;"
                    id="communication_log" data-toggle="modal" data-target="#createCommunicationLogModal">{{ __('messages.common.communication_log') }}</a>
                @endif
                <a class="btn btn-outline-primary float-end" href="{{ route('queue.index') }}">{{ __('messages.common.back') }}</a>
            </div>
        </div>

        <div class="col-12">
            @include('layouts.errors')
            @include('flash::message')
        </div>
        <div class="card">
            <div class="card-body">
                <div class="col-md-12">
                    <strong>Batch Id  : </strong> {{ (isset($donorCollection) && $donorCollection->plasma_container) ? $donorCollection->plasma_container: '' }}<br/>
                    <strong>Start Date  : </strong> {{ $screening_visitor ? $screening_visitor->visit_datetime : '' }}<br/>
                </div>
                <hr>
                {{ Form::open(['route' => ['donor.screeningSave',['slug'=>$slug,'visitId' => $visitId ]],'files' => 'true','id' => 'createPatientForm']) }}
                @csrf
                    {{ Form::hidden('is_edit', false,['id' => 'patientIsEdit']) }}
                    @if($slug =='medical-screening')
                        @include('screening.components.medical-screening-fields')
                    @endif
                    @if($slug =='physical')
                        @include('screening.components.physical-fields')
                    @else
                        @include('screening.components.'.$slug.'-fields')
                    @endif
                {{ Form::close() }}
                @include('donor.sanp')
            </div>
        </div>
    </div>

    <div class="modal" tabindex="-1" role="dialog" id="notesModal">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Notes</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="">
                    <div class="card">
                        <div class="card-body">
                            <form method="post" action="{{ route('donor.storenote') }}" id="noteForm">
                            @csrf

                                <div class="mb-3">
                                    <label for="type" class="form-label">Note Type:</label>
                                    <select class="form-select" id="type" name="type">
                                        <option value="">Select Note Type</option>
                                        @if(isset($notetypes) && !empty($notetypes))
                                            @foreach ($notetypes as $noteType)
                                                <option value="{{ $noteType->id }}">{{ $noteType->name }}</option>
                                            @endforeach
                                        @else
                                        @endif
                                    </select>
                                </div>
                                @php
                                $deferralCodeMatrix = App\Models\DeferralCodeMatrix::all();
                                @endphp
                                <div class="mb-3" id="additionalDropdown" style="display: none;">
                                    <label for="additionalType" class="form-label">Additional Type:</label>
                                    <select class="form-select" id="additionalType" name="additionalType">
                                        <option value="">Select Additional Type</option>
                                        @foreach($deferralCodeMatrix as $matrix)
                                            <option value="{{$matrix->id}}">{{$matrix->deferral_code_name}}</option>
                                        @endforeach
                                        <!-- <option value="1">Permanent</option>
                                        <option value="2">Temporary: # of Days</option>
                                        <option value="3">Temporary: Open Ended</option> -->
                                    </select>
                                </div>
                                <!-- <div class="mb-3" id="deferralDaysContainer" style="display: none;">
                                    <label for="deferralDays" class="form-label">Deferral Days:</label>
                                    <input type="number" class="form-control" id="deferralDays" name="deferralDays" placeholder="Enter number of days" pattern="\d*" title="Please enter a number">
                                </div> --><input type="hidden" name="donorId" value="{{$screening_visitor->donor->id}}">
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description:</label>
                                    <input type="text" class="form-control" id="description" name="description" placeholder="Enter your description here">
                                </div>
                                <div class="mb-3">
                                    <input type="checkbox" id="deferral" name="deferral">
                                    <label for="deferral" class="form-check-label">: Deferral</label>
                                </div>
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal" tabindex="-1" role="dialog" id="confirmModal">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title">Please confirm donor details</h2>
                    <button type="button" class="close closeConfirm" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="">
                    <div class="card">
                        <div class="card-body">
                            <div class="mb-3" style="text-align: left">
                                @php
                                    $image = ($screening_visitor && $screening_visitor->donor) ? $screening_visitor->donor->image : '';
                                @endphp

                                @if(!empty($image))
                                    <img style="width:70%" src="{{ url('donor/' . basename($image)) }}" alt="Donor Image">
                                @else
                                    <img style="width:70%" src="{{ asset('web/media/avatars/male.png') }}" alt="Default Image">
                                @endif
                            </div>

                            <div class="mb-3">
                                <h3><strong>Donor Name: </strong> {{ ($screening_visitor && $screening_visitor->donor) ? $screening_visitor->donor->first_name.' '.$screening_visitor->donor->last_name : '' }}</h3>
                            </div>

                            <div class="mb-3">
                                <h3><strong>Date of birth: </strong> {{ ($screening_visitor && $screening_visitor->donor) ? \Carbon\Carbon::parse($screening_visitor->donor->date_of_birth)->format('m/d/Y') : '' }}</h3>
                            </div>

                            <div class="mb-3">
                                @php
                                    $input = ($screening_visitor && $screening_visitor->donor) ? $screening_visitor->donor->ssn_passport_number : 0;
                                    $length = strlen($input);

                                    if ($length <= 4) {
                                        $input = 0;
                                    }

                                    $maskedInput = '';
                                    if(!empty($input)){
                                        $last4Digits = substr($input, -4);
                                        $maskedPart = str_repeat('*', $length - 4);
                                        $maskedInput = $maskedPart . $last4Digits;
                                    }
                                @endphp
                                <h3><strong>Last 4 Social: </strong> {{ $maskedInput }}</h3>
                            </div>
                            <button type="button" class="btn btn-primary closeConfirm">Ok</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('screening.components.physical_communication_log_modal')
@endsection

@push('js-scripts')
    <script src="{{ asset('js/clinic_admin_physical_communication_log.js') }}"></script>
    <script>
        @if($slug =='phlebotomy')
            // var donorId = "{{ ($screening_visitor && $screening_visitor->donor) ? $screening_visitor->donor->id : '' }}";

            // $.ajaxSetup({
            //     headers: {
            //         'X-CSRF-Token': '{{ csrf_token() }}'
            //     }
            // });

            // $.ajax({
            //     type: 'POST',
            //     url: "{{ route('addDonorInventory') }}",
            //     data: {donorId:donorId, ucn: $('#ucn').val(), 'visitId': '{{ $visitId }}'},
            //     success: function (response) {
            //         console.log(response);
            //     },
            //     error: function (error) {
            //         console.log(error);
            //     }
            // });
        @endif

        $(document).ready(function () {
            $('.closeConfirm').click(function() {
                $('#confirmModal').modal('hide');
            });
            // $('#confirmModal').modal('show');

            $('#openModal').click(function (e) {
                e.preventDefault();
                $('#notesModal').modal('show');
            });
            $('#notesModal .close').click(function () {
                $('#notesModal').modal('hide');
            });

            $('#type').change(function () {
                var selectedType = $(this).val();
                if (selectedType == 6) {
                    $('#additionalDropdown').show();
                } else {
                    $('#additionalDropdown').hide();
                    $('#deferralDaysContainer').hide();
                }
            });

            $('#additionalType').change(function () {
                var selectedAdditionalType = $(this).val();
                if (selectedAdditionalType == 2) {
                    $('#deferralDaysContainer').show();
                } else {
                    $('#deferralDaysContainer').hide();
                }
            });

            $('#noteForm').submit(function (e) {
                e.preventDefault();
                var formData = $(this).serialize();

                $.ajax({
                    type: 'POST',
                    url: $(this).attr('action'),
                    data: formData,
                    success: function (response) {
                        console.log(response);
                        $('#notesModal').modal('hide');
                        alert('Note added successfully');
                        location.reload();
                    },
                    error: function (error) {
                        console.log(error);
                    }
                });
            });
        });
    </script>
@endpush