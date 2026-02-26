@extends('masterpage.fontend')

@section('title', 'Trang chủ')
@section('body')
    {{-- @if (Session::has('yes'))
        <div class="alert alert-success" role="alert">
            <strong>{{ Session::get('yes') }}</strong>
        </div>
    @endif --}}
    <div class="hero-wrap ftco-degree-bg" style="background-image: url('images/bg_1.jpg');"
        data-stellar-background-ratio="0.5">
        <div class="overlay"></div>
        <div class="container">
            <div class="row no-gutters slider-text justify-content-start align-items-center justify-content-center">
                <div class="col-lg-8 ftco-animate">
                    <div class="text w-100 text-center mb-md-5 pb-md-5">
                        <h1 class="mb-4">HieuSonAUTO - Đồng Hành Cùng Bạn Trên Mọi Chặng Đường</h1>
                        <p style="font-size: 18px;">Không chỉ là một chiếc xe, mà còn là sự khởi đầu cho hành trình hoàn hảo.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <section class="ftco-section ftco-no-pt bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-12 heading-section text-center ftco-animate mb-5">
                    <span class="subheading">Lựa chọn của bạn</span>
                    <h2 class="mb-2">Mẫu xe</h2>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="carousel-car owl-carousel">
                        @foreach ($cars as $c)
                            <div class="item">
                                <div class="car-wrap rounded ftco-animate">
                                    <div class="img rounded d-flex align-items-end"
                                        style="background-image: url({{ asset('images/' . $c->image) }});">
                                    </div>
                                    <div class="text">
                                        <h2 class="mb-0"><a href="#">{{ $c->name }}</a></h2>
                                        <div class="d-flex mb-3">
                                            <span class="cat">{{ $c->brand->name }}</span>
                                            <p class="price ml-auto">{{ number_format($c->price) }} VND<span></span></p>
                                        </div>
                                        <a href="@if (auth('account')->check()) {{ route('cart.add', $c->id) }} @else {{ route('account.login') }} @endif"
                                            @if (auth('account')->check()) '' @else onclick="alert('Vui lòng đăng nhập để thêm vào giỏ hàng!')" @endif><img
                                                style="width:33px" title="Thêm sản phẩm"
                                                src="images/shopping_cart_24dp_01D28E.png" alt="Thêm vào giỏ hàng"></a>
                                        <p class="d-flex mb-0 d-block"><a
                                                href="@if (auth('account')->check()) {{ route('cart.add09', $c->id) }} @else {{ route('account.login') }} @endif"
                                                class="btn btn-primary py-2 mr-1">Đặt
                                                hàng</a>
                                            <a href="{{ route('car-detail', $c->id) }}"
                                                class="btn btn-secondary py-2 ml-1">Chi
                                                tiết</a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ftco-section ftco-about">
        <div class="container">
            <div class="row no-gutters">
                <div class="col-md-6 p-md-5 img img-2 d-flex justify-content-center align-items-center"
                    style="background-image: url(images/about.jpg);">
                </div>
                <div class="col-md-6 wrap-about ftco-animate">
                    <div class="heading-section heading-section-white pl-md-5">
                        <span class="subheading">Thông tin về chúng tôi</span>
                        <h2 class="mb-4">Chào mừng đến với HieuSonAUTO</h2>

                        <p>HieuSonAUTO tự hào là một trong những đơn vị hàng đầu trong lĩnh vực cung cấp các dòng xe ô tô chất lượng cao, đáp ứng đa dạng nhu cầu của khách hàng từ xe gia đình, xe doanh nghiệp đến xe sang trọng.</p>
                        <p>HieuSonAUTO không chỉ là nơi cung cấp xe, mà còn là người đồng hành, mang đến giải pháp di chuyển hoàn hảo cho bạn. Chúng tôi tin rằng mỗi chiếc xe không chỉ là phương tiện mà còn là biểu tượng của phong cách và sự thành công.
