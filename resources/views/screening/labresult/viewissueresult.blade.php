@extends('layouts.app')
@section('title')
    View Result
@endsection
@push('css-style')
<style>
    table, td, th {
        border: 1px solid gainsboro;
        padding: 2px 7px;
    }
    table {
        width: 100%;
        border-collapse: collapse ;
        background-color: #fff;
        
    }
   .tabs-container {
        padding-left: 20px;
        border-radius: 5px;
        width: 100%;
        float: left;
        margin-bottom: 10px;
    }
    .tab {
        cursor: pointer;
        padding: 10px 15px;
        background-color: #fff;
        margin-right: 0px;
        border-right: 1px solid gainsboro;
        width: auto;
        float: left;
        border-bottom: 1px solid gainsboro;
    }
    .tab.active {
        background-color: #515acc;
        color: #fff;
        border-top-left-radius: 0.313rem;
        /* border-top-right-radius: 0.313rem; */
        width: auto;
        float: left;
    }
    .tabs-container .tab:last-child {
            border-top-right-radius: 0.313rem;
    }
    .tab-content {
        display: none;
        padding: 0px 20px;
        
        border-top: none;
        border-radius: 0 0 5px 5px;
    }
    .d-flex.flex-column-fluid {
        display: unset !important;
    }
    .tab-content.active {
        display: block;
    }
</style>
@endpush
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
            <h1>View Result</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('screening.lab_result', ['visitId' => $visitId]) }}">{{ __('messages.common.back') }}
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="col-md-12">
                    <strong>Donor Name  : </strong> {{ $donorData->first_name }} {{ $donorData->last_name }}<br/>
                    <strong>Visit Date  : </strong> {{ $donorData->visit_datetime }}<br/>
                    <strong>Visit Id  : </strong> {{ $visitId }}
                </div>
                <hr>
            </div>
            <div class="card-body">
                <div class="tab-content active" id="tab1">
                    <table >
                        <!-- <thead>
                            <tr>
                                <th colspan="2"><h2 style="margin-top: 10px">Screening Result</h2></th>
                            </tr>
                        </thead> -->
                        
                            <tbody>
                                <tr>
                                    <td>Manifest Id</td>
                                    <td>{{ $issue->manifest_id }}</td>
                                </tr>
                                <tr>
                                    <td>Test Name</td>
                                    <td>{{ $issue->test_type }}</td>
                                </tr>
                                <tr>
                                    <td>Note</td>
                                    <td>{{ $issue->note }}</td>
                                </tr>
                                <tr>
                                    <td>Tasks Name</td>
                                    <td>
                                        <ul>
                                            @foreach(explode(',', $issue->task_id) as $taskId)
                                                @php
                                                    $task = \App\Models\Tasks::find($taskId);
                                                @endphp
                                                @if($task)
                                                    <li>{{ $task->name }}</li>
                                                @endif
                                            @endforeach
                                        </ul>
                                    </td>
                                </tr>
                            </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection