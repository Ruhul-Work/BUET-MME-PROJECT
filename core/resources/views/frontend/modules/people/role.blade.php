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
                        <h1 class="breadcumb-title">Roles and Responsibilities</h1>
                        <ul class="breadcumb-menu">
                            <li><a href="{{ route('index') }}">Home</a></li>
                            <li><a href="{{ route('people.faculty') }}">People</a></li>
                            <li>Roles and Responsibilities</li>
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

                    <div class="row  justify-content-center">


                        <div class="container-cards">
                            <!-- Table Headers (Desktop Only) -->
                            <div class="table-header">
                                <div class="table-header-cell"></div>
                                <div class="table-header-cell">Contact Details</div>
                                <div class="table-header-cell">Office Location</div>
                                <div class="table-header-cell">Phone</div>
                            </div>

                            <!-- Contact List -->
                            <div class="roles-list">

                                <div class="roles-card" aria-label="Head of the Department">
                                    <div class="avatar-wrapper">
                                        <div class="contact-avatar">
                                            <img src="../theme/frontend/assets/img/head/head.png" alt="">
                                        </div>
                                    </div>

                                    <div class="roles-info">
                                        <div class="roles-title">Head of the Department</div>
                                        <div class="roles-name">Professor Dr. H. M. Mamun Al Rashed</div>
                                        <div class="roles-department">Professor and Head</div>
                                    </div>

                                    <div class="office-wrapper">
                                        <div class="office-badge">OAB 246</div>
                                    </div>

                                    <div class="phone-wrapper">
                                        <div class="phone-chip">
                                            <svg class="phone-icon" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                            </svg>
                                            7369, 7332
                                        </div>
                                    </div>
                                </div>

                                <div class="roles-card" aria-label="BPGS Member Secretary">
                                    <div class="avatar-wrapper">
                                        <div class="contact-avatar">
                                            <img src="https://mme.buet.ac.bd/wp-content/uploads/2019/01/Md.Miftaur-Rahman1.jpg"
                                                alt="">
                                        </div>
                                    </div>

                                    <div class="roles-info">
                                        <div class="roles-title">BPGS Member Secretary</div>
                                        <div class="roles-name">Mr. Md. Miftauf Rahman</div>
                                        <div class="roles-department">BPGS Secretariat</div>
                                    </div>

                                    <div class="office-wrapper">
                                        <div class="office-badge">OAB 252</div>
                                    </div>

                                    <div class="phone-wrapper">
                                        <div class="phone-chip">
                                            <svg class="phone-icon" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                            </svg>
                                            7236
                                        </div>
                                    </div>
                                </div>

                                <div class="roles-card" aria-label="Postgraduate Tabulator">
                                    <div class="avatar-wrapper">
                                        <div class="contact-avatar">
                                            <img src="https://mme.buet.ac.bd/wp-content/uploads/2019/01/Dr.-Kazi.-Md.-Shorowordi1.jpg"
                                                alt="">
                                        </div>
                                    </div>

                                    <div class="roles-info">
                                        <div class="roles-title">Postgraduate Tabulator</div>
                                        <div class="roles-name">Professor Dr. Kazi Md. Shorowordi</div>
                                        <div class="roles-department">Postgraduate Office</div>
                                    </div>

                                    <div class="office-wrapper">
                                        <div class="office-badge">OAB 246</div>
                                    </div>

                                    <div class="phone-wrapper">
                                        <div class="phone-chip">
                                            <svg class="phone-icon" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                            </svg>
                                            7001
                                        </div>
                                    </div>
                                </div>

                                <div class="roles-card" aria-label="BUGS Member Secretary">
                                    <div class="avatar-wrapper">
                                        <div class="contact-avatar">
                                            <img src="https://mme.buet.ac.bd/wp-content/uploads/2018/11/Ms.-Takian-Fakhrul1.jpg"
                                                alt="">
                                        </div>
                                    </div>

                                    <div class="roles-info">
                                        <div class="roles-title">BUGS Member Secretary</div>
                                        <div class="roles-name">Dr. Takian Fakhrul</div>
                                        <div class="roles-department">BUGS Secretariat</div>
                                    </div>

                                    <div class="office-wrapper">
                                        <div class="office-badge">OAB 252</div>
                                    </div>

                                    <div class="phone-wrapper">
                                        <div class="phone-chip">
                                            <svg class="phone-icon" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                            </svg>
                                            7775
                                        </div>
                                    </div>
                                </div>

                                <div class="roles-card" aria-label="BIIS Secretary">
                                    <div class="avatar-wrapper">
                                        <div class="contact-avatar">
                                            <img src="assets/img/head/head.png" alt="">
                                        </div>
                                    </div>

                                    <div class="roles-info">
                                        <div class="roles-title">BIIS Secretary</div>
                                        <div class="roles-name">Dr. Mamun Al Rashed</div>
                                        <div class="roles-department">Administration</div>
                                    </div>

                                    <div class="office-wrapper">
                                        <div class="office-badge">OAB 252</div>
                                    </div>

                                    <div class="phone-wrapper">
                                        <div class="phone-chip">
                                            <svg class="phone-icon" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                            </svg>
                                            7352
                                        </div>
                                    </div>
                                </div>

                                <div class="roles-card" aria-label="BRTC Coordinator">
                                    <div class="avatar-wrapper">
                                        <div class="contact-avatar">
                                            <img src="https://mme.buet.ac.bd/wp-content/uploads/2019/01/Dr.-Md.-Aminul-Islam1.jpg"
                                                alt="">
                                        </div>
                                    </div>

                                    <div class="roles-info">
                                        <div class="roles-title">BRTC Coordinator</div>
                                        <div class="roles-name">Professor Dr. Md. Aminul Islam</div>
                                        <div class="roles-department">Coordinator Office</div>
                                    </div>

                                    <div class="office-wrapper">
                                        <div class="office-badge">OAB 246B</div>
                                    </div>

                                    <div class="phone-wrapper">
                                        <div class="phone-chip">
                                            <svg class="phone-icon" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                            </svg>
                                            7380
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
                            <h3 class="widget_title">People</h3>
                            <ul>
                                <li>
                                    <a class="{{ request()->routeIs('people.faculty') ? 'active' : '' }}"
                                        href="{{ route('people.faculty') }}"> Faculty Member</a>
                                    <span><i class="ri-arrow-right-double-line"></i></span>
                                </li>
                                <li>
                                    <a class="{{ request()->routeIs('people.role') ? 'active' : '' }}" href="{{ route('people.role') }}"> Roles and Responsibilities</a>
                                    <span><i class="ri-arrow-right-double-line"></i></span>
                                </li>
                                <li>
                                    <a class="{{ request()->routeIs('people.support_officers') ? 'active' : '' }}"
                                        href="{{ route('people.support_officers') }}"> Support Officers</a>
                                    <span><i class="ri-arrow-right-double-line"></i></span>
                                </li>
                                <li>
                                    <a class="{{ request()->routeIs('people.support_staff') ? 'active' : '' }}"
                                        href="{{ route('people.support_staff') }}"> Support Staff</a>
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
        /* Table Headers */
        .table-header {
            display: grid;
            grid-template-columns: 0px 1fr 180px 160px;
            gap: 24px;
            padding: 16px 24px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px 8px 0 0;
            margin-bottom: 2px;
        }

        .table-header-cell {
            font-size: 0.813rem;
            font-weight: 600;
            color: #b41b29;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Contact Cards */
        .roles-list {
            background: #ffffff;
            border: 1px solid#e5e7eb;
            border-radius: 0 0 8px 8px;
        }

        .roles-card {
            display: grid;
            grid-template-columns: 80px 1fr 180px 160px;
            gap: 24px;
            align-items: center;
            padding: 10px 15px;
            border-bottom: 1px solid #e5e7eb;
            transition: background-color 0.15s ease;
        }

        .roles-card:last-child {
            border-bottom: none;
        }

        .roles-card:hover {
            background-color: #e5e7eb;
        }

        /* Avatar */
        .avatar-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .contact-avatar {
            width: 60px;
            height: 70px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.938rem;
            background: #ffffff;
            border: 1px solid #cccccc;
        }

        .contact-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 6px;

        }

        /* Contact Info */
        .roles-info {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .roles-title {
            font-size: 0.813rem;
            font-weight: 600;
            color: #009fe7;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .roles-name {
            font-size: 1rem;
            font-weight: 600;
            color: #111827;
            line-height: 1.4;
        }

        .roles-department {
            font-size: 0.875rem;
            color: #6b7280;
        }

        /* Office Badge */
        .office-wrapper {
            display: flex;
            align-items: center;
            justify-content: flex-start;
        }

        .office-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 16px;
            border-radius: 4px;
            background: #dbfff7;
            border: 1px solid #d1d5db;
            font-weight: 500;
            font-size: 0.875rem;
            color: #111827;
            min-width: 100px;
        }

        /* Phone Chip */
        .phone-wrapper {
            display: flex;
            align-items: center;
            justify-content: flex-start;
        }

        .phone-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 4px;
            background: #dbf3fe;
            color: #1a7194;
            font-weight: 600;
            font-size: 0.875rem;
        }

        .phone-icon {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .table-header {
                grid-template-columns: 70px 1fr 140px 140px;
                gap: 16px;
                padding: 14px 20px;
            }

            .roles-card {
                grid-template-columns: 70px 1fr 140px 140px;
                gap: 16px;
                padding: 18px 20px;
            }

            .contact-avatar {
                width: 48px;
                height: 48px;
                font-size: 0.875rem;
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 24px 16px;
            }

            .page-header {
                padding: 24px;
            }

            .header-title {
                font-size: 1.25rem;
            }

            .table-header {
                display: none;
            }

            .roles-list {
                border-radius: 8px;
            }

            .roles-card {
                grid-template-columns: 56px 1fr;
                gap: 16px;
                padding: 20px;
            }

            .contact-avatar {
                width: 56px;
                height: 56px;
            }

            .office-wrapper,
            .phone-wrapper {
                grid-column: 1 / -1;
                justify-content: flex-start;
                margin-top: 4px;
            }

            .office-badge,
            .phone-chip {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .page-header {
                padding: 20px;
            }

            .header-top {
                flex-direction: column;
                align-items: flex-start;
            }

            .roles-card {
                padding: 16px;
                gap: 12px;
            }

            .contact-avatar {
                width: 48px;
                height: 48px;
                font-size: 0.813rem;
            }

            .roles-name {
                font-size: 0.938rem;
            }
        }
    </style>
@endsection

@section('script')
@endsection
