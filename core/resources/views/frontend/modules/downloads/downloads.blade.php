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
            <div class="row mb-5">
                <div class="col-12">
                    <div class="modern-filter-bar d-flex flex-column flex-md-row justify-content-between align-items-md-center bg-white p-3 shadow-sm border">
                        <div class="d-flex align-items-center mb-3 mb-md-0 ms-md-3">
                            <div class="icon-box bg-primary-teal text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                                <i class="ri-download-cloud-fill fs-4"></i>
                            </div>
                            <h4 class="mb-0 text-dark-accent fs-5 fw-bold">Download Center</h4>
                        </div>
                        <div class="d-flex align-items-center me-md-3 bg-transparent rounded-pill px-4 py-1 custom-select-wrapper">
                            <label for="categoryFilter" class="form-label mb-0 me-3 fw-medium text-muted text-nowrap"><i class="bi bi-funnel text-primary-teal"></i> Filter:</label>
                            <select class="form-select border-0 bg-transparent custom-modern-select fw-semibold fs-6 py-1" id="categoryFilter">
                                <option value="">All Categories</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row gy-30 gx-30">

                {{-- ========================= --}}
                {{-- DOWNLOAD CONTENT --}}
                {{-- ========================= --}}
                <div class="col-12">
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

        /* Modern Filter Bar Styling */
        .modern-filter-bar {
            border-radius: 50rem; /* Default pill shape for desktop */
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .modern-filter-bar:hover {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.08) !important;
        }
        .custom-select-wrapper {
            transition: all 0.2s ease;
            border: 1.5px solid var(--color-primary-teal) !important;
            background-color: transparent !important;
        }
        .custom-select-wrapper:focus-within {
            box-shadow: 0 0 0 0.25rem rgba(0, 128, 128, 0.15);
        }
        .custom-modern-select {
            box-shadow: none !important;
            cursor: pointer;
            color: var(--color-dark-accent);
            min-width: 250px; /* Wider professional look */
        }
        .custom-modern-select:focus {
            background-color: transparent;
        }

        /* Responsive adjustments for mobile view */
        @media (max-width: 767.98px) {
            .modern-filter-bar {
                border-radius: 1.25rem !important; /* Clean modern card radius on mobile */
                padding: 1.25rem !important;
            }
            .custom-select-wrapper {
                width: 100%;
                justify-content: space-between;
                padding-left: 1.25rem !important;
                padding-right: 1.25rem !important;
            }
            .custom-modern-select {
                min-width: unset !important;
                flex-grow: 1;
                width: auto;
            }
        }

        /* Section Card Styling */
        .section-card {
            border-radius: 1.25rem;
            /* Smoother, more modern rounded corners */
            overflow: hidden;
            /* Ensures header corners align with card */
            border: 1px solid #f0f0f0 !important;
            box-shadow: 0 0.25rem 0.75rem rgba(0, 0, 0, 0.04) !important;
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
            padding: 0.25rem 0.75rem; /* Reduced height / thinner */
            font-size: 0.85rem;
        }

        .download-btn:hover {
            background-color: var(--color-dark-accent);
            color: white !important;
        }
    </style>
@endsection

@section('script')
    <script>
        $(document).on('change', '#categoryFilter', function() {

            let categoryId = $(this).val();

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
