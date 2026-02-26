<?php

namespace App\Http\Controllers;

use App\Models\Brands;
use App\Models\Cars;
use App\Models\Categories;
use App\Models\Colors;
use Database\Factories\CategoriesFactory;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;

class CarsController extends Controller
{
    public function index()
    {   
        $user=auth()->user();
        $brands = Brands::all();
        $categories = Categories::all();
        $cars = Cars::with('brand')->paginate(12);
        foreach ($cars as $car) {
            if (isset($car->sale_price) && $car->sale_price > 0) {
                $car->sale_price = $car->price - ($car->price * $car->sale_price / 100);
            } else {
                $car->sale_price = $car->price; // Nếu không có giảm giá, giữ nguyên giá gốc
            }
        }
        $message = "Tất cả sản phẩm của chúng tôi";
        return view('cars.car', compact('cars', 'brands', 'categories', 'message','user'));
    }

    public function search(Request $request, $brand_id = null)
    {   $user=auth()->user();
        $brands = Brands::all();
        $categories = Categories::all();
        $query = Cars::query();

        // Điều kiện lọc theo hãng xe
        // if (!is_null($brand_id)) {
        //     $query->where('brand_id', $brand_id);
        // }
        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }

        // Điều kiện lọc theo tên xe
        if ($request->filled('SearchName')) {
            $query->where('name', 'LIKE', "%" . $request->SearchName . "%");
        }

        // Điều kiện lọc theo phân khúc giá
        if ($request->filled('price_segment')) {
            switch ($request->price_segment) {
                case '1':
                    $query->whereBetween('price', [300000000, 500000000]);
                    break;
                case '2':
                    $query->whereBetween('price', [500000001, 1000000000]);
                    break;
                case '3':
                    $query->whereBetween('price', [1000000001, 3000000000]);
                    break;
                case '4':
                    $query->whereBetween('price', [3000000000, 5000000000]);
                    break;
                case '5':
                    $query->where('price', '>=', 5000000001);
                    break;
                default:
                    break;
            }
        }

        // Điều kiện lọc theo loại xe
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // dd($query->toSql(), $query->getBindings());
        // dd($request->all());

        // Lấy danh sách xe
        $cars = $query->paginate(12);

        // Cập nhật giá khuyến mãi (sale_price)
        foreach ($cars as $car) {
            if (isset($car->sale_price) && $car->sale_price > 0) {
                $car->sale_price = $car->price - ($car->price * $car->sale_price / 100);
            } else {
                $car->sale_price = $car->price; // Nếu không có giảm giá, giữ nguyên giá gốc
            }
        }

        // Xử lý thông báo
        if ($cars->isEmpty()) {
            $message = "Không có sản phẩm nào phù hợp với tìm kiếm.";
        } elseif (!is_null($brand_id)) {
            $brand = Brands::find($brand_id);
            $message = "Tất cả sản phẩm của " . ($brand ? $brand->name : "một hãng không xác định");
        } else {
            $message = "Kết quả tìm kiếm";
        }

