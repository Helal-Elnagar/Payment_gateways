<header>
      <div class="container">
        <div class="header-content">
          <a class="logo" href="index.html">
            <img src="{{ asset('assets/images/logo.png') }}" alt="logo" class="img-fluid" />
          </a>
          <div class="navigation">
            <ul class="big-menu list-unstyled">
                <li><a href="#about-sec">{{ __('site.about_us') }}</a></li>
              <li><a href="#features-sec">{{ __('site.app_features') }}</a></li>
              <li><a href="#appScreens-sec">{{ __('site.app_images') }}</a></li>
              <li><a href="#clientReview-sec">{{ __('site.clients_reviews') }}</a></li>
              <li><a href="#faq-sec">{{ __('site.fqs') }}</a></li>
              <li><a href="#contact-sec">{{ __('site.contact_us') }}</a></li>
   <li>
                        @php $isRtl = app()->getLocale() == 'ar'; @endphp
                        @if ($isRtl)
                            <a href="{{ url('lang/en') }}">
                                English 
                            </a>
                        @else
                            <a href="{{ url('lang/ar') }}">
                                عربي 
                            </a>
                        @endif
                    </li>
                              </ul>
          </div>
          <div class="links-bars-holder">
            <div class="header-links">
              <a href="#">
                <i class="fa-brands google fa-google-play icon"></i>
              </a>
              <a href="#">
                <i class="fa-brands apple fa-apple icon"></i>
              </a>
            </div>
            <button class="openBtn"><i class="fa-regular fa-bars"></i></button>
          </div>
        </div>
      </div>
    </header>