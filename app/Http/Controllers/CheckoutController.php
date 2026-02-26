<?php

namespace App\Http\Controllers;

use App\Mail\OrderMail;
use App\Mail\OrderVerified;
use App\Models\Order_details;
use App\Models\Orders;
use App\Models\Payments;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Mail;
use Carbon\Carbon;

class CheckoutController extends Controller
{
    public function checkout()
    {
        $auth = auth('account')->user();
        return view('checkout', compact('auth'));
    }

    public function terms()
    {
        $auth = auth('account')->user();
        return view('terms', compact('auth'));
    }

    public function history()
    {
        $auth = auth('account')->user();
        $authCreatedAt = Carbon::parse($auth->created_at)->format('d - m - Y');
        return view('history', compact('auth', 'authCreatedAt'));
    }

    public function detail(Orders $order)
    {
        $auth = auth('account')->user();
        $authCreatedAt = Carbon::parse($auth->created_at)->format('d - m - Y');
        return view('detail', compact('auth', 'authCreatedAt', 'order'));
    }

    public function post_checkout(Request $request)
    {
        $auth = auth('account')->user();

        // Xác thực dữ liệu đầu vào
        $request->validate([
            'name' => 'required|min:3|max:30',
            'email' => 'nullable|email',
            'address' => [
                'required',
                'string',
                'max:255',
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
                'required'
            ],
            'payment_method' => 'required|string'
        ], [
            'name.required' => 'Bạn chưa nhập tên của bạn!',
            'name.min' => 'Tên của bạn quá ngắn!',
            'name.max' => 'Tên của bạn quá dài!',
            'email.email' => 'Không đúng định dạng Email!',
            'address.max' => 'Địa chỉ không được vượt quá 255 ký tự.',
            'phone.digits' => 'Số điện thoại phải có 10 số!',
            'phone.required' => 'Bạn chưa nhập số điện thoại!',
            'payment_method.required' => 'Bạn chưa chọn phương thức thanh toán!'
        ]);

        // Lấy dữ liệu từ request
        $data = $request->only('name', 'email', 'phone', 'address');
        $data['customer_id'] = $auth->id;

        try {
            // Tạo đơn hàng
            if ($order = Orders::create($data)) {
                $token = \Str::random(40);

                // Thêm chi tiết đơn hàng và trừ số lượng trong kho
                foreach ($auth->carts as $cart) {
                    $car = $cart->car;

                    // Lấy thông tin số lượng trong bảng inventory
                    $inventory = $car->inventory;

                    // Kiểm tra số lượng trong kho
                    if ($inventory->quantity < $cart->quantity) {
                        return redirect()->route('cart.index')->with('no', 'Sản phẩm ' . $car->name . ' không đủ số lượng trong kho!');
                    }

                    // Trừ số lượng trong kho
                    $inventory->decrement('quantity', $cart->quantity);

                    // Lấy giá sale nếu có, nếu không thì dùng giá gốc
                    if (isset($car->sale_price) && $car->sale_price > 0) {
                        $unit_price = $car->price - ($car->price * $car->sale_price / 100);
                    } else {
                        $unit_price = $car->price; // Nếu không có giảm giá, giữ nguyên giá gốc
                    }

                    // Thêm chi tiết đơn hàng
                    $data1 = [
                        'order_id' => $order->id,
                        'car_id' => $cart->car_id,
                        'unit_price' => $unit_price,
                        'quantity' => $cart->quantity
                    ];
                    Order_details::create($data1);
                }

                // Lưu phương thức thanh toán
                $paymentData = [
                    'order_id' => $order->id,
                    'payment_method' => $request->payment_method,
                    'status' => 'Pending',
                    'payment_date' => now(),
                    'amount' => $auth->carts->sum(fn($cart) => $cart->price * $cart->quantity),
                ];
                Payments::create($paymentData);

                // Gửi Email xác nhận đơn hàng
                $order->token = $token;
                $order->save();
                Mail::to($auth->email)->send(new OrderMail($order, $token));

                // Xóa giỏ hàng sau khi đặt hàng thành công
                $auth->carts()->delete();

                return redirect()->route('order.checkout')->with('yes', 'Đã đặt hàng thành công, vui lòng xem Email của bạn!');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('no', 'Đặt hàng không thành công, vui lòng thử lại! ' . $e->getMessage());
        }
    }

    public function verify($token)
    {
        $order = Orders::where('token', $token)->first();
        if ($order) {
            $order->token = NULL;
            $order->status = 1;
            $order->save();

            try {
                Mail::to($order->email)->send(new OrderVerified($order));
            } catch (\Exception $e) {
                \Log::error('Lỗi gửi email: ' . $e->getMessage());
                return response('Đã xác minh đơn hàng, nhưng gửi email thất bại!', 200);
            }

            return response('Đã xác minh đơn hàng thành công!', 200);
        }

        return response('Xác minh đơn hàng không thành công, vui lòng thử lại!', 400);
    }
}
