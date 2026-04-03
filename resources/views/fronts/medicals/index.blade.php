@extends('fronts.layouts.app')
@section('front-title')
    {{ __('messages.web.medical') }}
@endsection
@section('front-content')
    @php
        $styleCss = 'style';
    @endphp
    <div class="home-page">
    <!-- start hero section -->
    <section class="hero-section p-t-100 p-b-100">
        <div class="container p-t-100">
            <div class="row align-items-center flex-column-reverse flex-lg-row">
                <div class="col-lg-6 text-lg-end text-center">
                    <div class="hero-content mt-5 mt-lg-0">
                        <p class="text-primary fs-5 fw-bold">Sliders</p>
                        <h1 class="mb-5">
                            Slider Desc
                        </h1>
                        @if(!getLogInUser())
                            <a href="{{ route('register') }}"
                               class="btn btn-primary" data-turbo="false">{{ __('messages.web.sign_up') }}</a>
                        @endif
                    </div>
                </div>
                <div class="col-lg-6 text-lg-end text-center">
                    <img src="#" alt="Infy Care" class="img-fluid object-image-cover" />
                </div>
            </div>
        </div>
    </section>
    <!-- end hero section -->

    </div>
@endsection
