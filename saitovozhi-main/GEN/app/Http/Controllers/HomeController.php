<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Farmer;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::with(['farmer.user', 'category'])
            ->active()
            ->featured()
            ->inStock()
            ->limit(8)
            ->get();

        $categories = Category::active()->get();

        $featuredFarmers = Farmer::with('user')
            ->where('is_verified', true)
            ->orderBy('rating', 'desc')
            ->limit(3)
            ->get();

        return view('home', compact('featuredProducts', 'categories', 'featuredFarmers'));
    }
}

