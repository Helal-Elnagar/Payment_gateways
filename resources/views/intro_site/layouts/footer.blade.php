<footer>
      <div class="container">
        <div class="footer-content">
          <div class="main-links">
          <a href="{{ route('site.about-us') }}">
    {{ __('intro_site.about_us') }}


              <a href="{{ route('site.terms') }}">
    {{ __('intro_site.terms_and_conditions') }}
</a>

</a>
            <a href="{{ route('site.privacy') }}">{{ __('intro_site.privacy') }}</a>

            <a href="{{ route('site.fqs') }}" >{{ __('intro_site.fqs') }}</a>

          </div>
          <p class="copyright"> {{ __('site.copyright') }} 2025</p>
            <div class="tasawk">
                {{ __('site.design_by') }}
                <a target="_blank" href="https://tasawk.com.sa/">
                    <img src="{{ asset('assets/images/tasawk-ar-dark.png') }}" alt="" />
                </a>
            </div>
        </div>
      </div>
    </footer>

    <!-- JavaScript Files -->
    <script src="{{ asset('assets/js/jquery-3.7.0.min.js')}}"></script>
    <script src="{{ asset('assets/js/swiper-bundle.min.js') }}"></script>
    <script
      src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.9/js/select2.min.js"
      integrity="sha512-9p/L4acAjbjIaaGXmZf0Q2bV42HetlCLbv8EP0z3rLbQED2TAFUlDvAezy7kumYqg5T8jHtDdlm1fgIsr5QzKg=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    ></script>
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script
      src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"
      integrity="sha512-A7AYk1fGKX6S2SsHywmPkrnzTZHrgiVT7GcQkLGDe2ev0aWb8zejytzS8wjo7PGEXKqJOrjQ4oORtnimIRZBtw=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    ></script>
    <script src="{{ asset('assets/js/main.js')}}"></script>
    
    <!-- Preloader Hide Script -->
    <script>
      $(window).on('load', function() {
        // Hide preloader when everything is loaded
        $('#pagePreloader').addClass('fade-out');
        $('body').removeClass('loading');
        
        // Remove preloader from DOM after transition
        setTimeout(function() {
          $('#pagePreloader').remove();
        }, 500);
      });
      
      // Fallback: Hide preloader after 3 seconds if window load doesn't fire
      setTimeout(function() {
        if ($('#pagePreloader').length) {
          $('#pagePreloader').addClass('fade-out');
          $('body').removeClass('loading');
          setTimeout(function() {
            $('#pagePreloader').remove();
          }, 500);
        }
      }, 3000);
    </script>
  </body>
</html>

    