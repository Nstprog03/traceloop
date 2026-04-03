@extends('layouts.app')

@section('title')
    {{ $title }}
@endsection

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">{{ $title }}</h1>

    @if ($batches->isEmpty())
        <div class="alert alert-warning">No Qualified batches found.</div>
    @endif

    <div class="accordion" id="batchAccordion">
        @foreach ($batches as $batch)
            <div class="accordion-item mb-3 border">
                <h2 class="accordion-header" id="heading{{ $batch->id }}">
                    <button class="accordion-button collapsed" type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#collapse{{ $batch->id }}"
                            aria-expanded="false"
                            aria-controls="collapse{{ $batch->id }}">
                        Batch ID: {{ $batch->betch_id }} &nbsp;
                        <span class="badge bg-secondary">Current Stage: {{ $batch->stage ?? '—' }}</span>
                    </button>
                </h2>
                <div id="collapse{{ $batch->id }}" class="accordion-collapse collapse"
                     aria-labelledby="heading{{ $batch->id }}"
                     data-bs-parent="#batchAccordion">
                    <div class="accordion-body">
                        @if ($batch->stageLogs->isEmpty())
                            <div class="text-muted">No stage logs for this batch.</div>
                        @else
                            <table class="table table-bordered table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th>Changed At</th>
                                        <th>From Stage</th>
                                        <th>To Stage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($batch->stageLogs as $log)
                                        <tr>
                                            <td>{{ $log->changed_at->format('Y-m-d H:i') }}</td>
                                            <td>{{ $log->from_stage ?? 'N/A' }}</td>
                                            <td class="text-success fw-bold">{{ $log->to_stage }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
