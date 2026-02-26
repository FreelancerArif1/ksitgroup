<!-- Banner Section -->
    <section class="banner-section-four">

            <!-- If we need navigation buttons -->
            <div class="banner-section-four__nav">
                <div class="swiper-button-prev" id="banner-section-four__swiper-button-next"><i
                        class="fa fa-angle-up"></i>
                </div>
                <div class="swiper-button-next" id="banner-section-four__swiper-button-prev"><i
                        class="fa fa-angle-down"></i></div>
            </div><!-- /.banner-section-four__nav -->
            <div class="swiper-container thm-swiper__slider" data-swiper-options='{
                "slidesPerView": 1,
                "loop": true,
                "effect": "fade",
                "autoplay": {
                    "delay": 5000
                },
                "navigation": {
                    "nextEl": "#banner-section-four__swiper-button-next",
                    "prevEl": "#banner-section-four__swiper-button-prev"
                }
            }'>
                <div class="swiper-wrapper">
                    @if ($allslider)
                        @foreach ($allslider as $data)
                        <div class="swiper-slide">
                            <div class="image-layer"
                                style="background-image: url({{ asset('uploads') }}/images/slider/{{ $data->image }})">
                            </div>
                            <div class="auto-container">
                                <div class="row">
                                    <div class="col-xl-7 col-lg-7">
                                        <h2> {{ $data->title }}</h2>
                                        <p>{{ $data->subtitle_up }}</p>
                                        @if($data->btn_text)
                                            <a href="{{ $data->btn_link }}" class="theme-btn btn-style-three">{{ $data->btn_text }}</a>
                                        @endif
                                        <!-- /.thm-btn dynamic-radius -->
                                    </div><!-- /.col-lg-7 text-right -->
                                </div><!-- /.row -->
                            </div><!-- /.container -->
                        </div><!-- /.swiper-slide -->
                        @endforeach
                    @endif


                </div><!-- /.swiper-wrapper -->
            </div><!-- /.swiper-container thm-swiper__slider -->
        </section><!-- /.banner-section-four -->
<!--End Banner Section -->














<!--About Section-->
<section id="who_we_are" class="about-section about-section__dark">
    <div class="auto-container">
        <div class="row clearfix">
            <!--Image Column-->
            <div class="image-column col-xl-6 col-lg-12 col-md-12 col-sm-12">
                <div class="inner">
                    <div class="image-block wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms"><img
                            src="{{asset('')}}assets/images/whoweare2.jpg" alt=""></div>
                    <div class="image-block wow fadeInUp" data-wow-delay="300ms" data-wow-duration="1500ms"><img
                            src="{{asset('')}}assets/images/whoweare1.jpg" alt=""></div>
                </div>
            </div>
            <!--Text Column-->
            <div class="text-column col-xl-6 col-lg-12 col-md-12 col-sm-12">
                <div class="inner">
                    <div class="sec-title">
                        <h2>Who We Are<span class="dot"></span></h2>
                        <!-- <div class="lower-text">
            
                        </div> -->
                    </div>
                    <div class="text">
                        <p>
                            Kaz Technologies is a specialized IT consulting firm based in Miami, FL. We help organizations navigate the technical complexity of Microsoft 365 migrations with speed, clarity, and confidence. Whether you're managing a merger or upgrading platforms, our team ensures every user, device, and service transitions securely and without disruption.
                        </p>
                    </div>
                    <!-- <div class="text clearfix">
                        <ul>
                            <li></li>
                        </ul>
                        <div class="since"><span class="txt">Since <br>2008</span></div>
                    </div> -->
                    <!-- <div class="link-box">
                        <a class="theme-btn btn-style-one" href="about.html">
                            <i class="btn-curve"></i>
                            <span class="btn-title">Discover More</span>
                        </a>
                    </div> -->
                </div>
            </div>
        </div>
    </div>
</section>




