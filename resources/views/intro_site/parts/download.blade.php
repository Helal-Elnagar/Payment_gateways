<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<section class="download-app">
      <div class="download-bg">
        <div class="container">
          <div class="download-parent">
            <img
              data-aos="fade-left"
              data-aos-easing="ease-out-cubic"
              data-aos-duration="500"
              class="cta-mob"
              src="{{ asset('assets/images/cta-mobile.png') }}" alt=""
            />
            <div
              class="content"
              data-aos="fade-down"
              data-aos-easing="ease-out-cubic"
              data-aos-duration="500"
              data-aos-delay="300"
            >
             <h3 class="head">
              {{ __('intro_site.Your opportunity has arrived!') }}
             </h3>
<p class="para">{{ __('intro_site.Become a delivery representative and earn extra income easily') }}</p>

              
              <div class="download-links">
                <a href="#">
                  <img class="img-fluid" src="{{ asset('assets/images/google-play.svg') }}" alt="" />
                </a>
                <a href="#">
                  <img class="img-fluid" src="{{ asset('assets/images/app-store.svg') }}" alt="" />
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>