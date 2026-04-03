<div class="modal fade" id="showEquipmentModal" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h3><span id="activityName"></span> {{__('messages.scheduleActivities.schedule_activity')}} for <span id="equipmentName"></span></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            {{ Form::open(['id' => 'equipmentActivityform'])}}
            @csrf
                <div class="modal-body">
                    <div>
                        <ol class="list-group list-group-flush list-group-numbered">
                            <li class="list-group-item">If you want to proceed to fill the form of schedule activity then please click the Yes button.</li>
                            <li class="list-group-item">If you do not want to proceed to fill the form of schedule activity then please click the Later button to fill it later. </li>
                        </ol>
                    </div>
                    <div class="col-md-12 mt-5">
                        {{ Form::label('notes', __('messages.scheduleActivities.notes').':', ['class' => 'form-label']) }}
                        {{ Form::text('notes', null, ['class' => 'form-control', 'id' => 'notes', 'placeholder' => __('messages.scheduleActivities.notes')]) }}
                    </div>
                    <div class="mt-2">
                        {{ Form::label('activityValue', __('messages.scheduleActivities.value').':', ['class' => 'form-label']) }}
                        {{ Form::select('activityValue', $activityValue , null, ['id' => 'activityValue','class' => 'form-select','data-control'=>"select2", 'placeholder' => __('messages.scheduleActivities.value')]) }}
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button type="button"  class="btn btn-primary m-0" id="yes-btn" data-form-id="" data-schedule-activity-id="" data-equipment-id="">{{ __('messages.screening.yes') }}</button>
                    <button type="button" class="btn btn-secondary my-0 ms-5 me-0" id="later-btn" data-form-id="" data-schedule-activity-id="" data-equipment-id="">{{ __('messages.common.later') }}</button>
                </div>
            {{ Form::close() }}
        </div>
    </div>
</div>