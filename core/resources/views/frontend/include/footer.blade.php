    <!-- Footer Area -->

    <footer class="footer-wrapper footer-layout3" data-bg-src="{{ asset('theme/frontend/assets/img/bg/rrr3.jpg') }}">
        <div class="container th-container4">
            <div class="widget-area">
                <div class="row justify-content-between">
                    <div class="col-md-6 col-xl-3">
                        <div class="widget footer-widget">
                            <div class="th-widget-about">
                                <div class="about-logo">
                                    <a href="{{ route('index') }}">
                                        <img src="{{ image(get_option('meta_image')) }}" alt="Stadum">
                                    </a>
                                </div>
                                <p class="about-text">{{ get_option('description') }}</p>

                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="widget widget_nav_menu footer-widget">
                            <h3 class="widget_title">Information For</h3>
                            <div class="menu-all-pages-container">
                                <ul class="menu">
                                    <li><a href="{{ route('prospective.student') }}">Prospective Students</a></li>
                                    <li><a href="#">Student Activities</a></li>
                                    <li><a href="#">Researches</a></li>
                                    <li><a href="{{ route('people.faculty') }}">People</a></li>
                                    <li><a href="#">Services</a></li>
                                    <!-- <li><a href="about.html">All Awards</a></li>
                                    <li><a href="contact.html">Recent Events</a></li> -->
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="widget widget_nav_menu footer-widget">
                            <h3 class="widget_title">Quick Links</h3>
                            <div class="menu-all-pages-container">
                                <ul class="menu">
                                    <li><a href="https://www.buet.ac.bd/web/#/">BUET Home</a></li>
                                    <li><a href="https://webmail.buet.ac.bd/">Webmail</a></li>
                                    <li><a href="https://biis.buet.ac.bd/">BIIS Login</a></li>
                                    <li><a href="{{ route('downloads.index') }}">Academic Downloadss</a></li>
                                    <li><a href="{{ route('about.career') }}">Career</a></li>
                                    <!-- <li><a href="about.html">Financial Planning</a></li>
                                    <li><a href="about.html">Business Advisory</a></li> -->
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="widget th-widget-instagram footer-widget">
                            <h3 class="widget_title">Contact</h3>

                            <ul class="instagram-list">
                                <li>
                                    <a class="text-white" href="contact.html">Department of MME BUET, 1st Floor, {{ get_option('address') }}, Dhaka-1000, Bangladesh</a>
                                </li>
                                <li>
                                    <a class="text-white" href="#">Tel: +880 (0) 2 9665618, +880 (0) 2 5516 7100 Ext:
                                        7332, 7369 Fax: +880 (0) 2 9665618</a>
                                </li>
                                <li>
                                    <a class="text-white" href="#">Email: {{ get_option('email') }}</a>
                                </li>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="copyright-wrap z-index-common">
            <div class="container th-container4">
                <div class="row justify-content-center gy-3 align-items-center">
                    <div class="col-md-7">
                        <p class="copyright-text text-white">
                            <i class="fal text-white fa-copyright"></i> <a class="text-white" href="{{route('index')}}">2025
                                Department of Materials and Metallurgical Engineering.</a>

                        </p>
                    </div>
                    <div class="col-md-5 text-md-end text-center">
                        <div class="th-social">
                            <a href="https://www.facebook.com/"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://www.youtube.com/"><i class="fa-brands fa-instagram"></i></a>
                            <a href="https://www.twitter.com/"><i class="fab fa-twitter"></i></a>
                            <a href="https://www.linkedin.com/"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
