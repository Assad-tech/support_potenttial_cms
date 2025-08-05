@extends('frontend.layouts.master')
@section('title', 'Terms & Conditions')
@push('custom_css')
@endpush
{{-- @php
    $slogan = getSiteContent('slogan');
@endphp --}}
@section('content')
    <section class="banner-pad">
        <div class="container">
            <div class="row banner-row">
                <div class="col-md-8" data-aos="fade-right" data-aos-duration="1000">
                    <h1 class="inner-h">{{$terms->heading ?? 'Terms & Conditions'}}</h1>
                </div>
                <div class="col-md-4" data-aos="fade-left" data-aos-duration="1000">
                    <!--<p>NDIS Service providers</p>-->
                    <!--<p>Mainstream organisations who want to improve diversity and intersectionality</p>-->
                </div>
            </div>
        </div>
    </section>

    <section class="policy-sec" data-aos="fade-up" data-aos-duration="1000">
        <div class="container">
            <div class="row">
                <div class="policy-con">
                   {!!$terms->content ?? ''!!}
                </div>
            </div>
        </div>
    </section>
@endsection

@push('custom_js')
@endpush
