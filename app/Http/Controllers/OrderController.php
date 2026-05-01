<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\RiceItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $query = Order::with(['items.riceItem', 'payment', 'user']);
        
        if (!auth()->user()->isAdmin()) {
            $query->where('user_id', auth()->id());
        }

        $orders = $query->latest()->get();
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $riceItems = RiceItem::where('stock_quantity', '>', 0)->get();
        return view('orders.create', compact('riceItems'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.rice_item_id' => 'required|exists:rice_items,id',
            'items.*.quantity' => 'required|numeric|min:0.1',
        ]);

        DB::transaction(function () use ($request) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'total_amount' => 0,
                'status' => 'pending',
            ]);

            $totalAmount = 0;

            foreach ($request->items as $item) {
                $riceItem = RiceItem::findOrFail($item['rice_item_id']);

                if ($riceItem->stock_quantity < $item['quantity']) {
                    throw new \Exception("Insufficient stock for {$riceItem->name}. Available: {$riceItem->stock_quantity} kg");
                }

                $totalPrice = $item['quantity'] * $riceItem->price_per_kg;

                OrderItem::create([
                    'order_id' => $order->id,
                    'rice_item_id' => $riceItem->id,
                    'quantity' => $item['quantity'],
                    'price_per_kg' => $riceItem->price_per_kg,
                    'total_price' => $totalPrice,
                ]);

                // Deduct stock
                $riceItem->decrement('stock_quantity', $item['quantity']);

                $totalAmount += $totalPrice;
            }

            $order->update(['total_amount' => $totalAmount]);
        });

        return redirect()->route('orders.index')->with('success', 'Order created successfully.');
    }

    public function show(Order $order)
    {
        if (!auth()->user()->isAdmin() && $order->user_id !== auth()->id()) {
            abort(403);
        }
        
        $order->load(['items.riceItem', 'payment', 'user']);
        return view('orders.show', compact('order'));
    }

    public function destroy(Order $order)
    {
        if (!auth()->user()->isAdmin() && $order->user_id !== auth()->id()) {
            abort(403);
        }
        DB::transaction(function () use ($order) {
            // Restore stock
            foreach ($order->items as $item) {
                $item->riceItem->increment('stock_quantity', $item->quantity);
            }

            $order->delete();
        });

        return redirect()->route('orders.index')->with('success', 'Order deleted successfully.');
    }
}
