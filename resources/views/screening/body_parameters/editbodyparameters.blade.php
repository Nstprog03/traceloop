@extends('layouts.app')
@section('title')
    Edit Body Parameters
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
            <h1>Edit Body Parameters</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('screening.bodyparameters') }}">{{ __('messages.common.back') }}
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <form method="post" action="{{ route('screening.updatebodyparameters') }}">
                    @csrf
                    <input type="hidden" name="id" value="{{ $bodyparameters->id }}">  
                    <div class="mb-3">
                        <label for="temperature_min" class="form-label">Temperature Min:</label>
                        <input type="text" class="form-control" id="temperature_min" name="temperature_min" value="{{ $bodyparameters->temperature_min }}">
                    </div>

                    <div class="mb-3">
                        <label for="temperature_max" class="form-label">Temperature Max:</label>
                        <input type="text" class="form-control" id="temperature_max" name="temperature_max" value="{{ $bodyparameters->temperature_max }}">
                    </div>

                    <div class="mb-3">
                        <label for="systolic_min" class="form-label">Systolic Min:</label>
                        <input type="text" class="form-control" id="systolic_min" name="systolic_min" value="{{ $bodyparameters->systolic_min }}">
                    </div>

                    <div class="mb-3">
                        <label for="systolic_max" class="form-label">Systolic Max:</label>
                        <input type="text" class="form-control" id="systolic_max" name="systolic_max" value="{{ $bodyparameters->systolic_max }}">
                    </div>

                    <div class="mb-3">
                        <label for="diastolic_min" class="form-label">Diastolic Min:</label>
                        <input type="text" class="form-control" id="diastolic_min" name="diastolic_min" value="{{ $bodyparameters->diastolic_min }}">
                    </div>

                    <div class="mb-3">
                        <label for="diastolic_max" class="form-label">Diastolic Max:</label>
                        <input type="text" class="form-control" id="diastolic_max" name="diastolic_max" value="{{ $bodyparameters->diastolic_max }}">
                    </div>

                    <div class="mb-3">
                        <label for="pulse_min" class="form-label">Pulse Min:</label>
                        <input type="text" class="form-control" id="pulse_min" name="pulse_min" value="{{ $bodyparameters->pulse_min }}">
                    </div>

                    <div class="mb-3">
                        <label for="pulse_max" class="form-label">Pulse Max:</label>
                        <input type="text" class="form-control" id="pulse_max" name="pulse_max" value="{{ $bodyparameters->pulse_max }}">
                    </div>

                    <div class="mb-3">
                        <label for="man_hematocrit_min" class="form-label">Man Hematocrit Min:</label>
                        <input type="text" class="form-control" id="man_hematocrit_min" name="man_hematocrit_min" value="{{ $bodyparameters->man_hematocrit_min }}">
                    </div>

                    <div class="mb-3">
                        <label for="man_hematocrit_max" class="form-label">Man Hematocrit Max:</label>
                        <input type="text" class="form-control" id="man_hematocrit_max" name="man_hematocrit_max" value="{{ $bodyparameters->man_hematocrit_max }}">
                    </div>

                    <div class="mb-3">
                        <label for="woman_hematocrit_min" class="form-label">Woman Hematocrit Min:</label>
                        <input type="text" class="form-control" id="woman_hematocrit_min" name="woman_hematocrit_min" value="{{ $bodyparameters->woman_hematocrit_min }}">
                    </div>

                    <div class="mb-3">
                        <label for="woman_hematocrit_max" class="form-label">Woman Hematocrit Max:</label>
                        <input type="text" class="form-control" id="woman_hematocrit_max" name="woman_hematocrit_max" value="{{ $bodyparameters->woman_hematocrit_max }}">
                    </div>

                    <div class="mb-3">
                        <label for="total_protein_min" class="form-label">Total Protein Min:</label>
                        <input type="text" class="form-control" id="total_protein_min" name="total_protein_min" value="{{ $bodyparameters->total_protein_min }}">
                    </div>

                    <div class="mb-3">
                        <label for="total_protein_max" class="form-label">Total Protein Max:</label>
                        <input type="text" class="form-control" id="total_protein_max" name="total_protein_max" value="{{ $bodyparameters->total_protein_max }}">
                    </div>

                    <div class="mb-3">
                        <label for="weight_min" class="form-label">Weight Min:</label>
                        <input type="text" class="form-control" id="weight_min" name="weight_min" value="{{ $bodyparameters->weight_min }}">
                    </div>

                    <div class="mb-3">
                        <label for="weight_max" class="form-label">Weight Max:</label>
                        <input type="text" class="form-control" id="weight_max" name="weight_max" value="{{ $bodyparameters->weight_max }}">
                    </div>

                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>

    </div>
@endsection
@push('js-scripts')
<script>
    $(document).ready(function() {
        $('.select2').select2();
    });
</script>
@endpush