@extends('layouts.app')
@section('title')
    Form Submissions
@endsection
@section('content')
    <div class="container-fluid">
        @include('flash::message')
        <div class="d-flex flex-column">
            <livewire:form-submissions-table/>
        </div>
    </div>
@endsection
@push('js-scripts')
<script>
    $('.btn.btn-flex.btn-light-primary.fw-bolder').click(function(){
        $(this).parent().parent().find('ul.dropdown-menu').fadeToggle();
    });
</script>
@endpush