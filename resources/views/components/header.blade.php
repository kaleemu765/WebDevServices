<header class="header">
    <div class="main-header">
        <div class="container-fluid">
            <nav class="navbar navbar-expand-lg navbar-light">
                <a class="navbar-brand" href="{{ url('/') }}">
                    {{-- <figure class="mb-0 banner-logo"><img src="{{ asset('assets/images/logo.png') }}" alt=""
                            class="img-fluid">
                    </figure> --}}
                   <h2 style="color: white;"> Kaleem </h2>
                </a>
                <button class="navbar-toggler collapsed" type="button" data-toggle="collapse"
                    data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                    <span class="navbar-toggler-icon"></span>
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('about-us') }}">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('our-services') }}">Services</a>
                        </li>
                        <!-- <li class="nav-item">
                            <a class="nav-link" href="{{ url('/blog') }}">Blogs</a>
                        </li> -->
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('contact-us') }}">Contact Us</a>
                        </li>
                    </ul>
                    <div class="last_list">
                        <figure class="nav-phoneimage mb-0"><img class="img-fluid"
                                src="{{ asset('assets/images/nav-phoneimage.png') }}" alt=""></figure>
                        <div class="content">
                            <p class="text-size-18 text-white">Call Anytime:</p>
                            <a class="text-decoration-none last_list_atag" href="tel:+012(345)6789">+92 3312776006</a>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </div>
</header>