<?php
namespace App\Http\Traits;
use App\Models\Product;
use App\Models\ProductsFlow;
use App\Models\SecondProduct;
use function Sodium\increment;

trait ProductsManagerTrait
{
    use ProductsStatusesTrait;

    public function StoreEnterAndExitProducts($data = [])
    {
        $activeStatus = $this->ActiveStatus()->id;

        $productIds = collect($data['products'])->pluck('id')->unique();
        $productsName = Product::whereIn('id', $productIds)->pluck('name', 'id');
        $minStock = Product::whereIn('id', $productIds)->pluck('min_stock', 'id');

        $flows = [];
        $secondProducts = [];

        foreach ($data['products'] as $item) {
            $product = Product::find($item['id']);

            if ($item['type'] == 'ورودی') {
                $product->increment('quantity', $item['quantity']);

                // اگر قیمت داده شده باشد، قیمت محصول آپدیت شود
                if (!is_null($item['price'])) {
                    $product->price = $item['price'];
                    $product->save();
                }
            } elseif ($item['type'] == 'خروجی') {
                $product->decrement('quantity', $item['quantity']);
            }

            // اگر قیمت ارسال نشده، از قیمت فعلی محصول استفاده شود
            $finalPrice = !is_null($item['price']) ? $item['price'] : $product->price;

            $flows[] = [
                'product_id' => $item['id'],
                'unit' => $item['unit'],
                'type' => $item['type'],
                'quantity' => $item['quantity'],
                'status_id' => $activeStatus,
                'price' => $finalPrice,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $secondProducts[] = [
                'product_id' => $item['id'],
                'unit' => $item['unit'],
                'quantity' => $product->quantity,
                'type' => $item['type'],
                'price' => $finalPrice,
                'status_id' => $activeStatus,
                'min_stock' => $minStock[$item['id']],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        SecondProduct::insert($secondProducts);
        ProductsFlow::insert($flows);

        return response()->json(['message' => 'محصولات با موفقیت ثبت شدند']);
    }


    public function productsList()
    {
        $activeStatus = $this->ActiveStatus()->id;

        return ProductsFlow::with('product')
            ->where('products_flow.status_id',$activeStatus)
            ->get();
    }
}
