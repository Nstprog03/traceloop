@extends('layouts.app')
@section('title')
    Staff Moods
@endsection
@section('content')
<?php $moods = Config::get('constants.moods');
        $style = '';
        if(isset($mood)){
            $style = 'background-color:'.$moods[$mood].' !important;height: 6px;';
        }
    ?>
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
            <h1>Staff Moods</h1>
            <!-- <a class="btn btn-outline-primary float-end"
               href="{{ route('users.adduser') }}">Add User
           </a> -->
        </div>
        <div class="mood-color " style="{{$style}}">
        </div>
        <div class="card">
            <div class="card-body">
                <livewire:staff-moods-table/>
            </div>
        </div>
    </div>

@endsection