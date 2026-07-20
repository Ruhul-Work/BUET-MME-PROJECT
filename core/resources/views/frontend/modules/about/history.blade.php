@extends('frontend.layouts.master')

@section('meta')
    MME-BUET | History & Legacy
@endsection

@section('content')
    <!-- Breadcumb -->

    <div class="breadcumb-wrapper position-relative "
        data-bg-src="{{ asset('theme/frontend/assets/img/shape/breadcrumb-shep.png') }}">

        <div class="container th-container4">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="breadcumb-content">
                        <h1 class="breadcumb-title">History & Legacy</h1>
                        <ul class="breadcumb-menu">
                            <li><a href="{{ route('index') }}">Home</a></li>
                            <li><a href="{{ route('about') }}">About Us</a></li>
                            <li>History & Legacy</li>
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

                    <div class="row mt-5 justify-content-center">
                        <div class="col-lg-12">
                            <!-- <h2 class="sec-title text-anim2">History & Legacy</h2> -->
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
                                <li style="--accent-color:#ff9800">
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
