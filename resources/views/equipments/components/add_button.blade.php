@if(Auth::user()->type != 13)   
<a type="button" class="btn btn-primary ms-auto" href="{{ route('equipment.scheduleActivityList')}}" style="margin-right: 12px;">
    {{__('messages.scheduleActivities.list_schedule_activities')}}
</a>

<a type="button" class="btn btn-primary ms-auto" href="{{ route('equipment.scheduleActivityCreate')}}" style="margin-right: 12px;">
    {{__('messages.scheduleActivities.schedule_activities')}}
</a>

<a type="button" class="btn btn-primary ms-auto" href="{{ route('equipments.create')}}" style="margin-right: 12px;">
    {{__('messages.equipment.add_equipment')}}
</a>

{{--{{ route('equipments_issue.create')}}--}}
<a type="button" class="btn btn-primary ms-auto openmodal" href="javascript:;" data-target="#createIssueModal">
    Record Equipment Issue
</a>
@endif