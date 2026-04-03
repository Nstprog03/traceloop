@extends('layouts.app')
@section('title')
    CAPA Index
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
            <h1>CAPA Index</h1>
            
        </div>
        <div class="card">
            <div class="card-body">
                <livewire:deviation-description-table/>
            </div>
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