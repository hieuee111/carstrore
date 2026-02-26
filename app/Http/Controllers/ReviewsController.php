<?php

namespace App\Http\Controllers;

use App\Models\Cars;
use App\Models\Reviews;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReviewsController extends Controller
{
    // public function store(Request $request, $car_id, $customer_id)
    // {
    //     $validated = $request->validate([
    //         'rating' => 'required|integer|min:1|max:5',
    //         'comment' => 'nullable|string|max:1000',
    //     ]);

    //     Reviews::create([
    //         'car_id' => $car_id,
    //         'customer_id' => auth('account')->id(), // Lưu customer_id từ route
    //         'rating' => $validated['rating'],
    //         'comment' => $validated['comment'],
    //         'review_date' => now(),
    //     ]);

    //     return redirect()->route('reviews.index', ['car_id' => $car_id, 'customer_id' => $customer_id])
    //         ->with('success', 'Đánh giá đã được thêm.');
    // }

    // // Lấy danh sách đánh giá
    // // public function index($carId)
    // // {
    // //     $countReview = Reviews::where('car_id', $carId)->count();
    // //     $countReviewOneStar = Reviews::where('car_id', $carId)->where('rating', '=', 1)->count();
    // //     $countReviewTwoStar = Reviews::where('car_id', $carId)->where('rating', '=', 2)->count();
    // //     $countReviewThreeStar = Reviews::where('car_id', $carId)->where('rating', '=', 3)->count();
    // //     $countReviewFourStar = Reviews::where('car_id', $carId)->where('rating', '=', 4)->count();
    // //     $countReviewFiveStar = Reviews::where('car_id', $carId)->where('rating', '=', 5)->count();
    // //     $auth = auth('account')->user();
    // //     $authCreatedAt = Carbon::parse($auth->review_date)->format('d - m - Y');
    // //     $car = Cars::with('reviews.customer')->findOrFail($carId);
    // //     return view('cars.car-detail', compact('car', 'authCreatedAt', 'countReview', 'countReviewOneStar', 'countReviewTwoStar', 'countReviewThreeStar', 'countReviewFourStar', 'countReviewFiveStar'));
    // // }
    public function store(Request $request, $car_id)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        Reviews::create([
            'car_id' => $car_id,
            'customer_id' => auth('account')->id(),
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
            'review_date' => now(),
        ]);

        return redirect()->route('car-detail', ['car_id' => $car_id])
        ->with('success', 'Đánh giá đã được thêm.');
    }
    
}
