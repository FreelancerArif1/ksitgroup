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
    <div class="image-layer" style="background-image:url({{asset('')}}assets/images/partner.jpg);"></div>
    <div class="shape-1"></div>
    <div class="shape-2"></div>
    <div class="banner-inner">
        <div class="auto-container">
            <div class="inner-container clearfix">
                <h1>Our Team</h1>
                <div class="page-nav">
                    <ul class="bread-crumb clearfix">
                        <li><a href="{{url('/')}}">Home</a></li>
                        <li class="active">Our Team</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End Banner Section -->


<!--Services Section-->
<section class="services-section-two">
    <div class="auto-container">
        <div class="sec-title">
            <!--Title Block-->
            <div class="row clearfix">
                <div class="column col-xl-6 col-lg-12 col-md-12 col-sm-12">
                    <h2>Meet Our Expert Team<span class="dot">.</span></h2>
                </div>
                <div class="column col-xl-6 col-lg-12 col-md-12 col-sm-12">
                    <div class="lower-text">We are an Australian owned IT consultancy business specialising in Infrastructure & Cloud Architecture. We partner with only local consulting firms to delivery solutions outside of our speciality.
                    </div>
                </div>
            </div>
        </div>
        <div class="services">
            <div class="row clearfix pb-5 mb-5">
                <!--Service Block-->
                @php 
                    $partner = DB::table('our_partner')->where('status', 1)->get();
                @endphp
                @if(count($partner) > 0)
                @foreach($partner as $data)
                <div class="service-block-two col-xl-4 col-lg-4 col-md-4 col-sm-12">
                    <div class="inner-box wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
                        <div class="bottom-curve"></div>
                        <div class="icon-box text-center">
                            <a href="{{ $data->partner_link }}"></a><img src="{{ asset('uploads') }}/images/clients/{{ $data->image }}" alt="">
                        </div>
                        <h5><a href="{{ $data->partner_link }}">{{ $data->title }}</a></h5>
                        <div class="text">{{ $data->description }}</div>
                        <div class="link-box"></div>
                    </div>
                </div>
                @endforeach
                @endif

            </div>
        </div>
    </div>
</section>


@include('layouts.default.footer')