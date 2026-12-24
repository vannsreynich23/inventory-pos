<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Demo accounts (password for both: "password")
        $admin = User::create(['name' => 'Demo Admin', 'email' => 'admin@demo.com', 'password' => 'password', 'role' => 'admin']);
        User::create(['name' => 'Demo Staff', 'email' => 'staff@demo.com', 'password' => 'password', 'role' => 'staff']);

        // 2. Products grouped by category: [sku, name, price, stock, min_stock]
        $catalog = [
            'Chargers & Cables' => [
                ['CHG-001', '20W USB-C Fast Charger', 9.50, 40, 10],
                ['CHG-002', '65W GaN Charger', 24.00, 4, 5],
                ['CBL-001', 'USB-C to USB-C Cable 1m', 3.50, 80, 15],
                ['CBL-002', 'Lightning Cable 1m', 4.00, 0, 10],
            ],
            'Cases & Protection' => [
                ['CAS-001', 'Clear Silicone Case', 5.00, 35, 10],
                ['CAS-002', 'Leather Wallet Case', 12.00, 3, 5],
                ['SCR-001', 'Tempered Glass Protector', 2.50, 100, 20],
                ['SCR-002', 'Privacy Screen Protector', 4.50, 8, 10],
            ],
            'Audio & Accessories' => [
                ['AUD-001', 'Wired Earphones', 4.00, 25, 8],
                ['AUD-002', 'Bluetooth Earbuds', 18.00, 12, 5],
                ['ACC-001', '10000mAh Power Bank', 16.00, 0, 5],
                ['ACC-002', 'Car Phone Holder', 6.50, 20, 5],
            ],
        ];

        foreach ($catalog as $categoryName => $products) {
            $category = Category::create(['name' => $categoryName]);

            foreach ($products as [$sku, $name, $price, $stock, $min]) {
                $product = new Product([
                    'category_id' => $category->id,
                    'sku'         => $sku,
                    'name'        => $name,
                    'unit_price'  => $price,
                    'min_stock'   => $min,
                ]);
                $product->stock_qty = $stock;
                $product->save();

                // 3. Log the opening stock so history matches the counts
                if ($stock > 0) {
                    $product->stockMovements()->create([
                        'user_id'     => $admin->id,
                        'type'        => 'in',
                        'qty'         => $stock,
                        'stock_after' => $stock,
                        'note'        => 'Opening stock',
                    ]);
                }
            }
        }
    }
}
