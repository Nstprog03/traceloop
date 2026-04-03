@extends('layouts.app')
@section('title')
    Add Patient Note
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
            <h1>Add Patient Note</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('patientnotes.index') }}">{{ __('messages.common.back') }}
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <form  method="post" action="{{ route('patientnote.store') }}">
                @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Note:</label>
                        <input type="text" class="form-control" id="note" name="note" placeholder="Enter note here">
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
        $('#forms').select2();
    });
</script>
@endpush