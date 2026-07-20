@extends('frontend.layouts.master')

@section('meta')
    MME-BUET | Home
@endsection

@section('content')
    <!-- Hero Area -->
    <style>

    </style>

    <div class="th-hero-wrapper hero-1" id="hero" style="position: relative;">
        <div class="swiper th-slider" id="heroSlide" data-slider-options='{"effect":"fade"}'>
            <div class="swiper-wrapper">

                @foreach ($banners as $banner)
                    <div class="swiper-slide">
                        <div class="hero-inner">
                            <div class="th-hero-bg" data-bg-src="{{ asset($banner->image) }}">
                            </div>
                            <div class="container th-container2">
                                <div class="row align-items-center">
                                    <div class="col-xxl-8 col-xl-8 col-lg-8">
                                        <div class="hero-style1">
                                            <div class="hero-text-wrap text-start">
                                                <p class=" text-white" data-ani="slideinup" data-ani-delay="0.5s">
                                                    {{ $banner->title }} </p>
                                                <h1 class="hero-title text-white" data-ani="slideinup"
                                                    data-ani-delay="0.3s">
                                                    {{ $banner->sub_title }}
                                                </h1>

                                                <div class="btn-wrap justify-content-start"
                                                    data-ani="slideinup" data-ani-delay="0.8s">
                                                    <a href="{{ route('prospective.student') }}" class="th-btn white-hover th-icon"> Prospective Student</a>
                                                    <a href="https://dev.bintelbd.com/mme/academic-category/undergraduate-program" class="th-btn style-border1 th-icon white-hover">View Program</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>

            <div class="slider-pagination-container-overlay container th-container2">
                <div class="slider-pagination" style="transform: translateY(20px);"></div>
            </div>
        </div>

        <!-- Static Overlay for News & Events -->
        <div class="hero-static-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 10; pointer-events: none; display: flex; align-items: center;">
            <div class="container th-container2" style="pointer-events: auto;">
                <div class="row align-items-center">
                    <div class="col-xxl-4 col-xl-4 col-lg-4 offset-lg-8 offset-xl-8 offset-xxl-8">
                        <div class="hero-events-list">
                            <h4 class="text-white mb-4 pb-2" style="border-bottom: 1px solid rgba(255,255,255,0.2);">Latest News & Events</h4>
                            <div class="events-scroll-area">
                                @foreach ($events as $event)
                                    <a href="{{ route('news-events.details', Crypt::encrypt($event->id)) }}" class="hero-event-item">
                                        <h6 class="event-title">{{ $event->title }}</h6>
                                        <div class="event-date">
                                            <i class="fa-regular fa-calendar-days me-1"></i> {{ \Carbon\Carbon::parse($event->date)->format('d M, Y') }}
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--======== / Hero Section ========-->
    <div class="feature-sec-1 position-relative overflow-hidden space-bottom">
        <div class="about-shep-2 shape-mockup  d-none d-xxl-block" data-top="19%" data-left="0%">
            <img src="{{ asset('theme/frontend/assets/img/shape/feature-shep-home-1.png') }}" alt="shape">
        </div>
        <div class="container">
            <div class="row gx-10 gy-10">
                <div class="col-xl-4 col-md-6 feature-card_wrapp">
                    <div class="feature-card  wow fadeInUp" data-wow-delay=".2s">
                        <div class="box-icon d-flex align-items-center justify-content-between">
                            <img src="{{ asset('theme/frontend/assets/img/icon/school.png') }}" alt="icon">
                            <h3 class="box-title">ABOUT MME</h3>
                        </div>

                        <p class="box-text style2">The Department of Materials and Metallurgical Engineering (MME) at
                            the Bangladesh University of Engineering and
                            Technology, Dhaka is the only seat of education in the field of materials and
                            metallurgical..</p>
                        <a href="{{ route('about') }}" class="th-btn style-border2 th-icon">Learn More</a>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 feature-card_wrapp">
                    <div class="feature-card wow fadeInUp" data-wow-delay=".4s">
                        <div class="box-icon d-flex align-items-center justify-content-between">
                            <img src="{{ asset('theme/frontend/assets/img/icon/laboratory.png') }}" alt="icon">
                            <h3 class="box-title">RESEARCH</h3>
                        </div>

                        <p class="box-text style2">The faculties of the department perform research activities on
                            diversified topics of national and international importance. Some of the general areas
                            on which current researches have been carried out are as follows..</p>
                        <a href="https://dev.bintelbd.com/mme/research/research-clusters" class="th-btn style-border2 th-icon">Learn More</a>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 feature-card_wrapp">
                    <div class="feature-card wow fadeInUp" data-wow-delay=".6s">
                        <div class="box-icon d-flex align-items-center justify-content-between">
                            <img src="{{ asset('theme/frontend/assets/img/icon/career-path.png') }}" alt="icon">
                            <h3 class="box-title">CAREER</h3>
                        </div>

                        <p class="box-text style2">As a materials science graduate you will have excellent career
                            prospects and will be in demand from a wide range of
                            employers meaning that you will be rewarded accordingly. For example, there are..</p>
                        <a href="{{ route('about.career') }}" class="th-btn style-border2 th-icon">Learn More</a>
                    </div>
                </div>

            </div>
        </div>
    </div>




    <!-- About Area   -->
    <section class="alumni-area position-relative space overflow-hidden">
        <div class="alumni-shape shape-mockup jump-reverse" data-right="2%" data-top="15%">
            <img src="{{ asset('theme/frontend/assets/img/shape/alumni-2-1.png') }}" alt="shape">
        </div>
        <div class="container">
            <div class="row align-items-center gy-40">
                <div class="col-xl-6">
                    <div class="stats-container">
                        <div class="stat-card card-1">
                            <div class="stat-content">
                                <span class="stat-icon">🎓</span>
                                <span class="stat-number">60</span>
                                <span class="stat-label">Undergraduate Seats</span>
                            </div>
                        </div>

                        <div class="stat-card card-2">
                            <div class="stat-content">
                                <span class="stat-icon">🏛️</span>
                                <span class="stat-number">1952</span>
                                <span class="stat-label">Year of Establishment</span>
                            </div>
                        </div>

                        <div class="stat-card card-3">
                            <div class="stat-content">
                                <span class="stat-icon">🔬</span>
                                <span class="stat-number">4</span>
                                <span class="stat-label">Major Material Domains</span>
                            </div>
                        </div>

                        <div class="stat-card card-4">
                            <div class="stat-content">
                                <span class="stat-icon">🌍</span>
                                <span class="stat-number">Global</span>
                                <span class="stat-label">Alumni Footprint Worldwide</span>
                            </div>
                        </div>

                        <div class="stat-card card-5">
                            <div class="stat-content">
                                <span class="stat-icon">🧪</span>
                                <span class="stat-number">12+</span>
                                <span class="stat-label">Active Labs</span>
                            </div>
                        </div>

                        <div class="stat-card card-6">
                            <div class="stat-content">
                                <span class="stat-icon">🏭</span>
                                <span class="stat-number">BRTC</span>
                                <span class="stat-label">Industry Partnership Unit</span>
                            </div>
                        </div>
                    </div>
                    <div class="divider"></div>
                </div>
                <div class="col-xl-6">
                    <div class="ps-xl-5">
                        <div class="title-area">
                            <span class="sub-title text-anim">MME</span>
                            <h2 class="sec-title text-anim2">At a Glance</h2>
                            <p class="sec-text mt-25 wow fadeInUp" data-wow-deelay=".4s">

                                The Department of Materials and Metallurgical Engineering (MME) blends a
                                strong Outcome-Based Education (OBE) system with more than seven decades of
                                academic heritage. Our BAETE-aligned curriculum prepares students to think
                                critically, solve real engineering problems, and become future-ready
                                professionals.



                                <strong class="text-dark d-block mt-2 mb-2">What Defines Us:</strong>

                            <ul class="modern-list mt-2 wow fadeInUp" data-wow-deelay=".4s">
                                <li>⚙️ OBE curriculum aligned with BAETE standards.</li>
                                <li>🎯 Emphasis on 12 core Program Outcomes.</li>
                                <li>🏛️ 70+ years of leadership in Materials & Metallurgical Engineering.</li>
                                <li>👨‍🏫 1:1 faculty advising for every student.</li>
                                <li>📘 Structured 158-credit academic program.</li>
                                <li>🔬 Specialization in Metals, Ceramics, Polymers & Composites.</li>
                            </ul>

                            </p>




                        </div>
                        <div class="btn-container">
                            <a href="{{ route('about.why_mme') }}" class="btn-read-now">
                                Read Now <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </section>


    <style>
        .mme-section {
            font-family: 'Nunito', sans-serif;
            padding: 70px 20px;
            background: #f9fbff;
        }

        .mme-title-area {
            text-align: center;
            margin-bottom: 40px;
        }

        .mme-title-area h2 {
            font-size: 34px;
            font-weight: 800;
            color: #1a2b48;
            margin-bottom: 10px;
        }

        .mme-title-area p {
            max-width: 780px;
            margin: 0 auto;
            font-size: 16px;
            color: #4a5c75;
            line-height: 1.6;
        }

        .mme-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
        }

        @media (max-width: 992px) {
            .mme-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

          @media (max-width: 1199px) {
            .notice-shape {
                display: none;
            }
        }

        @media (max-width: 576px) {
            .mme-grid {
                grid-template-columns: 1fr;
            }
        }

        .mme-card {
            background: #ffffff;
            padding: 28px 22px;
            border-radius: 18px;
            text-align: center;
            border: 1px solid rgba(0, 0, 0, 0.05);
            transition: .3s;
            min-height: 260px;
        }

        .mme-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 26px rgba(0, 0, 0, 0.08);
        }

        .mme-card img {
            width: 70px;
            margin-bottom: 15px;
        }

        .mme-card h3 {
            font-size: 20px;
            font-weight: 700;
            color: #1b2a44;
            margin-bottom: 10px;
        }

        .mme-card p {
            font-size: 15px;
            color: #4c5c74;
            line-height: 1.55;
        }

        /* Pastel background variations */
        .bg-soft-blue {
            background: #e9f7ff;
        }

        .bg-soft-pink {
            background: #ffeef0;
        }

        .bg-soft-purple {
            background: #f2eaff;
        }

        .bg-soft-green {
            background: #e9fff3;
        }

        .bg-soft-yellow {
            background: #fff8e0;
        }

        .bg-soft-cyan {
            background: #e8f9f6;
        }

        .bg-soft-lavender {
            background: #f6f3ff;
        }

        .bg-soft-orange {
            background: #fff2e6;
        }
    </style>

    <!-- <section class="mme-section">
        <div class="container">
            <div class="mme-title-area">
                <h2>Why Study MME</h2>
                <p>
                    ধাতু, সিরামিক, পলিমার ও কম্পোজিট—বস্তুর গঠন থেকে শিল্পপ্রয়োগ পর্যন্ত আধুনিক প্রযুক্তির সব
                    রহস্য উন্মোচন করা
                    হয় MME-তে।
                </p>
            </div>

            <div class="mme-grid">

                <div class="mme-card bg-soft-blue">
                    <img src="{{ asset('theme/frontend/assets/img/icon/atom.png') }}" alt="">
                    <h3>অণু-গঠন</h3>
                    <p>বস্তুর পারমাণবিক বিন্যাস ও ক্রিস্টাল স্ট্রাকচার বুঝে বৈশিষ্ট্য বিশ্লেষণ ও নিয়ন্ত্রণ
                        শেখানো হয়।</p>
                </div>

                <div class="mme-card bg-soft-pink">
                    <img src="{{ asset('theme/frontend/assets/img/icon/heat.png') }}" alt="">
                    <h3>তাপচিকিৎসা</h3>
                    <p>Heat-treatment এবং alloying প্রক্রিয়ায় ধাতুর শক্তি, নমনীয়তা ও স্থায়িত্ব নিয়ন্ত্রণ করা হয়।
                    </p>
                </div>

                <div class="mme-card bg-soft-purple">
                    <img src="{{ asset('theme/frontend/assets/img/icon/lab.png') }}" alt="">
                    <h3>উন্নত ল্যাব সুবিধা</h3>
                    <p>XRD, SEM, OES সহ আধুনিক যন্ত্রপাতিতে বস্তুর গভীর বিশ্লেষণ করা হয়।</p>
                </div>

                <div class="mme-card bg-soft-green">
                    <img src="{{ asset('theme/frontend/assets/img/icon/infrastructure.png') }}" alt="">
                    <h3>ইন্ডাস্ট্রি ও প্রকল্প</h3>
                    <p>পদ্মা সেতু, রূপপুর, মেট্রোরেলসহ দেশের বড় প্রকল্পে MME দক্ষতা ব্যবহৃত হয়েছে।</p>
                </div>

                <div class="mme-card bg-soft-yellow">
                    <img src="{{ asset('theme/frontend/assets/img/icon/earth.png') }}" alt="">
                    <h3>আন্তর্জাতিক ক্যারিয়ার</h3>
                    <p>MIT, NASA, Google-এ MME গ্র্যাজুয়েটদের গবেষণা ও চাকরির সুযোগ রয়েছে।</p>
                </div>

                <div class="mme-card bg-soft-cyan">
                    <img src="{{ asset('theme/frontend/assets/img/icon/environmental.png') }}" alt="">
                    <h3>সবুজ প্রযুক্তি</h3>
                    <p>Green steel, hydrogen tech ও recycling প্রযুক্তিতে গবেষণার সুযোগ।</p>
                </div>

                <div class="mme-card bg-soft-lavender">
                    <img src="{{ asset('theme/frontend/assets/img/icon/processing.png') }}" alt="">
                    <h3>বহুবিধ পদার্থ</h3>
                    <p>ধাতু, সিরামিক, পলিমার ও কম্পোজিট—সব ধরনের বস্তুর ব্যবহার ও প্রয়োগ শেখানো হয়।</p>
                </div>

                <div class="mme-card bg-soft-orange">
                    <img src="{{ asset('theme/frontend/assets/img/icon/find.png') }}" alt="">
                    <h3>গবেষণা ও উদ্ভাবন</h3>
                    <p>নতুন উপাদান ডিজাইন, সিমুলেশন ও ফাংশনাল ম্যাটেরিয়াল গবেষণায় গুরুত্ব।</p>
                </div>



            </div>
        </div>
    </section> -->



    <!-- notice section -->
    <!-- <section class="faq-area-1 position-relative overflow-hidden">

        <div class="faq-shape3 movingX shape-mockup" data-bottom="0%" data-right="2%">
            <img src="{{ asset('theme/frontend/assets/img/icon/notice.png') }}" alt="shape">
        </div>
        <div class="ripple-shape d-none d-xl-block">
            <span class="ripple-1"></span>
            <span class="ripple-2"></span>
            <span class="ripple-3"></span>
            <span class="ripple-4"></span>
            <span class="ripple-5"></span>
        </div>
        <div class="container">
            <div class="row gy-30 gx-30 align-items-center justify-content-center">
                <div class="col-md-4">
                    <div class="noticeboard-image notice-shape text-center">
                        <img src="{{ asset('theme/frontend/assets/img/banner/notice-text.png') }}" alt="Notice Board">
                    </div>
                </div>
                <div class="col-xl-8 col-md-12 col-sm-12 ">
                    <div class="notice-container">

                        <header class="notice-header d-flex align-items-center justify-content-between">
                            <div>
                                <h3 class="fw-bold  text-white mb-1"><i class="fas fa-newspaper me-2"></i> Notice
                                    Board
                                </h3>
                                <p class="mb-0 text-white-50 small">Stay Updated with Latest Announcements and
                                    Important
                                    Information</p>
                            </div>
                            <div class="header-icon d-none d-md-block">
                                <i class="fas fa-bell"></i>
                            </div>
                        </header>

                        @php
                            use Illuminate\Support\Str;
                            function tabId($prefix, $name, $id)
                            {
                                return $prefix . '-' . Str::slug($name) . '-' . $id;
                            }
                        @endphp

                        <ul class="nav nav-tabs nav-fill" id="noticeTabs" role="tablist">

                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="all-tab" data-bs-toggle="tab"
                                    data-bs-target="#all" type="button" role="tab" aria-controls="all"
                                    aria-selected="true">
                                    <i class="fas fa-list"></i> All
                                </button>
                            </li>


                            @foreach ($notice_categories as $index => $cat)
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="{{ tabId('cat', $cat->name, $cat->id) }}-tab"
                                        data-bs-toggle="tab" data-bs-target="#{{ tabId('cat', $cat->name, $cat->id) }}"
                                        type="button" role="tab"
                                        aria-controls="{{ tabId('cat', $cat->name, $cat->id) }}" aria-selected="false">
                                        {{ $cat->name }}
                                    </button>
                                </li>
                            @endforeach
                        </ul>

                        <div class="tab-content tab-content-area" id="noticeTabsContent">

                            <div class="tab-pane fade show active" id="all" role="tabpanel"
                                aria-labelledby="all-tab">
                                @if ($notices->count())
                                    @foreach ($notices as $notice)
                                        <div class="notice-card {{ $notice->notice_type }}">
                                            <div class="date-box">
                                                <span
                                                    class="date-month">{{ \Carbon\Carbon::parse($notice->notice_date)->format('M') }}</span>
                                                <span
                                                    class="date-day">{{ \Carbon\Carbon::parse($notice->notice_date)->format('d') }}</span>
                                                <span
                                                    class="date-year">{{ \Carbon\Carbon::parse($notice->notice_date)->format('Y') }}</span>
                                            </div>

                                            <div class="notice-content">
                                                <div class="notice-title-row">
                                                    <h5 class="fw-bold {{ $notice->notice_type }}">
                                                        <i class="fas fa-bell notice-icon"></i> {{ $notice->title }}
                                                    </h5>
                                                </div>
                                                <p class="mb-2 text-muted small">{!! clean(\Illuminate\Support\Str::limit($notice->description, 160)) !!}</p>
                                                <a href="{{ route('notice-board.details', Crypt::encrypt($notice->id)) }}" class="notice-link">View Details <i
                                                        class="fas fa-arrow-right ms-1"></i></a>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <p class="text-muted small">No notices found.</p>
                                @endif
                            </div>


                            @foreach ($notice_categories as $index => $cat)
                                <div class="tab-pane fade" id="{{ tabId('cat', $cat->name, $cat->id) }}" role="tabpanel"
                                    aria-labelledby="{{ tabId('cat', $cat->name, $cat->id) }}-tab">

                                    @if ($cat->notice && $cat->notice->count())
                                        @foreach ($cat->notice as $notice)
                                            <div class="notice-card {{ $notice->notice_type }}">
                                                <div class="date-box">
                                                    <span
                                                        class="date-month">{{ \Carbon\Carbon::parse($notice->notice_date)->format('M') }}</span>
                                                    <span
                                                        class="date-day">{{ \Carbon\Carbon::parse($notice->notice_date)->format('d') }}</span>
                                                    <span
                                                        class="date-year">{{ \Carbon\Carbon::parse($notice->notice_date)->format('Y') }}</span>
                                                </div>

                                                <div class="notice-content">
                                                    <div class="notice-title-row">
                                                        <h5 class="fw-bold text-danger">
                                                            <i class="fas fa-bell notice-icon"></i> {{ $notice->title }}
                                                        </h5>
                                                    </div>
                                                    <p class="mb-2 text-muted small">{!! clean(\Illuminate\Support\Str::limit($notice->description, 160)) !!}</p>
                                                    <a href="{{ route('notice-board.details', Crypt::encrypt($notice->id)) }}" class="notice-link">View Details <i
                                                            class="fas fa-arrow-right ms-1"></i></a>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <p class="text-muted small">No notices in this category.</p>
                                    @endif

                                </div>
                            @endforeach
                        </div>

                        <div class="btn-container">
                            <a href="{{ route('notice-board.index') }}" class="btn-see-all">
                                See All Notices <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </section> -->

    <section class="faq-area-1 position-relative overflow-hidden">
        <div class="faq-shape3 movingX shape-mockup" data-bottom="0%" data-right="2%">
            <img src="{{ asset('theme/frontend/assets/img/icon/notice.png') }}" alt="shape">
        </div>
        <div class="ripple-shape d-none d-xl-block">
            <span class="ripple-1"></span>
            <span class="ripple-2"></span>
            <span class="ripple-3"></span>
            <span class="ripple-4"></span>
            <span class="ripple-5"></span>
        </div>
        <div class="container">
            <div class="row gy-30 gx-30 justify-content-center">
                <!-- Left Side: Modern Academic Resources (3 cards per row) -->
                <div class="col-xl-7 col-lg-7 col-md-12 order-xl-1 order-lg-1 order-2">
                    <div class="title-area mb-30 text-start">
                        <span class="sub-title text-anim" style="color: var(--primary-light); font-weight: 700; letter-spacing: 1.5px;">ACADEMIC PORTALS</span>
                        <h2 class="sec-title text-anim2" style="font-size: 32px; font-weight: 800; color: #1a2b48; margin-top: 5px;">Resources & Quick Links</h2>
                    </div>

                    <div class="row g-4 academic-resources-wrapper">
                        @php
                            $cardColors = ['card-accent-blue', 'card-accent-violet', 'card-accent-teal', 'card-accent-emerald', 'card-accent-amber', 'card-accent-rose'];
                            $fallbackIcons = ['fa-clock', 'fa-file-pdf', 'fa-graduation-cap', 'fa-award', 'fa-calendar-alt', 'fa-folder-open'];
                        @endphp

                        @foreach ($academicCats as $index => $cat)
                            @php
                                $colorClass = $cardColors[$index % count($cardColors)];
                                $iconClass = $fallbackIcons[$index % count($fallbackIcons)];
                            @endphp
                            <div class="col-xl-4 col-md-4 col-sm-6 col-12">
                                <div class="resource-card {{ $colorClass }}">
                                    <div>
                                        <div class="resource-icon-box">
                                            @if(!empty($cat->icon))
                                                <img src="{{ asset($cat->icon) }}" alt="{{ $cat->title }}" style="width: 32px; height: 32px; object-fit: contain;">
                                            @else
                                                <i class="fas {{ $iconClass }}"></i>
                                            @endif
                                        </div>
                                        <h4 class="resource-card-title">{{ $cat->title }}</h4>
                                        <p class="resource-card-text">{!! clean(\Illuminate\Support\Str::limit(strip_tags($cat->short_description ?? 'Explore ' . $cat->title . ' resources and academic details.'), 85)) !!}</p>
                                    </div>
                                    @php
                                        // Custom URL mapping based on slug
                                        $customUrls = [
                                            'pdf-file-link' => url('/downloads'),
                                            'downloads'     => url('/downloads'),
                                            'pdf'           => url('/downloads'),
                                            'file' => url('/downloads'),
                                            'file-download' => url('/downloads'),
                                            'file-link' => url('/downloads'),
                                            'File-Link' => url('/downloads'),
                                            'File-link' => url('/downloads'),
                                            'syllabus' => url('/downloads'),
                                            'syllabus-pdfs' => url('/downloads'),


                                        ];

                                        // Check if slug exists in custom map, otherwise use default route
                                        $cardUrl = array_key_exists($cat->slug, $customUrls)
                                                    ? $customUrls[$cat->slug]
                                                    : route('academic.category', $cat->slug);
                                    @endphp
                                    <a href="{{ $cardUrl }}" class="resource-card-btn">Explore <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Right Side: Dropdown-Filtered Notice Board (Slim Cards) -->
                <div class="col-xl-5 col-lg-5 col-md-12 order-xl-2 order-lg-2 order-1">
                    <div class="notice-container" style="margin-top: 142px;">
                        <header class="notice-header d-flex align-items-center justify-content-between">
                            <div>
                                <h3 class="fw-bold text-white mb-1"><i class="fas fa-newspaper me-2"></i> Notice Board</h3>
                                <p class="mb-0 text-white-50 small">Stay Updated with Announcements</p>
                            </div>
                            <div class="header-icon d-none d-md-block">
                                <i class="fas fa-bell"></i>
                            </div>
                        </header>

                        @php
                            if (!function_exists('tabId')) {
                                function tabId($prefix, $name, $id)
                                {
                                    return $prefix . '-' . \Illuminate\Support\Str::slug($name) . '-' . $id;
                                }
                            }
                        @endphp

                        <!-- Dropdown Category Filter -->
                        <div class="notice-filter-wrapper">
                            <span class="fw-semibold text-muted small"><i class="fas fa-filter me-1"></i> Filter Category:</span>
                            <select class="form-select w-auto custom-notice-select" id="noticeCategorySelect">
                                <option value="all">All Notices</option>
                                @foreach ($notice_categories as $cat)
                                    <option value="{{ tabId('cat', $cat->name, $cat->id) }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Hidden standard nav-tabs (kept in DOM for fully functional target pane trigger) -->
                        <ul class="nav nav-tabs d-none" id="noticeTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="all-tab" data-bs-toggle="tab"
                                    data-bs-target="#all" type="button" role="tab" aria-controls="all"
                                    aria-selected="true">
                                    All
                                </button>
                            </li>
                            @foreach ($notice_categories as $index => $cat)
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="{{ tabId('cat', $cat->name, $cat->id) }}-tab"
                                        data-bs-toggle="tab" data-bs-target="#{{ tabId('cat', $cat->name, $cat->id) }}"
                                        type="button" role="tab"
                                        aria-controls="{{ tabId('cat', $cat->name, $cat->id) }}" aria-selected="false">
                                        {{ $cat->name }}
                                    </button>
                                </li>
                            @endforeach
                        </ul>

                        <div class="tab-content tab-content-area" id="noticeTabsContent">
                            <!-- ALL tab pane -->
                            <div class="tab-pane fade show active" id="all" role="tabpanel" aria-labelledby="all-tab">
                                @if ($notices->count())
                                    @foreach ($notices as $notice)
                                        <div class="notice-card {{ $notice->notice_type }}">
                                            <div class="date-box">
                                                <span class="date-month">{{ \Carbon\Carbon::parse($notice->notice_date)->format('M') }}</span>
                                                <span class="date-day">{{ \Carbon\Carbon::parse($notice->notice_date)->format('d') }}</span>
                                                <span class="date-year">{{ \Carbon\Carbon::parse($notice->notice_date)->format('Y') }}</span>
                                            </div>

                                            <div class="notice-content">
                                                <div class="notice-title-row">
                                                    <h5 class="fw-bold {{ $notice->notice_type }}">
                                                        <i class="fas fa-bell notice-icon"></i> {{ $notice->title }}
                                                    </h5>
                                                </div>
                                                <a href="{{ route('notice-board.details', Crypt::encrypt($notice->id)) }}" class="notice-link">View Details <i class="fas fa-arrow-right ms-1"></i></a>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <p class="text-muted small">No notices found.</p>
                                @endif
                            </div>

                            <!-- category-specific panes -->
                            @foreach ($notice_categories as $index => $cat)
                                <div class="tab-pane fade" id="{{ tabId('cat', $cat->name, $cat->id) }}" role="tabpanel" aria-labelledby="{{ tabId('cat', $cat->name, $cat->id) }}-tab">
                                    @if ($cat->notice && $cat->notice->count())
                                        @foreach ($cat->notice as $notice)
                                            <div class="notice-card {{ $notice->notice_type }}">
                                                <div class="date-box">
                                                    <span class="date-month">{{ \Carbon\Carbon::parse($notice->notice_date)->format('M') }}</span>
                                                    <span class="date-day">{{ \Carbon\Carbon::parse($notice->notice_date)->format('d') }}</span>
                                                    <span class="date-year">{{ \Carbon\Carbon::parse($notice->notice_date)->format('Y') }}</span>
                                                </div>

                                                <div class="notice-content">
                                                    <div class="notice-title-row">
                                                        <h5 class="fw-bold text-danger">
                                                            <i class="fas fa-bell notice-icon"></i> {{ $notice->title }}
                                                        </h5>
                                                    </div>
                                                    <a href="{{ route('notice-board.details', Crypt::encrypt($notice->id)) }}" class="notice-link">View Details <i class="fas fa-arrow-right ms-1"></i></a>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <p class="text-muted small">No notices in this category.</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <div class="btn-container">
                            <a href="{{ route('notice-board.index') }}" class="btn-see-all">
                                See All Notices <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <div class="about1-area position-relative overflow-hidden space" id="about-sec">
        <div class="about-shep-2 shape-mockup d-none d-xxl-block" data-bottom="0%" data-right="0%">
            <img src="{{ asset('theme/frontend/assets/img/shape/feature-shep-2-home-1.png') }}" alt="shape">
        </div>
        <span class="about-shape-right shape-mockup jump-reverse" data-right="3%" data-top="2%">
            <img src="{{ asset('theme/frontend/assets/img/shape/ab-shape1-2.png') }}" alt="">
        </span>

        <div class="container">
            <div class="about-wrap1 position-relative z-index-2">
                <div class="row gy-60 align-items-center justify-content-center">

                    <!-- Left Image Section -->
                    <div class="col-xl-6">
                        <div class="img-box1">
                            <div class="img1 text-center text-sm-start wow fadeInLeft" data-wow-delay=".2s">
                                <img src="{{ asset('theme/frontend/assets/img/about/1.jpg') }}" alt="About">
                            </div>
                            <div class="img2 wow fadeInUp" data-wow-delay=".3s">
                                <div class="position-relative">
                                    <img class="mb-25" src="{{ asset('theme/frontend/assets/img/about/gate.jpg') }}"
                                        alt="About">
                                </div>
                                <div class="position-relative wow fadeInUp" data-wow-delay=".3s">
                                    <img src="{{ asset('theme/frontend/assets/img/about/2.jpg') }}" alt="About">
                                </div>
                            </div>

                            <div class="about-wrapp">
                                <div class="discount-wrapp">
                                    <div class="logo">
                                        <img src="{{ asset('theme/frontend/assets/img/logo/BUETLogo_White1.png') }}"
                                            alt="img">
                                    </div>
                                    <div class="discount-tag">
                                        <span class="discount-anime">* EST 1952 • 73 Years of Excellence *</span>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Right Content Section -->
                    <div class="col-xl-6">
                        <div class="about-content ms-xxl-4 ps-xxl-2 ms-xl-2">

                            <div class="title-area">
                                <span class="sub-title text-anim">About MME</span>
                                <h2 class="sec-title text-anim2">
                                    Shaping the Future Through the Science of Materials
                                </h2>

                                <p class="sec-text mt-25 mb-0 wow fadeInUp" data-wow-delay=".2s">
                                    Materials & Metallurgical Engineering (MME) explores how the atomic structure,
                                    processing, and properties of materials define the modern world. From stainless
                                    steel
                                    to semiconductor chips, from aircraft alloys to biomedical implants—MME connects
                                    fundamental science with real-world engineering innovation.
                                </p>
                            </div>

                            <div class="about-feature-box">

                                <div class="about-feature wow fadeInUp" data-wow-delay=".3s">
                                    <span class="box-icon">
                                        <img src="{{ asset('theme/frontend/assets/img/icon/ab-users.svg') }}"
                                            alt="icon">
                                    </span>
                                    <div class="box-content">
                                        <h3 class="box-title">Why Materials Matter</h3>
                                        <p class="box-text">
                                            Every era of civilization—Stone Age to Silicon Age—has been defined by
                                            materials. MME empowers students to create, improve, and innovate the
                                            materials
                                            that build industries, technologies, and tomorrow’s world.
                                        </p>
                                    </div>
                                </div>

                                <div class="about-feature wow fadeInUp" data-wow-delay=".4s">
                                    <span class="box-icon">
                                        <img src="{{ asset('theme/frontend/assets/img/icon/ab-message.svg') }}"
                                            alt="icon">
                                    </span>
                                    <div class="box-content">
                                        <h3 class="box-title">A Legacy of Excellence</h3>
                                        <p class="box-text">
                                            Established in 1952, BUET’s MME department has shaped national industries
                                            and
                                            produced graduates working at NASA, MIT, Google, and global research
                                            centers—
                                            leading the next generation of advanced materials innovation.
                                        </p>
                                    </div>
                                </div>

                            </div>

                            <div class="btn-wrap wow fadeInUp" data-wow-delay=".5s">
                                <a href="{{ route('about.history') }}" class="th-btn th-icon">Learn More</a>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>

        <span class="about-shape-left shape-mockup movingX d-none d-xxl-block" data-bottom="0%" data-left="2%">
            <img src="{{ asset('theme/frontend/assets/img/shape/ab-shape1-1.png') }}" alt="">
        </span>
    </div>


    <!-- Partners Area  -->

    <!-- <div class="marquee-area space overflow-hidden">

        <div class="container-fluid p-0">

            <div class="section-title py-5 text-center">
                <span class="sub-title">Partners</span>
                <h3 class="title">Global Linkages & Research Impact</h3>
            </div>

            <div class="swiper th-slider marquee-slider1"
                data-slider-options='{"breakpoints":{"0":{"slidesPerView":"auto"}},"autoplay":{"delay":0,"disableOnInteraction":false},"noSwiping":"true","speed":10000,"spaceBetween":40}'>
                <div class="swiper-wrapper">

                    @foreach ($partners as $partner)
                        <div class="swiper-slide">
                            <a href="{{ $partner->link }}" target="_blank" class="marquee-link">
                                <div class="marquee-card">
                                    <div class="color-masking">
                                        <img src="{{ asset($partner->logo) }}" alt="{{ $partner->name }}">
                                    </div>

                                </div>
                            </a>
                        </div>
                    @endforeach
                    @foreach ($partners as $partner)
                        <div class="swiper-slide">
                            <a href="{{ $partner->link }}" target="_blank" class="marquee-link">
                                <div class="marquee-card">
                                    <div class="color-masking">
                                        <img src="{{ asset($partner->logo) }}" alt="{{ $partner->name }}">
                                    </div>

                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div> -->


    <!-- campus section start  -->
    <section class="campus pos-rel overflow-hidden bg_img z-1 pt-5 pb-200" data-background="assets/img/bg/campus-bg.jpg">
        <div class="section-title py-5 text-center">
            <span class="sub-title">Our Campus Life</span>
            <h3 class="title">Our Campus Life</h3>
        </div>
        <div class="container th-container2">
            <div class="campus-slider mr-set">
                <div class="swiper-wrapper">


                    @foreach ($galleries as $gallery)
                        @foreach ($gallery->images as $img)
                            <div class="swiper-slide">
                                <div class="xb-campus__wrapper pos-rel">
                                    <div class="xb-item--img pos-rel">
                                        <img src="{{ asset($img->image_url) }}" alt="">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endforeach



                </div>
                <div class="swiper-pagination ul_li_center"></div>
            </div>
        </div>
    </section>
    <!-- campus section end  -->



    <section class="event-area-1 position-relative overflow-hidden space" id="event-sec">
        <div class="event-shape shape-mockup d-none d-xxl-block" data-top="0%" data-left="0%">
            <img src="{{ asset('theme/frontend/assets/img/shape/shape-2.png') }}" alt="">
        </div>
        <div class="event-shape jump shape-mockup d-none d-xxl-block" data-bottom="0%" data-left="3%">
            <img src="{{ asset('theme/frontend/assets/img/shape/event-1-1.png') }}" alt="">
        </div>
        <div class="container">
            <div class="row justify-content-lg-between justify-content-center align-items-center">
                <div class="col-lg-8 col-12">
                    <div class="title-area text-center text-lg-start">
                        <span class="sub-title text-anim">STUDENT & ALUMNI</span>
                        <h2 class="sec-title text-anim2">Department News & Events</h2>
                    </div>
                </div>
                <div class="col-auto align-self-end">
                    <div class="sec-btn wow fadeInUp" data-wow-delay=".3s">
                        <a href="{{ route('news-events.index') }}" class="th-btn style-border1 th-icon">Explore All</a>
                    </div>
                </div>
            </div>

            <div class="event-card-wrap">
                <!-- Event 1 -->
                @foreach ($events as $event)
                    <div class="event-card wow fadeInUp" data-wow-delay=".2s">
                        <div class="event-card-img global-img">
                            @foreach ($event->images as $img)
                                <img src="{{ asset($img->image_url) }}" alt="{{ $event->title }}">
                            @endforeach
                            <p class="event-card-tag">
                                <span class="tag-number">{{ \Carbon\Carbon::parse($event->date)->format('d') }}</span>
                                {{ \Carbon\Carbon::parse($event->date)->format('M') }}
                            </p>

                        </div>
                        <div class="event-content">
                            <div class="event-wrapp">
                                <h3 class="box-title text-anim2">
                                    <a
                                        href="{{ route('news-events.details', Crypt::encrypt($event->id)) }}">{{ $event->title }}</a>
                                </h3>
                                <p class="box-text">
                                    {!! clean(Str::limit($event->description, 200)) !!}

                                </p>
                                <div class="blog-meta">
                                    <a class="location" href="#">
                                        <i class="fa-solid fa-location-dot"></i>
                                        {{ $event->location }}</a>
                                    <a class="date" href="#">
                                        <i class="fa-regular fa-calendar-days"></i>
                                        {{ \Carbon\Carbon::parse($event->date)->format('d M, Y') }}
                                    </a>

                                    <a class="time" href="#">
                                        <i class="fa-solid fa-clock"></i>
                                        {{ \Carbon\Carbon::parse($event->time)->format('h:i A') }}
                                    </a>

                                </div>
                            </div>
                            <div class="btn-wrap">
                                <a class="th-btn style-border1 th-icon"
                                    href="{{ route('news-events.details', Crypt::encrypt($event->id)) }}">Details</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection

