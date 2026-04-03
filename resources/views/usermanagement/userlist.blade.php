@extends('layouts.app')
@section('title')
    User List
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
            <h1>User List</h1>
            <!-- <a class="btn btn-outline-primary float-end"
               href="{{ route('users.adduser') }}">Add User
           </a> -->
        </div>
        <div class="card">
            <div class="card-body">
                <table id="issuetypesTable" class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User Name</th>
                            <th>Role</th>
                            <th>Login As</th>  
                            @if(Auth::user()->id == 9)
                                <th>Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @php 
                            $srno = 1;
                        @endphp 
                        @foreach($users as $user)
                            <tr>
                                <td>
                                    {{$srno++}}
                                </td>
                                <td>{{ $user->first_name }} {{ $user->last_name }}</td>
                                <td>{{ $user->display_name}}</td>
                                <td>
                                    @if(Auth::user()->id == 9 || Auth::user()->id == 6 && $user->id != 9)
                                        <a href="{{ route('users.loginAs', ['user' => $user->id]) }}">
                                            <i class="fa fa-user" title="Login As"></i>
                                        </a>
                                    @else
                                        --
                                    @endif
                                </td>
                                @if(Auth::user()->id == 9)
                                    <td>
                                        <a href="{{ route('users.edituser', ['id' => $user->id]) }}" class="">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <!-- <form action="{{ route('users.deleteuser') }}" method="post" class="delete-form" style="display: inline;">
                                            @csrf
                                            @method('delete')
                                            <input type="hidden" name="id" value="{{ $user->id }}">
                                            <button type="submit" class="btn btn-link text-danger">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form> -->
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>

@endsection
@push('js-scripts')
    <script>
        $(document).ready(function () {
            $('#issuetypesTable').DataTable();
        });
    </script>
@endpush