@extends('masterpage.fontend')

@section('title', 'Giới thiệu')

@section('body')
    <section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('images/bg_3.jpg');"
        data-stellar-background-ratio="0.5">
        <div class="overlay"></div>
        <div class="container">
            <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start">
                <div class="col-md-9 ftco-animate pb-5">
                    <p class="breadcrumbs"><span class="mr-2"><a href="index.html">Trang chủ <i
                                    class="ion-ios-arrow-forward"></i></a></span> <span>Giới thiệu<i
                                class="ion-ios-arrow-forward"></i></span></p>
                    <h1 class="mb-3 bread">Giới thiệu về chúng tôi</h1>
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
                        <span class="subheading">Giới thiệu</span>
                        <h2 class="mb-4">Chào mừng đến với HieuSonAUTO - Điểm Đến Của Chất Lượng Và Niềm Tin</h2>

                        <p>Tại HieuSonAUTO, chúng tôi tự hào là đơn vị cung cấp các dòng xe ô tô uy tín hàng đầu, đáp ứng đa dạng nhu cầu của khách hàng. Với sứ mệnh mang đến những trải nghiệm mua sắm tuyệt vời, chúng tôi không chỉ cung cấp sản phẩm chất lượng mà còn mang đến dịch vụ tận tâm và chuyên nghiệp.</p>
                        <p>Tầm Nhìn:
Trở thành thương hiệu hàng đầu trong lĩnh vực kinh doanh ô tô, mang đến giá trị bền vững cho khách hàng và đóng góp vào sự phát triển của ngành giao thông vận tải.

Sứ Mệnh:
Cung cấp giải pháp di chuyển toàn diện và xây dựng niềm tin vững chắc trong lòng khách hàng.

HieuSonAUTO không chỉ là nơi cung cấp xe, mà còn là người đồng hành đáng tin cậy trên mọi chặng đường của bạn. Hãy để chúng tôi giúp bạn bắt đầu hành trình mới với sự an tâm và phong cách đỉnh cao!</p>
                        <p><a href="#" class="btn btn-primary py-3 px-4">Search Vehicle</a></p>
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
                    <h2 class="mb-3">Tại sao chọn HieuSonAUTO?</h2>
                    <h4 class="mb-3"> Chúng tôi cung cấp các dòng xe mới và xe cũ từ những thương hiệu nổi tiếng, đảm bảo chất lượng và giá trị tốt nhất.</h4><br>
                    <h4 class="mb-3"> Đội ngũ tư vấn giàu kinh nghiệm, luôn sẵn sàng hỗ trợ bạn trong việc lựa chọn và mua xe. Chính sách trả góp linh hoạt và hỗ trợ vay vốn với lãi suất ưu đãi, giúp bạn dễ dàng sở hữu chiếc xe mơ ước.</h4>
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
