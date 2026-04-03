@extends('layouts.app')
@section('title')
    Panel Testing List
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
            <h1>Panel Testing</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('donor.addpanelTesting') }}">Add Panel Testing
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <table id="issuetypesTable" class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Panel Testing Name</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php 
                            $srno = 1;
                        @endphp 
                        @foreach($panelTestingdata as $panelTesting)
                            <tr>
                                <td>
                                    {{$srno++}}
                                </td>
                                <td>{{ $panelTesting->panel_name }}</td>
                                <td>
                                    <a href="{{ route('donor.editpanelTesting', ['id' => $panelTesting->id]) }}" class="">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <form action="{{ route('donor.deletepanelTesting') }}" method="post" class="delete-form" style="display: inline;">
                                        @csrf
                                        @method('delete')
                                        <input type="hidden" name="id" value="{{ $panelTesting->id }}">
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