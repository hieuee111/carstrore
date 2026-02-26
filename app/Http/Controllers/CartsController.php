<?php

namespace App\Http\Controllers;

use App\Models\Cars;
use App\Models\Carts;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartsController extends Controller
{
    public function index()
    {   $user=auth()->user();
        $carts = Carts::where('customer_id', auth('account')->id())->get();

        $totalAmount = $carts->sum(function ($cart) {
            return $cart->quantity * $cart->price;
        });

        return view('cart', compact('carts', 'totalAmount','user'));
    }

    public function add(Cars $car, Request $request)
    {
        $quantity = $request->quantity ? floor($request->quantity) : 1;
        $cus_id = auth('account')->id();
        $existingCart = Carts::where(['customer_id' => $cus_id, 'car_id' => $car->id])->first();
        if ($existingCart) {
            Carts::where(['customer_id' => $cus_id, 'car_id' => $car->id])->increment('quantity', $quantity);
            return redirect()->route('cart.index')->with('yes', 'Số lượng ô tô trong giỏ hàng đã được cập nhật!');
        } else {
            $data = [
                'customer_id' => auth('account')->id(),
                'car_id' => $car->id,
                'price' => $car->sale_price ? $car->price - ($car->price * $car->sale_price / 100) : $car->price,
                'quantity' => $quantity
            ];

            if (Carts::create($data)) {
                return redirect()->back()->with('yes', 'Thêm ô tô thành công!');
            }
        }

        return redirect()->back()->with('no', 'Có lỗi xảy ra, không thêm được ô tô, vui lòng thử lại!');
    }

    public function add09(Cars $car, Request $request)
    {
        $quantity = $request->quantity ? floor($request->quantity) : 1;
        $cus_id = auth('account')->id();
        $existingCart = Carts::where(['customer_id' => $cus_id, 'car_id' => $car->id])->first();
        if ($existingCart) {
            Carts::where(['customer_id' => $cus_id, 'car_id' => $car->id])->increment('quantity', $quantity);
            return redirect()->route('cart.index')->with('yes', 'Số lượng ô tô trong giỏ hàng đã được cập nhật!');
        } else {
            $data = [
                'customer_id' => auth('account')->id(),
                'car_id' => $car->id,
                'price' => $car->sale_price ? $car->price - ($car->price * $car->sale_price / 100) : $car->price,
                'quantity' => $quantity
            ];

            if (Carts::create($data)) {
                return redirect()->route('cart.index');
            }
        }

        return redirect()->back()->with('no', 'Có lỗi xảy ra, không thêm được ô tô, vui lòng thử lại!');
    }

    public function update(Cars $car, Request $request)
    {
        $quantity = $request->quantity ? floor($request->quantity) : 1;
        $cus_id = auth('account')->id();

        // Tìm bản ghi giỏ hàng
        $cart = Carts::where([
            'customer_id' => $cus_id,
            'car_id' => $car->id
        ])->first();

        if (!$cart) {
            return redirect()->route('cart.index')->with('no', 'Không tìm thấy sản phẩm trong giỏ hàng.');
        }

        $action = $request->input('action');
        $currentCartQuantity = $cart->quantity;
        $inventoryQuantity = $car->inventory->quantity ?? 0; // Lấy số lượng từ kho

        if ($action === 'increase') {
            // Kiểm tra nếu số lượng vượt quá kho
            if ($inventoryQuantity < $currentCartQuantity + 1) {
                return redirect()->route('cart.index')->with('no', 'Không đủ xe trong kho.');
            }
            $newQuantity = $currentCartQuantity + 1;
        } elseif ($action === 'decrease') {
            // Đảm bảo số lượng tối thiểu là 1
            $newQuantity = max(1, $currentCartQuantity - 1);
        } else {
            return redirect()->route('cart.index')->with('no', 'Hành động không hợp lệ.');
        }

        // Cập nhật số lượng trong giỏ hàng
        // $cart->update(['quantity' => $newQuantity]);
        Carts::where([
            'customer_id' => $cus_id,
            'car_id' => $car->id
        ])->update([
            'quantity' => $newQuantity
        ]);

        return redirect()->route('cart.index')->with('yes', 'Cập nhật số lượng thành công!');
    }


    public function delete($car_id)
    {
        $cus_id = auth('account')->id();
        Carts::where(['customer_id' => $cus_id, 'car_id' => $car_id])->delete();
        return redirect()->back()->with('yes', 'Xóa thành công!');
    }

    // public function updateAjax(Request $request)
    // {
    //     $cus_id = auth('account')->id();
    //     $car_id = $request->input('car_id');
    //     $action = $request->input('action');

    //     $cart = Carts::where(['customer_id' => $cus_id, 'car_id' => $car_id])->first();

    //     if (!$cart) {
    //         return response()->json(['success' => false, 'message' => 'Không tìm thấy sản phẩm.']);
    //     }

    //     $newQuantity = $cart->quantity;
    //     if ($action === 'increase') {
    //         $newQuantity++;
    //     } elseif ($action === 'decrease') {
    //         $newQuantity = max(1, $newQuantity - 1);
    //     }

    //     $cart->update(['quantity' => $newQuantity]);

    //     $totalAmount = Carts::where('customer_id', $cus_id)->sum(DB::raw('quantity * price'));

    //     return response()->json([
    //         'success' => true,
    //         'total_price' => number_format($totalAmount)
    //     ]);
    // }

    // public function deleteAjax($car_id)
    // {
    //     $cus_id = auth('account')->id();

    //     Carts::where(['customer_id' => $cus_id, 'car_id' => $car_id])->delete();

    //     $totalAmount = Carts::where('customer_id', $cus_id)->sum(DB::raw('quantity * price'));

    //     return response()->json([
    //         'success' => true,
    //         'total_price' => number_format($totalAmount)
    //     ]);
    // }


    public function clear()
    {
        $cus_id = auth('account')->id();
        Carts::where(['customer_id' => $cus_id])->delete();
        return redirect()->back()->with('yes', 'Xóa tất cả sản phẩm khỏi giỏ hàng thành công!');
    }
}
