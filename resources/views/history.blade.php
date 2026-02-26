@extends('masterpage.fontend')

@section('title', 'Lịch sử đơn hàng')

@section('body')

    <div class="nav" style="background-image: linear-gradient(90deg, #01D28E, #7023e3); height:300px"
        data-stellar-background-ratio="0.5">
        <div class="overlay"></div>
        <div class="container">
            <div style="padding-bottom: 500px"
                class="row no-gutters slider-text js-fullheight align-items-center justify-content-center">
                <div class="col-md-9 ftco-animate pb-5">
                    <p class="breadcrumbs"><span class="mr-2"><a href="{{ route('home.index') }}">Trang chủ <i
                                    class="ion-ios-arrow-forward"></i></a></span> <span>Lịch sử đặt hàng <i
                                class="ion-ios-arrow-forward"></i></span></p>
                    <h1 class="mb-3 bread">Lịch sử đặt hàng của bạn</h1>
                </div>
            </div>
        </div>
    </div>
    @if (Session::has('yes'))
        <div class="alert alert-success" role="alert">
            <strong>{{ Session::get('yes') }}</strong>
        </div>
    @endif
    <table class="table">
        <thead>
            <tr>
                <th>STT</th>
                <th>Ngày đặt</th>
                {{-- <th>Màu</th> --}}
                <th>Trạng thái</th>
                <th>Tổng tiền(VNĐ)</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        @foreach ($auth->orders as $c)
            <tbody>
                <tr>
                    <td style="padding-left:22px" scope="row">{{ $loop->index + 1 }}</td>
                    <td>{{ $authCreatedAt }}</td>
                    <td>
                        @if ($c->status == 0)
                            <span>Chưa xác nhận</span>
                        @elseif ($c->status == 1)
                            <span>Đã xác nhận</span>
                        @elseif ($c->status == 2)
                            <span>Đã thanh toán</span>
                        @else
                            <span>Đã hủy đơn hàng</span>
                        @endif
                    </td>
                    <td>{{ number_format($c->totalPrice) }}</td>
                    <td><a name="" id="" class="btn btn-primary" href="{{ route('order.detail', $c->id)}}" role="button">Chi tiết</a>
                    </td>
                </tr>
            </tbody>
        @endforeach
    </table>
    {{-- @if ($carts->count())
        <nav class="navbar navbar-light bg-light fixed-bottom">
            <div class="container-fluid d-flex justify-content-between align-items-center">
                <a name="" id="" class="btn btn-danger" href="{{ route('cart.clear') }}" role="button"
                    onclick="return confirm('Bạn có chắc chắn muốn xóa tất cả sản phẩm không?')">Xóa tất cả</a>
                <div class="total-amount">
                    <h5 class="m-0">Tổng thanh toán: <span id="total-price">{{ number_format($totalAmount) }}</span> VND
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
