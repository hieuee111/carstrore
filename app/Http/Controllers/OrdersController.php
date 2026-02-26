<?php

namespace App\Http\Controllers;

use App\Models\Orders;
use Illuminate\Http\Request;

class OrdersController extends Controller
{
    public function index()
    {   $user=auth()->user();
        $order = Orders::all();
        $message = null;
        return view('admin.orders.order', compact('order', 'message','user'));
    }

    public function search_order(Request $request)
    {
        // Tạo query cơ bản
        $query = Orders::query();

        // Tìm kiếm theo tên đơn hàng (nếu có)
        if ($request->filled('orderName')) {
            $query->where('name', 'LIKE', "%" . $request->orderName . "%");
        }

        // Tìm kiếm theo mã đơn hàng (nếu có)
        if ($request->filled('orderId')) {
            $query->where('id', $request->orderId);
        }

        // Tìm kiếm theo ngày tạo (nếu có)
        if ($request->filled('startDate') && $request->filled('endDate')) {
            $query->whereBetween('order_date', [
                $request->startDate . ' 00:00:00',
                $request->endDate . ' 23:59:59'
            ]);
        } elseif ($request->filled('startDate')) {
            $query->whereDate('order_date', '>=', $request->startDate);
        } elseif ($request->filled('endDate')) {
            $query->whereDate('order_date', '<=', $request->endDate);
        }

        // Lấy danh sách kết quả
        $order = $query->get();

        // Kiểm tra nếu không tìm thấy
        $message = null;
        if ($order->isEmpty()) {
            $message = 'Không tìm thấy đối tượng phù hợp.';
        }

        return view('admin.orders.order', [
            'order' => $order,
            'message' => $message
        ]);
    }




    public function create($id = null)
    {
        $order = $id == null ? new Orders() : Orders::find($id); // nếu k có id= tạo đối tượng mới, nếu có thì lấy
        return view('admin.orders.order-form', compact('order'));
    }

    public function store(Request $request, $id = null)
    {
        $rules = [
            'name' => 'required',
        ];
        $msg = [
            'name.required' => 'Tên không được để trống!',
        ];

        $order = $request->validate($rules, $msg);

        if ($id == null) {
            $order = new Orders();
        } else {
            $order = Orders::findOrFail($id); //kiểm tra giá trị của id
        }
        $order->id = $request->id;
        $order->name = $request->name;
        $order->order_date = $request->order_date;
        $order->status = $request->status;

        $message = "";

        if ($id == null) {
            $order->save();
            $message = "Tạo mới thành công";
            return redirect()->route('admin.order.create')->with('success', $message);
        } else {
            $order->update();
            $message = "Cập nhật thành công";
            return redirect()->route('admin.order.index')->with('success', $message);
        }
    }
    //
    public function destroy($id)
    {
        $order = Orders::findOrFail($id);
        $order->delete();
        return redirect()->route('admin.order.index')->with('itok', "Đã xóa!!!");
    }
}

