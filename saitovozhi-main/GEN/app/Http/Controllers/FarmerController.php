<?php

namespace App\Http\Controllers;

use App\Models\Farmer;
use Illuminate\Http\Request;

class FarmerController extends Controller
{
    public function index(Request $request)
    {
        $query = Farmer::with('user')
            ->where('is_verified', true);

        if ($request->has('search')) {
            $query->where('farm_name', 'like', '%' . $request->search . '%');
        }

        $farmers = $query->orderBy('rating', 'desc')->paginate(12);

        return view('farmers.index', compact('farmers'));
    }

    public function show(Farmer $farmer)
    {
        $farmer->load('user');
        
        $products = $farmer->products()
            ->with('category')
            ->active()
            ->inStock()
            ->paginate(12);

        return view('farmers.show', compact('farmer', 'products'));
    }

    public function dashboard()
    {
        $farmer = auth()->user()->farmer;
        
        if (!$farmer) {
            return redirect()->route('home')->with('error', 'Фермерский профиль не найден');
        }

        $stats = [
            'total_products' => $farmer->products()->count(),
            'active_products' => $farmer->products()->active()->count(),
            'total_orders' => $farmer->orderItems()->count(),
            'total_revenue' => $farmer->orderItems()->sum('total_price'),
        ];

        $recentOrders = $farmer->orderItems()
            ->with(['order.user', 'product'])
            ->latest()
            ->limit(10)
            ->get();

        return view('farmers.dashboard', compact('farmer', 'stats', 'recentOrders'));
    }
}

