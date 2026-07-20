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
                        <div class="col-12">
                            <section class="chancellor-area border p-4 position-relative mb-4">
                                <div class="row align-items-center justify-content-between">
                                    <div class="col-xl-5">
                                        <div class="head-thumb">
                                            <img src="{{ asset($faculty->image) }}" alt="{{ $faculty->name }}">
                                            <div class="ripple-shape style2">
                                                <span class="ripple-1"></span>
                                                <span class="ripple-2"></span>
                                                <span class="ripple-3"></span>
                                                <span class="ripple-4"></span>
                                                <span class="ripple-5"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-7">
                                        <div class="chancellor-titlebox title-area">
                                            <span class="sub-title text-anim">
                                                {{ optional($faculty->designation)->designation_name ?? '-' }}
                                            </span>

                                            <h2 class="sec-title text-anim2">
                                                {{ $faculty->name }}
                                            </h2>

                                            {{-- <span class="hod-designation text-anim3">
                                                {{ optional($faculty->designation)->designation_name }}
                                            </span> --}}

                                            <ul class="hod-details wow fadeInUp" data-wow-delay=".4s">
                                                <li>
                                                    <span class="detail-label">Qualification:</span>
                                                    <span class="detail-value">{{ $faculty->education ?? '—' }}</span>
                                                </li>
                                                <li>
                                                    <span class="detail-label">Office:</span>
                                                    <span class="detail-value">{{ $faculty->address ?? '—' }}</span>
                                                </li>
                                                <li>
                                                    <span class="detail-label">Phone:</span>
                                                    <span class="detail-value">{{ $faculty->phone ?? '—' }}</span>
                                                </li>
                                                <li>
                                                    <span class="detail-label">Email:</span>
                                                    <span class="detail-value">
                                                        @if (!empty($faculty->email))
                                                            <a href="mailto:{{ $faculty->email }}">{{ $faculty->email }}</a>
                                                        @else
                                                            —
                                                        @endif
                                                    </span>
                                                </li>
                                            </ul>
                                             <div class="hod-research">
                                                <span class="research-label">Research Interest</span>
                                                <p class="research-text">{!! clean($faculty->research_interest ?? '—') !!}</p>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </div>

                        <div class="col-12">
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
                                            <p>{!! clean($faculty->biography ?? '—') !!}</p>
                                        </div>

                                    </div>

                                    <!-- Research -->
                                    <div class="tab-pane fade" id="research" role="tabpanel">

                                        <p>{!! clean($faculty->research_interest ?? '—') !!}</p>
                                    </div>

                                    <!-- Course -->
                                    <div class="tab-pane fade" id="course" role="tabpanel">
                                        <ul>
                                            <li>{!! clean($faculty->courses ?? '—') !!}</li>
                                        </ul>
                                    </div>

                                    <!-- Projects -->
                                    <div class="tab-pane fade" id="projects" role="tabpanel">

                                        <p>{!! clean($faculty->project ?? '—') !!}</p>
                                    </div>

                                    <!-- Publications -->
                                    <div class="tab-pane fade" id="publications" role="tabpanel">

                                        <p>{!! clean($faculty->publication ?? '—') !!}</p>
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

                            /* ---------- HOD Details from Faculty list ---------- */
                            .hod-details {
                                list-style: none;
                                padding: 0;
                                margin: 0 0 25px;
                                border-top: 1px solid #efefef;
                                border-bottom: 1px solid #efefef;
                            }

                            .hod-details li {
                                padding: 8px 0;
                                display: flex;
                                justify-content: space-between;
                                border-bottom: 1px dashed #e8e8e8;
                            }

                            .hod-details li:last-child {
                                border-bottom: none;
                            }

                            .detail-label {
                                font-weight: 600;
                                color: #333;
                                flex-shrink: 0;
                                font-size: 1rem;
                            }

                            .detail-value {
                                text-align: right;
                                color: #555;
                                font-size: 1rem;
                            }

                            .detail-value a {
                                color: #007bff;
                                font-weight: 500;
                                text-decoration: none;
                            }

                            .detail-value a:hover {
                                text-decoration: underline;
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
