<?php

namespace App\Http\Controllers;

use App\Models\Cars;
use App\Models\Customers;
use App\Models\Inventory;
use App\Models\Order_details;
use App\Models\Orders;
use App\Models\Payments;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $lowStockProducts = Inventory::where('quantity', '<', 5)->get();
        // Nếu có sản phẩm cần cảnh báo
        $notification = null;
        if ($lowStockProducts->isNotEmpty()) {
            $notification = 'Cảnh báo: Một số sản phẩm có số lượng tồn kho thấp!';
        }

        $payments = Payments::all()->map(function ($payments) {
            $payments->payment_date = Carbon::parse($payments->payment_date)->format('d - m - Y');
            $payments->status_text = $payments->status === 'Chưa trả' ? 'Chưa hoàn thành' : 'Đã thanh toán';
            $payments->status_class = $payments->status === 'Chưa trả' ? 'danger' : 'success';
            $payments->status_icon = $payments->status === 'Chưa trả' ? 'times' : 'check';
            return $payments;
        });
        $user=auth()->user();
        $totalCuss = Customers::count();
        $totalCars = Cars::count();
        // $countOrder = Orders::count();
        $dailyOrders = Orders::whereDate('order_date', now()->toDateString())
        ->select(DB::raw('COUNT(*) as daily_total_orders'))
        ->value('daily_total_orders') ?? 0;
        $cuss = Customers::orderBy('id', 'DESC')->get();

        $totalQuantitySold = Order_details::sum('quantity');
        $topSellingCars = Order_details::join('cars', 'order_details.car_id', '=', 'cars.id')
            ->select('cars.name', DB::raw('SUM(order_details.quantity) as total_quantity'))
            ->groupBy('cars.id', 'cars.name')
            ->orderByDesc('total_quantity')
            ->take(5)
            ->get();

        $topSellingCars = $topSellingCars->map(function ($car) use ($totalQuantitySold) {
            $car->percentage = ($car->total_quantity / $totalQuantitySold) * 100;
            return $car;
        });

        $dailyRevenue = Order_details::join('orders', 'order_details.order_id', '=', 'orders.id')
            ->whereDate('orders.order_date', now()->toDateString())
            ->select(DB::raw('SUM(order_details.quantity * order_details.unit_price) as daily_total'))
            ->value('daily_total') ?? 0;

        $selectedYear = $request->yearSelect1 ?? date('Y'); // Lấy năm từ request hoặc mặc định là năm hiện tại
        $totalRevenuePerYear = DB::table('order_details')
        ->join('orders', 'order_details.order_id', '=', 'orders.id')
        ->whereYear('orders.order_date', $selectedYear)
        ->select(DB::raw('SUM(order_details.quantity * order_details.unit_price) as total_revenue'))
        ->first();
        $totalRevenue = $totalRevenuePerYear ? $totalRevenuePerYear->total_revenue : 0;

        $totalOrdersPerYear = DB::table('orders')
        ->whereYear('order_date', $selectedYear)
        ->count(); // Đếm số lượng đơn hàng trong năm đã chọn
        $totalOrders = $totalOrdersPerYear ?? 0;

        return view('admin.index', compact('payments', 'totalCars', 'selectedYear', 'totalRevenue', 'totalCuss', 'dailyOrders', 'totalOrders', 'cuss', 'topSellingCars', 'dailyRevenue', 'lowStockProducts', 'notification','user'));
    }

    public function login()
    {
        return view('admin.login');
    }
    public function check_login()
    {
        request()->validate([
            'email' => 'required|email|exists:users',
            'password' => 'required',
        ]);
        $data = request()->all('email', 'password');
        if (auth()->attempt($data)) {
            return redirect()->route('admin.index');
        } else {
            return redirect()->route('admin.login')->with('err', 'Sai tài khoản hoặc mật khẩu');
        }
    }

    public function logout()
    {
        Auth::logout(); // Hủy phiên đăng nhập
        return redirect()->route('admin.login');
    }

    public function register()
    {
        return view('admin.register');
    }

    public function check_register(Request $request)
    {
        request()->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required',
        ]);
        $data = request()->all('email', 'name');
        $data['password'] = bcrypt(request('password'));
        User::create($data);
        return redirect()->route('admin.login'); {
            $msg = "";
            try {
                $user = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make($request->password)
                ]);
                $msg = 'Đăng ký thành công';
            } catch (\Throwable $th) {
                $msg = 'Đăng ký THẤT BẠI';
            }

            return redirect()->route('admin.login')->with('msg', $msg);
        }
    }

    // public function getChartData()
    // {
    //     $allMonths = [
    //         'Tháng 1',
    //         'Tháng 2',
    //         'Tháng 3',
    //         'Tháng 4',
    //         'Tháng 5',
    //         'Tháng 6',
    //         'Tháng 7',
    //         'Tháng 8',
    //         'Tháng 9',
    //         'Tháng 10',
    //         'Tháng 11',
    //         'Tháng 12'
    //     ];

    //     // Lấy số xe bán được theo tháng
    //     $salesData = Order_details::select(
    //         DB::raw('MONTH(orders.order_date) as month'),
    //         DB::raw('SUM(order_details.quantity) as total_sales')
    //     )
    //         ->join('orders', 'order_details.order_id', '=', 'orders.id')
    //         ->whereYear('orders.order_date', 2024)
    //         ->groupBy(DB::raw('MONTH(orders.order_date)'))
    //         ->get();

    //     // Lấy số đơn hàng theo tháng
    //     $orderData = Orders::select(
    //         DB::raw('MONTH(order_date) as month'),
    //         DB::raw('COUNT(*) as total_orders')
    //     )
    //         ->whereYear('order_date', 2024)
    //         ->groupBy(DB::raw('MONTH(order_date)'))
    //         ->get();

    //     // Lấy doanh thu theo tháng
    //     $revenueData = Order_details::select(
    //         DB::raw('MONTH(orders.order_date) as month'),
    //         DB::raw('SUM(order_details.quantity * order_details.unit_price) as total_revenue')
    //     )
    //         ->join('orders', 'order_details.order_id', '=', 'orders.id')
    //         ->whereYear('orders.order_date', 2024)
    //         ->groupBy(DB::raw('MONTH(orders.order_date)'))
    //         ->get();

    //     // Khởi tạo mảng dữ liệu mặc định
    //     $salesQuantities = array_fill(0, 12, 0);    // Xe bán được
    //     $orderQuantities = array_fill(0, 12, 0);    // Đơn hàng
    //     $revenues = array_fill(0, 12, 0);           // Doanh thu

    //     // Cập nhật dữ liệu bán hàng
    //     foreach ($salesData as $data) {
    //         $salesQuantities[$data->month - 1] = (int) $data->total_sales;
    //     }

    //     // Cập nhật dữ liệu đơn hàng
    //     foreach ($orderData as $data) {
    //         $orderQuantities[$data->month - 1] = (int) $data->total_orders;
    //     }

    //     // Cập nhật dữ liệu doanh thu
    //     foreach ($revenueData as $data) {
    //         $revenues[$data->month - 1] = (float) $data->total_revenue / 1_000_000; // Đơn vị: triệu
    //     }

    //     // Trả về dữ liệu JSON
    //     return response()->json([
    //         'months' => $allMonths,
    //         'salesData' => $salesQuantities,
    //         'orderData' => $orderQuantities,
    //         'revenueData' => $revenues,
    //     ]);
    // }

    public function getChartData(Request $request)
    {
        $year = $request->input('year', date('Y')); // Nếu không có 'year' trong request thì mặc định là năm hiện tại
        $allMonths = [
            'Tháng 1',
            'Tháng 2',
            'Tháng 3',
            'Tháng 4',
            'Tháng 5',
            'Tháng 6',
            'Tháng 7',
            'Tháng 8',
            'Tháng 9',
            'Tháng 10',
            'Tháng 11',
            'Tháng 12'
        ];

        // Lấy số xe bán được theo tháng cho năm được cung cấp
        $salesData = Order_details::select(
            DB::raw('MONTH(orders.order_date) as month'),
            DB::raw('SUM(order_details.quantity) as total_sales')
        )
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->whereYear('orders.order_date', $year)
            ->groupBy(DB::raw('MONTH(orders.order_date)'))
            ->get();

        // Lấy số đơn hàng theo tháng cho năm được cung cấp
        $orderData = Orders::select(
            DB::raw('MONTH(order_date) as month'),
            DB::raw('COUNT(*) as total_orders')
        )
            ->whereYear('order_date', $year)
            ->groupBy(DB::raw('MONTH(order_date)'))
            ->get();

        // Lấy doanh thu theo tháng cho năm được cung cấp
        $revenueData = Order_details::select(
            DB::raw('MONTH(orders.order_date) as month'),
            DB::raw('SUM(order_details.quantity * order_details.unit_price) as total_revenue')
        )
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->whereYear('orders.order_date', $year)
            ->groupBy(DB::raw('MONTH(orders.order_date)'))
            ->get();

        // Khởi tạo mảng dữ liệu mặc định
        $salesQuantities = array_fill(0, 12, 0);    // Xe bán được
        $orderQuantities = array_fill(0, 12, 0);    // Đơn hàng
        $revenues = array_fill(0, 12, 0);           // Doanh thu

        // Cập nhật dữ liệu bán hàng
        foreach ($salesData as $data) {
            $salesQuantities[$data->month - 1] = (int) $data->total_sales;
        }

        // Cập nhật dữ liệu đơn hàng
        foreach ($orderData as $data) {
            $orderQuantities[$data->month - 1] = (int) $data->total_orders;
        }

        // Cập nhật dữ liệu doanh thu
        foreach ($revenueData as $data) {
            $revenues[$data->month - 1] = (float) $data->total_revenue / 1_000_000; // Đơn vị: triệu
        }

        // Trả về dữ liệu JSON
        return response()->json([
            'months' => $allMonths,
            'salesData' => $salesQuantities,
            'orderData' => $orderQuantities,
            'revenueData' => $revenues,
        ]);
    }

}
