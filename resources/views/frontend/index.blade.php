@extends('frontend.layouts.master')
@section('title', 'Landing Page')
@push('custom_css')
@endpush
@section('content')
    <!-- Banner -->
    <section class="banner-pad">
        <div class="container">
            <div class="row banner-row">
                <div class="col-md-6" data-aos="fade-right" data-aos-duration="1000">
                    <h1 class="inner-h">{{ $heading->content ?? 'Landing Page' }}</h1>
                </div>
                <div class="col-md-6" data-aos="fade-left" data-aos-duration="1000">
                </div>
            </div>
        </div>
    </section>
    <!-- End Banner -->

    <!-- Landing page -->
    <section class="landing-page-sec">
        <div class="container">
            <div class="row align-items-start">
                <div class="col-lg-8 col-md-8 col-sm-12 col-12">
                    <div class="landing-content">
                        {!! $desc->content ?? '<p>At Supporting Potential, we are your go-to solutions optimisation specialists.</p>' !!}
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-12 col-12 landing-stick">
                    <div class="landing-box">
                        <h3>{{ $sideHeading1->content ?? 'NDIS Providers' }}</h3>
                        {{-- <h3>NDIS Providers</h3> --}}
                    </div>
                    <div class="landing-box">
                        <h3>{{$sideHeading2->content ?? 'Mainstream Organisations'}}</h3>
                        {{-- <h3>Mainstream Organisations</h3> --}}
                    </div>
                    <div class="landing-box">
                        <h3>{{$sideHeading3->content ?? 'About Us / Services / Book a Call'}}</h3>
                        {{-- <h3>About Us / Services / Book a Call</h3> --}}
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Landing page -->


@endsection
@push('custom_js')
@endpush
