@extends('backend.layouts.master')
@section('meta')
    <title>Dashboard </title>
@endsection
@section('content')
    <div class="dashboard-main-body">
        <div class="row gy-4">

            <!-- Dashboard Widget Start -->
            <div class="col-xxl-3 col-sm-6">
                <div class="card px-24 py-16 shadow-none radius-8 border h-100 bg-gradient-start-3">
                    <div class="card-body p-0">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-1 mb-8">
                            <div class="d-flex align-items-center">

                                <div
                                    class="w-64-px h-64-px radius-16 bg-base-50 d-flex justify-content-center align-items-center me-20">
                                    <span
                                        class="mb-0 w-40-px h-40-px bg-primary-600 flex-shrink-0 text-white d-flex justify-content-center align-items-center radius-8 h6 mb-0">
                                        <i class="ri-user-2-fill"></i>
                                    </span>
                                </div>

                                <div>
                                    <span class="mb-2 fw-medium text-secondary-light text-md">Total Faculty</span>
                                    <h6 class="fw-semibold my-1"> {{ $data['totalFaculty'] }}</h6>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Dashboard Widget End -->

            <!-- Dashboard Widget Start -->
            <div class="col-xxl-3 col-sm-6">
                <div class="card px-24 py-16 shadow-none radius-8 border h-100 bg-gradient-start-2">
                    <div class="card-body p-0">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-1 mb-8">
                            <div class="d-flex align-items-center">

                                <div
                                    class="w-64-px h-64-px radius-16 bg-base-50 d-flex justify-content-center align-items-center me-20">
                                    <span
                                        class="mb-0 w-40-px h-40-px bg-purple flex-shrink-0 text-white d-flex justify-content-center align-items-center radius-8 h6 mb-0">
                                        <iconify-icon icon="flowbite:users-group-solid" class="icon"></iconify-icon>
                                    </span>
                                </div>

                                <div>
                                    <span class="mb-2 fw-medium text-secondary-light text-md">Officers & Staff</span>
                                    <h6 class="fw-semibold my-1">{{ $data['totalStaff'] }}</h6>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Dashboard Widget End -->

            <!-- Dashboard Widget Start -->
            <div class="col-xxl-3 col-sm-6">
                <div class="card px-24 py-16 shadow-none radius-8 border h-100 bg-gradient-start-5">
                    <div class="card-body p-0">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-1 mb-8">
                            <div class="d-flex align-items-center">

                                <div
                                    class="w-64-px h-64-px radius-16 bg-base-50 d-flex justify-content-center align-items-center me-20">
                                    <span
                                        class="mb-0 w-40-px h-40-px bg-red flex-shrink-0 text-white d-flex justify-content-center align-items-center radius-8 h6 mb-0">
                                        <i class="ri-earth-line"></i>
                                    </span>
                                </div>

                                <div>
                                    <span class="mb-2 fw-medium text-secondary-light text-md">Global Partners </span>
                                    <h6 class="fw-semibold my-1"> {{ $data['totalPartners'] }}</h6>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Dashboard Widget End -->

            <!-- Dashboard Widget Start -->
            <div class="col-xxl-3 col-sm-6">
                <div class="card px-24 py-16 shadow-none radius-8 border h-100 bg-gradient-start-4">
                    <div class="card-body p-0">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-1 mb-8">
                            <div class="d-flex align-items-center">

                                <div
                                    class="w-64-px h-64-px radius-16 bg-base-50 d-flex justify-content-center align-items-center me-20">
                                    <span
                                        class="mb-0 w-40-px h-40-px bg-success-main flex-shrink-0 text-white d-flex justify-content-center align-items-center radius-8 h6 mb-0">
                                        <i class="ri-microscope-line"></i>
                                    </span>
                                </div>

                                <div>
                                    <span class="mb-2 fw-medium text-secondary-light text-md">Total Lab</span>
                                    <h6 class="fw-semibold my-1">{{ $data['totalLabs'] }}</h6>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Dashboard Widget End -->

            <!-- Revenue Statistics Start -->
            <div class="col-xxl-6">
                <div class="card p-0 overflow-hidden position-relative radius-12">

                    <div class="card-body p-0 pagination-carousel dots-style-circle dots-positioned">
                        @foreach ($banners as $banner)
                            <div class="gradient-overlay bottom-0 start-0 h-100">
                                <img src="{{ asset($banner->image) }}" alt="Image" class="w-100 h-100 object-fit-cover">
                                <div
                                    class="position-absolute start-50 translate-middle-x bottom-0 pb-64 z-1 text-center w-100 max-w-440-px">
                                    <h5 class="card-title text-white text-lg mb-6">{{ $banner->title }}</h5>
                                    <p class="card-text text-white mx-auto text-sm">{{ $banner->sub_title }} </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <!-- Revenue Statistics End -->
            @php
                $countryCodeMap = [
                    'Bangladesh' => 'BD',
                    'USA' => 'US',
                    'United States' => 'US',
                    'Belgium' => 'BE', // ✅ FIXED
                    'Ireland' => 'IE', // ✅ FIXED
                    'Poland' => 'PL',
                    'Japan' => 'JP',
                    'France' => 'FR',
                    'Germany' => 'DE',
                    'China' => 'CN',
                    'Australia' => 'AU',
                    'United Kingdom' => 'GB',
                    'UAE' => 'AE',
                ];
            @endphp


            <!-- Statistics Start -->
            <div class="col-xxl-6">
                <div class="card radius-8 border-0">

                    <div class="card-body">
                        <h6 class="mb-2 fw-bold text-lg">Global Partners </h6>
                    </div>

                    <div id="world-map" class=""></div>

                    <div class="card-body p-24 max-h-266-px scroll-sm overflow-y-auto">
                        <div>
                            @foreach ($partnersByCountry as $country => $partners)
    @php
        $total = $partners->count();
        $percent = $totalCountryPartners
            ? round(($total / $totalCountryPartners) * 100)
            : 0;

        $code = $countryCodeMap[$country] ?? null;
    @endphp

    <div class="d-flex align-items-center justify-content-between gap-3 mb-3 pb-2">
        <div class="d-flex align-items-center w-100">

            <img src="{{ asset('theme/admin/assets/images/partners.png') }}"
                 class="w-40-px h-40-px rounded-circle flex-shrink-0 me-12">

            <div class="flex-grow-1">
                {{-- Country --}}
                <h6 class="text-sm mb-0">
                    {{ $country }}
                </h6>

                {{-- Partner Names --}}
                <span class="text-xs text-secondary-light fw-medium">
                    {{ $partners->pluck('name')->join(', ') }}
                </span>
            </div>
        </div>
    </div>
