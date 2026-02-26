<!DOCTYPE html>
<html lang="en">

<head>
    <base href="/">
    <title>@yield('title')</title>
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
    <style>
        .parent {
            margin: 0%;
            height: 706px;
            box-sizing: border-box;
            display: grid;
            place-items: center;
            text-align: center;
            background-image: url('images/car-9.jpg');
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;

        }

        .child {
            border: 2px solid #7023e3;
            width: 450px;
            height: 540px;
            padding: 23px;
            border-radius: 15px;
            background-color: #fff;
        }

        input[type="checkbox"] {
            transform: scale(1.4);
            /* Tăng kích thước checkbox lên 1.5 lần */
            -webkit-transform: scale(1.5);
            /* Thêm cho trình duyệt webkit */
            margin-right: 10px;
            /* Khoảng cách giữa checkbox và văn bản */
        }


        .button {
            height: 45px;
            border-radius: 5px;
            background-image: linear-gradient(90deg, #cb3cff, #7023e3);
            color: #fff;
        }
    </style>
</head>

<body>
    @if (Session::has('no'))
        <div class="alert alert-success" role="alert">
            <strong>{{ Session::get('no') }}</strong>
        </div>
    @endif
    <form action="{{route('account.change_password')}}" method="post">
        @csrf
        <div class="parent">
            <div class="child">
                <h1 style="color: #7023e3">Đổi mật khẩu</h1>

                <div style="margin-bottom:-10px;" class="form-group">
                    <label for="disabledTextInput"></label>
                    <input type="password" id="disabledTextInput"
                        class="form-control
                     @if ($errors->has('old_password')) is-invalid
                    @else
                        @if (session('success') == false && old('old_password'))
                        is-valid @endif 
                    @endif"
                        name="old_password" value="{{ old('old_password') }}" placeholder="Nhập mật khẩu cũ của bạn">
                    @if ($errors->has('old_password'))
                        <div style="text-align: left" class="invalid-feedback">
                            {{ $errors->first('old_password') }}
                        </div>
                    @else
                        @if (session('success') == false && old('old_password'))
                            <div style="text-align: left" class="valid-feedback">
                                Good!
                            </div>
                        @endif
                    @endif
                </div>
                <div style="margin-bottom:-10px;" class="form-group">
                    <label for="disabledTextInput"></label>
                    <input type="password" id="disabledTextInput"
                        class="form-control
                     @if ($errors->has('password')) is-invalid
                    @else
                        @if (session('success') == false && old('password'))
                        is-valid @endif 
                    @endif"
                        name="password" value="{{ old('password') }}" placeholder="Nhập mật khẩu mới của bạn">
                    @if ($errors->has('password'))
                        <div style="text-align: left" class="invalid-feedback">
                            {{ $errors->first('password') }}
                        </div>
                    @else
                        @if (session('success') == false && old('password'))
                            <div style="text-align: left" class="valid-feedback">
                                Good!
                            </div>
                        @endif
                    @endif
                </div>
                <div style="margin-bottom:-10px;" class="form-group">
                    <label for="disabledTextInput"></label>
                    <input type="password" id="disabledTextInput"
                        class="form-control
                     @if ($errors->has('confirm_password')) is-invalid
                    @else
                        @if (session('success') == false && old('confirm_password'))
                        is-valid @endif 
                    @endif"
                        name="confirm_password" value="{{ old('confirm_password') }}" placeholder="Nhập lại mật khẩu mới của bạn">
                    @if ($errors->has('confirm_password'))
                        <div style="text-align: left" class="invalid-feedback">
                            {{ $errors->first('confirm_password') }}
                        </div>
                    @else
                        @if (session('success') == false && old('confirm_password'))
                            <div style="text-align: left" class="valid-feedback">
                                Good!
                            </div>
                        @endif
                    @endif
                </div>
                <div style="padding-top: 20px" class="row justify-content-between">
                    <div class="col">
                        <a style="color: #7023e3" href="#">Quên mật khẩu?</a>
                    </div>
                </div>
                <div style="padding-top: 22px;">
                    <button type="submit" class="btn btn-lg btn-block button">Thay đổi</button><br>
                </div>
                <div style="padding-top: 44px">
                    <span><a style="color: #7023e3" href="{{ route('home.index') }}">Quay về trang chủ</a></span>
                </div>

            </div>
        </div>
    </form>
    {{-- ------------------------------------------------------------- --}}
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

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
        integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"
        integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous">
    </script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"
        integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous">
    </script>
</body>

</html>
