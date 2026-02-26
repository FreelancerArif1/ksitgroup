<!DOCTYPE html>
<html lang="en">
@php
$data  = DB::table('settings')->first();
@endphp
<head>
    <meta charset="utf-8">
    <title>@if($titles){{ $titles }} | @endif  Kaz Technologies</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" integrity="sha256-eZrrJcwDc/3uDhsdt61sL2oOBY362qM3lon1gyExkL0=" crossorigin="anonymous" />
      
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&family=Teko:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="{{asset('')}}assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{asset('')}}assets/css/fontawesome-all.css" rel="stylesheet">
    {{-- <link href="{{asset('')}}assets/css/owl.css" rel="stylesheet"> --}}
    <link href="{{asset('')}}assets/css/swiper.min.css" rel="stylesheet">
    <link href="{{asset('')}}assets/css/flaticon.css" rel="stylesheet">
    <link href="{{asset('')}}assets/css/animate.css" rel="stylesheet">
    <link href="{{asset('')}}assets/css/jquery-ui.css" rel="stylesheet">
    <link href="{{asset('')}}assets/css/jquery.fancybox.min.css" rel="stylesheet">
    <link href="{{asset('')}}assets/css/hover.css" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('')}}assets/css/jarallax.css">
    <link href="{{asset('')}}assets/css/custom-animate.css" rel="stylesheet">
    <link href="{{asset('')}}assets/css/style2.css" rel="stylesheet">
    <link href="{{asset('')}}assets/css/style.css" rel="stylesheet">
    <link href="{{asset('')}}assets/css/rtl.css" rel="stylesheet">
    <link href="{{asset('')}}assets/css/responsive.css" rel="stylesheet">
    <link rel="stylesheet" id="jssDefault" href="{{asset('')}}assets/css/colors/color-default.css">
    <link rel="shortcut icon" href="{{asset('')}}assets/images/favicon.png" id="fav-shortcut" type="image/x-icon">
    <link rel="icon" href="{{asset('')}}assets/images/favicon.png" id="fav-icon" type="image/x-icon">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <meta name="description" content="Kaz Technologies">
    <meta name="keywords" content="Kaz Technologies">
     <meta name="author" content="Kaz Technologies">
     <link href="{{asset('')}}assets/css/cloudtps.css" rel="stylesheet">
</head>

