<?php

namespace App\Http\Controllers;

use App\Models\Customers;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function login()
    {
        return view('account.login');
    }

    public function post_login(Request $request)
{
    // Định nghĩa các rules và thông báo lỗi
    $rules = [
        'email' => 'required|email|exists:customers,email', // Kiểm tra email có tồn tại
        'password' => 'required|min:3|max:50',
    ];

    $messages = [
        'email.required' => 'Vui lòng nhập email!',
        'email.email' => 'Email không đúng định dạng!',
        'email.exists' => 'Email này không tồn tại trong hệ thống!',
        'password.required' => 'Vui lòng nhập mật khẩu!',
        'password.min' => 'Mật khẩu phải có ít nhất 3 ký tự!',
        'password.max' => 'Mật khẩu không được vượt quá 50 ký tự!',
    ];

    $request->validate($rules, $messages);

    $data = $request->only('email', 'password');

    // Kiểm tra đăng nhập với dữ liệu đã nhập
    if (auth('account')->attempt($data, $request->has('remember'))) {
        
        return redirect()->route('home.index');
        
    }

    // Nếu đăng nhập không thành công, quay lại trang đăng nhập với thông báo lỗi
    return redirect()->back();
}


    public function logout(){
        auth('account')->logout();
        return redirect()->route('home.index');
    }

    public function signup()
    {
        return view('account.signup');
    }

    public function post_signup(Request $request)
    {
        $rules = [
            'name' => 'required|min:3|max:30',
            'email' => 'required|email|unique:customers',
            'password' => 'required|min:3|max:50',

        ];

        $msg = [
            'name.required' => 'Bạn chưa nhập tên của bạn!',
            'name.min' => 'Tên của bạn quá ngắn!',
            'name.max' => 'Tên của bạn quá dài!',
            'email.required' => 'Bạn chưa nhập Email của bạn!',
            'email.email' => 'Không đúng định dạng Email!',
            'email.unique' => 'Email này đã tồn tại!',
            'password.required' => 'Bạn chưa nhập mật khẩu!',
            'password.min' => 'Mật khẩu phải có ít nhất 3 ký tự!',
            'password.max' => 'Mật khẩu không được vượt quá 50 ký tự!',
        ];

        $request->validate($rules, $msg);

        $data = $request->only('name', 'email');

        // dd($data);
        $pass_hash = bcrypt($request->password);
        $data['password'] = $pass_hash;
        if (Customers::create($data)) {
            return redirect()->route('account.login')->with('yes', 'Đăng ký thành công. Vui lòng đăng nhập!');
        }
        return redirect()->back()->with('no', 'Đăng ký không thành công. Vui lòng thử lại!');
    }
}
