@extends('frontend.layouts.master')
@section('title', 'Knowledge Hub')
@push('custom_css')
@endpush
@section('content')
    <section class="banner-pad">
        <div class="container">
            <div class="row banner-row">
                <div class="col-md-12" data-aos="fade-right" data-aos-duration="1000">
                    {!! $info->banner_heading ?? '' !!}
                </div>
            </div>
        </div>
    </section>

    {!! $info->description ?? '' !!}

@endsection

@push('custom_js')
@endpush
