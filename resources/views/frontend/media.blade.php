@extends('frontend.layouts.master')
@section('title', 'Media')
@push('custom_css')
@endpush
@section('content')


    <section class="banner-pad">
        <div class="container">
            <div class="row banner-row">
                <div class="col-md-8" data-aos="fade-right" data-aos-duration="1000">
                    <h1 class="inner-h">Media</h1>
                </div>
                <div class="col-md-4" data-aos="fade-left" data-aos-duration="1000"></div>
            </div>
        </div>
    </section>



    <section class="sec-media">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-12 col-12" data-aos="fade-up" data-aos-duration="1000">
                    <div class="media-cta">

                        <h2>{{ $media_banner->heading ?? 'NDIS business breakthrough podcast' }} </h2>
                        {!! $media_banner->content ?? '' !!}
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 col-12" data-aos="fade-down" data-aos-duration="1000">
                    <a href="{{ $media_banner->link ?? 'https://open.spotify.com/episode/14nXMvAHqT5F5tVE1gCzVE' }}"
                        class="media-2">
                        <h2>{{ $media_banner->heading ?? 'NDIS business breakthrough podcast' }}</h2>
                        {!! $media_banner->side_content ?? '' !!}
                        <div class="icon-play">
                            <i class="fa-solid fa-play"></i>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>



    <!-- video section  -->
    <section class="sec-media3">
        <div class="container">
            <div class="row">

                @foreach ($videos as $vid)
                    <div class="col-lg-6 col-md-6 col-sm-12 col-12" data-aos="fade-right" data-aos-duration="1000">
                        <div class="video-banner">
                            <h2>{{ $vid->heading ?? '' }}</h2>
                            <p>{!! $vid->content ?? '' !!}</p>

                            <div class="video-container">
                                <iframe width="560" height="315" src="{{ $vid->link ?? '#' }}"
                                    title="YouTube video player" frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- FAQS & video section  -->
    <section class="sec-media4">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-12 col-12" data-aos="fade-right" data-aos-duration="1000">
                    <div class="video-banner">

                        <div class="video-container">
                            <iframe width="560" height="315" src="{{ $covid->link ?? '#' }}"
                                title="YouTube video player" frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                        </div>
                    </div>

                </div>

                <div class="col-lg-6 col-md-12 col-sm-12 col-12" data-aos="fade-left" data-aos-duration="1000">
                    <div class="Faqs-media">
                        <h2>{{ $covid->heading ?? 'COVID19 Q&A with Service Providers' }}</h2>
                        <b>{{ $covid->content ?? 'Highlights:' }}</b>
                        <div class="accordion accordion-flush" id="accordionFlushExample">
                            @foreach ($faqs as $faq)
                                @php
                                    $headingId = 'flush-heading-' . ($faq->id ?? $loop->index);
                                    $collapseId = 'flush-collapse-' . ($faq->id ?? $loop->index);
                                @endphp

                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="{{ $headingId }}">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#{{ $collapseId }}" aria-expanded="false"
                                            aria-controls="{{ $collapseId }}">
                                            <h4 class="mb-0">Q: {{ $faq->heading ?? '' }}</h4>
                                        </button>
                                    </h2>
                                    <div id="{{ $collapseId }}" class="accordion-collapse collapse"
                                        aria-labelledby="{{ $headingId }}" data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body">
                                            {!! $faq->content ?? '' !!}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                    </div>

                </div>


            </div>
        </div>
    </section>

@endsection

@push('custom_js')
@endpush
