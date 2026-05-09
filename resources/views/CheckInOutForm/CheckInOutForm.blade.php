@extends('layouts.app')

@section('title', 'مدیریت ورود و خروج کالا')

@section('content')

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h2>🔄 مدیریت ورود و خروج کالا</h2>
            <nav class="breadcrumb">
                <a href="#">داشبورد</a> / ورود و خروج کالا
            </nav>
        </div>
    </div>

    <!-- Form Card -->
    <div class="content-card">

        <!-- Form -->
        <form id="productForm" class="form-modern">

            <!-- Header with Buttons -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">📝 ثبت ورودی/خروجی محصولات</h4>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-success" id="btnAddRow">
                        ➕ افزودن ردیف
                    </button>
                    <button type="submit" class="btn-submit">
                        💾 ثبت همه
                    </button>
                </div>
            </div>

            <!-- Product Rows Container -->
            <div class="product-rows-container">
                <div class="row g-3 mb-3 fw-bold text-muted small">
                    <div class="col-md-4">محصول</div>
                    <div class="col-md-2">واحد</div>
                    <div class="col-md-2">نوع</div>
                    <div class="col-md-1">تعداد</div>
                    <div class="col-md-2">قیمت (تومان)</div>
                    <div class="col-md-1"></div>
                </div>
                <div id="productRows"></div>
            </div>

            <!-- Message Area -->
            <div id="message" class="mt-3"></div>
        </form>
    </div>

    <!-- Records Section (Hidden by Default) -->
    <div class="content-card mt-4 d-none" id="recordsSection">
        <h4 class="mb-4">📋 سوابق ثبت شده</h4>
        <div id="recordsTable"></div>
    </div>

@endsection

