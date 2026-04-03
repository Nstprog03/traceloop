@extends('layouts.app')
@section('title')
    Screening Times
@endsection
@section('content')
    <div class="container-fluid">
        <div class="d-flex flex-column">
            <livewire:donor-times-show/>
        </div>
    </div>
@endsection