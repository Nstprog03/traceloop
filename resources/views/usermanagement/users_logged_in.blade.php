@extends('layouts.app')
@section('title')
    Logged in users info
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
            <h1>Logged in users</h1>
            <!-- <a class="btn btn-outline-primary float-end"
               href="{{ route('users.adduser') }}">Add User
           </a> -->
        </div>
        <div class="card">
            <div class="card-body">
                <livewire:logged-in-users-info-table/>
            </div>
        </div>
    </div>

@endsection