<nav class="main-menu navbar-expand-md navbar-light">
    <div class="collapse navbar-collapse show clearfix" id="navbarSupportedContent">
        <ul class="navigation clearfix">
            <li class="d {{ Route::is('index') ? 'current' : '' }}"><a href="{{ url('/') }}">Home</a> </li>
            <li class="d {{ Route::is('about') ? 'current' : '' }}"><a href="{{ url('/about') }}">About Us</a> </li>
            {{-- <li class="d {{ Route::is('team') ? 'current' : '' }}"><a href="{{ url('/our-team') }}">Our Team </a> </li> --}}
            <li class="d {{ Route::is('how.works') ? 'current' : '' }}"><a href="{{ url('/how-it-works') }}">How It Works</a> </li>
            <li class="d {{ Route::is('contact.page') ? 'current' : '' }}"><a href="{{ url('/contact') }}">Contact Us</a> </li>
            <li class="d {{ Route::is('faq') ? 'current' : '' }}"><a href="{{ url('/faq') }}">FAQ</a> </li>
        </ul>
    </div>
</nav>