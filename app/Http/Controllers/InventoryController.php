<?php

namespace App\Http\Controllers;

use App\Models\Cars;
use App\Models\Inventory;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {  
        $cars = Cars::all();
        $inventory = Inventory::all();
        $message = null;
        $user=auth()->user();
        $lowStockProducts = Inventory::where('quantity', '<', 5)->get();

        // Nếu có sản phẩm cần cảnh báo
        $notification = null;
        if ($lowStockProducts->isNotEmpty()) {
            $notification = 'Cảnh báo: Một số sản phẩm có số lượng tồn kho thấp!';
        }

        return view('admin.inventories.inventory', compact('inventory', 'message', 'lowStockProducts', 'notification','user'));
    }

    public function search_inventory(Request $request)
    {
        $cars = Cars::all();
        // Tạo query cơ bản
        $query = Inventory::query();

        // Tìm kiếm theo tên đơn hàng (nếu có)
        if ($request->filled('inventoryName')) {
            $query->where('name', 'LIKE', "%" . $request->inventoryName . "%");
        }

        if ($request->filled('inventoryLocation')) {
            $query->where('location', 'LIKE', "%" . $request->inventoryLocation . "%");
        }

        // Tìm kiếm theo mã đơn hàng (nếu có)
        if ($request->filled('inventoryId')) {
            $query->where('id', $request->inventoryId);
        }

        // Lấy danh sách kết quả
        $inventory = $query->get();

        // Kiểm tra nếu không tìm thấy
        $message = null;
        if ($inventory->isEmpty()) {
            $message = 'Không tìm thấy đối tượng phù hợp.';
        }

        return view('admin.inventories.inventory', [
            'inventory' => $inventory,
            'message' => $message
        ]);
    }

    public function create($id = null)
    {   $user=auth()->user();
        $cars = Cars::all();
        $inventory = $id == null ? new Inventory() : Inventory::find($id); // nếu k có id= tạo đối tượng mới, nếu có thì lấy
        return view('admin.inventories.inventory-form', compact('inventory', 'cars','user'));
    }

    public function store(Request $request, $id = null)
    {
        $rules = [
            'car_id' => 'required',
        ];
        $msg = [
            'car_id.required' => 'Tên không được để trống!',
        ];

        $inventory = $request->validate($rules, $msg);

        if ($id == null) {
            $inventory = new Inventory();
        } else {
            $inventory = Inventory::findOrFail($id); //kiểm tra giá trị của id
        }
        $inventory->car_id = $request->car_id;
        $inventory->quantity = $request->quantity;
        $inventory->location = $request->location;

        $message = "";

        if ($id == null) {
            $inventory->save();
            $message = "Tạo mới thành công";
            return redirect()->route('admin.inventory.create')->with('success', $message);
        } else {
            $inventory->update();
            $message = "Cập nhật thành công";
            return redirect()->route('admin.inventory.index')->with('success', $message);
        }
    }
    //
    public function destroy($id)
    {
        $inventory = Inventory::findOrFail($id);
        $inventory->delete();
        return redirect()->route('admin.inventory.index')->with('itok', "Đã xóa!!!");
    }
}