<!--Why Kaz Technologies?-->
<section id="why_need" class="about-section about-section__dark">
    <div class="auto-container">
        <div class="row clearfix">

            <!--Text Column-->
            <div class="text-column col-xl-6 col-lg-12 col-md-12 col-sm-12">
                <div class="inner">
                    <div class="sec-title">
                        <h2>Why Kaz Technologies?<span class="dot"></span></h2>
                    </div>
                    <div class="text">
                        <b>Cut Through Migration Complexity with Confidence</b>
                        <p>
                            We’re a Miami-based IT consulting firm focused exclusively on Microsoft 365 migrations. Our proprietary migration agent streamlines every stage of desktop deployment and tenant-to-tenant transitions — all while minimizing downtime and preserving user experience.
                        </p>
                    </div>
                </div>
            </div>

            <!--Image Column-->
            <div class="image-column col-xl-6 col-lg-12 col-md-12 col-sm-12">
                <div class="inner">
                    <div class="image-block wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms"><img
                            src="{{asset('')}}assets/images/why2.jpg" alt=""></div>
                    <div class="image-block wow fadeInUp" data-wow-delay="300ms" data-wow-duration="1500ms"><img
                            src="{{asset('')}}assets/images/why1.png" alt=""></div>
                </div>
            </div>

        </div>
    </div>
</section>

<!--What Our Tool Delivers-->
<section class="agency-section agency-section__dark">
    <div class="container-fluid">
        <div class="row clearfix">
            <div class="left-col col-xl-12 col-lg-12 col-md-12 col-sm-12">
                <div class="inner">
                    <div class="sec-title text-center">
                        <h2>What Our Tool Delivers<span class="dot"> </span></h2>
                        <div class="lower-text mylonger">
                            Automation That Actually Works
                        </div>
                    </div>

                    <!--Default Tabs-->
                    <div class="default-tabs tabs-box">

                        <!--Tab Btns-->
                        <ul class="tab-btns tab-buttons clearfix text-center">
                            <li data-tab="#tab-1" class="tab-btn active-btn"><span> Outlook Profile Reconfiguration</span></li>
                            <li data-tab="#tab-2" class="tab-btn"><span>Teams & OneDrive Cutover</span></li>
                            <li data-tab="#tab-3" class="tab-btn"><span>License & Sign-In Cleanup</span></li>
                            <li data-tab="#tab-4" class="tab-btn"><span>Device Re-authentication</span></li>
                            <li data-tab="#tab-5" class="tab-btn"><span>Desktop App Realignment</span></li>
                            <li data-tab="#tab-6" class="tab-btn"><span>No End-User Disruption</span></li>
                        </ul>

                        <!--Tabs Container-->
                        <div class="tabs-content">

                            <!--Tab-->
                            <div class="tab active-tab" id="tab-1">
                                <div class="content">
                                    <div class="text">
                                        We are value & technology focused, rather than just solution oriented.

                                        We pay attention to the holistic life-cycle of the solution rather than just fulfilling the current requirement. We consider future compatibility or operational flexibility. Our solution focuses on customer’s technology requirement while maximising business value and goal by introduction new capabilities.
                                    </div>
                                </div>
                            </div>

                            <!--Tab-->
                            <div class="tab" id="tab-2">
                                <div class="content">
                                    <div class="text">
                                        Our architects are seasoned technical leaders. We listen, consider, explain and offer to expand where possible. We play a positive influence throughout our engagement with your technical stakeholders by knowledge & idea sharing, which allows us to present your organisation with a quality outcome and a solid return in your IT investment.
                                    </div>
                                </div>
                            </div>

                            <!--Tab-->
                            <div class="tab" id="tab-3">
                                <div class="content">
                                    <div class="text">
                                        We propose our solutions based on best practice vendor specific recommendation. When we engage in a project delivery we take a deep dive of the technical details, this allows us to design a solution that not only works on paper but actually delivers a practical outcome.
                                    </div>
                                </div>
                            </div>
                            <!--Tab-->
                            <div class="tab" id="tab-4">
                                <div class="content">
                                    <div class="text">
                                    All our proposed solutions align with TOGAF architecture framework to ensure that our architecture solution is industry specific that keeps you within the support boundary of the vendor.
                                    </div>
                                </div>
                            </div>
                            <!--Tab-->
                            <div class="tab" id="tab-5">
                                <div class="content">
                                    <div class="text">
                                    All our proposed solutions align with TOGAF architecture framework to ensure that our architecture solution is industry specific that keeps you within the support boundary of the vendor.
                                    </div>
                                </div>
                            </div>
                            <!--Tab-->
                            <div class="tab" id="tab-6">
                                <div class="content">
                                    <div class="text">
                                    All our proposed solutions align with TOGAF architecture framework to ensure that our architecture solution is industry specific that keeps you within the support boundary of the vendor.
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</section>

