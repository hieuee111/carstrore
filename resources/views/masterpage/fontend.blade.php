<!DOCTYPE html>
<html lang="en">

<head>
    <base href="/">
    <title>@yield('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
        integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

    <link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,500,600,700,800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="css/open-iconic-bootstrap.min.css">
    <link rel="stylesheet" href="css/animate.css">

    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" href="css/magnific-popup.css">

    <link rel="stylesheet" href="css/aos.css">

    <link rel="stylesheet" href="css/ionicons.min.css">

    <link rel="stylesheet" href="css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="css/jquery.timepicker.css">


    <link rel="stylesheet" href="css/flaticon.css">
    <link rel="stylesheet" href="css/icomoon.css">
    <link rel="stylesheet" href="css/style.css">
    @yield('addCSS')
    <style>
        .ftco-degree-bg {
            position: relative;
        }

        .ftco-degree-bg::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -50px;
            /* Điều chỉnh nếu cần */
            overflow: visible;
            width: 100%;
            /* Phủ toàn bộ chiều rộng */
            height: 120px;
            /* Chiều cao của phần phủ, có thể tăng/giảm theo ý muốn */
            z-index: 0;
            -webkit-transform: skewY(-3deg);
            -moz-transform: skewY(-3deg);
            -ms-transform: skewY(-3deg);
            -o-transform: skewY(-3deg);
            transform: skewY(-3deg);
            /* background-color: #f8f9fa; */
            background-color: #fff;
            /* Màu nền */
            /* transform: none; */
            /* Bỏ hiệu ứng nghiêng */
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home.index') }}">HieuSon<span>AUTO</span></a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav"
                aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="oi oi-menu"></span> Mục lục
            </button>

            <div class="collapse navbar-collapse" id="ftco-nav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item active"><a href="{{ route('home.index') }}" class="nav-link">Trang chủ</a></li>
                    <li class="nav-item"><a href="{{ route('about') }}" class="nav-link">Giới thiệu</a></li>
                    <li class="nav-item"><a href="{{ route('services') }}" class="nav-link">Dịch vụ</a></li>
                    {{-- <li class="nav-item"><a href="{{ route('pricing') }}" class="nav-link">Giá cả</a></li> --}}
                    <li class="nav-item"><a href="{{ route('car.index') }}" class="nav-link">Ô tô</a></li>
                    <li class="nav-item"><a href="{{ route('blog') }}" class="nav-link">Blog</a></li>
                    <li class="nav-item"><a href="{{ route('contact') }}" class="nav-link">Liên hệ</a></li>
                    @if (auth('account')->check())
                        <div style="padding-top: 13px" class="dropdown open">
                            <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" id="triggerId"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                {{ auth('account')->user()->name }}
                            </button>
                            {{-- @foreach ($cuss as $c) --}}
                            <div class="dropdown-menu" aria-labelledby="triggerId">
                                <a class="dropdown-item" href="{{ route('profile.index') }}">Thông tin của
                                    tôi</a>
                                {{-- <a class="dropdown-item disabled" href="#">Disabled action</a>
                            <h6 class="dropdown-header">Section header</h6>
                            <a class="dropdown-item" href="#">Action</a> --}}
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="{{ route('order.history') }}">Lịch sử đơn hàng</a>
                                <a class="dropdown-item" href="{{ route('account.change_password') }}">Đổi mật khẩu</a>
                                <a class="dropdown-item" href="{{ route('account.logout') }}">Đăng xuất</a>
                            </div>
                            {{-- @endforeach --}}
                        </div>
                    @else
                        <li class="nav-item"><a href="{{ route('account.login') }}" class="nav-link">Đăng nhập</a></li>
                        <li class="nav-item"><a href="{{ route('account.signup') }}" class="nav-link">Đăng ký</a></li>
                    @endif
                    <li class="nav-item position-relative">
                        <a href="{{ route('cart.index') }}" class="nav-link">
                            <img style="width: 33px" src="images/shopping_cart_24dp_01D28E.png" alt="Giỏ hàng">
                            <span id="cart-count" class="badge badge-danger position-absolute"
                                style="top: 55; right: 70; transform: translate(-90%, -40%);">
                                {{ $carts->count() }}
                            </span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

    </nav>
    {{-- <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
        <div class="container-fluid mt-5">
            
        </div>
    </nav> --}}
    <!-- END nav -->
    @yield('body')
    <footer class="ftco-footer ftco-bg-dark ftco-section">
        <div class="container">
            <div class="row mb-5">
                <div class="col-md">
                    <div class="ftco-footer-widget mb-4">
                        <h2 class="ftco-heading-2"><a href="#" class="logo">HieuSon<span>AUTO</span></a></h2>
                        <p>Đưa bạn đến gần hơn với ước mơ sở hữu những dòng xe sang trọng và đẳng cấp.</p>
                        <ul class="ftco-footer-social list-unstyled float-md-left float-lft mt-5">
                            <li class="ftco-animate"><a href="#"><span class="icon-twitter"></span></a></li>
                            <li class="ftco-animate"><a href="#"><span class="icon-facebook"></span></a></li>
                            <li class="ftco-animate"><a href="#"><span class="icon-instagram"></span></a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md">
                    <div class="ftco-footer-widget mb-4 ml-md-5">
                        <h2 class="ftco-heading-2">Thông tin</h2>
                        <ul class="list-unstyled">
                            <li><a href="#" class="py-2 d-block">Về chúng tôi</a></li>
                            <li><a href="#" class="py-2 d-block">Mẫu xe</a></li>
                            <li><a href="#" class="py-2 d-block">Điều khoản và điều kiện</a></li>
                            <li><a href="#" class="py-2 d-block">Đảm bảo tốt nhất</a></li>
                            <li><a href="#" class="py-2 d-block">Thuế &amp; Chính sách</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md">
                    <div class="ftco-footer-widget mb-4">
                        <h2 class="ftco-heading-2">Hỗ trợ</h2>
                        <ul class="list-unstyled">
                            <li><a href="#" class="py-2 d-block">FAQ</a></li>
                            <li><a href="#" class="py-2 d-block">Dịch vụ thanh toán</a></li>
                            <li><a href="#" class="py-2 d-block">Hoạt động của xe</a></li>
                            <li><a href="#" class="py-2 d-block">Liên hệ của chúng tôi</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md">
                    <div class="ftco-footer-widget mb-4">
                        <h2 class="ftco-heading-2">Bạn có câu hỏi gì ?</h2>
                        <div class="block-23 mb-3">
                            <ul>
                                <li><span class="icon icon-map-marker"></span><span class="text">Đội 5- Vĩnh Trung- Đại Áng- Thanh Trì- Hà Nội</span></li>
                                <li><a href="#"><span class="icon icon-phone"></span><span class="text">0397565805</span></a></li>
                                <li><a href="#"><span class="icon icon-envelope"></span><span
                                            class="text">  hieusonautomatic@gmail.com</span></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 text-center">

                    <p><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                        Copyright &copy;
                        <script>
                            document.write(new Date().getFullYear());
                        </script> All rights reserved | This template is made with <i
                            class="icon-heart color-danger" aria-hidden="true"></i> by <a href="https://colorlib.com"
                            target="_blank">Colorlib</a>
                        <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                    </p>
                </div>
            </div>
        </div>
    </footer>



    <!-- loader -->
    <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px">
            <circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4"
                stroke="#eeeeee" />
            <circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4"
                stroke-miterlimit="10" stroke="#F96D00" />
        </svg></div>

    <script src="js/jquery.min.js"></script>
    <script src="js/jquery-migrate-3.0.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.easing.1.3.js"></script>
    <script src="js/jquery.waypoints.min.js"></script>
    <script src="js/jquery.stellar.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/jquery.magnific-popup.min.js"></script>
    <script src="js/aos.js"></script>
    <script src="js/jquery.animateNumber.min.js"></script>
    <script src="js/bootstrap-datepicker.js"></script>
    <script src="js/jquery.timepicker.min.js"></script>
    <script src="js/scrollax.min.js"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
    <script src="js/google-map.js"></script>
    <script src="js/main.js"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"
        integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous">
    </script>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"
        integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous">
    </script>

    <script>
        $(document).ready(function() {
            // Kích hoạt dropdown bằng jQuery
            $('.dropdown-toggle').dropdown();
        });
    </script>
    @yield('script')
</body>

</html>
