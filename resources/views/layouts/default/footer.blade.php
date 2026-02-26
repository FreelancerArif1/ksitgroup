
        <!-- Main Footer -->
        <footer class="main-footer">
            <div class="auto-container">
                <!--Widgets Section-->
                <div class="widgets-section">
                    <div class="row clearfix">

                        <!--Column-->
                        <div class="column col-xl-5 col-lg-6 col-md-6 col-sm-12">
                            <div class="footer-widget logo-widget">
                                <div class="widget-content">
                                @php
                                    $data  = DB::table('settings')->first();
                                @endphp


                                <div class="logo-box">
                                    <div class="logo">
                                        <a href="{{ url('/') }}" title="Architechting Smarter Solutions | Infrastructure &amp; Cloud Solution Architects">
                                            @if($data->logo)
                                                <img src="{{asset('')}}uploads/images/{{ $data->logo }}" id="thm-logo" alt="Logo">
                                            @else
                                            <img src="{{asset('')}}assets/images/logo.png" id="thm-logo" alt="Logo">
                                            @endif
                                        </a>
                                    </div>
                                </div>


                                    <div class="text">Kaz Technologies is a specialized IT consulting firm based in Miami, FL. We help organizations navigate the technical complexity of Microsoft 365 migrations with speed, clarity, and confidence.</div>
                                   

                                </div>
                            </div>
                        </div>

                        <!--Column-->
                        {{-- <div class="column col-xl-3 col-lg-6 col-md-6 col-sm-12">
                            <div class="footer-widget links-widget">
                                <div class="widget-content">
                                    <h6>Services</h6>
                                    <ul>
                                        <li><a href="#">Technology Advisory</a></li>
                                        <li><a href="#">Network Architecture </a></li>
                                        <li><a href="#">Infrastructure Architecture </a></li>
                                        <li><a href="#">Cloud Architecture</a></li>
                                        <li><a href="#">Strategy & Roadmap Proposal </a></li>
                                        <li><a href="#">Risk Advisory</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div> --}}

                        <!--Column-->
                        <div class="column col-xl-3 col-lg-6 col-md-6 col-sm-12">
                            <div class="footer-widget info-widget">
                                <div class="widget-content">
                                    <h6>Contact</h6>
                                    <ul class="contact-info">
                                        <li class="address"><span class="icon flaticon-pin-1"></span> 
                                            {{ $data->address }}
                                        </li>
                                        <li><span class="icon flaticon-call"></span><a href="{{ $data->phone }}"> {{ $data->phone }}</a></li>
                                        <li><span class="icon flaticon-email-2"></span><a
                                                href="mailto:{{ $data->email }}">{{ $data->email }}</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!--Column-->
                        <div class="column col-xl-4 col-lg-6 col-md-6 col-sm-12">
                            <div class="footer-widget newsletter-widget">
                                <div class="widget-content">
                                    <h6>Follow Us</h6>
                                    
                             
                                                        
                                    <ul class="social-links clearfix">
                                        @if($data->facebook)
                                            <li><a href="{{$data->pinterest}}"><span class="fab fa-facebook"></span></a></li>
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

                                       
                                    </ul>
                                    
                                    
                                    {{--
                                    <div class="newsletter-form">
                                        <form method="post" action="{{route('newslater.submit')}}">
                                        @csrf
                                            <div class="form-group clearfix">
                                                <input name="email" type="email" value="" placeholder="Email Address"
                                                    required="">
                                                <button type="submit" class="theme-btn"><span class="fa fa-envelope"></span></button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="text message">
                                        @if(Session::has('message'))
                                            <p style="color:#fff;padding-top: 0px;padding-left:0px;">{{ Session::get('message') }}</p>
                                        @endif
                                        @if($errors->first('email'))
                                            <p style="color:red;padding-top:0px;padding-left: 0px;">{{ $errors->first('email') }}</p>
                                        @endif
                                    </div>

                                    <div class="text">Sign up for our latest news & articles. We won’t give you spam
                                        mails.</div>
                                        --}}
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <div class="auto-container">
                    <div class="inner clearfix">
                        <div class="copyright">&copy; Copyright © 2025 Kaz Technologies, All Right Reserved</div>
                    </div>
                </div>
            </div>

        </footer>

    </div>
    <!--End pagewrapper-->

    <a href="#" data-target="html" class="scroll-to-target scroll-to-top"><i class="fa fa-angle-up"></i></a>



    <script src="{{ asset('') }}assets/js/jquery.js"></script>
    <script src="{{ asset('') }}assets/js/popper.min.js"></script>
    <script src="{{ asset('') }}assets/js/bootstrap.min.js"></script>
    <script src="{{ asset('') }}assets/js/TweenMax.js"></script>
    <script src="{{ asset('') }}assets/js/jquery-ui.js"></script>
    <script src="{{ asset('') }}assets/js/jquery.fancybox.js"></script>
    {{-- <script src="{{ asset('') }}assets/js/owl.js"></script> --}}
    <script src="{{ asset('') }}assets/js/swiper.min.js"></script>
    <script src="{{ asset('') }}assets/js/mixitup.js"></script>
    <script src="{{ asset('') }}assets/js/appear.js"></script>
    <script src="{{ asset('') }}assets/js/wow.js"></script>
    <script src="{{ asset('') }}assets/js/jquery.easing.min.js"></script>
    <script src="{{ asset('') }}assets/js/jarallax.min.js"></script>
    <script src="{{ asset('') }}assets/js/custom-script.js"></script>

</body>

</html>