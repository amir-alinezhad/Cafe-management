<?php

namespace App\Http\Controllers;

use App\Http\Enums\StatusEnums;
use App\Http\Traits\ProductsStatusesTrait;
use App\Models\Product;
use App\Models\SecondProduct;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductsController extends Controller
{
    use ProductsStatusesTrait;

        public function index()
    {
        $activeStatus=$this->ActiveStatus()->id;
            $latestIds = DB::table('second_products')
                ->select(DB::raw('MAX(id) as id'))
                ->groupBy('product_id')
                ->pluck('id');

            $products = SecondProduct::with('product')
                ->whereIn('id', $latestIds)
                ->where('second_products.status_id', $activeStatus)
                ->get();


        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'min_stock' => 'required|numeric',
            'quantity' => 'required|numeric',
            'price' => 'required|numeric',
        ]);

        $activeStatusId = $this->ActiveStatus()->id;


        $productData = array_merge($validated, [
            'status_id' => $activeStatusId,
        ]);


         $products=Product::create($productData);


        $productId = $products->id;
        $SecondProductData = array_merge($validated, [
            'status_id' => $activeStatusId,
            'product_id' => $productId,
            'type'=>'ورودی'
        ]);
        SecondProduct::create($SecondProductData);

        return redirect()->route('products.create')->with('success', 'محصول با موفقیت اضافه شد.');
    }

    public function edit(SecondProduct $product)
    {
        return view('products.edit', compact('product'));
    }

    public function destroy(SecondProduct $product)
    {
        $notActiveStatus = $this->DeActiveStatus()->id;

        $product->update([
            'status_id' => $notActiveStatus
        ]);

        return redirect()->route('products.index')->with('success', 'محصول حذف شد.');
    }

    public function update(Request $request, SecondProduct $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'unit' => 'required|string|max:50',
            'min_stock' => 'required|numeric',
            'quantity' => 'required|numeric',
            'price' => 'required|numeric',
        ]);

        $mainProduct = Product::find($product->product_id);

        if (!$mainProduct) {
            return response()->json(['محصول مورد نظر یافت نشد']);
        }

        $mainProduct->update([
            'name' => $request->name,
        ]);

        $data = $request->except('name');

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'محصول با موفقیت ویرایش شد.');
    }




}
















































//wl2N@8w33
