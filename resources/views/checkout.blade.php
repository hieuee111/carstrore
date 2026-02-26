@extends('masterpage.fontend')

@section('title', 'Đặt hàng')

@section('body')
    <section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('images/bg_3.jpg');"
        data-stellar-background-ratio="0.5">
        <div class="overlay"></div>
        <div class="container">
            <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start">
                <div class="col-md-9 ftco-animate pb-5">
                    <p class="breadcrumbs"><span class="mr-2"><a href="index.html">Home <i
                                    class="ion-ios-arrow-forward"></i></a></span> <span>Contact <i
                                class="ion-ios-arrow-forward"></i></span></p>
                    <h1 class="mb-3 bread">Đặt hàng</h1>
                </div>
            </div>
        </div>
    </section>
    @if (Session::has('yes'))
        <div class="alert alert-success" role="alert">
            <strong>{{ Session::get('yes') }}</strong>
        </div>
    @endif
    @if (Session::has('no'))
        <div class="alert alert-danger" role="alert">
            <strong>{{ Session::get('no') }}</strong>
        </div>
    @endif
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
                                <p><span>Địa chỉ:</span> 198 West 21th Street, Suite 721 New York NY 10016</p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="border w-100 p-4 rounded mb-2 d-flex">
                                <div class="icon mr-3">
                                    <span class="icon-mobile-phone"></span>
                                </div>
                                <p><span>Điện thoại:</span> <a href="tel://1234567920">+ 1235 2355 98</a></p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="border w-100 p-4 rounded mb-2 d-flex">
                                <div class="icon mr-3">
                                    <span class="icon-envelope-o"></span>
                                </div>
                                <p><span>Email:</span> <a href="mailto:info@yoursite.com">info@yoursite.com</a></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-8 block-9 mb-md-5">
                    <form action="{{ route('order.checkout') }}" method="POST" class="bg-light p-5 contact-form">
                        @csrf
                        <div class="form-group">
                            <input name="name" type="text" class="form-control" value="{{ $auth->name }}"
                                placeholder="Tên của bạn">
                        </div>
                        <div class="form-group">
                            <input name="email" type="text" class="form-control" value="{{ $auth->email }}"
                                placeholder="Email của bạn">
                        </div>
                        <div class="form-group">
                            <input name="phone" type="text" class="form-control" value="{{ $auth->phone }}"
                                placeholder="Số điện thoại của bạn">
                        </div>
                        <div class="form-group">
                            <input name="address" type="text" class="form-control" value="{{ $auth->address }}"
                                placeholder="Địa chỉ nhận hàng">
                            <small>Bạn có thể thay đổi địa chỉ nhận hàng</small>
                        </div>
                        <div class="form-group">
                            <select class="form-control" id="payment-method" name="payment_method" required>
                                <option value="" disabled selected>-- Chọn phương thức thanh toán --</option>
                                <option value="bank_transfer">Chuyển khoản ngân hàng</option>
                                <option value="credit_card">Thẻ tín dụng/Thẻ ghi nợ</option>
                                <option value="installment">Trả góp</option>
                                <option value="e_wallet">Ví điện tử (Momo, ZaloPay, v.v.)</option>
                            </select>
                            <small>Thanh toán khi nhận hàng</small>
                        </div>
                        <div class="form-group">
                            <textarea name="order_note" id="" cols="30" rows="7" class="form-control" placeholder="Ghi chú"></textarea>
                        </div>
                        <div class="form-group">
                            <input type="submit" value="Đặt hàng" onclick="alert('Tiến hành đặt hàng...')"
                                class="btn btn-primary py-3 px-5">
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </section>
@endsection
