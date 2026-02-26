<?php

namespace App\Http\Controllers;

use App\Mail\ForgotPassword;
use App\Models\CustomerResetTokens;
use App\Models\Customers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class CustomersController extends Controller
{
    public function index()
    {   
        $user=auth()->user();
        $cuss = auth('account')->user();
        return view('account.customer-detail', compact('cuss','user'));
    }

    public function update(Request $request)
    {
        $cus = auth('account')->user();
        $request->validate([
            'name' => 'required|string|max:255|min:3',
            'address' => [
                'required',
                'string',
                'max:255',
                // 'regex:/^[a-zA-Z0-9\s,.-\/]+$/',
            ],
            'phone' => [
                function ($attribute, $value, $fail) {
                    $validPrefixes = ['03', '05', '07', '08', '09'];
                    $prefix = substr($value, 0, 2); // Lấy 2 chữ số đầu
                    if (!in_array($prefix, $validPrefixes)) {
                        $fail('Số điện thoại không thuộc các đầu số hợp lệ.');
                    }
                },
                'digits:10',
                 // Đảm bảo có đúng 10 chữ số
            ],
            'email' => 'required|email|max:255|unique:users,email,' . auth('account')->id(),
            // 'password' => 'nullable|min:6|confirmed',  // Nếu có mật khẩu mới
            'password' => ['required', function ($attr, $value, $fail) use ($cus) {
                if (!Hash::check($value, $cus->password)) {
                    return $fail('Mật khẩu hiện tại không đúng!');
                }
            }],
        ], [
            'name.required' => 'Bạn chưa nhập tên của bạn!',
            'name.min' => 'Tên của bạn quá ngắn!',
            'name.max' => 'Tên của bạn quá dài!',
            'email.required' => 'Bạn chưa nhập Email của bạn!',
            'email.email' => 'Không đúng định dạng Email!',
            'email.unique' => 'Email này đã tồn tại!',
            'password.required' => 'Bạn chưa nhập mật khẩu!',
            'password.min' => 'Mật khẩu phải có ít nhất 3 ký tự!',
            'password.max' => 'Mật khẩu không được vượt quá 50 ký tự!',
            'address' => [
                'max' => 'Địa chỉ không được vượt quá 255 ký tự.',
                // 'regex' => 'Địa chỉ không được chứa ký tự đặc biệt.',
            ],
            'phone.digits' => 'Số điện thoại phải có 10 số!',
        ]);
        $data = $request->only('name', 'phone', 'address', 'birthday', 'gender');
        $cus->update($data);
        return redirect()->route('profile.index')->with('yes', 'Cập nhật thông tin thành công!');
    }

    public function change_password()
    {
        return view('account.change_password');
    }

    public function post_change_password(Request $request)
    {
        $cus = auth('account')->user();
        $request->validate([
            'old_password' => [
                'required',
                function ($attr, $value, $fail) use ($cus) {
                    if (!Hash::check($value, $cus->password)) {
                        $fail('Mật khẩu hiện tại không đúng!');
                    }
                }
            ],
            'password' => 'required|min:3|max:50',
            'confirm_password' => 'required|same:password'
        ], [
            'password.required' => 'Bạn chưa nhập mật khẩu!',
            'password.min' => 'Mật khẩu phải có ít nhất 3 ký tự!',
            'password.max' => 'Mật khẩu không được vượt quá 50 ký tự!',
            'confirm_password.required' => 'Bạn chưa nhập lại mật khẩu mới!',
            'confirm_password.same' => 'Không đúng mật khẩu mới!',
        ]);

        $data['password'] = bcrypt($request->password);
        if ($cus->update($data)) {
            auth('account')->logout();
            return redirect()->route('account.login')->with('isDone', 'Cập nhật mật khẩu thành công. Vui lòng đăng nhập lại!');
        }
        return redirect()->back()->with('no', 'Cập nhật mật khẩu không thành công!');
    }

    public function forgot_password()
    {
        return view('account.forgot_password');
    }

    public function post_forgot_password(Request $request)
    {
        $request->validate([
            'email' => 'required|exists:customers'
        ], [
            'email.required' => 'Bạn chưa nhập Email của bạn!',
            'email.exists' => 'Email không tồn tại!',
        ]);

        $customer = Customers::where('email', $request->email)->first();

        $token = Str::random(50);
        CustomerResetTokens::where('email', $request->email)->delete();
        $tokenData = [
            'email' => $request->email,
            'token' => $token,
        ];

        if (CustomerResetTokens::create($tokenData)) {
            Mail::to($request->email)->send(new ForgotPassword($customer, $token));
            return redirect()->back()->with('yes', 'Gửi Email thành công, vui lòng xem Email của bạn!');
        }
        return redirect()->back()->with('no', 'Có lỗi!! Vui lòng thử lại!!');
    }
    
    public function reset_password($token)
    {
        $tokenData = CustomerResetTokens::checkToken($token);
        return view('account.reset_password');
    }
    public function post_reset_password($token)
    {
        request()->validate([
            'password' => 'required|min:3|max:50',
            'confirm_password' => 'required|same:password'
        ]);

        $tokenData = CustomerResetTokens::checkToken($token);
        $customer = $tokenData->customer;

        $data = [
            'password' => bcrypt(request(('password')))
        ];

        if ($customer->update($data)) {
            return redirect()->route('account.login')->with('isOk', 'Đã cập nhật thành công mật khẩu, vui lòng đăng nhập!');
        }
        return redirect()->back()->with('no', 'Cập nhật mật khẩu không thành công, vui lòng thử lại!');
        
    }
    // --------------------------------Admin----------------------------------------

    public function customer()
    {   
        $user=auth()->user();
        $customers = Customers::all();
        return view('admin.customers.customer', compact('customers','user'));
    }

    public function search_customer(Request $request)
    {   
        $user=auth()->user();
        $stt = Customers::where('name', 'LIKE', "%" . $request->customerName . "%");
        $customers = $stt->get();

        $message = null;
        if ($customers->isEmpty()) {
            $message = 'Không tìm thấy đối tượng phù hợp.';
        }
        return view('admin.customers.customer', compact('customers', 'message','user'));
    }

    public function create($id = null)
    {   $user=auth()->user();
        $customers = $id == null ? new Customers() : Customers::find($id); // nếu k có id= tạo đối tượng mới, nếu có thì lấy
        return view('admin.customers.customer-form', compact('customers','user'));
    }

    public function store(Request $request, $id = null)
    {
        $rules = [
            'name' => 'required',
        ];
        $msg = [
            'name.required' => 'Tên không được để trống!',
        ];

        $customers = $request->validate($rules, $msg);

        if ($id == null) {
            $customers = new Customers();
        } else {
            $customers = Customers::findOrFail($id); //kiểm tra giá trị của id
        }
        $customers->name = $request->name;
        $customers->email = $request->email;
        $customers->password = $request->password;

        $message = "";

        if ($id == null) {
            $customers->save();
            $message = "Tạo mới thành công";
            return redirect()->route('admin.customer.create')->with('success', $message);
        } else {
            $customers->update();
            $message = "Cập nhật thành công";
            return redirect()->route('admin.customer.index')->with('success', $message);
        }
    }
    //
    public function destroy($id)
    {
        $customers = Customers::findOrFail($id);
        $customers->delete();
        return redirect()->route('admin.customer.index')->with('itok', "Đã xóa!!!");
    }
}
