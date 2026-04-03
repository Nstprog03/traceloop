@extends('layouts.app')
@section('title')
    {{__('messages.scheduleActivities.edit_schedule_activities')}}
@endsection
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>@yield('title')</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('equipment.scheduleActivityList') }}">{{ __('messages.common.back') }}</a>
        </div>

        <div class="col-12">
            @include('layouts.errors')
        </div>
        <div class="card">
            <div class="card-body">
                {{ Form::open(['route' => ['equipment.scheduleActivityUpdate', $scheduleActivity->id], 'method' => 'put','files' => 'true','id' => 'editscheduleactivityForm']) }}
                @csrf
                {{ Form::hidden('is_edit', true,['id' => 'scheduleactivityIsEdit']) }}
                    @include('equipments.scheduleActivities.scheduleActivitiesFields')
                {{ Form::close() }}
            </div>
        </div>
    </div>
@endsection

@push('js-scripts')
    <script>
        $(document).ready(function() {
            var activity_frequency = $('#activity_frequency').val();
            getActivityFrequencyBasedInput(activity_frequency);
        });

        $('#activity_frequency').change(function() {
            var activity_frequency = $(this).val();
            getActivityFrequencyBasedInput(activity_frequency);
        });

        function getActivityFrequencyBasedInput(value) {
            if(value == 'weekly') {
                $('#frequencyWeekly').css('display', 'block');
                $('#frequencyYearlyMonthly').css('display', 'none');
            } else if(value == 'monthly' || value == 'yearly' || value == 'every_two_years' || value == 'twice_a_year') {
                $('#frequencyWeekly').css('display', 'none');
                $('#frequencyYearlyMonthly').css('display', 'block');
            } else  {
                $('#frequencyWeekly').css('display', 'none');
                $('#frequencyYearlyMonthly').css('display', 'none');
            }
        }

        $('#frequency-date-time').change(function() {
            $('#frequency_date_time').val();
            var frequency_date_time = $(this).val();
            $('#frequency_date_time').val(frequency_date_time);
        })
    </script>
@endpush

