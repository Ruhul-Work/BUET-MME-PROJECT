@extends('auth.master')

@section('content')
    @if (session('fw_block_msg'))
        <div class="alert alert-danger mx-5 my-3">{{ session('fw_block_msg') }}</div>
    @endif
    <!--{{-- <section class="auth bg-base d-flex flex-wrap">-->
    <!--    <div class="auth-left d-lg-block d-none">-->
    <!--        <div class="d-flex align-items-center flex-column h-100 justify-content-center bg-white">-->
    <!--            <img src={{ asset('theme/admin/assets/images/auth/login.png') }} alt="">-->
    <!--        </div>-->
    <!--    </div>-->
    <!--    <div class=" py-32 px-24 d-flex  justify-content-center">-->
    <!--        <div class="max-w-464-px mx-auto w-100">-->
    <!--            <div>-->
    <!--                <a href="index.html" class="mb-40 max-w-290-px d-flex justify-content-center">-->
    <!--                    <img src={{ asset('theme/admin/assets/images/logo1.png') }} alt=""-->
    <!--                        style="width: 168px; height: auto;">-->
    <!--                </a>-->
    <!--                <h4 class="mb-12">Sign In to your Account</h4>-->
    <!--                <p class="mb-32 text-secondary-light text-lg">Welcome back! please enter your detail</p>-->
    <!--            </div>-->
    <!--            <form method="POST" action="{{ route('backend.login.action') }}">-->

    <!--                @csrf-->
    <!--                <div class="icon-field mb-16">-->
    <!--                    <span class="icon top-50 translate-middle-y">-->
    <!--                        <iconify-icon icon="mage:email"></iconify-icon>-->
    <!--                    </span>-->
    <!--                    <input type="email" name="identifier" class="form-control h-56-px bg-neutral-50 radius-12"-->
    <!--                        placeholder="Email">-->
    <!--                </div>-->
    <!--                <div class="position-relative mb-20">-->
    <!--                    <div class="icon-field">-->
    <!--                        <span class="icon top-50 translate-middle-y">-->
    <!--                            <iconify-icon icon="solar:lock-password-outline"></iconify-icon>-->
    <!--                        </span>-->
    <!--                        <input type="password" name="password" class="form-control h-56-px bg-neutral-50 radius-12"-->
    <!--                            id="your-password" placeholder="Password">-->
    <!--                    </div>-->
    <!--                    <span-->
    <!--                        class="toggle-password ri-eye-line cursor-pointer position-absolute end-0 top-50 translate-middle-y me-16 text-secondary-light"-->
    <!--                        data-toggle="#your-password"></span>-->
    <!--                </div>-->
    <!--                <div class="">-->
    <!--                    <div class="d-flex justify-content-between gap-2">-->
    <!--                        <div class="form-check style-check d-flex align-items-center">-->
    <!--                            <input class="form-check-input border border-neutral-300" type="checkbox" value=""-->
    <!--                                id="remeber">-->
    <!--                            <label class="form-check-label" for="remeber">Remember me </label>-->
    <!--                        </div>-->
    <!--                        <a href="javascript:void(0)" class="text-primary-600 fw-medium">Forgot Password?</a>-->
    <!--                    </div>-->
    <!--                </div>-->

    <!--                <button type="submit" class="btn btn-primary text-sm btn-sm px-12 py-16 w-100 radius-12 mt-32"> Sign-->
    <!--                    In</button>-->

    <!--                <div class="mt-32 center-border-horizontal text-center">-->
    <!--                    <span class="bg-base z-1 px-4">Or sign in with</span>-->
    <!--                </div>-->
    <!--                <div class="mt-32 d-flex align-items-center justify-content-center ">-->

    <!--                    <button type="button"-->
    <!--                        class="fw-semibold text-primary-light py-16 px-24 w-50 border radius-12 text-md d-flex align-items-center justify-content-center gap-12 line-height-1 bg-hover-primary-50">-->
    <!--                        <iconify-icon icon="logos:google-icon"-->
    <!--                            class="text-primary-600 text-xl line-height-1"></iconify-icon>-->
    <!--                        Google-->
    <!--                    </button>-->
    <!--                </div>-->
    <!--                <div class="mt-32 text-center text-sm">-->
    <!--                    <p class="mb-0">Don’t have an account?<a href="{{ route('backend.register') }}"-->
    <!--                            class="text-primary-600 fw-semibold">Sign Up</a></p>-->
    <!--                </div>-->

    <!--            </form>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</section> --}}-->

    <div class="bg-image">
        <div class="overlay">
            <div class="login-card mx-3">
                <div class="d-flex justify-content-center py-3">
                    <img src="{{ image(get_option('icon')) }}" alt="site logo" class="login-logo">
                </div>

                <h3>Admin Login</h3>
                <form method="POST" action="{{ route('backend.login.action') }}">

                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" name="identifier" class="form-control" placeholder="name@example.com"
                            required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" id="your-password"
                            placeholder="Enter password" required>
                    </div>
                    <div class="mb-3 form-check" style="display: flex; align-items: center;">
                        <input type="checkbox" class="form-check-input" id="remember">
                        <label class="form-check-label" for="remember">Remember me</label>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-login">Login to Dashboard</button>
                    </div>
                    <div class="text-center mt-3">
                        <a href="#" class="text-decoration-none small">Forgot Password?</a>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <style>
        .bg-image {

            background-image: url('./theme/admin/assets/images/bg.jpg');
            background-size: cover;
            background-position: center;
            height: 100vh;
            width: 100%;
            position: relative;
        }


        /* ব্ল্যাক ওভারলে */
        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            /* 0.6 হচ্ছে অন্ধকারের মাত্রা */
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* লগইন কার্ড ডিজাইন */
        .login-card {
            background: rgba(255, 255, 255, 0.9);
            /* হালকা ট্রান্সপারেন্ট সাদা */
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 450px;
        }

        .login-card h3 {
            font-weight: 700;
            color: #333;
            margin-bottom: 25px;
            text-align: center;
            font-size: 30px !important;
        }

        .btn-login {
            background-color: #0d6efd;
            border: none;
            padding: 12px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-login:hover {
            background-color: #0b5ed7;
            transform: translateY(-2px);
        }

        .form-control {
            padding: 12px;
            border-radius: 8px;
        }
    </style>
@endsection

@section('meta')
    <title>Login - </title>
    <meta name="description">
@endsection

@section('script')
    <script src="{{ asset('theme/admin/assets/plugins/sweetalert/sweetalert2.all.min.js') }}"></script>
    <script src="{{ asset('theme/admin/assets/plugins/sweetalert/sweetalerts.min.js') }}"></script>

    <script></script>
@endsection
