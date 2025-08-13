@extends('intro_site.layouts.master')

@section('content')
<body
  class="pages-body"
  data-bs-spy="scroll"
  data-bs-target="#navbar-example"
>
  <!-- preloader -->
  <div class="preloader-container">
    <div class="preloader"></div>
  </div>

  <!-- End preloader -->

  <section class="breadcrumb-sec">
    <div class="container">
      <ol class="breadcrumb">
        <li class="item-home">
          <a class="bread-link" href="{{ url('/') }}">الرئيسية</a>
        </li>
        <li class="active">
          <span class="bread-current"> {{ __('intro_site.faqs_title') }} </span>
        </li>
      </ol>
    </div>
  </section>

  <section class="page-faq-sec page-general-sec">
    <div class="container">
      <h3 class="page-sec-head wow animate__fadeInDown animate__animated">
        {{ __('intro_site.faqs_title') }}
      </h3>
      <div class="questions-parent">
        @foreach($fqs as $index => $faq)
          <div class="main-question">
            <div class="ques-details">
              <div class="ques-num">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</div>
              <h3 class="ques-text">{{ $faq->title }}</h3>
              <i class="fa-regular icon fa-plus"></i>
            </div>
            <div class="ques-answer">
              {{ $faq->description }}
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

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

  <!-- Scripts -->
  <script src="{{ asset('assets/js/jquery-3.7.0.min.js') }}"></script>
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
  <script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>
