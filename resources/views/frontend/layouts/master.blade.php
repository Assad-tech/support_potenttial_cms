<!doctype html>
<html>

<head>
    <title>Supporting Potential - @yield('title', 'Page Name')</title>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0,user-scalable=no">

    <link rel="icon" type="image/x-icon" href="{{ asset('front/assets/images/fav.png') }}" />
    <link rel="stylesheet" href="{{ asset('front/assets/bootstrap/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('front/assets/bootstrap/bootstrap.css') }}" />
    <link rel="stylesheet" href="{{ asset('front/assets/style/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('front/assets/style/responsive.css') }}" />
    <link rel="stylesheet" href="{{ asset('front/assets/fontawesome/css/all.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('front/assets/OwlCarousel/owl.carousel.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('front/assets/OwlCarousel/owl.theme.default.css') }}" />
    <link rel="stylesheet" href="{{ asset('front/assets/style/jquery.fancybox.min.css') }}" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
        rel="stylesheet" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
    {!! ToastMagic::styles() !!}

    <!-- custom CSS -->
    @stack('custom_css')

</head>


<body>
    <!-- HEADER START -->
    @include('frontend.partials.header')
    <!-- HEADER END -->
    @yield('content')


    <!-- FOOTER START -->
    @include('frontend.partials.footer')
    <!-- FOOTER END -->

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"
        integrity="sha512-bPs7Ae6pVvhOSiIcyUClR7/q2OAsRiovw4vAkX+zJbw3ShAeeqezq50RIIcIURq7Oa20rW2n2q+fyXBNcU9lrw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script src="{{ asset('front/assets/bootstrap/js/bootstrap.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('front/assets/bootstrap/js/dropdown.js') }}"></script>
    <script src="{{ asset('front/assets/OwlCarousel/jquery.min.js') }}"></script>
    <script src="{{ asset('front/assets/OwlCarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('front/assets/js/custom.js') }}"></script>
    <script src="{{ asset('front/assets/js/jquery.lazyload.min.js') }}"></script>
    <script src="{{ asset('front/assets/js/jquery.fancybox.min.js') }}"></script>
    <script src="{{ asset('front/assets/js/script.js') }}"></script>

    <script>
        AOS.init();

        $('.growth-slide .owl-carousel').owlCarousel({
            loop: true,
            margin: 20,
            nav: true,
            responsive: {
                0: {
                    items: 2
                },
                600: {
                    items: 3
                },
                1000: {
                    items: 5
                }
            }
        })
    </script>
    <script>
        window.onscroll = function() {
            scrollFunction();
        };

        function scrollFunction() {
            const header = document.getElementById("myHeader");
            if (document.body.scrollTop > 50 || document.documentElement.scrollTop > 50) {
                // Add 'shrink' class when scrolled down more than 50px
                header.classList.add("stick");
            } else {
                // Remove 'shrink' class when scrolled back to the top
                header.classList.remove("stick");
            }
        }
    </script>
    {!! ToastMagic::scripts() !!}

    @stack('custom_js')

</body>

</html>
