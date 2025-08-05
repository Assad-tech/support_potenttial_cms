@extends('frontend.layouts.master')

@section('title', 'About Us')

@push('custom_css')
@endpush
@section('content')

    <!-- BANNER START -->
    <section class="banner-pad">
        <div class="container">
            <div class="row banner-row">
                <div class="col-md-8" data-aos="fade-right" data-aos-duration="1000">
                    <h1 class="inner-h">{{ $about->title ?? 'About Us' }}</h1>
                    <p>{{ $about->content ?? 'The help you didn’t know you needed and won’t want to live without.' }}</p>
                </div>
                <div class="col-md-4" data-aos="fade-left" data-aos-duration="1000"></div>
            </div>
        </div>
    </section>
    <!-- BANNER END -->

    <!-- ABOUT SECTION START -->
    <section class="our-team">
        <!--bio-->
        <div class="container">
            <div class="row" data-aos="fade-up" data-aos-duration="1000">
                <div class="col-lg-12">
                    <div class="bio-sec">
                        {!! $about->more_content ?? '<h2 class="sub-h">Angela Harvey, Founder and Director</h2>' !!}
                    </div>
                </div>
            </div>
        </div>
        
    </section>


    <section class="about-sec mt-5">
        <div class="container">
            <div class="row">
                {{-- @dd($whoWeAre) --}}
                <div class="col-md-6" data-aos="fade-right" data-aos-duration="1000">
                    <div class="about-cont">
                        <h2 class="sub-h"> {{ $whoWeAre->section ?? 'Who are we?' }}</h2>
                        <p>{!! $whoWeAre->content ??
                            '<ul> <li>We’re there when things go wrong and work with you to make sure things go right. </li> </ul>' !!}
                        </p>
                    </div>
                </div>

                <div class="col-md-6 about-img" data-aos="fade-left" data-aos-duration="1000">

                    <img src="{{ asset('front/assets/images/' . $whoWeAre->image ?? '#') }}"
                        alt="{{ $whoWeAre->section }}" />
                    <div class="about-min-bix">
                        {!! $whoWeAre->more_content ??
                            '<p>"An all-inclusive quality model that allows business to leverage what they need when they needit"</p>' !!}
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--Section2-->


    <section>
        {{-- @dd($meetOurTeam) --}}
        <div class="container">
            <div class="row">
                <div class="our-team-heading" data-aos="fade-down" data-aos-duration="1000">
                    <h3 class="sub-h">{{ $meetOurTeam[0]->section ?? 'Meet Our Team<br> Members' }}</h3>
                </div>
            </div>
            <div class="our-team-imgs" data-aos="fade-up" data-aos-duration="1000">
                @foreach ($meetOurTeam as $team)
                    <div class="our-team-flex ">
                        <img src="{{ asset('front/assets/images/' . $team->image ?? 'front/assets/images/our-team-img-1.png') }}"
                            alt="{{ $team->title ?? '' }}">
                        <div class="team-members">
                            <h2>{{ $team->title ?? '' }}</h2>
                            <p>{{ $team->content ?? '' }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    {{-- @dd($painPointsDesc) --}}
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

    <!--Section2 end-->

    {{-- @dd($whyWeAre) --}}
    <!--section 3-->
    <section class="experience-sec">
        <div class="container">
            <div class="row">
                <h2 class="sub-h" data-aos="fade-down" data-aos-duration="1000">
                    {{ $whyWeAreImage->section ?? 'Why are we?' }}</h2>
            </div>
            <div class="row">
                <div class="col-md-7 vision-col" data-aos="fade-right" data-aos-duration="1000">
                    <div class="vision-slide">
                        <div class="owl-carousel owl-theme">
                            @foreach ($whyWeAre as $data)
                                <div class="item">
                                    <div class="our-vision">{{ $data->title ?? '' }}</div>
                                    {!! $data->content ?? '' !!}
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="col-md-5 " data-aos="fade-left" data-aos-duration="1000">
                    <img src="{{ asset('front/assets/images/' . $whyWeAreImage->image ?? '#') }}" alt="" />
                </div>
            </div>
        </div>
    </section>
    <!-- ABOUT SECTION END -->
@endsection

@push('custom_js')
@endpush
