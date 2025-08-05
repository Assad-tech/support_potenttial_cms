@extends('frontend.layouts.master')
@section('title', 'Blogs')
@push('custom_css')
@endpush
{{-- @php
    $slogan = getSiteContent('slogan');
@endphp --}}
@section('content')
    <!-- BANNER START -->
    <section class="banner-pad">
        <div class="container">
            <div class="row banner-row">
                <div class="col-md-8" data-aos="fade-right" data-aos-duration="1000">
                    <h1 class="inner-h">{{$category->name ?? 'Blogs'}}</h1>
                </div>
                <div class="col-md-4" data-aos="fade-left" data-aos-duration="1000">
                    <!--<p>-->
                    <!--    Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been-->
                    <!--    the industry's standard dummy text ever since the 1500s.-->
                    <!--</p>-->

                </div>
            </div>
        </div>
    </section>
    <!-- BANNER END -->
    {{-- @dd($blogs) --}}
    <!-- BLOG SECTION START -->
    <section class="sec-blog">
        <div class="container">
            <div class="row">
                @foreach ($blogs as $blog)
                    <div class="col-lg-4 col-md-6 col-sm-12 col-12 mb-4">
                        <div class="blog-section">
                            <img src="{{ asset('front/assets/images/blogs/' . $blog->image ?? 'front/assets/images/default.jpg') }}">
                            <h3>{!!$blog->title!!}</h3>
                            <p>{{$blog->summary?? ''}}</p>
                            <a href="{{ route('blog-details', ['slug' => $blog->slug ?? '']) }}">Read More</a>
                        </div>
                    </div>
                @endforeach
{{--                 
                <div class="col-lg-4 col-md-6 col-sm-12 col-12 mb-4">
                    <div class="blog-section">
                        <img src="assets/images/blog-1.png">
                        <h3>Survive & Thrive Series Part 3 – Who Has a Seat at Your NDIS Strategic Table? </h3>
                        <p>Grab a coffee and set aside 9 minutes reading time to ask yourself honestly: “Does my
                            organisation have the right expertise and experience to revitalise over the next 12 months,
                            whilst we continue to respond to what is needed right now?” This article explores how to
                            identify the key players in your</p>
                        <a href="">Read More</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12 col-12 mb-4">
                    <div class="blog-section">
                        <img src="assets/images/blog-2.png">
                        <h3>Survive & Thrive Series Part 2 – Planning for NDIS 2.0 success will be dependent on your
                            approach to change </h3>
                        <p>Leaders don’t always have time but 9 minutes here could shape the way you lead through change.
                            The second half of 2025 will see a possible change in government, a long-awaited response to the
                            NDIS Review and the publication of several Australian National Audit Office audits. Providers
                            need to evaluate whether they</p>
                        <a href="">Read More</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12 col-12 mb-4">
                    <div class="blog-section">
                        <img src="assets/images/blog-3.jpg">
                        <h3>Survive & Thrive Series Part 1 – Your NDIS Growth & Sustainability Guide </h3>
                        <p>Planning for NDIS 2.0 – Stop needing to prioritise the bushfires, use the upcoming caretaker
                            period to proactively backburn. “Failing to plan, is planning to fail”. If you thought NDIS 2024
                            was a wild ride, strap yourself in for NDIS 2025. With a caretaker period looming: NOW is the
                            calm before the storm. NOW is</p>
                        <a href="">Read More</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12 col-12 mb-4">
                    <div class="blog-section">
                        <img src="assets/images/blog-4.jpg">
                        <h3>How international day of people with disability can launch a lasting inclusion movement </h3>
                        <p>Tuesday 3 December 2024 is International Day of People with Disability. Many orgs will likely put
                            a social media post up or maybe share some cupcakes. But what does it really mean and why is now
                            the time to build your movement? This may be controversial, but I feel it needs to be said.
                            People</p>
                        <a href="">Read More</a>
                    </div>
                </div>


                <div class="col-lg-4 col-md-6 col-sm-12 col-12 mb-4">
                    <div class="blog-section">
                        <img src="assets/images/blog-6.jpg">
                        <h3>NDIS changes, using change management techniques gives confidence</h3>
                        <p>I have been a little quiet on the blog front lately. This wasn’t a deliberate decision, but now
                            looking back, I think I needed time to reflect on all the noise to be able to really consider
                            the changes. I think it’s where I got a bit lost and frankly overwhelmed. And I think the</p>
                        <a href="">Read More</a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12 col-12 mb-4">
                    <div class="blog-section">
                        <img src="assets/images/blog-5.jpg">
                        <h3>NDIS service providers facing court – Part 2 </h3>
                        <p>In the light of the recent price guide and the rhetoric that quality will suffer, we are going to
                            continue our analysis of the current litigation against NDIS Service Providers (part 1 available
                            here) We have to remain vigilant on the quality and safeguarding mechanisms we are implementing.
                            We must think about how we can</p>
                        <a href="">Read More</a>
                    </div>
                </div> --}}
            </div>
        </div>
    </section>
    <!-- BLOG SECTION END -->

@endsection

@push('custom_js')
@endpush
