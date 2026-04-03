@extends('layouts.app')
@section('title')
    {{ __('messages.donor_suitability_form.donor_suitability_form') }}
@endsection
@section('content')
    <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-end mb-5">
                <h1>{{ __('messages.donor_suitability_form.donor_suitability_form') }}</h1>
                <a class="btn btn-outline-primary float-end" href="{{ route('admin.dashboard') }}">{{ __('messages.common.back') }}</a>
            </div>
        
        <div class="col-12">
            @include('layouts.errors')
            @include('flash::message')
        </div>
        <div class="card">
            <div class="card-body">
                {{ Form::open(['route' => ['screening.approve_donor-suitability-form', $associatedForm->id ], 'files' => false, 'method' => 'post']) }}
                @csrf
                    <div class="row">
                        @if(getLogInUser()->hasRole('qa')) 
                            <div class="col-md-12 mb-5">
                                {{ Form::label('notes_by_qa', __('messages.associate_forms.notes_by_qa') . ':', ['class' => 'form-label required']) }}
                                {{ Form::textarea('notes_by_qa', !empty($associatedForm->suitability_notes_by_qa) ? $associatedForm->suitability_notes_by_qa : null, ['id' => 'notes_by_qa', 'class' => 'form-control', 'rows' => '3','required', 'placeholder' => __('messages.associate_forms.notes_by_qa')]) }}
                            </div>
                        @endif

                        @if(getLogInUser()->hasRole('cmo')) 
                            <div class="col-md-12 mb-5">
                                {{ Form::label('notes_by_cmo', __('messages.associate_forms.notes_by_cmo') . ':', ['class' => 'form-label required']) }}
                                {{ Form::textarea('notes_by_cmo', !empty($associatedForm->suitability_notes_by_cmo) ? $associatedForm->suitability_notes_by_cmo : null, ['id' => 'notes_by_cmo', 'rows' => '3', 'class' => 'form-control', 'required', 'placeholder' => __('messages.associate_forms.notes_by_cmo')]) }}
                            </div>
                        @endif

                        <div class="col-lg-12 d-flex">
                            {{ Form::submit(__('messages.common.approve'),['class' => 'btn btn-primary me-2']) }}
                            <a href="{{ route('admin.dashboard') }}" type="reset" class="btn btn-secondary">{{__('messages.common.discard')}}</a>
                        </div>
                    </div>
                {{ Form::close() }}
                <div class="row mt-10">
                    <div class="col-lg-2 mb-5">
                        @if($associatedForm && $associatedForm->media)
                            @foreach($associatedForm->media as $key => $picture)
                                <img class="img-fluid" alt="img-fluid" src="{{ $picture->original_url }}" />
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('css-style')
@endpush

@push('js-scripts')
@endpush

