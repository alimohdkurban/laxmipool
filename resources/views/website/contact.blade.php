@include('includes.header')

<main>
    <!-- Breadcrumb area start here -->
    <section class="breadcrumb-area" data-background="{{ asset('website/assets/images/banner/banner-inner.jpg') }}">
        <div class="container">
            <div class="breadcrumb__wrp">
                <div class="breadcrumb__item">
                    <h1 class="title">Contact Us</h1>
                    <ul>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><i class="fa-light fa-angle-right"></i></li>
                        <li>Contact</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- Breadcrumb area end here -->

    <!-- Pricing area start here -->
    <section class="pricing-five-area pt-130 pb-130">
        <div class="container">
            <div class="pricing-five__wrp">
                <div class="section-header text-center mb-30">
                    <!-- <h6>PRICING PLANS</h6> -->
                    <h2 class="wow splt-txt" data-splitting>Our Branch</h2>
                </div>
                <div class="pricing-five__tab mb-50">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="tab1-tab" data-bs-toggle="tab"
                                data-bs-target="#tab1" type="button" role="tab" aria-controls="tab1"
                                aria-selected="true">Corporate Office Gurugram </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab2-tab" data-bs-toggle="tab" data-bs-target="#tab2"
                                type="button" role="tab" aria-controls="tab2" aria-selected="false">Jaipur
                                Branch</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab3-tab" data-bs-toggle="tab" data-bs-target="#tab3"
                                type="button" role="tab" aria-controls="tab3" aria-selected="false">Dehradun Branch
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="tab-content mt-3">
                    <div class="tab-pane fade show active" id="tab1" role="tabpanel" aria-labelledby="tab1-tab">
                        <div class="row g-4">
                            <div class="col-lg-4 col-xxl-4">
                                <div class="pricing-five__item">
                                    <div class="head">
                                        <h4>Corporate Office Address : </h4>
                                        <p>Office No: 31, BM Plaza, Near Sai Mandir, Behind Sahara Mall, Chakkarpur,
                                            Gurugram - 122002, Haryana (INDIA)</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-xxl-4">
                                <div class="pricing-five__item popular">
                                    <div class="shape"><img src="{{ asset('website/assets/images/shape/pricing-five-item-shape.png') }}"
                                            alt="shape"></div>
                                    <div class="head">
                                        <h4>Contact Us :</h4>
                                        <p>+91-919355999139 +919355999429
                                        </p>
                                        <p>
                                            laxmipoolindia@gmail.com</p>
                                    </div>


                                </div>
                            </div>
                            <div class="col-lg-4 col-xxl-4">
                                <div class="pricing-five__item">
                                    <div class="head">
                                        <iframe
                                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2802.3745781322394!2d77.084479!3d28.475328!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d192422bfffff%3A0x1bc4e58c82b7649a!2sBlue%20Aid%20Pool%20Equipment%20-%20Laxmi%20Enterprises%20-%20Pool%20Lights!5e0!3m2!1sen!2sus!4v1615265552260"
                                            width="100%" height="200" style="border:0;" allowfullscreen=""
                                            loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                                        </iframe>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="tab2" role="tabpanel" aria-labelledby="tab2-tab">
                        <div class="row g-4">
                            <div class="col-lg-4 col-xxl-4">
                                <div class="pricing-five__item">
                                    <div class="head">
                                        <h4>Branch Office Address :
                                        </h4>
                                        <p>Plot No.-7a, Gomati Nagar,nadda Ki Dani, Golyawas Jaipur - 302020 </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-xxl-4">
                                <div class="pricing-five__item popular">
                                    <div class="shape"><img src="{{ asset('website/assets/images/shape/pricing-five-item-shape.png') }}"
                                            alt="shape"></div>
                                    <div class="head">
                                        <h4>Contact Us :</h4>
                                        <p>
                                            +919355999139 +919355999429
                                        </p>
                                        <p>
                                            laxmipoolindia@gmail.com
                                        </p>
                                    </div>


                                </div>
                            </div>
                            <div class="col-lg-4 col-xxl-4">
                                <div class="pricing-five__item">
                                    <div class="head">
                                        <iframe
                                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3558.7282693749863!2d75.763684!3d26.84867!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x396db51f4cc2ab81%3A0x7613deecbe23c24c!2sBlue%20Aid%20-%20Swimming%20Pool%20Lights%2C%20Pool%20Filter%2C%20Pool%20Motor%2C%20Pool%20Chemicals%2C%20Pool%20Grating%2C%20Pool%20Filter!5e0!3m2!1sen!2sin!4v1710156789234"
                                            width="100%" height="200" style="border:0;" allowfullscreen=""
                                            loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                                        </iframe>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="tab3" role="tabpanel" aria-labelledby="tab3-tab">
                        <div class="row g-4">
                            <div class="col-lg-4 col-xxl-4">
                                <div class="pricing-five__item">
                                    <div class="head">
                                        <h4>Branch Office Address:
                                        </h4>
                                        <p>Office No - 379, opposite Bagiyal Tent House,near Nainital Bank,
                                            Chidderwala Dehradun - 249204</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-xxl-4">
                                <div class="pricing-five__item popular">
                                    <div class="shape"><img src="{{ asset('website/assets/images/shape/pricing-five-item-shape.png') }}"
                                            alt="shape"></div>
                                    <div class="head">
                                        <h4>Contact Us :</h4>
                                        <p>
                                            +919355999139 +919355999429

                                        </p>
                                        <p>
                                            laxmipoolindia@gmail.com</p>
                                    </div>


                                </div>
                            </div>
                            <div class="col-lg-4 col-xxl-4">
                                <div class="pricing-five__item">
                                    <div class="head">
                                        <iframe
                                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3495.2693043842346!2d78.18486!3d30.0792641!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3909398f964cd0b5%3A0x85fec2fb2dee6ba6!2sLAXMI%20POOL%20INDIA%20PVT%20LTD!5e0!3m2!1sen!2sin!4v1710158912345"
                                            width="100%" height="200" style="border:0;" allowfullscreen=""
                                            loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                                        </iframe>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- Pricing area end here -->

    <!-- Contact area start here -->
    <section class="contact-seven-area">
        <div class="container">
            <div class="contact-seven__wrp">
                <div class="row g-0">
                    <div class="col-lg-6">
                        <div class="contact-four__form">
                            <div class="section-header mb-40">
                                <h6>Contact with us</h6>
                                <h2 class="wow splt-txt" data-splitting>Post Your Requirement</h2>
                                <p class="mt-3">Need help with a Product or have a question about our project? We're
                                    here for you.
                                </p>
                            </div>
                            <form action="#0">
                                <input type="text" placeholder="Name">
                                <input type="text" placeholder="Number">
                                <input type="email" placeholder="Email Address">
                                <textarea name="masage" id="masage" placeholder="Write your equipment"></textarea>
                                <button class="btn-one rounded-0 w-100" data-splitting data-text="Submit Now">Submit
                                    Now</button>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="contact-four__image imageLeftToRight wow">
                            <img src="{{ asset('website/assets/images/contact/contact-seven-image.jpg') }}" alt="image">
                            <div class="content">
                                <h4 class="text wow splt-txt" data-splitting>A trusted pool equipment provider with
                                    a knowledgeable team, delivering solutions that combine quality and innovation
                                </h4>                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Contact area end here -->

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