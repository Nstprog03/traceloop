@extends('layouts.app')
@section('title')
    Visitor Issue Collection Task List
@endsection
@section('content')
<style>
    .custom-dropdown {
        position: relative;
        display: inline-block;
    }

    .custom-dropdown select {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        padding: 5px 30px 5px 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
        background-color: #fff;
        cursor: pointer;
    }

    .custom-dropdown::before {
        content: '\25BC'; /* Down arrow */
        font-size: 12px;
        color: #555;
        position: absolute;
        top: 50%;
        right: 10px;
        transform: translateY(-50%);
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
            <h1>Visitor Issue Collection Task List</h1>
            <a class="btn btn-primary"
               href="{{ route('collectionexceptionevent') }}">{{ __('messages.common.back') }}
           </a>
        </div>
        <div class="card">
            <div class="card-body">
                <h2>{{ isset($visitorcollectionissues[0]['issue_collection_exception_name']) ? $visitorcollectionissues[0]['issue_collection_exception_name'] : '' }}</h2>
                <p>Visit ID: {{ isset($visitorcollectionissues[0]['visitId']) ? $visitorcollectionissues[0]['visitId'] : '' }}</p>
                <input type="hidden" name="collection_exception_event_id" id="collection_exception_event_id" value="{{$id}}">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="text-align: center;">Sr. No</th>
                            <th style="text-align: center;min-width: 200px;">Task Name</th>
                            <th style="text-align: center;">Status</th>
                            <th style="text-align: center;min-width: 270px;">Note</th>
                            <th style="text-align: center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($visitorcollectionissues as $index => $task)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $task['TaskName'] }}</td>
                                <td>
                                    @if ($task['status'] == 0)
                                        <button class="btn btn-warning">
                                            <i class="fas fa-exclamation-circle"></i> Pending
                                        </button>
                                    @else
                                        {{-- Add additional conditions for other task statuses --}}
                                        <button class="btn btn-success">
                                            <i class="fas fa-check-circle"></i> Completed
                                        </button>
                                    @endif
                                </td>
                                <td>
                                    <!-- <input type="text" class="form-control" name="note[]" value="{{ $task['note'] }}" /> -->
                                    <textarea class="form-control" name="note[]" rows="3">{{ $task['note'] }}</textarea>
                                </td>
                                <td>
                                    <div class="custom-dropdown">
                                        <select class="form-control" data-visitid="{{ $task['visitId'] }}" data-recordid="{{ $task['id'] }}" data-taskindex="{{ $index }}">
                                            <option value="0" {{ $task['status'] == 0 ? 'selected' : '' }}>Pending</option>
                                            <option value="1" {{ $task['status'] == 1 ? 'selected' : '' }}>Completed</option>
                                        </select>
                                    </div>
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
        $(document).ready(function() {
            $('select').change(function() {
                var selectedStatus = $(this).val();
                var visitId = $(this).data('visitid');
                var recordId = $(this).data('recordid');
                var noteValue = $(this).closest('tr').find('input[name="note[]"]').val();
                var collectionExceptionEventId = $('#collection_exception_event_id').val();

                $.ajax({
                    url: '{{ url("/visitorcollectionissuetaskupdate") }}',
                    type: 'POST',
                    data: {
                        visitId: visitId,
                        recordId: recordId,
                        status: selectedStatus,
                        note: noteValue,
                        collection_exception_event_id: collectionExceptionEventId
                    },
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        // Handle success response
                        console.log(response);

                        // Update success message
                        $('.alert').remove(); // Remove existing alerts
                        $('body').prepend('<div class="alert alert-success">' + response.message + '</div>');

                        // Reload the page after a short delay (optional)
                        setTimeout(function() {
                            location.reload();
                        }, 1500); // Adjust the delay time according to your needs
                    },
                    error: function(error) {
                        // Handle error
                        console.log(error);

                        // Update error message
                        $('.alert').remove(); // Remove existing alerts
                        $('body').prepend('<div class="alert alert-danger">Failed to update task status</div>');
                    }
                });
            });
        });
    </script>


@endpush