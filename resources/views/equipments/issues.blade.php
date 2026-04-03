@extends('layouts.app')
@section('title')
  Equipment Issues
@endsection
@section('content')
  <div class="container-fluid">
    <h1 style="font-size:40px;" class="mb-10">Equipment Issues</h1>
    @include('flash::message')
    <div class="d-flex flex-column">
      <div class="accordion" id="equipmentAccordion">
        @php $key = 0; @endphp
        @foreach ($logs->groupBy('equipmentsName') as $equipmentName => $logsGroup)
          @php $key++; @endphp
          <div class="accordion-item">
            <h2 class="accordion-header" id="heading-{{ Str::slug($equipmentName) }}">
              <button class="accordion-button {{($key == 1) ? "" : "collapsed"}}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ Str::slug($equipmentName) }}" aria-expanded="{{($key == 1) ? "true" : "false"}}" aria-controls="collapse-{{ Str::slug($equipmentName) }}">
                <h1>Task Issue ID: {{ $equipmentName }} & Equipment Type : {{$logsGroup[0]->equipmentType}}</h1>
              </button>
            </h2>

            <div id="collapse-{{ Str::slug($equipmentName) }}" class="accordion-collapse collapse {{($key == 1) ? "show" : ""}}" aria-labelledby="heading-{{ Str::slug($equipmentName) }}" data-bs-parent="#equipmentAccordion">
              <div class="accordion-body">
                <table class="table">
                  <thead>
                    <tr>
                      <th>Task Name</th>
                      <th>Created On</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($logsGroup as $log)
                      <tr>
                        <td><h2>{{ $log->task_name }}</h2></td>
                        <td>{{ \Carbon\Carbon::parse($log->equipment_created_at)->format('m/d/Y H:i') }}</td>
                      </tr>
                      <tr>
                        <td colspan="2">
                          @if(empty($log->form_submission_id))
                            <iframe src="{{ route('forms.show.task', ['form' => $log->forms_id, 'taskId' => $log->id.'-'.'equipment_issue'.'-'.$log->equipment_id]) }}"
                                scrolling="yes" 
                                frameborder="0" 
                                style="border: none; width: 100%; height: 100%; min-height: 500px; overflow: auto;">
                            </iframe>
                          @else
                            <iframe src="{{ route('forms.submissions.load', ['id' => $log->form_submission_id]) }}"
                                scrolling="yes" 
                                frameborder="0" 
                                style="border: none; width: 100%; height: 100%; min-height: 500px; overflow: auto;">
                            </iframe>
                          @endif
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </div>
@endsection
@push('js-scripts')
  <script>
  </script>
@endpush