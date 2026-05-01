<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $query = Payment::with('order.user');
        
        if (!auth()->user()->isAdmin()) {
            $query->whereHas('order', fn($q) => $q->where('user_id', auth()->id()));
        }

        $payments = $query->latest()->get();
        return view('payments.index', compact('payments'));
    }

    public function create(Order $order)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        if ($order->payment && $order->payment->status === 'paid') {
            return redirect()->route('payments.index')->with('error', 'This order is already paid.');
        }

        $order->load('items.riceItem');
        return view('payments.create', compact('order'));
    }

    public function store(Request $request, Order $order)
    {
        $request->validate([
            'payment_method' => 'required|in:cash,gcash,bank_transfer',
        ]);

        if ($order->payment) {
            $order->payment->update([
                'amount' => $order->total_amount,
                'payment_method' => $request->payment_method,
                'status' => 'paid',
                'paid_at' => now(),
            ]);
        } else {
            Payment::create([
                'order_id' => $order->id,
                'amount' => $order->total_amount,
                'payment_method' => $request->payment_method,
                'status' => 'paid',
                'paid_at' => now(),
            ]);
        }

        $order->update(['status' => 'completed']);

        return redirect()->route('payments.index')->with('success', 'Payment processed successfully.');
    }

    public function markUnpaid(Payment $payment)
    {
        $payment->update([
            'status' => 'unpaid',
            'paid_at' => null,
        ]);

        $payment->order->update(['status' => 'pending']);

        return redirect()->route('payments.index')->with('success', 'Payment status updated to unpaid.');
    }
}
