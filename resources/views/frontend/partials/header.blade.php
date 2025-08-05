@php
    $logo = getSiteContent('logo');
    // $phone = getSiteContent('phone');
    // $phoneDash = str_replace(['(', ')', ' '], '', $phone->content);
    // $phoneClean = str_replace(['(', ')', '-', ' '], '', $phone->content);
    // $web = getSiteContent('website');
    // dd($logo);
@endphp

<!-- HEADER START -->
<header class="sticky-top" id="myHeader">
    <div class="container menu-sec">
        <nav class="navbar navbar-expand-xl navbar-light">
            <div class="container-fluid">
                {{-- <a class="navbar-brand logo" href="{{ 'https://checkyourproject.info/angela-harvey/website/custom/home.php' }}"> --}}
                <a class="navbar-brand logo" href="{{ route('home') }}">
                    <img class="w-50"
                        src="{{ asset('front/assets/images/' . $logo->content ?? 'front/assets/images/logo.png') }}"
                        alt="" />
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation"><span
                        class="navbar-toggler-icon"></span></button>

                <!-- Collapse Starts -->
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <div class="row menu-row w-100">
                        <div class="col-lg-10 col-md-12 col-12 menu-col">
                            <ul class="navbar-nav">
                                {{-- <li class="nav-item">
                                    <a class="nav-link {{ Route::currentRouteName() == 'landing-page' ? 'active' : '' }}"
                                        href="{{ route('landing-page') }}">Landing Page</a>
                                </li> --}}
                                <li class="nav-item">
                                    <a class="nav-link {{ Route::currentRouteName() == 'home' ? 'active' : '' }}"
                                        href="{{ route('home') }}">Home</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ Route::currentRouteName() == 'about-us' ? 'active' : '' }}"
                                        href="{{ route('about-us') }}">About Us</a>
                                </li>

                                @php
                                    $isServicesRoute = request()->is('service-details/*');
                                    $isBlogCategoryRoute = request()->is('blog-category-wise/*');
                                    $isKnowledgeRoute = request()->is('knowledge-hub/*');
                                @endphp

                                <!-- Knowledge Hub -->
                                <li class="nav-item dropdown {{ $isKnowledgeRoute ? 'active' : '' }}">
                                    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">NDIS Knowledge Hub</a>
                                    <ul class="dropdown-menu">
                                        @foreach (getKnowledgeHub() as $item)
                                            @if ($item->slug === 'happy-and-engaged-staff-happy-and-engaged-clients')
                                                @continue
                                            @endif

                                            <li>
                                                <a class="nav-link {{ request()->is('knowledge-hub/' . $item->slug) ? 'active' : '' }}"
                                                    href="{{ url('knowledge-hub/' . $item->slug) }}">
                                                    {{ $item->heading }}
                                                </a>
                                            </li>

                                            @if ($loop->iteration == 3 && $item->slug !== 'happy-and-engaged-staff-happy-and-engaged-clients')
                                                <li>
                                                    <a class="nav-link" href="https://www.talentlms.com/">
                                                        Happy and engaged staff = happy and engaged clients
                                                    </a>
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </li>

                                <!-- Services -->
                                <li class="nav-item dropdown {{ $isServicesRoute ? 'active' : '' }}">
                                    <a class="nav-link dropdown-toggle" href="{{ url('/services') }}"
                                        data-bs-toggle="dropdown">
                                        Our Services
                                    </a>
                                    <ul class="dropdown-menu">
                                        @foreach (getTopServices() as $service)
                                            <li>
                                                <a class="nav-link {{ request()->is('service-details/' . $service->slug) ? 'active' : '' }}"
                                                    href="{{ url('service-details/' . $service->slug) }}">
                                                    {{ $service->heading }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>
                                <!-- Blogs Categories -->
                                <li class="nav-item dropdown {{ $isBlogCategoryRoute ? 'active' : '' }}">
                                    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Blogs and Media</a>
                                    <ul class="dropdown-menu">
                                        @foreach (getBlogCategories() as $category)
                                            <li>
                                                <a class="nav-link {{ request()->is('blog-category-wise/' . $category->slug) ? 'active' : '' }}"
                                                    href="{{ url('blog-category-wise/' . $category->slug) }}">
                                                    {{ $category->name }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>

                            </ul>
                        </div>
                        <div class="col-lg-2 col-md-12 col-12 menu-btn text-md-end mt-3 mt-md-0">
                            <a class="btn blue-btn" href="{{ route('contact') }}">Contact Us</a>
                        </div>
                    </div>
                </div>
                <!-- Collapse Ends -->
            </div>
        </nav>
    </div>
</header>
<!-- HEADER END -->
