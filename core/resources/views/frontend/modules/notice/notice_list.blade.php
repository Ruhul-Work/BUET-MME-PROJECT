@extends('frontend.layouts.master')

@section('meta')
    MME-BUET | Notice Board
@endsection

@section('content')
    <!-- Breadcumb -->

    <div class="breadcumb-wrapper position-relative "
        data-bg-src="{{ asset('theme/frontend/assets/img/shape/breadcrumb-shep.png') }}">

        <div class="container th-container4">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="breadcumb-content">
                        <h1 class="breadcumb-title">Notice Board</h1>
                        <ul class="breadcumb-menu">
                            <li><a href="{{ route('index') }}">Home</a></li>
                            <li>Notice Board</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Notice List -->
    <section class="th-blog-wrapper space-top space-extra2-bottom">
        <div class="container">
            <div class="row gy-30 gx-30">

                <div class="col-xl-9 col-lg-8">
                    <div class="notice-container">
                        <div class="tab-content-area">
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
                                            <!-- <p class="mb-2 text-muted small">
                                                {!! clean(\Illuminate\Support\Str::limit($notice->description, 160)) !!}
                                            </p> -->
                                            <a href="{{ route('notice-board.details', Crypt::encrypt($notice->id)) }}" class="notice-link">
                                                View Details <i class="fas fa-arrow-right ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                @endforeach

                                <div class="mt-4">{{ $notices->links() }}</div>

                            @else
                                <div class="text-center">
                                    <p class="text-muted">No notices found.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-4">
                    <aside class="sidebar-area sidebar-sticky">

                        <div class="widget widget_categories">
                            <h3 class="widget_title">Notice category</h3>
                            <ul>
                                <li>
                                    <a class="{{ empty($categoryId) ? 'active' : '' }}"
                                        href="{{ route('notice-board.index') }}">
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
