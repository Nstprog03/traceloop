
@extends('layouts.app')
@section('title')
    {{__('messages.equipments')}}
@endsection
@section('content')
    
    <div class="container-fluid">
        @include('flash::message')
        <div class="d-flex flex-column">
            <!-- <h1>CJ</h1> -->
            <h1>SFTP Error</h1>
            <p>An error occurred while retrieving data from SFTP: {{ $error }}</p>
        </div>

    </div>

@endsection