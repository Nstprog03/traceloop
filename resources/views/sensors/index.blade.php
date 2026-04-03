@extends('layouts.app')
@section('title')
    {{__('Sensor Setting')}}
@endsection
@section('content')
<div class="container">
    <h1>Sensor Simulation Settings</h1>
    
    @foreach($sensors as $slug => $settings)
    <div class="card mb-4">
        <div class="card-header">
            <h1>{{ Str::title(str_replace('_', ' ', $slug)) }}</h1>
        </div>
        <div class="card-body">
            <form action="{{ route('sensor-settings.update', $slug) }}" method="POST">
                @csrf @method('PUT')
                
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Minimum Value</label>
                            <input type="number" step="0.01" name="min" 
                                   class="form-control" 
                                   value="{{ $settings->config['min'] ?? '' }}" required>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Maximum Value</label>
                            <input type="number" step="0.01" name="max" 
                                   class="form-control" 
                                   value="{{ $settings->config['max'] ?? '' }}" required>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Deviation Magnitude</label>
                            <input type="number" step="0.01" name="deviMag" 
                                   class="form-control" 
                                   value="{{ $settings->config['deviMag'] ?? '' }}" required>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Step Percentage</label>
                            <input type="number" step="0.001" name="stepPct" 
                                   class="form-control" 
                                   value="{{ $settings->config['stepPct'] ?? '' }}" required>
                        </div>
                    </div>
                </div>
                <br>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endsection
@push('js-scripts')
    <script>
    </script>
@endpush