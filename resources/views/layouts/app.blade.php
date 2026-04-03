<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title') | TraceLoop</title>
    <!-- Favicon -->
    <link rel="icon" href="{{ asset(getAppFavicon()) }}" type="image/png">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- General CSS Files -->

    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/third-party.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/pages.css') }}">
    <!-- Add this in the head section of your HTML -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    @if(!Auth::user()->dark_mode)
        <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css?version='.time()) }}">
        <link rel="stylesheet" type="text/css" href="{{ asset('css/plugins.css') }}">
    @else
        <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style-dark.css?version='.time()) }}">
        <link rel="stylesheet" type="text/css" href="{{ asset('css/plugins.dark.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/custom-pages-dark.css?version='.time()) }}">
    @endif
    <style>
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.css">
    <link href="<?php echo asset('js/tagify/tagify.css')?>" rel="stylesheet">

    @livewireStyles
    @routes
    <script src="{{ asset('livewire/livewire.js') }}"></script>
    @include('layouts.livewire-turbo')
    <script src="https://cdn.jsdelivr.net/gh/livewire/turbolinks@v0.1.x/dist/livewire-turbolinks.js" data-turbolinks-eval="false" data-turbo-eval="false"></script>
    <script src="https://js.stripe.com/v3/"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script src="{{ asset('js/third-party.js') }}"></script>
    <script src="{{ asset('js/custom-scripts.js') }}"></script>
    <script src="{{ asset('js/pages.js') }}"></script>
    <script src="<?php echo asset('js/tagify/tagify.js');?>"></script>
    <script src="<?php echo asset('js/sweetalert2.js');?>"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.min.js"></script>
@php
    $staff_data = App\Models\staffMoods::orderby('id', 'DESC')->first();
@endphp

    <style>
        .lds-dual-ring.hidden {
            display: none;
        }
        .lds-dual-ring {
            display: inline-block;
            width: 80px;
            height: 80px;
        }
        .lds-dual-ring:after {
            content: " ";
            display: block;
            width: 64px;
            height: 64px;
            margin: 5% auto;
            border-radius: 50%;
            border: 6px solid #fff;
            border-color: #fff transparent #fff transparent;
            animation: lds-dual-ring 1.2s linear infinite;
        }
        @keyframes lds-dual-ring {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            background: rgba(0,0,0,.8);
            z-index: 99999999;
            opacity: 1;
            transition: all 0.5s;
        }
    </style>
    <script>
        function loaderShow(type=null) {
            if(type==1){
                $('#loader').addClass('hidden')
            } else {
                $('#loader').removeClass('hidden')
            }
        }
    </script>
    <script>function base_url(geturl){
        const site_url = '{{url('/')}}';

        return site_url +'/'+geturl;
    }</script>
</head>
@php $styleCss = 'style'; @endphp
@stack('css-style')
<body>
<div id="richList"></div>
<div id="loader" class="lds-dual-ring hidden overlay"></div>
<div class="d-flex flex-column flex-root">
    <div class="d-flex flex-row flex-column-fluid">
        @include('layouts.sidebar')
        <?php $moods = Config::get('constants.moods');
        $style = '';
        if((isset($staff_data) && !empty($staff_data) && isset($moods[$staff_data->mood_type])) && $staff_data->mood_type == 'happy'){
            $style = 'background-color:'.$moods[$staff_data->mood_type].' !important;';
        }
        ?>
        <div class="wrapper d-flex flex-column flex-row-fluid">
            <!-- <div class='container-fluid d-flex align-items-stretch justify-content-between px-0 {{(Auth()->user()->dark_mode) ? 'bg-light' : 'bg-white' }}' style="{{$style}}"> -->
            <div class='container-fluid d-flex align-items-stretch justify-content-between px-0 {{(Auth()->user()->dark_mode) ? 'bg-light' : 'bg-white' }}' >
                @include('layouts.header')
            </div>
             <nav class="navbar navbar-dark bg-white d-flex align-item-center justify-content-center fixed-top">
                    <img src="{{ asset('assets/image/title-logo.png') }}" class="d-flax  justify-content-center" style="    height: 35px;" alt="user">
            </nav>
            <div class='content d-flex flex-column flex-column-fluid pt-7'>
                @yield('header_toolbar')
                <div class=''>
                    @yield('content')
                </div>
            </div>
            <div class='container-fluid'>
                @include('layouts.footer')
            </div>
        </div>
    </div>
    {{Form::hidden('currentLanguage',checkLanguageSession(),['class'=>'currentLanguage'])}}
</div>

@include('profile.changePassword')
@include('profile.email_notification')
@include('profile.changelanguage')
<script>

    $(document).click(function (event) {
        // Check if the screen width is for mobile/tablet
        if (window.matchMedia("(max-width: 1200px)").matches) {
            // Check if the clicked element is NOT inside the .aside-menu-container__aside-menubar or #sidebar
            if (!$(event.target).closest('.aside-menu-container__aside-menubar, #sidebar').length) {
                $('#sidebar').css({ 'left': '-265px' });
            }
        }
    });

    // Original click handler for opening the sidebar
    $('.aside-menu-container__aside-menubar').click(function () {
        // Apply only for mobile/tablet
        if (window.matchMedia("(max-width: 1200px)").matches) {
            $('#sidebar').css({ 'left': '0' });
        }
    });

    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
    });
     $(document).on('click', '.menu.dx-pill', function(e){
        const $pill = $(this);
        const id = $pill.data('id');
        const current = String($pill.data('status') || 'active');
        const nextStatus = current === 'resolved' ? 'active' : 'resolved';

        // optimistic UI update
        applyVisual($pill, nextStatus);

        $.post("{{ route('dx.toggle') }}", { id: id, status: nextStatus })
        .done(function(resp){
            // ensure UI matches server response
            const status = resp.status; // 'active' or 'resolved'
            applyVisual($pill, status);
        })
        .fail(function(xhr){
            // rollback if error
            applyVisual($pill, current);
            alert(xhr.responseJSON?.message || 'Could not update status. Please try again.');
        });
    });

    function applyVisual($pill, status){
        const id = $pill.data('id');
        $pill.data('status', status);
        $pill.attr('aria-pressed', status === 'resolved' ? 'false' : 'true');

        // toggle resolved styling
        if (status === 'resolved') {
        $pill.addClass('dx-resolved');
        $('#dx-status-' + id).removeClass('text-success').addClass('text-muted').text('Inactive');
        } else {
        $pill.removeClass('dx-resolved');
        $('#dx-status-' + id).removeClass('text-muted').addClass('text-success').text('Active');
        }
    }
</script>
@stack('js-scripts')
</body>
</html>
