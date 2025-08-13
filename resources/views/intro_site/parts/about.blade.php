<section class="about" id="about-sec">
    <div class="container">
        <h4 class="sub-title">{{ __('intro_site.about_title') }}</h4>
        <p class="para">
{{ $about }}
        </p>
        <div class="readmore-holder">
<a href="{{ route('site.about-us') }}" class="read-more">
    {{ __('intro_site.read_more') }}
</a>
        </div>
        <div class="items">
          <div
            class="item"
            data-aos-easing="ease-out-cubic"
            data-aos-duration="400"
            data-aos="fade-up"
            data-aos-delay="0"
          >
            <i class="fa-regular fa-rocket-launch icon"></i>
            <h4 class="title">{{ __('intro_site.feature_easy_order') }}</h4>
          </div>
          <div
            class="item"
            data-aos-easing="ease-out-cubic"
            data-aos-duration="400"
            data-aos="fade-up"
            data-aos-delay="150"
          >
            <i class="fa-regular fa-truck icon"></i>
            <h4 class="title">{{ __('intro_site.feature_precise_delivery') }}</h4>
          </div>
          <div
            class="item"
            data-aos-easing="ease-out-cubic"
            data-aos-duration="400"
            data-aos="fade-up"
            data-aos-delay="200"
          >
            <i class="fa-regular fa-gift icon"></i>
            <h4 class="title">{{ __('intro_site.feature_rewards') }}</h4>
          </div>
          <div
            class="item"
            data-aos-easing="ease-out-cubic"
            data-aos-duration="400"
            data-aos="fade-up"
            data-aos-delay="250"
          >
            <i class="fa-regular fa-bell icon"></i>
            <h4 class="title">{{ __('intro_site.feature_tracking') }}</h4>
          </div>
        </div>
    </div>
</section>
