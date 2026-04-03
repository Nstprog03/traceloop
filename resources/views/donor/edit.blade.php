@extends('layouts.app')
@section('title')
    {{__('messages.donor.edit_donor')}}
@endsection
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>@yield('title')</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('donor.index') }}">{{ __('messages.common.back') }}</a>
        </div>

        <div class="col-12">
            @include('layouts.errors')
        </div>
        <div class="card">
            <div class="card-body">
                {{ Form::open(['route' => ['donor.update', $donor->id], 'method' => 'put','files' => 'true','id' => 'editStaffForm']) }}
                @csrf
                {{ Form::hidden('is_edit', true,['id' => 'donorIsEdit']) }}
                    @include('donor.fields')
                {{ Form::close() }}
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

$('#editStaffForm').submit(function(){
    var old_address1 = '{{$donor->address1}}';
    var old_street_no = '{{$donor->street_no}}';
    var old_street_name = '{{$donor->street_name}}';
    var old_city = '{{$donor->city}}';
    var old_state = '{{$donor->state}}';
    var old_country = '{{$donor->country}}';
    var old_zip = '{{$donor->zip}}';

    var formData = [];

    formData.push({ name: "address1", value: old_address1});
    formData.push({ name: "street_no", value: old_street_no});
    formData.push({ name: "street_name", value: old_street_name});
    formData.push({ name: "city", value: old_city});
    formData.push({ name: "state", value: old_state});
    formData.push({ name: "country", value: old_country});
    formData.push({ name: "zip", value: old_zip});
    
    var newData = [];

    newData.push({ name: "address1", value: $('#address1').val()});
    newData.push({ name: "street_no", value: $('#street_no').val()});
    newData.push({ name: "street_name", value: $('#street_name').val()});
    newData.push({ name: "city", value: $('#city').val()});
    newData.push({ name: "state", value: $('#state').val()});
    newData.push({ name: "country", value: $('#country').val()});
    newData.push({ name: "zip", value: $('#zip').val()});

    addLogs(formData, newData, 'Update Address');
});

function addLogs(formData, newData, action_type){
    $.ajax({
        type: 'POST',
        url: '{{ route('donor.addProfileLogs') }}',
        data: {
            _token: '{{ csrf_token() }}',
            formData,
            newData,
            donor_id: '{{$donor->id}}',
            action_type : action_type
        },
        success: function(response) {
            console.log(response);
        }
    });
}
</script>
@endpush