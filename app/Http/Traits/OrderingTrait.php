<?php
namespace App\Http\Traits;
use App\Models\MenuItemIngredient;
use App\Models\Order;
use App\Models\PersonalOrder;
use App\Models\Product;

trait OrderingTrait
{

    public function calculateProducts($menuItemID, $orderQuantity)
    {
        // 1. دریافت مواد اولیه
        $ingredients = MenuItemIngredient::query()
            ->joinRelationship('product')
            ->where('menu_item_ingredients.menu_item_id', '=', $menuItemID)
            ->select([
                'products.name as product_name',
                'products.id as product_id',
                'menu_item_ingredients.quantity as quantity', // مقدار نیازمندی برای 1 عدد منو
            ])
            ->get();

        // 2. تعداد سفارشِ همین رکورد جدید (نه کل تاریخچه)
        // نکته مهم: این متغیر باید از بیرون پاس داده شود، نه اینکه از دیتابیس sum بگیرید
        $numberOfOrders = $orderQuantity;

        $updatedProducts = [];

        foreach ($ingredients as $ingredient) {
            // محاسبه کل مصرف برای این سفارش خاص
            $totalQtyUsed = $ingredient->quantity * $numberOfOrders;

            $product = Product::find($ingredient->product_id);

            if ($product) {
                // چک کردن موجودی قبل از کسر (اختیاری اما پیشنهادی)
                if ($product->quantity < $totalQtyUsed) {
                    throw new \Exception("موجودی کافی برای محصول {$product->name} نیست!");
                }

                $product->quantity -= $totalQtyUsed;
                $product->save();

                $updatedProducts[] = [
                    'productID' => $product->id,
                    'productName' => $product->name,
                    'usedQty' => $totalQtyUsed,
                    'newStock' => $product->quantity,
                ];
            }
        }

        return $updatedProducts;
    }
}
