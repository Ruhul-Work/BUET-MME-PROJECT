@extends('frontend.layouts.master')

@section('meta')
    MME-BUET | {{ $pageTitle ?? 'Support Officers & Staff' }}
@endsection

@section('content')
    <!-- Breadcumb -->

    <div class="breadcumb-wrapper position-relative "
        data-bg-src="{{ asset('theme/frontend/assets/img/shape/breadcrumb-shep.png') }}">

        <div class="container th-container4">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="breadcumb-content">
                        <h1 class="breadcumb-title">{{ $pageTitle ?? 'Support Officers & Staff' }}</h1>
                        <ul class="breadcumb-menu">
                            <li><a href="{{ route('index') }}">Home</a></li>
                            <li>{{ $pageTitle ?? 'Support Officers & Staff' }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="th-blog-wrapper space-top space-extra2-bottom">
        <div class="container">
            <div class="row gx-60">
                <div class="col-xl-9 col-lg-8">

                    <div class="row gy-30">
                        @foreach ($staffs as $staff)
                            <div class="col-xl-4">
                                <div class="professor-card wow fadeInLeft" data-wow-delay=".2s">
                                    <div class="professor-img global-img">
                                        <img src="{{ asset($staff->image) }}" alt="{{ $staff->name }}">
                                    </div>
                                    <div class="professor-content">
                                        <h3 class="box-title">
                                            <a >{{ $staff->name }}</a>
                                        </h3>
                                        <p class="box-text">{{ $staff->designation }}</p>
                                        <p class="box-text">Qualification: {{ $staff->education }}</p>
                                        <div class="professor-details">

                                            <a href="#" class="professor-contact">
                                                <i class="fa-solid fa-phone-volume"></i>
                                                <span>{{ $staff->phone }}</span>
                                            </a>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        @endforeach

                    </div>

                </div>
                <div class="col-xl-3 col-lg-4">
                    <aside class="sidebar-area sidebar-sticky">

                        <div class="widget widget_categories  ">
                            <h3 class="widget_title">People</h3>
                            <ul>
                                <li>
                                    <a class="{{ request()->routeIs('people.faculty') ? 'active' : '' }}"
                                        href="{{ route('people.faculty') }}"> Faculty Member</a>
                                    <span><i class="ri-arrow-right-double-line"></i></span>
                                </li>
                                <li>
                                    <a class="{{ request()->routeIs('people.role') ? 'active' : '' }}"
                                        href="{{ route('people.role') }}"> Roles and Responsibilities</a>
                                    <span><i class="ri-arrow-right-double-line"></i></span>
                                </li>
                                <li>
                                    <a class="{{ request()->routeIs('people.support_officers') ? 'active' : '' }}"
                                        href="{{ route('people.support_officers') }}"> Support Officers</a>
                                    <span><i class="ri-arrow-right-double-line"></i></span>
                                </li>
                                <li>
                                    <a class="{{ request()->routeIs('people.support_staff') ? 'active' : '' }}"
                                        href="{{ route('people.support_staff') }}"> Support Staff</a>
                                    <span><i class="ri-arrow-right-double-line"></i></span>
                                </li>

                            </ul>
                        </div>


                        <!-- <div class="widget widget_banner  "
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
                        </div> -->
                    </aside>
                </div>
            </div>
        </div>
    </section>
@endsection


@section('script')
@endsection
