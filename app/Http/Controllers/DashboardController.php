<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $totalProducts = Product::where('user_id', $user->id)->count();
        $products = Product::where('user_id', $user->id)->latest()->take(5)->get();
        
        return view('dashboard', compact('user', 'totalProducts', 'products'));
    }
}