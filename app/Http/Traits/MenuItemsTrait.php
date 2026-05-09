<?php

namespace App\Http\Traits;

use App\Models\MenuItem;

trait MenuItemsTrait
{

    public function calculateTheFinalAndSellingPriceOfItems($menuItemId)
    {
        $menuItem = MenuItem::with('ingredients.product')->findOrFail($menuItemId);

        $totalCost = 0;

        foreach ($menuItem->ingredients as $ingredient) {
            $product = $ingredient->product;

            if ($product && $product->quantity > 0) {
                $cost = ($ingredient->quantity * $product->price) / $product->quantity;
                $totalCost += $cost;
            }
        }

        $menuItem->final_price = round($totalCost);
        $menuItem->selling_price = round($totalCost * 1.3);
        $menuItem->save();

        return $menuItem;
    }


}