<!--We Are Trusted for -->
<section class="services-section">
    <div class="auto-container">
        <div class="row clearfix">
            <!--Title Block-->
            <div class="title-block col-xl-4 col-lg-4 col-md-4 col-sm-12">
                <div class="inner">
                    <div class="sec-title">
                        <h2>We Are Trusted for <span class="dot">.</span></h2>
                        <div class="lower-text">We are committed to providing our customers with exceptional
                            service while offering our employees the best training.</div>
                    </div>
                </div>
            </div>



            <!--Service Block-->
            <div class="service-block col-xl-2 col-lg-2 col-md-2 col-sm-12 wow fadeInLeft" data-wow-delay="0ms"
                data-wow-duration="1500ms">
                <div class="inner-box">
                    <div class="bottom-curve"></div>
                    <div class="icon-box"><span class="flaticon-responsive"></span></div>
                    <h6><a href="web-development.html">Mergers & <br>Acquisitions</a></h6>
                </div>
            </div>
            <!--Service Block-->
            <div class="service-block col-xl-2 col-lg-2 col-md-2 col-sm-12 wow fadeInLeft"
                data-wow-delay="300ms" data-wow-duration="1500ms">
                <div class="inner-box">
                    <div class="bottom-curve"></div>
                    <div class="icon-box"><span class="flaticon-computer"></span></div>
                    <h6><a href="graphic-designing.html">Tenant <br>Consolidation</a></h6>
                </div>
            </div>
            <!--Service Block-->
            <div class="service-block col-xl-2 col-lg-2 col-md-2 col-sm-12 wow fadeInLeft" data-wow-delay="0ms"
                data-wow-duration="1500ms">
                <div class="inner-box">
                    <div class="bottom-curve"></div>
                    <div class="icon-box"><span class="flaticon-digital-marketing"></span></div>
                    <h6><a href="digital-marketing.html">Remote Workforce <br>Onboarding</a></h6>
                </div>
            </div>
            <!--Service Block-->
            <div class="service-block col-xl-2 col-lg-2 col-md-2 col-sm-12 wow fadeInLeft" data-wow-delay="0ms"
                data-wow-duration="1500ms">
                <div class="inner-box">
                    <div class="bottom-curve"></div>
                    <div class="icon-box"><span class="flaticon-responsive"></span></div>
                    <h6><a href="web-development.html">Large-Scale <br>Platform Upgrades</a></h6>
                </div>
            </div>
        </div>
    </div>
</section>

<!--Call To Action-->
<section class="contact-section" id="calltoaction">
    <div class="calltoactionoverlay"> 
        <div class="auto-container">
            <div class="row">
                <div class="col-md-6">
                    <h4 class="text-uppercase text-white">Let’s Simplify Your Microsoft 365 Journey</h4>
                    <p> <b class="text-white"> Your next migration doesn’t have to be a headache.</b></p>

                    <div class="form-group col-lg-12 col-md-12 col-sm-12">
                        <button class="theme-btn btn-style-one mr-3">
                            <i class="btn-curve"></i>
                            <span class="btn-title">Schedule a Demo</span>
                        </button>
                        <button class="theme-btn btn-style-one">
                            <i class="btn-curve"></i>
                            <span class="btn-title">Speak to an Expert</span>
                        </button>
                    </div>

                </div>
                <div class="col-md-6"></div>
            </div>
        </div>
    </div>
</section>



