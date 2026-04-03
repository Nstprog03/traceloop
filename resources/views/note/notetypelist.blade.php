@extends('layouts.app')
@section('title')
    Note Type List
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
            <h1>Notes Type</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('note.addnotetype') }}">Add Note Type
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <table id="notetypesTable" class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Note Type</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php 
                            $srno = 1;
                        @endphp 
                        @foreach($notetypes as $notetype)
                            <tr>
                                <td>
                                    {{$srno++}}
                                </td>
                                <td>{{ $notetype->name }}</td>
                                <td>
                                    <!-- <a href="{{ route('note.editnotetype', ['id' => $notetype->id]) }}" class="edit-note">
                                        <i class="fa fa-edit text-primary"></i>
                                    </a>
                                     <form action="{{ route('note.deletenotetype') }}" method="post" class="delete-form">
                                        @csrf
                                        @method('delete')
                                        <input type="hidden" name="id" value="{{ $notetype->id }}">
                                        <button type="submit" class="btn btn-link text-danger">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form> -->
                                    <a href="{{ route('note.editnotetype', ['id' => $notetype->id]) }}" class="">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <form action="{{ route('note.deletenotetype') }}" method="post" class="delete-form" style="display: inline;">
                                        @csrf
                                        @method('delete')
                                        <input type="hidden" name="id" value="{{ $notetype->id }}">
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
            $('#notetypesTable').DataTable();
        });
    </script>
@endpush