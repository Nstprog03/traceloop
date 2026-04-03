@extends('layouts.app')
@section('title')
    Pdf Convert
@endsection
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>Pdf Convert</h1>
            <a class="btn btn-outline-primary float-end"
               href="#">{{ __('messages.common.back') }}</a>
        </div>

        <div class="col-12">
            @include('layouts.errors')
        </div>
        <div class="card">
            <div class="card-body">
                {{ Form::open(['route' => ['convertPDF'], 'method' => 'POST', 'files' => true, 'id' => 'pdfConvertForm', 'enctype' => 'multipart/form-data']) }}
                @csrf
                <div class="row">
                    <div class="col-lg-6">
                            <div class="mb-5">
                                {{ Form::label('PDF upload', 'PDF upload:', ['class' => 'form-label required']) }}
                                <!-- {{ Form::file('files[]',['id' => 'pdfupload',  'class' => 'form-control', 'required', 'multiple']) }} -->
                                {{ Form::file('files',['id' => 'pdfupload',  'class' => 'form-control', 'required']) }}
                                <span class="invalid-feedback d-block" role="alert"> <strong> Please upload the PDF with texts only. </strong> </span>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex">
                        {{ Form::submit('Pdf Upload',['class' => 'btn btn-primary me-2']) }}
                            <a href="{{ route('convertPDF') }}" type="reset"  class="btn btn-secondary">{{__('messages.common.discard')}}</a>
                        </div>
                    </div>
                </div>
                {{ Form::close() }}
            </div>
        </div>
    </div>
@endsection

@push('js-scripts')
    <script>
    </script>
@endpush