@endforeach

                        </div>
                    </div>

                </div>
            </div>
            <!-- Statistics End -->






        </div>
    </div>
@endsection

@section('script')
    <style>
        @import url('https://fonts.googleapis.com/css?family=Poppins');

        * {
            font-family: 'Poppins', sans-serif;
        }

        #chart {

            margin: 35px auto;
            opacity: 0.9;
        }

        #timeline-chart .apexcharts-toolbar {
            opacity: 1;
            border: 0;
        }
    </style>

    <script>
        var rtlDirection = $('html').attr('dir') === 'rtl';
        // ================================ Default Slider Start ================================



        // pagination carousel
        $('.pagination-carousel').slick({
            infinite: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            arrows: false,
            dots: true,
            infinite: true,
            autoplay: true,
            autoplaySpeed: 2000,
            speed: 600,
            prevArrow: '<button type="button" class="slick-prev"><iconify-icon icon="ic:outline-keyboard-arrow-left" class="menu-icon"></iconify-icon></button>',
            nextArrow: '<button type="button" class="slick-next"><iconify-icon icon="ic:outline-keyboard-arrow-right" class="menu-icon"></iconify-icon></button>',
            rtl: rtlDirection
        });



        // carousel with progress bar
        jQuery(document).ready(function($) {
            var sliderTimer = 5000;
            var beforeEnd = 500;
            var $imageSlider = $('.progress-carousel');
            $imageSlider.slick({
                autoplay: true,
                autoplaySpeed: sliderTimer,
                speed: 1000,
                arrows: false,
                dots: false,
                adaptiveHeight: true,
                pauseOnFocus: false,
                pauseOnHover: false,
                rtl: rtlDirection
            });

            function progressBar() {
                $('.slider-progress').find('span').removeAttr('style');
                $('.slider-progress').find('span').removeClass('active');
                setTimeout(function() {
                    $('.slider-progress').find('span').css('transition-duration', (sliderTimer / 1000) +
                        's').addClass('active');
                }, 100);
            }
            progressBar();
            $imageSlider.on('beforeChange', function(e, slick) {
                progressBar();
            });
            $imageSlider.on('afterChange', function(e, slick, nextSlide) {
                titleAnim(nextSlide);
            });

            // Title Animation JS
            function titleAnim(ele) {
                $imageSlider.find('.slick-current').find('h1').addClass('show');
                setTimeout(function() {
                    $imageSlider.find('.slick-current').find('h1').removeClass('show');
                }, sliderTimer - beforeEnd);
            }
            titleAnim();
        });
        // ================================ Default Slider End ================================
    </script>

    <script>
        const partnerCountries = @json($partnersByCountry);
        const countryCodeMap = @json($countryCodeMap);
    </script>

 <script>
    let regionColors = {};

    Object.keys(partnerCountries).forEach(country => {
        const code = countryCodeMap[country];
        if (code) {
            regionColors[code] = '#487FFF';
        }
    });

    $('#world-map').vectorMap({
        map: 'world_mill_en',
        backgroundColor: 'transparent',
        borderOpacity: 0.25,
        borderWidth: 0,
        regionStyle: {
            initial: {
                fill: '#D1D5DB'
            }
        },
        series: {
            regions: [{
                values: regionColors,
                attribute: 'fill'
            }]
        },
        zoomOnScroll: false,
        enableZoom: false,
        hoverColor: '#fff'
    });
</script>

@endsection
