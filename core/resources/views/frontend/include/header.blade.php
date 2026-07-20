    <!-- Mobile Menu -->

    <!-- Mobile Menu -->
    <div class="th-menu-wrapper">
        <div class="th-menu-area text-center">
            <button class="th-menu-toggle">
                <i class="fal fa-times text-white"></i>
            </button>

            <div class="mobile-logo">
                <a href="{{ route('index') }}">
                    <img src="{{ image(get_option('logo')) }}" alt="mme-logo">
                </a>
            </div>

            <div class="th-mobile-menu">
                <ul>

                    {{-- ABOUT --}}
                    <li class="menu-item-has-children">
                        <a class="{{ request()->routeIs('about*') ? 'active' : '' }}" href="{{ route('about') }}">
                            ABOUT US
                        </a>
                        <ul class="sub-menu">
                            <li>
                                <a href="{{ route('about.history') }}"
                                    class="{{ request()->routeIs('about.history') ? 'active' : '' }}">
                                    History & Legacy
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('about.career') }}"
                                    class="{{ request()->routeIs('about.career') ? 'active' : '' }}">
                                    Career
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('about.contact') }}"
                                    class="{{ request()->routeIs('about.contact') ? 'active' : '' }}">
                                    Contact Us
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- ACADEMIC --}}
                    <li class="menu-item-has-children">
                        <a href="#">ACADEMIC</a>
                        <ul class="sub-menu">
                            @foreach ($academicCats as $cat)
                                <li class="menu-item-has-children">
                                    <a href="{{ route('academic.category', $cat->slug) }}">
                                        {{ $cat->title }}
                                    </a>

                                    @if ($cat->academics->count())
                                        <ul class="sub-menu">
                                            @foreach ($cat->academics as $academic)
                                                <li>
                                                    <a href="{{ route('academic.show', $academic->slug) }}">
                                                        {{ $academic->name }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </li>

                    {{-- RESEARCH --}}
                    <li class="menu-item-has-children">
                        <a href="#">RESEARCH</a>
                        <ul class="sub-menu">
                            @foreach ($researches as $research)
                                <li>
                                    <a href="{{ route('research.page', $research->slug) }}">
                                        {{ $research->title }}
                                    </a>
                                </li>
                            @endforeach

                            @foreach ($research_page as $page)
                                <li>
                                    <a href="{{ route('research.custom.page', $page->slug) }}">
                                        {{ $page->menu_title }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>

                    {{-- LAB & FACILITIES --}}
                    <li class="menu-item-has-children">
                        <a href="#">LAB & FACILITIES</a>
                        <ul class="sub-menu">
                            @foreach ($lab_pages as $page)
                                <li>
                                    <a href="{{ route('lab.page', $page->id) }}">
                                        {{ $page->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>

                    {{-- PEOPLE --}}
                    <li class="menu-item-has-children">
                        <a href="#">PEOPLE</a>
                        <ul class="sub-menu">
                            <li>
                                <a href="{{ route('people.faculty') }}"
                                    class="{{ request()->routeIs('people.faculty') ? 'active' : '' }}">
                                    Faculty Members
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('people.support_officers') }}"
                                    class="{{ request()->routeIs('people.support_officers') ? 'active' : '' }}">
                                    Support Officers
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('people.support_staff') }}"
                                    class="{{ request()->routeIs('people.support_staff') ? 'active' : '' }}">
                                    Support Staff
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('people.role') }}"
                                    class="{{ request()->routeIs('people.role') ? 'active' : '' }}">
                                    Roles and Responsibilities
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- INDUSTRY SERVICE --}}
                    <li class="menu-item-has-children">
                        <a href="#">INDUSTRY SERVICE</a>
                        <ul class="sub-menu">
                            @foreach ($industry_service as $page)
                                <li>
                                    <a href="{{ route('industry.service.page', $page->slug) }}">
                                        {{ $page->title }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>

                    {{-- DOWNLOADS --}}
                    <li>
                        <a href="{{ route('downloads.index') }}">DOWNLOADS</a>
                    </li>

                </ul>
            </div>
        </div>
    </div>
    <!-- End Mobile Menu -->

    <!-- Header Area -->

    <header class="th-header header-layout1">
        <div class="header-top">
            <div class="container th-container4">
                <div class="row justify-content-center justify-content-lg-between align-items-center gy-2">
                    <div class="col-auto d-none d-lg-block">
                        <div class="header-links">
                            <ul class="header-left-wrap">

                                <li><a href="https://www.buet.ac.bd/web/#/">BUET Home</a></li>
                                <li><a href="http://lib.buet.ac.bd/home/">Library</a></li>
                                <li><a href="https://webmail.buet.ac.bd/">WebMail</a> </li>
                                <li><a href="https://biis.buet.ac.bd/">BIIS Login</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="header-links">
                            <ul class="header-right-wrap">
                                <li><i class="fa-solid fa-user"></i><a
                                        href="{{ route('prospective.student') }}">Prospective Students</a></li>
                                <li><i class="fas fa-comments"></i><a href="{{ route('about.faq') }}">FAQ</a></li>

                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-ticker-bar">
            <div class="container th-container4">
                <div class="ticker-wrapper d-flex align-items-center">
                    <span class="ticker-title"><i class="fa-solid fa-bullhorn me-2"></i>Notice:</span>
                    <marquee behavior="scroll" direction="left" onmouseover="this.stop();" onmouseout="this.start();" class="ticker-marquee">
                        Welcome to the Department of Materials and Metallurgical Engineering (MME), BUET. •
                        @foreach($headerNotices as $notice)
                            {{ $notice->title }} •
                        @endforeach
                    </marquee>
                </div>
            </div>
        </div>
        <div class="header-info d-none d-sm-block">
            <div class="container th-container2">
                <div class="row justify-content-between align-items-center">
                    <div class="col-auto">
                        <div class="header-logo">
                            <a href="{{ route('index') }}">
                                <img src="{{ image(get_option('logo')) }}" alt="MME-BUET">
                            </a>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="header-info-right">
                            <div class="header-info-item">
                                <div class="header-info-icon">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>
                                <div class="header-info-content">
                                    <span class="header-info-text">Address</span>
                                    <h3 class="header-info-title">
                                        <a href="#">{{ get_option('address') }}</a>
                                    </h3>
                                </div>
                            </div>
                            <div class="header-info-item">
                                <div class="header-info-icon">
                                    <i class="fa-solid fa-envelope"></i>
                                </div>
                                <div class="header-info-content">
                                    <span class="header-info-text">Email</span>
                                    <h3 class="header-info-title">
                                        <a href="mailto:{{ get_option('email') }}">{{ get_option('email') }}</a>
                                    </h3>
                                </div>
                            </div>
                            <div class="header-info-item">
                                <div class="header-info-icon">
                                    <i class="fa-solid fa-phone"></i>
                                </div>
                                <div class="header-info-content">
                                    <span class="header-info-text">Phone Number</span>
                                    <h3 class="header-info-title">
                                        <a href="tel:{{ get_option('phone') }}">{{ get_option('phone') }}</a>
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="sticky-wrapper">
            <!-- Main Menu Area -->
            <div class="menu-area">
                <div class="container th-container2">
                    <div class="menu-wrapp">
                        <div class="row align-items-center justify-content-between">
                            <div class="col-auto">
                                <div class="header-left d-flex align-items-center">
                                    <div class="header-logo d-block d-sm-none">
                                        <a href=" {{ route('index') }} ">
                                            <img src="{{ image(get_option('logo')) }}" alt="MME-BUET">
                                        </a>
                                    </div>
                                    <div class="header-button d-none d-sm-block">
                                        <a href="{{ route('about.why_mme') }}" class="th-btn">
                                            WHY STUDY MME
                                            <img src="{{ asset('theme/frontend/assets/img/icon/right-icon.svg') }}"
                                                class="th-arrow" alt="icon">


                                        </a>
                                    </div>
                                    <nav class="main-menu d-none d-xl-block">
                                        <ul>
                                            <li class="menu-item-has-children">
                                                <a class="{{ request()->routeIs('about') ? 'active' : '' }}"
                                                    href="{{ route('about') }}">
                                                    ABOUT US
                                                </a>
                                                <ul class="sub-menu">
                                                    <li><a class="{{ request()->routeIs('about.history') ? 'active' : '' }}"
                                                            href="{{ route('about.history') }}">History & Legacy</a>
                                                    </li>

                                                    <li><a class="{{ request()->routeIs('about.career') ? 'active' : '' }}"
                                                            href="{{ route('about.career') }}">Career</a></li>
                                                    <li><a class="{{ request()->routeIs('about.contact') ? 'active' : '' }}"
                                                            href="{{ route('about.contact') }}">Contact Us</a></li>
                                                </ul>
                                            </li>

                                            <li class="menu-item-has-children">
                                                <a href="#">ACADEMICS</a>

                                                <ul class="sub-menu">
                                                    @foreach ($academicCats as $cat)
                                                        <li class="menu-item-has-children">
                                                            <a href="{{ route('academic.category', $cat->slug) }}">
                                                                {{ $cat->title }}
                                                            </a>

                                                            @if ($cat->academics->count())
                                                                <ul class="sub-menu">
                                                                    @foreach ($cat->academics as $academic)
                                                                        <li>
                                                                            <a
                                                                                href="{{ route('academic.show', $academic->slug) }}">
                                                                                {{ $academic->name }}
                                                                            </a>
                                                                        </li>
                                                                    @endforeach
                                                                </ul>
                                                            @endif
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </li>


                                            <li class="menu-item-has-children">
                                                <a href="#">RESEARCH</a>

                                                <ul class="sub-menu">

                                                    {{-- Research Items --}}
                                                    @foreach ($researches as $research)
                                                        <li>
                                                            <a href="{{ route('research.page', $research->slug) }}">
                                                                {{ $research->title }}
                                                            </a>
                                                        </li>
                                                    @endforeach



                                                    {{-- Research Custom Pages --}}
                                                    @foreach ($research_page as $page)
                                                        <li>
                                                            <a
                                                                href="{{ route('research.custom.page', $page->slug) }}">
                                                                {{ $page->menu_title }}
                                                            </a>
                                                        </li>
                                                    @endforeach

                                                </ul>
                                            </li>


                                            <li class="menu-item-has-children">
                                                <a href="#">LAB & FACILITIES</a>
                                                <ul class="mega-menu mega-menu-content mega-scroll">
                                                    <li>
                                                        <div class="container">
                                                            <div class="row gy-4">
                                                                @foreach ($lab_pages as $page)
                                                                    <div class="col-lg-6">

                                                                        <h3 class="mega-menu-title"><a
                                                                                href="{{ route('lab.page', $page->id) }}">
                                                                                {{ $page->name }}</a></h3>

                                                                    </div>
                                                                @endforeach

                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </li>


                                            <li class="menu-item-has-children">
                                                <a
                                                    class="{{ request()->routeIs('people.faculty') ? 'active' : '' }}">PEOPLE</a>
                                                <ul class="sub-menu">
                                                    <li><a class="{{ request()->routeIs('people.faculty') ? 'active' : '' }}"
                                                            href="{{ route('people.faculty') }}">Faculty Members</a>
                                                    </li>
                                                    <li><a class="{{ request()->routeIs('people.support_officers') ? 'active' : '' }}"
                                                            href="{{ route('people.support_officers') }}">Support Officers</a>
                                                    </li>
                                                    <li><a class="{{ request()->routeIs('people.support_staff') ? 'active' : '' }}"
                                                            href="{{ route('people.support_staff') }}">Support Staff</a>
                                                    </li>
                                                    <li><a class="{{ request()->routeIs('people.role') ? 'active' : '' }}"
                                                            href="{{ route('people.role') }}">Roles and
                                                            Responsibilities</a></li>
                                                </ul>
                                            </li>
                                            <li class="menu-item-has-children">
                                                <a href="#">INDUSTRY SERVICE</a>
                                                <ul class="sub-menu">
                                                    @foreach ($industry_service as $page)
                                                        <li><a
                                                                href="{{ route('industry.service.page', $page->slug) }}">{{ $page->title }}</a>
                                                        </li>
                                                    @endforeach


                                                </ul>
                                            </li>
                                            <li>
                                                <a href="{{ route('downloads.index') }}">DOWNLOADS</a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                            <div class="col-auto ms-lg-auto">
                                <div class="header-button">

                                    <button type="button" class="th-menu-toggle d-inline-block d-xl-none"><i
                                            class="far fa-bars"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- Mobile Menu End -->


    <style>
        ul>li>a.active {
            color: var(--theme-color);
        }
    </style>
