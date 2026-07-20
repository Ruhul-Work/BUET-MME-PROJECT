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
                                            @if (!empty($headOfDept) && $headOfDept->image)
                                                <img src="{{ asset($headOfDept->image) }}" alt="{{ $headOfDept->name }}">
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
                                                <p class="research-text">{!! clean($headOfDept->research_interest ?? '—') !!}</p>

                                            </div>
                                        </div>

                                        {{-- আপনার style block এখানে রাখুন (একই স্থানে থাকা ঠিক আছে) --}}
                                    </div>
                                </div>
                            </div>
                        </section>



                        <style>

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
                                    @if (!empty($headOfDept))
                                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6">
                                            <div class="professor-card wow fadeInLeft" data-wow-delay=".2s">
                                                <div class="professor-img global-img position-relative">
                                                    <img src="{{ asset($headOfDept->image ?: ($headOfDept->photo ? 'storage/' . $headOfDept->photo : 'path/to/default-image.jpg')) }}"
                                                        alt="professor image">
                                                    @if ($headOfDept->on_leave)
                                                        <span class="badge bg-danger rounded-0 position-absolute"
                                                            style="top: 10px; right: 10px; z-index: 99; padding: 5px 10px; font-size: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.2);">On
                                                            Leave</span>
                                                    @endif
                                                </div>
                                                <div class="professor-content">
                                                    <h3 class="box-title">
                                                        <a
                                                            href="{{ route('people.faculty.details', Crypt::encrypt($headOfDept->id)) }}">{{ $headOfDept->name }}</a>
                                                    </h3>
                                                    <p class="box-text">
                                                        {{ optional($headOfDept->designation)->designation_name ?? 'Head Of The Department' }}
                                                    </p>
                                                    <p class="box-text">Qualification: {{ $headOfDept->education ?? '-' }}
                                                    </p>
                                                    <div class="professor-details">
                                                        <a href="mailto:{{ $headOfDept->email }}"
                                                            class="professor-contact">
                                                            <i class="fa-solid fa-envelope"></i>
                                                            <span>{{ $headOfDept->email ?? '-' }}</span>
                                                        </a>
                                                        <a href="tel:{{ $headOfDept->phone }}" class="professor-contact">
                                                            <i class="fa-solid fa-phone-volume"></i>
                                                            <span>{{ $headOfDept->phone ?? '-' }}</span>
                                                        </a>
                                                    </div>
                                                    @if (
                                                        !empty($headOfDept->facebook) ||
                                                            !empty($headOfDept->linkedin) ||
                                                            !empty($headOfDept->google_scholar) ||
                                                            !empty($headOfDept->researchgate))
                                                        <div class="professor-social d-flex gap-2">
                                                            @if (!empty($headOfDept->facebook))
                                                                <a href="{{ $headOfDept->facebook }}" target="_blank"
                                                                    class="facebook" title="Facebook"><i
                                                                        class="fa-brands fa-facebook-f"></i></a>
                                                            @endif
                                                            @if (!empty($headOfDept->linkedin))
                                                                <a href="{{ $headOfDept->linkedin }}" target="_blank"
                                                                    class="linkedin" title="LinkedIn"><i
                                                                        class="fa-brands fa-linkedin-in"></i></a>
                                                            @endif
                                                            @if (!empty($headOfDept->google_scholar))
                                                                <a href="{{ $headOfDept->google_scholar }}"
                                                                    target="_blank" class="scholar"
                                                                    title="Google Scholar"><i
                                                                        class="fa-solid fa-graduation-cap"></i></a>
                                                            @endif
                                                            @if (!empty($headOfDept->researchgate))
                                                                <a href="{{ $headOfDept->researchgate }}" target="_blank"
                                                                    class="researchgate" title="ResearchGate"><i
                                                                        class="fa-brands fa-researchgate"></i></a>
                                                            @endif
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    @foreach ($allFaculties as $faculty)
                                        @if (!empty($headOfDept) && $headOfDept->id == $faculty->id)
                                            @continue
                                        @endif
                                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6">
                                            <div class="professor-card wow fadeInLeft" data-wow-delay=".2s">
                                                <div class="professor-img global-img position-relative">
                                                    <img src="{{ asset($faculty->image ?: 'path/to/default-image.jpg') }}"
                                                        alt="professor image">
                                                    @if ($faculty->on_leave)
                                                        <span class="badge bg-danger rounded-0 position-absolute"
                                                            style="top: 10px; right: 10px; z-index: 99; padding: 5px 10px; font-size: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.2);">On
                                                            Leave</span>
                                                    @endif
                                                </div>
                                                <div class="professor-content">
                                                    <h3 class="box-title">
                                                        <a
                                                            href="{{ route('people.faculty.details', Crypt::encrypt($faculty->id)) }}">{{ $faculty->name }}</a>
                                                    </h3>
                                                    {{-- Use the relation's field (safe with optional()) --}}
                                                    <p class="box-text">
                                                        {{ optional($faculty->designation)->designation_name ?? '-' }}</p>
                                                    <p class="box-text">Qualification: {{ $faculty->education ?? '-' }}
                                                    </p>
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
                                                    @if (
                                                        !empty($faculty->facebook) ||
                                                            !empty($faculty->linkedin) ||
                                                            !empty($faculty->google_scholar) ||
                                                            !empty($faculty->researchgate))
                                                        <div class="professor-social d-flex gap-2">
                                                            @if (!empty($faculty->facebook))
                                                                <a href="{{ $faculty->facebook }}" target="_blank"
                                                                    class="facebook" title="Facebook"><i
                                                                        class="fa-brands fa-facebook-f"></i></a>
                                                            @endif
                                                            @if (!empty($faculty->linkedin))
                                                                <a href="{{ $faculty->linkedin }}" target="_blank"
                                                                    class="linkedin" title="LinkedIn"><i
                                                                        class="fa-brands fa-linkedin-in"></i></a>
                                                            @endif
                                                            @if (!empty($faculty->google_scholar))
                                                                <a href="{{ $faculty->google_scholar }}" target="_blank"
                                                                    class="scholar" title="Google Scholar"><i
                                                                        class="fa-solid fa-graduation-cap"></i></a>
                                                            @endif
                                                            @if (!empty($faculty->researchgate))
                                                                <a href="{{ $faculty->researchgate }}" target="_blank"
                                                                    class="researchgate" title="ResearchGate"><i
                                                                        class="fa-brands fa-researchgate"></i></a>
                                                            @endif
                                                        </div>
                                                    @endif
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
                                        @if (
                                            !empty($headOfDept) &&
                                                (strtolower(trim($designation->designation_name)) === 'professor' ||
                                                    (isset($headOfDept->designation_id) && $headOfDept->designation_id == $designation->id)))
                                            <div class="col-xl-4">
                                                <div class="professor-card wow fadeInLeft" data-wow-delay=".2s">
                                                    <div class="professor-img global-img position-relative">
                                                        <img src="{{ asset($headOfDept->image ?: ($headOfDept->photo ? 'storage/' . $headOfDept->photo : 'path/to/default-image.jpg')) }}"
                                                            alt="{{ $headOfDept->name }}">
                                                        @if ($headOfDept->on_leave)
                                                            <span class="badge bg-danger rounded-0 position-absolute"
                                                                style="top: 10px; right: 10px; z-index: 99; padding: 5px 10px; font-size: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.2);">On
                                                                Leave</span>
                                                        @endif
                                                    </div>
                                                    <div class="professor-content">
                                                        <h3 class="box-title">
                                                            <a
                                                                href="{{ route('people.faculty.details', Crypt::encrypt($headOfDept->id)) }}">
                                                                {{ $headOfDept->name }}
                                                            </a>
                                                        </h3>
                                                        <p class="box-text">
                                                            {{ optional($headOfDept->designation)->designation_name ?? 'Head Of The Department' }}
                                                        </p>
                                                        <p class="box-text">Qualification:
                                                            {{ $headOfDept->education ?? '-' }}</p>
                                                        <div class="professor-details">
                                                            <a href="mailto:{{ $headOfDept->email }}"
                                                                class="professor-contact">
                                                                <i class="fa-solid fa-envelope"></i>
                                                                <span>{{ $headOfDept->email ?? '-' }}</span>
                                                            </a>
                                                            <a href="tel:{{ $headOfDept->phone }}"
                                                                class="professor-contact">
                                                                <i class="fa-solid fa-phone-volume"></i>
                                                                <span>{{ $headOfDept->phone ?? '-' }}</span>
                                                            </a>
                                                        </div>
                                                        @if (
                                                            !empty($headOfDept->facebook) ||
                                                                !empty($headOfDept->linkedin) ||
                                                                !empty($headOfDept->google_scholar) ||
                                                                !empty($headOfDept->researchgate))
                                                            <div class="professor-social d-flex gap-2">
                                                                @if (!empty($headOfDept->facebook))
                                                                    <a href="{{ $headOfDept->facebook }}" target="_blank"
                                                                        class="facebook" title="Facebook"><i
                                                                            class="fa-brands fa-facebook-f"></i></a>
                                                                @endif
                                                                @if (!empty($headOfDept->linkedin))
                                                                    <a href="{{ $headOfDept->linkedin }}" target="_blank"
                                                                        class="linkedin" title="LinkedIn"><i
                                                                            class="fa-brands fa-linkedin-in"></i></a>
                                                                @endif
                                                                @if (!empty($headOfDept->google_scholar))
                                                                    <a href="{{ $headOfDept->google_scholar }}"
                                                                        target="_blank" class="scholar"
                                                                        title="Google Scholar"><i
                                                                            class="fa-solid fa-graduation-cap"></i></a>
                                                                @endif
                                                                @if (!empty($headOfDept->researchgate))
                                                                    <a href="{{ $headOfDept->researchgate }}"
                                                                        target="_blank" class="researchgate"
                                                                        title="ResearchGate"><i
                                                                            class="fa-brands fa-researchgate"></i></a>
                                                                @endif
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        @forelse ($designation->faculties as $faculty)
                                            @if (!empty($headOfDept) && $headOfDept->id == $faculty->id)
                                                @continue
                                            @endif
                                            <div class="col-xl-4">
                                                <div class="professor-card wow fadeInLeft" data-wow-delay=".2s">
                                                    <div class="professor-img global-img position-relative">
                                                        <img src="{{ asset($faculty->image ?: 'path/to/default-image.jpg') }}"
                                                            alt="{{ $faculty->name }}">
                                                        @if ($faculty->on_leave)
                                                            <span class="badge bg-danger rounded-0 position-absolute"
                                                                style="top: 10px; right: 10px; z-index: 99; padding: 5px 10px; font-size: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.2);">On
                                                                Leave</span>
                                                        @endif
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
                                                        @if (
                                                            !empty($faculty->facebook) ||
                                                                !empty($faculty->linkedin) ||
                                                                !empty($faculty->google_scholar) ||
                                                                !empty($faculty->researchgate))
                                                            <div class="professor-social d-flex gap-2">
                                                                @if (!empty($faculty->facebook))
                                                                    <a href="{{ $faculty->facebook }}" target="_blank"
                                                                        class="facebook" title="Facebook"><i
                                                                            class="fa-brands fa-facebook-f"></i></a>
                                                                @endif
                                                                @if (!empty($faculty->linkedin))
                                                                    <a href="{{ $faculty->linkedin }}" target="_blank"
                                                                        class="linkedin" title="LinkedIn"><i
                                                                            class="fa-brands fa-linkedin-in"></i></a>
                                                                @endif
                                                                @if (!empty($faculty->google_scholar))
                                                                    <a href="{{ $faculty->google_scholar }}"
                                                                        target="_blank" class="scholar"
                                                                        title="Google Scholar"><i
                                                                            class="fa-solid fa-graduation-cap"></i></a>
                                                                @endif
                                                                @if (!empty($faculty->researchgate))
                                                                    <a href="{{ $faculty->researchgate }}"
                                                                        target="_blank" class="researchgate"
                                                                        title="ResearchGate"><i
                                                                            class="fa-brands fa-researchgate"></i></a>
                                                                @endif
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                            @if (empty($headOfDept) ||
                                                    (strtolower(trim($designation->designation_name)) !== 'professor' &&
                                                        (!isset($headOfDept->designation_id) || $headOfDept->designation_id != $designation->id)))
                                                <div class="col-12">
                                                    <p class="text-muted">No faculty found for this designation.</p>
                                                </div>
                                            @endif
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
