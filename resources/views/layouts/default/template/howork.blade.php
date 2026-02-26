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
    <div class="image-layer" style="background-image:url({{asset('')}}assets/images/howitwork.jpg);"></div>
    <div class="shape-1"></div>
    <div class="shape-2"></div>
    <div class="banner-inner">
        <div class="auto-container">
            <div class="inner-container clearfix">
                <h1>How It Works</h1>
                <div class="page-nav">
                    <ul class="bread-crumb clearfix">
                        <li><a href="{{url('/')}}">Home</a></li>
                        <li class="active">How It Works</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End Banner Section -->

<!--We DO Section-->
<section class="we-do-section we-do-section__dark">
    <div class="auto-container">
        <div class="row clearfix">
            <div class="left-col col-lg-6 col-md-12 col-sm-12">
                <div class="inner">
                    <div class="sec-title">
                        <h2>From Planning to Post-Cutover — We’ve Got It Covered<span class="dot">.</span></h2>
                    </div>
                    <div class="featured-block clearfix">
                        <div class="image"><img src="{{asset('')}}assets/images/help.jpg" alt=""></div>
                        <div class="text">
                            Our migration process combines expert planning, custom-built automation, and hands-on support.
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
                                    <span class="count"></span>Step 1: Planning & Discovery
                                </div>
                                <div class="acc-content current">
                                    <div class="content">
                                        <div class="text">
                                            <ul class="can_help">
                                                <li> We assess your current environment, map identities, and develop a compliance-ready migration plan. </li>
                                                
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn"><span class="count"></span>Step 2: Agent Deployment
                                </div>
                                <div class="acc-content">
                                    <div class="content">
                                        <div class="text">
                                             <ul class="can_help">
                                                <li> Our lightweight desktop agent is deployed across devices to automate the most complex tasks. </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn"><span class="count"></span>Step 3: Live Cutover Execution   </div>
                                <div class="acc-content">
                                    <div class="content">
                                    <div class="text">
                                        <br> <p>The tool manages:</p>
                                             <ul class="can_help">
                                                <li> Outlook reconfiguration</li>
                                                <li>  OneDrive redirection</li>
                                                <li>  Teams cache cleanup</li>
                                                <li>  Desktop app realignment</li>
                                                <li>  License and token clean-up</li>
                                             
                                            </ul>

                                            <br> <p>All without interrupting the end user.</p>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn"><span class="count"></span> Step 4: Validation & Support </div>
                                <div class="acc-content">
                                    <div class="content">
                                    <div class="text">
                                             <ul class="can_help">
                                                <li> Once the cutover is complete, we validate configurations, log activity, and provide technical support for any edge cases. </li>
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


<section class="we-do-section we-do-section__dark">
    <div class="auto-container">
        <div class="row clearfix">

            <div class="col-md-6">
                <div class="sec-title">
                        <h2>Why It Works<span class="dot">.</span></h2>
                    </div>
                <ul class="whywork">
                    <li> Reduces manual workload</li>
                    <li> Improves migration speed</li>
                    <li> Enhances security & accuracy</li>
                    <li> Ensures user satisfaction</li>
                </ul>
            </div>
            <div class="col-md-6">
                <div class="image whywork"><img src="{{asset('')}}assets/images/whyitwork.jpg" alt=""></div>
            </div>
        </div>
    </div>
</section>



@include('layouts.default.footer')