@extends('layouts.app')
@section('title')
    {{__('messages.equipments')}}
@endsection
@section('content')
    
    <div class="container-fluid">
        <h1>File Content</h1>
        <pre>{{ $fileContent }}</pre>
    </div>

@endsection
