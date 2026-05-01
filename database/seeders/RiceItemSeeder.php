<?php

namespace Database\Seeders;

use App\Models\RiceItem;
use Illuminate\Database\Seeder;

class RiceItemSeeder extends Seeder
{
    public function run(): void
    {
        $riceItems = [
            [
                'name' => 'Jasmine Rice',
                'price_per_kg' => 55.00,
                'stock_quantity' => 500,
                'description' => 'Premium long-grain jasmine rice with a fragrant aroma and soft, sticky texture when cooked.',
            ],
            [
                'name' => 'Brown Rice',
                'price_per_kg' => 65.00,
                'stock_quantity' => 300,
                'description' => 'Whole grain brown rice rich in fiber and nutrients. A healthier alternative to white rice.',
            ],
            [
                'name' => 'Dinorado Rice',
                'price_per_kg' => 70.00,
                'stock_quantity' => 250,
                'description' => 'Filipino premium rice known for its slightly sweet taste and soft texture.',
            ],
            [
                'name' => 'Sinandomeng Rice',
                'price_per_kg' => 48.00,
                'stock_quantity' => 600,
                'description' => 'Popular everyday rice variety in the Philippines. Affordable and good quality.',
            ],
            [
                'name' => 'Sticky Rice (Malagkit)',
                'price_per_kg' => 60.00,
                'stock_quantity' => 200,
                'description' => 'Glutinous rice used for Filipino desserts like suman, biko, and champorado.',
            ],
            [
                'name' => 'Red Rice',
                'price_per_kg' => 75.00,
                'stock_quantity' => 150,
                'description' => 'Nutrient-rich red rice with a nutty flavor. High in antioxidants and fiber.',
            ],
            [
                'name' => 'Black Rice',
                'price_per_kg' => 85.00,
                'stock_quantity' => 100,
                'description' => 'Also known as forbidden rice. Deep purple color when cooked, rich in anthocyanins.',
            ],
            [
                'name' => 'Basmati Rice',
                'price_per_kg' => 90.00,
                'stock_quantity' => 180,
                'description' => 'Extra-long grain aromatic rice, perfect for biryani and pilaf dishes.',
            ],
        ];

        foreach ($riceItems as $item) {
            RiceItem::create($item);
        }
    }
}
