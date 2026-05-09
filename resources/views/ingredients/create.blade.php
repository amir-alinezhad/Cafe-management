@extends('layouts.app')

@section('title', 'تنظیم مواد آیتم‌های منو')

@section('content')
    <div class="container mt-5">
        <h4 class="mb-4">تنظیم مواد تشکیل‌دهنده آیتم منو</h4>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('ingredients.store') }}">
            @csrf

            <div class="mb-4">
                <label for="name" class="block text-sm font-medium">نام آیتم منو:</label>
                <input type="text" name="name" id="name" class="form-input mt-1 block w-full" placeholder="مثلاً: ساندویچ ژامبون مخصوص" required>
            </div>

            <div id="products-wrapper">
                <div class="row product-group mb-3">
                    <div class="col-md-6">
                        <label class="form-label">محصول</label>
                        <select name="products[]" class="form-select">
                            <option value="">انتخاب کنید</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }} ({{ $product->unit }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">مقدار</label>
                        <input type="number" name="quantities[]" step="0.01" class="form-control" placeholder="مثلاً 0.5">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="button" class="btn btn-danger remove-product w-100">حذف</button>
                    </div>
                </div>
            </div>

            <button type="button" id="add-product" class="btn btn-secondary mt-2">افزودن محصول دیگر</button>
            <br><br>
            <button type="submit" class="btn btn-primary">ذخیره</button>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        document.getElementById('add-product').addEventListener('click', function () {
            const wrapper = document.getElementById('products-wrapper');
            const firstGroup = document.querySelector('.product-group');
            const newGroup = firstGroup.cloneNode(true);

            // مقدارهای قبلی را پاک کن
            newGroup.querySelector('select').value = '';
            newGroup.querySelector('input').value = '';

            wrapper.appendChild(newGroup);
        });

        document.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-product')) {
                const groups = document.querySelectorAll('.product-group');
                if (groups.length > 1) {
                    e.target.closest('.product-group').remove();
                }
            }
        });
    </script>
@endsection
