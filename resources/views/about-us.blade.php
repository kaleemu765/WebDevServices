@extends('main')
@section('content')
    <div class="banner_outer sub-banner-outer">
        @include('components.header')
        <section class="banner-section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="banner_content" data-aos="fade-up">
                            <h1 class="text-white">About Us</h1>
                            <p>We help clients invent their digital future. Delivering high-performance, scalable web
                                applications tailored to your business needs.</p>
                            <div class="box d-flex align-items-center" style="gap: 10px;">
                                <span class="mb-0 text-white">Home</span>
                                <figure class="mb-0 arrow d-inline-block m-0"><img src="{{ asset('assets/images/button-arrow.png') }}" alt="" class="img-fluid"></figure>
                                <span class="mb-0 box_span text-white">About</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <figure class="banner-circleright mb-0">
            <img src="{{ asset('assets/images/banner-circleright.png') }}" class="img-fluid" alt="">
        </figure>
        <figure class="sub-bannerrightlayer mb-0">
            <img src="{{ asset('assets/images/sub-bannerrightlayer.png') }}" alt="" class="img-fluid">
        </figure>
    </div>
    <!-- Aboutus -->
    <section class="aboutus-section custom-about-padding">
        <figure class="offer-toplayer mb-0">
            <img src="{{ asset('assets/images/offer-toplayer.png') }}" alt="" class="img-fluid">
        </figure>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-12 col-sm-12 col-12 order-lg-1 order-2">
                    <div class="">
                        <figure class="mb-0">
                            <img src="{{ asset('assets/images/aboutus-tech1.jpg') }}" alt="" class="img-fluid" style="border-radius: 10px;">
                        </figure>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-sm-12 col-12 order-lg-2 order-1">
                    <div class="service_content position-relative" data-aos="fade-right">
                        <h6>About Us</h6>
                        <h2>Innovate Solution For Success</h2>
                        <p>We help clients invent their digital future. Delivering high-performance, scalable web
                            applications tailored to your business needs.</p>
                        <ul class="list-unstyled mb-0">
                            <li class="text"><i class="circle fa-solid fa-check"></i>Delivering high-performance, scalable
                                web applications.</li>
                            <li class="text"><i class="circle fa-solid fa-check"></i>Custom-built solutions tailored to your
                                business needs.</li>
                            <li class="text"><i class="circle fa-solid fa-check"></i>Focus on user experience and conversion
                                optimization.</li>
                            <li class="text text1"><i class="circle fa-solid fa-check"></i>Expert support and maintenance
                                for peace of mind.</li>
                        </ul>
                        <a class="get_started text-white text-decoration-none" href="{{ url('/contact') }}">Get Started
                            <figure class="mb-0"><img src="{{ asset('assets/images/button-arrow.png') }}" alt=""
                                    class="img-fluid"></figure>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <figure class="offer-bottomlayer mb-0">
            <img src="{{ asset('assets/images/offer-bottomlayer.png') }}" alt="" class="img-fluid">
        </figure>
    </section>

    <!-- AboutOffer -->
    <section class="aboutoffer-section custom-offer-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-12 col-sm-12 col-12">
                    <div class="offer_content text-center">
                        <h6>what We Offer</h6>
                        <h2>some of Our Achievements</h2>
                        <p>We take pride in our track record of delivering excellence. Our
                            achievements reflect our commitment to innovation and client success.</p>
                    </div>
                </div>
            </div>
            <div class="achievement_wrapper mt-5 text-center">
                <div class="row justify-content-center">
                    <div class="col-lg-4 col-md-4 col-sm-6 col-6 d-flex justify-content-center">
                        <div class="achievement-box box1">
                            <div class="custom-achievement-icon">
                                <i class="fa-solid fa-users"></i>
                            </div>
                            <div class="wrapper">
                                <h3>60+</h3>
                                <p class="text-size-18 mb-0">Satisfied Clients</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-6 d-flex justify-content-center">
                        <div class="achievement-box box2">
                            <div class="custom-achievement-icon">
                                <i class="fa-solid fa-laptop-code"></i>
                            </div>
                            <div class="wrapper">
                                <h3>85+</h3>
                                <p class="text-size-18 mb-0">Websites Delivered</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 col-6 d-flex justify-content-center">
                        <div class="achievement-box box4">
                            <div class="custom-achievement-icon">
                                <i class="fa-solid fa-trophy"></i>
                            </div>
                            <div class="wrapper">
                                <h3>5+</h3>
                                <p class="text-size-18 mb-0">Awards Win</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Testimonial -->
    <section class="testimonial-section position-relative custom-testimonial-section">
        <figure class="service-leftlayer mb-0">
            <img src="{{ asset('assets/images/service-leftlayer.png') }}" alt="" class="img-fluid">
        </figure>
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="testimonial_contentwrapper text-center" style="padding-left: 0;">
                        <div class="heading text-center">
                            <h6>TESTIMONIALS</h6>
                            <h2>What Our Customers Have To Say</h2>
                        </div>
                        <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <div class="testimonial_content">
                                        <div class="content-box">
                                            <p>Nemo enim ipsam voluptatem quia voluptas sit asperna aut odit aut
                                                fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem
                                                sequi nesciuntporro quisuam est, rui dolorem ipsum quia dolor sit amet,
                                                consectetur adieisci velit sed ruia.</p>
                                            <div class="content justify-content-center text-center">
                                                <div class="circle mx-auto">
                                                    <figure class="testimonial-quote mb-0">
                                                        <img src="{{ asset('assets/images/testimonial-quote.png') }}" alt=""
                                                            class="img-fluid">
                                                    </figure>
                                                </div>
                                                <div class="designation-outer">
                                                    <span>Kevin James</span>
                                                    <p class="text-size-18 mb-0">Founder, Tech Start-up</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <div class="testimonial_content">
                                        <div class="content-box">
                                            <p>Nemo enim ipsam voluptatem quia voluptas sit asperna aut odit aut
                                                fugit, sed quia consequuntur magni dolores eos qui ratione voluptatem
                                                sequi nesciuntporro quisuam est, rui dolorem ipsum quia dolor sit amet,
                                                consectetur adieisci velit sed ruia.</p>
                                            <div class="content justify-content-center text-center">
                                                <div class="circle mx-auto">
                                                    <figure class="testimonial-quote mb-0">
                                                        <img src="{{ asset('assets/images/testimonial-quote.png') }}" alt=""
                                                            class="img-fluid">
                                                    </figure>
                                                </div>
                                                <div class="designation-outer">
                                                    <span>Kevin James</span>
                                                    <p class="text-size-18 mb-0">E-commerce Manager</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="pagination-outer">
                                <a class="carousel-control-prev" href="#carouselExampleControls" role="button"
                                    data-slide="prev">
                                    <i class="fa-solid fa-arrow-left"></i>
                                    <span class="sr-only">Previous</span>
                                </a>
                                <a class="carousel-control-next" href="#carouselExampleControls" role="button"
                                    data-slide="next">
                                    <i class="fa-solid fa-arrow-right-long"></i>
                                    <span class="sr-only">Next</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('components.cta')
@endsection