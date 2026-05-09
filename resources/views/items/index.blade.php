@extends('layouts.app')

@section('title', 'لیست آیتم‌های منو')

@section('content')

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h2>🍽️ لیست آیتم‌های منو</h2>
            <nav class="breadcrumb">
                <a href="#">داشبورد</a> / لیست منو
            </nav>
        </div>
        <div class="page-header-actions">
            <a href="{{ route('items.create') }}" class="btn-submit">
                ➕ افزودن آیتم جدید
            </a>
        </div>
    </div>

    <!-- Table Card -->
    <div class="content-card">

        <!-- Success Message -->
        @if(session('success'))
            <div class="alert alert-success alert-modern mb-4">
                ✅ {{ session('success') }}
            </div>
        @endif

        <!-- Table -->
        <div class="table-responsive">
            <table class="table-modern">
                <thead>
                <tr>
                    <th>ردیف</th>
                    <th>نام آیتم</th>
                    <th>قیمت تمام‌شده</th>
                    <th>قیمت فروش</th>
                    <th>سود</th>
                    <th>تاریخ ایجاد</th>
                    <th>عملیات</th>
                </tr>
                </thead>
                <tbody>
                @forelse($items as $index => $item)
                    <tr>
                        <td>
                                <span class="badge-modern badge-secondary">
                                    {{ $index + 1 }}
                                </span>
                        </td>
                        <td class="fw-semibold">{{ $item->name }}</td>
                        <td class="text-muted">
                            {{ number_format($item->final_price) }} تومان
                        </td>
                        <td class="fw-bold text-success">
                            {{ number_format($item->selling_price) }} تومان
                        </td>
                        <td>
                            @php
                                $profit = $item->selling_price - $item->final_price;
                                $profitPercent = $item->final_price > 0
                                    ? round(($profit / $item->final_price) * 100)
                                    : 0;
                            @endphp
                            <span class="badge-modern badge-success">
                                    {{ number_format($profit) }} تومان
                                    <small class="opacity-75">({{ $profitPercent }}%)</small>
                                </span>
                        </td>
                        <td class="text-muted">
                            {{ jdate($item->created_at)->format('Y/m/d') }}
                        </td>
                        <td>
                            <div class="d-flex gap-2 justify-content-center">
                                <a href="{{ route('items.edit', $item->id) }}"
                                   class="btn-action edit"
                                   title="ویرایش">
                                    ✏️
                                </a>
                                <form action="{{ route('items.destroy', $item->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn-action delete"
                                            title="حذف"
                                            onclick="return confirm('آیا از حذف این آیتم مطمئن هستید؟');">
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="text-muted py-5">
                                <div class="fs-1 mb-2">🍽️</div>
                                <div>هیچ آیتمی یافت نشد</div>
                                <a href="{{ route('items.create') }}" class="btn btn-sm btn-primary mt-3">
                                    افزودن اولین آیتم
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
