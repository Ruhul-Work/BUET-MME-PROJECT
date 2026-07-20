@extends('frontend.layouts.master')

@section('meta')
    MME-BUET | Prospective Students
@endsection

@section('content')
    <!-- Breadcumb -->

    <div class="breadcumb-wrapper position-relative "
        data-bg-src="{{ asset('theme/frontend/assets/img/shape/breadcrumb-shep.png') }}">

        <div class="container th-container4">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="breadcumb-content">
                        <h1 class="breadcumb-title">Prospective Students</h1>
                        <ul class="breadcumb-menu">
                            <li><a href="{{ route('index') }}">Home</a></li>

                            <li>Prospective Students</li>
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
                    <div class="section-container">
                        <div class="hero-banner">
                            <div class="particles" id="particles"></div>
                            <div class="hero-content">
                                <h1 class="text-white">কেন ম্যাটেরিয়ালস এন্ড মেটালার্জি পড়বেন?</h1>
                                <p class="text-white">যেখানে বিজ্ঞান আর প্রযুক্তি একসাথে এগিয়ে যায়</p>
                            </div>
                        </div>

                        <div class="content-card fade-in">
                            <h2 class="section-title">
                                <span class="icon">🎓</span>
                                একাডেমিক বিষয়
                            </h2>
                            <p class="content-text">
                                আমরা যখন কোনো ইলেকট্রিক্যাল যন্ত্র দেখি, ভাবি ইলেকট্রিক্যাল ইঞ্জিনিয়ারিং। কোনো মেশিন দেখলে
                                ভাবি মেকানিক্যাল ইঞ্জিনিয়ারিং। আর যে সফটওয়্যার আমাদের জীবনকে সহজ করে দেয়, তার পেছনে দেখি
                                কম্পিউটার ইঞ্জিনিয়ারিং। আমরা সবসময় জানতে চাই "এগুলো কীভাবে তৈরি হয়?" কিন্তু "কী দিয়ে
                                তৈরি?" এই প্রশ্নটা খুব কমই করি।
                            </p>
                            <p class="content-text">
                                ম্যাটেরিয়ালস ইঞ্জিনিয়ার হিসেবে আপনি ঠিক এই প্রশ্নটাই করবেন এবং তার উত্তরও খুঁজে বের করবেন।
                                একটু খোঁজ নিলেই বুঝবেন যে, ম্যাটেরিয়ালসের বৈশিষ্ট্য বোঝা এবং সেটা কীভাবে পরিবর্তন করা যায়
                                তা জানা, রোবটিক্স, ইলেকট্রনিক্স বা প্রোগ্রামিংয়ের মতোই আকর্ষণীয়।
                            </p>

                            <div class="key-point">
                                <strong>বিশেষত্ব:</strong> ম্যাটেরিয়ালস সায়েন্স আন্তঃবিভাগীয় একটি ক্ষেত্র। এখানে
                                পদার্থবিজ্ঞান, রসায়ন এবং ইঞ্জিনিয়ারিং একসাথে কাজ করে।
                            </div>
                        </div>

                        <div class="content-card fade-in">
                            <h2 class="section-title">
                                <span class="icon">🌍</span>
                                আন্তঃবিভাগীয় সুবিধা
                            </h2>
                            <p class="content-text">
                                MSE কে অন্যান্য ইঞ্জিনিয়ারিং থেকে আলাদা করে তোলে এর বিশেষ আন্তঃবিভাগীয় প্রকৃতি। MSE
                                গ্র্যাজুয়েটরা ম্যাটেরিয়ালস প্রসেসিং, সিন্থেসিস, ফেব্রিকেশন এবং মাইক্রোস্ট্রাকচার সম্পর্কে
                                ভালো জ্ঞান রাখেন বলে তারা বিশ্বের যেকোনো ইলেকট্রিক্যাল, মেকানিক্যাল বা কেমিক্যাল
                                ইঞ্জিনিয়ারিং বিভাগ থেকে রিসার্চ ফান্ড পেতে পারেন। এটা এমন একটা সুবিধা যা অন্য ইঞ্জিনিয়ারিং
                                শাখার শিক্ষার্থীরা সহজে পান না।
                            </p>

                            <div class="highlight-box">
                                <h3>প্রযুক্তির মূল ভিত্তি</h3>
                                <p>
                                    প্রতিটি প্রযুক্তিগত অগ্রগতি শেষ পর্যন্ত ম্যাটেরিয়ালসের ওপর নির্ভর করে। তাই
                                    ম্যাটেরিয়ালস সায়েন্সে একটি নতুন আবিষ্কার মানে একাধিক প্রযুক্তি ক্ষেত্রে নতুন দিগন্ত
                                    খুলে যাওয়া। প্রযুক্তির কেন্দ্রবিন্দুতে থাকায় ম্যাটেরিয়ালস রিসার্চের জন্য ফান্ডিং
                                    সবসময়ই বেশি থাকে।
                                </p>
                            </div>
                        </div>

                        <div class="content-card fade-in">
                            <h2 class="section-title">
                                <span class="icon">🚀</span>
                                বিদেশে উচ্চশিক্ষার সুযোগ
                            </h2>
                            <p class="content-text">
                                BUET বাংলাদেশের একমাত্র প্রতিষ্ঠান যেখানে ম্যাটেরিয়ালস ইঞ্জিনিয়ারিং পড়ানো হয়, এবং এটি
                                দেশের সবচেয়ে প্রতিযোগিতামূলক প্রোগ্রাম। BUET MME থেকে গ্র্যাজুয়েট হলে বিদেশে একাডেমিক
                                রিসার্চের দরজা খোলা থাকে নিশ্চিতভাবেই।
                            </p>

                            <div class="info-grid">
                                <div class="info-box">
                                    <h4>দ্রুত সাফল্য</h4>
                                    <p>আমাদের অনেক গ্র্যাজুয়েট গ্র্যাজুয়েশনের মাত্র ৬ মাসের মধ্যে বিশ্বের নামকরা
                                        বিশ্ববিদ্যালয়ে স্কলারশিপ পেয়েছেন।</p>
                                </div>
                                <div class="info-box">
                                    <h4>বিশেষ সুবিধা</h4>
                                    <p>একমাত্র ম্যাটেরিয়ালস ইঞ্জিনিয়ারিং প্রোগ্রাম হওয়ায় আপনার ভ্যালু আলাদা এবং চাহিদা
                                        বেশি।</p>
                                </div>
                            </div>
                        </div>

                        <div class="content-card fade-in">
                            <h2 class="section-title">
                                <span class="icon">🔬</span>
                                বিজ্ঞান এবং ইঞ্জিনিয়ারিংয়ের মেলবন্ধন
                            </h2>
                            <p class="content-text">
                                অনেকেই পদার্থবিজ্ঞান বা রসায়নে পড়তে চান, কিন্তু চাকরির বাজার ভেবে ইঞ্জিনিয়ারিং বেছে নেন।
                                MSE হলো সলিড স্টেট ফিজিক্স আর ফিজিক্যাল কেমিস্ট্রির সুন্দর সমন্বয়।
                            </p>
                            <p class="content-text">
                                আপনি যদি মৌলিক বিজ্ঞানের স্বাদ নিতে চান এবং পাশাপাশি ইঞ্জিনিয়ারিংয়ের ক্যারিয়ার সম্ভাবনাও
                                চান, তাহলে ম্যাটেরিয়ালস এন্ড মেটালার্জিক্যাল ইঞ্জিনিয়ারিং আপনার জন্য আদর্শ। কারণ খুব কম
                                ইঞ্জিনিয়ারিং বিষয়ই প্রাকৃতিক বিজ্ঞানের এতটা কাছে।
                            </p>

                            <div class="key-point">
                                <strong>মনে রাখুন:</strong> ম্যাটেরিয়ালস ইঞ্জিনিয়ারিং শুধু একটা বিষয় নয়, এটা ভবিষ্যৎ
                                তৈরির একটা মাধ্যম।
                            </div>
                        </div>

                        <div class="quote-section">
                            <h2>একটি অনন্য সুযোগ</h2>
                            <p>
                                ম্যাটেরিয়ালস ইঞ্জিনিয়ারিং মানে শুধু শেখা নয়, এটা আগামীর প্রযুক্তি তৈরির মূল ভিত্তি স্থাপন
                                করা। BUET MME-তে যোগ দিন এবং এমন একটা যাত্রা শুরু করুন যেখানে আপনার সামনে থাকবে বিশ্বব্যাপী
                                গবেষণা আর শিল্পে অসীম সম্ভাবনা।
                            </p>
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
    <style>
        .hero-banner {
           background: linear-gradient(135deg, #810113 0%, #d3112c 100%);
            border-radius: 20px;
            padding: 3rem 2rem;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
            margin-bottom: 3rem;
            box-shadow: 0 10px 40px rgba(30, 64, 175, 0.2);
        }

        .particles {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: 1;
        }

        .particle {
            position: absolute;
            width: 3px;
            height: 3px;
            background: rgba(255, 255, 255, 0.4);
            border-radius: 50%;
            animation: float 15s infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0) translateX(0);
                opacity: 0;
            }

            10% {
                opacity: 1;
            }

            90% {
                opacity: 1;
            }

            100% {
                transform: translateY(-100px) translateX(50px);
                opacity: 0;
            }
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-banner h1 {
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            animation: fadeInUp 0.8s ease;
        }

        .hero-banner p {
            font-size: 1.2rem;
            opacity: 0.95;
            animation: fadeInUp 0.8s ease 0.2s backwards;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .content-card {
            background: white;
            border-radius: 16px;
            padding: 3rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }


        .content-card:hover::before {
            width: 100%;
            opacity: 0.02;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .icon {
            width: 48px;
            height: 48px;
            background: #eff6ff;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: #3b82f6;
            flex-shrink: 0;
        }

        .content-text {
            font-size: 1.05rem;
            color: #475569;
            margin-bottom: 1.2rem;
            text-align: justify;
        }

        .highlight-box {
            background: linear-gradient(135deg, #2196F3 0%, #024478 100%);
            border-radius: 12px;
            padding: 2.5rem;
            color: white;
            margin: 2rem 0;
            box-shadow: 0 8px 25px rgba(14, 165, 233, 0.2);
        }

        .highlight-box h3 {
            font-size: 1.6rem;
            margin-bottom: 1rem;
            font-weight: 700;
            color: #ffffff;
        }

        .highlight-box p {
            font-size: 1.05rem;
            line-height: 1.8;
            opacity: 0.95;
            color: #ffffff;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }

        .info-box {
            background: #fff4f5;
            padding: 2rem;
            border-radius: 12px;
            border-top: 4px solid #d3112c;
            transition: all 0.3s ease;
        }

        .info-box:hover {
            transform: translateX(8px);
            background: #ffdee2;
            border-top-color: #61030f;
        }

        .info-box h4 {
            font-size: 1.4rem;
            margin-bottom: 0.8rem;
            font-weight: 700;
            color: #1e293b;
        }

        .info-box p {
            font-size: 1rem;
            line-height: 1.7;
            color: #475569;
        }

        .quote-section {
            background: #1e293b;
            color: white;
            padding: 3rem;
            border-radius: 16px;
            text-align: center;
            margin: 3rem 0;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
        }

        .quote-section::before {
            content: '"';
            position: absolute;
            top: -30px;
            left: 30px;
            font-size: 150px;
            opacity: 0.05;
            font-family: Georgia, serif;
            font-weight: bold;
        }

        .quote-section h2 {
            font-size: 2.2rem;
            margin-bottom: 1rem;
            color: #60a5fa;
            font-weight: 700;
        }

        .quote-section p {
            font-size: 1.15rem;
            line-height: 1.9;
            opacity: 0.9;
            max-width: 900px;
            margin: 0 auto;
            color: #ffffff;
        }

        .key-point {
            background: #f0f9ff;
            border-left: 4px solid #3b82f6;
            padding: 1.5rem;
            margin: 1.5rem 0;
            border-radius: 8px;
        }

        .key-point strong {
            color: #1e40af;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .hero-banner {
                padding: 3rem 2rem;
            }

            .hero-banner h1 {
                font-size: 2rem;
            }

            .hero-banner p {
                font-size: 1.1rem;
            }

            .content-card {
                padding: 2rem;
            }

            .section-title {
                font-size: 1.6rem;
                flex-direction: column;
                align-items: flex-start;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }
        }

        .fade-in {
            opacity: 0;
            animation: fadeIn 1s ease forwards;
        }

        @keyframes fadeIn {
            to {
                opacity: 1;
            }
        }
    </style>
@endsection

@section('script')
    <script>
        // Create floating particles
        const particlesContainer = document.getElementById('particles');
        for (let i = 0; i < 25; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            particle.style.left = Math.random() * 100 + '%';
            particle.style.top = Math.random() * 100 + '%';
            particle.style.animationDelay = Math.random() * 15 + 's';
            particle.style.animationDuration = (Math.random() * 10 + 10) + 's';
            particlesContainer.appendChild(particle);
        }

        // Intersection Observer for fade-in animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                    }, index * 150);
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        document.querySelectorAll('.fade-in').forEach(el => {
            observer.observe(el);
        });
    </script>
@endsection
