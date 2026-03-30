<!doctype html>
<html class="no-js " lang="zxx" dir="ltr">
@include('frontend.include.style')

<body>

    <!-- Preloader -->

    <div class="preloader ">
        <button class="th-btn preloaderCls">Cancel Preloader </button>
        <div class="preloader-inner">
            <img src="{{ asset('theme/frontend/assets/img/logo/logomme.png') }}" alt="img">
            <span class="loader">
                MME-BUET
                <span class="loading-text">MME-BUET</span>
            </span>
        </div>
    </div>



    @include('frontend.include.header')


    @yield('content')




    @include('frontend.include.footer')

    <!--******************************** Code End  Here ******************************** -->

    <!-- Scroll To Top -->
    <div class="scroll-top">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"
                style="transition: stroke-dashoffset 10ms linear 0s; stroke-dasharray: 307.919, 307.919; stroke-dashoffset: 307.919;">
            </path>
        </svg>
    </div>


    @include('frontend.include.script')

   @yield('script')


</body>

</html>
