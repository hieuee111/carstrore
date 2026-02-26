<?php

namespace App\Http\Controllers;

use App\Models\Categories;
use Illuminate\Http\Request;

class CategoriesController extends Controller
{
    public function index()
    {   $user=auth()->user();
        $categories = Categories::all();
        return view('admin.categories.category', compact('categories','user'));
    }

    public function search_category(Request $request)
    {   
        $user=auth()->user();
        $stt = Categories::where('name', 'LIKE', "%" . $request->categoryName . "%");
        $categories = $stt->get();
        $message = null;
        if ($categories->isEmpty()) {
            $message = 'Không tìm thấy đối tượng phù hợp.';
        }
        return view('admin.categories.category', compact('categories', 'message','user'));
    }

    public function create($id = null)
    {   $user=auth()->user();
        $categories = $id == null ? new Categories() : Categories::find($id); // nếu k có id= tạo đối tượng mới, nếu có thì lấy
        return view('admin.categories.category-form', compact('categories','user'));
    }

    public function store(Request $request, $id = null)
    {
        $rules = [
            'name' => 'required',
        ];
        $msg = [
            'name.required' => 'Tên không được để trống!',
        ];

        $categories = $request->validate($rules, $msg);

        if ($id == null) {
            $categories = new Categories();
        } else {
            $categories = Categories::findOrFail($id); //kiểm tra giá trị của id
        }
        $categories->name = $request->name;
        $categories->status = $request->status;
        $categories->descriptions = $request->descriptions;

        $message = "";

        if ($id == null) {
            $categories->save();
            $message = "Tạo mới thành công";
            return redirect()->route('admin.category.create')->with('success', $message);
        } else {
            $categories->update();
            $message = "Cập nhật thành công";
            return redirect()->route('admin.category.index')->with('success', $message);
        }
    }
    //
    public function destroy($id)
    {
        $categories = Categories::findOrFail($id);
        $categories->delete();
        return redirect()->route('admin.category.index')->with('itok', "Đã xóa!!!");
    }
}
