<?php
// app/Http/Controllers/DashboardController.php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\RiceProduct;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOrders = Order::count();
        $totalRevenue = Payment::where('payment_status', 'paid')->sum('amount_paid');
        $totalProducts = RiceProduct::count();
        $lowStockProducts = RiceProduct::where('stock_quantity', '<', 10)->count();
        
        $recentOrders = Order::with('user')->latest()->take(5)->get();
        $recentPayments = Payment::with('order')->latest()->take(5)->get();
        
        return view('dashboard', compact(
            'totalOrders', 'totalRevenue', 'totalProducts', 
            'lowStockProducts', 'recentOrders', 'recentPayments'
        ));
    }
}