        return view('cars.car', compact('cars', 'brands', 'categories', 'message','user'));
    }


    //--------------------------------------------------------------------
    public function car()
    {   
        $user=auth()->user();
        $brands = Brands::all();
        $categories = Categories::all();
        $cars = Cars::all();
        $message = null;
        return view('admin.cars.car', compact('cars', 'brands', 'categories', 'message','user'));
    }

    public function search_car(Request $request)
    {
        // Tạo query cơ bản
        $user = auth()->user();
        $brands = Brands::all();
        $categories = Categories::all();
        $query = Cars::query();

        // Tìm kiếm theo tên đơn hàng (nếu có)
        if ($request->filled('carName')) {
            $query->where('name', 'LIKE', "%" . $request->carName . "%");
        }
        // Tìm kiếm theo hãng xe (nếu có)
        if ($request->filled('brand_idSearch')) {
            $query->where('brand_id', $request->brand_id);
        }

        // Kiểm tra trạng thái còn hàng/hết hàng (nếu có)
        if ($request->filled('availabilitySearch')) {
            $query->where('availability', $request->availability);
        }
        // Lấy danh sách kết quả
        $cars = $query->get();

        // Kiểm tra nếu không tìm thấy
        $message = null;
        if ($cars->isEmpty()) {
            $message = 'Không tìm thấy đối tượng phù hợp.';
        }

        return view('admin.cars.car', compact('cars', 'brands', 'categories', 'message','user'));
    }

    public function create($id = null)
    {
        $user = auth()->user();
        $brands = Brands::all();
        $colors = Colors::all();
        $categories = Categories::all();
        $cars = $id == null ? new Cars() : Cars::find($id); // nếu k có id= tạo đối tượng mới, nếu có thì lấy
        return view('admin.cars.car-form', compact('cars', 'brands', 'categories', 'colors','user'));
    }

    public function store(Request $request, $id = null)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'brand_id' => 'required|exists:brands,id',
            'category_id' => 'required|exists:categories,id',
            'year' => 'required|integer|min:1900|max:' . now()->year,
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0', // Giảm giá phải nhỏ hơn giá gốc
            // 'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            // 'color_id' => 'required|exists:colors,id',
            'availability' => 'nullable|boolean', // Trạng thái còn hàng hoặc hết hàng
            // 'descriptions' => 'nullable|string|max:5000',
        ];
        $msg = [
            'name.required' => 'Vui lòng nhập tên xe.',
            'brand_id.required' => 'Vui lòng chọn hãng xe.',
            'brand_id.exists' => 'Hãng xe không tồn tại.',
            'category_id.required' => 'Vui lòng chọn kiểu xe.',
            'category_id.exists' => 'Kiểu xe không tồn tại.',
            'year.required' => 'Vui lòng nhập năm sản xuất.',
            'year.integer' => 'Năm sản xuất phải là số.',
            'year.min' => 'Năm sản xuất không hợp lệ.',
            'year.max' => 'Năm sản xuất không thể lớn hơn năm hiện tại.',
            'price.required' => 'Vui lòng nhập giá xe.',
            'price.numeric' => 'Giá xe phải là số.',
            'price.min' => 'Giá xe không thể nhỏ hơn 0.',
            'sale_price.numeric' => 'Giảm giá phải là số.',
            'sale_price.lt' => 'Giảm giá phải nhỏ hơn giá gốc.',
            'image.image' => 'Ảnh phải là định dạng hợp lệ.',
            'image.mimes' => 'Ảnh phải có định dạng: jpeg, png, jpg, gif.',
            'image.max' => 'Ảnh không được lớn hơn 2MB.',
            'color_id.required' => 'Vui lòng chọn màu xe.',
            'color_id.exists' => 'Màu xe không tồn tại.',
            'descriptions.string' => 'Mô tả phải là văn bản.',
            'descriptions.max' => 'Mô tả không được dài quá 5000 ký tự.',
        ];

        $cars = $request->validate($rules, $msg);

        if ($id == null) {
            $cars = new Cars();
        } else {
            $cars = Cars::findOrFail($id); //kiểm tra giá trị của id
        }

        $cars->name = $request->name;
        $cars->brand_id = $request->brand_id;
        $cars->category_id = $request->category_id;
        $cars->year = $request->year;
        $cars->price = $request->price;
        $cars->sale_price = $request->sale_price;
        $cars->color_id = $request->color_id;
        $cars->availability = $request->has('availability') ? false : true;
        $cars->descriptions = $request->descriptions;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $path = $file->store('cars', 'public');
            $cars->image = $path; // Lưu đường dẫn vào cơ sở dữ liệu
        }

        $message = "";

        if ($id == null) {
            $cars->save();
            $message = "Tạo mới thành công";
        } else {
            $cars->update();
            $message = "Cập nhật thành công";
        }
        return redirect()->route('admin.car.index')->with('success', $message);
    }

    public function destroy($id)
    {
        $cars = Cars::findOrFail($id);
        $cars->delete();

        return redirect()->route('admin.car.index')->with('itok', "Đã xóa!!!");
    }
}