<!--We DO Section-->
{{-- <section class="we-do-section we-do-section__dark">
    <div class="auto-container">
        <div class="row clearfix">
            <div class="left-col col-lg-6 col-md-12 col-sm-12">
                <div class="inner">
                    <div class="sec-title">
                        <h2>WHAT OUR ARCHITECTS <br>CAN HELP YOU WITH<span class="dot">.</span></h2>
                    </div>
                    <div class="featured-block clearfix">
                        <div class="image"><img src="{{asset('')}}assets/images/help.jpg" alt=""></div>
                        <div class="text">
                            We help our customers to make smarter decisions that promotes effective business outcomes whilst maximising investment.
                            Our Architecture service covers below areas.
                        </div>
                    </div>
          
                </div>
            </div>
            <div class="right-col col-lg-6 col-md-12 col-sm-12">
                <div class="inner">
                    <div class="faq-box">
                        <ul class="accordion-box accordion-box__dark clearfix">
                            <li class="accordion block active-block">
                                <div class="acc-btn active">
                                    <span class="count"></span>Technology Advisory
                                </div>
                                <div class="acc-content current">
                                    <div class="content">
                                        <div class="text">
                                            <ul class="can_help">
                                                <li> Enterprise IT Strategy & Roadmap </li>
                                                <li> Application to Business Domain Modelling </li>
                                                <li> Business Acquisition & Integration </li>
                                                <li> Business Demerge </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn"><span class="count"></span> Infrastructure Architecture
                                </div>
                                <div class="acc-content">
                                    <div class="content">
                                        <div class="text">
                                             <ul class="can_help">
                                                <li>Physical (HP, Dell, EMC) </li>
                                                <li> Virtual (Hyper-V, VMWare)</li>
                                                <li> Hybrid Cloud Infrastructure </li>
                                                <li> Private Cloud </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn"><span class="count"></span> Network Architecture </div>
                                <div class="acc-content">
                                    <div class="content">
                                    <div class="text">
                                             <ul class="can_help">
                                                <li> MPLS </li>
                                                <li> SD-WAN </li>
                                                <li> Megaport-ExpressRoute </li>
                                                <li> Megaport-MegaIX </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn"><span class="count"></span>Cloud Architecture, Cloud Migration and Modernisation </div>
                                <div class="acc-content">
                                    <div class="content">
                                    <div class="text">
                                             <ul class="can_help">
                                                <li> Microsoft Azure & AWS </li>
                                                <li> Office365 </li>
                                                <li> Cloud Backup </li>
                                                <li> MS Teams </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn"><span class="count"></span>Risk Advisory </div>
                                <div class="acc-content">
                                    <div class="content">
                                    <div class="text">
                                             <ul class="can_help">
                                                <li> Infrastructure Audit </li>
                                                <li> Hardware Audit </li>
                                                <li> Technology Debt Audit </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn"><span class="count"></span>Cloud Security</div>
                                <div class="acc-content">
                                    <div class="content">
                                    <div class="text">
                                             <ul class="can_help">
                                                <li> Microsoft Cloud App Security </li>
                                                <li> Microsoft Sentinel </li>
                                                <li>  Microsoft Defender for Azure & O365 </li>
                                                <li>  Azure Firewall </li>
                                                <li>  Palo Alto VM-Series Firewall for Azure</li>
                                                 
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> --}}





<section class="contact-section">
    <div class="auto-container">
        <div class="form-box">
            <div class="sec-title">
                <h2>Write Us a Message<span class="dot">.</span></h2>
            </div>
            <div class="default-form">
                <form action="{{ route('contact.data') }}" method="POST">
                    @csrf
                    <div class="row clearfix">
                    
                        <div class="form-group col-lg-6 col-md-6 col-sm-12">
                            <div class="field-inner">
                                <input type="text" name="name" value="" placeholder="Full Name" required="">
                                <div class="help-block with-errors" style="color:red">{{ $errors->first('name') }}</div>
                            </div>
                        </div>
                        <div class="form-group col-lg-6 col-md-6 col-sm-12">
                            <div class="field-inner">
                                <input type="text" name="subject" value="" placeholder="Company Name" required>
                                <div class="help-block with-errors" style="color:red">{{ $errors->first('subject') }}</div>
                            </div>
                        </div>
                        <div class="form-group col-lg-6 col-md-6 col-sm-12">
                            <div class="field-inner">
                                <input type="email" name="email" value="" placeholder="Email Address" required="">
                                <div class="help-block with-errors" style="color:red">{{ $errors->first('email') }}</div>
                            </div>
                        </div>
                        <div class="form-group col-lg-6 col-md-6 col-sm-12">
                            <div class="field-inner">
                                <input type="text" name="phone" id="phone_number" value="" placeholder="Phone (optional)" required="">
                                <div class="help-block with-errors" style="color:red">{{ $errors->first('phone') }}</div>
                            </div>
                        </div>

                        <div class="form-group col-lg-12 col-md-12 col-sm-12">
                            <div class="field-inner">
                                <textarea name="message" placeholder="Message / Migration Needs" required=""></textarea>
                                <div class="help-block with-errors" style="color:red">{{ $errors->first('message') }}</div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                @if(Session::has('message'))
                                    <p class="alert alert-success" style="margin-top:10px;">{{ Session::get('message') }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="form-group col-lg-12 col-md-12 col-sm-12">
                            <button class="theme-btn btn-style-one">
                                <i class="btn-curve"></i>
                                <span class="btn-title">Submit</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

