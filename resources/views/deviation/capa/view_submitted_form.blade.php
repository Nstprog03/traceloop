@extends('layouts.app')
@section('title')
    Submitted Capa
@endsection
@push('css-style')
<style>
    .signature-pad{
        background-color:#fff;
        border:1px solid #000;
    }
    .response-container {
        width: 100%;
        margin: 20px auto;
        padding: 20px;
        border: 1px solid #ddd;
        border-radius: 8px;
        background-color: #f9f9f9;
    }
    .response-container p, .response-container ul {
        margin-bottom: 15px;
    }
    .response-container ul {
        list-style-type: disc;
        padding-left: 20px;
    }
</style>
@endpush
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
        
        <div class="card">
            <div class="card-body">
                <div class="text-end">
                    <a href="{{route('editDeviations', $checkformExist->id)}}" class="btn btn-primary btn-sm">Check deviation</a>
                </div>
                <div class="container mt-5 response-container">
                @if(empty($checkformExist->second_response))
                    {!!$checkformExist->chatgpt_response!!}
                @else
                    {!!$checkformExist->second_response!!}
                @endif
                </div>
            </div>
        </div>
    </div>
@endsection
@push('js-scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Get all input elements in the form (excluding hidden inputs)
        var formElements = document.querySelectorAll('.response-container input:not([type="hidden"])');
        
        formElements.forEach(function(input, index) {
            // Set a dynamic name for each input based on its index or other criteria
            input.name = 'dynamic_name_' + index;  // Example: dynamic_name_0, dynamic_name_1, etc.
        });
    });
</script>
<script>
    var capaForms = @json($capaForms);
</script>
<script>
// Loop through each field in the CAPA data
setTimeout(function(){
    if ($('.response-container .signature-pad').length !== 0) {
        var signaturePad = $('.response-container .signature-pad').get(0); // Get the DOM element
        $(signaturePad).css('display', 'none');

        // Clear the signature pad (if needed)
        signaturePad.innerHTML = '';

        var signatureImg = document.createElement('img');
        signatureImg.src = capaForms['signature'];
        signatureImg.alt = "Signature";
        signatureImg.setAttribute('disabled', 'disabled');

        signaturePad.insertAdjacentElement('afterend', signatureImg);
    }

    for (var [fieldName, fieldValue] of Object.entries(capaForms)) {
        // Find the field by name
        var field = document.querySelector(`[name="${fieldName}"]`);

        // Check if the field exists
        if (field) {
            var fieldType = field.type;

            // Handle different field types
            if (fieldType === 'text' || fieldType === 'textarea' || fieldType === 'date') {
                field.value = fieldValue; // Set value for input, textarea, or date
                field.setAttribute('disabled', 'disabled');
            } else if (fieldType === 'radio' || fieldType === 'checkbox') {
                // Check the radio/checkbox if the value matches
                if (field.value === fieldValue) {
                    field.checked = true;
                    field.setAttribute('disabled', 'disabled');
                }
            }
        }
    }
},1000);
</script>
@endpush