@extends('frontend.layouts.master')

@section('meta')
   MME-BUET | About Us
@endsection

@section('content')
    <!-- Breadcumb -->

    <div class="breadcumb-wrapper position-relative "
        data-bg-src="{{ asset('theme/frontend/assets/img/shape/breadcrumb-shep.png') }}">

        <div class="container th-container4">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="breadcumb-content">
                        <h1 class="breadcumb-title">About Us</h1>
                        <ul class="breadcumb-menu">
                            <li><a href="{{ route('index') }}">Home</a></li>
                            <li>About Us</li>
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
                    <section class="chancellor-area position-relative">
                        <div class="container">
                            <div class="row align-items-center justify-content-between">
                                <div class="col-xl-5">
                                    <div class="chancellor-thumb">
                                        <img src="{{ asset('theme/frontend/assets/img/head/head.png') }}" alt="image">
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
                                    <div class="chancellor-wrapp">
                                        <div class="chancellor-titlebox title-area">
                                            <span class="sub-title text-anim">Message from the Head</span>
                                            <h2 class="sec-title text-anim2"> Dr. H. M. Mamun Al Rashed
                                            </h2>
                                            <p class="box-text mt-25 wow fadeInUp" data-wow-delay=".4s">Lorem ipsum
                                                dolor sit amet
                                                consectetur adipisicing elit. Dicta inventore ipsa blanditiis sunt. A
                                                iure tempora
                                                laboriosam aliquam consectetur nobis voluptatibus pariatur laudantium
                                                perferendis, fuga illo
                                                similique soluta cum possimus nesciunt hic! Officia ullam incidunt
                                                repellendus architecto
                                                culpa laudantium voluptatum ducimus doloribus blanditiis, reprehenderit
                                                numquam, corporis
                                                atque libero eius illum esse ex aut laboriosam rerum quos recusandae
                                                nemo? Mollitia omnis
                                                dolores accusantium, esse repudiandae minus, possimus autem, odit ad
                                                debitis enim laboriosam
                                                incidunt? Corporis, earum mollitia ab molestias culpa, ratione laborum
                                                temporibus omnis
                                                unde, obcaecati cum neque accusantium officia iure dolor. Corporis odio
                                                neque modi illo
                                                soluta, pariatur voluptatibus provident.</p>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <div class="row gy-60 align-items-center justify-content-center">

                        <!-- Left Image Section -->
                        <div class="col-xl-12">
                            <div class=" text-center text-sm-start wow fadeInLeft" data-wow-delay=".2s">
                                <img src="{{ asset('theme/frontend/assets/img/about/m2.jpg') }}" alt="About">
                            </div>
                        </div>

                        <!-- Right Content Section -->
                        <div class="col-xl-12">
                            <div class="about-content">

                                <div class="title-area">
                                    <span class="sub-title text-anim">Who We Are</span>
                                    <h2 class="sec-title text-anim2">
                                        Pioneering Materials Engineering Since 1952
                                    </h2>

                                    <p class="sec-text mt-25 mb-0 wow fadeInUp" data-wow-delay=".2s">
                                        As one of the founding departments of BUET, the Department of Materials and
                                        Metallurgical Engineering (MME) has been the premier institution for materials
                                        education in Bangladesh for over seven
                                        decades. What began as a focus on metals has evolved into a comprehensive
                                        discipline covering ceramics, polymers,
                                        composites, and advanced nanomaterials.

                                        We are the bridge between fundamental science and practical engineering. From
                                        the steel that supports our infrastructure
                                        to the silicon chips in our devices, MME engineers manipulate the atomic
                                        structure of matter to solve global challenges
                                        in energy, healthcare, and manufacturing.
                                    </p>
                                </div>

                                <div class="about-feature-box">

                                    <div class="about-feature wow fadeInUp" data-wow-delay=".3s">
                                        <span class="box-icon">
                                            <img src="{{ asset('theme/frontend/assets/img/icon/mission.svg') }}"
                                                alt="icon">
                                        </span>
                                        <div class="box-content">
                                            <h3 class="box-title">Mission </h3>
                                            <p class="box-text">
                                                <strong>Mission Our mission is focused on four key pillars:</strong>
                                                <br>
                                                <br>
                                            <ul>
                                                <li><strong>Education:</strong> To provide a world-class educational
                                                    environment for our graduates to pursue careers in academia,
                                                    government,
                                                    or industry.</li>
                                                <li><strong>Research:</strong> To conduct novel and applied research
                                                    that advances the fundamental understanding of materials.</li>
                                                <li><strong>Knowledge Dissemination:</strong> To encourage publishing in
                                                    journals and presenting results in public forums.</li>
                                                <li><strong>Synergy:</strong> To create a friendly, supportive
                                                    environment that allows students, faculty, and staff to succeed
                                                    together.</li>
                                            </ul>
                                            </p>
                                        </div>
                                    </div>

                                    <div class="about-feature wow fadeInUp" data-wow-delay=".4s">
                                        <span class="box-icon">
                                            <img src="{{ asset('theme/frontend/assets/img/icon/vision.svg') }}"
                                                alt="icon">
                                        </span>
                                        <div class="box-content">
                                            <h3 class="box-title">Vision</h3>
                                            <p class="box-text">
                                                Our guiding principles aligned with the strategic vision of BUET.
                                                Vision To be a premier centre of excellence locally and globally for
                                                providing education, performing research, and
                                                driving innovation in materials science and engineering, producing
                                                graduates who are national and international leaders
                                                in the field.
                                            </p>
                                        </div>
                                    </div>

                                </div>



                            </div>
                        </div>

                    </div>
                    <div class="row mt-5 justify-content-center">
                        <div class="col-lg-12">
                            <h2 class="sec-title text-anim2">History & Legacy</h2>
                            <ul class="history">
                                <li style="--accent-color:#41516C">
                                    <div class="date">1952</div>
                                    <div class="title">Department Established</div>
                                    <div class="descr">Established as the Department of Metallurgical Engineering at the
                                        then Ahsanullah
                                        Engineering College (now BUET),
                                        focusing on metals and mining with a vision to advance metallurgical science.
                                    </div>
                                </li>
                                <li style="--accent-color:#af8308">
                                    <div class="date">1961</div>
                                    <div class="title">Advanced Programs Introduced</div>
                                    <div class="descr">Graduate programs (M.Sc. Eng., M.Eng., and Ph.D.) were introduced
                                        to expand research
                                        opportunities and foster advanced
                                        academic excellence.</div>
                                </li>
                                <li style="--accent-color:#E24A68">
                                    <div class="date">1997</div>
                                    <div class="title">Curriculum Transformation</div>
                                    <div class="descr">Recognizing the global shift towards non-metallic materials, the
                                        department was
                                        renamed the Department of Materials and
                                        Metallurgical Engineering. Curriculum expanded to include ceramics, polymers,
                                        and composites.</div>
                                </li>
                                <li style="--accent-color:#1B5F8C">
                                    <div class="date">2017</div>
                                    <div class="title">Capacity Enhancement</div>
                                    <div class="descr">The annual undergraduate intake was raised to 60 students to meet
                                        growing national
                                        demand for materials and
                                        metallurgical engineering professionals.
                                    </div>
                                </li>
                                <li style="--accent-color:#4CADAD">
                                    <div class="date">2020</div>
                                    <div class="title">OBE Implementation</div>
                                    <div class="descr">The department fully adopted Outcome-Based Education (OBE),
                                        aligning its curriculum
                                        with international engineering
                                        standards (Washington Accord) for global recognition.</div>
                                </li>
                                <li style="--accent-color:#b41b29">
                                    <div class="date">Today</div>
                                    <div class="title">Leading Future Innovation</div>
                                    <div class="descr">We stand at the forefront of research in nanotechnology,
                                        biomaterials, and
                                        computational materials science, shaping the
                                        future of materials engineering globally.</div>
                                </li>
                            </ul>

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
        .history {
            --col-gap: 2rem;
            --row-gap: 2rem;
            --line-w: 0.25rem;
            display: grid;
            grid-template-columns: var(--line-w) 1fr;
            grid-auto-columns: max-content;
            column-gap: var(--col-gap);
            list-style: none;
            width: 100%;
            margin-inline: auto;
        }

        /* line */
        .history::before {
            content: "";
            grid-column: 1;
            grid-row: 1 / span 20;
            background: rgb(225, 225, 225);
            border-radius: calc(var(--line-w) / 2);
        }

        /* columns*/

        /* row gaps */
        .history li:not(:last-child) {
            margin-bottom: var(--row-gap);
        }

        /* card */
        .history li {
            grid-column: 2;
            --inlineP: 0.5rem;
            margin-inline: var(--inlineP);
            grid-row: span 2;
            display: grid;
            grid-template-rows: min-content min-content min-content;
        }

        /* date */
        .history li .date {
            --dateH: 3rem;
            height: var(--dateH);
            margin-inline: calc(var(--inlineP) * -1);

            text-align: center;
            background-color: var(--accent-color);

            color: white;
            font-size: 1.25rem;
            font-weight: 700;

            display: grid;
            place-content: center;
            position: relative;

            border-radius: calc(var(--dateH) / 2) 0 0 calc(var(--dateH) / 2);
        }

        /* date flap */
        .history li .date::before {
            content: "";
            width: var(--inlineP);
            aspect-ratio: 1;
            background: var(--accent-color);
            background-image: linear-gradient(rgba(0, 0, 0, 0.2) 100%, transparent);
            position: absolute;
            top: 100%;

            clip-path: polygon(0 0, 100% 0, 0 100%);
            right: 0;
        }

        /* circle */
        .history li .date::after {
            content: "";
            position: absolute;
            width: 2rem;
            aspect-ratio: 1;
            background: rgba(245, 245, 245);
            border: 0.3rem solid var(--accent-color);
            border-radius: 50%;
            top: 50%;

            transform: translate(50%, -50%);
            right: calc(100% + var(--col-gap) + var(--line-w) / 2);
        }

        /* title descr */
        .history li .title,
        .history li .descr {
            background: rgba(245, 245, 245);
            position: relative;
            padding-inline: 1.5rem;
        }

        .history li .title {
            overflow: hidden;
            padding-block-start: 1.5rem;
            padding-block-end: 1rem;
            font-weight: 500;
        }

        .history li .descr {
            padding-block-end: 1.5rem;
            font-weight: 300;
        }

        /* shadows */
        .history li .title::before,
        .history li .descr::before {
            content: "";
            position: absolute;
            width: 90%;
            height: 0.5rem;
            background: rgba(0, 0, 0, 0.5);
            left: 50%;
            border-radius: 50%;
            filter: blur(4px);
            transform: translate(-50%, 50%);
        }

        .history li .title::before {
            bottom: calc(100% + 0.125rem);
        }

        .history li .descr::before {
            z-index: -1;
            bottom: 0.25rem;
        }

        @media (min-width: 40rem) {
            .history {
                grid-template-columns: 1fr var(--line-w) 1fr;
            }

            .history::before {
                grid-column: 2;
            }

            .history li:nth-child(odd) {
                grid-column: 1;
            }

            .history li:nth-child(even) {
                grid-column: 3;
            }

            /* start second card */
            .history li:nth-child(2) {
                grid-row: 2/4;
            }

            .history li:nth-child(odd) .date::before {
                clip-path: polygon(0 0, 100% 0, 100% 100%);
                left: 0;
            }

            .history li:nth-child(odd) .date::after {
                transform: translate(-50%, -50%);
                left: calc(100% + var(--col-gap) + var(--line-w) / 2);
            }

            .history li:nth-child(odd) .date {
                border-radius: 0 calc(var(--dateH) / 2) calc(var(--dateH) / 2) 0;
            }
        }

        .credits {
            margin-top: 1rem;
            text-align: right;
        }

        .credits a {
            color: var(--color);
        }
    </style>
@endsection

@section('script')
@endsection
