@extends('layouts.app')

@section('title', 'AI Prompts')

@section('content')
<div class="container py-5">
    <h1 class="mb-4 font-weight-bold text-primary">🧠 AI Prompt Manager</h1>

    {{-- Flash Message --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Prompt Input Form --}}
    <div class="card mb-5 shadow-sm">
        <div class="card-body">
            <form method="post" action="{{route('submitPrompt')}}">
                @csrf
                <div class="form-group">
                    <label for="promptText" class="font-weight-bold">Feature Request / Prompt</label>
                    <textarea name="promptText" id="promptText" rows="6"
                              class="form-control @error('promptText') is-invalid @enderror"
                              placeholder="Describe your feature request or AI coding prompt here..."></textarea>
                    @error('promptText')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Submit Prompt
                </button>
            </form>
        </div>
    </div>

    {{-- Prompt List --}}
    <div class="card shadow-sm">
        <div class="card-header bg-light">
            <h5 class="mb-0">📋 Recent Prompts</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Prompt</th>
                            <th scope="col">Status</th>
                            <th scope="col">Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($prompts as $p)
                            <tr>
                                <td>{{ $p->id }}</td>
                                <td class="text-muted small">{{ Str::limit($p->prompt, 100) }}</td>
                                <td>
                                    @switch($p->status)
                                        @case('pending')
                                            <span class="badge badge-warning">Pending</span>
                                            @break
                                        @case('processing')
                                            <span class="badge badge-info">Processing</span>
                                            @break
                                        @case('done')
                                            <span class="badge badge-success">Done</span>
                                            @break
                                        @case('completed')
                                            <span class="badge badge-primary">Completed</span>
                                            @break
                                        @default
                                            <span class="badge badge-secondary">{{ $p->status }}</span>
                                    @endswitch
                                </td>
                                <td class="text-muted small">
                                    {{ \Carbon\Carbon::parse($p->created_at)->diffForHumans() }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted p-4">
                                    No prompts yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
