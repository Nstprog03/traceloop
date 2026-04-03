@extends('layouts.app')

@section('title')
    View Issue Collection Exception
@endsection
<!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css"> -->
@section('content')
    <style>
        .pass-label {
            display: inline;
            padding: .2em .6em .3em;
            font-size: 100%;
            font-weight: 700;
            line-height: 1;
            color: #fff; /* You can define @label-color here */
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: .25em;
            background-color: #337ab7; /* Background color */
        }
    </style>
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
            <h1>View Issue Collection Exception</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('setting.collectionissue') }}">{{ __('messages.common.back') }}
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h3>Collection Exception: </h3>{{ $issueCollectionException["collection_exception_name"] ?? "" }}
                    </div>
                    <div class="col-md-6">
                        <h3>Collection Event: </h3>{{ $issueCollectionException["collection_event_name"] ?? "" }}
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <h1 class="mb-7">Task IDs and Statuses:<h1>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th style="width: 100%;"><h1>Task Name</h1></th>
                                    <!-- <th style="width: 15%;">Status</th> -->
                                    <!-- <th style="text-align-last: center;">Form</th> -->
                                </tr>
                            </thead>
                            <tbody>
                                @for($i = 1; $i <= 10; $i++)
                                    @if(isset($issueCollectionException))
                                        @if($issueCollectionException["task_id_$i"])
                                            @foreach($tasks as $task)
                                                @if($task->id == $issueCollectionException["task_id_$i"])
                                                    <tr>
                                                        <td>
                                                            <h1>{{ $task["name"] }}</h1>
                                                            @if(!empty($task['form_id']))
                                                                <hr />
                                                                <iframe id="iframe_{{ $task['form_id'] }}" 
                                                                        src="{{ route('forms.show', $task['form_id'] ) }}" 
                                                                        frameborder="0" 
                                                                        style="border: none; width: 100%; overflow-y: auto;" 
                                                                        onload="setTimeout(() => adjustIframeHeight(this), 2000)">
                                                                </iframe>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        @endif
                                    @endif
                                @endfor
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js-scripts')
<script>
    function adjustIframeHeight(iframe) {
        console.log(iframe, iframe.contentWindow, iframe.contentWindow.document);
        if (iframe && iframe.contentWindow && iframe.contentWindow.document) {
            iframe.style.height = iframe.contentWindow.document.documentElement.scrollHeight + 'px';
        }
    }
</script>
@endpush