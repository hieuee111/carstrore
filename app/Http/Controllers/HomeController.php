<?php

namespace App\Http\Controllers;

use App\Models\Cars;
use App\Models\Customers;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class HomeController extends Controller
{
    //
    public function index()
    {
        $cuss = Customers::all();
        $cars = Cars::all();
        return view('home', compact('cuss', 'cars'));
    }

    public function about()
    {
        return view('about');
    }

    public function services()
    {
        return view('services');
    }

    public function pricing()
    {
        return view('pricing');
    }

    public function blog()
    {
        return view('blog');
    }

    public function contact()
    {
        return view('contact');
    }

    public function car_detail($car_id)
    {
        $car = Cars::with(['reviews.customer', 'color'])->findOrFail($car_id);
        $countReview = $car->reviews->count();
        $countFiveStarReviews = $car->reviews->where('rating', 5)->count();
        $countFourStarReviews = $car->reviews->where('rating', 4)->count();
        $countThreeStarReviews = $car->reviews->where('rating', 3)->count();
        $countTwoStarReviews = $car->reviews->where('rating', 2)->count();
        $countOneStarReviews = $car->reviews->where('rating', 1)->count();
        return view('cars.car-detail', compact(
            'car',
            'countReview',
            'countFiveStarReviews',
            'countFourStarReviews',
            'countThreeStarReviews',
            'countTwoStarReviews',
            'countOneStarReviews'
        ));
        
    }


    public function cart()
    {
        return view('cart');
    }
}
