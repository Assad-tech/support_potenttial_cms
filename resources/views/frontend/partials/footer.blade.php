@php
    $footer_logo = getSiteContent('footer_logo');
    $copyright = getSiteContent('copyright');
    $footer_content = getSiteContent('description');
    $linkedin = getSiteContent('linkedin');
@endphp

<!-- FOOTER START -->
<section class="footer-section">
    <footer>
        <div class="footer-sec">
            <div class="container mb-2 mt-5">
                <hr />
                <div class="row mt-4">
                    <div class="col-lg-4">
                        <div class="footerlogo">
                            <img src="{{ asset('front/assets/images/' . $footer_logo->content ?? 'assets/images/footer-logo.png') }}"
                                alt="" />
                        </div>
                        <div class="footer-content">
                            {!! $footer_content->content ??
                                ' <p>
                                                            In keeping with the spirit of reconciliation, we acknowledge the traditional owners of the land. We wish to pay respect to their elders past, present, and emerging and acknowledge the important role Aboriginal and Torres Strait Islander people continue to play within the community.</p>' !!}
                        </div>
                    </div>
                    <div class="col-lg-8 footer-top-right-col">
                        <div class="row">
                            <div class="col-md-3">
                                <p class="footer-sub-h">Useful Links</p>
                                <ul>
                                    {{-- <li><a href="{{ route('landing-page') }}">Landing Page</a></li> --}}
                                    <li><a href="{{ route('home') }}">Home</a></li>
                                    <li><a href="{{ route('about-us') }}">About Us</a></li>
                                    <li><a href="{{ route('services') }}">Services</a></li>
                                    <li><a href="{{ route('blogs') }}">Blog</a></li>
                                    <li><a href="{{ route('media') }}">Media</a></li>
                                    <li><a href="{{ route('contact') }}">Contact</a></li>
                                    <li><a href="{{ route('calendly') }}">Calendly</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-5">
                                <p class="footer-sub-h">Our Services</p>
                                <ul>
                                    @foreach (getTopServices() as $service)
                                        <li>
                                            <a href="{{url('service-details/'.$service->slug)}}">
                                            {{ $service->heading }}
                                            </a>
                                        </li>
                                    @endforeach
                                    {{-- <li>
                                        <a href="incident-investigation-disaster-prevention.php">Incident Investigation
                                            & Disaster prevention</a>
                                    </li>
                                    <li>
                                        <a href="NDIS-quality-benchmark-and-roundtable.php">NDIS Quality Benchmark and
                                            Roundtable</a>
                                    </li>
                                    <li>
                                        <a href="risk-mitigation-expert.php">Risk mitigation expert</a>
                                    </li>
                                    <li>
                                        <a href="training-that-people-want-to-do.php">Training that people want to
                                            do</a>
                                    </li>
                                    <li>
                                        <a href="the-boring-but-necessary-compliance.php">The boring but necessary
                                            compliance</a>
                                    </li>
                                    <li>
                                        <a href="learning-to-become.php">Learning to Become</a>
                                    </li> --}}
                                </ul>
                            </div>
                            <div class="col-md-4">
                                <p class="footer-sub-h">Hours of Operation</p>
                                <ul>
                                    <li>
                                        <p>Sunday - Closed</p>
                                    </li>
                                    <li>
                                        <p>Monday 8am–5pm</p>
                                    </li>
                                    <li>
                                        <p>Tuesday 8am–5pm</p>
                                    </li>
                                    <li>
                                        <p>Wednesday 8am–5pm</p>
                                    </li>
                                    <li>
                                        <p>Thursday 8am–5pm</p>
                                    </li>
                                    <li>
                                        <p>Friday 8am–5pm</p>
                                    </li>
                                    <li>
                                        <p>Saturday - Closed</p>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="footer-hr" />

                <div class="footer-bottom row align-items-center">
                    <div class="col-lg-4">
                        <div class="footer-bottom-1">
                            <a href="{{ route('privacy-policy') }}">Privacy Policy</a>
                            <a href="{{ route('terms-and-conditions') }}">Terms of Service</a>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="footer-bottom-2">
                            <p class="text-center">&copy; {{ $copyright->content ?? 'Supporting Potential' }}
                                {{ date('Y') }}</p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="footer-bottom-3 d-flex">
                            <a href="{{ $linkedin->content ?? '#' }}"><i class="fa-brands fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</section>
<!-- FOOTER END -->
