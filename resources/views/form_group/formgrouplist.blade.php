@extends('layouts.app')
@section('title')
    Form Group List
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
            <h1>Form Group</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('setting.addformgroup') }}">Add Form Group
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <table id="formGroupTable" class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Form Group</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php 
                            $srno = 1;
                        @endphp 
                        @foreach($formgroups as $formgroup)
                            <tr>
                                <td>
                                    {{$srno++}}
                                </td>
                                <td>{{ $formgroup->form_group_name }}</td>
                                <td>
                                    <a href="{{ route('setting.editformgroup', ['id' => $formgroup->id]) }}" class="">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <form action="{{ route('setting.deleteformgroup') }}" method="post" class="delete-form" style="display: inline;">
                                        @csrf
                                        @method('delete')
                                        <input type="hidden" name="id" value="{{ $formgroup->id }}">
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
            $('#formGroupTable').DataTable();
        });
    </script>
@endpush