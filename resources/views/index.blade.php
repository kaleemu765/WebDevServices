@extends('main')
@section('content')

    <div class="banner_outer">
        @include('components.header')
        <section class="banner-section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-10 col-md-12 col-sm-12 col-12 mx-auto">
                        <div class="banner_content text-center">
                            <figure class="banner-line mb-0 mx-auto"><img src="{{ asset('assets/images/banner-line.png') }}"
                                    alt="" class="img-fluid"></figure>
                            <h6 class="text-white">CRAFTING DIGITAL EXPERIENCES</h6>
                            <h1 class="text-white">Expert Web Development Services</h1>
                            <p class="text-white mx-auto" style="max-width: 800px;">We build high-performance, scalable, and
                                responsive websites tailored to your business needs. From custom web apps to e-commerce
                                solutions, we turn your ideas into reality.</p>
                            <div class="banner-buttons">
                                <a class="get_started button1 text-white text-decoration-none"
                                    href="{{ url('/contact') }}">Contact Now
                                    <figure class="mb-0"><img src="{{ asset('assets/images/button-arrow.png') }}" alt=""
                                            class="img-fluid"></figure>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <!-- Our Services -->
    <section class="service-section py-5">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-12 col-sm-12 col-12 order-lg-2 order-1">
                    <div class="service_content position-relative" data-aos="fade-right">
                        <h6>Our Services</h6>
                        <h2>BEST WEB SOLUTIONS FOR YOUR BUSINESS</h2>
                        <p>We provide end-to-end web development services that help your business thrive in the digital
                            landscape. Our team of experts is dedicated to delivering excellence in every pixel.</p>
                        <ul class="list-unstyled mb-0">
                            <li class="text"><i class="circle fa-solid fa-check"></i>Modern Tech Stacks (React, Laravel, Vue)</li>
                            <li class="text"><i class="circle fa-solid fa-check"></i>Responsive & Mobile-First Design</li>
                            <li class="text"><i class="circle fa-solid fa-check"></i>SEO Optimized & Fast Loading Speeds</li>
                            <li class="text text1"><i class="circle fa-solid fa-check"></i>Continuous Support & Maintenance</li>
                        </ul>
                        <a class="get_started text-white text-decoration-none" href="{{ url('/services') }}">Get Started
                            <figure class="mb-0"><img src="{{ asset('assets/images/button-arrow.png') }}" alt=""
                                    class="img-fluid"></figure>
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-sm-12 col-12 order-lg-1 order-2">
                    <div class="service_contentbox">
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                                <div class="service-box box-mb">
                                    <figure class="service-marketicon">
                                        <img src="{{ asset('assets/images/service-marketicon.png') }}" alt=""
                                            class="img-fluid">
                                    </figure>
                                    <h4>Custom Web Development</h4>
                                    <p class="text-size-18">Building bespoke web applications with modern frameworks to ensure scalability.</p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                                <div class="box-top">
                                    <div class="service-box box-mb">
                                        <figure class="service-producticon">
                                            <img src="{{ asset('assets/images/service-producticon.png') }}" alt=""
                                                class="img-fluid">
                                        </figure>
                                        <h4>E-commerce Solutions</h4>
                                        <p class="text-size-18">Developing robust online stores with secure payment gateways.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                                <div class="service-box">
                                    <figure class="service-designicon">
                                        <img src="{{ asset('assets/images/service-designicon.png') }}" alt=""
                                            class="img-fluid">
                                    </figure>
                                    <h4>UI/UX Web Design</h4>
                                    <p class="text-size-18">Designing intuitive and visually stunning interfaces that engage users.</p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                                <div class="box-top">
                                    <div class="service-box">
                                        <figure class="service-dataicon">
                                            <img src="{{ asset('assets/images/service-dataicon.png') }}" alt=""
                                                class="img-fluid">
                                        </figure>
                                        <h4>CMS & API Integration</h4>
                                        <p class="text-size-18">Integrating powerful systems and third-party APIs for functionality.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Offer -->
    <section class="offer-section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="offer_content" data-aos="fade-up">
                        <h6>What We Offer</h6>
                        <h2>Why You Should Choose Our Web Services</h2>
                        <p>We combine technical expertise with creative design to deliver websites that not only look great
                            but also perform exceptionally well.</p>
                    </div>
                </div>
            </div>
            <div class="row position-relative">             
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 article_padding">
                    <div class="offer_boxcontent">
                        <div class="upper_portion">
                            <figure class="mb-0"><img src="{{ asset('assets/images/offer-image1.jpg') }}"
                                    class="article_img" alt=""></figure>
                            <div class="image_content">
                                <figure class="offer-icon">
                                    <img src="{{ asset('assets/images/offer-icon1.png') }}" alt="" class="img-fluid">
                                </figure>
                            </div>
                        </div>
                        <div class="lower_portion_wrapper">
                            <div class="lower_portion">
                                <h4 class="mb-0">Scalable Architecture for Modern Businesses</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 article_padding">
                    <div class="offer_boxcontent">
                        <div class="upper_portion">
                            <figure class="mb-0"><img src="{{ asset('assets/images/offer-image2.jpg') }}"
                                    class="article_img" alt=""></figure>
                            <div class="image_content">
                                <figure class="offer-icon offer-icon2">
                                    <img src="{{ asset('assets/images/offer-icon2.png') }}" alt="" class="img-fluid">
                                </figure>
                            </div>
                        </div>
                        <div class="lower_portion_wrapper">
                            <div class="lower_portion">
                                <h4 class="mb-0">Conversion-Focused User Experiences</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 article_padding">
                    <div class="offer_boxcontent mb-0">
                        <div class="upper_portion">
                            <figure class="mb-0"><img src="{{ asset('assets/images/offer-image3.jpg') }}"
                                    class="article_img" alt=""></figure>
                            <div class="image_content">
                                <figure class="offer-icon">
                                    <img src="{{ asset('assets/images/offer-icon3.png') }}" alt="" class="img-fluid">
                                </figure>
                            </div>
                        </div>
                        <div class="lower_portion_wrapper">
                            <div class="lower_portion">
                                <h4 class="mb-0">Helping Your Brand Grow Globally</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- About Us -->
    <section class="about-section centered-about">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 col-md-12 col-sm-12 col-12 mx-auto">
                    <div class="about_content text-center" data-aos="fade-up">
                        <h6>About us</h6>
                        <h2 class="text-white">We help clients invent their digital future.</h2>
                        <p class="text1 text-white mx-auto" style="max-width: 800px;">With years of expertise in the web development industry, we specialize in creating digital solutions that are as functional as they are beautiful.</p>
                        <p class="text2 text-white mx-auto" style="max-width: 800px;">Our approach combines cutting-edge technology with strategic thinking to ensure your web presence stands out in a crowded market.</p>
                        <a class="read_more text-white text-decoration-none mx-auto" href="{{ url('/about') }}">Read More
                            <figure class="mb-0"><img src="{{ asset('assets/images/button-arrow.png') }}" alt="" class="img-fluid"></figure>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="why-choose-section py-5">
        <div class="container py-5">
            <div class="row justify-content-center text-center mb-5">
                <div class="col-lg-8">
                    <h6 class="text-primary text-uppercase font-weight-bold">Why Choose Us</h6>
                    <h2 class="display-4 font-weight-bold mt-3">Your Partner in Digital Innovation</h2>
                    <p class="lead text-muted mt-3">We don't just build websites; we create digital experiences that drive growth and help your business thrive in the modern world.</p>
                </div>
            </div>
            <div class="row mt-5">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm p-4 text-center hover-up">
                        <div class="icon-box mb-4 mx-auto d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; background: #f0f7ff; border-radius: 20px;">
                            <i class="fa-solid fa-brain text-primary fa-2xl"></i>
                        </div>
                        <h4 class="font-weight-bold mb-3">Expert Strategy</h4>
                        <p class="text-muted">Strategic planning tailored to your business objectives to ensure maximum ROI and market impact.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm p-4 text-center hover-up">
                        <div class="icon-box mb-4 mx-auto d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; background: #fff0f7; border-radius: 20px;">
                            <i class="fa-solid fa-code text-danger fa-2xl"></i>
                        </div>
                        <h4 class="font-weight-bold mb-3">Cutting-Edge Tech</h4>
                        <p class="text-muted">Utilizing the latest frameworks and technologies to build fast, secure, and scalable digital products.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12 mb-4">
                    <div class="card h-100 border-0 shadow-sm p-4 text-center hover-up">
                        <div class="icon-box mb-4 mx-auto d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; background: #f0fff7; border-radius: 20px;">
                            <i class="fa-solid fa-rocket text-success fa-2xl"></i>
                        </div>
                        <h4 class="font-weight-bold mb-3">Performance Focus</h4>
                        <p class="text-muted">Optimizing every line of code for speed and performance, ensuring your users have the best experience possible.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Project -->
    <section class="project-section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="project_content" data-aos="fade-right">
                        <h6>RECENT PROJECTS</h6>
                        <h2>Our Latest Web Development Case Studies</h2>
                        <p>Explore our recent work where we've helped businesses transform their online presence with
                            cutting-edge web technologies and custom designs.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="owl-carousel owl-theme">
                    <div class="item">
                        <div class="case-box1 case-box overlay">
                            <div class="overlay-image">
                                <figure class="image mb-0">
                                    <img src="{{ asset('assets/images/case-image1.jpg') }}" alt="" class="">
                                </figure>
                            </div>
                            <div class="content">
                                <span class="text-white">Full-Stack</span>
                                <h5 class="text-white">Custom Web Application</h5>
                                <p class="text-white text-size-18">Building complex systems...</p>
                                <i class="circle fa-thin fa-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="case-box overlay">
                            <div class="overlay-image">
                                <figure class="image mb-0">
                                    <img src="{{ asset('assets/images/case-image2.jpg') }}" alt="" class="">
                                </figure>
                            </div>
                            <div class="content">
                                <span class="text-white">Development</span>
                                <h5 class="text-white">Web Development</h5>
                                <p class="text-white text-size-18">Serum hic tenetur a sapiente...</p>
                                <i class="circle fa-thin fa-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="case-box2 case-box overlay">
                            <div class="overlay-image">
                                <figure class="image mb-0">
                                    <img src="{{ asset('assets/images/case-image3.jpg') }}" alt="" class="">
                                </figure>
                            </div>
                            <div class="content">
                                <span class="text-white">E-commerce</span>
                                <h5 class="text-white">Digital Storefront</h5>
                                <p class="text-white text-size-18">Optimizing for conversions...</p>
                                <i class="circle fa-thin fa-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="case-box overlay">
                            <div class="overlay-image">
                                <figure class="image mb-0">
                                    <img src="{{ asset('assets/images/case-image4.jpg') }}" alt="" class="">
                                </figure>
                            </div>
                            <div class="content">
                                <span class="text-white">UX/UI</span>
                                <h5 class="text-white">Responsive Web Design</h5>
                                <p class="text-white text-size-18">Engaging user interfaces...</p>
                                <i class="circle fa-thin fa-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="case-box overlay">
                            <div class="overlay-image">
                                <figure class="image mb-0">
                                    <img src="{{ asset('assets/images/case-image5.jpg') }}" alt="" class="">
                                </figure>
                            </div>
                            <div class="content">
                                <span class="text-white">Security</span>
                                <h5 class="text-white">Secure Web Portals</h5>
                                <p class="text-white text-size-18">Enterprise-grade security...</p>
                                <i class="circle fa-thin fa-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="case-box1 case-box overlay">
                            <div class="overlay-image">
                                <figure class="image mb-0">
                                    <img src="{{ asset('assets/images/case-image1.jpg') }}" alt="" class="">
                                </figure>
                            </div>
                            <div class="content">
                                <span class="text-white">Design</span>
                                <h5 class="text-white">Business Analysis</h5>
                                <p class="text-white text-size-18">Rerum hic tenetur sapiente...</p>
                                <i class="circle fa-thin fa-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="case-box overlay">
                            <div class="overlay-image">
                                <figure class="image mb-0">
                                    <img src="{{ asset('assets/images/case-image2.jpg') }}" alt="" class="">
                                </figure>
                            </div>
                            <div class="content">
                                <span class="text-white">Development</span>
                                <h5 class="text-white">Web Development</h5>
                                <p class="text-white text-size-18">Serum hic tenetur a sapiente...</p>
                                <i class="circle fa-thin fa-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="case-box2 case-box overlay">
                            <div class="overlay-image">
                                <figure class="image mb-0">
                                    <img src="{{ asset('assets/images/case-image3.jpg') }}" alt="" class="">
                                </figure>
                            </div>
                            <div class="content">
                                <span class="text-white">E-commerce</span>
                                <h5 class="text-white">Digital Storefront</h5>
                                <p class="text-white text-size-18">Optimizing for conversions...</p>
                                <i class="circle fa-thin fa-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="case-box overlay">
                            <div class="overlay-image">
                                <figure class="image mb-0">
                                    <img src="{{ asset('assets/images/case-image4.jpg') }}" alt="" class="">
                                </figure>
                            </div>
                            <div class="content">
                                <span class="text-white">UX/UI</span>
                                <h5 class="text-white">Responsive Web Design</h5>
                                <p class="text-white text-size-18">Engaging user interfaces...</p>
                                <i class="circle fa-thin fa-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="case-box overlay">
                            <div class="overlay-image">
                                <figure class="image mb-0">
                                    <img src="{{ asset('assets/images/case-image5.jpg') }}" alt="" class="">
                                </figure>
                            </div>
                            <div class="content">
                                <span class="text-white">Security</span>
                                <h5 class="text-white">Secure Web Portals</h5>
                                <p class="text-white text-size-18">Enterprise-grade security...</p>
                                <i class="circle fa-thin fa-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="case-box1 case-box overlay">
                            <div class="overlay-image">
                                <figure class="image mb-0">
                                    <img src="{{ asset('assets/images/case-image1.jpg') }}" alt="" class="">
                                </figure>
                            </div>
                            <div class="content">
                                <span class="text-white">Design</span>
                                <h5 class="text-white">Business Analysis</h5>
                                <p class="text-white text-size-18">Rerum hic tenetur sapiente...</p>
                                <i class="circle fa-thin fa-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="case-box overlay">
                            <div class="overlay-image">
                                <figure class="image mb-0">
                                    <img src="{{ asset('assets/images/case-image2.jpg') }}" alt="" class="">
                                </figure>
                            </div>
                            <div class="content">
                                <span class="text-white">Development</span>
                                <h5 class="text-white">Web Development</h5>
                                <p class="text-white text-size-18">Serum hic tenetur a sapiente...</p>
                                <i class="circle fa-thin fa-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="case-box2 case-box overlay">
                            <div class="overlay-image">
                                <figure class="image mb-0">
                                    <img src="{{ asset('assets/images/case-image3.jpg') }}" alt="" class="">
                                </figure>
                            </div>
                            <div class="content">
                                <span class="text-white">E-commerce</span>
                                <h5 class="text-white">Digital Storefront</h5>
                                <p class="text-white text-size-18">Optimizing for conversions...</p>
                                <i class="circle fa-thin fa-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="case-box overlay">
                            <div class="overlay-image">
                                <figure class="image mb-0">
                                    <img src="{{ asset('assets/images/case-image4.jpg') }}" alt="" class="">
                                </figure>
                            </div>
                            <div class="content">
                                <span class="text-white">UX/UI</span>
                                <h5 class="text-white">Responsive Web Design</h5>
                                <p class="text-white text-size-18">Engaging user interfaces...</p>
                                <i class="circle fa-thin fa-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                    <div class="item">
                        <div class="case-box overlay">
                            <div class="overlay-image">
                                <figure class="image mb-0">
                                    <img src="{{ asset('assets/images/case-image5.jpg') }}" alt="" class="">
                                </figure>
                            </div>
                            <div class="content">
                                <span class="text-white">Security</span>
                                <h5 class="text-white">Secure Web Portals</h5>
                                <p class="text-white text-size-18">Enterprise-grade security...</p>
                                <i class="circle fa-thin fa-arrow-right"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Testimonial -->
    <section class="testimonial-section position-relative">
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