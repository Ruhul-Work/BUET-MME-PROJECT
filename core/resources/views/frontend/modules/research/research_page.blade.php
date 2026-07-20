@extends('frontend.layouts.master')

@section('meta')
    MME-BUET | {{ $research->title }}
@endsection

@section('content')
    <!-- Breadcumb -->

    <div class="breadcumb-wrapper position-relative "
        data-bg-src="{{ asset('theme/frontend/assets/img/shape/breadcrumb-shep.png') }}">

        <div class="container th-container4">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="breadcumb-content">
                        <h1 class="breadcumb-title">{{ $research->title }}</h1>
                        <ul class="breadcumb-menu">
                            <li><a href="{{ route('index') }}">Home</a></li>

                            <li>{{ $research->title }}</li>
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
                    <article class="research-page">

                        <header class="research-hero">
                            <h1 class="research-title">
                                {{ $research->research_group }}
                            </h1>
                        </header>

                        @if ($research->images && $research->images->count())
                            <div class="research-media">
                                <div class="research-media-grid">
                                    @foreach ($research->images as $img)
                                        <div class="media-item">
                                            <img src="{{ asset($img->image_url) }}" alt="Research Image">
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <section class="research-block card-style">
                            <h2 class="block-title">Overview</h2>
                            <div class="block-content">
                                {!! clean($research->description) !!}
                            </div>
                        </section>

                        <section class="research-block card-style">
                            <h2 class="block-title">Current Research</h2>
                            <div class="block-content">
                                {!! clean($research->current_works) !!}
                            </div>
                        </section>

                        <section class="research-block accent-background mt-4">
                            <h2 class="block-title">Specialised Equipment & Facilities</h2>
                            <div class="block-content">
                                {!! clean($research->specialised_equipment) !!}
                            </div>
                        </section>

                        <section class="research-block highlight-callout mt-4">
                            <h2 class="block-title">Future Directions</h2>
                            <div class="block-content">
                                {!! clean($research->future_works) !!}
                            </div>
                        </section>

                    </article>
                </div>

                <style>
                    .research-page p {
                        margin: 0 0 1rem 0;
                        line-height: 1.75;
                    }

                    .research-hero {
                        margin-bottom: 40px;
                        padding-bottom: 20px;
                        border-bottom: 2px solid #e2e8f0;

                    }

                    .research-title {
                        font-size: 2.5rem;
                        font-weight: 800;
                        color: #1e3a8a;
                        margin-bottom: 0;
                    }

                    .research-media {
                        margin: 32px 0 48px 0;
                    }

                    .research-media-grid {
                        display: grid;
                        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
                        gap: 20px;
                    }

                    .media-item {
                       text-align: center;
                    }

                    .media-item img {
                        width: 300px;
                        height: auto;
                        /* Fixed height for uniformity */
                        object-fit: cover;
                        display: block;
                        transition: transform .4s ease, filter .4s ease;
                    }

                    .media-item:hover img {
                        transform: scale(1.08) rotate(1deg);

                        filter: brightness(1.05);
                    }

                    .research-block {
                        padding: 30px 0;
                        margin-bottom: 0;

                    }

                    .research-block.card-style {
                        background: #ffffff;
                        padding: 30px;
                        border-radius: 12px;
                        border: 1px solid #f0f4f8;
                        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06), 0 1px 2px rgba(0, 0, 0, 0.04);
                        margin-top: 24px;
                    }

                    .block-title {
                        font-size: 1.6rem;
                        font-weight: 700;
                        color: #0f172a;
                        margin-bottom: 15px;
                        border-left: 4px solid #3b82f6;
                        padding-left: 15px;
                        line-height: 1.2;
                    }

                    .block-content {
                        font-size: 1.05rem;
                        color: #475569;
                    }

                    .research-block.accent-background {
                        background: #fefffc;
                        padding: 35px;
                        border-radius: 12px;
                        border: 1px solid #e2e8f0;
                    }

                    .research-block.accent-background .block-title {
                        border-left-color: #0d9488;

                    }

                    .research-block.highlight-callout {
                        background: #ecfdf5;
                        padding: 40px;
                        border-radius: 14px;
                        border: 2px solid #10b981;
                        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
                    }

                    .research-block.highlight-callout .block-title {
                        font-size: 1.8rem;
                        color: #047857;
                        border-left-color: #047857;
                    }
                </style>

                <div class="col-xl-3 col-lg-4">
                    <aside class="sidebar-area sidebar-sticky">

                        <div class="widget widget_categories  ">
                            <h3 class="widget_title">Research</h3>
                            <ul>
                                @forelse($quickResearches as $item)
                                    <li>
                                        <a class="{{ request()->routeIs('research.page') ? 'active' : '' }}"
                                            href="{{ route('research.page', $item->slug) }}"> {{ $item->title }}</a>
                                        <span><i class="ri-arrow-right-double-line"></i></span>
                                    </li>
                                @empty
                                    <li class="text-muted small">
                                        No other research available
                                    </li>
                                @endforelse

                                @foreach($quickCustomResearches as $customPage)
                                    <li>
                                        <a class="{{ request()->routeIs('research.custom.page') ? 'active' : '' }}"
                                            href="{{ route('research.custom.page', $customPage->slug) }}"> {{ $customPage->menu_title }}</a>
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
