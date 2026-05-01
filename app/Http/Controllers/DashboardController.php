<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\RiceItem;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $totalRiceItems = RiceItem::count();
        
        if ($user->isAdmin()) {
            $totalOrders = Order::count();
            $totalPaid = Payment::where('status', 'paid')->sum('amount');
            $pendingOrders = Order::where('status', 'pending')->count();
            $recentOrders = Order::with(['user', 'payment'])->latest()->take(5)->get();
        } else {
            $totalOrders = Order::where('user_id', $user->id)->count();
            $totalPaid = Payment::whereHas('order', fn($q) => $q->where('user_id', $user->id))
                ->where('status', 'paid')
                ->sum('amount');
            $pendingOrders = Order::where('user_id', $user->id)->where('status', 'pending')->count();
            $recentOrders = Order::where('user_id', $user->id)->with(['payment'])->latest()->take(5)->get();
        }

        return view('dashboard', compact(
            'totalRiceItems',
            'totalOrders',
            'totalPaid',
            'pendingOrders',
            'recentOrders'
        ));
    }
}
