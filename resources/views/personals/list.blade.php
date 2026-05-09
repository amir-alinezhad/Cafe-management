@extends('layouts.app')

@section('content')
    <div class="max-w-5xl mx-auto p-6 bg-white rounded-lg shadow-lg">

        <h1 class="text-3xl font-bold mb-10 text-center text-gray-800">لیست پرسنل و سفارشات</h1>
        <br>
        <form method="GET" action="{{ route('personals.list') }}" class="mb-10 flex flex-col sm:flex-row items-center gap-6 justify-center">
            <label for="date" class="font-semibold text-gray-700 whitespace-nowrap">انتخاب تاریخ:</label>
            <input
                type="date"
                id="date"
                name="date"
                value="{{ old('date', $date ?? '') }}"
                class="border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-400 transition w-full sm:w-auto"
            >
            <button
                type="submit"
                class="bg-gradient-to-r from-blue-500 to-blue-700 text-black px-8 py-3 rounded-lg hover:from-blue-600 hover:to-blue-800 active:from-blue-700 active:to-blue-900 transition font-semibold shadow-md"
            >
                نمایش
            </button>
        </form>
        <br>

        @if($orders->isEmpty())
            <p class="text-center text-gray-500 text-lg italic">سفارشی برای این تاریخ وجود ندارد.</p>
        @else
            <div class="overflow-x-auto rounded-lg shadow border border-gray-300">
                <table
                    class="min-w-full divide-y divide-gray-300 border border-gray-300 rounded-lg"
                    style="margin-right: 20px; border-spacing: 15px 10px; border-collapse: separate;">
                <thead class="bg-blue-50">
                    <tr>
                        <th class="px-6 py-4 text-right text-sm font-semibold text-blue-800 uppercase tracking-wide border-b border-blue-200">نام پرسنل</th>
                        <th class="px-6 py-4 text-right text-sm font-semibold text-blue-800 uppercase tracking-wide border-b border-blue-200">نام آیتم منو</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-blue-800 uppercase tracking-wide border-b border-blue-200">تعداد</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-blue-800 uppercase tracking-wide border-b border-blue-200">قیمت نهایی هر آیتم</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-blue-800 uppercase tracking-wide border-b border-blue-200">قیمت کل</th>
                    </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($orders as $order)
                        <tr class="hover:bg-blue-50 transition-colors duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-right text-gray-800 font-medium">{{ $order['personalName'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-gray-700">{{ $order['menuItem'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-gray-800 font-semibold">{{ $order['number'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-gray-700">{{ number_format($order['totalPrice'] / $order['number']) }} تومان</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-gray-900 font-bold">{{ number_format($order['totalPrice']) }} تومان</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif

    </div>
@endsection
