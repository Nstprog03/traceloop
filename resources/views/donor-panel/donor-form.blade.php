<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Fill up form | {{ getAppName() }}</title>
    <!-- Favicon -->
    <link rel="icon" href="{{ asset(getAppFavicon()) }}" type="image/png">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- General CSS Files -->

    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/third-party.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/pages.css') }}">
    <!-- Add this in the head section of your HTML -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/plugins.css') }}">
</head>
@php $styleCss = 'style'; @endphp
@stack('css-style')
<body>
    <div class="row align-items-center bg-white px-5">
        <div class="col-md-6 w-50">
            <img src="{{url('assets/image/bloodbank-logo.png')}}" alt="Logo" class="object-cover sidebar-app-logo">
        </div>
        <div class="col-md-6 w-50 text-end">
            <a href="{{url('donor/logout')}}" style="background-color: #000;color:#fff !important;padding:10px;border-radius: 10px;text-decoration: none;">Logout</a>
        </div>
    </div>
    <div class="container-fluid">
        {!! $form->form_data !!}
    </div>
</body>
</html>