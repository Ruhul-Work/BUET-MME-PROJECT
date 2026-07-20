@extends('frontend.layouts.master')

@section('meta')
    MME-BUET | {{ $event->title }}
@endsection

@section('content')
    <!-- Breadcumb -->

    <div class="breadcumb-wrapper position-relative "
        data-bg-src="{{ asset('theme/frontend/assets/img/shape/breadcrumb-shep.png') }}">

        <div class="container th-container4">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="breadcumb-content">
                        <h1 class="breadcumb-title">{{ $event->title }}</h1>
                        <ul class="breadcumb-menu">
                            <li><a href="{{ route('index') }}">Home</a></li>
                            <li>{{ $event->title }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <section class="space-top space-extra-bottom">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-8">
                    <div class="page-single">
                        <div class="page-img global-img">

                            @foreach ($event->images as $img)
                                <img src="{{ asset($img->image_url) }}" alt="{{ $event->title }}">
                            @endforeach

                            <p class="event-card-tag">
                                <span class="tag-number">{{ \Carbon\Carbon::parse($event->date)->format('d') }}</span>
                                {{ \Carbon\Carbon::parse($event->date)->format('M') }}
                            </p>
                        </div>
                        <h3 class="h3 mt-n2">About the event</h3>
                        <p class="mb-30">{!! clean($event->description) !!}</p>

                    </div>
                </div>
                <div class="col-lg-4">
                    <aside class="sidebar-area style2">
                        <div class="widget widget_info  ">
                            <h3 class="widget_title">Event Details</h3>
                            <div class="info-list">
                                <ul>
                                    <li>
                                        <strong>Date </strong>
                                        <span> {{ \Carbon\Carbon::parse($event->date)->format('d M, Y') }}</span>
                                    </li>
                                    <li>
                                        <strong>Time:</strong>
                                        <span> {{ \Carbon\Carbon::parse($event->time)->format('h:i A') }}</span>
                                    </li>
                                    <li>
                                        <strong>Location:</strong>
                                        <span> {{ $event->location }}</span>
                                    </li>


                                </ul>
                            </div>
                        </div>

                        <div class="widget widget_banner  "
                            data-bg-src="{{ asset('theme/frontend/assets/img/about/mme.jpg') }}" data-overlay="title"
                            data-opacity="8">
                            <div class="widget-banner text-center">
                                <h3 class="title">Need Help? We Are Here <br>To Help You</h3>
                                <div class="logo">
                                    <img src="{{ asset('theme/frontend/assets/img/logo/mme-logo.png') }}" alt="logo">
                                </div>
                                <h4 class="subtitle">You Get Online support</h4>
                                <a class="link" href="tel:+880255666000">+880 25566 6000</a>
                                <a href="contact.html" class="th-btn btn-lg white-hover">Get A Quote</a>
                            </div>

                        </div>
                    </aside>
                </div>
            </div>
        </div>

    </section>
@endsection

@section('script')
@endsection
