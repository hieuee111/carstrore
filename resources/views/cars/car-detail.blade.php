@extends('masterpage.fontend')

@section('title', 'Ô tô')
@section('addCSS')
    <style>
        .star-rating i {
            font-size: 24px;
            color: #ccc;
            cursor: pointer;
        }

        .star-rating i.ion-ios-star {
            color: #ffcc00;
            /* Màu vàng khi chọn */
        }

        .btn-submit {
            background-color: #007bff;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .btn-submit:hover {
            background-color: #0056b3;
        }

        .reviews-container {
            max-height: 400px;
            /* Chiều cao tối đa của phần bình luận */
            overflow-y: auto;
            /* Thêm thanh cuộn dọc khi nội dung vượt quá chiều cao */
            padding-right: 10px;
            /* Đảm bảo không bị mất nội dung do thanh cuộn */
        }

        .review {
            display: flex;
            margin-bottom: 20px;
        }

        .user-img {
            width: 50px;
            height: 50px;
            background-size: cover;
            background-position: center;
            border-radius: 50%;
            margin-right: 10px;
        }

        .desc {
            flex: 1;
        }

        .star {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .text-left {
            font-weight: bold;
        }

        .text-right {
            font-size: 0.9rem;
            color: #888;
        }

        .reply {
            color: #007bff;
            text-decoration: none;
        }

        .reply:hover {
            text-decoration: underline;
        }
    </style>
@endsection
@section('body')
    <div class="hero-wrap ftco-degree-bg" style="background-image: url('images/car-5.jpg');"
        data-stellar-background-ratio="0.5">
        <div class="overlay"></div>
        <div class="container">
            <div style="padding-bottom: 300px;"
                class="row no-gutters slider-text js-fullheight align-items-end justify-content-start">
                <div class="col-md-9 ftco-animate pb-5">
                    <p class="breadcrumbs"><span class="mr-2"><a href="{{ route('home.index') }}">Trang chủ <i
                                    class="ion-ios-arrow-forward"></i></a></span>
                        <span class="mr-2"><a href="{{ route('car.index') }}">Ô tô <i
                                    class="ion-ios-arrow-forward"></i></a></span>
                        <span>Chi tiết ô tô <i class="ion-ios-arrow-forward"></i></span>
                    </p>
                    <h1 class="mb-5 bread">Chọn xe của bạn</h1>
                </div>
            </div>
        </div>
    </div>
    {{-- <section class="ftco-section bg-light">
        <div class="container">
            <div class="row justify-content-left">
                <div class="col-md-8">
                    <div class="car-details">
                        <div class="img rounded" style="background-image: url(images/bg_1.jpg);"></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text text-center">
                        <span class="subheading">{{ $car->brand->name }}</span>
                        <h2>{{ $car->name }}</h2>
                        <p>Màu: {{ $car->color->name }}</p>
                        <h5>Giá tiền: {{ number_format($car->price) }} VND</h5>
                        <p class="d-flex mb-0 d-block"><a href="#" class="btn btn-primary py-2 mr-1">Đặt hàng</a>
                            <a href="{{ route('cart.add', $car->id) }}" class="btn btn-secondary py-2 ml-1">Thêm vào giỏ
                                hàng</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}
    <section class="ftco-section ftco-car-details">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <div class="car-details">
                        <div class="img rounded" style="background-image: url({{ asset('storage/' . $car->image) }});"></div>
                        <div class="text text-center">
                            <span style="font-size: 15px;" class="subheading">{{ $car->brand->name }}</span>
                            <h2>{{ $car->name }}</h2>
                            <h3>{{ $car->color->name }}</h3>
                            {{-- @if ($car->sale_price < $car->price)
                                <div class="d-flex mb-3">
                                    <p class="price ml-auto">{{ number_format($car->sale_price) }} VNĐ<span></span></p>
                                </div>
                                <div style="margin-top:-25px;" class="">
                                    <p style="text-align:right;" class="old-price">{{ number_format($car->price) }}
                                        VNĐ<span></span></p>
                                </div>
                            @else
                                <div class="d-flex mb-3">
                                    <p class="price ml-auto">{{ number_format($car->price) }} VNĐ<span></span></p>
                                </div>
                            @endif --}}
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md d-flex align-self-stretch ftco-animate">
                    <div class="media block-6 services">
                        <div class="media-body py-md-4">
                            <div class="d-flex mb-3 align-items-center">
                                <div class="icon d-flex align-items-center justify-content-center"><span
                                        class="flaticon-dashboard"></span></div>
                                <div class="text">
                                    <h3 class="heading mb-0 pl-3">
                                        Số dặm
                                        <span>New</span>
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md d-flex align-self-stretch ftco-animate">
                    <div class="media block-6 services">
                        <div class="media-body py-md-4">
                            <div class="d-flex mb-3 align-items-center">
                                <div class="icon d-flex align-items-center justify-content-center"><span
                                        class="flaticon-pistons"></span></div>
                                <div class="text">
                                    <h3 class="heading mb-0 pl-3">
                                        Động cơ
                                        <span>Manual</span>
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md d-flex align-self-stretch ftco-animate">
                    <div class="media block-6 services">
                        <div class="media-body py-md-4">
                            <div class="d-flex mb-3 align-items-center">
                                <div class="icon d-flex align-items-center justify-content-center"><span
                                        class="flaticon-car-seat"></span></div>
                                <div class="text">
                                    <h3 class="heading mb-0 pl-3">
                                        Ghế ngồi
                                        <span>4 Adults</span>
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md d-flex align-self-stretch ftco-animate">
                    <div class="media block-6 services">
                        <div class="media-body py-md-4">
                            <div class="d-flex mb-3 align-items-center">
                                <div class="icon d-flex align-items-center justify-content-center"><span
                                        class="flaticon-backpack"></span></div>
                                <div class="text">
                                    <h3 class="heading mb-0 pl-3">
                                        Hành lí
                                        <span>4 Bags</span>
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md d-flex align-self-stretch ftco-animate">
                    <div class="media block-6 services">
                        <div class="media-body py-md-4">
                            <div class="d-flex mb-3 align-items-center">
                                <div class="icon d-flex align-items-center justify-content-center"><span
                                        class="flaticon-diesel"></span></div>
                                <div class="text">
                                    <h3 class="heading mb-0 pl-3">
                                        Nhiên liệu
                                        <span>Petrol</span>
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 pills">
                    <div class="bd-example bd-example-tabs">
                        <div class="d-flex justify-content-center">
                            <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">

                                <li class="nav-item">
                                    <a class="nav-link active" id="pills-description-tab" data-toggle="pill"
                                        href="#pills-description" role="tab" aria-controls="pills-description"
                                        aria-expanded="true">Chức năng</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="pills-manufacturer-tab" data-toggle="pill"
                                        href="#pills-manufacturer" role="tab" aria-controls="pills-manufacturer"
                                        aria-expanded="true">Mô tả</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="pills-review-tab" data-toggle="pill" href="#pills-review"
                                        role="tab" aria-controls="pills-review" aria-expanded="true">Đánh giá</a>
                                </li>
                            </ul>
                        </div>

                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-description" role="tabpanel"
                                aria-labelledby="pills-description-tab">
                                <div class="row">
                                    <div class="col-md-4">
                                        <ul class="features">
                                            <li class="check"><span class="ion-ios-checkmark"></span>Điều hòa </li>
                                            <li class="check"><span class="ion-ios-checkmark"></span>Ghế cho trẻ</li>
                                            <li class="check"><span class="ion-ios-checkmark"></span>Định vị</li>
                                            <li class="check"><span class="ion-ios-checkmark"></span>Cốp xe</li>
                                            <li class="check"><span class="ion-ios-checkmark"></span>Âm nhạc</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-4">
                                        <ul class="features">
                                            <li class="check"><span class="ion-ios-checkmark"></span>Dây an toàn</li>
                                            <li class="remove"><span class="ion-ios-close"></span>Giường ngủ</li>
                                            <li class="check"><span class="ion-ios-checkmark"></span>Nước</li>
                                            <li class="check"><span class="ion-ios-checkmark"></span>Bluetooth</li>
                                            <li class="remove"><span class="ion-ios-close"></span>Máy tính bảng</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-4">
                                        <ul class="features">
                                            <li class="check"><span class="ion-ios-checkmark"></span>Đầu vào âm thanh</li>
                                            <li class="check"><span class="ion-ios-checkmark"></span>Chuyến đi dài hạn</li>
                                            <li class="check"><span class="ion-ios-checkmark"></span>Bộ dụng cụ</li>
                                            <li class="check"><span class="ion-ios-checkmark"></span>Điều khiển 
                                                tầm nhìn</li>
                                            <li class="check"><span class="ion-ios-checkmark"></span>Kiểm soát nhiệt độ</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="pills-manufacturer" role="tabpanel"
                                aria-labelledby="pills-manufacturer-tab">
                                <p>{{ $car->descriptions }}</p>
                            </div>

                            <div class="tab-pane fade" id="pills-review" role="tabpanel"
                                aria-labelledby="pills-review-tab">

                                @if (auth('account')->check())
                                    <form id="ratingForm"
                                        action="{{ route('reviews.store', ['car_id' => $car->id, 'customer_id' => auth('account')->id()]) }}"
                                        method="POST">
                                        @csrf
                                        <div class="rating-section">
                                            <label for="rating">Đánh giá sao:</label>
                                            <div class="star-rating">
                                                <i class="ion-ios-star-outline" data-value="1"></i>
                                                <i class="ion-ios-star-outline" data-value="2"></i>
                                                <i class="ion-ios-star-outline" data-value="3"></i>
                                                <i class="ion-ios-star-outline" data-value="4"></i>
                                                <i class="ion-ios-star-outline" data-value="5"></i>
                                            </div>
                                            <input type="hidden" name="rating" id="ratingInput" value="0">
                                        </div>

                                        <div class="comment-section">
                                            <label for="comment">Bình luận:</label>
                                            <textarea name="comment" id="comment" rows="3" required placeholder="Nhập bình luận của bạn..."></textarea>
                                        </div>

                                        <button type="submit" class="btn-submit">Gửi đánh giá</button>
                                    </form>
                                @else
                                    <p>Vui lòng <a href="{{ route('account.login') }}">đăng nhập</a> để bình luận.</p>
                                @endif
                                <hr>
                                <div class="row">
                                    <div class="col-md-7">
                                        <h3 class="head">{{ $car->reviews->count() }} Đánh giá</h3>
                                        <h3>Đánh giá</h3>
                                        @if ($car->reviews->isEmpty())
                                            <p>Chưa có đánh giá nào cho xe này.</p>
                                        @else
                                            <div class="reviews-container">
                                                @foreach ($car->reviews as $review)
                                                    <div class="review d-flex">
                                                        <div class="user-img"
                                                            style="background-image: url(images/person_3.jpg)">
                                                        </div>

                                                        <div class="desc">
                                                            <h4>
                                                                <span
                                                                    class="text-left">{{ $review->customer->name }}</span>
                                                                <span
                                                                    class="text-right">{{ \Carbon\Carbon::parse($review->review_date)->format('d - m - Y') }}</span>
                                                            </h4>
                                                            <p class="star">
                                                                <span>
                                                                    @for ($i = 0; $i < $review->rating; $i++)
                                                                        <i class="ion-ios-star"></i>
                                                                    @endfor
                                                                    @for ($i = $review->rating; $i < 5; $i++)
                                                                        <i class="ion-ios-star-outline"></i>
                                                                    @endfor
                                                                </span>
                                                                <span class="text-right"><a href="#"
                                                                        class="reply"><i
                                                                            class="icon-reply"></i></a></span>
                                                            </p>
                                                            <p>{{ $review->comment }}</p>
                                                        </div>
                                                    </div>
                                                    <hr>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-md-5">
                                        <div class="rating-wrap">
                                            <h3 class="head">Đánh giá tổng quan</h3>
                                            <div class="wrap">
                                                <p class="star">
                                                    <span>
                                                        <i class="ion-ios-star"></i>
                                                        <i class="ion-ios-star"></i>
                                                        <i class="ion-ios-star"></i>
                                                        <i class="ion-ios-star"></i>
                                                        <i class="ion-ios-star"></i>
                                                        {{-- (98%) --}}
                                                    </span>
                                                    <span>{{ $countFiveStarReviews }} Đánh giá</span>
                                                </p>
                                                <p class="star">
                                                    <span>
                                                        <i class="ion-ios-star"></i>
                                                        <i class="ion-ios-star"></i>
                                                        <i class="ion-ios-star"></i>
                                                        <i class="ion-ios-star"></i>
                                                        <i class="ion-ios-outline"></i>
                                                        {{-- (98%) --}}
                                                    </span>
                                                    <span>{{ $countFourStarReviews }} Đánh giá</span>
                                                </p>
                                                <p class="star">
                                                    <span>
                                                        <i class="ion-ios-star"></i>
                                                        <i class="ion-ios-star"></i>
                                                        <i class="ion-ios-star"></i>
                                                        <i class="ion-ios-outline"></i>
                                                        <i class="ion-ios-outline"></i>
                                                        {{-- (98%) --}}
                                                    </span>
                                                    <span>{{ $countThreeStarReviews }} Đánh giá</span>
                                                </p>
                                                <p class="star">
                                                    <span>
                                                        <i class="ion-ios-star"></i>
                                                        <i class="ion-ios-star"></i>
                                                        <i class="ion-ios-outline"></i>
                                                        <i class="ion-ios-outline"></i>
                                                        <i class="ion-ios-outline"></i>
                                                        {{-- (98%) --}}
                                                    </span>
                                                    <span>{{ $countTwoStarReviews }} Đánh giá</span>
                                                </p>
                                                <p class="star">
                                                    <span>
                                                        <i class="ion-ios-star"></i>
                                                        <i class="ion-ios-outline"></i>
                                                        <i class="ion-ios-outline"></i>
                                                        <i class="ion-ios-outline"></i>
                                                        <i class="ion-ios-outline"></i>
                                                        {{-- (98%) --}}
                                                    </span>
                                                    <span>{{ $countOneStarReviews }} Đánh giá</span>
                                                </p>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const stars = document.querySelectorAll('.star-rating i');
            const ratingInput = document.getElementById('ratingInput');

            stars.forEach((star) => {
                // Xử lý sự kiện click vào ngôi sao
                star.addEventListener('click', function() {
                    const value = this.getAttribute('data-value');
                    ratingInput.value = value;

                    // Làm nổi bật các sao được chọn
                    stars.forEach((s) => {
                        s.classList.remove('ion-ios-star');
                        s.classList.add('ion-ios-star-outline');
                    });

                    for (let i = 0; i < value; i++) {
                        stars[i].classList.remove('ion-ios-star-outline');
                        stars[i].classList.add('ion-ios-star');
                    }
                });
            });
        });
    </script>



@endsection
