@extends('layouts.app')
@section('title')
    {{__('messages.manifest.view_manifest_details')}}
@endsection
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>View Manifest details</h1>
        </div>
        @include('flash::message')
        <div class="d-flex flex-column">
            <livewire:manifest-details-table :manifest-id="$id" />
        </div>
    </div>
@endsection
@push('js-scripts')
    <script>
        
        $(document).ready(function(){
            $(".default").datetimepicker({
                format: 'dd/mm/yyyy'
            });
        });

    </script>
@endpush