<body class="body-dark">

    <div class="page-wrapper">
        <!-- Preloader -->
        <div class="preloader">
            <div class="icon"></div>
        </div>
        <!-- Main Header -->
        <header class="main-header header-style-one header-style-seven">
            <div class="topbar-four">
                <div class="auto-container">
                    <p>Welcome to Kaz Technologies.</p>
                    <div class="right-content">
                        <div class="phone">
                            <span class="icon flaticon-call"></span><a href="tel:{{ $data->phone }}">{{ $data->phone }}</a>
                        </div><!-- /.phone -->
                        <ul class="list-unstyled social-links">
                            @if($data->facebook)
                                <li><a href="{{$data->pinterest}}"><span class="fab fa-facebook-square"></span></a></li>
                            @endif
                            @if($data->linkedin)
                                <li><a href="{{$data->linkedin}}"><span class="fab fa-linkedin"></span></a></li>
                            @endif
                            
                            @if($data->twitter)
                                <li><a href="{{$data->twitter}}"><span class="fab fa-twitter"></span></a></li>
                            @endif
                            @if($data->instagram)
                                <li><a href="{{$data->instagram}}"><span class="fab fa-instagram"></span></a></li>
                            @endif

                        </ul><!-- /.social-links -->
                    </div><!-- /.right-content -->
                </div><!-- /.auto-container -->
            </div><!-- /.topbar -->
            <!-- Header Upper -->
            <div class="header-upper">

                <div class="inner-container clearfix" style="background: #00000063;">
                    <div class="auto-container">
                        <!--Logo-->
                        <div class="logo-box">
                            <div class="logo">
                                <a href="{{ url('/') }}" title="Kaz Technologies">
                                    @if($data->logo)
                                        <img src="{{asset('')}}uploads/images/{{ $data->logo }}" id="thm-logo" alt="Logo">
                                    @else
                                    <img src="{{asset('')}}assets/images/logo.png" id="thm-logo" alt="Logo">
                                    @endif
                                </a>
                            </div>
                        </div>
                        <div class="nav-outer clearfix">
                            <!--Mobile Navigation Toggler-->
                            <div class="mobile-nav-toggler"><span class="icon flaticon-menu-2"></span><span
                                    class="txt">Menu</span></div>

                            <!-- Main Menu -->
                            <nav class="main-menu navbar-expand-md navbar-light">
                                <ul class="navigation clearfix">
                                    <li class="d theme2nav {{ Route::is('index') ? 'current' : '' }}"><a href="{{ url('/') }}">Home</a> </li>
                                    <li class="d theme2nav {{ Route::is('about') ? 'current' : '' }}"><a href="{{ url('/about') }}">About Us</a> </li>
                                    {{-- <li class="d {{ Route::is('team') ? 'current' : '' }}"><a href="{{ url('/our-team') }}">Our Team </a> </li> --}}
                                    <li class="d theme2nav {{ Route::is('how.works') ? 'current' : '' }}"><a href="{{ url('/how-it-works') }}">How It Works</a> </li>
                                    <li class="d theme2nav {{ Route::is('contact.page') ? 'current' : '' }}"><a href="{{ url('/contact') }}">Contact Us</a> </li>
                                    <li class="d theme2nav {{ Route::is('faq') ? 'current' : '' }}"><a href="{{ url('/faq') }}">FAQ</a> </li>
                                    
                                </ul>
                            </nav>
                        </div>

                    </div><!-- /.auto-container -->

                </div>
            </div>
            <!--End Header Upper-->

        </header>
        <!-- End Main Header -->

        <!--Mobile Menu-->
        <div class="side-menu__block">
            <div class="side-menu__block-overlay custom-cursor__overlay">
                <div class="cursor"></div>
                <div class="cursor-follower"></div>
            </div><!-- /.side-menu__block-overlay -->
            <div class="side-menu__block-inner ">
                <div class="side-menu__top justify-content-end">
                    <a href="#" class="side-menu__toggler side-menu__close-btn"><img src="{{asset('')}}assets/images/icons/close-1-1.png"
                            alt=""></a>
                </div><!-- /.side-menu__top -->


                <nav class="mobile-nav__container">
                    <!-- content is loading via js -->
                </nav>
                <div class="side-menu__sep"></div><!-- /.side-menu__sep -->
                
                <div class="side-menu__content">
                    <!--
                    <p>Linoor is a premium Template for Digital Agencies, Start Ups, Small Business and a wide range of
                        other agencies.</p>
                    <p><a href="mailto:needhelp@linoor.com">needhelp@linoor.com</a> <br> <a href="tel:888-999-0000">888
                            999 0000</a></p>
                            
                    <div class="side-menu__social">
                        <a href="#"><i class="fab fa-facebook-square"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-pinterest-p"></i></a>
                    </div>
                    -->
                </div>
                
                
                <!-- /.side-menu__content -->
            </div><!-- /.side-menu__block-inner -->
        </div><!-- /.side-menu__block -->

        <!--Search Popup-->
        <div class="search-popup">
            <div class="search-popup__overlay custom-cursor__overlay">
                <div class="cursor"></div>
                <div class="cursor-follower"></div>
            </div><!-- /.search-popup__overlay -->
            <div class="search-popup__inner">
                <form action="#" class="search-popup__form">
                    <input type="text" name="search" placeholder="Type here to Search....">
                    <button type="submit"><i class="fa fa-search"></i></button>
                </form>
            </div><!-- /.search-popup__inner -->
        </div><!-- /.search-popup -->
        
        
        <style>
            
            .side-menu__sep{
                display:none !important;
            }
        </style>