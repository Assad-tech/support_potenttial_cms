@extends('frontend.layouts.master')
@section('title', 'Blog details')
@push('custom_css')
@endpush

@section('content')
    {{-- @dd($blog) --}}
    <!-- BLOG SECTION START -->
    <section class="blog-detail-main">
        <div class="container">
            <div class="row align-items-start">
                <div class="col-lg-8 col-md-7 col-sm-12 col-12">
                    <div class="blog-content">
                        <img src="{{ asset('front/assets/images/blogs/' . $blog->image ?? 'front/assets/images/default.jpg') }}"
                            alt="" class="blog-img">
                        <h3>{!! $blog->title ?? '' !!}</h3>
                        <p>{!! $blog->body ?? '' !!}</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-5 col-sm-12 col-12 blog-stick">
                    <div class="related-blogs-main">
                        <h2 class="related-heading">Related Posts</h2>
                        @foreach ($relatedBlogs as $data)
                            <a href="{{ route('blog-details', ['slug' => $data->slug ?? '']) }}" class="related-blog-box">
                                <img src="{{ asset('front/assets/images/blogs/' . $data->image ?? 'front/assets/images/default.jpg') }}"
                                    alt="">
                                <h5 class="category-name">Blog</h5>
                                <h4 class="blog-tittle">{{ $data->title }}</h4>
                            </a>
                        @endforeach
                        {{-- <a href="#" class="related-blog-box">
                            <img src="assets/images/blog1.png" alt="">
                            <span class="category-name">Blog</span>
                            <span class="blog-tittle">Survive & Thrive Series Part 6 – Money Matters</span>
                        </a>
                        <a href="#" class="related-blog-box">
                            <img src="assets/images/blog2.png" alt="">
                            <span class="category-name">Blog</span>
                            <span class="blog-tittle">Survive & Thrive Series Part 5 – The Microscope not the Mantra</span>
                        </a>
                        <a href="#" class="related-blog-box">
                            <img src="assets/images/blog3.png" alt="">
                            <span class="category-name">Blog</span>
                            <span class="blog-tittle">Survive & Thrive Series Part 4 – The Mirror not the Microscope</span>
                        </a> --}}
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- BLOG SECTION END -->

@endsection

@push('custom_js')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const removeStyles = () => {
                document.querySelectorAll('[style]').forEach(el => el.removeAttribute('style'));
            };

            removeStyles(); // initial clean

            const observer = new MutationObserver(() => {
                removeStyles(); // clean again whenever DOM changes
            });

            observer.observe(document.body, {
                attributes: true,
                childList: true,
                subtree: true,
                attributeFilter: ['style']
            });
        });
    </script>

    <script>
        // This JS will remove all <span> elements but keep their content
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll("span").forEach(function(span) {
                const parent = span.parentNode;
                while (span.firstChild) {
                    parent.insertBefore(span.firstChild, span);
                }
                parent.removeChild(span);
            });
        });
    </script>
    <script id="mcjs">
        ! function(c, h, i, m, p) {
            m = c.createElement(h), p = c.getElem
            entsByTagName(h)[0], m.async = 1, m.src = i, p.parentNode.insertBefor
            e(m, p)
        }(document, "script",
            "https://chimpstatic.com/mcjs-connected/js/users/f186583a300aae9ee11f780a5/13e7ba49783c75f4857d5ca9a.js");
    </script>
@endpush
