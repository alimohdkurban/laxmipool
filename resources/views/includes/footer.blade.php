<!-- Footer area start here -->
<footer class="footer-area">
    {{-- <div class="footer__shape-left">
        <img src="{{ asset('website/assets/images/shape/footer-shape-left.png') }}" alt="shape">
    </div>  --}}
    <div class="container">
        <div class="footer__wrp pt-60 pb-130">
            <div class="footer__left">
                <a href="{{ route('home') }}" class="logo">
                    <img src="{{ asset('website/assets/images/logo/logo-light.png') }}" alt="logo">
                </a>
                <p class="mt-30">We are a leading swimming pool equipment manufacturer dedicated to providing
                    high-quality and innovative swimminjg pool equipments in gurgaon, haryana for pool owners and
                    professionals...<a href="{{ route('about') }}" class="ui-btn like-btn"><i
                            class="fa fa-arrow-right"></i></a></p>

            </div>
            <div class="footer__right">
                <div class="footer__item-wrp">
                    <div class="footer__item">
                        <h4 class="title">Quick Links</h4>
                        <ul>
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li><a href="{{ route('about') }}"> About</a></li>                            
                            <li><a href="#">Download Brochure</a></li>
                            <li><a href="{{ route('contact') }}">Contact us</a></li>
                            <li><a href="{{ route('career_front') }}">Career</a></li>
                        </ul>
                    </div>
                    <div class="footer__item">
                        <h4 class="title">Our Products</h4>
                        <ul>
                            @php
                                $products = App\Models\Product::orderBy('id', 'desc')->limit(5)->get();
                            @endphp

                            @foreach ($products as $product)
                                <li><a href="{{ route('product_details', ['category' => $product->category_id, 'slug'=>$product->url]) }}">{{ $product->name }} </a></li>                            
                            @endforeach                            
                        </ul>
                    </div>
                    <div class="footer__item-last">
                        <h4 class="title">Branch Office</h4>
                        <p>Shop No- 31, BM plaza, Near Sai mandir, Behind sahara mall, Chakkarpur,Gurugram - 122002,
                            Haryana, India</p>
                        <div class="mailUs mt-30">
                            <p> +919355999139 </p>
                            <p> +919355999429</p>                            
                            <p> laxmipoolindia@gmail.com</p>
                            </p>
                        </div>
                    </div>
                </div>                
            </div>
        </div>
    </div>
    <div class="footer__copyright">
        <div class="container">
            <div
                class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-between gap-1 gap-sm-4">
                <p>&copy; 2025 <a href="{{ route('home') }}">Laxmi Pool India</a> </p>
                <a href="#" class="policy">Privacy & Cookie Policy</a>
            </div>
        </div>
    </div>
    <div class="footer__rectangle">
        <div class="item wow"></div>
        <div class="item-dark wow"></div>
    </div>
</footer>
<!-- Footer area end here -->

<!-- Back to top area start here -->
<div class="scroll-up">
    <svg class="scroll-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
        <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
    </svg>
</div>
<!-- Back to top area end here -->

<!-- Jquery 3.7.0 Min Js -->
<script data-cfasync="false" src="../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
<script src="{{ asset('website/assets/js/jquery-3.7.1.min.js') }}"></script>
<!-- Bootstrap min Js -->
<script src="{{ asset('website/assets/js/bootstrap.min.js') }}"></script>
<!-- Mean menu Js -->
<script src="{{ asset('website/assets/js/meanmenu.js') }}"></script>
<!-- Swiper bundle min Js -->
<script src="{{ asset('website/assets/js/swiper-bundle.min.js') }}"></script>
<!-- Counterup min Js -->
<script src="{{ asset('website/assets/js/jquery.counterup.min.js') }}"></script>
<!-- Wow min Js -->
<script src="{{ asset('website/assets/js/wow.min.js') }}"></script>
<!-- Magnific popup min Js -->
<script src="{{ asset('website/assets/js/magnific-popup.min.js') }}"></script>
<!-- Nice select min Js -->
<script src="{{ asset('website/assets/js/nice-select.min.js') }}"></script>
<!-- Isotope pkgd min Js -->
<script src="{{ asset('website/assets/js/isotope.pkgd.min.js') }}"></script>
<!-- Parallax Js -->
<script src="{{ asset('website/assets/js/parallax.js') }}"></script>
<!-- Splitting Js -->
<script src="{{ asset('website/assets/js/splitting.js') }}"></script>
<!-- Waypoints Js -->
<script src="{{ asset('website/assets/js/jquery.waypoints.js') }}"></script>
<!-- Gsap -->
<script src="{{ asset('website/assets/js/gsap/gsap.min.js') }}"></script>
<script src="{{ asset('website/assets/js/gsap/ScrollTrigger.min.js') }}"></script>
<script src="{{ asset('website/assets/js/gsap/ScrollSmoother.min.js') }}"></script>
<!-- Script Js -->
<script src="{{ asset('website/assets/js/script.js') }}"></script>
</body>

</html>