@extends('frontend.layouts.master')

@section('meta')
    MME-BUET | {{ $faculty->name }}
@endsection

@section('content')
    <!-- Breadcumb -->

    <div class="breadcumb-wrapper position-relative "
        data-bg-src="{{ asset('theme/frontend/assets/img/shape/breadcrumb-shep.png') }}">

        <div class="container th-container4">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="breadcumb-content">
                        <h1 class="breadcumb-title">{{ $faculty->name }}</h1>
                        <ul class="breadcumb-menu">
                            <li><a href="{{ route('index') }}">Home</a></li>
                            <li>{{ $faculty->name }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="space">
        <div class="container">
            <div class="row gy-40">
                <div class="col-xl-9 col-lg-8">
                    <div class="row">
                        <div class="col-xl-4 col-md-5 position-relative">
                            <div class="th-team team-author">
                                <div class="box-img">
                                    <img src="{{ asset($faculty->image) }}" alt="Team">
                                </div>
                                <div class="box-content">
                                    <h3 class="box-title"><a href="teacher.html">{{ $faculty->name }}</a></h3>
                                    <span class="box-desig">
                                        {{ optional($faculty->designation)->designation_name ?? '-' }}</span>
                                </div>
                                <div class="team-info-list">
                                    <div class="info-box">
                                        <h3 class="box-title">Phone Number:</h3>
                                        <p class="box-text">
                                            <a href="#" class="box-link">{{ $faculty->phone }}</a>
                                        </p>
                                    </div>
                                    <div class="info-box">
                                        <h3 class="box-title">Office:</h3>
                                        <p class="box-text">{{ $faculty->address }}</p>
                                    </div>
                                    <div class="info-box">
                                        <h3 class="box-title">Email Address:</h3>
                                        <p class="box-text">
                                            <a href="mailto:{{ $faculty->email }}"
                                                class="box-link">{{ $faculty->email }}</a>
                                        </p>
                                    </div>
                                    <!--<div class="info-box">-->
                                    <!--    <h3 class="box-title">Research Interest:</h3>-->
                                    <!--    <p class="box-text">{!! $faculty->research_interest ?? '—' !!}</p>-->
                                    <!--</div>-->

                                </div>
                            </div>
                        </div>
                        <div class="col-xl-8 col-md-7">
                            <div class="about-card ">

                                <!-- Nav Tabs -->
                                <ul class="nav nav-tabs custom-tabs mb-4" id="profileTabs" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="bio-tab" data-bs-toggle="tab"
                                            data-bs-target="#bio" type="button" role="tab">Biography</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="research-tab" data-bs-toggle="tab"
                                            data-bs-target="#research" type="button" role="tab">Research</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="course-tab" data-bs-toggle="tab"
                                            data-bs-target="#course" type="button" role="tab">Course</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="projects-tab" data-bs-toggle="tab"
                                            data-bs-target="#projects" type="button" role="tab">Projects</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="publications-tab" data-bs-toggle="tab"
                                            data-bs-target="#publications" type="button"
                                            role="tab">Publications</button>
                                    </li>
                                </ul>

                                <!-- Tab Content -->
                                <div class="tab-content" id="profileTabsContent">

                                    <!-- Biography -->
                                    <div class="tab-pane fade show active" id="bio" role="tabpanel">
                                        <div class="table-responsive editor-content">
                                            <p>{!! $faculty->biography ?? '—' !!}</p>
                                        </div>

                                    </div>

                                    <!-- Research -->
                                    <div class="tab-pane fade" id="research" role="tabpanel">

                                        <p>{!! $faculty->research_interest ?? '—' !!}</p>
                                    </div>

                                    <!-- Course -->
                                    <div class="tab-pane fade" id="course" role="tabpanel">
                                        <ul>
                                            <li>{!! $faculty->courses ?? '—' !!}</li>
                                        </ul>
                                    </div>

                                    <!-- Projects -->
                                    <div class="tab-pane fade" id="projects" role="tabpanel">

                                        <p>{!! $faculty->project ?? '—' !!}</p>
                                    </div>

                                    <!-- Publications -->
                                    <div class="tab-pane fade" id="publications" role="tabpanel">

                                        <p>{!! $faculty->publication ?? '—' !!}</p>
                                    </div>

                                </div>

                            </div>
                        </div>

                        <style>
                            .custom-tabs .nav-link {
                                font-weight: 600;
                                padding: 12px 22px;
                                border-radius: 6px 6px 0 0;
                            }

                            .custom-tabs .nav-link.active {
                                background: #fff;
                                border-bottom: 2px solid #0d6efd;
                                color: #0d6efd !important;
                            }

                            .tab-content {
                                background: #fcffff;



                            }
                        </style>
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
                                    <a class="{{ request()->routeIs('people.staff') ? 'active' : '' }}"
                                        href="{{ route('people.staff') }}"> Support Officers & Staff</a>
                                    <span><i class="ri-arrow-right-double-line"></i></span>
                                </li>

                            </ul>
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
