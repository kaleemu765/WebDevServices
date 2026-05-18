@extends('main')
@section('content')

    <div class="banner_outer sub-banner-outer">
        @include('components.header')
        <section class="banner-section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="banner_content" data-aos="fade-up">
                            <h1 class="text-white">Our Services</h1>
                            <p>We help clients invent their digital future. Delivering high-performance, scalable web
                                applications tailored to your business needs.</p>
                            <div class="box d-flex align-items-center" style="gap: 10px;">
                                <span class="mb-0 text-white">Home</span>
                                <figure class="mb-0 arrow d-inline-block m-0"><img src="{{ asset('assets/images/button-arrow.png') }}" alt="" class="img-fluid"></figure>
                                <span class="mb-0 box_span text-white">Services</span>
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

    <!-- Service -->
    <section class="servicepage-section service-section">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <div class="servicepage_content" data-aos="fade-up">
                        <h6>Our Services</h6>
                        <h2>BEST IT SOLUTION Services</h2>
                        <p class="mx-auto" style="max-width: 800px;">We provide end-to-end digital solutions tailored to your business goals. Explore our expertise below.</p>
                    </div>
                </div>
            </div>
            
            <div class="service_contentbox mt-5">
                <div class="row">
                    <!-- Service 1 -->
                    <div class="col-lg-4 col-md-6 col-sm-12 col-12 mb-5">
                        <div class="service-box h-100 text-center p-4 bg-white shadow-sm" style="border-radius: 20px;">
                            <figure class="mb-4 mx-auto" style="width: 70px;">
                                <img src="{{ asset('assets/images/service-marketicon.png') }}" alt="" class="img-fluid">
                            </figure>
                            <h4 class="mb-3">Custom Web Development</h4>
                            <p class="text-size-18 mb-4">Building bespoke, high-performance web applications tailored specifically to your business needs.</p>
                            <div class="mt-auto">
                                <a class="get_started button1 text-white text-decoration-none d-inline-block" href="tel:{{ config('contact.phone_tel') }}" style="padding: 10px 25px; border-radius: 50px; background-image: linear-gradient(to right, var(--e-button-gradient-1) 0%, var(--e-button-gradient-2) 100%); border: none;">Call Now</a>
                            </div>
                        </div>
                    </div>
                    <!-- Service 2 -->
                    <div class="col-lg-4 col-md-6 col-sm-12 col-12 mb-5">
                        <div class="service-box h-100 text-center p-4 bg-white shadow-sm" style="border-radius: 20px;">
                            <figure class="mb-4 mx-auto" style="width: 70px;">
                                <img src="{{ asset('assets/images/service-producticon.png') }}" alt="" class="img-fluid">
                            </figure>
                            <h4 class="mb-3">E-commerce Solutions</h4>
                            <p class="text-size-18 mb-4">Developing secure, scalable online stores with seamless payment gateways and optimized user flows.</p>
                            <div class="mt-auto">
                                <a class="get_started button1 text-white text-decoration-none d-inline-block" href="tel:{{ config('contact.phone_tel') }}" style="padding: 10px 25px; border-radius: 50px; background-image: linear-gradient(to right, var(--e-button-gradient-1) 0%, var(--e-button-gradient-2) 100%); border: none;">Call Now</a>
                            </div>
                        </div>
                    </div>
                    <!-- Service 3 -->
                    <div class="col-lg-4 col-md-6 col-sm-12 col-12 mb-5">
                        <div class="service-box h-100 text-center p-4 bg-white shadow-sm" style="border-radius: 20px;">
                            <figure class="mb-4 mx-auto" style="width: 70px;">
                                <img src="{{ asset('assets/images/service-designicon.png') }}" alt="" class="img-fluid">
                            </figure>
                            <h4 class="mb-3">UI/UX Web Design</h4>
                            <p class="text-size-18 mb-4">Designing intuitive, mobile-first interfaces that engage users and drive higher conversion rates.</p>
                            <div class="mt-auto">
                                <a class="get_started button1 text-white text-decoration-none d-inline-block" href="tel:{{ config('contact.phone_tel') }}" style="padding: 10px 25px; border-radius: 50px; background-image: linear-gradient(to right, var(--e-button-gradient-1) 0%, var(--e-button-gradient-2) 100%); border: none;">Call Now</a>
                            </div>
                        </div>
                    </div>

                    <!-- Row 2 -->
                    <!-- Service 4 -->
                    <div class="col-lg-4 col-md-6 col-sm-12 col-12 mb-5">
                        <div class="service-box h-100 text-center p-4 bg-white shadow-sm" style="border-radius: 20px;">
                            <figure class="mb-4 mx-auto" style="width: 70px;">
                                <img src="{{ asset('assets/images/service-dataicon.png') }}" alt="" class="img-fluid">
                            </figure>
                            <h4 class="mb-3">CMS & API Integration</h4>
                            <p class="text-size-18 mb-4">Seamlessly integrating powerful content management systems and third-party APIs into your website.</p>
                            <div class="mt-auto">
                                <a class="get_started button1 text-white text-decoration-none d-inline-block" href="tel:{{ config('contact.phone_tel') }}" style="padding: 10px 25px; border-radius: 50px; background-image: linear-gradient(to right, var(--e-button-gradient-1) 0%, var(--e-button-gradient-2) 100%); border: none;">Call Now</a>
                            </div>
                        </div>
                    </div>
                    <!-- Service 5 -->
                    <div class="col-lg-4 col-md-6 col-sm-12 col-12 mb-5">
                        <div class="service-box h-100 text-center p-4 bg-white shadow-sm" style="border-radius: 20px;">
                            <figure class="mb-4 mx-auto" style="width: 70px;">
                                <img src="{{ asset('assets/images/service-marketicon.png') }}" alt="" class="img-fluid">
                            </figure>
                            <h4 class="mb-3">Web App Development</h4>
                            <p class="text-size-18 mb-4">Creating complex, single-page applications (SPAs) and progressive web apps (PWAs) using modern frameworks.</p>
                            <div class="mt-auto">
                                <a class="get_started button1 text-white text-decoration-none d-inline-block" href="tel:{{ config('contact.phone_tel') }}" style="padding: 10px 25px; border-radius: 50px; background-image: linear-gradient(to right, var(--e-button-gradient-1) 0%, var(--e-button-gradient-2) 100%); border: none;">Call Now</a>
                            </div>
                        </div>
                    </div>
                    <!-- Service 6 -->
                    <div class="col-lg-4 col-md-6 col-sm-12 col-12 mb-5">
                        <div class="service-box h-100 text-center p-4 bg-white shadow-sm" style="border-radius: 20px;">
                            <figure class="mb-4 mx-auto" style="width: 70px;">
                                <img src="{{ asset('assets/images/service-producticon.png') }}" alt="" class="img-fluid">
                            </figure>
                            <h4 class="mb-3">Hosting & Maintenance</h4>
                            <p class="text-size-18 mb-4">Providing secure hosting solutions and continuous maintenance to ensure your website always runs smoothly.</p>
                            <div class="mt-auto">
                                <a class="get_started button1 text-white text-decoration-none d-inline-block" href="tel:{{ config('contact.phone_tel') }}" style="padding: 10px 25px; border-radius: 50px; background-image: linear-gradient(to right, var(--e-button-gradient-1) 0%, var(--e-button-gradient-2) 100%); border: none;">Call Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
    @include('components.cta')
@endsection