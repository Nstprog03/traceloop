@extends('layouts.app')
@section('title')
    Street List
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
            <h1>Street</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('street.addstreet') }}">Add Street
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <table id="issuetypesTable" class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Street No</th>
                            <th>Street Name</th>
                            <!-- <th>Zip Code</th> -->
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php 
                            $srno = 1;
                        @endphp 
                        @foreach($streets as $street)
                            <tr>
                                <td>
                                    {{$srno++}}
                                </td>
                                <td>{{ $street->street_no }}</td>
                                <td>{{ $street->street_name }}</td>
                                <!-- <td>{{ $street->street_zipcode }}</td> -->
                                <td>
                                    
                                    <form action="{{ route('street.deletestreet') }}" method="post" class="delete-form" style="display: inline;">
                                        @csrf
                                        @method('delete')
                                        <input type="hidden" name="id" value="{{ $street->id }}">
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