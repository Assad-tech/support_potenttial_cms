@extends('frontend.layouts.master')
@section('title', 'Contact Us')
@push('custom_css')
@endpush
@php
    $email = getSiteContent('email');
    $phone = getSiteContent('phone');
    $phoneDigits = preg_replace('/\D/', '', $phone->content);
    $phoneDigits = substr($phoneDigits, 1);
    $address = getSiteContent('address');
    $linkedin = getSiteContent('linkedin');
@endphp

@section('content')
    <section class="banner-pad">
        <div class="container">
            <div class="row banner-row">
                <div class="col-md-12" data-aos="fade-right" data-aos-duration="1000">
                    <h1 class="inner-h">Contact Us</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="main-contact-sec">
        <div class="container contact-section" data-aos="fade-up" data-aos-duration="1000">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                    <div class="contact-details">
                        <h2 class="sub-h text-white">Get In Touch</h2>
                        <ul class="contact-icon">
                            <li>
                                <a href="mailto:{{ $email->content ?? 'angela@supportingpotential.com.au' }}">
                                    <i class="fa-regular fa-envelope"></i> {{ $email->content ?? 'angela@supportingpotential.com.au' }}
                                </a>
                            </li>
                            <li>
                                <a href="tel:+61{{ $phoneDigits ?? '' }}">
                                    <i class="fa-solid fa-phone"></i> {{ $phone->content ?? '(123) 123 1234' }}
                                </a>
                            </li>
                            {{-- <li>
                                <a href="#">
                                    <i class="fa-solid fa-location-dot"></i> {{ $address->content ?? 'Address here' }}
                                </a>
                            </li> --}}
                        </ul>
                        <h3>Follow Us On:</h3>
                        <ul class="contact-social">
                            {{-- <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                            <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li> --}}
                            <li><a href="{{ $linkedin->content ?? '#' }}"><i class="fa-brands fa-linkedin-in"></i></a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                    <div class="contact-form">
                        <form method="POST" action="{{ route('contact.store') }}" class="row g-3">
                            @csrf
                            <div class="col-12 col-md-6">
                                <input type="text" name="customer_name"
                                    class="form-control m-0 @error('customer_name') is-invalid @enderror" placeholder="Name"
                                    value="{{ old('customer_name') }}">
                                @error('customer_name')
                                    <div class="invalid-feedback text-white">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12 col-md-6">
                                <input type="email" name="email"
                                    class="form-control m-0 @error('email') is-invalid @enderror"
                                    placeholder="Email Address" value="{{ old('email') }}">
                                @error('email')
                                    <div class="invalid-feedback text-white">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <input type="tel" name="phone_number"
                                    class="form-control m-0 @error('phone_number') is-invalid @enderror"
                                    placeholder="Phone Number (optional)" value="{{ old('phone_number') }}">
                                @error('phone_number')
                                    <div class="invalid-feedback text-white">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <textarea name="message" rows="6" class="form-control m-0 @error('message') is-invalid @enderror"
                                    placeholder="Message">{{ old('message') }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback text-white">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12 text-center">
                                <button type="submit" class="btn blue-btn bbtn">
                                    Submit Now
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('custom_js')
@endpush
