@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto p-4">

        <h1 class="text-3xl font-bold mb-6 text-center">سفارشات روزانه</h1>

        <div class="mb-6 flex items-center gap-4 justify-center">
            <label for="date" class="font-semibold">انتخاب تاریخ:</label>
            <input type="date" id="date" name="date" class="border rounded px-3 py-2" value="{{ now()->toDateString() }}">
            <button id="loadBtn"
                    class="px-4 py-2 rounded font-semibold"
                    style="background-color: #74c0ff; color: black;">
                نمایش سفارشات
            </button>
        </div>
        <div id="ordersContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {{-- سفارشات بارگذاری می‌شود --}}
        </div>
    </div>

    <script>
        document.getElementById('loadBtn').addEventListener('click', function () {
            const date = document.getElementById('date').value;
            fetch(`/orders/daily/data?date=${date}`)
                .then(res => res.json())
                .then(data => {
                    const container = document.getElementById('ordersContainer');
                    container.innerHTML = '';

                    const orders = data.orders;

                    if (Object.keys(orders).length === 0) {
                        container.innerHTML = `<p class="text-gray-500 col-span-full text-center">سفارشی برای این تاریخ وجود ندارد.</p>`;
                        return;
                    }

                    for (const [group, items] of Object.entries(orders)) {
                        const card = document.createElement('div');
                        card.className = 'bg-white shadow rounded-xl p-4 flex flex-col';

                        const title = document.createElement('h2');
                        title.className = 'text-lg font-bold mb-3 border-b pb-2';
                        title.textContent = group === 'پرسنل' ? 'سفارشات پرسنل' : `میز: ${group}`;
                        card.appendChild(title);

                        const list = document.createElement('ul');
                        list.className = 'space-y-3 overflow-y-auto max-h-64 pr-2';

                        items.forEach(order => {
                            const li = document.createElement('li');
                            li.className = 'p-3 border rounded-md bg-gray-50 flex flex-col gap-2';

                            li.innerHTML = `
                            <div class="flex justify-between items-center">
                                <span class="font-medium">${order.menu_item ?? 'نامشخص'}</span>
                                <span class="text-sm text-gray-600">تعداد: ${order.number ?? '-'}</span>
                            </div>

                            ${(order.name || order.personalName) ? `
                                <div class="text-sm text-gray-700">
                                    ${order.name ?? ''} ${order.personalName ?? ''}
                                    ${order.personalName && order.name ? `<span class="text-blue-600 text-xs">(پرسنل)</span>` : ''}
                                </div>` : ''
                            }

                            <div class="text-xs text-gray-600 bg-blue-200 rounded-full px-3 py-1 w-max mt-1">
                                ثبت شده در: ${order.created_at ?? '-'}
                            </div>

                            <div class="flex gap-2 mt-2">
                                <a href="/orders/${order.id}/edit"
                                   class="text-sm font-semibold px-3 py-1 rounded"
                                   style="background-color: #ffe28a; color: black;">
                                    ویرایش
                                </a>

                                <form action="/orders/${order.id}/delete" method="POST" onsubmit="return confirm('آیا از حذف مطمئن هستید؟');">
                                    @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="text-sm font-semibold px-3 py-1 rounded"
                                    style="background-color: #ff073a; color: black;">
                                حذف سفارش
                            </button>
                        </form>
                    </div>
`;

                            list.appendChild(li);
                        });

                        card.appendChild(list);

                        if (group.trim() === 'پرسنل') {
                            const names = [...new Set(items.map(order => order.name).filter(Boolean))];
                            const nameTag = document.createElement('div');
                            nameTag.className = 'mt-4 bg-cyan-100 text-sm font-semibold px-4 py-2 rounded-full text-gray-800 w-max';
                            nameTag.textContent = `نام پرسنل: ${names.join(', ') || '-'}`;
                            card.appendChild(nameTag);
                        }

                        container.appendChild(card);
                    }
                })
                .catch(() => alert('خطا در دریافت سفارشات.'));
        });

        document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('loadBtn').click();
        });
    </script>
@endsection
