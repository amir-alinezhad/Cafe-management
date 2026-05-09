<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\MenuItemIngredient;
use App\Models\Order;
use App\Models\TablesAndPersonals;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TestController extends Controller
{
    public function moz(Request $request)
    {

        $ingredients = MenuItemIngredient::query()
            ->joinRelationship('product')
            ->where('menu_item_ingredients.menu_item_id', '=', $menuItemID)
            ->select([
                'products.name as product_name',
                'products.id as product_id',
                'menu_item_ingredients.quantity as quantity',
            ])
            ->get();

        $numberOfOrders = Order::where('menu_item_id', $menuItemID)->sum('number');

        $final = $ingredients->map(function ($ingredient) use ($numberOfOrders) {
            return [
                'productID'   => $ingredient->product_id,
                'productName' => $ingredient->product_name,
                'perUnitQty'  => $ingredient->quantity,
                'totalQty'    => $ingredient->quantity * $numberOfOrders,
            ];
        });

        return response()->json($final);

    }
}
