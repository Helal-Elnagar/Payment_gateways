<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="" />
  <meta name="keywords" content="" />
  <link rel="icon" href="{{ asset('assets/images/favicon.png') }}" type="image/webp" />

  <!-- Preloader CSS - Load first to prevent FOUC -->
  <style>
    .page-preloader {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: #ffffff;
      z-index: 9999;
      display: flex;
      align-items: center;
      justify-content: center;
      opacity: 1;
      visibility: visible;
      transition: opacity 0.5s ease, visibility 0.5s ease;
    }
    .page-preloader.fade-out {
      opacity: 0;
      visibility: hidden;
    }
    .preloader-spinner {
      width: 50px;
      height: 50px;
      border: 4px solid #f3f3f3;
      border-top: 4px solid #00aaff;
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
    body.loading {
      overflow: hidden;
    }
  </style>

  <link rel="stylesheet" href="{{ asset('assets/style/swiper-bundle.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/style/all.min.css') }}" />
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.9/css/select2.min.css"
    integrity="sha512-nMNlpuaDPrqlEls3IX/Q56H36qvBASwb3ipuo3MxeWbsQB1881ox0cRv7UPTgBlriqoynt35KjEwgGUeUXIPnw=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer"
  />
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css"
    integrity="sha512-1cK78a1o+ht2JcaW6g8OXYwqpev9+6GqOkz9xmBN9iUUhIndKtxwILGWYOSibOKjLsEdjyjZvYDq/cZwNeak0w=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer"
  />

      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" integrity="sha512-vKMx8UnXk60zUwyUnUPM3HbQo8QfmNx7+ltw8Pm5zLusl1XIfwcxo8DbWCqMGKaWeNxWA8yrx5v3SaVpMvR3CA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

@php $isRtl = app()->getLocale() == 'ar'; @endphp
    @if ($isRtl)
        <link rel="stylesheet" href="{{ asset('assets/style/bootstrap.rtl.min.css') }}">
    @else
        <link rel="stylesheet" href="{{ asset('assets/style/bootstrap.min.css') }}">
    @endif  <link rel="stylesheet" href="{{ asset('assets/style/main.css') }}" />
  <title>Ezhal</title>
  
  <!-- Preloader JavaScript - Load early to prevent FOUC -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      document.body.classList.add('loading');
    });
  </script>
</head>
<body class="loading">
  <!-- Page Preloader -->
  <div class="page-preloader" id="pagePreloader">
    <div class="preloader-spinner"></div>
  </div>