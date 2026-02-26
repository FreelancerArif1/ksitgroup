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
    <div class="image-layer" style="background-image:url({{asset('')}}assets/images/contactus.jpg);"></div>
    <div class="shape-1"></div>
    <div class="shape-2"></div>
    <div class="banner-inner">
        <div class="auto-container">
            <div class="inner-container clearfix">
                <h1>Contact us</h1>
                <div class="page-nav">
                    <ul class="bread-crumb clearfix">
                        <li><a href="{{url('/')}}">Home</a></li>
                        <li class="active">Contact us</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!--End Banner Section -->





<section class="contact-section">
    <div class="auto-container">
		<div class="row">
			<div class="col-md-6 main-footer" id="main-footer">
				<div class="sec-title">
					<h4 class="topheading"> Direct Contact Info<span class="dot"></span></h4>
				</div>
				<div class="footer-widget info-widget">
					<div class="widget-content">
						<ul class="contact-info">
							<li>
								<span class="icon flaticon-email-2"></span>
								<a href="mailto:info@m365migrationagent.us">info@m365migrationagent.us</a>
							</li>
							<li>
								<span class="icon flaticon-call"></span>
								<a href="+1 305 906 3846">  +1 305 906 3846 </a>
							</li>
							
							<li class="address">
								<span class="icon flaticon-pin-1"></span> 
								Miami, FL
							</li>
						</ul>
					</div>
				</div>
				<div class="sec-title  OptionalCTA">
					<h4 class="topheading"> Optional CTA<span class="dot"></span></h4>
				</div>
				<div class="form-group col-lg-12 col-md-12 col-sm-12">
					<button class="theme-btn btn-style-one mr-3">
						<i class="btn-curve"></i>
						<span class="btn-title">Schedule a Free Consultation</span>
					</button>
					<button class="theme-btn btn-style-one">
						<i class="btn-curve"></i>
						<span class="btn-title">Request a Live Demo</span>
					</button>
				</div>

			</div>
			<div class="col-md-6">
				<div class="form-box">
					<div class="sec-title">
                        <h4 class="topheading"> Let’s Talk Microsoft 365 Migration <span class="dot"></span></h4>
                        <h4 class="downheading"> Whether you're planning a small pilot or a full enterprise rollout, we’re here to help. <span class="dot"></span></h4>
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
			
		</div>

    </div>
</section>




{{-- 
 <div class="map-section">
	<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d229929.2133779566!2d-80.39020462891557!3d25.78232116205203!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x88d9b0a20ec8c111%3A0xff96f271ddad4f65!2sMiami%2C%20FL%2C%20USA!5e0!3m2!1sen!2sbd!4v1751565541510!5m2!1sen!2sbd" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</div> --}}
@include('layouts.default.footer')