@extends('layouts.app')

@section('title', 'لیست محصولات')

@section('content')

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h2>📦 لیست محصولات انبار</h2>
            <nav class="breadcrumb">
                <a href="#">داشبورد</a> / لیست محصولات
            </nav>
        </div>
        <div class="page-header-actions">
            <a href="{{ route('products.create') }}" class="btn-submit">
                ➕ افزودن محصول
            </a>
        </div>
    </div>

    <!-- Table Card -->
    <div class="content-card">
        @if(session('success'))
            <div class="alert alert-success alert-modern mb-4">
                ✅ {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table-modern">
                <thead>
                <tr>
                    <th>ردیف</th>
                    <th>نام محصول</th>
                    <th>قیمت (تومان)</th>
                    <th>واحد</th>
                    <th>حداقل موجودی</th>
                    <th>مقدار موجودی</th>
                    <th>تاریخ ثبت</th>
                    <th>عملیات</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($products as $key => $product)
                    <tr>
                        <td>
                                <span class="badge-modern badge-secondary">
                                    {{ $key + 1 }}
                                </span>
                        </td>
                        <td class="fw-semibold">{{ $product->product->name }}</td>
                        <td>{{ number_format($product->price) }}</td>
                        <td>
                                <span class="badge-modern badge-info">
                                    {{ $product->unit }}
                                </span>
                        </td>
                        <td>{{ number_format($product->min_stock) }}</td>
                        <td>
                            @if($product->quantity <= $product->min_stock)
                                <span class="badge-modern badge-danger">
                                        ⚠️ {{ number_format($product->quantity) }}
                                    </span>
                            @else
                                <span class="badge-modern badge-success">
                                        ✅ {{ number_format($product->quantity) }}
                                    </span>
                            @endif
                        </td>
                        <td class="text-muted">
                            {{ \Morilog\Jalali\Jalalian::fromDateTime($product->created_at)->format('Y/m/d') }}
                        </td>
                        <td>
                            <div class="d-flex gap-2 justify-content-center">
                                <a href="{{ route('products.edit', $product->id) }}"
                                   class="btn-action edit"
                                   title="ویرایش">
                                    ✏️
                                </a>
                                <form action="{{ route('products.destroy', $product->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn-action delete"
                                            title="حذف"
                                            onclick="return confirm('آیا از حذف این محصول مطمئن هستید؟');">
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">
                            <div class="text-muted py-5">
                                <div class="fs-1 mb-2">📭</div>
                                <div>هیچ محصولی ثبت نشده است</div>
                                <a href="{{ route('products.create') }}" class="btn btn-sm btn-primary mt-3">
                                    افزودن اولین محصول
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
