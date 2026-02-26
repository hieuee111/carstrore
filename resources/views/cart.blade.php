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
                                    class="ion-ios-arrow-forward"></i></a></span> <span>Giỏ hàng <i
                                class="ion-ios-arrow-forward"></i></span></p>
                    <h1 class="mb-3 bread">Giỏ hàng của bạn</h1>
                </div>
            </div>
        </div>
    </div>
    @if (Session::has('yes'))
        <div class="alert alert-success" role="alert">
            <strong>{{ Session::get('yes') }}</strong>
        </div>
    @endif
    @if (Session::has('no'))
        <div class="alert alert-warning" role="alert">
            <strong>{{ Session::get('no') }}</strong>
        </div>
    @endif
    <table class="table">
        <thead>
            <tr>
                <th>STT</th>
                <th>Sản phẩm</th>
                {{-- <th>Màu</th> --}}
                <th>Đơn giá</th>
                <th>Số lượng</th>
                <th>Số tiền</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        @foreach ($carts as $c)
            <tbody>
                <tr>
                    <td style="padding-left:22px" scope="row">{{ $loop->index + 1 }}</td>
                    <td>{{ $c->car->name }}</td>
                    <td>{{ number_format($c->price) }}</td>
                    <td>
                        <form action="{{ route('cart.update', $c->car->id) }}" method="get"
                            style="display: flex; align-items: center;">
                            <button type="submit" name="action" value="decrease"
                                class="btn btn-sm btn-outline-secondary">-</button>
                            <input type="number" name="quantity" value="{{ $c->quantity }}" min="1"
                                class="form-control text-center" style="width: 60px; margin: 0 5px;" readonly>
                            <button type="submit" name="action" value="increase"
                                class="btn btn-sm btn-outline-secondary">+</button>
                        </form>
                    </td>
                    <td>{{ number_format($c->price * $c->quantity) }}</td>
                    <td><a name="delete" id="delete" class="btn btn-danger"
                            href="{{ route('cart.delete', $c->car->id) }}" role="button"
                            onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này khỏi giỏ hàng không?')">Xóa</a>
                    </td>
                </tr>
            </tbody>
        @endforeach
    </table>
    @if ($carts->count())
        <nav class="navbar navbar-light bg-light fixed-bottom">
            <div class="container-fluid d-flex justify-content-between align-items-center">
                <a name="" id="" class="btn btn-danger" href="{{ route('cart.clear') }}" role="button"
                    onclick="return confirm('Bạn có chắc chắn muốn xóa tất cả sản phẩm không?')">Xóa tất cả</a>
                <div class="total-amount">
                    <h5 class="m-0">Tổng thanh toán: <span id="total-price">{{ number_format($totalAmount) }}</span> VND
                    </h5>
                </div>
                <a name="checkout" id="checkout" class="btn btn-success" href="{{ route('order.terms') }}"
                    role="button">Đặt hàng</a>

            </div>
        </nav>
    @else
        <div class="alert alert-warning" role="alert">
            <h4 class="alert-heading">Giỏ hàng của bạn chưa có sản phẩm nào!</h4>
        </div>
    @endif

@endsection
@section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Cập nhật số lượng sản phẩm
            document.querySelectorAll('.update-cart').forEach(button => {
                button.addEventListener('click', function() {
                    const productId = this.dataset.id;
                    const action = this.dataset.action;

                    fetch(`/cart/update-ajax`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector(
                                    'meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({
                                car_id: productId,
                                action
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Cập nhật giao diện
                                document.querySelector(`#total-price`).textContent = data
                                    .total_price;
                                location.reload(); // Hoặc cập nhật UI khác
                            } else {
                                alert(data.message || 'Có lỗi xảy ra!');
                            }
                        })
                        .catch(error => console.error('Error:', error));
                });
            });

            // Xóa sản phẩm
            document.querySelectorAll('.delete-cart-item').forEach(button => {
                button.addEventListener('click', function() {
                    const productId = this.dataset.id;

                    fetch(`/cart/delete-ajax/${productId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector(
                                    'meta[name="csrf-token"]').getAttribute('content')
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Cập nhật giao diện
                                location.reload(); // Hoặc xóa sản phẩm khỏi danh sách
                            } else {
                                alert(data.message || 'Có lỗi xảy ra!');
                            }
                        })
                        .catch(error => console.error('Error:', error));
                });
            });
        });
    </script>
@endsection
