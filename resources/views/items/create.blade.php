<!DOCTYPE html>
@extends('layouts.app')

@section('title', 'لیست محصولات')

@section('content')
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>افزودن آیتم منو</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light" dir="rtl">
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white text-center">
            افزودن آیتم منو
        </div>
        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success text-center">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('items.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">نام آیتم</label>
                    <input type="text"
                           class="form-control @error('name') is-invalid @enderror"
                           id="name" name="name" value="{{ old('name') }}" required>
                    @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

{{--                <div class="mb-3">--}}
{{--                    <label for="products_price" class="form-label">قیمت تمام شده (تومان)</label>--}}
{{--                    <input type="number"--}}
{{--                           class="form-control @error('products_price') is-invalid @enderror"--}}
{{--                           id="products_price" name="products_price" value="{{ old('products_price') }}" required>--}}
{{--                    @error('products_price')--}}
{{--                    <div class="invalid-feedback">{{ $message }}</div>--}}
{{--                    @enderror--}}
{{--                </div>--}}

{{--                <div class="mb-3">--}}
{{--                    <label for="items_price" class="form-label">قیمت فروش (تومان)</label>--}}
{{--                    <input type="number"--}}
{{--                           class="form-control @error('items_price') is-invalid @enderror"--}}
{{--                           id="items_price" name="items_price" value="{{ old('items_price') }}" required>--}}
{{--                    @error('items_price')--}}
{{--                    <div class="invalid-feedback">{{ $message }}</div>--}}
{{--                    @enderror--}}
{{--                </div>--}}

                <button type="submit" class="btn btn-success w-100">ثبت آیتم</button>

                <a href="{{ route('items.index') }}" class="btn btn-primary w-100 mt-2">لیست منو</a>

            </form>
        </div>
    </div>
</div>
</body>
</html>
@endsection
