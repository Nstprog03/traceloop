<div class="d-flex justify-content-center">
    <a href="javascript:void(0)" title="{{__('messages.scheduleActivities.show_schedule_activity') }}"
       class="btn px-1 text-info fs-2 ps-0 showScheduleActivity" id="showScheduleActivity" data-target="#showScheduleActivityModal" data-id="{{ $row->id }}">
       <i class="fa fa-calendar" aria-hidden="true"></i>
    </a>
    <a href="{{ route('equipment.scheduleActivityEdit', $row->id)  }}" title="{{__('messages.common.edit') }}"
       class="btn px-1 text-primary fs-2 ps-0" style="padding-top: 0.563rem !important;">
        <i class="fa-solid fa-pen-to-square"></i>
    </a>
    <a href="javascript:void(0)" title="{{__('messages.common.delete')}}" data-id="{{ $row->id }}" wire:key="{{$row->id}}"
       class="schedule-activity-delete-btn btn px-1 text-danger fs-2 ps-0">
        <i class="fa-solid fa-trash"></i>
    </a>
</div>

