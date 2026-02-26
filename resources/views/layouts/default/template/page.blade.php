<style>
.navbar-style-three {
    background-color: #0063ab;
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 999;
}	
.page_cms{
	padding-top: 100px;
    margin-top: 65px;
    color: #fff !important;
}
h1, h2, h3, h4, h5, h6, p, a, span, ul, li, strong, b{
	color:#fff !important;
}
</style>


	<div class="container page_cms">		
		{{-- <nav aria-label="breadcrumb">
		  <ol class="breadcrumb">
		    <li class="breadcrumb-item"><a href="{{  url('') }}">Home</a></li>
		    <li class="breadcrumb-item active" aria-current="page"> {{ $title }} </li>
		  </ol>
		</nav> 

		<div class="section-header">
			<h2> {{ $title }}</h2>
			
		</div>	
		--}}
		<div >
			<?php echo PostHelpers::formatContent($content) ;?>
		</div>
	</div>	
