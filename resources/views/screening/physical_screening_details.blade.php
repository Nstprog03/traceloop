@extends('layouts.app')
@section('title')
    {{ __('messages.physical_screening.physical_screening_details') }}
@endsection
@push('css-style')
    <style>
    </style>
@endpush
@section('content')                        
<?php 
    $status= ['1'=>'Pass', '2'=>'Pass With notes', '3'=>'Fail'];
    $statuses = ['1'=>'True', '0'=>'False'];

    $fieldData = [
        'donor_walk' => __('messages.physical_screening.donor_walk'),
        'pupils' => __('messages.physical_screening.pupils'),
        'former_ears_nose_throat' =>  __('messages.physical_screening.former_ears_nose_throat'),
        'palpate_scalp' => __('messages.physical_screening.palpate_scalp'),
        'palpate_lymph' => __('messages.physical_screening.palpate_lymph'),
        'rashes' => __('messages.physical_screening.rashes'),
        'heart_sounds' => __('messages.physical_screening.heart_sounds'),
        'lungs_upper' => __('messages.physical_screening.lungs_upper'),
        'upper_quadrants' => __('messages.physical_screening.upper_quadrants'),
        'palpate_abdomen' => __('messages.physical_screening.palpate_abdomen'),
        'palpate_liver_spleen' => __('messages.physical_screening.palpate_liver_spleen'),
        'inspect_ankles' => __('messages.physical_screening.inspect_ankles'),
        'review_flip_chart' => __('messages.physical_screening.review_flip_chart'),
        'general_appearance' => __('messages.physical_screening.general_appearance'),
        'neurological' => __('messages.physical_screening.neurological'),
        'psychiatric' => __('messages.physical_screening.psychiatric'),
    ];
?>
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>{{ __('messages.physical_screening.physical_screening_details') }} for {{ $physicalScreening->visitId ?? '-' }}</h1>
            <a class="btn btn-outline-primary float-end" href="{{ route('admin.dashboard') }}#physical_medications">{{ __('messages.common.back') }}</a>
        </div>
        <div class="col-12">
            @include('layouts.errors')
        </div>
        <div class="card">
            @if($physicalScreening)
                {{ Form::open(['id' => 'physicalDetailsForm']) }}
                @csrf
                <div class="card-body">
                    <div class="row mb-2">
                        @foreach ($fieldData as $field => $label)
                            <div class="row">
                                <div class="col-sm-4 fw-bolder">
                                    <p class="mb-2">{{ $label }}</p>
                                </div>
                                <div class="col-sm-8">
                                    <p class="text-muted mb-2">
                                        {{ $status[$physicalScreening->$field] ?? '-' }}
                                    </p>
                                    @if ($physicalScreening->$field == '2')
                                        <div class="form-text">
                                            <span class="fw-bolder">Note:</span>
                                            {{ $physicalScreening->{$field . '_note'} ?? '-' }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <hr>
                        @endforeach
                        <div class="row">
                            <div class="col-sm-4 fw-bolder">
                                <p class="mb-2">{{ __('messages.physical_screening.payment_account') }}</p>
                            </div>
                            <div class="col-sm-8">
                                <p class="text-muted mb-2">
                                    {{ $physicalScreening->payment_account ?? '-' }}
                                </p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-sm-4 fw-bolder">
                                <p class="mb-2">{{ __('messages.physical_screening.package_number') }}</p>
                            </div>
                            <div class="col-sm-8">
                                <p class="text-muted mb-2">
                                    {{ $physicalScreening->package_number ?? '-' }}
                                </p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-sm-4 fw-bolder">
                                <p class="mb-2">{{ __('messages.physical_screening.is_inspector_present') }}</p>
                            </div>
                            <div class="col-sm-8">
                                <p class="text-muted mb-2">
                                    {{ $statuses[$physicalScreening->is_inspector_present] ?? '-' }}
                                </p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-sm-4 fw-bolder">
                                <p class="mb-2">{{ __('messages.physical_screening.is_donor_suitability') }}</p>
                            </div>
                            <div class="col-sm-8">
                                <p class="text-muted mb-2">
                                    {{ $statuses[$physicalScreening->is_donor_suitability] ?? '-' }}
                                </p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-sm-12">
                                {{ Form::label('notes_by_qa', __('messages.scheduleActivities.notes').':', ['class' => 'form-label']) }}
                                {{ Form::text('notes_by_qa', null, ['class' => 'form-control', 'id' => 'notes_by_qa', 'placeholder' =>  __('messages.scheduleActivities.notes')]) }}
                                <input type="hidden" value="{{ $physicalScreening->visitId ?? '-' }}" id="visitId" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer pt-0">
                    {{ Form::button(__('messages.common.approve'),['class' => 'btn btn-success m-0', 'id' => 'approve_btn', 'data-approve' => '1']) }}
                    {{ Form::button(__('messages.common.reject'),['class' => 'btn btn-danger my-0 ms-5 me-0', 'id' => 'reject_btn', 'data-approve' => '0']) }}
                </div>
                {{ Form::close() }}
            @endif
        </div>
    </div>
@endsection
@push('js-scripts')
    <script src="{{ asset('js/clinic_admin_physical_screening.js') }}"></script>
@endpush