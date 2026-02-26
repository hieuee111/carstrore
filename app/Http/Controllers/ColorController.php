<?php

namespace App\Http\Controllers;

use App\Models\Colors;
use Illuminate\Http\Request;

class ColorController extends Controller
{
    public function index()
    {   $user=auth()->user();
        $color = Colors::all();
        $message = null;
        return view('admin.colors.color', compact('color', 'message','user'));
    }

    public function search_color(Request $request)
    {   
        $user=auth()->user();
        $stt = Colors::where('name', 'LIKE', "%" . $request->colorName . "%");
        $color = $stt->get();

        $message = null;
        if ($color->isEmpty()) {
            $message = 'Không tìm thấy đối tượng phù hợp.';
        }

        return view('admin.colors.color', compact('color', 'message','user'));
    }



    public function create($id = null)
    {   
        $user=auth()->user();
        $color = $id == null ? new Colors() : Colors::find($id); // nếu k có id= tạo đối tượng mới, nếu có thì lấy
        return view('admin.colors.color-form', compact('color','user'));
    }

    public function store(Request $request, $id = null)
    {
        $rules = [
            'name' => 'required',
        ];
        $msg = [
            'name.required' => 'Tên không được để trống!',
        ];

        $color = $request->validate($rules, $msg);

        if ($id == null) {
            $color = new Colors();
        } else {
            $color = Colors::findOrFail($id); //kiểm tra giá trị của id
        }
        $color->name = $request->name;
        $color->hex_code = $request->hex_code;
        $color->is_active = $request->is_active;

        $message = "";

        if ($id == null) {
            $color->save();
            $message = "Tạo mới thành công";
            return redirect()->route('admin.color.create')->with('success', $message);
        } else {
            $color->update();
            $message = "Cập nhật thành công";
            return redirect()->route('admin.color.index')->with('success', $message);
        }
    }
    //
    public function destroy($id)
    {
        $color = Colors::findOrFail($id);
        $color->delete();
        return redirect()->route('admin.color.index')->with('itok', "Đã xóa!!!");
    }
}
