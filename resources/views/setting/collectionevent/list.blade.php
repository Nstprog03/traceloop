@extends('layouts.app')
@section('title')
    Collection event List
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
            <h1>Collection event list</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('setting.addcollectionevent') }}">Add Collection event
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <table id="collectioneventTable" class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th style="min-width: 228px;">Collection Event Name</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php 
                            $srno = 1;
                        @endphp 
                        @foreach($collectionevents as $collectionevent)
                            <tr>
                                <td>
                                    {{$srno++}}
                                </td>
                                <td>{{ $collectionevent->name }}</td>
                                <td>
                                    <a href="{{ route('setting.editcollectionevent', ['id' => $collectionevent->id]) }}" class="">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <form action="{{ route('setting.deletecollectionevent') }}" method="post" class="delete-form" style="display: inline;">
                                        @csrf
                                        @method('delete')
                                        <input type="hidden" name="id" value="{{ $collectionevent->id }}">
                                        <button type="submit" class="btn btn-link text-danger">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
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
            $('#collectioneventTable').DataTable();
        });
    </script>
@endpush