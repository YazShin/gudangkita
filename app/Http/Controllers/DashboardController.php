<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $stats = [];
        $lowStockProducts = [];

        if ($user->role === 'admin' || $user->role === 'manajer') {
            $stats['total_products'] = Product::count();
            $stats['total_users'] = User::count();
            
            // Ambil 5 produk dengan stok terendah (misalnya di bawah 10)
            $lowStockProducts = Product::where('jumlah', '<', 10)->orderBy('jumlah', 'asc')->limit(5)->get();
        }

        if ($user->role === 'staf_gudang') {
            $stats['total_products'] = Product::count();
            
            // Ambil 5 produk dengan stok terendah
            $lowStockProducts = Product::where('jumlah', '<', 10)->orderBy('jumlah', 'asc')->limit(5)->get();
        }

        return view('dashboard', compact('stats', 'lowStockProducts'));
    }
}