@extends('layouts.app')
@section('title')
    All Issues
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
            <h1>All Issues</h1>
            <!-- <a class="btn btn-outline-primary float-end"
               href="{{ route('issue.issuetype') }}">{{ __('messages.common.back') }}
           </a> -->
        </div>
        <div class="card">
            <div class="card-body">
                <table id="issuetypesTable" class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Issue Type</th>
                            <th>Status</th>
                            <!-- <th>Actions</th> -->
                        </tr>
                    </thead>
                    <tbody>
                        @php 
                            $srno = 1;
                        @endphp 
                        @foreach($issues as $issue)
                            <tr>
                                <td>
                                    {{$srno++}}
                                </td>
                                <td>
                                    @if($issue->type == 1)
                                        Activities Issue
                                    @elseif($issue->type == 2)
                                        Screening Issue
                                    @elseif($issue->type == 3)
                                        Donor Issue
                                    @else
                                        --
                                    @endif
                                </td>
                                <td>
                                    @if($issue->status == 1)
                                        Open
                                    @elseif($issue->status == 2)
                                        Close
                                    @elseif($issue->status == 3)
                                        Cancelled
                                    @else
                                        --
                                    @endif
                                </td>
                                <!-- <td>
                                    <a href="{{ route('issue.editissuetype', ['id' => $issue->id]) }}" class="">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <form action="{{ route('issue.deleteissuetype') }}" method="post" class="delete-form" style="display: inline;">
                                        @csrf
                                        @method('delete')
                                        <input type="hidden" name="id" value="{{ $issue->id }}">
                                        <button type="submit" class="btn btn-link text-danger">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </td> -->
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