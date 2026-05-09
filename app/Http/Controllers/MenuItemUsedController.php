<?php

namespace App\Http\Controllers;

use App\Http\Traits\MenuItemsTrait;
use App\Models\MenuItem;
use App\Models\MenuItemIngredient;
use App\Models\Product;
use Illuminate\Http\Request;

class MenuItemUsedController extends Controller
{
    use MenuItemsTrait;


    public function ShowCreate()
    {
        return view('items.create');
    }

    public function storeItem(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'products_price' => 'numeric',
            'items_price' => 'numeric',
        ]);

        MenuItem::create($request->all());

        return redirect()->route('items.create')->with('success', 'آیتم با موفقیت اضافه شد.');
    }

    public function calculating($menuItemId)
    {
        return response()->json($this->calculateTheFinalAndSellingPriceOfItems($menuItemId));
    }

    public function create()
    {
        $menuItems = MenuItem::all();
        $products = Product::all();
        return view('ingredients.create', compact('menuItems', 'products'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:menu_items,name',
//            'menu_item_id' => 'required|exists:menu_items,id',
            'products' => 'required|array|min:1',
            'products.*' => 'required|exists:products,id',
            'quantities' => 'required|array|min:1',
            'quantities.*' => 'required|numeric|min:0.01',
        ]);

        $menuItem = MenuItem::create([
            'name' => $request->name
        ]);


        foreach ($request->products as $index => $productId) {
            $quantity = $request->quantities[$index];

            MenuItemIngredient::create([
                'menu_item_id' => $menuItem->id,
                'product_id' => $productId,
                'quantity' => $quantity,
            ]);
        }
        $this->calculateTheFinalAndSellingPriceOfItems($menuItem->id);



        return redirect()->route('ingredients.create')
            ->with('success', 'مواد با موفقیت ثبت و قیمت‌ها به‌روزرسانی شدند.');
    }
}
