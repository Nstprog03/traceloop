@extends('layouts.app')
@section('title')
    Test Parameters List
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
            <h1>Test Parameters List</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('setting.addbody_parameters') }}">Add Test Parameters
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <table id="collectioneventTable" class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th style="min-width: 228px;">Test Parameter Name</th>
                            <th style="min-width: 228px;">Min Value</th>
                            <th style="min-width: 228px;">Max Value</th>
                            <th>Expiry Day</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php 
                            $srno = 1;
                        @endphp 
                        @foreach($body_parameters_lists as $body_parameters_list)
                            <tr>
                                <td>
                                    {{$srno++}}
                                </td>
                                <td>{{ $body_parameters_list->parameter_name }}</td>
                                <td>{{ $body_parameters_list->min_value }}</td>
                                <td>{{ $body_parameters_list->max_value }}</td>
                                <td>{{ $body_parameters_list->expiry_day_duration }} Days</td>
                                <td>
                                    <a href="{{ route('setting.editbody_parameters', ['id' => $body_parameters_list->id]) }}" class="">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <form action="{{ route('setting.deletebody_parameters') }}" method="post" class="delete-form" style="display: inline;">
                                        @csrf
                                        @method('delete')
                                        <input type="hidden" name="id" value="{{ $body_parameters_list->id }}">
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