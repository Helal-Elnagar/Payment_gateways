<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<main class="mainBanner">
  <div class="container">
    <div class="main-content">
      <div class="banner-desc">
        <h1
          class="main-title"
          data-aos-duration="400"
          data-aos-easing="ease-out-cubic"
          data-aos="fade-down"
        >
                {{ __('intro_site.Your water delivered right to your doorstep — whenever it suits you!') }} 
        </h1>
        <h3
          data-aos-delay="500"
          data-aos-duration="400"
          data-aos-easing="ease-out-cubic"
          data-aos="fade-down"
          class="second-title"
        >
              {{ __('intro_site.Whether for your home, office, or weekend getaway – we’ll deliver it to you!') }} 
        </h3>
        <div class="download-links">
          <a href="#">
            <img
              class="google img-fluid"
              src="{{ asset('assets/images/google-play.svg') }}"
              alt="Google Play"
            />
          </a>
          <a href="#">
            <img
              class="apple img-fluid"
              src="{{ asset('assets/images/app-store.svg') }}"
              alt="App Store"
            />
          </a>
        </div>
      </div>
      <div class="hero-mobile">
        <img
          class="hero-mobile"
          data-aos-easing="ease-out-cubic"
          data-aos-duration="500"
          data-aos="fade-right"
          data-aos-delay="800"
          src="{{ asset('assets/images/hero-bg.png') }} "
          alt="Water Delivery Banner"
        />
      </div>
    </div>
  </div>
  <a href="#about-sec" class="scroll-btn">
    <span></span>
  </a>
</main>
