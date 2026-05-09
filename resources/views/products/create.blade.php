@extends('layouts.app')

@section('title', 'افزودن محصول جدید')

@section('content')

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h2>➕ افزودن محصول جدید</h2>
            <nav class="breadcrumb">
                <a href="{{ route('products.index') }}">لیست محصولات</a> / افزودن محصول
            </nav>
        </div>
    </div>

    <!-- Form Card -->
    <div class="content-card">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <!-- Success Message -->
                @if(session('success'))
                    <div class="alert alert-success alert-modern mb-4">
                        ✅ {{ session('success') }}
                    </div>
                @endif

                <!-- Error Messages -->
                @if($errors->any())
                    <div class="alert alert-danger alert-modern mb-4">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Form -->
                <form action="{{ route('products.store') }}" method="POST" class="form-modern">
                    @csrf

                    <!-- Product Name -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="name" class="form-label">
                                <span class="text-danger me-1">*</span>
                                نام محصول
                            </label>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}"
                                   placeholder="مثال: روغن زیتون"
                                   required />
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Unit -->
                        <div class="col-md-6">
                            <label for="unit" class="form-label">
                                <span class="text-danger me-1">*</span>
                                واحد اندازه‌گیری
                            </label>
                            <select id="unit"
                                    name="unit"
                                    class="form-select @error('unit') is-invalid @enderror"
                                    required>
                                <option value="">انتخاب کنید...</option>
                                <option value="لیتر" {{ old('unit') == 'لیتر' ? 'selected' : '' }}>لیتر</option>
                                <option value="کیلوگرم" {{ old('unit') == 'کیلوگرم' ? 'selected' : '' }}>کیلوگرم</option>
                                <option value="گرم" {{ old('unit') == 'گرم' ? 'selected' : '' }}>گرم</option>
                                <option value="عدد" {{ old('unit') == 'عدد' ? 'selected' : '' }}>عدد</option>
                                <option value="بسته" {{ old('unit') == 'بسته' ? 'selected' : '' }}>بسته</option>
                                <option value="دستگاه" {{ old('unit') == 'دستگاه' ? 'selected' : '' }}>دستگاه</option>
                            </select>
                            @error('unit')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Quantity & Min Stock -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="quantity" class="form-label">
                                <span class="text-danger me-1">*</span>
                                مقدار موجودی
                            </label>
                            <input type="number"
                                   step="0.01"
                                   id="quantity"
                                   name="quantity"
                                   class="form-control @error('quantity') is-invalid @enderror"
                                   value="{{ old('quantity') }}"
                                   placeholder="مثال: 10"
                                   required />
                            @error('quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="min_stock" class="form-label">
                                <span class="text-danger me-1">*</span>
                                حداقل موجودی هشدار
                            </label>
                            <input type="number"
                                   step="0.01"
                                   id="min_stock"
                                   name="min_stock"
                                   class="form-control @error('min_stock') is-invalid @enderror"
                                   value="{{ old('min_stock') }}"
                                   placeholder="مثال: 5"
                                   required />
                            <small class="text-muted">وقتی موجودی کمتر از این مقدار شود، هشدار داده می‌شود</small>
                            @error('min_stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Price -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <label for="price" class="form-label">
                                <span class="text-danger me-1">*</span>
                                قیمت خرید (تومان)
                            </label>
                            <input type="number"
                                   id="price"
                                   name="price"
                                   class="form-control @error('price') is-invalid @enderror"
                                   value="{{ old('price') }}"
                                   placeholder="مثال: 150000"
                                   required />
                            @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="row mt-5">
                        <div class="col-6">
                            <a href="{{ route('products.index') }}"
                               class="btn btn-secondary w-100 py-3">
                                ↩️ بازگشت به لیست
                            </a>
                        </div>
                        <div class="col-6">
                            <button type="submit"
                                    class="btn-submit w-100 py-3">
                                💾 ذخیره محصول
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>

@endsection
