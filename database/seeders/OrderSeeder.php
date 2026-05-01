<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\RiceItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        $riceItems = RiceItem::all();

        if (!$user || $riceItems->isEmpty()) {
            return;
        }

        // Order 1 - Paid
        $order1 = Order::create([
            'user_id' => $user->id,
            'total_amount' => 0,
            'status' => 'completed',
        ]);

        $item1 = $riceItems->where('name', 'Jasmine Rice')->first();
        $item2 = $riceItems->where('name', 'Sinandomeng Rice')->first();

        $qty1 = 10;
        $qty2 = 25;

        OrderItem::create([
            'order_id' => $order1->id,
            'rice_item_id' => $item1->id,
            'quantity' => $qty1,
            'price_per_kg' => $item1->price_per_kg,
            'total_price' => $qty1 * $item1->price_per_kg,
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'rice_item_id' => $item2->id,
            'quantity' => $qty2,
            'price_per_kg' => $item2->price_per_kg,
            'total_price' => $qty2 * $item2->price_per_kg,
        ]);

        $total1 = ($qty1 * $item1->price_per_kg) + ($qty2 * $item2->price_per_kg);
        $order1->update(['total_amount' => $total1]);

        $item1->decrement('stock_quantity', $qty1);
        $item2->decrement('stock_quantity', $qty2);

        Payment::create([
            'order_id' => $order1->id,
            'amount' => $total1,
            'payment_method' => 'cash',
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        // Order 2 - Unpaid/Pending
        $order2 = Order::create([
            'user_id' => $user->id,
            'total_amount' => 0,
            'status' => 'pending',
        ]);

        $item3 = $riceItems->where('name', 'Dinorado Rice')->first();
        $qty3 = 15;

        OrderItem::create([
            'order_id' => $order2->id,
            'rice_item_id' => $item3->id,
            'quantity' => $qty3,
            'price_per_kg' => $item3->price_per_kg,
            'total_price' => $qty3 * $item3->price_per_kg,
        ]);

        $total2 = $qty3 * $item3->price_per_kg;
        $order2->update(['total_amount' => $total2]);

        $item3->decrement('stock_quantity', $qty3);

        // Order 3 - Paid via GCash
        $order3 = Order::create([
            'user_id' => $user->id,
            'total_amount' => 0,
            'status' => 'completed',
        ]);

        $item4 = $riceItems->where('name', 'Brown Rice')->first();
        $item5 = $riceItems->where('name', 'Red Rice')->first();

        $qty4 = 5;
        $qty5 = 8;

        OrderItem::create([
            'order_id' => $order3->id,
            'rice_item_id' => $item4->id,
            'quantity' => $qty4,
            'price_per_kg' => $item4->price_per_kg,
            'total_price' => $qty4 * $item4->price_per_kg,
        ]);

        OrderItem::create([
            'order_id' => $order3->id,
            'rice_item_id' => $item5->id,
            'quantity' => $qty5,
            'price_per_kg' => $item5->price_per_kg,
            'total_price' => $qty5 * $item5->price_per_kg,
        ]);

        $total3 = ($qty4 * $item4->price_per_kg) + ($qty5 * $item5->price_per_kg);
        $order3->update(['total_amount' => $total3]);

        $item4->decrement('stock_quantity', $qty4);
        $item5->decrement('stock_quantity', $qty5);

        Payment::create([
            'order_id' => $order3->id,
            'amount' => $total3,
            'payment_method' => 'gcash',
            'status' => 'paid',
            'paid_at' => now(),
        ]);
    }
}
