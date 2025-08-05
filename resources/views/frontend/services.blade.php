@extends('frontend.layouts.master')
@section('title', 'Services')
@push('custom_css')
@endpush
@php
    $heading = getSiteContent('service_heading');
    $content = getSiteContent('service_description');
@endphp
@section('content')

    <section>
        <div class="container">
            <div class="row banner-row">
                <div class="col-md-8" data-aos="fade-right" data-aos-duration="1000">
                    <h1 class="inner-h">Services</h1>
                </div>
                <div class="col-md-4" data-aos="fade-Left" data-aos-duration="1000"></div>
            </div>
        </div>
    </section>


    <section class="main-ser-con serv-inner-page">
        <div class="container">
            <div class="row">
                <h2 class="sub-h">{{ $heading->content ?? '' }}</h2>
                {!! $content->content ?? '' !!}
                {{-- <p>At Supporting Potential NDIS Consulting our team of NDIS experts provides comprehensive consulting
                    solutions to help organisations succeed within the National Disability Insurance Scheme framework.</p>
                <p>Our services are tailored to support clients through every stage of their NDIS journey, from initial
                    registration and setup to ongoing compliance and continuous improvement.</p>
                <p>We empower organisations with the knowledge, tools, and best practices necessary to deliver exceptional
                    service quality while fostering an inclusive environment for people with disabilities.</p> --}}
            </div>
            <div class="row mt-4 justify-content-center">

                @foreach ($services as $data)
                    {{-- @dd($data) --}}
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
                        <h4>NDIS Quality Benchmark and Roundtable</h4>
                        <a href="NDIS-quality-benchmark-and-roundtable.php">Read More</a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-12 col-12">
                    <div class="ser-box">
                        <div class="icon-box-img">
                            <img src="assets/images/icons8-audit-80.png" alt="">
                        </div>
                        <h4>NDIS Critical Systems Audit</h4>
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
                        <h4>Incident Investigation & Disaster prevention</h4>
                        <a href="incident-investigation-disaster-prevention.php">Read More</a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-12 col-12">
                    <div class="ser-box">
                        <div class="icon-box-img">
                            <img src="assets/images/icons8-brain-100.png" alt="">
                        </div>
                        <h4>Learning to Become</h4>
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

@endsection

@push('custom_js')
@endpush
