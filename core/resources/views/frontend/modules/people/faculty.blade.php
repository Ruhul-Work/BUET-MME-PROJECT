@extends('frontend.layouts.master')

@section('meta')
    MME-BUET | Faculty Directory
@endsection

@section('content')
    <!-- Breadcumb -->

    <div class="breadcumb-wrapper position-relative "
        data-bg-src="{{ asset('theme/frontend/assets/img/shape/breadcrumb-shep.png') }}">

        <div class="container th-container4">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="breadcumb-content">
                        <h1 class="breadcumb-title">Faculty Directory</h1>
                        <ul class="breadcumb-menu">
                            <li><a href="{{ route('index') }}">Home</a></li>
                            <li>Faculty Directory</li>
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

                    <div class="row  justify-content-center">



                        <section class="chancellor-area border p-4 position-relative">
                            <div class="container">
                                <div class="row align-items-center justify-content-between">
                                    <div class="col-xl-5">
                                        <div class="head-thumb">
                                            @if (!empty($headOfDept) && $headOfDept->photo)
                                                <img src="{{ asset('storage/' . $headOfDept->photo) }}"
                                                    alt="{{ $headOfDept->name }}">
                                            @else
                                                <img src="{{ asset('theme/frontend/assets/img/head/head.png') }}"
                                                    alt="Head">
                                            @endif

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
                                                {{ optional($headOfDept->designation)->designation_name ?? 'Head Of The Department' }}
                                            </span>

                                            <h2 class="sec-title text-anim2">

                                                {{ $headOfDept->name }}

                                            </h2>

                                            <p class="hod-designation">
                                                Proffessor And Head, MME-BUET
                                            </p>

                                            <ul class="hod-details wow fadeInUp" data-wow-delay=".4s">
                                                <li>
                                                    <span class="detail-label">Qualification:</span>
                                                    <span class="detail-value">{{ $headOfDept->education ?? '—' }}</span>
                                                </li>
                                                <li>
                                                    <span class="detail-label">Office:</span>
                                                    <span class="detail-value">{{ $headOfDept->address ?? '—' }}</span>
                                                </li>
                                                <li>
                                                    <span class="detail-label">Phone:</span>
                                                    <span class="detail-value">{{ $headOfDept->phone ?? '—' }}</span>
                                                </li>
                                                <li>
                                                    <span class="detail-label">Email (Office):</span>
                                                    <span class="detail-value">
                                                        @if (!empty($headOfDept->email))
                                                            <a
                                                                href="mailto:{{ $headOfDept->email }}">{{ $headOfDept->email }}</a>
                                                        @else
                                                            —
                                                        @endif
                                                    </span>
                                                </li>
                                                <li>
                                                    <span class="detail-label">Email (Head):</span>
                                                    <span class="detail-value">
                                                       
                                                            <a href="mailto:headmme@mme.buet.ac.bd">headmme@mme.buet.ac.bd</a>
                                                       
                                                    </span>
                                                </li>
                                            </ul>

                                            <div class="hod-research">
                                                <span class="research-label">Research Interest</span>
                                                <p class="research-text">{!! $headOfDept->research_interest ?? '—' !!}</p>

                                            </div>
                                        </div>

                                        {{-- আপনার style block এখানে রাখুন (একই স্থানে থাকা ঠিক আছে) --}}
                                    </div>
                                </div>
                            </div>
                        </section>



                        <style>
                            .nav-container {
                                background: white;
                                border-radius: 10px;
                                padding: 15px;
                                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
                            }

                            .nav-tabs {
                                border-bottom: 2px solid #e9ecef;
                                flex-wrap: wrap;
                            }

                            .nav-tabs .nav-link {
                                color: #6c757d;
                                font-weight: 500;
                                padding: 10px 15px;
                                border: none;
                                border-radius: 8px 8px 0 0;
                                transition: all 0.3s ease;
                                margin-right: 5px;
                                margin-bottom: -2px;
                                background-color: transparent;
                                position: relative;
                                overflow: hidden;
                            }

                            .nav-tabs .nav-link::before {
                                content: '';
                                position: absolute;
                                bottom: 0;
                                left: 0;
                                width: 100%;
                                height: 3px;
                                background: linear-gradient(90deg, #0d6efd, #0dcaf0);
                                transform: scaleX(0);
                                transition: transform 0.3s ease;
                            }

                            .nav-tabs .nav-link:hover {
                                color: #0d6efd;
                                background: linear-gradient(180deg, rgba(13, 110, 253, 0.05), transparent);
                                transform: translateY(-2px);
                            }

                            .nav-tabs .nav-link:hover::before {
                                transform: scaleX(1);
                            }

                            .nav-tabs .nav-link.active {
                                color: #fff;
                                background: linear-gradient(135deg, #0d6efd 0%, #0dcaf0 100%);
                                font-weight: 600;
                                box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
                                transform: translateY(-2px);
                            }

                            .nav-tabs .nav-link.active::before {
                                transform: scaleX(1);
                                background: linear-gradient(90deg, #fff, #fff);
                                height: 4px;
                            }

                            .nav-tabs .nav-link.active::after {
                                content: '';
                                position: absolute;
                                top: 0;
                                left: 0;
                                right: 0;
                                bottom: 0;
                                background: linear-gradient(135deg, rgba(255, 255, 255, 0.2), transparent);
                                pointer-events: none;
                            }

                            .tab-content {
                                background: white;
                                border-radius: 10px;
                                padding: 30px;
                                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
                                margin-top: 30px;
                                min-height: 400px;
                            }


                            /* ---------- SUBTITLE ---------- */
                            .hod-subtitle {
                                display: inline-block;
                                font-size: 0.95rem;
                                font-weight: 600;
                                color: #0066cc;
                                background: #e8f1ff;
                                padding: 6px 16px;
                                border-radius: 40px;
                                margin-bottom: 12px;
                            }

                            /* ---------- NAME & DESIGNATION ---------- */
                            .hod-name {
                                font-size: 1.9rem;
                                font-weight: 700;
                                margin: 10px 0 5px;
                                color: #222;
                            }

                            .hod-designation {
                                font-size: 1.1rem;
                                color: #666;
                                margin-bottom: 25px;
                            }

                            /* ---------- DETAIL LIST ---------- */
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

                            /* ---------- RESEARCH SECTION ---------- */
                            .hod-research {
                                margin-top: 25px;
                            }

                            .research-label {
                                font-weight: 700;
                                color: #0056c7;
                                display: block;
                                margin-bottom: 5px;
                                font-size: 1.05rem;
                            }

                            .research-text {
                                margin: 0;
                                color: #555;
                                line-height: 1.6;
                                font-size: 1rem;
                            }
                        </style>

                    </div>
                    @php
                        use Illuminate\Support\Str;
                        function tabId($prefix, $name, $id)
                        {
                            // slug the name to make valid id attributes
                            return $prefix . '-' . Str::slug($name) . '-' . $id;
                        }
                    @endphp

                    <div class="row mt-5">
                        <div class="nav-container mb-4">
                            <ul class="nav nav-tabs" id="facultyTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="all-tab" data-bs-toggle="tab"
                                        data-bs-target="#all" type="button" role="tab" aria-controls="all"
                                        aria-selected="true">All</button>
                                </li>

                                @foreach ($designations as $designation)
                                    @php
                                        // use the actual field name 'designation_name' consistently
                                        $tabBtnId =
                                            tabId('cat', $designation->designation_name, $designation->id) . '-tab';
                                        $paneId = tabId(
                                            'designation',
                                            $designation->designation_name,
                                            $designation->id,
                                        );
                                    @endphp

                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="{{ $tabBtnId }}" data-bs-toggle="tab"
                                            data-bs-target="#{{ $paneId }}" type="button" role="tab"
                                            aria-controls="{{ $paneId }}" aria-selected="false">
                                            {{ $designation->designation_name }}
                                        </button>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="tab-content" id="facultyTabsContent">
                            {{-- ALL tab pane --}}
                            <div class="tab-pane fade show active" id="all" role="tabpanel" aria-labelledby="all-tab">
                                <div class="row gy-30">
                                    @foreach ($allFaculties as $faculty)
                                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6">
                                            <div class="professor-card wow fadeInLeft" data-wow-delay=".2s">
                                                <div class="professor-img global-img">
                                                    <img src="{{ asset($faculty->image ?: 'path/to/default-image.jpg') }}"
                                                        alt="professor image">
                                                </div>
                                                <div class="professor-content">
                                                    <h3 class="box-title">
                                                        <a
                                                            href="{{ route('people.faculty.details', Crypt::encrypt($faculty->id)) }}">{{ $faculty->name }}</a>
                                                    </h3>
                                                    {{-- Use the relation's field (safe with optional()) --}}
                                                    <p class="box-text">
                                                        {{ optional($faculty->designation)->designation_name ?? '-' }}</p>
                                                    <p class="box-text">Qualification: {{ $faculty->education ?? '-' }}</p>
                                                    <div class="professor-details">
                                                        <a href="mailto:{{ $faculty->email }}" class="professor-contact">
                                                            <i class="fa-solid fa-envelope"></i>
                                                            <span>{{ $faculty->email ?? '-' }}</span>
                                                        </a>
                                                        <a href="tel:{{ $faculty->phone }}" class="professor-contact">
                                                            <i class="fa-solid fa-phone-volume"></i>
                                                            <span>{{ $faculty->phone ?? '-' }}</span>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Individual designation panes --}}
                            @foreach ($designations as $designation)
                                @php
                                    $paneId = tabId('designation', $designation->designation_name, $designation->id);
                                    $tabBtnId = tabId('cat', $designation->designation_name, $designation->id) . '-tab';
                                @endphp

                                <div class="tab-pane fade" id="{{ $paneId }}" role="tabpanel"
                                    aria-labelledby="{{ $tabBtnId }}">
                                    <div class="row gy-30">
                                        @forelse ($designation->faculties as $faculty)
                                            <div class="col-xl-4">
                                                <div class="professor-card wow fadeInLeft" data-wow-delay=".2s">
                                                    <div class="professor-img global-img">
                                                        <img src="{{ asset($faculty->image ?: 'path/to/default-image.jpg') }}"
                                                            alt="{{ $faculty->name }}">
                                                    </div>
                                                    <div class="professor-content">
                                                        <h3 class="box-title">
                                                            <a
                                                                href="{{ route('people.faculty.details', Crypt::encrypt($faculty->id)) }}">
                                                                {{ $faculty->name }}
                                                            </a>

                                                        </h3>
                                                        <p class="box-text">
                                                            {{ optional($faculty->designation)->designation_name ?? '-' }}
                                                        </p>
                                                        <p class="box-text">Qualification:
                                                            {{ $faculty->education ?? '-' }}</p>
                                                        <div class="professor-details">
                                                            <a href="mailto:{{ $faculty->email }}"
                                                                class="professor-contact">
                                                                <i class="fa-solid fa-envelope"></i>
                                                                <span>{{ $faculty->email ?? '-' }}</span>
                                                            </a>
                                                            <a href="tel:{{ $faculty->phone }}"
                                                                class="professor-contact">
                                                                <i class="fa-solid fa-phone-volume"></i>
                                                                <span>{{ $faculty->phone ?? '-' }}</span>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="col-12">
                                                <p class="text-muted">No faculty found for this designation.</p>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            @endforeach
                        </div>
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
                                    <a class="{{ request()->routeIs('people.role') ? 'active' : '' }}" href="{{ route('people.role') }}"> Roles and Responsibilities</a>
                                    <span><i class="ri-arrow-right-double-line"></i></span>
                                </li>
                                <li>
                                    <a class="{{ request()->routeIs('people.staff') ? 'active' : '' }}" href="{{ route('people.staff') }}"> Support Officers & Staff</a>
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
