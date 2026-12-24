<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StockroomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = Supplier::all();
        $products = Product::all();

        if( $suppliers->isEmpty() || $products->isEmpty()) {
            $this->command->info('No suppliers or products found. Please seed suppliers and products first.');
            return;
        }

        foreach ($products as $product) {
            $count = random_int(1, min(5, $suppliers->count()));

            $supplierIds = $suppliers
                ->random($count)
                ->pluck('id')
                ->toArray();

            $product->suppliers()
                ->syncWithoutDetaching($supplierIds);
        }
    }
}
