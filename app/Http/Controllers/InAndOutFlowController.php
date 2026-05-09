<?php

namespace App\Http\Controllers;

use App\Http\Enums\StatusEnums;
use App\Http\Traits\ProductsManagerTrait;
use App\Http\Traits\ProductsStatusesTrait;
use App\Models\Product;
use App\Models\ProductsFlow;
use App\Models\SecondProduct;
use App\Models\Status;
use Illuminate\Http\Request;


class InAndOutFlowController extends Controller
{
    use ProductsStatusesTrait ,ProductsManagerTrait;
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        return view('CheckInOutForm.CheckInOutForm');
    }

    public function store(Request $request)
    {

        $validated = $request->validate([
            'products' => 'required|array',
            'products.*.id' => 'required|integer',
            'products.*.type' => 'required|in:ورودی,خروجی',
            'products.*.quantity' => 'required|numeric|min:1',
            'products.*.unit' => 'required',
            'products.*.price' => 'nullable',
//            'products.*.status_id' => 'required'
        ]);
        $result=$this->StoreEnterAndExitProducts($validated);

        return response()->json(['message' => 'محصولات با موفقیت ثبت شدند']);
    }


    public function list()
    {
        $records=$this->productsList();
        return response()->json($records);
    }

    public function destroy($id)
    {
        $notActiveStatus = $this->DeActiveStatus()->id;

        $product = ProductsFlow::findOrFail($id);

        $product->update([
            'status_id' => $notActiveStatus
        ]);

        return response()->json(['message' => 'محصول غیرفعال شد.']);
    }


    public function getProductList()
    {
        $products = Product::select('id', 'name', 'unit')->get();

        $products = $products->map(function ($product) {
            return [
                'id' => $product->id,
                'text' => $product->name,
                'unit' => $product->unit,
            ];
        });

        return response()->json($products);
    }

    public function getProductUnit($id)
    {
        $product = Product::findOrFail($id);
        return response()->json(['unit' => $product->unit]);
    }


}

