@include('layouts.default.header')
<style>
.icon-box img{
    width: 130px;
    border-radius: 50%;    
}
.inner-box h5{
    text-align: center;
}
</style>
<!-- Banner Section -->
<section class="page-banner">
    <div class="image-layer" style="background-image:url({{asset('')}}assets/images/aboutus.png);"></div>
    <div class="shape-1"></div>
    <div class="shape-2"></div>
    <div class="banner-inner">
        <div class="auto-container">
            <div class="inner-container clearfix">
                <h1>About Us</h1>
                <div class="page-nav">
                    <ul class="bread-crumb clearfix">
                        <li><a href="{{url('/')}}">Home</a></li>
                        <li class="active">About Us</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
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
                     
                        <h4 class="topheading" >We Make Microsoft 365 Migrations Seamless<span class="dot"></span></h4>
                        <h4 class="downheading">Intro Paragraph<span class="dot"></span></h4>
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

<!--We DO Section-->
<section class="we-do-section we-do-section__dark">
    <div class="auto-container">
        <div class="row clearfix">
            <div class="left-col col-lg-6 col-md-12 col-sm-12">
                <div class="inner">
                    <div class="sec-title">
                        <h2>Why We’re Different<span class="dot">.</span></h2>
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
                                    <span class="count"></span>Automation-First
                                </div>
                                <div class="acc-content current">
                                    <div class="content">
                                        <div class="text">
                                            <ul class="can_help">
                                                <li> Purpose-built migration agent eliminates manual effort. </li>
                                                
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn"><span class="count"></span>Disruption-Free
                                </div>
                                <div class="acc-content">
                                    <div class="content">
                                        <div class="text">
                                             <ul class="can_help">
                                                <li> Designed to maintain the end-user experience. </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn"><span class="count"></span>  Security & Compliance </div>
                                <div class="acc-content">
                                    <div class="content">
                                    <div class="text">
                                             <ul class="can_help">
                                                <li> Audit-ready, policy-aligned cutovers. </li>
                                             
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn"><span class="count"></span> Scalable </div>
                                <div class="acc-content">
                                    <div class="content">
                                    <div class="text">
                                             <ul class="can_help">
                                                <li> From 50 to 50,000 users — we scale with your growth. </li>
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
</section>


<!--About Section-->
<section id="who_we_are" class="about-section about-section__dark">
    <div class="auto-container">
        <div class="row clearfix">

            <!--Text Column-->
            <div class="text-column image-column col-xl-6 col-lg-12 col-md-12 col-sm-12">
                <div class="inner">
                    <div class="sec-title">
                     
                     <div class="sec-title">
                        <h2>Our Mission</h2>
                     </div>

                    </div>
                    <div class="text">
                        <p>
                           To simplify enterprise migrations and empower IT teams with smart, scalable solutions.
                        </p>
                    </div>
                </div>
            </div>
            <!--Image Column-->
            <div class="image-column col-xl-6 col-lg-12 col-md-12 col-sm-12" id="myimage-column">
                <div class="inner">
                    <div class="image-block wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms"><img
                            src="{{asset('')}}assets/images/vision.jpg" alt=""></div>
                    <div class="image-block wow fadeInUp" data-wow-delay="300ms" data-wow-duration="1500ms"><img
                            src="{{asset('')}}assets/images/mission.jpg" alt=""></div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('layouts.default.footer')