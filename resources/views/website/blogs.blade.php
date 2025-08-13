@include('includes.header')

<main>

    <!-- Breadcrumb area start here -->
    <section class="breadcrumb-area" data-background="{{ asset('website/assets/images/banner/banner-inner.jpg') }}">
        <div class="container">
            <div class="breadcrumb__wrp">
                <div class="breadcrumb__item">
                    <h1 class="title">Latest Blog</h1>
                    <ul>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><i class="fa-light fa-angle-right"></i></li>
                        <li>Blog</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- Breadcrumb area end here -->

    <!-- Blog area start here -->
    <section class="blog-area pt-130 pb-20">
        <div class="container-lg">
            <div class="row g-5">
                @foreach ($data as $blog)
                @php                                   
                    $content1 = Illuminate\Support\Str::limit(strip_tags(html_entity_decode($blog->content)) ?? '', 150);
                @endphp
            
                    <div class="col-lg-4 wow fadeInLeft" data-wow-delay="00ms" data-wow-duration="1500ms">
                        <div class="blog__item">
                            <div class="blog__image">
                                <img src="{{ asset($blog->image) }}" alt="image" width="408px" height="284px">
                                <img src="{{ asset($blog->image) }}" alt="image" width="408px" height="284px">
                            </div>
                            <div class="blog__content">
                                <ul>
                                    {{-- <li>Branding</li> --}}
                                    <li class="date">{{ $blog->updated_at->diffForHumans() }}</li>
                                </ul>
                                <h4><a href="{{ route('blogs_details', ['url'=>$blog->url]) }}">{{ $blog->blog_name }}</a></h4>
                                <p>{{ $content1 }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
                
            </div>
        </div>
    </section>
    <!-- Blog area end here -->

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