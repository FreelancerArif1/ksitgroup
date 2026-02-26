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
    <div class="image-layer" style="background-image:url({{asset('')}}assets/images/faq.jpg);"></div>
    <div class="shape-1"></div>
    <div class="shape-2"></div>
    <div class="banner-inner">
        <div class="auto-container">
            <div class="inner-container clearfix">
                <h1>FAQ</h1>
                <div class="page-nav">
                    <ul class="bread-crumb clearfix">
                        <li><a href="{{url('/')}}">Home</a></li>
                        <li class="active">FAQ</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End Banner Section -->


<section class="we-do-section we-do-section__dark">
    <div class="auto-container">
        <div class="row clearfix">
            
            <div class="right-col col-lg-6 col-md-12 col-sm-12">
                <div class="inner">
                    <div class="faq-box">
                        <ul class="accordion-box accordion-box__dark clearfix">
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <span class="count"></span>Q1: What makes Kaz Technologies's tool different?
                                </div>
                                <div class="acc-content">
                                    <div class="content">
                                        <div class="text">
                                            <ul class="can_help">
                                                <li> A: Unlike generic tools, our desktop migration agent is purpose-built to automate the hardest parts of Microsoft 365 transitions — from license cleanup to app reauthentication — all without affecting the end user. </li>
                                                
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn"><span class="count"></span>Q2: Can I use this tool for a small-scale migration?
                                </div>
                                <div class="acc-content">
                                    <div class="content">
                                        <div class="text">
                                             <ul class="can_help">
                                                <li>A: Absolutely. Our tool is scalable and can be used for pilot groups, small businesses, or enterprise-level transitions. </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn"><span class="count"></span>Q3: What happens if something goes wrong during cutover?  </div>
                                <div class="acc-content">
                                    <div class="content">
                                    <div class="text">
                                             <ul class="can_help">
                                                <li>A: Our team monitors migrations in real-time and provides immediate support to resolve issues quickly.</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        
                            
                            
                        </ul>
                    </div>
                </div>
            </div>
            
            
            <div class="right-col col-lg-6 col-md-12 col-sm-12">
                <div class="inner">
                    <div class="faq-box">
                        <ul class="accordion-box accordion-box__dark clearfix">
                            <li class="accordion block active-block">
                                <div class="acc-btn active">
                                    <span class="count"></span>Q4: Is user training required?
                                </div>
                                <div class="acc-content current">
                                    <div class="content">
                                        <div class="text">
                                            <ul class="can_help">
                                                <li> A: No. The process is entirely automated from the end user’s perspective — no need to manually reconfigure anything. </li>
                                                
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn"><span class="count"></span>Q5: Do you offer consulting in addition to the tool?
                                </div>
                                <div class="acc-content">
                                    <div class="content">
                                        <div class="text">
                                             <ul class="can_help">
                                                <li> A: Yes. We provide full migration planning, support, and post-cutover validation to ensure everything runs smoothly. </li>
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


@include('layouts.default.footer')