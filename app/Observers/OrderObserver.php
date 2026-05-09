<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\Product;
use App\Models\MenuItemIngredient;
use Illuminate\Support\Facades\DB;

class OrderObserver
{
    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    {
        if (!$order->menu_item_id) {
            return;
        }

        DB::transaction(function () use ($order) {
            // دریافت مواد اولیه
            $ingredients = MenuItemIngredient::where('menu_item_id', $order->menu_item_id)
                ->join('products', 'menu_item_ingredients.product_id', '=', 'products.id')
                ->select('products.id as product_id', 'menu_item_ingredients.quantity as required_qty')
                ->get();

            foreach ($ingredients as $ingredient) {
                $product = Product::find($ingredient->product_id);

                if ($product) {
                    $totalUsed = $ingredient->required_qty * $order->number;

                    if ($product->quantity < $totalUsed) {
                        throw new \Exception("موجودی کافی برای محصول {$product->name} نیست.");
                    }

                    $product->decrement('quantity', $totalUsed);
                }
            }
        });
    }

    /**
     * Handle the Order "deleted" event.
     * (برای زمانی که سفارش کنسل می‌شود، موجودی برگشت داده شود)
     */
    public function deleted(Order $order): void
    {
        if (!$order->menu_item_id) {
            return;
        }

        DB::transaction(function () use ($order) {
            $ingredients = MenuItemIngredient::where('menu_item_id', $order->menu_item_id)
                ->join('products', 'menu_item_ingredients.product_id', '=', 'products.id')
                ->select('products.id as product_id', 'menu_item_ingredients.quantity as required_qty')
                ->get();

            foreach ($ingredients as $ingredient) {
                $product = Product::find($ingredient->product_id);

                if ($product) {
                    $totalUsed = $ingredient->required_qty * $order->number;
                    $product->increment('quantity', $totalUsed);
                }
            }
        });
    }
}
