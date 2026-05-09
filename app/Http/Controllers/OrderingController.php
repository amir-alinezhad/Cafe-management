<?php

namespace App\Http\Controllers;

use App\Http\Traits\OrderingTrait;
use App\Models\MenuItem;
use App\Models\MenuItemIngredient;
use App\Models\Order;
use App\Models\Personal;
use App\Models\PersonalOrder;
use App\Models\TablesAndPersonals;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Morilog\Jalali\Jalalian;
use function Laravel\Prompts\select;

class OrderingController extends Controller
{
    use OrderingTrait;

    public function dailyOrdersPage()
    {
        return view('orders.daily');
    }

    public function getDailyOrders(Request $request)
    {
        $date = $request->input('date', now()->toDateString());

        $orders = Order::with(['tables', 'menuItem', 'personals'])
            ->whereDate('created_at', $date)
            ->whereNull('name')
            ->get()
            ->map(function ($order) {
                return [
                    'id' => $order->id,
                    'table_name' => $order->tables->name ?? 'پرسنل',
                    'menu_item' => $order->menuItem->name ?? '---',
                    'number' => $order->number,
                    'created_at' => Jalalian::fromDateTime($order->created_at)->format('Y/m/d H:i'),
                    'name' => $order->name ?? '',
                ];
            })
            ->groupBy('table_name');

        return response()->json([
            'orders' => $orders
        ]);
    }
    public function dailyOrdersPersonalsPage()
    {
        return view('personals.order');
    }

    public function personalsOrders(Request $request)
    {
        $date = $request->input('date', now()->toDateString());

        $orders = Order::with(['tables', 'menuItem', 'personals'])
            ->whereDate('created_at', $date)
            ->whereNotNull('name')
            ->get()
            ->map(function ($order) {
                return [
                    'id' => $order->id,
                    'table_name' => $order->tables->name ?? 'پرسنل',
                    'menu_item' => $order->menuItem->name ?? '---',
                    'number' => $order->number,
                    'created_at' => Jalalian::fromDateTime($order->created_at)->format('Y/m/d H:i'),
                    'name' => $order->name ?? '',
                ];
            })
            ->groupBy('table_name');

        return response()->json([
            'orders' => $orders
        ]);
    }

    public function create()
    {
        $tables = TablesAndPersonals::all();

//        $kitchenTable = DB::table('tables_and_personals')->where('name', 'آشپزخانه')->first();
        $menuItems = MenuItem::all();
        $personals = Personal::all();

        return view('orders.create', compact('tables', 'menuItems', 'personals'));
    }


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tableId' => 'nullable|string|exists:tables_and_personals,id',
            'menu_item_ids' => 'required|string',
            'personal_id' => 'nullable|exists:personals,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $validate = $validator->validated();
        $menuItemPairs = array_filter(explode(',', $validate['menu_item_ids']));
        $ordersResponse = [];

        try {
            DB::beginTransaction();

            foreach ($menuItemPairs as $pair) {
                [$menuItemId, $quantity] = explode(':', $pair);

                $tableId = $validate['tableId'] ?? null;

                if ($validate['personal_id'] && !$tableId) {
//                    $kitchenTable = DB::table('tables_and_personals')->where('name', 'آشپزخانه')->first();
                    $tableId = $kitchenTable->id ?? null;
                }

                $personalName = Personal::where('id', $validate['personal_id'])->value('name');
                $order = Order::create([
                    'table_id' => $tableId,
                    'menu_item_id' => $menuItemId,
                    'number' => $quantity,
                    'name' => $personalName,
                ]);

//                decrease products by every order

                $this->calculateProducts($order->menu_item_id);


                if (!empty($validate['personal_id'])) {
                    $order->personals()->attach($validate['personal_id']);
                }

                $order->load(['tables', 'menuItem']);

                $ordersResponse[] = [
                    'date' => $order->created_at,
                    'personal_id' => $validate['personal_id'] ?? null,
                    'tableNumber' => $order->tables->name ?? null,
                    'menuItem' => $order->menuItem->name ?? null,
                    'quantity' => $order->number,
                ];
            }


            DB::commit();

            if (!empty($validate['personal_id'])) {
                return redirect()->route('personals.orders.daily.page')
                    ->with('success', 'سفارش پرسنل با موفقیت ثبت شد.');
            }

            return redirect('/orders/daily')
                ->with('success', 'سفارش مشتری با موفقیت ثبت شد.');

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 422);

        }
    }


    public function edit(Order $order)
    {
        $tables = TablesAndPersonals::all();
        $menuItems = MenuItem::all();
        return view('orders.edit', compact('tables', 'menuItems', 'order'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'tableID' => 'required|integer',
            'ItemID' => 'required|integer',
            'number' => 'required|integer',
            'name' => 'nullable'
        ]);

        $order->update([
            'table_id' => $validated['tableID'],
            'menu_item_id' => $validated['ItemID'],
            'name' => $validated['name'],
            'number' => $validated['number'],

        ]);

        return redirect('/orders/daily')->with('success', 'سفارش با موفقیت ثبت شد.');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect('/orders/daily')->with('success', 'سفارش حذف شد');
    }
    public function delete(Order $order)
    {
        $order->delete();
        return redirect('/personals/orders/daily')->with('success', 'سفارش حذف شد');
    }
    public function updatePOrders(Request $request, Order $order)
    {
        $validated = $request->validate([
            'tableID' => 'required|integer',
            'ItemID' => 'required|integer',
            'number' => 'required|integer',
            'name' => 'nullable'
        ]);

        $order->update([
            'table_id' => $validated['tableID'],
            'menu_item_id' => $validated['ItemID'],
            'name' => $validated['name'],
            'number' => $validated['number'],

        ]);

        return redirect('/personals/orders/daily')->with('success', 'سفارش با موفقیت ثبت شد.');
    }

    public function destroyPersonalsOrder(Order $order)
    {
        $order->delete();
        return redirect('/personals/orders/daily')->with('success', 'سفارش حذف شد');
    }

    public function personalsList(Request $request)
    {
        $date = $request->input('date', now()->toDateString());
        $jalaliDate = Jalalian::fromCarbon(\Carbon\Carbon::parse($date))->format('Y/m/d');
        $query = PersonalOrder::query()
            ->joinRelationship('order.menuItem')
            ->joinRelationship('personals')
            ->select([
                'menu_items.name as menuItem',
                'orders.number as number',
                'personals.name as personalName',
                'menu_items.final_price as itemFinalPrice',
            ]);

        if ($date) {
            $query->whereDate('orders.created_at', $date);
        }

        $orders = $query->get()->map(function ($order) {
            return [
                'menuItem' => $order->menuItem,
                'number' => $order->number,
                'personalName' => $order->personalName,
                'totalPrice' => $order->number * $order->itemFinalPrice,
            ];
        });

        return view('personals.list', compact('orders', 'date', 'jalaliDate'));
    }


}
