@extends('masterpage.fontend')

@section('title', 'Ô tô')
@section('addCSS')
    <style>
        .title {
            text-align: center;
            font-size: 2.5rem;
            color: #333;
            margin: 20px 0;
            font-weight: bold;
        }

        .btn-lg {
            padding: 14px;
            border-radius: 5px;
        }

        .old-price {
            color: red;
            text-decoration: line-through;
            font-size: 12px;
            margin-right: 10px;
        }

        .car-wrap {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 460px;
            /* Chiều cao cố định cho khung */
            overflow: hidden;
            /* Ẩn nội dung thừa nếu cần */
        }

        .car-wrap .text {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
    </style>
@endsection

@section('body')
    <div class="hero-wrap ftco-degree-bg" style="background-image: url('images/car-3.jpg');"
        data-stellar-background-ratio="0.5">
        <div class="overlay"></div>
        <div class="container">
            <div style="padding-bottom:500px;" class="row no-gutters slider-text js-fullheight align-items-end justify-content-start">
                <div class="col-md-9 ftco-animate pb-5">
                    <p class="breadcrumbs"><span class="mr-2"><a href="{{ route('home.index') }}">Trang chủ <i
                                    class="ion-ios-arrow-forward"></i></a></span> <span>Ô tô <i
                                class="ion-ios-arrow-forward"></i></span></p>
                    <h1 class="mb-3 bread">Chọn xe của bạn</h1>
                </div>
            </div>
        </div>
    </div>

    @if (Session::has('yes'))
        <div class="alert alert-success" role="alert">
            <strong>{{ Session::get('yes') }}</strong>
        </div>
    @endif
    <section class="ftco-section bg-light">
        {{-- <form action="{{ route('car.search') }}" method="GET">
            <div class="row">
                <!-- Tìm kiếm theo hãng -->
                <div class="col-md-2">
                    <select name="brand_id" class="form-control">
                        <option value="" selected>Chọn hãng xe</option>
                        @foreach ($brands ?? [] as $brand)
                            <option value="{{ $brand->id }}" {{ request('brand_id') == $brand->id ? 'selected' : '' }}>
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Tìm kiếm theo loại xe -->
                <div class="col-md-2">
                    <select name="category_id" class="form-control">
                        <option value="" selected>Chọn loại xe</option>
                        @foreach ($categories ?? [] as $category)
                            <option value="{{ $category->id }}"
                                {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Tìm kiếm theo giá -->
                <div class="col-md-2">
                    <select name="price_segment" class="form-control">
                        <option value="" selected>Chọn phân khúc xe</option>
                        <option value="1" {{ request('price_segment') == '1' ? 'selected' : '' }}>300 - 500 triệu
                        </option>
                        <option value="2" {{ request('price_segment') == '2' ? 'selected' : '' }}>500 - 1 tỷ</option>
                        <option value="3" {{ request('price_segment') == '3' ? 'selected' : '' }}>1 - 3 tỷ</option>
                        <option value="4" {{ request('price_segment') == '4' ? 'selected' : '' }}>3 - 5 tỷ</option>
                        <option value="5" {{ request('price_segment') == '5' ? 'selected' : '' }}>5 tỷ trở lên
                        </option>
                    </select>
                </div>

                <!-- Tìm kiếm theo tên -->
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-10">
                            <input type="text" name="SearchName" id="disabledTextInput" class="form-control"
                                placeholder="Tìm tên sản phẩm" value="{{ request('SearchName') }}">
                        </div>
                        <div class="col-2 text-left">
                            <button type="submit" class="btn btn-lg btn-danger">Tìm kiếm</button>
                        </div>
                    </div>
                </div>
            </div>
        </form> --}}
        <form action="{{ route('car.search') }}" method="GET">
            <div class="row">
                <!-- Tìm kiếm theo hãng -->
                <div class="col-md-2">
                    <div style="margin-left:10px;" class="dropdown">
                        <button class="btn btn-secondary btn-lg dropdown-toggle" type="button" id="brandDropdown"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Chọn hãng xe
                        </button>
                        <div class="dropdown-menu" aria-labelledby="brandDropdown">
                            <a class="dropdown-item" href="javascript:void(0);" onclick="setBrand(null)">Chọn hãng xe</a>
                            @foreach ($brands ?? [] as $brand)
                                <a class="dropdown-item" href="javascript:void(0);"
                                    onclick="setBrand({{ $brand->id }})">{{ $brand->name }}</a>
                            @endforeach
                        </div>
                    </div>
                    <input type="hidden" name="brand_id" id="brand_id" value="{{ request('brand_id') }}">
                </div>

                <!-- Tìm kiếm theo loại xe -->
                <div class="col-md-2">
                    <div style="margin_left:10px;" class="dropdown">
                        <button class="btn btn-secondary btn-lg dropdown-toggle" type="button" id="categoryDropdown"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Chọn loại xe
                        </button>
                        <div class="dropdown-menu" aria-labelledby="categoryDropdown">
                            <a class="dropdown-item" href="javascript:void(0);" onclick="setCategory(null)">Chọn loại xe</a>
                            @foreach ($categories ?? [] as $category)
                                <a class="dropdown-item" href="javascript:void(0);"
                                    onclick="setCategory({{ $category->id }})">{{ $category->name }}</a>
                            @endforeach
                        </div>
                    </div>
                    <input type="hidden" name="category_id" id="category_id" value="{{ request('category_id') }}">
                </div>

                <!-- Tìm kiếm theo giá -->
                <div class="col-md-2">
                    <div class="dropdown">
                        <button class="btn btn-secondary btn-lg dropdown-toggle" type="button" id="priceDropdown"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Chọn phân khúc xe
                        </button>
                        <div class="dropdown-menu" aria-labelledby="priceDropdown">
                            <a class="dropdown-item" href="javascript:void(0);" onclick="setPriceSegment(null)">Chọn phân
                                khúc</a>
                            <a class="dropdown-item" href="javascript:void(0);" onclick="setPriceSegment(1)">300 - 500
                                triệu</a>
                            <a class="dropdown-item" href="javascript:void(0);" onclick="setPriceSegment(2)">500 - 1 tỷ</a>
                            <a class="dropdown-item" href="javascript:void(0);" onclick="setPriceSegment(3)">1 - 3 tỷ</a>
                            <a class="dropdown-item" href="javascript:void(0);" onclick="setPriceSegment(4)">3 - 5 tỷ</a>
                            <a class="dropdown-item" href="javascript:void(0);" onclick="setPriceSegment(5)">5 tỷ trở
                                lên</a>
                        </div>
                    </div>
                    <input type="hidden" name="price_segment" id="price_segment" value="{{ request('price_segment') }}">
                </div>

                <!-- Tìm kiếm theo tên -->
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-10">
                            <input type="text" name="SearchName" class="form-control" placeholder="Tìm tên sản phẩm"
                                value="{{ request('SearchName') }}">
                        </div>
                        <div class="col-2 text-left">
                            <button type="submit" class="btn btn-lg btn-danger">Tìm kiếm</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <hr>
        <h1 class="title">{{ $message }}</h1>
        <div class="container">
            <div class="row">
                @foreach ($cars as $c)
                    <div class="col-md-4">
                        <div class="car-wrap rounded ftco-animate">
                            <div class="img rounded d-flex align-items-end"
                                style="background-image: url({{ asset('images/' . $c->image) }});">
                            </div>
                            <div class="text">
                                <h2 class="mb-0"><a href="{{ route('car-detail', $c->id) }}">{{ $c->name }}</a>
                                </h2>
                                @if ($c->sale_price < $c->price)
                                    <div class="d-flex mb-3">
                                        <span class="cat">{{ $c->brand->name }}</span>
                                        <p class="price ml-auto">{{ number_format($c->sale_price) }} VNĐ<span></span></p>
                                    </div>
                                    <div style="margin-top:-25px;" class="">
                                        <p style="text-align:right;" class="old-price">{{ number_format($c->price) }}
                                            VNĐ<span></span></p>
                                    </div>
                                @else
                                    <div class="d-flex mb-3">
                                        <span class="cat">{{ $c->brand->name }}</span>
                                        <p class="price ml-auto">{{ number_format($c->price) }} VNĐ<span></span></p>
                                    </div>
                                @endif
                                <a href="@if (auth('account')->check()) {{ route('cart.add', $c->id) }} @else {{ route('account.login') }} @endif"
                                    @if (auth('account')->check()) '' @else onclick="alert('Vui lòng đăng nhập để thêm vào giỏ hàng!')" @endif><img
                                        style="width:33px" title="Thêm sản phẩm"
                                        src="images/shopping_cart_24dp_01D28E.png" alt="Thêm vào giỏ hàng"></a>
                                <p class="d-flex mb-0 d-block"><a href="@if (auth('account')->check()) {{ route('cart.add09', $c->id) }} @else {{ route('account.login') }} @endif" class="btn btn-primary py-2 mr-1">Đặt
                                        hàng</a>
                                    <a href="{{ route('car-detail', $c->id) }}" class="btn btn-secondary py-2 ml-1">Chi
                                        tiết</a>
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <nav aria-label="Page navigation example">
                <ul class="pagination justify-content-center">
                    {{ $cars->links() }}
                </ul>
            </nav>
        </div>

    </section>
@section('script')
    <script>
        // Cập nhật giá trị của các trường ẩn khi người dùng chọn
        function setBrand(id) {
            document.getElementById('brand_id').value = id === null ? '' : id; // Nếu id là null, không gửi giá trị
            document.querySelector('form').submit(); // Tự động submit form
        }

        function setCategory(id) {
            document.getElementById('category_id').value = id === null ? '' : id; // Nếu id là null, không gửi giá trị
            document.querySelector('form').submit(); // Tự động submit form
        }

        function setPriceSegment(id) {
            document.getElementById('price_segment').value = id === null ? '' : id; // Nếu id là null, không gửi giá trị
            document.querySelector('form').submit(); // Tự động submit form
        }
    </script>
@endsection

@endsection