Hãy cùng HieuSonAUTO chinh phục mọi nẻo đường với sự an tâm và đẳng cấp!</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ftco-section">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-md-7 text-center heading-section ftco-animate">
                    <span class="subheading">Dịch vụ</span>
                    <h2 class="mb-3">Dịch vụ mới nhất của chúng tôi</h2>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <div class="services services-2 w-100 text-center">
                        <div class="icon d-flex align-items-center justify-content-center"><span
                                class="flaticon-wedding-car"></span></div>
                        <div class="text w-100">
                            <h3 class="heading mb-2">Cung Cấp Ô Tô Chính Hãng</h3>
                            <p>HieuSonAUTO tự hào cung cấp các dòng xe mới từ những thương hiệu hàng đầu, đảm bảo chất lượng và chính sách bảo hành chính hãng. Chúng tôi luôn sẵn sàng giúp bạn lựa chọn chiếc xe phù hợp nhất với phong cách và nhu cầu.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="services services-2 w-100 text-center">
                        <div class="icon d-flex align-items-center justify-content-center"><span
                                class="flaticon-transportation"></span></div>
                        <div class="text w-100">
                            <h3 class="heading mb-2">Mua Bán Ô Tô Uy Tín</h3>
                            <p>Mọi chiếc xe đều được kiểm tra kỹ lưỡng và đảm bảo chất lượng tốt nhất, giúp bạn sở hữu xe với giá trị tối ưu.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="services services-2 w-100 text-center">
                        <div class="icon d-flex align-items-center justify-content-center"><span
                                class="flaticon-car"></span></div>
                        <div class="text w-100">
                            <h3 class="heading mb-2">Hỗ Trợ Tài Chính - Trả Góp Linh Hoạt</h3>
                            <p>Dịch vụ hỗ trợ vay mua xe với lãi suất ưu đãi và thủ tục nhanh gọn. HieuSonAUTO giúp bạn dễ dàng sở hữu chiếc xe mơ ước mà không lo ngại về chi phí ban đầu.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="services services-2 w-100 text-center">
                        <div class="icon d-flex align-items-center justify-content-center"><span
                                class="flaticon-transportation"></span></div>
                        <div class="text w-100">
                            <h3 class="heading mb-2">Dịch Vụ Hậu Mãi & Bảo Hành</h3>
                            <p>Không chỉ bán xe, chúng tôi còn cam kết đồng hành cùng bạn sau khi mua xe với dịch vụ hậu mãi tận tâm, bảo hành và bảo dưỡng chất lượng cao.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ftco-section ftco-intro" style="background-image: url(images/bg_3.jpg);">
        <div class="overlay"></div>
        <div class="container">
            <div class="row justify-content-end">
                <div class="col-md-6 heading-section heading-section-white ftco-animate">
                    <h2 class="mb-3">Còn chần chừ gì nữa mà không mau chốt đơn xe bên HieuSonAUTO!!!</h2>
                </div>
            </div>
        </div>
    </section>


    <section class="ftco-section testimony-section bg-light">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-md-7 text-center heading-section ftco-animate">
                    <span class="subheading">Lời chứng thực</span>
                    <h2 class="mb-3">Khách hàng hài lòng</h2>
                </div>
            </div>
            <div class="row ftco-animate">
                <div class="col-md-12">
                    <div class="carousel-testimony owl-carousel ftco-owl">
                        <div class="item">
                            <div class="testimony-wrap rounded text-center py-4 pb-5">
                                <div class="user-img mb-2" style="background-image: url(images/person_2.jpg)">
                                </div>
                                <div class="text pt-4">
                                    <p class="mb-4">"Tôi rất hài lòng với dịch vụ tại HieuSonAUTO. Từ việc tư vấn chọn xe đến hỗ trợ trả góp, mọi thứ đều nhanh chóng và chuyên nghiệp. Chiếc xe mới đã trở thành người bạn đồng hành lý tưởng trong các dự án của tôi!"</p>
                                    <p class="name">Roger Scott</p>
                                    <span class="position">Interface Designer</span>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="testimony-wrap rounded text-center py-4 pb-5">
                                <div class="user-img mb-2" style="background-image: url(images/person_3.jpg)">
                                </div>
                                <div class="text pt-4">
                                    <p class="mb-4">"Tôi luôn muốn tìm một chiếc xe vừa phong cách vừa bền bỉ, và HieuSonAUTO đã giúp tôi thực hiện điều đó. Dịch vụ chăm sóc khách hàng tận tâm khiến tôi rất ấn tượng. Chắc chắn tôi sẽ giới thiệu đến bạn bè của mình!"</p>
                                    <p class="name">Cristiano Ronaldo</p>
                                    <span class="position">UI Designer</span>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="testimony-wrap rounded text-center py-4 pb-5">
                                <div class="user-img mb-2" style="background-image: url(images/person_1.jpg)">
                                </div>
                                <div class="text pt-4">
                                    <p class="mb-4">"Là một người bận rộn, tôi cần một đơn vị uy tín để hỗ trợ mọi khâu mua xe. HieuSonAUTO không chỉ giúp tôi tiết kiệm thời gian mà còn mang lại sự an tâm tuyệt đối với chính sách hậu mãi tuyệt vời."</p>
                                    <p class="name">Edison Cavani</p>
                                    <span class="position">Web Developer</span>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="testimony-wrap rounded text-center py-4 pb-5">
                                <div class="user-img mb-2" style="background-image: url(images/person_1.jpg)">
                                </div>
                                <div class="text pt-4">
                                    <p class="mb-4">"Tôi rất cảm ơn HieuSonAUTO vì đã giúp tôi tìm được chiếc xe phù hợp với nhu cầu cá nhân. Thủ tục nhanh chóng, đội ngũ nhân viên thân thiện và chuyên nghiệp. Đây là nơi tôi hoàn toàn tin tưởng!"</p>
                                    <p class="name">Thomas Edison</p>
                                    <span class="position">System Analyst</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ftco-section">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-md-7 heading-section text-center ftco-animate">
                    <span class="subheading">Blog</span>
                    <h2>Bài báo bình luận</h2>
                </div>
            </div>
            <div class="row d-flex">
                <div class="col-md-4 d-flex ftco-animate">
                    <div class="blog-entry justify-content-end">
                        <a href="blog-single.html" class="block-20" style="background-image: url('images/image_1.jpg');">
                        </a>
                        <div class="text pt-4">
                            <div class="meta mb-3">
                                <div><a href="#">Oct. 29, 2023</a></div>
                                <div><a href="#">Admin</a></div>
                                <div><a href="#" class="meta-chat"><span class="icon-chat"></span> 3</a></div>
                            </div>
                            <h3 class="heading mt-2"><a href="#">Chinh phục quãng đường dài không mệt mỏi</a>
                            </h3>
                            <p><a href="#" class="btn btn-primary">Đọc thêm</a></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 d-flex ftco-animate">
                    <div class="blog-entry justify-content-end">
                        <a href="blog-single.html" class="block-20" style="background-image: url('images/image_2.jpg');">
                        </a>
                        <div class="text pt-4">
                            <div class="meta mb-3">
                                <div><a href="#">Dec. 13, 2024</a></div>
                                <div><a href="#">Admin</a></div>
                                <div><a href="#" class="meta-chat"><span class="icon-chat"></span> 3</a></div>
                            </div>
                            <h3 class="heading mt-2"><a href="#">Hình mẫu lý tưởng của siêu xe Việt Nam</a>
                            </h3>
                            <p><a href="#" class="btn btn-primary">Đọc thêm</a></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 d-flex ftco-animate">
                    <div class="blog-entry">
                        <a href="blog-single.html" class="block-20" style="background-image: url('images/image_3.jpg');">
                        </a>
                        <div class="text pt-4">
                            <div class="meta mb-3">
                                <div><a href="#">Mat.20,2024</a></div>
                                <div><a href="#">Admin</a></div>
                                <div><a href="#" class="meta-chat"><span class="icon-chat"></span> 3</a></div>
                            </div>
                            <h3 class="heading mt-2"><a href="#">Những chiếc xe đẹp với giá thành thấp</a>
                            </h3>
                            <p><a href="#" class="btn btn-primary">Đọc thêm</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ftco-counter ftco-section img bg-light" id="section-counter">
        <div class="overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-lg-3 justify-content-center counter-wrap ftco-animate">
                    <div class="block-18">
                        <div class="text text-border d-flex align-items-center">
                            <strong class="number" data-number="30">0</strong>
                            <span>Năm <br>Kinh nghiệm</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 justify-content-center counter-wrap ftco-animate">
                    <div class="block-18">
                        <div class="text text-border d-flex align-items-center">
                            <strong class="number" data-number="130">0</strong>
                            <span>Chiếc <br>xe </span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 justify-content-center counter-wrap ftco-animate">
                    <div class="block-18">
                        <div class="text text-border d-flex align-items-center">
                            <strong class="number" data-number="2590">0</strong>
                            <span>Khách hàng <br>hài lòng</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 justify-content-center counter-wrap ftco-animate">
                    <div class="block-18">
                        <div class="text d-flex align-items-center">
                            <strong class="number" data-number="63">0</strong>
                            <span>Tổng chi <br>nhánh</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
