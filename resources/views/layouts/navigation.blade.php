<style>
    svg, ul li{
        color: #3F3B89 !important;
    }
    
    </style>
    <nav class="navbar navbar-light navbar-vertical navbar-expand-xl" style="display: none;">
        <script>
          var navbarStyle = localStorage.getItem("navbarStyle");
          if (navbarStyle && navbarStyle !== 'transparent') {
            document.querySelector('.navbar-vertical').classList.add(`navbar-${navbarStyle}`);
          }
        </script>
        <div class="d-flex align-items-center navbar-glass" style="margin-left: -15px; padding-left: 15px;max-height: 50px !important;">
          <div class="toggle-icon-wrapper">
            <button class="btn navbar-toggler-humburger-icon navbar-vertical-toggle" data-bs-toggle="tooltip" data-bs-placement="left" title="Toggle Navigation"><span class="navbar-toggle-icon"><span class="toggle-line"></span></span></button>
          </div><a class="navbar-brand bg-white p-2" href="{{route('category.index')}}">
            <div class="d-flex align-items-center py-3"><img class="me-2" src="{{asset('uploads/logo/logo.png')}}" alt="" width="70" /><span class="font-sans-serif text-primary"></span></div>
          </a>
        </div>
        <div class="collapse navbar-collapse" id="navbarVerticalCollapse">
          <div class="navbar-vertical-content scrollbar">
            <ul class="navbar-nav flex-column mb-3" id="navbarVerticalNav">
                <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                    <div class="col-auto navbar-vertical-label">Main</div>
                    <div class="col ps-0">
                      <hr class="mb-0 navbar-vertical-divider">
                    </div>
                </div>
                <li class="nav-item"><!-- label-->
                    <a class="nav-link {{ request()->is('/banner*') || trim($__env->yieldContent('menu')) == 'banner' ? 'active' : 'dashboard' }}" href="{{ route('banner.index') }}" role="button">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon"><span class="fas fa-chart-pie"></span></span>
                            <span class="nav-link-text ps-1">Banners</span>
                        </div>
                    </a>                    
                </li>  
                
                <li class="nav-item"><!-- label-->
                    <a class="nav-link {{ request()->is('/category*') || trim($__env->yieldContent('menu')) == 'category' ? 'active' : 'category' }}" href="{{ route('category.index') }}" role="button">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon"><span class="fas fa-folder"></span></span>
                            <span class="nav-link-text ps-1">Category</span>
                        </div>
                    </a>
                    
                </li>  
                <li class="nav-item"><!-- label-->
                  <a class="nav-link {{ request()->is('/products*') || trim($__env->yieldContent('menu')) == 'product' ? 'active' : 'product' }}" href="{{ route('product.index') }}" role="button">
                      <div class="d-flex align-items-center">
                          <span class="nav-link-icon"><span class="fas fa-shopping-cart"></span></span>
                          <span class="nav-link-text ps-1">Products</span>
                      </div>
                  </a>                  
              </li>  

              <li class="nav-item"><!-- label-->
                <a class="nav-link {{ request()->is('/blogs*') || trim($__env->yieldContent('menu')) == 'blog' ? 'active' : 'blog' }}" href="{{ route('blog.index') }}" role="button">
                    <div class="d-flex align-items-center">
                        <span class="nav-link-icon"><span class="fas fa-blog"></span></span>
                        <span class="nav-link-text ps-1">Blog</span>
                    </div>
                </a>                  
              </li>  

              <li class="nav-item"><!-- label-->
                <a class="nav-link {{ request()->is('/careers*') || trim($__env->yieldContent('menu')) == 'careers' ? 'active' : 'careers' }}" href="{{ route('career') }}" role="button">
                    <div class="d-flex align-items-center">
                        <span class="nav-link-icon"><span class="fas fa-graduation-cap"></span></span>
                        <span class="nav-link-text ps-1">Career</span>
                    </div>
                </a>                  
              </li> 
              
              <li class="nav-item"><!-- label-->
                <a class="nav-link {{ request()->is('/job-applications*') || trim($__env->yieldContent('menu')) == 'job-applications' ? 'active' : 'careers' }}" href="{{ route('career.job_applications') }}" role="button">
                    <div class="d-flex align-items-center">
                        <span class="nav-link-icon"><span class="fas fa-briefcase"></span></span>
                        <span class="nav-link-text ps-1">Job Applications</span>
                    </div>
                </a>                  
              </li> 
    
                
                        
            </ul>        
          </div>
        </div>
    </nav>
      
      <nav class="navbar navbar-light navbar-glass navbar-top navbar-expand-lg" style="display: none;">
        
      </nav>
    