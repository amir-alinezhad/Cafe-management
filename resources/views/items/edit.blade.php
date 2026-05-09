@extends('layouts.app')

@section('title', 'ویرایش آیتم')

@section('content')
    <div class="container mt-5">
        <h3>ویرایش آیتم منو</h3>
        <br>

        <form action="{{ route('items.update', $item->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">نام آیتم</label>
                <input type="text" name="name" id="name" value="{{ old('name', $item->name) }}" class="form-control" required>
                <br>
                <br>
{{--                <label for="final_price" class="form-label">قیمت تمام‌شده</label>--}}
{{--                <input type="text" name="final_price" id="final_price" value="{{ old('final_price', $item->final_price) }}" class="form-control" required>--}}

{{--                <label for="selling_price" class="form-label">قیمت فروش</label>--}}
{{--                <input type="text" name="selling_price" id="selling_price" value="{{ old('selling_price', $item->selling_price) }}" class="form-control" required>--}}

                <label for="created_at" class="form-label">تاریخ ایجاد</label>
                <input type="date" name="created_at" id="created_at" value="{{ old('created_at', $item->created_at->format('Y-m-d')) }}" class="form-control" required>
            </div>


            <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
            <a href="{{ route('items.index') }}" class="btn btn-secondary">بازگشت</a>
        </form>
    </div>
@endsection
