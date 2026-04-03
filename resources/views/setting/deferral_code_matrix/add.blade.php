@extends('layouts.app')
@section('title')
Add Deferral Code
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
            <h1>Add Deferral Code</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('setting.deferral_code_matrix') }}">{{ __('messages.common.back') }}
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <form method="post" action="{{ route('setting.deferral_code_matrix.store') }}">
                @csrf
                    <input type="hidden" name="is_active" value="1" />
                    
                    <div class="row">
                        <div class="mb-3 col-md-3">
                            <label for="deferral_code_name" class="form-label required">Deferral Code Name:</label>
                            <input type="text" class="form-control" id="deferral_code_name" name="deferral_code_name" placeholder="Deferral Code Name">
                        </div>

                        <div class="mb-3 col-md-3">
                            <label for="deferral_type" class="form-label required">Deferral Type:</label>
                            <select class="form-select" id="deferral_type" name="deferral_type">
                                <option value="Temporary" selected>Temporary</option>
                                <option value="Permanent">Permanent</option>
                            </select>
                        </div>

                        <div class="mb-3 col-md-3">
                            <label for="temporary_deferral_days" class="form-label">No of days temporary deffral:</label>
                            <input type="text" class="form-control" id="temporary_deferral_days" name="temporary_deferral_days">
                        </div>

                        <div class="mb-3 col-md-3">
                            <label for="lookback_period_in_days" class="form-label required">Lookback Period In #days:</label>
                            <input type="numeric" class="form-control" id="lookback_period_in_days" name="lookback_period_in_days" placeholder="Lookback Period In #days">
                        </div>

                        <div class="mb-3 col-md-3">
                            <label for="hazardous" class="form-label required">Hazardous:</label>
                            <select class="form-select" id="hazardous" name="hazardous">
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>

                        <div class="mb-3 col-md-3">
                            <label for="sex_partner" class="form-label required">Sex Partner:</label>
                            <select class="form-select" id="sex_partner" name="sex_partner">
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                        </div>

                        <div class="mb-3 col-md-3">
                            <label for="cohabitants" class="form-label required">Cohabitants: </label>
                            <select class="form-select" id="cohabitants" name="cohabitants">
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                        </div>
                        
                        <div>
                            <input class="btn btn-primary me-2" type="submit" value="Save">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@push('js-scripts')
<script>
</script>
@endpush