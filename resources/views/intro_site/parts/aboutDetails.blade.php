@extends('intro_site.layouts.master')

@section('content')
<div
    class="pages-body"
    data-bs-spy="scroll"
    data-bs-target="#navbar-example"
>

    <section class="breadcrumb-sec">
        <div class="container">
            <ol class="breadcrumb">
                <li class="item-home">
<a class="bread-link" href="{{ url('/') }}">{{ __('intro_site.home') }}</a>
                </li>
                <li class="active">
                    <span class="bread-current">{{ __('intro_site.about_us') }}</span>
                </li>
            </ol>
        </div>
    </section>

    <section class="page-about-sec page-general-sec">
        <div class="container">
<h3 class="page-sec-head">{{ __('intro_site.about_us') }}</h3>
            <p class="page-sec-para">
                {{ $about }}
            </p>
        </div>
    </section>

    <!-- Start download app -->
    @include('intro_site.parts.download')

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
