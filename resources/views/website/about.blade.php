@include('includes.header')

<main>

    <section class="breadcrumb-area" data-background="{{ asset('website/assets/images/banner/banner-inner.jpg') }}">
        <div class="container">
            <div class="breadcrumb__wrp">
                <div class="breadcrumb__item">
                    <h1 class="title">About Us</h1>
                    <ul>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><i class="fa-light fa-angle-right"></i></li>
                        <li>About</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- Breadcrumb area end here -->

    <!-- About area start here -->
    <section class="about-two-area bg-sub pt-130 pb-130">
        <div class="container">
            <div class="row g-5">
                <div class="col-xl-6">
                    <div class="about-two-left">
                        <div class="section-header mb-50">
                            <h6>ABOUT STRATIFY</h6>
                            <h6 class="wow splt-txt" data-splitting>"We help you turn your dream pool into a reality
                                with top-quality equipment and expert guidance."

                            </h6>
                        </div>
                        <div class="about-two__image imageUpToDown wow gsap__parallax">
                            <img src="{{ asset('website/assets/images/about/about-two-image.jpg') }}" alt="image">
                            <div class="about-two__rectangle">
                                <div class="item-one wow"></div>
                                <div class="item-two wow"></div>
                                <div class="item-three wow"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="about-two-right">
                        <div class="section-header mb-40">
                            <h2 class="wow splt-txt" data-splitting>Welcome To Blue Aid</h2>
                            <p class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">We have
                                acquired expertise in not only meeting our clients requirements with quality
                                products and services but also assuming full responsibility of its maintenance and
                                services. Our high end solutions have helped us in achieving a notable reputation of
                                prime manufacturer, service provider and supplier in this field. We have developed
                                core competence in bringing forth a vast range of Swimming Pool Accessory, Swimming
                                Pool Furniture, Pool Furniture, Swimming Pool Chemical, etc. Outstanding designs,
                                robust construction and superb quality has given our products a competitive edge in
                                the industry.</p>
                        </div>
                        <div class="about-two__content">
                            <ul class="wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                                <li><i class="fa-light fa-check"></i>High-Quality Pool Equipment</li>
                                <li><i class="fa-light fa-check"></i>24/7 Customer Support</li>
                                <li><i class="fa-light fa-check"></i>Fast & Reliable Shipping</li>
                                <li><i class="fa-light fa-check"></i>Exclusive Discounts & Offers</li>
                            </ul>
                            <ul class="wow fadeInUp" data-wow-delay="300ms" data-wow-duration="1500ms">
                                <li><i class="fa-light fa-check"></i>Expert Advice on Pool Maintenance</li>
                                <li><i class="fa-light fa-check"></i>No Hidden Fees</li>
                                <li><i class="fa-light fa-check"></i>Trusted by Pool Owners & Professionals</li>
                                <li><i class="fa-light fa-check"></i>Wide Range of Pool Accessories</li>
                            </ul>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- About area end here -->

    <!-- Brand area start here -->
    <div class="brand-area">
        <div class="header">
            <!-- <h2 class="wow splt-txt" data-splitting>Blue Aid Assures You</h2> -->

        </div>
        <div class="row g-0">
            <div class="col-6 col-lg-2">
                <div class="brand__item">
                    <img src="{{ asset('website/assets/images/about/quality.png') }}" alt="image">
                    <p>Quality</p>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="brand__item">
                    <img src="{{ asset('website/assets/images/about/economy.png') }}" alt="image">
                    <p>Performance</p>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="brand__item">
                    <img src="{{ asset('website/assets/images/about/performance.png') }}" alt="image">
                    <p>Economy</p>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="brand__item">
                    <img src="{{ asset('website/assets/images/about/Guarantee.png') }}" alt="image">
                    <p>Guarantee</p>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="brand__item">
                    <img src="{{ asset('website/assets/images/about/servcie.png') }}" alt="image">
                    <p>Service</p>
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <div class="brand__item">
                    <img src="{{ asset('website/assets/images/about/time.webp') }}" alt="image">
                    <p>On-Time</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Brand area end here -->

    <!-- About area start here -->
    <section class="about-area">
        <div class="about__wrp">
            <div class="row g-0">
                <div class="content-title">
                    <h2 class="color-light wow splt-txt" data-splitting>India's Most Trusted Pool Brand</h2>
                </div>
                <div class="col-lg-4">
                    <div class="feature-two__item about__funfact">

                        <div class="feature__content">
                            <img src="{{asset('website/assets/images/choose/india.png')}}" class="trusded-logo" />
                            <h4 class="color-light wow splt-txt mb-40" data-splitting>made in india</h4>
                            <p class="trusted-desc">Punctual Service Delivery
                                We specialize in serving industries like healthcare, finance customized
                                solutions
                                tailored to their unique needs.</p>
                        </div>
                        <a href="page-service-details.html" class="readMore-btn">Read More <i
                                class="fa-light fa-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="feature-two__item about__funfact">

                        <div class="feature__content">
                            <img src="{{ asset('website/assets/images/choose/trust.png') }}" class="trusded-logo" />
                            <h4 class="color-light wow splt-txt mb-40" data-splitting>made in india</h4>
                            <p class="trusted-desc">Punctual Service Delivery
                                We specialize in serving industries like healthcare, finance customized
                                solutions
                                tailored to their unique needs.</p>
                        </div>
                        <a href="page-service-details.html" class="readMore-btn">Read More <i
                                class="fa-light fa-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="feature-two__item about__funfact">

                        <div class="feature__content">
                            <img src="{{ asset('website/assets/images/choose/solution.png') }}" class="trusded-logo" />
                            <h4 class="color-light wow splt-txt mb-40" data-splitting>made in india</h4>
                            <p class="trusted-desc">Punctual Service Delivery
                                We specialize in serving industries like healthcare, finance customized
                                solutions
                                tailored to their unique needs.</p>
                        </div>
                        <a href="page-service-details.html" class="readMore-btn">Read More <i
                                class="fa-light fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="about__rectangle">
            <div class="item wow"></div>
            <div class="item-dark wow"></div>
        </div>
    </section>
    <!-- About area end here -->

    <!-- Portfolio area start here -->
    <section class="portfolio-area pt-130 pb-130">
        <div class="container">
            <div class="row g-5 justify-content-between">
                <div class="col-lg-6 col-xxl-4">
                    <div class="portfolio-left">
                        <div class="section-header">

                            <h2 class="wow splt-txt" data-splitting>Advantages</h2>
                            <p class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">Why Choose Us?
                                Unmatched Quality & Innovation in Pool Equipment</p>
                        </div>
                        <div class="section-header">

                            <h4 class="wow splt-txt" data-splitting>Innovation</h4>
                            <p class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">We continue to
                                study and improve the new pool products to create the most valuable products for
                                customers.</p>
                        </div>
                        <div class="section-header">

                            <h4 class="wow splt-txt" data-splitting>Quality</h4>
                            <p class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">Ensure products
                                quality meet customer needs</p>
                        </div>
                        <div class="section-header">

                            <h4 class="wow splt-txt" data-splitting>Experience</h4>
                            <p class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">Having 10
                                years' considerable experience in this area.

                            </p>
                        </div>
                        <div class="section-header">

                            <h4 class="wow splt-txt" data-splitting>Exclusive</h4>
                            <p class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">Exclusive
                                products, authorization certification and patent quality assurance.</p>
                        </div>
                        <div class="section-header">

                            <h4 class="wow splt-txt" data-splitting>Advanced Technology</h4>
                            <p class="wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">The future of
                                advanced technology has no limit – and will continue to enhance the personal lives
                                of consumers and their families too.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-xxl-6">
                    <div class="porfolio-right">
                        <div class="portfolio__item mb-30">
                            <div class="image">
                                <img src="{{ asset('website/assets/images/protfolio/portfolio-image1.jpg') }}" alt="image">
                            </div>
                            <div class="content">
                                <span class="number">01</span>
                                <h4 class="title"><a href="#">Innovation</a>
                                </h4>
                            </div>
                        </div>
                        <div class="portfolio__item mb-30">
                            <div class="image">
                                <img src="{{ asset('website/assets/images/protfolio/portfolio-image2.jpg') }}" alt="image">
                            </div>
                            <div class="content">
                                <span class="number">02</span>
                                <h4 class="title"><a href="#">Quality</a>
                                </h4>
                            </div>
                        </div>
                        <div class="portfolio__item mb-30">
                            <div class="image">
                                <img src="{{ asset('website/assets/images/protfolio/portfolio-image3.jpg') }}" alt="image">
                            </div>
                            <div class="content">
                                <span class="number">03</span>
                                <h4 class="title"><a href="#">Experience</a>
                                </h4>
                            </div>
                        </div>
                        <div class="portfolio__item">
                            <div class="image">
                                <img src="{{ asset('website/assets/images/protfolio/portfolio-image4.jpg') }}" alt="image">
                            </div>
                            <div class="content">
                                <span class="number">04</span>
                                <h4 class="title"><a href="#">Exclusive</a>
                                </h4>
                            </div>
                        </div>
                        <div class="portfolio__item">
                            <div class="image">
                                <img src="{{ asset('website/assets/images/protfolio/portfolio-image5.jpg') }}" alt="image">
                            </div>
                            <div class="content">
                                <span class="number">05</span>
                                <h4 class="title"><a href="#">Advanced Technology</a>
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Portfolio area end here -->

    <!-- Funfact area start here -->
    <section class="funfact-area pt-80 pb-80">
        <div class="container">
            <div class="row g-5">
                <div class="col-md-3 col-xl-3">
                    <div class="funfact__item text-center">                        
                        <h2><span class="count">4</span>+</h2>
                        <h5 class="color-light wow splt-txt" data-splitting>Year Of Establishment</h5>
                    </div>
                </div>
                <div class="col-md-3 col-xl-3">
                    <div class="funfact__item text-center">                        
                        <h2><span class="count">2</span>k</h2>

                        <h5 class="color-light wow splt-txt" data-splitting>Happy Client's</h5>
                    </div>
                </div>
                <div class="col-md-3 col-xl-3">
                    <div class="funfact__item text-center">                        
                        <h2><span class="count">57</span>+</h2>
                        <h5 class="color-light wow splt-txt" data-splitting>Projects Completed</h5>
                    </div>
                </div>
                <div class="col-md-3 col-xl-3">
                    <div class="funfact__item text-center">                        
                        <h2><span class="count">3</span>k</h2>
                        <h5 class="color-light wow splt-txt" data-splitting>Countries Reached</h5>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Funfact area end here -->


    <!-- Brand area start here -->
    <div class="marqueeSwiper-area brand-two-area pt-100 pb-100">
        <div class="container">
            <div class="swiper marqueeSwiper__slider">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="brand-two__item">
                            <img src="{{ asset('website/assets/images/brand/brand-image1.png') }}" alt="icon">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-two__item">
                            <img src="{{ asset('website/assets/images/brand/brand-image2.png') }}" alt="icon">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-two__item">
                            <img src="{{ asset('website/assets/images/brand/brand-image3.png') }}" alt="icon">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-two__item">
                            <img src="{{ asset('website/assets/images/brand/brand-image4.png') }}" alt="icon">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-two__item">
                            <img src="{{ asset('website/assets/images/brand/brand-image5.png') }}" alt="icon">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-two__item">
                            <img src="{{ asset('website/assets/images/brand/brand-image6.png') }}" alt="icon">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-two__item">
                            <img src="{{ asset('website/assets/images/brand/brand-image1.png') }}" alt="icon">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-two__item">
                            <img src="{{ asset('website/assets/images/brand/brand-image2.png') }}" alt="icon">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-two__item">
                            <img src="{{ asset('website/assets/images/brand/brand-image3.png') }}" alt="icon">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-two__item">
                            <img src="{{ asset('website/assets/images/brand/brand-image4.png') }}" alt="icon">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-two__item">
                            <img src="{{ asset('website/assets/images/brand/brand-image5.png') }}" alt="icon">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-two__item">
                            <img src="{{ asset('website/assets/images/brand/brand-image6.png') }}" alt="icon">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Brand area end here -->

</main>

@include('includes.footer') 