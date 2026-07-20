@extends('frontend.layouts.master')

@section('meta')
   MME-BUET | Career
@endsection

@section('content')
    <!-- Breadcumb -->

    <div class="breadcumb-wrapper position-relative "
        data-bg-src="{{ asset('theme/frontend/assets/img/shape/breadcrumb-shep.png') }}">

        <div class="container th-container4">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="breadcumb-content">
                        <h1 class="breadcumb-title">Career</h1>
                        <ul class="breadcumb-menu">
                            <li><a href="{{ route('index') }}">Home</a></li>
                            <li><a href="{{ route('about') }}">About Us</a></li>
                            <li>Career</li>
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
            display: flex;
            align-items: center;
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
            font-size: 1.75rem;
            font-weight: 600;
            color: #1f2937;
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

            .section-header {
                flex-direction: column;
                text-align: center;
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
                            <!-- Career Section -->
                            <div class="section-card">
                                <div class="section-header">
                                    <div class="icon-wrapper icon-career">
                                        <i class="ri-briefcase-4-line"></i>
                                    </div>
                                    <h2 class="section-title">Career Prospects</h2>
                                </div>

                                <p class="section-text">
                                    As a materials science graduate from BUET, you will have excellent career prospects and
                                    will be in
                                    demand from a wide range of employers, meaning that you will be rewarded accordingly.
                                    Our graduates
                                    excel in diverse fields and industries worldwide.
                                </p>

                                <div class="career-grid">
                                    <div class="career-item">
                                        <i class="ri-hammer-line"></i>
                                        <h3>Production & Fabrication</h3>
                                        <p>Materials production and manufacturing industries</p>
                                    </div>
                                    <div class="career-item">
                                        <i class="ri-flashlight-line"></i>
                                        <h3>Public Utilities</h3>
                                        <p>Infrastructure and public sector organizations</p>
                                    </div>
                                    <div class="career-item">
                                        <i class="ri-test-tube-line"></i>
                                        <h3>Research & Development</h3>
                                        <p>Innovation and R&D departments</p>
                                    </div>
                                    <div class="career-item">
                                        <i class="ri-discuss-line"></i>
                                        <h3>Consultancy & Design</h3>
                                        <p>Engineering consultancy firms</p>
                                    </div>
                                    <div class="career-item">
                                        <i class="ri-book-open-line"></i>
                                        <h3>Education</h3>
                                        <p>Academic and training institutions</p>
                                    </div>
                                    <div class="career-item">
                                        <i class="ri-line-chart-line"></i>
                                        <h3>Technical Sales & Marketing</h3>
                                        <p>Business development and marketing</p>
                                    </div>
                                </div>

                                <div class="info-box">
                                    <i class="ri-information-line"></i>
                                    <strong>Diverse Career Paths:</strong> The broad base of science and technology in our
                                    programs
                                    allows graduates to compete well for jobs where a specific degree is not required, such
                                    as
                                    accountancy, journalism, computing, civil service, or the armed forces.
                                </div>

                                <p class="section-text">
                                    Since Materials Science is an exciting and continuously developing subject, research is
                                    an important
                                    aspect of the discipline. Many of our best graduates continue at university to study for
                                    higher
                                    degrees such as PhD, or affiliate with university or other research organizations to
                                    conduct
                                    cutting-edge research in various aspects of materials science.
                                </p>
                            </div>

                            <!-- Study Abroad Section -->
                            <div class="section-card">
                                <div class="section-header">
                                    <div class="icon-wrapper icon-study">
                                        <i class="ri-global-line"></i>
                                    </div>
                                    <h2 class="section-title">Study Abroad Opportunities</h2>
                                </div>

                                <p class="section-text">
                                    The well-established reputation of our Materials Science and Engineering program means
                                    we have
                                    strong and fruitful linkage programs with renowned foreign universities. Students with a
                                    good GPA
                                    can apply through the department for higher studies at these prestigious institutions.
                                </p>

                                <div class="university-grid">
                                    <div class="university-card">
                                        <i class="ri-building-2-line"></i>
                                        <span>Catholic University of Leuven, Belgium</span>
                                    </div>
                                    <div class="university-card">
                                        <i class="ri-building-2-line"></i>
                                        <span>Birmingham University, United Kingdom</span>
                                    </div>
                                    <div class="university-card">
                                        <i class="ri-building-2-line"></i>
                                        <span>Hong Kong University</span>
                                    </div>
                                    <div class="university-card">
                                        <i class="ri-building-2-line"></i>
                                        <span>University of Malaya, Malaysia</span>
                                    </div>
                                    <div class="university-card">
                                        <i class="ri-building-2-line"></i>
                                        <span>National University of Singapore</span>
                                    </div>
                                    <div class="university-card">
                                        <i class="ri-building-2-line"></i>
                                        <span>South Korean University of Science & Technology</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Scholarship Section -->
                            <div class="section-card">
                                <div class="section-header">
                                    <div class="icon-wrapper icon-scholarship">
                                        <i class="ri-medal-line"></i>
                                    </div>
                                    <h2 class="section-title">Scholarships & Financial Support</h2>
                                </div>

                                <p class="section-text">
                                    Several scholarships are available for full-time students to support their academic
                                    journey and
                                    research endeavors. These financial opportunities help talented students pursue their
                                    educational
                                    goals without financial constraints.
                                </p>

                                <div class="scholarship-grid">
                                    <div class="scholarship-item">
                                        <i class="ri-user-star-line"></i>
                                        <span>Teaching Assistanceship (TA)</span>
                                    </div>
                                    <div class="scholarship-item">
                                        <i class="ri-flask-line"></i>
                                        <span>Research Assistanceship (RA)</span>
                                    </div>
                                    <div class="scholarship-item">
                                        <i class="ri-file-list-3-line"></i>
                                        <span>BRTC Project Research Assistanceship</span>
                                    </div>
                                    <div class="scholarship-item">
                                        <i class="ri-link"></i>
                                        <span>BUET-KUL Link Programme Fellowship</span>
                                    </div>
                                    <div class="scholarship-item">
                                        <i class="ri-vip-crown-line"></i>
                                        <span>Prime Minister's Scholarship</span>
                                    </div>
                                    <div class="scholarship-item">
                                        <i class="ri-government-line"></i>
                                        <span>University Grants Commission Fellowship</span>
                                    </div>
                                    <div class="scholarship-item">
                                        <i class="ri-award-line"></i>
                                        <span>NST Fellowship</span>
                                    </div>
                                </div>


                            </div>

                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4">
                    <aside class="sidebar-area sidebar-sticky">

                        <div class="widget widget_categories  ">
                            <h3 class="widget_title">About Us</h3>
                            <ul>
                                 <li>
                                    <a class="{{ request()->routeIs('about.why_mme') ? 'active' : '' }}"
                                        href="{{ route('about.why_mme') }}"> Why Study MME?</a>
                                    <span><i class="ri-arrow-right-double-line"></i></span>
                                </li>
                                <li>
                                    <a class="{{ request()->routeIs('about.history') ? 'active' : '' }}"
                                        href="{{ route('about.history') }}"> History</a>
                                    <span><i class="ri-arrow-right-double-line"></i></span>
                                </li>

                                <li>
                                    <a class="{{ request()->routeIs('about.career') ? 'active' : '' }}"
                                        href="{{ route('about.career') }}"> Career</a>
                                    <span><i class="ri-arrow-right-double-line"></i></span>
                                </li>
                                <li>
                                    <a class="{{ request()->routeIs('about.contact') ? 'active' : '' }}"
                                        href="{{ route('about.contact') }}"> Contact Us</a>
                                    <span><i class="ri-arrow-right-double-line"></i></span>
                                </li>
                            </ul>
                        </div>


                        <!-- <div class="widget widget_banner  " data-bg-src="{{ asset('theme/frontend/assets/img/about/mme.jpg') }}" data-overlay="title"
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
