@include('includes.header')

<main>

    <!-- Breadcrumb area start here -->
    <section class="breadcrumb-area" data-background="{{ asset('website/assets/images/banner/banner-inner.jpg') }}">
        <div class="container">
            <div class="breadcrumb__wrp">
                <div class="breadcrumb__item">
                    <h1 class="title">Blog Details</h1>
                    <ul>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><i class="fa-light fa-angle-right"></i></li>
                        <li>Blog Details</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- Breadcrumb area end here -->

    <!--Blog Details Start-->
    <section class="blog-details pt-120 pb-120">
        <div class="container-lg">
            <div class="funfact__wrp">
                <div class="row">
                    <div class="col-xl-8 col-lg-7">
                        <div class="blog-details__left">
                            <div class="blog-details__img">
                                <img src="{{ asset($blog->image) }}" alt="">
                                <div class="blog-details__date">
                                    <span class="day">{{ $blog->created_at->format('d') }}</span>
                                    <span class="month">{{ $blog->created_at->format('M') }}</span>
                                </div>
                            </div>
                            <div class="blog-details__content">
                                <ul class="list-unstyled blog-details__meta">
                                    {{-- <li>
                                        <a href="blog-details.html"><i class="fas fa-user-circle"></i> Admin</a>
                                    </li> --}}
                                    {{-- <li><a href="blog-details.html"><i class="fas fa-comments"></i> 02
                                            Comments</a>
                                    </li> --}}
                                </ul>
                                <h3 class="blog-details__title">{{$blog->blog_name}}</h3>
                                
                                {!! $blog->content !!}
                            </div>
                            {{-- <div class="blog-details__bottom">
                                <p class="blog-details__tags"> <span>Tags</span> <a
                                        href="blog-details.html">Business</a> <a href="blog-details.html">Agency</a>
                                </p>
                                <div class="blog-details__social-list"> <a href="blog-details.html"><i
                                            class="fab fa-twitter"></i></a> <a href="blog-details.html"><i
                                            class="fab fa-facebook"></i></a> <a href="blog-details.html"><i
                                            class="fab fa-pinterest-p"></i></a> <a href="blog-details.html"><i
                                            class="fab fa-instagram"></i></a> </div>
                            </div> --}}
                            {{-- <div class="nav-links">
                                <div class="prev">
                                    <a href="blog-details.html" rel="prev">Bring to the table win-win survival
                                        strategies</a>
                                </div>
                                <div class="next">
                                    <a href="blog-details.html" rel="next">How to lead a healthy &amp; well-balanced
                                        life</a>
                                </div>
                            </div> --}}

                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-5">
                        <div class="sidebar">
                            <div class="sidebar__single sidebar__search">
                                <form action="{{ route('blogs') }}" class="sidebar__search-form">
                                    <input type="search" name="search" placeholder="Search here">
                                    <button type="submit"><i class="far fa-search"></i></button>
                                </form>
                            </div>
                            <div class="sidebar__single sidebar__post">
                                <h3 class="sidebar__title">Latest Posts</h3>
                                <ul class="sidebar__post-list list-unstyled">
                                    @foreach ($blogs as $data)
                                        <li>
                                            <div class="sidebar__post-image"> <img
                                                    src="{{ $data->image }}" alt="{{ $data->name }}"> </div>
                                            <div class="sidebar__post-content">
                                                <h3><a href="{{ route('blogs_details', ['url'=>$data->url]) }}">{{ $data->name }}</a>
                                                </h3>
                                            </div>
                                        </li>
                                    @endforeach

                                </ul>
                            </div>
                            {{-- <div class="sidebar__single sidebar__category">
                                <h3 class="sidebar__title">Categories</h3>
                                <ul class="sidebar__category-list list-unstyled">
                                    <li><a href="blog-details.html">Blueprint Design<span
                                                class="icon-right-arrow"></span></a> </li>
                                    <li class="active"><a href="blog-details.html">Transforming Design<span
                                                class="icon-right-arrow"></span></a></li>
                                    <li><a href="blog-details.html">Landscape Design<span
                                                class="icon-right-arrow"></span></a> </li>
                                    <li><a href="blog-details.html">Urban Design<span
                                                class="icon-right-arrow"></span></a> </li>
                                    <li><a href="blog-details.html">industrial design<span
                                                class="icon-right-arrow"></span></a> </li>
                                </ul>
                            </div> --}}
                            {{-- <div class="sidebar__single sidebar__tags">
                                <h3 class="sidebar__title">Tags</h3>
                                <div class="sidebar__tags-list"> <a href="#">All Project</a> <a
                                        href="#">Consultancy</a> <a href="#">Experience</a> <a href="#">Interior</a>
                                    <a href="#">Design</a>
                                </div>
                            </div> --}}


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--Blog Details End-->

</main>

@include('includes.footer') 