@extends('masterpage.fontend')

@section('title', 'Giỏ hàng')

@section('body')

    <div class="nav" style="background-image: linear-gradient(90deg, #01D28E, #7023e3); height:300px"
        data-stellar-background-ratio="0.5">
        <div class="overlay"></div>
        <div class="container">
            <div style="padding-bottom: 500px"
                class="row no-gutters slider-text js-fullheight align-items-center justify-content-center">
                <div class="col-md-9 ftco-animate pb-5">
                    <p class="breadcrumbs"><span class="mr-2"><a href="{{ route('home.index') }}">Trang chủ <i
                                    class="ion-ios-arrow-forward"></i></a></span> <span>Chi tiết đơn hàng <i
                                class="ion-ios-arrow-forward"></i></span></p>
                    <h1 class="mb-3 bread">Chi tiết đơn hàng của bạn</h1>
                </div>
            </div>
        </div>
    </div>
    @if (Session::has('yes'))
        <div class="alert alert-success" role="alert">
            <strong>{{ Session::get('yes') }}</strong>
        </div>
    @endif
    <!-- Header -->
    <div style="text-align: center;">
        <h1 style="margin: 0; font-size: 40px;">CHI TIẾT ĐƠN HÀNG</h1>
        {{-- <p style="margin: 5px 0;">Số hóa đơn: {{ }}</p>
            <p style="margin: 5px 0;">Ngày lập: {{ }}</p> --}}
    </div>
    <div class="row">
        <div class="col">
            <h3>Bên Bán</h3>
            <p>Tên: HIEUSON-AUTO</p>
            <p>Địa chỉ: Đội 5 - Vĩnh Trung - Đại Áng - Thanh Trì - Hà Nội</p>
            <p>Số điện thoại: 0888888888</p>
        </div>
        <div class="col">
            <h3>Bên Mua</h3>
            <p>Tên: {{ $auth->name }}</p>
            <p>Địa chỉ: {{ $auth->address }}</p>
            <p>Số điện thoại: {{ $auth->phone }}</p>
        </div>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>STT</th>
                <th>Ngày đặt</th>
                <th>Tên xe</th>
                <th>Hình ảnh</th>
                <th>Màu</th>
                <th>Số lượng</th>
                <th>Giá(VNĐ)</th>
                <th>Tổng tiền(VNĐ)</th>

            </tr>
        </thead>
        <tbody>
                @foreach ($order->details as $c)
                <tr>
                    <td style="padding-left:22px" scope="row">{{ $loop->index + 1 }}</td>
                    <td>{{ $authCreatedAt }}</td>
                    <td>{{ $c->car->name }}</td>
                    <td><img src="" alt="Hình ảnh xe {{ $c->car_id }}"></td>
                    <td>Đỏ</td>
                    <td>{{ $c->quantity }}</td>
                    <td>{{ number_format($c->unit_price) }}</td>
                    <td>{{ number_format($c->unit_price * $c->quantity) }}</td>
                </tr>
                @endforeach
                <tr>
                    <th style="color:red" colspan="4">Tổng cộng</th>
                    <th style="color:red">{{ number_format($totalAmount) }} VND</th>
                </tr>
            </tbody>

    </table>
    {{-- @if ($carts->count())
        <nav class="navbar navbar-light bg-light fixed-bottom">
            <div class="container-fluid d-flex justify-content-between align-items-center">
                <a name="" id="" class="btn btn-danger" href="{{ route('cart.clear') }}" role="button"
                    onclick="return confirm('Bạn có chắc chắn muốn xóa tất cả sản phẩm không?')">Xóa tất cả</a>
                <div class="total-amount">
                    <h5 class="m-0">Tổng thanh toán: <span id="total-price">{{ number_format($totalAmount) }}</span>
                        VND
                    </h5>
                </div>
                <a name="checkout" id="checkout" class="btn btn-success" href="{{ route('order.checkout') }}"
                    role="button">Đặt hàng</a>

            </div>
        </nav>
    @else
        <div class="alert alert-warning" role="alert">
            <h4 class="alert-heading">Giỏ hàng của bạn chưa có sản phẩm nào!</h4>
        </div>
    @endif --}}

@endsection
