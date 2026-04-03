@extends('layouts.app')
@section('title')
    {{ __('messages.donor.add') }}
@endsection
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>Create Donor</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('donor.index') }}">{{ __('messages.common.back') }}</a>
        </div>

        <div class="col-12">
            @include('layouts.errors')
            @include('flash::message')
        </div>
        <div class="card">
            <div class="card-body">
                {{ Form::open(['route' => 'donor.store','files' => 'true','id' => 'createPatientForm']) }}
                @csrf
                {{ Form::hidden('is_edit', false,['id' => 'patientIsEdit']) }}
                {{ Form::hidden('backgroundImg',asset('web/media/avatars/male.png'),['id' => 'patientBackgroundImg']) }}
                @include('donor.fields')
               

                {{ Form::close() }}
                @include('donor.sanp')
            </div>
        </div>
    </div>
@endsection
@push('js-scripts')
<script>
    formatSSN(document.getElementById('ssn_passport_number_confirmation'));
    formatSSN(document.getElementById('ssn_passport_number'));

    function formatSSN(input) {
        let value = input.value.replace(/\D/g, ''); // Remove non-numeric characters
        if (value.length > 3 && value.length <= 5) {
            input.value = value.replace(/(\d{3})(\d+)/, '$1-$2');
        } else if (value.length > 5) {
            input.value = value.replace(/(\d{3})(\d{2})(\d+)/, '$1-$2-$3');
        } else {
            input.value = value;
        }
    }

    // Change border color for text inputs when filled
    document.querySelectorAll('.form-control').forEach(input => {
        input.addEventListener('input', function () {
            this.style.borderColor = this.value ? '#0076D6' : ''; // Set or reset border color
        });
    });

    // Change border color for Select2 elements when an option is selected
    $('.form-select').on('change', function () {
        let hasValue = !!$(this).val();
        let select2Element = $(this).next('.select2-container').find('.select2-selection');
        select2Element.css('border-color', hasValue ? '#0076D6' : ''); // Set or reset border color
    });
</script>
@endpush