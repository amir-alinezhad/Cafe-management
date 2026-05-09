<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuItemsController extends Controller
{
    public function index()
    {
        $items = MenuItem::orderBy('created_at', 'desc')->get();

        return view('items.index', compact('items'));


    }
    public function edit($id)
    {
        $item = MenuItem::findOrFail($id);
        return view('items.edit', compact('item'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'quantity' => 'nullable|numeric',
            'created_at' => 'nullable|date',
        ]);

        $item = MenuItem::findOrFail($id);
        $item->update($request->all());

        return redirect()->route('items.index')->with('success', 'آیتم با موفقیت بروزرسانی شد.');
    }
    public function destroy($id)
    {
        $item = MenuItem::findOrFail($id);
        $item->delete();

        return redirect()->route('items.index')->with('success', 'آیتم با موفقیت حذف شد.');
    }


}
