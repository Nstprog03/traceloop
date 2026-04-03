@extends('layouts.app')
@section('title')
    Collection issue List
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
            <h1>Collection Issue List</h1>
            <!-- <h1>Collection Exception Event</h1> -->

        </div>
        <div class="card">
            <div class="card-body">
                <div class="table-responsive" style="box-shadow: none !important;">
                <table id="notetypesTable" class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Visit Id</th>
                            <th>Collection Event</th>
                            <!-- <th>Super Soft Collection Event</th> -->
                            <th>Collection Issue</th>
                            <th>Forms</th>
                            <th>Creation Date</th>
                            <th>Created By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $srno = 1;
                        @endphp
                        @foreach($collectionexceptionevents as $collectionexceptionevent)
                            @if(!empty($collectionexceptionevent->CollectionIssueNames) && !empty($collectionexceptionevent->formNames))
                            <tr>
                                <td>
                                    {{$srno++}}
                                </td>
                                <td>{{ $collectionexceptionevent->visitId }}</td>
                                <td>{{ $collectionexceptionevent->collectioneventsName }}</td>
                                <!-- <td>{{ $collectionexceptionevent->collectionexceptionsName }}</td> -->
                                <!-- <td>{{ $collectionexceptionevent->formName }}</td> -->
                                <td>{{ $collectionexceptionevent->CollectionIssueNames }}</td>
                                <td>
                                    {{--Do no remove because if issue is generate collectionIssueNames is definitely not empty--}}
                                    {{ !empty($collectionexceptionevent->CollectionIssueNames) ? $collectionexceptionevent->formNames : '' }}
                                </td>
                                <td>{{ \Carbon\Carbon::parse($collectionexceptionevent->created_at)->format('m/d/Y H:i') }}</td>
                                <td>{{ $collectionexceptionevent->first_name }} {{ $collectionexceptionevent->last_name }}</td>
                                <td>
                                    <a href="{{ route('visitorcollectionissuetask', ['id' => $collectionexceptionevent->id]) }}" class="">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <a href="{{ route('collectionexceptionissuedetails', ['id' => $collectionexceptionevent->id]) }}" class="">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
            </div>
        </div>
    </div>

@endsection
@push('js-scripts')
    <script>
        $('#notetypesTable').DataTable({
            "order": [[5, "desc"]],
            "searching": true,
            "columnDefs": [
                { "orderable": false, "targets": -1 }
            ]
        });
    </script>
@endpush