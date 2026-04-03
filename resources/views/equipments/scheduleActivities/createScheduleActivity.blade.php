@extends('layouts.app')
@section('title')
    {{__('messages.scheduleActivities.schedule_activities')}}
@endsection
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h1>{{ __('messages.scheduleActivities.schedule_activities') }}</h1>
            <a class="btn btn-outline-primary float-end"
               href="{{ route('equipments.index') }}">{{ __('messages.common.back') }}</a>
        </div>
        
        <div class="col-12">
            @include('layouts.errors')
        </div>
        <div class="card">
            <div class="card-body">
                {{ Form::open(['route' => ['equipment.scheduleActivityStore'], 'method' => 'POST', 'files' => true,'id'=> 'createscheduleactivityForm']) }}
                @csrf
                    @include('equipments.scheduleActivities.scheduleActivitiesFields')
                {{ Form::close() }}
            </div>
        </div>
    </div>
@endsection

@push('js-scripts')
    <script>
        
        $(document).ready(function() {
            $('#frequencyWeekly').css('display', 'none');
            $('#frequencyYearlyMonthly').css('display', 'none');
        });

        $('#activity_frequency').change(function() {
            var activity_frequency = $(this).val();
            if(activity_frequency == 'weekly') {
                $('#frequencyWeekly').css('display', 'block');
                $('#frequencyYearlyMonthly').css('display', 'none');
            } else if(activity_frequency == 'monthly' || activity_frequency == 'yearly' || activity_frequency == 'every_two_years' || activity_frequency == 'twice_a_year') {
                $('#frequencyWeekly').css('display', 'none');
                $('#frequencyYearlyMonthly').css('display', 'block');
            } else  {
                $('#frequencyWeekly').css('display', 'none');
                $('#frequencyYearlyMonthly').css('display', 'none');
            }
        });

        $('#frequency-date-time').change(function() {
            $('#frequency_date_time').val();
            var frequency_date_time = $(this).val();
            $('#frequency_date_time').val(frequency_date_time);
        })
    </script>
@endpush
