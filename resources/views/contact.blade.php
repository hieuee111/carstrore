@extends('masterpage.fontend')

@section('title', 'Liên hệ')
@section('addCSS')
    <style>
        h3 {
            font-size: 24px;
            /* Kích thước chữ */
            font-weight: 600;
            /* Đậm hơn để tạo sự nhấn mạnh */
            color: #333;
            /* Màu chữ xám đậm, dễ đọc */
            text-transform: uppercase;
            /* Viết hoa toàn bộ chữ */
            text-align: center;
            /* Căn giữa nội dung */
            line-height: 1.5;
            /* Khoảng cách giữa các dòng */
            margin-bottom: 20px;
            /* Khoảng cách dưới thẻ h3 */
            letter-spacing: 1px;
            /* Tăng khoảng cách giữa các chữ */
        }

        h3::before {
            content: '';
            /* Dòng trang trí phía trên */
            display: block;
            width: 50px;
            height: 3px;
            background-color: #ff4500;
            /* Màu đỏ cam, tượng trưng cho năng động */
            margin: 0 auto 10px auto;
            /* Căn giữa và thêm khoảng cách */
        }

        h3::after {
            content: '';
            /* Dòng trang trí phía dưới */
            display: block;
            width: 30px;
            height: 3px;
            background-color: #ff4500;
            margin: 10px auto 0 auto;
        }
    </style>
@endsection
@section('body')
    <section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('images/bg_3.jpg');"
        data-stellar-background-ratio="0.5">
        <div class="overlay"></div>
        <div class="container">
            <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start">
                <div class="col-md-9 ftco-animate pb-5">
                    <p class="breadcrumbs"><span class="mr-2"><a href="index.html">Trang chủ <i
                                    class="ion-ios-arrow-forward"></i></a></span> <span>Liên hệ <i
                                class="ion-ios-arrow-forward"></i></span></p>
                    <h1 class="mb-3 bread">Thông tin liên hệ</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="ftco-section contact-section">
        <div class="container">
            <div class="row d-flex mb-5 contact-info">
                <div class="col-md-4">
                    <div class="row mb-5">
                        <div class="col-md-12">
                            <div class="border w-100 p-4 rounded mb-2 d-flex">
                                <div class="icon mr-3">
                                    <span class="icon-map-o"></span>
                                </div>
                                <p><span>Địa chỉ:</span> Vĩnh Trung - Đại Áng - Thanh Trì - Hà Nội</p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="border w-100 p-4 rounded mb-2 d-flex">
                                <div class="icon mr-3">
                                    <span class="icon-mobile-phone"></span>
                                </div>
                                <p><span>Liên hệ:</span> <a href="tel://1234567920">0397565805</a></p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="border w-100 p-4 rounded mb-2 d-flex">
                                <div class="icon mr-3">
                                    <span class="icon-envelope-o"></span>
                                </div>
                                <p><span>Email:</span> <a href="mailto:info@yoursite.com">hieusonautomatic@gmail.com</a></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-8 block-9 mb-md-5">
                    <h3>Hãy <a href="{{ route('account.login')}}">đăng nhập</a> hoặc <a href="{{ route('account.signup')}}">đăng ký</a> để chúng tôi có thể liên hệ tư vấn cho bạn nhanh nhất hoặc bạn có thể
                        trực tiếp liên hệ với chúng tôi qua những đường dây nóng bên cạnh. Xin cảm ơn!</h3>
                </div>
            </div>
        </div>
    </section>
@endsection
