@extends('intro_site.layouts.master')

@section('content')
  <div data-bs-spy="scroll" data-bs-target="#navbar-example">
    <!-- Old preloader removed - now using centralized preloader -->



    <!-- main -->
        @include('intro_site.parts.slider')

    <!-- end of main -->

    <!-- Start About -->
          @include('intro_site.parts.about')

    <!-- End About -->

    <!-- Start features -->
            @include('intro_site.parts.features')

    <!-- End features -->

    <!-- Start app-screens -->
    @include('intro_site.parts.appScreen')

    <!-- End app-screens -->

    <!-- Start Clients Reviews -->
    @include('intro_site.parts.reviews')

    <!-- End Clients Reviews -->

    <!-- start faq -->
     @include('intro_site.parts.fqs')
    <!-- End faq -->

    <!-- Start download app -->
    @include('intro_site.parts.download')

    <!-- End download app -->

    <!-- Start contact -->
 
    @include('intro_site.parts.contact_us')
    <!-- End contact -->

  

    <!-- to top button  -->
    <button class="toTop">
      <i class="fa-light toTop-icon fa-arrow-up"></i>
    </button>
    <!-- end of to top button -->
  </div>
@endsection
