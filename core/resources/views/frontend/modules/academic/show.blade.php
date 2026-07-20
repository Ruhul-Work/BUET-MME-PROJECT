@extends('frontend.layouts.master')

@section('meta')
    MME-BUET | {{ $academic->name }}
@endsection

@section('content')
    <!-- Breadcumb -->

    <div class="breadcumb-wrapper position-relative "
        data-bg-src="{{ asset('theme/frontend/assets/img/shape/breadcrumb-shep.png') }}">

        <div class="container th-container4">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="breadcumb-content">
                        <h1 class="breadcumb-title">{{ $academic->name }}</h1>
                        <ul class="breadcumb-menu">
                            <li><a href="{{ route('index') }}">Home</a></li>

                            <li>{{ $academic->name }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <style>
        .section-card {
            background: white;
            border-radius: 8px;
            /* padding: 50px; */
            margin-bottom: 30px;
            /* box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); */
        }

        .section-header {

            margin-bottom: 35px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e9ecef;
        }

        .icon-wrapper {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            font-size: 2rem;
            color: white;
        }

        .icon-career {
            background: #3b82f6;
        }

        .icon-study {
            background: #8b5cf6;
        }

        .icon-scholarship {
            background: #10b981;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 600;
            color: #b41b29;
        }

        .section-text {
            font-size: 1rem;
            color: #4b5563;
            margin-bottom: 30px;
            line-height: 1.8;
        }

        /* Career Cards Grid */
        .career-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin: 35px 0;
        }

        .career-item {
            background: #f9fafb;
            padding: 30px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
        }

        .career-item:hover {
            border-color: #3b82f6;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15);
            transform: translateY(-2px);
        }

        .career-item i {
            font-size: 2.2rem;
            color: #3b82f6;
            margin-bottom: 15px;
            display: block;
        }

        .career-item h3 {
            font-size: 1.15rem;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 8px;
        }

        .career-item p {
            font-size: 0.95rem;
            color: #6b7280;
        }

        /* Info Box */
        .info-box {
            background: #eff6ff;
            border-left: 4px solid #3b82f6;
            padding: 25px;
            border-radius: 6px;
            margin: 30px 0;
        }

        .info-box i {
            color: #3b82f6;
            font-size: 1.3rem;
            margin-right: 10px;
        }

        .info-box strong {
            color: #1e3a8a;
        }

        /* University List */
        .university-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin: 35px 0;
        }

        .university-card {
            background: #faf5ff;
            padding: 25px;
            border-radius: 8px;
            border: 1px solid #e9d5ff;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }

        .university-card:hover {
            border-color: #8b5cf6;
            box-shadow: 0 4px 12px rgba(139, 92, 246, 0.15);
        }

        .university-card i {
            font-size: 2rem;
            color: #8b5cf6;
            margin-right: 18px;
        }

        .university-card span {
            font-size: 1rem;
            color: #1f2937;
            font-weight: 500;
        }

        /* Scholarship List */
        .scholarship-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
            margin: 35px 0;
        }

        .scholarship-item {
            background: #ecfdf5;
            padding: 22px 28px;
            border-radius: 8px;
            border: 1px solid #d1fae5;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }

        .scholarship-item:hover {
            border-color: #10b981;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.15);
        }

        .scholarship-item i {
            font-size: 1.8rem;
            color: #10b981;
            margin-right: 15px;
        }

        .scholarship-item span {
            font-size: 1rem;
            color: #1f2937;
            font-weight: 500;
        }

        /* Contact Section */
        .contact-section {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            color: white;
            padding: 40px;
            border-radius: 8px;
            text-align: center;
            margin-top: 35px;
        }

        .contact-section i {
            font-size: 3rem;
            margin-bottom: 20px;
            opacity: 0.9;
        }

        .contact-section h3 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .contact-section p {
            font-size: 1.05rem;
            opacity: 0.95;
            max-width: 600px;
            margin: 0 auto;
        }


        /* Responsive Design */
        @media (max-width: 992px) {
            .career-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .university-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .top-bar h1 {
                font-size: 2rem;
            }

            .section-card {
                padding: 30px 20px;
            }



            .icon-wrapper {
                margin-right: 0;
                margin-bottom: 15px;
            }

            .career-grid {
                grid-template-columns: 1fr;
            }

            .scholarship-grid {
                grid-template-columns: 1fr;
            }

            .university-card {
                flex-direction: column;
                text-align: center;
            }

            .university-card i {
                margin-right: 0;
                margin-bottom: 10px;
            }

            .scholarship-item {
                flex-direction: column;
                text-align: center;
            }

            .scholarship-item i {
                margin-right: 0;
                margin-bottom: 10px;
            }
        }

        @media (max-width: 480px) {
            .top-bar {
                padding: 40px 0;
            }

            .top-bar h1 {
                font-size: 1.5rem;
            }

            .section-title {
                font-size: 1.5rem;
            }
        }
    </style>
    <section class="th-blog-wrapper space-top space-extra2-bottom">
        <div class="container">
            <div class="row gx-60">
                <div class="col-xl-9 col-lg-8">

                    <div class="row mt-5 justify-content-center">
                        <div class="col-lg-12">

                            <!-- Laboratory Details -->
                            <div class="section-card">

                                <!-- Header -->
                                <div class="section-header">
                                    <h2 class="section-title">{{ $academic->name }}</h2>
                                    <p>Department of Materials and Metallurgical Engineering (MME), BUET</p>

                                </div>

                                @if (!empty($academic->image))
                                    <div class="mb-4">
                                        <img src="{{ asset($academic->image) }}" alt="{{ $academic->name }}"
                                            class="img-fluid rounded-lg"
                                            style="max-width: 100%; height: auto; border-radius: 8px; margin-bottom: 25px;">
                                    </div>
                                @endif

                                {{-- Description --}}
                                @if (!empty($academic->syllabus))
                                    <div>
                                        <h5>Overview</h5>
                                        <p class="section-text">
                                            {!! clean($academic->syllabus) !!}
                                        </p>
                                    </div>
                                @endif
                                {{-- Description --}}
                                @if (!empty($academic->pre_requisites))
                                    <div>
                                        <p class="section-text">
                                            {!! clean($academic->pre_requisites) !!}
                                        </p>
                                    </div>
                                @endif

                            </div>

                        </div>
                    </div>

                </div>




                <div class="col-xl-3 col-lg-4">
                    <aside class="sidebar-area sidebar-sticky">

                        <div class="widget widget_categories  ">
                            <h3 class="widget_title">Academic List</h3>
                            <ul>
                                @forelse($quickacademics as $item)
                                    <li>
                                        <a class="{{ request()->routeIs('academic.show') ? 'active' : '' }}"
                                            href="{{ route('academic.show', $item->slug) }}"> {{ $item->name }}</a>
                                        <span><i class="ri-arrow-right-double-line"></i></span>
                                    </li>
                                @empty
                                    <li class="text-muted small">
                                        No other academics available
                                    </li>
                                @endforelse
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
