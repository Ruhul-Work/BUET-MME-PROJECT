@extends('frontend.layouts.master')

@section('meta')
    MME-BUET | Downloads
@endsection

@section('content')
    <!-- Breadcumb -->

    <div class="breadcumb-wrapper position-relative "
        data-bg-src="{{ asset('theme/frontend/assets/img/shape/breadcrumb-shep.png') }}">

        <div class="container th-container4">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="breadcumb-content">
                        <h1 class="breadcumb-title">Downloads</h1>
                        <ul class="breadcumb-menu">
                            <li><a href="{{ route('index') }}">Home</a></li>
                            <li>Downloads</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="th-blog-wrapper space-top space-extra2-bottom">
        <div class="container">
            <div class="row gy-30 gx-30">

                {{-- ========================= --}}
                {{-- LEFT : DOWNLOAD CONTENT --}}
                {{-- ========================= --}}
                <div class="col-xl-9 col-lg-8">
                    <div id="download-content">

                        {{-- DEFAULT LOAD (ALL DOWNLOADS) --}}
                        @forelse($downloads as $categoryName => $items)
                            <div class="card shadow-sm border-0 section-card mb-4">
                                <div class="card-header bg-primary-teal py-3">
                                    <h2 class="h5 mb-0 text-white">
                                        <i class="bi bi-mortarboard me-2"></i>
                                        {{ $categoryName }}
                                    </h2>
                                </div>

                                <ul class="list-group list-group-flush form-list">
                                    @foreach ($items as $item)
                                        <li
                                            class="list-group-item d-flex justify-content-between align-items-center form-item">
                                            {{ $item->title }}

                                            <a href="{{ asset($item->file_path) }}"
                                                class="btn btn-sm btn-outline-dark-accent download-btn" target="_blank">
                                                <i class="ri-download-cloud-line"></i> PDF
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @empty
                            <div class="alert alert-info">
                                No downloads available.
                            </div>
                        @endforelse

                    </div>
                </div>

                {{-- ========================= --}}
                {{-- RIGHT : CATEGORY SIDEBAR --}}
                {{-- ========================= --}}
                <div class="col-xl-3 col-lg-4">
                    <aside class="sidebar-area sidebar-sticky">

                        <div class="widget widget_categories">
                            <h3 class="widget_title">Category</h3>
                            <ul>
                                <li>
                                    <a href="javascript:void(0)" class="category-link active" data-id="">
                                        All
                                    </a>
                                    <span><i class="ri-arrow-right-double-line"></i></span>
                                </li>

                                @foreach ($categories as $category)
                                    <li>
                                        <a href="javascript:void(0)" class="category-link {{ request()->routeIs('downloads.filter') ? 'active' : '' }}" data-id="{{ $category->id }}">
                                            {{ $category->name }}
                                        </a>
                                        <span><i class="ri-arrow-right-double-line"></i></span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>


                        <div class="widget widget_banner  "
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
                        </div>

                    </aside>
                </div>

            </div>
        </div>
    </section>
    <style>
        /* Custom Standard Academic Color Palette */
        :root {
            --color-primary-teal: #008080;
            /* Deep Teal - Professional Accent */
            --color-dark-accent: #34495e;
            /* Deep Grey/Slate - Strong contrast */
            --color-light-bg: #f5f7f9;
            /* Off-white/light blue for subtle background */
        }

        /* Customizing Bootstrap Classes */
        .text-primary-teal {
            color: var(--color-primary-teal) !important;
        }

        .bg-primary-teal {
            background-color: var(--color-primary-teal) !important;
        }

        .bg-dark-accent {
            background-color: var(--color-dark-accent) !important;
        }

        .text-dark-accent {
            color: var(--color-dark-accent) !important;
        }

        /* Section Card Styling */
        .section-card {
            border-radius: 0.75rem;
            /* Smoother, more modern rounded corners */
            overflow: hidden;
            /* Ensures header corners align with card */
        }

        /* List Item Styling */
        .form-list {
            border-top: 1px solid #e0e0e0;
            /* Clean separator at the top of the list */
        }

        .form-list .form-item {
            padding: 1rem 1.75rem;
            /* Generous padding */
            font-size: 1rem;
            color: #495057;
            /* Slightly softer text color */
            border-bottom: 1px solid #eee;
            /* Light separator between items */
        }

        /* Item Hover Effect (Highly Standard) */
        .form-list .form-item:hover {
            background-color: #e9ecef;
            /* Subtle grey hover */
            cursor: pointer;
        }

        /* Download Button Styling */
        .download-btn {
            font-weight: 500;
            min-width: 90px;
            border-radius: 0.25rem;
            color: var(--color-dark-accent);
            border-color: var(--color-dark-accent);
            transition: all 0.2s ease;
        }

        .download-btn:hover {
            background-color: var(--color-dark-accent);
            color: white !important;
        }
    </style>
@endsection

@section('script')
    <script>
        $(document).on('click', '.category-link', function() {

            $('.category-link').removeClass('active');
            $(this).addClass('active');

            let categoryId = $(this).data('id');

            $.ajax({
                url: "{{ route('downloads.filter') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    category_id: categoryId
                },
                beforeSend: function() {
                    $('#download-content').html(`
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary"></div>
                        <p class="mt-2">Loading...</p>
                    </div>
                `);
                },
                success: function(response) {
                    $('#download-content').html(response);
                }
            });
        });
    </script>
@endsection