@section('scripts')

    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function () {
            // Variables
            let rowIndex = 0;
            const csrfToken = $('meta[name="csrf-token"]').attr('content');
            let productsData = [];

            // Fetch Products List
            function fetchProducts(callback) {
                $.get('/products/list', function (data) {
                    productsData = data.map(item => ({
                        id: item.id,
                        text: item.name
                    }));
                    if (typeof callback === 'function') callback();
                });
            }

            // Initialize Select2
            function initializeSelect2($select) {
                $select.select2({
                    data: productsData,
                    placeholder: 'انتخاب محصول...',
                    width: '100%',
                    dir: 'rtl'
                });
            }

            // Update Unit Display
            function updateUnit($row, productId) {
                $.get(`/products/${productId}/unit`, function (data) {
                    $row.find('.unit-display').val(data.unit);
                }).fail(() => {
                    $row.find('.unit-display').val('');
                });
            }

            // Toggle Price Input
            function togglePriceInput($row) {
                const type = $row.find('select.product-type').val();
                const $priceInput = $row.find('input.product-price');

                if (type === 'ورودی') {
                    $priceInput.prop('readonly', false).prop('required', true);
                    $priceInput.closest('.col-md-2').removeClass('opacity-50');
                } else {
                    $priceInput.prop('readonly', true).val('').prop('required', false);
                    $priceInput.closest('.col-md-2').addClass('opacity-50');
                }
            }

            // Add New Row
            function addRow() {
                const currentIndex = rowIndex;
                const html = `
                <div class="row g-3 mb-3 product-row align-items-center" data-index="${currentIndex}">
                    <div class="col-md-4">
                        <select class="form-select product-select"
                                name="products[${currentIndex}][id]"
                                required>
                            <option value="">انتخاب محصول...</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="text"
                               class="form-control unit-display bg-light"
                               readonly
                               name="products[${currentIndex}][unit]"
                               placeholder="واحد">
                    </div>
                    <div class="col-md-2">
                        <select class="form-select product-type"
                                name="products[${currentIndex}][type]"
                                required>
                            <option value="ورودی" selected>ورودی</option>
                            <option value="خروجی">خروجی</option>
                        </select>
                    </div>
                    <div class="col-md-1">
                        <input type="number"
                               class="form-control product-qty"
                               name="products[${currentIndex}][quantity]"
                               min="1"
                               value="1"
                               required>
                    </div>
                    <div class="col-md-2">
                        <input type="number"
                               step="0.01"
                               min="0"
                               class="form-control product-price"
                               name="products[${currentIndex}][price]"
                               placeholder="قیمت">
                    </div>
                    <div class="col-md-1">
                        <button type="button"
                                class="btn btn-outline-danger btn-remove-row w-100"
                                title="حذف این ردیف">
                            🗑️
                        </button>
                    </div>
                </div>
            `;

                $('#productRows').append(html);

                const $row = $(`#productRows .product-row[data-index="${currentIndex}"]`);
                const $select = $row.find('.product-select');

                initializeSelect2($select);

                $select.on('change', function () {
                    updateUnit($row, $(this).val());
                });

                $row.find('.product-type').on('change', function () {
                    togglePriceInput($row);
                });

                togglePriceInput($row);

                rowIndex++;
            }

            // Add Row Button Click
            $(document).on('click', '#btnAddRow', function () {
                addRow();
            });

            // Remove Row Button Click
            $(document).on('click', '.btn-remove-row', function () {
                const $row = $(this).closest('.product-row');
                const $select = $row.find('.product-select');

                if ($select.hasClass('select2-hidden-accessible')) {
                    $select.select2('destroy');
                }

                $row.fadeOut(300, function () {
                    $(this).remove();
                });
            });

            // Form Submit
            $(document).on('submit', '#productForm', function (e) {
                e.preventDefault();

                $.ajax({
                    url: '{{ route("products.flow.store") }}',
                    method: 'POST',
                    data: $(this).serialize(),
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    success: function (response) {
                        $('#message').html(`
                        <div class="alert alert-success alert-modern">
                            ✅ اطلاعات با موفقیت ذخیره شد!
                        </div>
                    `);

                        $('#productRows').empty();
                        rowIndex = 0;
                        addRow();
                        loadRecords();

                        setTimeout(() => {
                            $('#message').html('');
                        }, 3000);
                    },
                    error: function (xhr) {
                        $('#message').html(`
                        <div class="alert alert-danger alert-modern">
                            ❌ خطا در ذخیره اطلاعات
                        </div>
                    `);
                        console.error(xhr.responseText);
                    }
                });
            });

            // Load Records Table
            function loadRecords() {
                $.get('/products/flows/list', function (data) {
                    // اگه رکوردی نبود، کل بخش رو مخفی کن
                    if (data.length === 0) {
                        $('#recordsSection').addClass('d-none');
                        return;
                    }

                    // اگه رکوردی هست، بخش رو نمایش بده
                    $('#recordsSection').removeClass('d-none');

                    let html = `
                    <div class="table-responsive">
                        <table class="table-modern">
                            <thead>
                                <tr>
                                    <th>ردیف</th>
                                    <th>محصول</th>
                                    <th>نوع</th>
                                    <th>تعداد</th>
                                    <th>واحد</th>
                                    <th>قیمت</th>
                                    <th>تاریخ</th>
                                    <th>عملیات</th>
                                </tr>
                            </thead>
                            <tbody>
                `;

                    data.forEach((item, index) => {
                        const typeClass = item.type === 'ورودی' ? 'badge-success' : 'badge-danger';
                        const typeIcon = item.type === 'ورودی' ? '⬆️' : '⬇️';

                        html += `
                        <tr data-id="${item.id}">
                            <td>
                                <span class="badge-modern badge-secondary">
                                    ${index + 1}
                                </span>
                            </td>
                            <td class="fw-semibold">${item.product?.name || '-'}</td>
                            <td>
                                <span class="badge-modern ${typeClass}">
                                    ${typeIcon} ${item.type}
                                </span>
                            </td>
                            <td>${number_format(item.quantity)}</td>
                            <td>${item.unit}</td>
                            <td>${item.price ? number_format(item.price) : '-'}</td>
                            <td class="text-muted">
                                ${new Date(item.created_at).toLocaleDateString('fa-IR')}
                            </td>
                            <td>
                                <button class="btn-action delete btn-delete-record"
                                        title="حذف"
                                        data-id="${item.id}">
                                    🗑️
                                </button>
                            </td>
                        </tr>
                    `;
                    });

                    html += `
                            </tbody>
                        </table>
                    </div>
                `;

                    $('#recordsTable').html(html);
                });
            }

            // Delete Record
            $(document).on('click', '.btn-delete-record', function () {
                const id = $(this).data('id');

                if (confirm('آیا از حذف این رکورد مطمئن هستید؟')) {
                    $.ajax({
                        url: `/products/flows/${id}`,
                        type: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken
                        },
                        success: function () {
                            loadRecords();
                            $('#message').html(`
                            <div class="alert alert-success alert-modern">
                                ✅ رکورد با موفقیت حذف شد!
                            </div>
                        `);
                            setTimeout(() => {
                                $('#message').html('');
                            }, 3000);
                        },
                        error: function () {
                            $('#message').html(`
                            <div class="alert alert-danger alert-modern">
                                ❌ خطا در حذف رکورد!
                            </div>
                        `);
                        }
                    });
                }
            });

            // Number formatter helper
            function number_format(num) {
                return new Intl.NumberFormat('fa-IR').format(num);
            }

            // Initialize
            fetchProducts(() => {
                addRow();
                loadRecords();
            });
        });
    </script>

    <style>
        /* Product Rows Container */
        .product-rows-container {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 12px;
            border: 2px dashed #dee2e6;
        }

        /* Product Row */
        .product-row {
            background: #fff;
            padding: 16px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .product-row:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        /* Type Select Colors */
        .product-type option[value="ورودی"] {
            background-color: #d1e7dd;
            color: #0f5132;
        }

        .product-type option[value="خروجی"] {
            background-color: #f8d7da;
            color: #842029;
        }
    </style>

@endsection
