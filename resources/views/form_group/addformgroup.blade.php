@extends('layouts.app')
@section('title')
    Add Form Group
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
            <h1>Add Form Group</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('setting.formgrouplist') }}">{{ __('messages.common.back') }}
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <form  method="post" action="{{ route('setting.storeformgroup') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="form_group_name" class="form-label">Form Group Name:</label>
                        <input type="text" class="form-control" id="form_group_name" name="form_group_name" placeholder="Enter Form Group name here">
                    </div>

                    <!-- <div class="mb-3">
                        <label>Select Forms:</label><br>
                        <div class="row">
                            @foreach($forms as $form)
                                <div class="col-md-6 col-lg-4">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="form_{{ $form->id }}" name="forms[]" value="{{ $form->id }}">
                                        <label class="form-check-label" for="form_{{ $form->id }}">{{ $form->form_name }}</label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div> -->
                    <div class="mb-3">
                        <label>Select Forms:</label><br>
                        <div class="row">
                            @foreach($forms as $form)
                                <div class="col-md-6 col-lg-4">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="form_{{ $form->id }}" name="forms[{{ $form->id }}][id]" value="{{ $form->id }}">
                                        <label class="form-check-label" for="form_{{ $form->id }}">{{ $form->form_name }}</label>
                                        
                                        <!-- Add an input field for the order -->
                                        <input type="text" class="form-control" name="forms[{{ $form->id }}][order]" placeholder="Order">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Add other form elements or buttons as needed -->
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>

            </div>
        </div>
    </div>
@endsection