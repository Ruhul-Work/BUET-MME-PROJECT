@extends('frontend.layouts.master')

@section('meta')
    MME-BUET | Career
@endsection

@section('content')
    <!-- Breadcumb -->

    <div class="breadcumb-wrapper position-relative "
        data-bg-src="{{ asset('theme/frontend/assets/img/shape/breadcrumb-shep.png') }}">

        <div class="container th-container4">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="breadcumb-content">
                        <h1 class="breadcumb-title">Contact Us</h1>
                        <ul class="breadcumb-menu">
                            <li><a href="{{ route('index') }}">Home</a></li>
                            <li>Contact Us</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="space overflow-hidden">
        <div class="container th-container4">

            <div class="row gy-4 justify-content-center">
                <div class="col-lg-6 col-xl-4">
                    <div class="contact-feature">
                        <div class="box-icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div class="media-body">
                            <h3 class="box-title">Address</h3>
                            <p class="box-text">Department of MME BUET, 1st Floor, Old Academic Building, Dhaka-1000,
                                Bangladesh</p>
                        </div>
                    </div>
                    <div class="contact-feature">
                        <div class="box-icon">
                            <i class="fa-solid fa-phone-volume"></i>
                        </div>
                        <div class="media-body">
                            <h3 class="box-title">Phone Number</h3>
                            <p class="box-text">
                                <a href="#">+880 (0) 2 9665618, +880 (0) 2 5516 7100 </a>
                                <a href="#">Ext: 7332, 7369 Fax: +880 (0) 2 9665618</a>
                            </p>
                        </div>
                    </div>
                    <div class="contact-feature">
                        <div class="box-icon">
                            <i class="fa-light fa-envelope"></i>
                        </div>
                        <div class="media-body">
                            <h3 class="box-title">Email Address</h3>
                            <p class="box-text">
                                <a href="mailto:headmme@mme.buet.ac.bd">headmme@mme.buet.ac.bd</a>
                                <a href="mailto:headmme@mme.buet.ac.bd">headmme@mme.buet.ac.bd</a>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <!--Contact Area-->
                    <div class="contact-form-v1 ">
                        <form id="contactForm" action="{{ route('contact.store') }}" method="POST"
                            class="contact-form2 ajax-contact">
                            @csrf
                            <div class="title-area mb-60">
                                <span class="sub-title">GET IN TOUCH</span>
                                <h2 class="sec-title">Do you have questions?</h2>
                            </div>
                            <div class="row">
                                <div class="form-group style-border col-md-6">
                                    <input type="text" class="form-control" name="name" id="name"
                                        placeholder="Your Name">
                                </div>

                                <div class="form-group style-border col-md-6">
                                    <input type="text" class="form-control" name="phone" id="phone"
                                        placeholder="Your phone">
                                </div>
                                <div class="form-group style-border col-12">
                                    <input type="email" class="form-control" name="email" id="email"
                                        placeholder="e-mail address*">
                                </div>
                                <div class="form-group style-border col-12">
                                    <input type="subject" class="form-control" name="subject" id="subject"
                                        placeholder="Subject">
                                </div>
                                <div class="form-group style-border col-12">
                                    <textarea name="message" id="message" cols="30" rows="3" class="form-control"
                                        placeholder="Write your message*"></textarea>
                                </div>

                                <div class="form-group style-border col-12">
                                    <label class="mb-1">
                                        Solve this:
                                        <strong>
                                            ({{ $a }}
                                            @if ($op1 == '*')
                                                ×
                                            @else
                                                {{ $op1 }}
                                            @endif
                                            {{ $b }})
                                            @if ($op2 == '*')
                                                ×
                                            @else
                                                {{ $op2 }}
                                            @endif
                                            {{ $c }}
                                            = ?
                                        </strong>
                                    </label>

                                    <input type="text" name="captcha" class="form-control" placeholder="Enter result">
                                </div>

                                @if ($errors->has('captcha'))
                                    <div class="text-danger mt-1">
                                        {{ $errors->first('captcha') }}
                                    </div>
                                @endif


                                <div class="form-btn col-12 mt-15">
                                    <button class="th-btn">Send Message</button>
                                </div>
                            </div>

                        </form>


                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Map Area   -->

    <div class="">
        <div class="container-fluid">
            <div class="contact-map style3">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3652.5506256856065!2d90.39043841498093!3d23.727736384600576!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b8c2b644ef17%3A0x573fe546af5ddffa!2sDepartment+of+Materials+and+Metallurgical+Engineering!5e0!3m2!1sen!2sbd!4v1543948688078"
                    allowfullscreen="" loading="lazy"></iframe>
                <!-- <div class="contact-icon">
                                    <img src="assets/img/icon/location-dot.svg" alt="">
                                </div> -->
            </div>
        </div>
    </div>
@endsection

@section('script')
    <!-- Toaster container -->




    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const contactForm = document.getElementById("contactForm");

            if (!contactForm) {
                console.error("Contact form not found!");
                return;
            }

            contactForm.addEventListener("submit", async function(e) {
                e.preventDefault();

                const formData = new FormData(contactForm);

                try {
                    const response = await fetch("{{ route('contact.store') }}", {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": document.querySelector('input[name="_token"]')
                                ?.value || "{{ csrf_token() }}",
                            "Accept": "application/json",
                        },
                        body: formData,
                    });

                    const data = await response.json();

                    if (response.ok && data.success) {
                        setTimeout(() => {
                            toastr.success(data.message || "বার্তা সফলভাবে পাঠানো হয়েছে!",
                                "Success");
                            contactForm.reset();
                        }, 200); // 200ms delay
                    } else {
                        let errorMsg = data.message || "ফর্মটি জমা দেওয়া যায়নি!";
                        if (data.errors) {
                            const fieldErrors = Object.values(data.errors).flat().join(" ");
                            errorMsg += " " + fieldErrors;
                        }
                        setTimeout(() => toastr.error(errorMsg, "Error"), 200); // 200ms delay
                    }
                } catch (error) {
                    console.error("Error submitting form:", error);
                    setTimeout(() => toastr.error("সার্ভার ত্রুটি! অনুগ্রহ করে পরে চেষ্টা করুন।",
                        "Error"), 200); // 200ms delay
                }
            });
        });
    </script>
@endsection
