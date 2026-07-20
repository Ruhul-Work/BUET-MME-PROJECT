@extends('frontend.layouts.master')

@section('meta')
    MME-BUET | News & Events
@endsection

@section('content')
    <!-- Breadcumb -->

    <div class="breadcumb-wrapper position-relative "
        data-bg-src="{{ asset('theme/frontend/assets/img/shape/breadcrumb-shep.png') }}">

        <div class="container th-container4">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="breadcumb-content">
                        <h1 class="breadcumb-title">News & Events</h1>
                        <ul class="breadcumb-menu">
                            <li><a href="{{ route('index') }}">Home</a></li>
                            <li>News & Events</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="event-area-1 position-relative space" id="event-sec">
        <div class="container ">
            <div class="event-card-wrap">

                @foreach ($events as $event)
                    <div class="event-card wow fadeInUp" data-wow-delay=".2s">
                        <div class="event-card-img global-img">
                            @foreach ($event->images as $img)
                                <img src="{{ asset($img->image_url) }}" alt="{{ $event->title }}">
                            @endforeach
                            <p class="event-card-tag">
                                <span class="tag-number">{{ \Carbon\Carbon::parse($event->date)->format('d') }}</span>
                                {{ \Carbon\Carbon::parse($event->date)->format('M') }}
                            </p>
                        </div>

                        <div class="event-content">
                            <div class="event-wrapp">
                                <h3 class="box-title text-anim2">
                                    <a
                                        href="{{ route('news-events.details', Crypt::encrypt($event->id)) }}">{{ $event->title }}</a>
                                </h3>
                                <p class="box-text">
                                    {!! clean(Str::limit($event->description, 200)) !!}
                                </p>

                                <div class="blog-meta">
                                    <a class="location" href="#">
                                        <i class="fa-solid fa-location-dot"></i>
                                        {{ $event->location }}</a>

                                    <a class="date" href="#">
                                        <i class="fa-regular fa-calendar-days"></i>
                                        {{ \Carbon\Carbon::parse($event->date)->format('d M, Y') }}
                                    </a>

                                    <a class="time" href="#">
                                        <i class="fa-solid fa-clock"></i>
                                        {{ \Carbon\Carbon::parse($event->time)->format('h:i A') }}
                                    </a>
                                </div>
                            </div>

                            <div class="btn-wrap">
                                <a class="th-btn style-border1 th-icon"
                                    href="{{ route('news-events.details', Crypt::encrypt($event->id)) }}">Details</a>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>

            @if ($events->hasPages())
                <div class="th-pagination mt-5">
                    <ul>

                        {{-- Previous Arrow --}}
                        @if ($events->onFirstPage())
                            <li class="disabled"><a href="#"><i class="far fa-arrow-left"></i></a></li>
                        @else
                            <li><a href="{{ $events->previousPageUrl() }}"><i class="far fa-arrow-left"></i></a></li>
                        @endif

                        {{-- Page Numbers --}}
                        @foreach (range(1, $events->lastPage()) as $page)
                            @if ($page == $events->currentPage())
                                <li class="active"><a href="#">{{ $page }}</a></li>
                            @else
                                <li><a href="{{ $events->url($page) }}">{{ $page }}</a></li>
                            @endif
                        @endforeach

                        {{-- Next Arrow --}}
                        @if ($events->hasMorePages())
                            <li><a href="{{ $events->nextPageUrl() }}"><i class="far fa-arrow-right"></i></a></li>
                        @else
                            <li class="disabled"><a href="#"><i class="far fa-arrow-right"></i></a></li>
                        @endif

                    </ul>
                </div>
            @endif


        </div>
    </section>
@endsection

@section('script')
@endsection
