@extends('layouts.app')
@section('title')
Add Equipment Type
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
            <h1>Add Equipment Type</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('equipmentType') }}">{{ __('messages.common.back') }}
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <form method="post" action="{{ route('equipmentType.store') }}">
                    @csrf
                    <input type="hidden" name="is_active" value="1" />
                    
                    <div class="row">
                        <div class="mb-3 col-md-3">
                            <label for="name" class="form-label required">Name:</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Name">
                        </div>

                        <?php /* <div class="mb-3 col-md-3">
                            <label for="schedule_activities_ids" class="form-label">Scheduled Activities:</label>
                            <select data-control="select2" class="form-select" id="schedule_activities_ids" name="schedule_activities_ids[]" multiple>
                                @foreach($activities as $data)
                                    <option value="{{ $data->id }}">{{ $data->activity_name }}</option>
                                @endforeach
                            </select>
                        </div> */ ?>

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