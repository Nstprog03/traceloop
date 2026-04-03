@extends('layouts.app')
@section('title')
    Issue Management Tab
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
            <h1>Issue Management Tab</h1>
            <a class="btn btn-primary float-end"
               href="{{ route('setting.addcollectionissue') }}">Add Issue Collection Exception
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <table id="issuetypesTable" class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Issue Collection Exception Name</th>
                            <!-- <th>Task Name</th>
                            <th>Role to assign</th> -->
                            <th>1st Deviation</th>
                            <!--<th>2nd Deviation</th>-->
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php 
                            $srno = 1;
                        @endphp 
                        @foreach($collectionissues as $collectionissue)
                            <tr>
                                <td>
                                    {{$srno++}}
                                </td>
                                <td>{{ $collectionissue->issue_collection_exception_name }}</td>
                                <!-- <td>{{ $collectionissue->issue_collection_exception_name }}</td>
                                <td>{{ $collectionissue->issue_collection_exception_name }}</td> -->
                                <td>{{ $collectionissue->first_deviation }}</td>
                                <!--<td>{{ $collectionissue->second_deviation }}</td>-->
                                <td>
                                    <a href="{{ route('setting.editcollectionissue', ['id' => $collectionissue->id]) }}" class="">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <a href="{{ route('setting.viewcollectionissue', ['id' => $collectionissue->id]) }}" class="">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    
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