@extends('layouts.app')

@section('content')
    <h1>ویرایش سفارش</h1>

    <form method="POST" action="{{ route('orders.update', $order->id) }}" class="order-edit-form">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="tableID">شناسه میز:</label>
            <select name="tableID" id="tableID" class="input-field" required>
                @foreach($tables as $table)
                    <option value="{{ $table->id }}" {{ $order->table_id == $table->id ? 'selected' : '' }}>
                        {{ $table->id }} - {{ $table->name ?? 'میز/پرسنل' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="ItemID">شناسه آیتم منو:</label>
            <select name="ItemID" id="ItemID" class="input-field" required>
                @foreach($menuItems as $item)
                    <option value="{{ $item->id }}" {{ $order->menu_item_id == $item->id ? 'selected' : '' }}>
                        {{ $item->id }} - {{ $item->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="name">نام پرسنل (در صورت وجود):</label>
            <input type="text" id="name" name="name" value="{{ $order->name }}" class="input-field">
        </div>

        <div class="form-group">
            <label for="number">تعداد سفارش:</label>
            <input type="number" id="number" name="number" value="{{ $order->number }}" class="input-field" required>
        </div>

        <button type="submit" class="submit-button">به‌روزرسانی</button>

        <style>
            .order-edit-form {
                max-width: 400px;
                margin: auto;
                padding: 20px;
                border: 1px solid #ccc;
                border-radius: 12px;
                background-color: #f9f9f9;
                direction: rtl;
                font-family: sans-serif;
            }

            .form-group {
                margin-bottom: 15px;
            }

            .input-field {
                width: 100%;
                padding: 8px 12px;
                border: 1px solid #bbb;
                border-radius: 6px;
                font-size: 16px;
            }

            .submit-button {
                padding: 10px 20px;
                background-color: #2d89ef;
                color: white;
                border: none;
                border-radius: 6px;
                cursor: pointer;
                font-size: 16px;
            }

            .submit-button:hover {
                background-color: #1b5dbf;
            }
        </style>
    </form>
@endsection
