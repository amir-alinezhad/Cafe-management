@extends('layouts.app')

@section('title', 'ثبت سفارش جدید')

@section('content')

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h2>🛒 ثبت سفارش جدید</h2>
            <nav class="breadcrumb">
                <a href="#">داشبورد</a> / ثبت سفارش
            </nav>
        </div>
    </div>

    <!-- Form Card -->
    <div class="content-card">

        <!-- Order Type Toggle -->
        <div class="order-type-toggle mb-4">
            <button id="customerBtn"
                    type="button"
                    class="toggle-btn active">
                👤 برای مشتری
            </button>
            <button id="personalBtn"
                    type="button"
                    class="toggle-btn">
                👥 برای پرسنل
            </button>
        </div>

        <form id="orderForm" method="POST" action="{{ route('orders.store') }}" class="form-modern">
            @csrf

            <!-- Hidden Input -->
            <input type="hidden" name="personal_id" id="personalIdInput">

            <!-- Table Selector -->
            <div class="mb-4" id="tableSelector">
                <label for="tableId" class="form-label">
                    <span class="text-danger me-1">*</span>
                    شماره میز
                </label>
                <select name="tableId"
                        id="tableId"
                        class="form-select @error('tableId') is-invalid @enderror">
                    <option value="">انتخاب کنید...</option>
                    @foreach ($tables as $table)
                        <option value="{{ $table->id }}" {{ old('tableId') == $table->id ? 'selected' : '' }}>
                            {{ $table->name }}
                        </option>
                    @endforeach
                </select>
                @error('tableId')
                <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <!-- Personal Name Dropdown -->
            <div class="mb-4 d-none" id="personalNameDiv">
                <label for="personalSelect" class="form-label">
                    <span class="text-danger me-1">*</span>
                    نام پرسنل
                </label>
                <select id="personalSelect"
                        class="form-select @error('personal_id') is-invalid @enderror">
                    <option value="">انتخاب کنید...</option>
                    @foreach ($personals as $personal)
                        <option value="{{ $personal->id }}">
                            {{ $personal->name }}
                        </option>
                    @endforeach
                </select>
                @error('personal_id')
                <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <!-- Menu Items Section -->
            <div class="menu-section mb-4">
                <label class="form-label fw-bold mb-3">🍽️ آیتم‌های سفارش</label>

                <div id="menuItemsList" class="menu-items-list">
                    <!-- Menu items will be added here -->
                </div>

                <button type="button"
                        class="btn btn-outline-success mt-3"
                        onclick="addMenuItem()">
                    ➕ افزودن آیتم منو
                </button>
            </div>

            <!-- Hidden Menu Items Input -->
            <input type="hidden" name="menu_item_ids" id="menuItemIdsInput">

            <!-- Error Message for Menu Items -->
            <div id="menuError" class="alert alert-danger d-none mb-4">
                لطفاً حداقل یک آیتم به سفارش اضافه کنید
            </div>

            <!-- Action Buttons -->
            <div class="row mt-5">
                <div class="col-6">
                    <a href="{{ route('orders.daily.page') }}"
                       class="btn btn-secondary w-100 py-3">
                        ↩️ بازگشت
                    </a>
                </div>
                <div class="col-6">
                    <button type="submit"
                            class="btn-submit w-100 py-3">
                        💾 ثبت سفارش
                    </button>
                </div>
            </div>
        </form>
    </div>

@endsection

@section('scripts')

    <script>
        // Menu Items Data
        const menuItems = @json($menuItems);

        // Add Menu Item Row
        function addMenuItem() {
            const container = document.getElementById('menuItemsList');

            const row = document.createElement('div');
            row.classList.add('menu-item-row');
            row.innerHTML = `
            <div class="row g-3 align-items-center mb-3">
                <div class="col-md-7">
                    <select class="form-select menu-item-select @error('menu_item_ids') is-invalid @enderror">
                        <option value="">انتخاب آیتم منو...</option>
                        ${menuItems.map(item =>
                `<option value="${item.id}">${item.name}</option>`
            ).join('')}
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="number"
                           class="form-control menu-item-qty"
                           placeholder="تعداد"
                           min="1"
                           value="1">
                </div>
                <div class="col-md-2">
                    <button type="button"
                            class="btn btn-outline-danger w-100"
                            onclick="removeMenuItem(this)">
                        🗑️ حذف
                    </button>
                </div>
            </div>
        `;

            container.appendChild(row);
        }

        // Remove Menu Item Row
        function removeMenuItem(btn) {
            const container = document.getElementById('menuItemsList');
            btn.closest('.menu-item-row').remove();
        }

        // Toggle: Customer Mode
        document.getElementById('customerBtn').addEventListener('click', function () {
            this.classList.add('active');
            document.getElementById('personalBtn').classList.remove('active');
            document.getElementById('personalNameDiv').classList.add('d-none');
            document.getElementById('tableSelector').classList.remove('d-none');
            document.getElementById('personalIdInput').value = '';
        });

        // Toggle: Staff Mode
        document.getElementById('personalBtn').addEventListener('click', function () {
            this.classList.add('active');
            document.getElementById('customerBtn').classList.remove('active');
            document.getElementById('personalNameDiv').classList.remove('d-none');
            document.getElementById('tableSelector').classList.add('d-none');
        });

        // Save Personal ID
        document.getElementById('personalSelect').addEventListener('change', function () {
            document.getElementById('personalIdInput').value = this.value;
        });

        // Form Submit - Collect Menu Items
        document.getElementById('orderForm').addEventListener('submit', function (e) {
            const selects = document.querySelectorAll('.menu-item-select');
            const qtys = document.querySelectorAll('.menu-item-qty');
            const pairs = [];

            for (let i = 0; i < selects.length; i++) {
                const id = selects[i].value;
                const qty = qtys[i].value;
                if (id && qty) {
                    pairs.push(`${id}:${qty}`);
                }
            }

            document.getElementById('menuItemIdsInput').value = pairs.join(',');

            // Validate at least one item
            if (pairs.length === 0) {
                e.preventDefault();
                document.getElementById('menuError').classList.remove('d-none');
                return false;
            }
        });
    </script>

    <style>
        /* Order Type Toggle */
        .order-type-toggle {
            display: flex;
            gap: 12px;
            padding: 8px;
            background: #f8f9fa;
            border-radius: 12px;
            width: fit-content;
        }

        .toggle-btn {
            padding: 12px 24px;
            border: 2px solid transparent;
            border-radius: 8px;
            background: transparent;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #6c757d;
        }

        .toggle-btn:hover {
            background: #fff;
            color: #0d6efd;
        }

        .toggle-btn.active {
            background: linear-gradient(135deg, #0d6efd, #0dcaf0);
            color: #fff;
            box-shadow: 0 4px 15px rgba(13, 110, 253, 0.3);
        }

        /* Menu Items Section */
        .menu-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 12px;
            border: 2px dashed #dee2e6;
        }

        .menu-item-row {
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

@endsection
