<?php

use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class TransactionSeeder extends Seeder
{
    public function run()
    {
        $products = Product::all();
        $paymentMethods = ['cash', 'card', 'transfer'];
        
        // Generate 500 transactions dengan pattern bundling
        for ($i = 1; $i <= 500; $i++) {
            $numItems = rand(2, 5);
            $selectedProducts = $products->random($numItems);
            
            $totalAmount = 0;
            $items = [];

            foreach ($selectedProducts as $product) {
                $quantity = rand(1, 3);
                $subtotal = $quantity * $product->price;
                $totalAmount += $subtotal;
                
                $items[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $product->price,
                    'subtotal' => $subtotal,
                ];
            }

            $discount = rand(0, 1) ? rand(10000, 50000) : 0;
            $tax = round(($totalAmount - $discount) * 0.1, 0);

            $transaction = Transaction::create([
                'transaction_no' => 'TRX' . date('Ymd') . str_pad($i, 4, '0', STR_PAD_LEFT),
                'transaction_date' => Carbon::now()->subDays(rand(0, 180))->setTime(rand(8, 17), rand(0, 59)),
                'customer_name' => 'Customer ' . $i,
                'customer_phone' => '0812' . rand(10000000, 99999999),
                'customer_email' => 'customer' . $i . '@email.com',
                'total_amount' => $totalAmount,
                'discount' => $discount,
                'tax' => $tax,
                'final_amount' => ($totalAmount - $discount) + $tax,
                'payment_method' => $paymentMethods[array_rand($paymentMethods)],
                'status' => 'completed',
            ]);

            foreach ($items as $item) {
                $product = Product::find($item['product_id']);
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['subtotal'],
                    'product_sku' => $product->sku,
                    'product_name' => $product->name,
                ]);
            }
        }
    }
}
