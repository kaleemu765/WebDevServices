@extends('main')
@section('content')

    <div class="banner_outer sub-banner-outer">
        @include('components.header')
        <section class="banner-section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="banner_content" data-aos="fade-up">
                            <h1 class="text-white">Contact Us</h1>
                            <p>Eoidunt eget semper nec ruam sed hendrerit morbi ac feliseao augue pellentesue morbi acer.
                            </p>
                            <div class="box d-flex align-items-center" style="gap: 10px;">
                                <span class="mb-0 text-white">Home</span>
                                <figure class="mb-0 arrow d-inline-block m-0"><img src="{{ asset('assets/images/button-arrow.png') }}" alt="" class="img-fluid"></figure>
                                <span class="mb-0 box_span text-white">Contact</span>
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

    <!--Contact -->
    <section class="contact-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 col-md-12 col-sm-12 col-12">
                    <div class="contact_content" data-aos="fade-right">
                        <h6>Contact Info</h6>
                        <h2>Get in Touch</h2>
                        <div class="contact-box">
                            <div class="box-image">
                                <figure class="contact-location">
                                    <img src="{{ asset('assets/images/contact-location.png') }}" alt="" class="img-fluid">
                                </figure>
                            </div>
                            <div class="box-content">
                                <h4>Location:</h4>
                                <p class="text">{{ config('contact.location') }}</p>
                            </div>
                        </div>
                        <div class="contact-box">
                            <div class="box-image">
                                <figure class="contact-email">
                                    <img src="{{ asset('assets/images/contact-email.png') }}" alt="" class="img-fluid">
                                </figure>
                            </div>
                            <div class="box-content">
                                <h4 class="heading">Email:</h4>
                                <p>
                                    <a href="mailto:{{ config('contact.email') }}"
                                        class="mb-0 text-decoration-none">{{ config('contact.email') }}</a>
                                </p>
                            </div>
                        </div>
                        <div class="contact-box box-mb">
                            <div class="box-image">
                                <figure class="contact-phone">
                                    <img src="{{ asset('assets/images/contact-phone.png') }}" alt="" class="img-fluid">
                                </figure>
                            </div>
                            <div class="box-content">
                                <h4 class="heading">Phone:</h4>
                                <p>
                                    <a href="tel:{{ config('contact.phone_tel') }}" class="mb-0 text-decoration-none text">{{ config('contact.phone') }}</a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 col-md-12 col-sm-12 col-12">
                    <div class="need-section">
                        <div class="need_content">
                            <h6 class="text-white">Write to us</h6>
                            <h2 class="text-white">send us a Message</h2>
                            <form id="contactpage" method="POST" action="#">
                                @csrf
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group mb-0">
                                            <input type="text" class="form_style" placeholder="Your Name:" name="fname"
                                                required>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group mb-0">
                                            <input type="email" class="form_style" placeholder="Your Email:" name="email"
                                                required>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group mb-0">
                                            <input type="number" class="form_style" placeholder="Your Mobile No:"
                                                name="mobile" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class=" form-group mb-0">
                                            <textarea class="form_style" placeholder="Message" rows="3" name="msg"
                                                required></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="manage-button text-center mt-4">
                                    <button type="submit"
                                        class="text-white text-decoration-none d-inline-flex align-items-center justify-content-center"
                                        style="cursor: pointer; padding: 12px 35px; border-radius: 50px; background-image: linear-gradient(to right, var(--e-button-gradient-1) 0%, var(--e-button-gradient-2) 100%); border: none; font-size: 16px; font-weight: 500;">
                                        Send Now
                                        <figure class="mb-0 ml-2" style="margin-left: 10px;"><img
                                                src="{{ asset('assets/images/button-arrow.png') }}" alt=""
                                                class="img-fluid"></figure>
                                    </button>
                                </div>
                            </form>
                            <figure class="faq-image mb-0">
                                <img src="{{ asset('assets/images/faq-image.png') }}" alt="" class="img-fluid">
                            </figure>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection