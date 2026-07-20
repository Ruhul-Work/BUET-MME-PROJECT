@extends('frontend.layouts.master')

@section('meta')
    MME-BUET | FAQs
@endsection

@section('content')
    <!-- Breadcumb -->

    <div class="breadcumb-wrapper position-relative "
        data-bg-src="{{ asset('theme/frontend/assets/img/shape/breadcrumb-shep.png') }}">

        <div class="container th-container4">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="breadcumb-content">
                        <h1 class="breadcumb-title">FAQs</h1>
                        <ul class="breadcumb-menu">
                            <li><a href="{{ route('index') }}">Home</a></li>
                            <li>FAQs</li>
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

                    <div class="faq-content">
                        <div class="faq-wrap">
                            <div class="title-area">
                                <span class="sub-title text-anim">FAQ</span>
                                <h2 class="sec-title text-anim2">Frequently Ask Questions</h2>
                                <p class="box-text mt-20 wow fadeInUp" data-wow-delay=".3s">We are committed to leaving the
                                    world a better place. We pursue new technology, encourage creativity, </p>
                            </div>
                        </div>
                        <div class="faq-box">


                            <div class="faq-wrap1">
                                <div class="accordion" id="faqAccordion">


                                    <div class="accordion-card wow fadeInUp" data-wow-delay=".1s">
                                        <div class="accordion-header" id="collapse-item-1">
                                            <button class="accordion-button " type="button" data-bs-toggle="collapse"
                                                data-bs-target="#collapse-1" aria-expanded="true"
                                                aria-controls="collapse-1">01. Welcome to the World of Materials !</button>
                                        </div>
                                        <div id="collapse-1" class="accordion-collapse collapse show"
                                            aria-labelledby="collapse-item-1" data-bs-parent="#faqAccordion">
                                            <div class="accordion-body">
                                                <p class="faq-text">The field Materials and Metallurgical Engineering is
                                                    related to the science and engineering that involves the discovery and
                                                    design of materials, with an emphasis on solids.

                                                    Our world is a materials world. We name civilisation eras by the
                                                    materials that define them. Think what will happen to our current
                                                    civilisation if I vanish by magic all the three big S’s (i.e., steels,
                                                    silicon and soil) from the world!

                                                    New materials have been among the greatest achievements of every age and
                                                    they have been central to the growth, prosperity, security, and quality
                                                    of life of humans since the beginning of history. It is always new
                                                    materials that open the door to new technologies, whether they are in
                                                    civil, chemical, construction, nuclear, aeronautical, agricultural,
                                                    mechanical, biomedical or electrical engineering.

                                                    Materials scientists and engineers are at the very centre of imagining
                                                    and delivering progress and fulfilling both our basic needs and the most
                                                    exotic dreams….</p>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="accordion-card wow fadeInUp" data-wow-delay=".2s">
                                        <div class="accordion-header" id="collapse-item-2">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapse-2" aria-expanded="false"
                                                aria-controls="collapse-2">02. Undergraduate Programme</button>
                                        </div>
                                        <div id="collapse-2" class="accordion-collapse collapse "
                                            aria-labelledby="collapse-item-2" data-bs-parent="#faqAccordion">
                                            <div class="accordion-body">
                                                <p class="faq-text">The department offers BSc in Materials and Metallurgical
                                                    Engineering degree to its undergraduate students. The courses taught
                                                    under this degree can be found at the right sidebar.
                                                    The course system and evaluation system are explained below.
                                                    From the academic session of 1990-91 the undergraduate curricula at
                                                    Bangladesh University of Engineering and Technology is based on the
                                                    Course System. The rules and regulations of the new system was duly
                                                    published by the Registry Office in a booklet entitled “Report of the
                                                    Committee for Framing Recommendations for Implementation and
                                                    Administration of Course System” which is revised and approved in the
                                                    meeting of the Academic Council held on 7th and 13th September 1993.
                                                    Only the relevant sections of the report are included in this
                                                    information booklet so that students can have a clear understanding
                                                    about the course system.</p>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="accordion-card wow fadeInUp" data-wow-delay=".3s">
                                        <div class="accordion-header" id="collapse-item-3">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapse-3" aria-expanded="false"
                                                aria-controls="collapse-3">03. Postgraduate Programme</button>
                                        </div>
                                        <div id="collapse-3" class="accordion-collapse collapse "
                                            aria-labelledby="collapse-item-3" data-bs-parent="#faqAccordion">
                                            <div class="accordion-body">
                                                <p class="faq-text">The department offers MSc in MME and MSc in Materials
                                                    Science degress for students having Materials Science background and
                                                    Physical Science background respectively.
                                                    Click this link to obtain information about MSc in MME admission
                                                    requirements and Eligibility criteria. In 2004, the department
                                                    introduced the Masters of Philosophy in Materials Science, abbreviated
                                                    as M.Phil. (Mat. Sc.), programme to students with general science and
                                                    non-engineering backgrounds. This is an opportunity for these students
                                                    to have a postgraduate degree in materials science from Bangladesh
                                                    University of Engineering and Technology (BUET), a leading university of
                                                    Bangladesh for education and research in science and engineering. </p>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="accordion-card wow fadeInUp" data-wow-delay=".4s">
                                        <div class="accordion-header" id="collapse-item-4">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapse-4" aria-expanded="false"
                                                aria-controls="collapse-4">04. Class Routines</button>
                                        </div>
                                        <div id="collapse-4" class="accordion-collapse collapse "
                                            aria-labelledby="collapse-item-4" data-bs-parent="#faqAccordion">
                                            <div class="accordion-body">
                                                <p class="faq-text">
                                                    <ul>
                                                        <li><a class="btn btn-info" href="#">Undergraduate Programme</a></li>
                                                        <li><a class="btn btn-info mt-3" href="#">Postgraduate Programme</a></li>
                                                    </ul>
                                                </p>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="accordion-card wow fadeInUp" data-wow-delay=".5s">
                                        <div class="accordion-header" id="collapse-item-5">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapse-5" aria-expanded="false"
                                                aria-controls="collapse-5">05. Academic Sessions</button>
                                        </div>
                                        <div id="collapse-5" class="accordion-collapse collapse "
                                            aria-labelledby="collapse-item-5" data-bs-parent="#faqAccordion">
                                            <div class="accordion-body">
                                                <p class="faq-text">
                                                    <ul>
                                                        <li><a class="btn btn-primary" href="#">Undergraduate Programme July 2025 Term</a></li>
                                                        <li><a class="btn btn-primary mt-3" href="#">Postgraduate Programme April 2025 Semester</a></li>
                                                    </ul>
                                                </p>
                                            </div>
                                        </div>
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


                        {{-- <div class="widget widget_banner  "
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
                        </div> --}}
                    </aside>
                </div>
            </div>
        </div>
    </section>

@endsection

@section('script')
@endsection
