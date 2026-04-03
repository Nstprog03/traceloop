<?php $moods = Config::get('constants.moods');
$style = '';
if((isset($staff_data) && !empty($staff_data) && isset($moods[$staff_data->mood_type]))){
    $style = 'border:4px solid '.$moods[$staff_data->mood_type].' !important;border-left:0 !important;';
}
?>
<!-- <div class="aside-menu-container" id="sidebar" style="{{$style}}"> -->
<div class="aside-menu-container" id="sidebar">
    <!-- <div class="aside-menu-container__aside-logo flex-column-auto" style="{{(isset($staff_data) && !empty($staff_data) && isset($moods[$staff_data->mood_type])) ? 'border-bottom:4px solid '.$moods[$staff_data->mood_type].' !important;' : ''}}"> -->
    <div class="aside-menu-container__aside-logo flex-column-auto" >
        <a href="{{ url('/') }}" class="text-decoration-none d-flex align-item-center justify-content-center sidebar-logo" data-turbo="false" style="width: 100%;">
            <img src="{{ asset('assets/image/circle-logo.png') }}" alt="Logo" class="object-cover mt-3 sidebar-app-logo"/>
        </a>
        <button type="button" class="btn px-0 aside-menu-container__aside-menubar d-lg-block d-none sidebar-btn">
            <svg xmlns="http://www.w3.org/2000/svg" width="29" height="28" fill="#6C757D" class="bi bi-list"
                 viewBox="0 0 16 16">
                <path fill-rule="evenodd"
                      d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5z"/>
            </svg>
        </button>
    </div>
    <div class="">
        <ul class="aside-menu-container__aside-menu nav flex-column">
            @if(Auth::user()->type != 14)
                @include('layouts.menu')
            @endif
        </ul>
    </div>
</div>
<div class="bg-overlay" id="sidebar-overly"></div>