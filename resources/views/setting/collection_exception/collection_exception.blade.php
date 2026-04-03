@extends('layouts.app')
@section('title')
    Collection Exception List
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
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>Created Collection Exceptions</h1>
            <a class="btn btn-primary float-end"
               href="{{ route('setting.addcollectionexception') }}">Add Collection Exception
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <table id="issuetypesTable" class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Collection Exception Name</th>
                            <th>Form Name</th>
                            <th>Rule</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php 
                            $srno = 1;
                        @endphp 
                        @foreach($collectionExceptions as $collectionException)
                            <tr>
                                <td>
                                    {{$srno++}}
                                </td>
                                <td>{{ $collectionException->collection_exception_name }}</td>
                                <td>{{ $collectionException->form_names }}</td>
                                <td>{{ $collectionException->collection_exception_rule }}</td>
                                <td>
                                    <a href="{{ route('setting.editcollectionexception', ['id' => $collectionException->id]) }}" class="">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <form action="{{ route('setting.deletecollectionexception') }}" method="post" class="delete-form" style="display: inline;">
                                        @csrf
                                        @method('delete')
                                        <input type="hidden" name="id" value="{{ $collectionException->id }}">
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