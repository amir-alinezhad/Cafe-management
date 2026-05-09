<!DOCTYPE html>
@extends('layouts.app')

@section('title', 'لیست محصولات')

@section('content')
    <h2 class="text-center mb-4">ویرایش محصول</h2>

    <form action="{{ route('products.update', $product->id) }}" method="POST" class="bg-white p-4 rounded shadow-sm">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label fw-bold">نام محصول:</label>
            <input type="text" name="name" id="name" value="{{ $product->name }}" required class="form-control" />
        </div>

        <div class="mb-3">
            <label for="unit" class="form-label fw-bold">واحد:</label>
            <input type="text" name="unit" id="unit" value="{{ $product->unit }}" required class="form-control" />
        </div>

        <div class="mb-3">
            <label for="min_stock" class="form-label fw-bold">حداقل موجودی:</label>
            <input type="number" name="min_stock" id="min_stock" value="{{ $product->min_stock }}" required class="form-control" />
        </div>

        <div class="mb-3">
            <label for="quantity" class="form-label fw-bold">مقدار موجودی:</label>
            <input type="number" name="quantity" id="quantity" value="{{ $product->quantity }}" required class="form-control" />
        </div>

        <div class="mb-3">
            <label for="price" class="form-label fw-bold">قیمت:</label>
            <input type="number" name="price" id="price" value="{{ $product->price }}" required class="form-control" />
        </div>

        <button type="submit" class="btn btn-success w-100">ذخیره تغییرات</button>
    </form>

    <a href="{{ route('products.index') }}" class="btn btn-primary mt-3 d-block mx-auto" style="max-width: 200px;">بازگشت به لیست محصولات</a>
@endsection
