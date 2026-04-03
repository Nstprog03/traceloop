@extends('layouts.app')
@section('title')
    {{__('messages.show_forms_submissions')}}
@endsection

@section('content')
    <style>
        table{
            width: 100% !important;
        }
    </style>
    <div class="container-fluid">
        <div id="app"
            data-action="preview"
            data-page="submission"
            data-id="{!! $submission->id !!}"
            data-get-route="{!! route('front.forms.get', $submission->id) !!}"
            data-update-route=""
            data-associated_form-id="{!! $associate_form_id !!}"
            data-donor-name="{!! $donorName !!}"
            data-collection-exception="{!! $associatedForm && $associatedForm->collectionExceptions !== null ? $associatedForm->collectionExceptions->name : '' !!}"
            data-user-type="{!! Auth()->user()->type !!}"
        >
        </div>
    </div>
@endsection

@push('js-scripts')
    <script src="{{ asset('js/app.js') }}" type="text/javascript"></script>
@endpush

