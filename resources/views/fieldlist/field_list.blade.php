@extends('layouts.app')
@section('title')
    Field List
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
            <h1>Field List</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('setting.addfieldlist') }}">Add Field List
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <table id="issuetypesTable" class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php 
                            $srno = 1;
                        @endphp 
                        @foreach($fieldsLists as $fieldsList)
                            <tr>
                                <td>
                                    {{$srno++}}
                                </td>
                                <td>{{ $fieldsList->name }}</td>
                                <td>{{ $fieldsList->type }}</td>
                                <td>
                                    <a href="{{ route('setting.editfieldlist', ['id' => $fieldsList->id]) }}" class="">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <form action="{{ route('setting.deletefieldlist') }}" method="post" class="delete-form" style="display: inline;">
                                        @csrf
                                        @method('delete')
                                        <input type="hidden" name="id" value="{{ $fieldsList->id }}">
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
            $('#issuetypesTable').DataTable();
        });
    </script>
@endpush