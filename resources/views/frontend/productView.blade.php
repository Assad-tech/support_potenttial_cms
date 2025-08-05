@extends('frontend.layouts.master')
@section('title', 'View Product')
@push('custom_css')
@endpush
@section('content')
    <!-- BANNER START -->
    <section class="main-banner">
        <div class="container-fluid">
            <div class="about-banner">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="banner-content">
                                <h1 class="text-center" data-aos="fade-up" data-aos-duration="2000">{{ $product->name }}</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- BANNER END -->

    <section class="section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                    <div class="product-img aos-init aos-animate" data-aos="fade-right" data-aos-duration="2000">
                        <div class="product">
                            {{-- Images --}}
                            @php $images = $product->images; @endphp
                            @if (!empty($images))
                                <div class="product-small-img">
                                    @foreach ($images as $img)
                                        <img src="{{ asset('front/assets/images/products/' . $img) }}" alt="product image"
                                            onclick="myFunction(this)">
                                    @endforeach
                                </div>
                                <div class="img-container">
                                    <img id="imageBox" src="{{ asset('front/assets/images/products/' . $images[0]) }}"
                                        alt="product image">
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                    <div class="product-container">
                        <h2 class="mt-3 aos-init aos-animate" data-aos="fade-left" data-aos-duration="2000">
                            {{ $product->name }}
                        </h2>
                        <div class="price-con d-flex align-items-center gap-3 mt-3 mb-3 aos-init aos-animate"
                            data-aos="fade-left" data-aos-duration="2000">
                            {!! $product->sub_heading !!}
                        </div>

                        <p class="mb-3 aos-init aos-animate" data-aos="fade-left" data-aos-duration="2000">
                            {!! $product->description !!}
                        </p>

                        {{-- Documents --}}
                        @php $documents = $product->documents; @endphp
                        @if (!empty($documents))
                            <div class="two-btn">
                                @foreach ($documents as $doc)
                                    <a href="{{ asset('front/assets/documents/' . $doc) }}" target="_blank"
                                        class="btn-padding btn-blue-outline">
                                        Download PDF {{ $loop->iteration }}
                                    </a>
                                @endforeach
                            </div>
                        @endif

                        {{-- <h2 class="mt-3 aos-init aos-animate" data-aos="fade-left" data-aos-duration="2000">AmnioAmp</h2>
                        <div class="price-con d-flex align-items-center gap-3 mt-3 mb-3 aos-init aos-animate"
                            data-aos="fade-left" data-aos-duration="2000">
                            <p>ASP: $2,863.00</p>
                            <!--<del>$00</del>-->
                            <span><strong>(National)</strong> – Can be used up to <strong> 386 cm2 </strong></span>
                        </div>
                        <p class="mb-3 aos-init aos-animate" data-aos="fade-left" data-aos-duration="2000">A thick,
                            dual-layer membrane great for deeper wounds and exposed anatomy with superior handling.</p>
                        <div class="two-btn" data-aos="fade-left" data-aos-duration="2000">
                            <!--<button class="btn-padding btn-blue-outline">Add To Cart</button>-->
                            <a href="assets/images/IFU AmnioAMP MP.pdf" target="_blank"
                                class="btn-padding btn-blue-outline">Download Pdf</a>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('custom_js')
@endpush
