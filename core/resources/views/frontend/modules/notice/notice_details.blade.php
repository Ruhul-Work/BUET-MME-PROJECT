@extends('frontend.layouts.master')

@section('meta')
    MME-BUET | Notice Details
@endsection

@section('content')
    <!-- Breadcumb -->

    <div class="breadcumb-wrapper position-relative "
        data-bg-src="{{ asset('theme/frontend/assets/img/shape/breadcrumb-shep.png') }}">

        <div class="container th-container4">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="breadcumb-content">
                        <h1 class="breadcumb-title">Notice Details</h1>
                        <ul class="breadcumb-menu">
                            <li><a href="{{ route('index') }}">Home</a></li>
                            <li>Notice Details</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="th-blog-wrapper space-top space-extra2-bottom">
        <div class="container">
            <div class="row gy-30 gx-30">

                <div class="col-xl-9 col-lg-8">
                    {{-- Main Container Card --}}
                    <div class="card bg-white border notice-corporate-detail-card">

                        {{-- Top Navigation/Back Button --}}
                        <div class="card-header bg-white border-bottom-0 p-4">
                            <a href="{{ route('notice-board.index') }}"
                                class="btn btn-light text-primary fw-medium rounded-pill">
                                <i class="fas fa-arrow-left me-1"></i> Back to Notice Board
                            </a>
                        </div>

                        {{-- Card Body: Title, Meta, and Content --}}
                        <div class="card-body p-3 ">

                            {{-- Notice Title Section --}}
                            <header class="mb-3">
                                <h1 class="display-6 fw-bold mb-3 text-dark">
                                    {{ $notice->title }}
                                </h1>

                                {{-- Published Date --}}
                                <p class="text-muted lead small mb-0">
                                    <i class="far fa-calendar-alt me-1"></i> Published:
                                    {{ \Carbon\Carbon::parse($notice->notice_date)->format('l, F d, Y') }}
                                </p>
                            </header>



                            {{-- Notice Content --}}
                            <article class="notice-body-corporate mb-5 pt-3">
                                {!! clean($notice->description) !!}
                            </article>

                            {{-- Attachment Footer --}}
                            @if (!empty($notice->file_link))
                                <footer class="pt-4 mt-4 border-top">
                                    <h5 class="fw-semibold text-dark mb-3">
                                        <i class="fas fa-download me-2 text-primary"></i> Download Attachments
                                    </h5>
                                    <a href="{{ asset($notice->file_link) }}" target="_blank" rel="noopener"
                                        class="btn btn-outline-primary fw-semibold">
                                        <i class="fas fa-file-pdf me-2"></i> Click to Download File
                                    </a>
                                </footer>
                            @endif

                        </div> {{-- End card-body --}}
                    </div> {{-- End card --}}
                </div>
                <style>
                    /* Main Card Styling */
                    .notice-corporate-detail-card {
                        border-radius: 10px;

                    }

                    /* Structured Metadata Block */
                    .notice-meta-block {
                        background-color: #f7f9fc;
                        /* Very light background for distinction */
                        border: 1px solid #e9ecef;
                    }

                    /* Content Body Styling */
                    .notice-body-corporate {
                        color: #34495e;
                        /* Corporate dark text */
                        font-size: 1.05rem;
                        line-height: 1.75;
                    }

                    .notice-body-corporate h2 {
                        color: #2c3e50;
                        /* Stronger color for subheadings */
                        margin-top: 2rem;
                        margin-bottom: 1rem;
                        border-bottom: 2px solid #ecf0f1;
                        /* Subtle line under subheadings */
                        padding-bottom: 5px;
                    }

                    .notice-body-corporate p {
                        margin-bottom: 1.5rem;
                    }

                    /* Responsive Image Handling */
                    .notice-body-corporate img {
                        max-width: 100%;
                        height: auto;
                        border-radius: 8px;
                        margin: 20px 0;
                        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
                    }

                    /* Responsive Title Adjustments */
                    @media (max-width: 767px) {
                        .notice-corporate-detail-card .display-6 {
                            font-size: 2rem;
                        }

                        .notice-corporate-detail-card .card-body {
                            padding: 30px !important;
                        }
                    }
                </style>




                <div class="col-xl-3 col-lg-4">
                    <aside class="sidebar-area sidebar-sticky">

                        <div class="widget widget_categories">
                            <h3 class="widget_title">Notice category</h3>
                            <ul>
                                <li>
                                    <a href="{{ route('notice-board.index') }}">
                                        All Notices
                                    </a>
                                    <span><i class="ri-arrow-right-double-line"></i></span>
                                </li>

                                @foreach ($notice_categories as $category)
                                    <li>
                                        <a class="{{ isset($categoryId) && $categoryId == $category->id ? 'active' : '' }}"
                                            href="{{ route('notice-board.index', ['category' => $category->id]) }}">
                                            {{ $category->name }}
                                        </a>
                                        <span><i class="ri-arrow-right-double-line"></i></span>
                                    </li>
                                @endforeach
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
