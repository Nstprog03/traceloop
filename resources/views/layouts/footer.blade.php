<?php $moods = Config::get('constants.moods');
$style = '';
if((isset($staff_data) && !empty($staff_data) && isset($moods[$staff_data->mood_type])) && $staff_data->mood_type == 'angry'){
    $style = 'background-color:'.$moods[$staff_data->mood_type].' !important;';
}
?>
<!-- <footer class="border-top w-100 pt-4 mt-7" style="{{$style}}"> -->
<footer class="border-top w-100 pt-4 mt-7">
    <div class="d-flex justify-content-md-between">
        <p class="fs-6 text-gray-600">All Rights Reserved ©{{ \Carbon\Carbon::now()->year }}
            <a href="#" class="text-decoration-none">TraceLoop</a>
        </p>
        @if(config('app.footer_version_show'))
        <span class="text-muted align-content-end">{{ version() }}</span>
        @endif
    </div>
</footer>
@include('setting.slots_limit')
@include('deviation.capa.components.default_sentence_popup')