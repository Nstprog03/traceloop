@extends('layouts.app')
@section('title')
    Sample Submission Format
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
            <h1>Sample Submission Format</h1>
        </div>
        <div class="card">
            <div class="card-body">
                <form method="post" action="{{ route('equipment.updatesamplesubmissionformate') }}">
                    @csrf
                    <button type="submit" class="btn btn-primary">Upload</button>
                </form>
                <br><br>
                <a class="btn btn-primary"
                   href="{{ route('equipment.sftp') }}">List of files
               </a>
            </div>
        </div>
    </div>
@endsection
@push('js-scripts')
@endpush
