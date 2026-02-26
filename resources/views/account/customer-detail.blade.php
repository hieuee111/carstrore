@extends('masterpage.fontend')

@section('title', 'Chi tiết khách hàng')

@section('body')
    <div class="nav" style="background-image: linear-gradient(90deg, #01D28E, #7023e3); height:100px"
        data-stellar-background-ratio="0.5">
        <div class="overlay"></div>
    </div>
    <div style="padding-top: 0px" class="container">
        @if (Session::has('yes'))
            <div class="alert alert-success" role="alert">
                <strong>{{ Session::get('yes') }}</strong>
            </div>
        @endif
        <h1 style="padding-left: 30%">Thông tin của bạn</h1>
        <hr>
        <form action="{{ route('profile.update') }}" method="post">
            @csrf
            <div class="row">
                <div class="col-2">
                    <img style="padding-top: 17px" src="images/OIP.jpg" alt="">
                </div>
                <div class="col-4">
                    <div class="text-left" style="padding-left: 40%; padding-right:10%">
                        <div class="table">
                            <div class="table" style="padding:10px; border: none">
                                <div style="display:flex;" class="form-group">
                                    <label style="flex: 1;" for="name">Họ và tên</label>
                                    <div style="flex: 2; margin-right: 400px;">
                                        <input style="width: 450px" type="text" class="form-control @error('name') is-invalid @enderror"
                                            name="name" id="name" placeholder=""
                                            value="{{ old('name', $cuss->name) }}">
                                        @error('name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div style="display:flex;" class="form-group">
                                    <label style="flex: 1;" for="birthday">Ngày sinh</label>
                                    <div style="flex: 2; margin-right: 400px;">
                                        <input style="width: 450px" type="date" class="form-control @error('birthday') is-invalid @enderror"
                                            name="birthday" id="birthday" placeholder=""
                                            value="{{ old('birthday', $cuss->birthday) }}">
                                        @error('birthday')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div style="display:flex;" class="form-group">
                                    <label style="flex: 1;" for="gender">Giới tính</label>
                                    <div style="flex: 2; margin-right: 400px;">
                                        <select style="width: 450px" class="form-control" name="gender" id="gender">
                                            <option value="0"
                                                {{ old('gender', $cuss->gender) == 0 ? 'selected' : '' }}>Nam</option>
                                            <option value="1"
                                                {{ old('gender', $cuss->gender) == 1 ? 'selected' : '' }}>Nữ</option>
                                            <option value="2"
                                                {{ old('gender', $cuss->gender) == 2 ? 'selected' : '' }}>Khác</option>
                                        </select>
                                    </div>
                                </div>
                                <div style="display:flex;" class="form-group">
                                    <label style="flex: 1;" for="email">Email</label>
                                    <div style="flex: 2; margin-right: 400px;">
                                        <h5 style="width: 450px" class="form-control-static">{{ $cuss->email }}</h5>
                                        <input style="width: 450px" type="hidden" name="email" value="{{ $cuss->email }}">
                                    </div>
                                </div>
                                <div style="display:flex;" class="form-group">
                                    <label style="flex: 1;" for="phone">Số điện thoại</label>
                                    <div style="flex: 2; margin-right: 400px;">
                                        <input style="width: 450px" type="text" class="form-control @error('phone') is-invalid @enderror"
                                            name="phone" id="phone" placeholder=""
                                            value="{{ old('phone', $cuss->phone) }}">
                                        @error('phone')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div style="display:flex;" class="form-group">
                                    <label style="flex: 1;" for="address">Địa chỉ</label>
                                    <div style="flex: 2; margin-right: 400px;">
                                        <input style="width: 450px" type="text" class="form-control @error('address') is-invalid @enderror"
                                            name="address" id="address" placeholder="Xóm/Đội/Thôn/Xã/Huyện/Thành phố"
                                            value="{{ old('address', $cuss->address) }}">
                                        @error('address')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div style="display:flex;" class="form-group">
                                    <label style="flex: 1;" for="password">Mật khẩu</label>
                                    <div style="flex: 2; margin-right: 400px;">
                                        <input style="width: 450px" type="password" class="form-control @error('password') is-invalid @enderror"
                                            name="password" id="password"
                                            placeholder="Nhập mật khẩu của bạn thì mới được cập nhật">
                                        @error('password')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary">Lưu thông tin</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
