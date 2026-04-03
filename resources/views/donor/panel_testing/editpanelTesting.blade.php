@extends('layouts.app')
@section('title')
    Edit Panel Testing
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
            <h1>Edit Panel Testing</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('donor.panelTestinglist') }}">{{ __('messages.common.back') }}
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <form  method="post" action="{{ route('donor.updatepanelTesting') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="panel_name" class="form-label">Panel Testing Name:</label>
                        <input type="text" class="form-control" id="panel_name" name="panel_name" value="{{$panelTestingData->panel_name}}" placeholder="Enter panel name here">
                    </div>
                    <div class="row">
                        <!-- Column for Test Names -->
                        <div class="col-md-6">
                            @for($i = 1; $i <= 10; $i++)
                                <div class="mb-3">
                                    <label for="test_name_{{ $i }}" class="form-label">Test Name {{ $i }}:</label>
                                    <input type="text" class="form-control" id="test_name_{{ $i }}" name="test_name_{{ $i }}" value="{{ $panelTestingData->{'test_name_' . $i} }}" placeholder="Enter test name here">
                                </div>
                            @endfor
                        </div>

                        <!-- Column for Test Abbreviations -->
                        <div class="col-md-6">
                            @for($i = 1; $i <= 10; $i++)
                                <div class="mb-3">
                                    <label for="test_abbreviation_{{ $i }}" class="form-label">Test Abbreviation {{ $i }}:</label>
                                    <input type="text" class="form-control" id="test_abbreviation_{{ $i }}" name="test_abbreviation_{{ $i }}" value="{{ $panelTestingData->{'test_abbreviation_' . $i} }}" placeholder="Enter test abbreviation here">
                                </div>
                            @endfor
                        </div>
                    </div>
                    <input type="hidden" name="id" value="{{ $panelTestingData->id }}">
                    <!-- Add other form elements or buttons as needed -->
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>

            </div>
        </div>
    </div>
@endsection