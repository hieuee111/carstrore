<?php

namespace App\Http\Controllers;

use App\Models\Brands;
use Illuminate\Http\Request;

class BrandsController extends Controller
{
    public function index()
    {   $user=auth()->user();
        $brad = Brands::all();
        return view('admin.brands.brand', compact('brad','user'));
    }

    public function search_brand(Request $request)
    {   
        $user=auth()->user();
        $stt = Brands::where('name', 'LIKE', "%" . $request->brandName . "%");
        $brad = $stt->get();
        $message = null;
        if ($brad->isEmpty()) {
            $message = 'Không tìm thấy đối tượng phù hợp.';
        }
        return view('admin.brands.brand', compact('brad', 'message','user'));
    }

    public function create($id = null)
    {   
        $user=auth()->user();
        $brad = $id == null ? new Brands() : Brands::find($id); // nếu k có id= tạo đối tượng mới, nếu có thì lấy
        return view('admin.brands.brand-form', compact('brad','user'));
    }

    public function store(Request $request, $id = null)
    {
        $rules = [
            'name' => 'required',
        ];
        $msg = [
            'name.required' => 'Tên không được để trống!',
        ];

        $brad = $request->validate($rules, $msg);

        if ($id == null) {
            $brad = new Brands();
        } else {
            $brad = Brands::findOrFail($id); //kiểm tra giá trị của id
        }
        $brad->name = $request->name;
        $brad->descriptions = $request->descriptions;

        $message = "";

        if ($id == null) {
            $brad->save();
            $message = "Tạo mới thành công";
            return redirect()->route('admin.brandcar.create')->with('success', $message);
        } else {
            $brad->update();
            $message = "Cập nhật thành công";
            return redirect()->route('admin.brandcar.index')->with('success', $message);
        }
    }
    //
    public function destroy($id)
    {
        $brad = Brands::findOrFail($id);
        $brad->delete();
        return redirect()->route('admin.brandcar.index')->with('itok', "Đã xóa!!!");
    }
}
