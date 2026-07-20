@extends('frontend.layouts.master')

@section('meta')
    MME-BUET | Why Study MME
@endsection

@section('content')
    <!-- Breadcumb -->

    <div class="breadcumb-wrapper position-relative "
        data-bg-src="{{ asset('theme/frontend/assets/img/shape/breadcrumb-shep.png') }}">

        <div class="container th-container4">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="breadcumb-content">
                        <h1 class="breadcumb-title">Why Study MME</h1>
                        <ul class="breadcumb-menu">
                            <li><a href="{{ route('index') }}">Home</a></li>
                            <li><a href="{{ route('about') }}">About Us</a></li>
                            <li>Why Study MME</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <style>
        .content-section {
            background: white;
            border-radius: 8px;
            padding: 30px;
            margin-bottom: 30px;
            /* box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); */
        }

        .section-header {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
        }

        .section-icon {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            font-size: 2rem;
            color: white;
            background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
        }

        .section-title {
            font-size: 1.9rem;
            font-weight: 600;
            color: #1f2937;
        }

        .content-text {
            font-size: 1.05rem;
            color: #4b5563;
            line-height: 1.9;
            margin-bottom: 25px;
            text-align: justify;
        }

        .highlight-card {
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            border-left: 4px solid #3b82f6;
            padding: 30px;
            border-radius: 8px;
            margin: 35px 0;
        }

        .highlight-card h3 {
            color: #1e40af;
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }

        .highlight-card h3 i {
            margin-right: 12px;
            font-size: 1.5rem;
        }

        .highlight-card p {
            color: #1e3a8a;
            font-size: 1.05rem;
            line-height: 1.8;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin: 40px 0;
        }

        .feature-card {
            background: #f9fafb;
            padding: 35px 25px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            text-align: center;
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            border-color: #3b82f6;
            box-shadow: 0 8px 16px rgba(59, 130, 246, 0.15);
            transform: translateY(-5px);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
        }

        .feature-card h3 {
            font-size: 1.15rem;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 12px;
        }

        .feature-card p {
            font-size: 0.95rem;
            color: #6b7280;
            line-height: 1.6;
        }

        .impact-section {
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            border-radius: 8px;
            padding: 40px;
            margin: 35px 0;
            border: 2px solid #86efac;
        }

        .impact-section h3 {
            color: #166534;
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }

        .impact-section h3 i {
            margin-right: 12px;
            font-size: 1.8rem;
        }

        .impact-list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .impact-item {
            display: flex;
            align-items: flex-start;
            background: white;
            padding: 20px;
            border-radius: 6px;
            border: 1px solid #bbf7d0;
        }

        .impact-item i {
            color: #10b981;
            font-size: 1.5rem;
            margin-right: 15px;
            margin-top: 2px;
        }

        .impact-item span {
            color: #1f2937;
            font-size: 1rem;
            line-height: 1.6;
        }

        .cta-section {
            background: linear-gradient(135deg, #0f172a 0%, #1e40af 100%);
            color: white;
            padding: 50px;
            border-radius: 8px;
            text-align: center;
            margin: 40px 0;
        }

        .cta-section i {
            font-size: 3.5rem;
            margin-bottom: 20px;
            opacity: 0.9;
        }

        .cta-section h3 {
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .cta-section p {
            font-size: 1.15rem;
            opacity: 0.95;
            max-width: 800px;
            margin: 0 auto 25px;
            line-height: 1.8;
        }

        .quote-section {
            background: white;
            border-left: 5px solid #f59e0b;
            padding: 35px;
            border-radius: 8px;
            margin: 35px 0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .quote-section i {
            font-size: 2.5rem;
            color: #f59e0b;
            margin-bottom: 15px;
        }

        .quote-section p {
            font-size: 1.15rem;
            color: #1f2937;
            font-style: italic;
            line-height: 1.8;
        }

        @media (max-width: 992px) {
            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .impact-list {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .hero-section {
                padding: 60px 0;
            }

            .hero-content h1 {
                font-size: 2rem;
            }

            .hero-content p {
                font-size: 1.1rem;
            }

            .content-section {
                padding: 30px 20px;
            }

            .section-header {
                flex-direction: column;
                text-align: center;
            }

            .section-icon {
                margin-right: 0;
                margin-bottom: 15px;
            }

            .section-title {
                font-size: 1.5rem;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .content-text {
                text-align: left;
            }

            .highlight-card,
            .impact-section,
            .cta-section {
                padding: 25px 20px;
            }
        }

        @media (max-width: 480px) {
            .hero-content h1 {
                font-size: 1.75rem;
            }

            .cta-section h3 {
                font-size: 1.5rem;
            }
        }
    </style>

    <section class="th-blog-wrapper space-top space-extra2-bottom">
        <div class="container">
            <div class="row gx-60">
                <div class="col-xl-9 col-lg-8">

                    <div class="row justify-content-center">
                        <!-- Introduction Section -->
                        <div class="content-section">
                            <div class="section-header">
                                <div class="section-icon">
                                    <i class="ri-time-line"></i>
                                </div>
                                <h2 class="section-title">The Foundation of Human Progress</h2>
                            </div>

                            <p class="content-text">
                                Evolution and advancement of human civilization have always been prompted by the
                                development of new
                                materials. At each and every stage of human development, any kind of application has
                                been elevated
                                only by pursuing relentless effort to develop and upgrade the material. When a material
                                seemed to
                                have given the best of it, finding the next generation of material has always been the
                                biggest
                                concern for scientists and engineers.
                            </p>

                            <p class="content-text">
                                Following this never-ending relentless pursuit of the best material, the world now has
                                entered into
                                the age of science and technology where materials are now being handled at nano-scale
                                level, which
                                has laid the ground for new possibilities for the future.
                            </p>

                            <div class="quote-section">
                                <i class="ri-double-quotes-l"></i>
                                <p>"Just take a minute and look around you. You will discover that everything is built
                                    with some
                                    kind of materials. Whether we step into our home or into a space shuttle, each and
                                    every object
                                    consists of a certain type of material that offers specific properties which we use
                                    for our
                                    benefit."</p>
                            </div>
                        </div>

                        <!-- What is MME Section -->
                        <div class="content-section">
                            <div class="section-header">
                                <div class="section-icon">
                                    <i class="ri-microscope-line"></i>
                                </div>
                                <h2 class="section-title">What is Materials & Metallurgical Engineering?</h2>
                            </div>

                            <p class="content-text">
                                Materials and metallurgical engineering is a highly creative and diversified field of
                                engineering,
                                devoted to reveal the properties of materials by using the principles of physical and
                                natural
                                sciences and then make them suitable for a particular application by optimizing
                                engineering and
                                technological aspects.
                            </p>

                            <div class="highlight-card">
                                <h3><i class="ri-lightbulb-flash-line"></i>The Core Mission</h3>
                                <p>It is the job of a Materials scientist/engineer to find the right material for any
                                    required
                                    property. Hence the properties give the material its value. This is when Materials
                                    and
                                    Metallurgical Engineering comes to play.</p>
                            </div>

                            <p class="content-text">
                                The analyses of materials are done best at atomic level investigations as the greatest
                                discoveries
                                would suggest. Atomic level study of materials discloses the way atoms are arranged in
                                general or
                                under particular circumstances in a material, how they react upon the application of
                                force, heat,
                                environmental variation, electric field, etc., and how their arrangement changes with
                                materials
                                processing.
                            </p>

                            <p class="content-text">
                                Such approach eases the understanding of structure-property relationships and helps to
                                develop new
                                materials for structural, mechanical, electrical, chemical and environmental
                                applications.
                            </p>
                        </div>

                        <!-- Key Features -->
                        <div class="content-section">
                            <div class="section-header">
                                <div class="section-icon">
                                    <i class="ri-star-line"></i>
                                </div>
                                <h2 class="section-title">What Makes MME Unique?</h2>
                            </div>

                            <div class="features-grid">
                                <div class="feature-card">
                                    <div class="feature-icon">
                                        <i class="fa-solid fa-atom-simple"></i>
                                    </div>
                                    <h3>Atomic Level Understanding</h3>
                                    <p>Study materials at the most fundamental level to unlock their true potential and
                                        properties
                                    </p>
                                </div>

                                <div class="feature-card">
                                    <div class="feature-icon">
                                        <i class="ri-palette-line"></i>
                                    </div>
                                    <h3>Highly Creative Field</h3>
                                    <p>Combine creativity with science to design and develop innovative materials for
                                        tomorrow</p>
                                </div>

                                <div class="feature-card">
                                    <div class="feature-icon">
                                        <i class="ri-apps-line"></i>
                                    </div>
                                    <h3>Diverse Applications</h3>
                                    <p>Work across multiple industries from aerospace to biomedical engineering</p>
                                </div>

                                <div class="feature-card">
                                    <div class="feature-icon">
                                        <i class="ri-plant-line"></i>
                                    </div>
                                    <h3>Sustainability Focus</h3>
                                    <p>Develop materials that are economic and environmentally friendly</p>
                                </div>

                                <div class="feature-card">
                                    <div class="feature-icon">
                                        <i class="ri-rocket-line"></i>
                                    </div>
                                    <h3>Breakthrough Innovation</h3>
                                    <p>Push the boundaries of what's possible in all fields of engineering</p>
                                </div>

                                <div class="feature-card">
                                    <div class="feature-icon">
                                        <i class="ri-contrast-drop-2-line"></i>
                                    </div>
                                    <h3>Nano-scale Technology</h3>
                                    <p>Work with cutting-edge nano-materials and emerging technologies</p>
                                </div>
                            </div>
                        </div>

                        <!-- Impact Section -->
                        <div class="content-section">
                            <div class="impact-section">
                                <h3><i class="ri-earth-line"></i>The Impact of Materials Engineering</h3>
                                <div class="impact-list">
                                    <div class="impact-item">
                                        <i class="ri-checkbox-circle-line"></i>
                                        <span>Development of materials and maximization of properties breaks the limit
                                            of any field
                                            of engineering</span>
                                    </div>
                                    <div class="impact-item">
                                        <i class="ri-checkbox-circle-line"></i>
                                        <span>Sets new heights to work on and enables impossible applications</span>
                                    </div>
                                    <div class="impact-item">
                                        <i class="ri-checkbox-circle-line"></i>
                                        <span>Drives innovation in aerospace, energy, electronics, and healthcare</span>
                                    </div>
                                    <div class="impact-item">
                                        <i class="ri-checkbox-circle-line"></i>
                                        <span>Creates sustainable solutions for environmental challenges</span>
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


                        <!-- <div class="widget widget_banner"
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
