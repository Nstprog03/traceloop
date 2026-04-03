@extends('layouts.app')
@section('title')
    {{__('messages.donors')}}
@endsection
@section('content')
    <div class="container-fluid bg-white">
        <div class="d-flex flex-column">
            <livewire:donor-list/>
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