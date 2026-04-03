<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{__('messages.show_forms_submissions')}}</title>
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
        <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ asset('css/plugins.css') }}">
    @else
        <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style-dark.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ asset('css/plugins.dark.css') }}">
        <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/custom-pages-dark.css') }}">
    @endif
    <style>
    </style>
    <link href="<?php echo asset('js/tagify/tagify.css')?>" rel="stylesheet">

    @livewireStyles
    @routes
    <script src="{{ asset('vendor/livewire/livewire.js') }}"></script>
    @include('layouts.livewire-turbo')
    <script src="https://cdn.jsdelivr.net/gh/livewire/turbolinks@v0.1.x/dist/livewire-turbolinks.js" data-turbolinks-eval="false" data-turbo-eval="false"></script>
    <script src="https://js.stripe.com/v3/"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script src="{{ asset('js/third-party.js') }}"></script>
    <script src="{{ asset('js/pages.js') }}"></script>
    <script src="<?php echo asset('js/tagify/tagify.js');?>"></script>

    <style>
        table{
            width: 100% !important;
        }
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
</head>
@php $styleCss = 'style'; @endphp
@stack('css-style')
<body>
<div id="richList"></div>
<div id="loader" class="lds-dual-ring hidden overlay"></div>
<div class="d-flex flex-column flex-root">
    <div class="d-flex flex-row flex-column-fluid">
        <div class="wrapper d-flex flex-column flex-row-fluid" style="padding-left: 0">
            <div class='content d-flex flex-column flex-column-fluid pt-7'>
                <div class='d-flex flex-column-fluid'>
                    <div class="container-fluid">
                        <div id="app"
                            data-action="preview"
                            data-page="submission"
                            data-id="{!! $submission->id !!}"
                            data-get-route="{!! route('front.forms.get', $submission->id) !!}"
                            data-update-route=""
                            data-associated_form-id="{!! $associate_form_id !!}"
                            data-donor-name="{!! $donorName !!}"
                            data-collection-exception="{!! $associatedForm && $associatedForm->collectionExceptions !== null ? $associatedForm->collectionExceptions->name : '' !!}"
                            data-user-type="{!! Auth()->user()->type !!}"
                        >
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{Form::hidden('currentLanguage',checkLanguageSession(),['class'=>'currentLanguage'])}}
</div>

@include('profile.changePassword')
@include('profile.email_notification')
@include('profile.changelanguage')

<script src="{{ asset('js/app.js') }}" type="text/javascript"></script>
</body>
</html>