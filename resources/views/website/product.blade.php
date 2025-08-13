@include('includes.header')

<main>

    <!-- Start main-content -->
    <section class="breadcrumb-area" data-background="{{ asset('website/assets/images/banner/banner-inner.jpg') }}">
        <div class="container">
            <div class="breadcrumb__wrp">
                <div class="breadcrumb__item">
                    <h1 class="title">{{ $products->first()->category->name ?? $categories->first()->name }}</h1>
                    <ul>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><i class="fa-light fa-angle-right"></i></li>
                        <li><a href="#">Product</a></li>
                    </ul>
                    <h3>{{ $products->first()->category->heading ?? $categories->first()->heading }}</h3>
                </div>
            </div>
        </div>
    </section>
    <!-- end main-content -->

    <!--Start Services Details-->
    <section class="services-details position-relative overflow-hidden pt-120 pb-120">
        <div class="container-lg">
            <div class="offer__wrp">
                <div class="row">
                    <!--Start Services Details Sidebar-->
                    <div class="col-xl-4 col-lg-4">
                        <div class="service-sidebar">
                            <!--Start Services Details Sidebar Single-->
                            <div class="sidebar-widget service-sidebar-single">
                                <div class="sidebar-service-list">
                                    <ul>
                                        @foreach ($categories as $category)
                                            <li>
                                                <a href="{{ route('product', ['category'=> $category->id]) }}" class="{{ $category->id == 16 ? 'current' : '' }}">
                                                    <i class="fas fa-angle-right"></i>
                                                    <span>{{ $category->name }}</span>
                                                </a>
                                            </li>
                                        @endforeach                                                                                

                                    </ul>
                                </div>

                                <div class="service-details-help">
                                    <div class="help-shape-1"></div>
                                    <div class="help-shape-2"></div>
                                    <h2 class="help-title">Contact with <br /> us for any <br /> advice</h2>
                                    <div class="help-icon">
                                        <span class="fa-regular fa-headset"></span>
                                    </div>
                                    <div class="help-contact">
                                        <p>Need help? Talk to an expert</p>
                                        <a href="tel:9811698385"> +919811698385 </a>
                                        <a href="tel:9719098585"> +919719098585</a>
                                    </div>
                                </div>

                                <!--Start Services Details Sidebar Single-->
                                <div class="sidebar-widget service-sidebar-single mt-4">
                                    <div class="service-sidebar-single-btn wow fadeInUp" data-wow-delay="0.5s"
                                        data-wow-duration="1200m">
                                        <a href="#" class="theme-btn btn-one d-flex align-items-center"><span
                                                class="fas fa-file-pdf opacity-100"></span> Download Brochure</a>
                                    </div>
                                </div>
                            </div>
                            <!--End Services Details Sidebar-->
                        </div>
                    </div>

                    <!--Start Services Details Content-->
                    <div class="col-xl-8 col-lg-8">
                        <div class="services-details__content position-relative overflow-hidden px-3">
                            @php
                                $image1 = $products->first()->category->image ?? $categories->first()->image;
                                $sub_heading1 = $products->first()->category->sub_heading ?? $categories->first()->sub_heading;
                                $content1 = $products->first()->category->content ?? $categories->first()->content;
                            @endphp
                            <img class="w-100" src="{{ asset($image1) }}" alt="" />
                            <h3 class="mt-4">{{ $sub_heading1 }}</h3>
                            <p>{!! $content1 !!}</p>
                            <div class="content mt-40">
                                <div class="text">
                                    <h3>Swimming {{ $products->first()->category->name ?? $categories->first()->name; }} List</h3>

                                </div>
                                <div class="feature-list mt-4">
                                    <div class="row clearfix">
                                        @if($products->isNotEmpty())
                                        @foreach ($products as $product)                                            
                                            <div class="col-lg-6 col-md-6 col-sm-12 column product-item">
                                                <div class="product_image">
                                                    <a href="{{ route('product_details', ['category'=>$product->category->id, 'slug'=>$product->url]) }}"> <img
                                                        src="{{ asset($product->image) }}" alt="">


                                                    <i class="fa-solid fa-arrow-right fa-3x"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        @endforeach  
                                        @endif                                      
                                    </div>
                                </div>                                
                            </div>
                            <div class="innerpage mt-25">
                                <h3>Frequently Asked Question</h3>
                                <p>Lorem ipsum is simply free text used by copytyping refreshing. Neque porro est
                                    qui dolorem ipsum quia quaed inventore veritatis et quasi architecto beatae
                                    vitae dicta sunt explicabo.</p>
                                <ul class="accordion-box mt-30 wow fadeInRight">
                                    <!--Block-->
                                    <li class="accordion block">
                                        <div class="acc-btn">Is my technology allowed on tech?
                                            <div class="icon fa fa-plus"></div>
                                        </div>
                                        <div class="acc-content">
                                            <div class="content">
                                                <div class="text">There are many variations of passages the majority
                                                    have suffered alteration in some fo injected humour, or
                                                    randomised words believable.</div>
                                            </div>
                                        </div>
                                    </li>
                                    <!--Block-->
                                    <li class="accordion block active-block">
                                        <div class="acc-btn active">How to soft launch your business?
                                            <div class="icon fa fa-plus"></div>
                                        </div>
                                        <div class="acc-content current">
                                            <div class="content">
                                                <div class="text">There are many variations of passages the majority
                                                    have suffered alteration in some fo injected humour, or
                                                    randomised words believable.</div>
                                            </div>
                                        </div>
                                    </li>
                                    <!--Block-->
                                    <li class="accordion block">
                                        <div class="acc-btn">How to turn visitors into contributors
                                            <div class="icon fa fa-plus"></div>
                                        </div>
                                        <div class="acc-content">
                                            <div class="content">
                                                <div class="text">There are many variations of passages the majority
                                                    have suffered alteration in some fo injected humour, or
                                                    randomised words believable.</div>
                                            </div>
                                        </div>
                                    </li>
                                    <!--Block-->
                                    <li class="accordion block">
                                        <div class="acc-btn">How can i find my solutions?
                                            <div class="icon fa fa-plus"></div>
                                        </div>
                                        <div class="acc-content">
                                            <div class="content">
                                                <div class="text">There are many variations of passages the majority
                                                    have suffered alteration in some fo injected humour, or
                                                    randomised words believable.</div>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!--End Services Details Content-->
                </div>
            </div>
        </div>
    </section>
    <!--End Services Details-->

</main>

@include('includes.footer') 