@section('script')
    <script>
        // Dropdown Notice Filter Trigger
        document.addEventListener('DOMContentLoaded', function() {
            const noticeSelect = document.getElementById('noticeCategorySelect');
            if (noticeSelect) {
                noticeSelect.addEventListener('change', function() {
                    const targetVal = this.value;
                    let targetButton;
                    if (targetVal === 'all') {
                        targetButton = document.getElementById('all-tab');
                    } else {
                        targetButton = document.getElementById(targetVal + '-tab');
                    }
                    if (targetButton) {
                        const tab = new bootstrap.Tab(targetButton);
                        tab.show();
                    }
                });
            }
        });

        const displayList = document.getElementById("displayList");
        const scrollContainer = document.getElementById("scrollContainer");
        let animationId;
        let offset = 0;
        let speed = 0.8;
        let isPaused = false;

        // Function to Load Content from Static HTML
        function loadCategory(category) {
            // 1. Get the source div by ID
            const sourceDiv = document.getElementById(`source-${category}`);
            if (!sourceDiv) return;

            // 2. Get the HTML content
            const content = sourceDiv.innerHTML;

            // 3. Inject into the display list (Duplicate for Loop)
            // We duplicate the content to make the scroll seamless (infinite effect)
            displayList.innerHTML = content + content;
        }

        // Animation Logic
        function startScrolling() {
            if (animationId) cancelAnimationFrame(animationId);

            function step() {
                if (!isPaused) {
                    offset += speed;
                    // Reset when half of the list (one set) is scrolled
                    const singleSetHeight = displayList.scrollHeight / 2;

                    if (offset >= singleSetHeight) {
                        offset = 0;
                    }
                    displayList.style.transform = `translate3d(0, -${offset}px, 0)`;
                }
                animationId = requestAnimationFrame(step);
            }
            animationId = requestAnimationFrame(step);
        }

        // Tab Switching Logic
        window.switchTab = function(category) {
            // Active Button Style
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');

            // Fade effect
            displayList.style.opacity = '0';

            setTimeout(() => {
                // Update Data
                loadCategory(category);

                // Reset Position
                offset = 0;
                displayList.style.transform = `translate3d(0, 0, 0)`;

                // Fade In
                displayList.style.opacity = '1';
            }, 200);
        };

        // Pause interactions
        scrollContainer.addEventListener('mouseenter', () => isPaused = true);
        scrollContainer.addEventListener('mouseleave', () => isPaused = false);
        scrollContainer.addEventListener('touchstart', () => isPaused = true);
        scrollContainer.addEventListener('touchend', () => isPaused = false);

        // Initialize
        loadCategory('undergrad');
        startScrolling();
    </script>



    <script>
        /*------------------------------------------
                                                        = campus-slider
                                                        -------------------------------------------*/
        var slider = new Swiper('.campus-slider', {
            slidesPerView: 3,
            roundLengths: true,
            loop: true,
            spaceBetween: 30,
            centeredSlides: true,
            loopAdditionalSlides: 30,
            speed: 400,
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            autoplay: {
                enabled: true,
                delay: 3000
            },
            breakpoints: {
                '1600': {
                    slidesPerView: 3,
                },
                '1200': {
                    slidesPerView: 3,
                },
                '992': {
                    slidesPerView: 2,
                },
                '768': {
                    slidesPerView: 2,
                },
                '576': {
                    slidesPerView: 1,
                },
                '0': {
                    slidesPerView: 1,
                },
            },
        });
    </script>


    <script>
        const counterElements = document.querySelectorAll('.stat-number');
        const observerOptions = {
            threshold: 0.5
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !entry.target.classList.contains('counted')) {
                    const element = entry.target;
                    const finalValue = element.textContent.trim();

                    // Check if it's text (Global or BRTC) - skip counter for these
                    if (isNaN(parseInt(finalValue.replace(/\D/g, '')))) {
                        element.classList.add('counted');
                        return;
                    }

                    // Extract number from string (e.g., "20+" becomes 20)
                    const numericValue = parseInt(finalValue.replace(/\D/g, ''));
                    const suffix = finalValue.replace(/\d/g, ''); // Get the suffix (like +)

                    // Set duration based on number size - smaller numbers count slower
                    let duration;
                    if (numericValue <= 10) {
                        duration = 2500; // Very slow for small numbers
                    } else if (numericValue <= 30) {
                        duration = 2000; // Slow for medium numbers
                    } else if (numericValue <= 100) {
                        duration = 1800; // Medium speed
                    } else {
                        duration = 2200; // Slower for large numbers like 1952
                    }

                    let current = 0;
                    const startTime = Date.now();

                    const counter = () => {
                        const elapsed = Date.now() - startTime;
                        const progress = Math.min(elapsed / duration, 1);

                        // Easing function for smooth animation
                        const easeProgress = progress < 0.5 ?
                            2 * progress * progress :
                            -1 + (4 - 2 * progress) * progress;

                        current = Math.floor(easeProgress * numericValue);

                        element.textContent = current + suffix;

                        if (progress < 1) {
                            requestAnimationFrame(counter);
                        } else {
                            element.textContent = numericValue + suffix;
                            element.classList.add('counted');
                        }
                    };

                    counter();
                    observer.unobserve(element);
                }
            });
        }, observerOptions);

        counterElements.forEach(el => {
            observer.observe(el);
        });

        document.querySelectorAll('.tab-content').forEach(box => {
            box.addEventListener('wheel', function(e) {
                e.stopPropagation();
            });
        });
    </script>
@endsection
