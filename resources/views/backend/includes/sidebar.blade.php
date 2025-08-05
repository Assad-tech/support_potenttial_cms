{{-- Sidebar --}}

<aside class="app-aside app-aside-expand-md app-aside-light">
    <!-- .aside-content -->
    <div class="aside-content">
        <!-- .aside-header -->
        <header class="aside-header d-block d-md-none">
            <!-- .btn-account -->
            <button class="btn-account" type="button" data-toggle="collapse" data-target="#dropdown-aside"><span
                    class="user-avatar user-avatar-lg"><img src="{{ asset('front') }}/assets/images/avatars/profile.jpg"
                        alt=""></span> <span class="account-icon"><span
                        class="fa fa-caret-down fa-lg"></span></span>
                <span class="account-summary"><span class="account-name">Super Admin</span> <span
                        class="account-description">Marketing
                        Manager</span></span></button> <!-- /.btn-account -->
            <!-- .dropdown-aside -->
            <div id="dropdown-aside" class="dropdown-aside collapse">
                <!-- dropdown-items -->
                <div class="pb-3">
                    <a class="dropdown-item" href="user-profile.html"><span class="dropdown-icon oi oi-person"></span>
                        Profile</a> <a class="dropdown-item" href="auth-signin-v1.html"><span
                            class="dropdown-icon oi oi-account-logout"></span>
                        Logout</a>
                    <div class="dropdown-divider"></div><a class="dropdown-item" href="#">Help Center</a> <a
                        class="dropdown-item" href="#">Ask Forum</a> <a class="dropdown-item"
                        href="#">Keyboard
                        Shortcuts</a>
                </div><!-- /dropdown-items -->
            </div><!-- /.dropdown-aside -->
        </header><!-- /.aside-header -->


        <!-- .aside-menu -->
        <div class="aside-menu overflow-hidden">
            <!-- .stacked-menu -->
            <nav id="stacked-menu" class="stacked-menu">
                <!-- .menu -->
                <ul class="menu">
                    <!-- .menu-item -->
                    <li class="menu-item {{ Route::is('admin.dashboard') ? 'has-active' : '' }}">
                        <a href="{{ route('admin.dashboard') }}" class="menu-link">
                            <span class="menu-icon fas fa-home"></span>
                            <span class="menu-text">Dashboard</span>
                        </a>
                    </li><!-- /.menu-item -->
                    <li class="menu-item {{ Route::is('admin.site-content') ? 'has-active' : '' }}">
                        <a href="{{ route('admin.site-content') }}" class="menu-link">
                            <span class="menu-icon far fa-file"></span>
                            <span class="menu-text">Site Content</span>
                        </a>
                    </li>
                    <!-- .menu-item -->
                    <li class="menu-item {{ Route::is('admin.landing-page') ? 'has-active' : '' }}">
                        <a href="{{ route('admin.landing-page') }}" class="menu-link">
                            <span class="menu-icon far fa-file"></span>
                            <span class="menu-text">Landing Page</span>
                        </a>
                    </li>
                    <!-- .menu-item -->
                    <!-- Home -->
                    <li
                        class="menu-item has-child {{ Route::is('admin.home', 'admin.manage.testimonials', 'admin.add.testimonial', 'admin.time-to-call', 'admin.human-error') ? 'has-active' : '' }}">
                        <a href="#" class="menu-link">
                            <span class="menu-icon oi oi-list-rich"></span>
                            <span class="menu-text">Home</span>
                        </a>

                        <!-- child menu -->
                        <ul class="menu">

                            <li class="menu-item {{ Route::is('admin.home') ? 'has-active' : '' }}">
                                <a href="{{ route('admin.home') }}" class="menu-link" tabindex="-1">
                                    Home
                                </a>
                            </li>

                            <li class="menu-item {{ Route::is('admin.time-to-call') ? 'has-active' : '' }}">
                                <a href="{{ route('admin.time-to-call') }}" class="menu-link" tabindex="-1">Time to
                                    Call</a>
                            </li>
                            <li class="menu-item {{ Route::is('admin.human-error') ? 'has-active' : '' }}">
                                <a href="{{ route('admin.human-error') }}" class="menu-link" tabindex="-1">Human
                                    Error</a>
                            </li>
                            <li
                                class="menu-item {{ Route::is('admin.manage.testimonials', 'admin.add.testimonial') ? 'has-active' : '' }}">
                                <a href="{{ route('admin.manage.testimonials') }}" class="menu-link"
                                    tabindex="-1">Testimonials</a>
                            </li>
                        </ul>
                        <!-- /child menu -->
                    </li>

                    {{-- About Us --}}
                    <li
                        class="menu-item has-child {{ Route::is('admin.manage.about-us', 'admin.manage.meet-our-team', 'admin.meet-our-team.add', 'admin.manage.who-we-are', 'admin.manage.pain-points', 'admin.pain-points.add', 'admin.manage.why-we-are') ? 'has-active' : '' }}">
                        <a href="#" class="menu-link">
                            <span class="menu-icon oi oi-list-rich"></span>
                            <span class="menu-text">About Us</span>
                        </a>

                        <!-- child menu -->
                        <ul class="menu">

                            <li class="menu-item {{ Route::is('admin.manage.about-us') ? 'has-active' : '' }}">
                                <a href="{{ route('admin.manage.about-us') }}" class="menu-link" tabindex="-1">About
                                    us</a>
                            </li>

                            <li
                                class="menu-item {{ Route::is('admin.manage.meet-our-team', 'admin.meet-our-team.add') ? 'has-active' : '' }}">
                                <a href="{{ route('admin.manage.meet-our-team') }}" class="menu-link"
                                    tabindex="-1">Meet our team</a>
                            </li>

                            <li class="menu-item {{ Route::is('admin.manage.who-we-are') ? 'has-active' : '' }}">
                                <a href="{{ route('admin.manage.who-we-are') }}" class="menu-link" tabindex="-1">Who
                                    are we</a>
                            </li>

                            <li
                                class="menu-item {{ Route::is('admin.manage.pain-points', 'admin.pain-points.add') ? 'has-active' : '' }}">
                                <a href="{{ route('admin.manage.pain-points') }}" class="menu-link" tabindex="-1">Pain
                                    Points</a>
                            </li>
                            <li class="menu-item {{ Route::is('admin.manage.why-we-are') ? 'has-active' : '' }}">
                                <a href="{{ route('admin.manage.why-we-are') }}" class="menu-link" tabindex="-1">Why
                                    are we</a>
                            </li>
                        </ul>
                        <!-- /child menu -->
                    </li>

                    <li class="menu-item {{ Route::is('admin.manage.contact-us') ? 'has-active' : '' }}">
                        <a href="{{ route('admin.manage.contact-us') }}" class="menu-link">
                            <span class="menu-icon far fa-file"></span>
                            <span class="menu-text">Contact Us</span>
                        </a>
                    </li>

                    <!-- Blogs-->
                    <li
                        class="menu-item has-child {{ Route::is('admin.manage.blog-categories', 'admin.manage.blogs') ? 'has-active' : '' }}">
                        <a href="#" class="menu-link">
                            <span class="menu-icon oi oi-list-rich"></span>
                            <span class="menu-text">Blogs</span>
                        </a>

                        <!-- child menu -->
                        <ul class="menu">

                            <li class="menu-item {{ Route::is('admin.manage.blog-categories') ? 'has-active' : '' }}">
                                <a href="{{ route('admin.manage.blog-categories') }}" class="menu-link"
                                    tabindex="-1">Blog
                                    Categories</a>
                            </li>

                            <li class="menu-item {{ Route::is('admin.manage.blogs') ? 'has-active' : '' }}">
                                <a href="{{ route('admin.manage.blogs') }}" class="menu-link" tabindex="-1">
                                    Blogs
                                </a>
                            </li>
                        </ul>
                        <!-- /child menu -->
                    </li>

                    <!-- Media-->
                    <li
                        class="menu-item has-child {{ Route::is('admin.manage.media', 'admin.manage.media-videos','admin.add.media','admin.manage.media-faqs','admin.add.media-faq') ? 'has-active' : '' }}">
                        <a href="#" class="menu-link">
                            <span class="menu-icon oi oi-list-rich"></span>
                            <span class="menu-text">Media</span>
                        </a>

                        <!-- child menu -->
                        <ul class="menu">

                            <li class="menu-item {{ Route::is('admin.manage.media') ? 'has-active' : '' }}">
                                <a href="{{ route('admin.manage.media') }}" class="menu-link"
                                    tabindex="-1">Content</a>
                            </li>

                            <li class="menu-item {{ Route::is('admin.manage.media-videos','admin.add.media') ? 'has-active' : '' }}">
                                <a href="{{ route('admin.manage.media-videos') }}" class="menu-link"
                                    tabindex="-1">Videos</a>
                            </li>

                            <li class="menu-item {{ Route::is('admin.manage.media-faqs','admin.add.media-faq') ? 'has-active' : '' }}">
                                <a href="{{ route('admin.manage.media-faqs') }}" class="menu-link" tabindex="-1">
                                    FAQs
                                </a>
                            </li>
                        </ul>
                        <!-- /child menu -->
                    </li>


                    <li class="menu-item {{ Route::is('admin.manage.services') ? 'has-active' : '' }}">
                        <a href="{{ route('admin.manage.services') }}" class="menu-link">
                            <span class="menu-icon far fa-file"></span>
                            <span class="menu-text">Services</span>
                        </a>
                    </li>

                    <li class="menu-item {{ Route::is('admin.manage.knowledge-hub','admin.add.knowledge-hub') ? 'has-active' : '' }}">
                        <a href="{{ route('admin.manage.knowledge-hub') }}" class="menu-link">
                            <span class="menu-icon far fa-file"></span>
                            <span class="menu-text">Knowledge Hub</span>
                        </a>
                    </li>

                    <li class="menu-item {{ Route::is('admin.terms-conditions') ? 'has-active' : '' }}">
                        <a href="{{ route('admin.terms-conditions') }}" class="menu-link">
                            <span class="menu-icon far fa-file"></span>
                            <span class="menu-text">Terms & Conditions</span>
                        </a>
                    </li>

                    <li class="menu-item {{ Route::is('admin.privacy-policy') ? 'has-active' : '' }}">
                        <a href="{{ route('admin.privacy-policy') }}" class="menu-link">
                            <span class="menu-icon far fa-file"></span>
                            <span class="menu-text">Privacy Policy</span>
                        </a>
                    </li>
                </ul><!-- /.menu -->
            </nav><!-- /.stacked-menu -->
        </div><!-- /.aside-menu -->
    </div><!-- /.aside-content -->
</aside><!-- /.app-aside -->
