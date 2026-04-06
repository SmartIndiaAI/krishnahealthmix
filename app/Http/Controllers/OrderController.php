<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class OrderController extends Controller
{
    public function show(Order $order)
    {
        // For testing, we allow admins to see any order, or the user who owns it
        if((Auth::user()?->role === 'admin') || $order->user_id == Auth::id()) {
            return view('orders.show', compact('order'));
        }
        return redirect('/');
    }

    public function index()
    {
        $orders = Order::where('user_id', Auth::id())->latest()->get();
        return view('orders.index', compact('orders'));
    }
}
