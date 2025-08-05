@extends('frontend.layouts.master')
@section('title', 'Home')
@push('custom_css')
@endpush
@section('content')
    <!-- Banner -->
    <section class="banner-pad">
        <div class="container">
            <div class="row banner-row">
                <div class="col-md-8" data-aos="fade-right" data-aos-duration="1000">
                    {!! $homeBanner->title ??
                        '<h1 class="banner-h">
                                                                                                                            <span>We help NDIS providers</span><br /> Lower risk, Lift capability, and Lead with Confidence
                                                                                                                            </h1></h1>' !!}
                </div>
                <div class="col-md-4" data-aos="fade-left" data-aos-duration="1000">
                    {!! $homeBanner->content ??
                        '<p>
                                                                                                                                ”Use a "start Here" callout or interactive quiz to guide first-time users (especially CEOs or
                                                                                                                                quality managers) to the right service. – have a link to score app the disability org full potential scorecard.
                                                                                                                            </p>' !!}
                    <div class="text-left">
                        <a class="btn crm-btn"
                            href="{{ $homeBanner->link ?? 'https://calendly.com/angela-supportingpotential/clarity-call' }}">{{ $homeBanner->link_text ?? 'Book Now' }}</a>
                    </div>
                </div>
            </div>

            <div class="row" data-aos="fade-up" data-aos-duration="1000">
                <div class="col-lg-12 col-sm-12 col-sm-12-col-12 banner-part2">
                    <div class="b-part-2">
                        <div class="srol">
                            {!! $homeBanner->more_content ?? '' !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Banner -->

    <section class="main-cta-sec first-cta">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="cta-main">
                        <h2 class="text-center">“Partnering with us means unlocking smart strategies, honest conversations,
                            and tools that make your work easier, stronger, and more aligned with the future of disability
                            support.”</h2>
                        <div class="text-center">
                            <a class="btn crm-btn" href="{{ route('calendly') }}">Book A Call Now</a>
                            <!--<a class="btn crm-btn" href="https://calendly.com/angela-supportingpotential/clarity-call?month=2025-05">Book A Call Now</a>-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Home page -->
    <section class="about-sec">
        <div class="container">
            <div class="row">
                <div class="col-md-6" data-aos="fade-right" data-aos-duration="1000">
                    <div class="about-cont">
                        {!! $timeToCall->content ?? '<h2 class="sub-h">It\'s Time to Call Angela When...</h2>' !!}
                    </div>
                </div>
                <div class="col-md-6" data-aos="fade-left" data-aos-duration="1000">
                    <img src="{{ asset('front/assets/images/' . $timeToCall->image ?? 'assets/images/compliance-3.jpg') }}"
                        alt="" />
                </div>
            </div>
        </div>
    </section>



    <section class="main-cta-sec">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="cta-main">
                        {!! $humanError->title ??
                            '<h2 class="text-center">“Human error isn’t the problem. It’s a spotlight on what is already broken.”</h2>' !!}
                        {!! $humanError->content ??
                            '<p class="text-center">Whether you\'re just starting out, rebuilding after a breach, or trying to
                                                                                                                                                     move from average to outstanding — we’re here. We’ll be honest about whether we’re the right
                                                                                                                                                    fit. And if not, we’ll help you find someone who is.</p>' !!}

                        <div class="text-center">
                            <a class="btn crm-btn"
                                href="{{ $humanError->link ?? '#' }}">{{ $humanError->link_text ?? 'Book Now' }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- pint points --}}
    <section>
        <div class="container sec-card">
            <div class="row text-center" data-aos="fade-down" data-aos-duration="1000">
                <h2 class="sub-h">{{ $painPointsDesc->section ?? 'Pain Points We Solve' }}</h2>
            </div>

            <div class="row">
                <div class="col-lg-8 col-md-12 col-sm-12 col-12 mb-4">
                    <div class="row">
                        @foreach ($painPoints as $point)
                            @if ($loop->iteration == 5)
                                <div class="col-lg-12 col-md-12 col-sm-12 col-12" data-aos="fade-right"
                                    data-aos-duration="1000">
                                    <div class="card">
                                        <h3>{{ $point->title ?? '' }}</h3>
                                        {!! $point->content ?? '' !!}
                                    </div>
                                </div>
                            @else
                                <div class="col-lg-6 col-md-6 col-sm-12 col-12 mb-4" data-aos="fade-right"
                                    data-aos-duration="1000">
                                    <div class="card">
                                        <h3>{{ $point->title ?? '' }}</h3>
                                        {!! $point->content ?? '' !!}
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
                <div class="col-lg-4 col-md-12 col-sm-12 col-12 " data-aos="fade-left" data-aos-duration="1000">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="card-color">
                                {!! $painPointsDesc->more_content ??
                                    '<h3>“Great communicators can transform complex into actionable, person-centered care. They do this by remembering that communication is what is heard, not what is said.”</h3> <h3 class="mt-4">The Supporting Potential team are great communicators.</h3>' !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </section>
    <!-- Services -->
    <section class="main-ser-con">
        <div class="container">
            <div class="row">
                <h2 class="sub-h">{{ $serviceHeading->content ?? 'NDIS Consulting Services' }}</h2>
                {{-- {!!$serviceDesc->content ?? ''!!} --}}
            </div>
            <div class="row mt-4 justify-content-center">

                @foreach ($services as $data)
                    <div class="col-lg-3 col-md-4 col-sm-12 col-12">
                        <div class="ser-box">
                            <div class="icon-box-img">
                                <img src="{{ asset('front/assets/images/services/' . $data->icon ?? 'front/assets/images/icons8-quality-80.png') }}"
                                    alt="">
                            </div>
                            <h4>{{ $data->heading ?? '' }}</h4>
                            <a href="{{ route('service-details', $data->slug) }}">Read More</a>
                        </div>
                    </div>
                @endforeach

                {{-- <div class="col-lg-3 col-md-4 col-sm-12 col-12">
                    <div class="ser-box">
                        <div class="icon-box-img">
                            <img src="assets/images/icons8-quality-80.png" alt="">
                        </div>
                        <h4>NDIS quality benchmark and roundtable</h4>
                        <a href="NDIS-quality-benchmark-and-roundtable.php">Read More</a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-12 col-12">
                    <div class="ser-box">
                        <div class="icon-box-img">
                            <img src="assets/images/icons8-audit-80.png" alt="">
                        </div>
                        <h4>NDIS critical systems audit</h4>
                        <a href="NDIS-critical-systems-audit.php">Read More</a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-12 col-12">
                    <div class="ser-box">
                        <div class="icon-box-img">
                            <img src="assets/images/icons8-training-80.png" alt="">
                        </div>
                        <h4>Training that people want to do</h4>
                        <a href="training-that-people-want-to-do.php">Read More</a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-12 col-12">
                    <div class="ser-box">
                        <div class="icon-box-img">
                            <img src="assets/images/icons8-investigation-80.png" alt="">
                        </div>
                        <h4>Incident investigation & disaster prevention</h4>
                        <a href="incident-investigation-disaster-prevention.php">Read More</a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-12 col-12">
                    <div class="ser-box">
                        <div class="icon-box-img">
                            <img src="assets/images/icons8-brain-100.png" alt="">
                        </div>
                        <h4>Learning to become</h4>
                        <a href="learning-to-become.php">Read More</a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-12 col-12">
                    <div class="ser-box">
                        <div class="icon-box-img">
                            <img src="assets/images/icons8-high-risk-100.png" alt="">
                        </div>
                        <h4>Risk mitigation expert</h4>
                        <a href="risk-mitigation-expert.php">Read More</a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-12 col-12">
                    <div class="ser-box">
                        <div class="icon-box-img">
                            <img src="assets/images/icons8-signing-a-document-100.png" alt="">
                        </div>
                        <h4>The boring but necessary compliance</h4>
                        <a href="the-boring-but-necessary-compliance.php">Read More</a>
                    </div>
                </div> --}}

            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="experience-sec">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-5" data-aos="fade-right" data-aos-duration="1000">
                    <div class="testimonial-sec">
                        <h2 class="sub-h" data-aos="fade-down" data-aos-duration="1000">
                            {{ $testHeading->content ?? '' }}
                        </h2>
                        {!! $testDesc->content ?? '' !!}
                        {{-- <h3>What supporting potential does well</h3>
                        <ul>
                            <li>“Listening and knowing where we are at as a service and how to fill the gaps from using our
                                strengths”</li>
                            <li>“Simplifies policies and procedures to ensure it is easily understandable by the provider.
                                Mock audits are thorough and ensure that providers are well prepared for their audit”. </li>
                        </ul> --}}
                    </div>
                </div>

                <div class="col-md-7 vision-col" data-aos="fade-left" data-aos-duration="1000">
                    <div class="vision-slide">
                        <div class="our-vision">Testimonials</div>
                        <div class="owl-carousel owl-theme">
                            @foreach ($testimonials as $data)
                                <div class="item test">
                                    <p>{{ $data->feedback ?? 'Feedack here.' }}</p>
                                    <b>{{ $data->name ?? 'Name' }}, {{ $data->designation ?? 'Designation' }}</b>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- End Home page -->


@endsection
@push('custom_js')
@endpush
