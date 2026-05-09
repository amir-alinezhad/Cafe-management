<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'صفحه')</title>

    <!-- Bootstrap RTL -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet" />

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

    <style>
        * {
            font-family: 'Vazirmatn', sans-serif;
        }

        body {
            direction: rtl;
            background-color: #f0f2f5;
            min-height: 100vh;
            margin: 0;
        }

        /* ============================================
           SIDEBAR
        ============================================ */
        .sidebar {
            position: fixed;
            top: 0;
            right: 0;
            height: 100vh;
            width: 260px;
            background: linear-gradient(180deg, #1a1a2e 0%, #16213e 100%);
            padding: 24px 16px;
            overflow-y: auto;
            overflow-x: hidden;
            transition: all 0.3s ease;
            z-index: 1000;
            box-shadow: -4px 0 20px rgba(0, 0, 0, 0.15);
        }

        .sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 4px;
        }

        .sidebar.collapsed {
            width: 70px;
            padding: 24px 8px;
        }

        /* Toggle Button */
        .sidebar-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border: none;
            border-radius: 10px;
            color: #fff;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 24px;
        }

        .sidebar-toggle:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: scale(1.05);
        }

        .sidebar.collapsed .sidebar-toggle {
            width: 100%;
        }

        /* Sidebar Logo/Title */
        .sidebar-brand {
            text-align: center;
            color: #fff;
            margin-bottom: 32px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .sidebar-brand h4 {
            font-weight: 700;
            font-size: 1.1rem;
            margin: 0;
        }

        .sidebar-brand small {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.75rem;
        }

        .sidebar.collapsed .sidebar-brand {
            display: none;
        }

        /* Menu Items */
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu li {
            margin-bottom: 6px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            white-space: nowrap;
            overflow: hidden;
        }

        .sidebar-menu a .icon {
            font-size: 1.2rem;
            min-width: 24px;
            text-align: center;
        }

        .sidebar-menu a .text {
            transition: opacity 0.3s ease;
        }

        .sidebar-menu a:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            padding-right: 24px;
        }

        .sidebar-menu a.active {
            background: linear-gradient(90deg, #0d6efd, #0dcaf0);
            color: #fff;
            box-shadow: 0 4px 15px rgba(13, 110, 253, 0.4);
        }

        .sidebar.collapsed .sidebar-menu a .text {
            opacity: 0;
            width: 0;
        }

        .sidebar.collapsed .sidebar-menu a {
            justify-content: center;
            padding: 12px;
        }

        /* ============================================
           MAIN CONTENT
        ============================================ */
        .main-wrapper {
            margin-right: 260px;
            min-height: 100vh;
            transition: margin-right 0.3s ease;
            padding: 24px;
        }

        .main-wrapper.expanded {
            margin-right: 70px;
        }

        /* Header */
        .page-header {
            background: #fff;
            border-radius: 16px;
            padding: 24px 28px;
            margin-bottom: 24px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-header h2 {
            font-weight: 700;
            font-size: 1.5rem;
            color: #1a1a2e;
            margin: 0;
        }

        .page-header .breadcrumb {
            margin: 8px 0 0 0;
            font-size: 0.85rem;
            color: #6c757d;
        }

        .page-header .breadcrumb a {
            color: #0d6efd;
            text-decoration: none;
        }

        .page-header-actions {
            display: flex;
            gap: 12px;
        }

        /* Content Cards */
        .content-card {
            background: #fff;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
            margin-bottom: 24px;
        }

        /* Tables */
        .table-modern {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .table-modern thead th {
            background: #f8f9fa;
            font-weight: 600;
            font-size: 0.85rem;
            color: #495057;
            padding: 14px 16px;
            text-align: right;
            border-bottom: 2px solid #e9ecef;
        }

        .table-modern tbody td {
            padding: 14px 16px;
            border-bottom: 1px solid #f1f3f5;
            vertical-align: middle;
            font-size: 0.9rem;
        }

        .table-modern tbody tr:hover {
            background: #f8fafc;
        }

        .table-modern tbody tr:last-child td {
            border-bottom: none;
        }

        /* Buttons */
        .btn-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 0.9rem;
        }

        .btn-action:hover {
            transform: translateY(-2px);
        }

        .btn-action.edit {
            background: #e7f5ff;
            color: #0d6efd;
        }

        .btn-action.delete {
            background: #fff5f5;
            color: #fa5252;
        }

        /* Forms */
        .form-modern .form-label {
            font-weight: 500;
            font-size: 0.9rem;
            color: #495057;
            margin-bottom: 8px;
        }

        .form-modern .form-control,
        .form-modern .form-select {
            border-radius: 10px;
            padding: 12px 16px;
            border: 1px solid #dee2e6;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }

        .form-modern .form-control:focus,
        .form-modern .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1);
        }

        .btn-submit {
            background: linear-gradient(135deg, #0d6efd, #0dcaf0);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 12px 32px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(13, 110, 253, 0.3);
        }

        /* Badges */
        .badge-modern {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .badge-success {
            background: #d1e7dd;
            color: #0f5132;
        }

        .badge-danger {
            background: #f8d7da;
            color: #842029;
        }

        /* Alerts */
        .alert-modern {
            border-radius: 12px;
            padding: 16px 20px;
            border: none;
        }

        /* Background Pattern */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url('https://dehlizcafe.com/wp-content/uploads/2025/02/dehliz-logo.svg');
            background-size: 400px;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 0.03;
            z-index: -1;
            pointer-events: none;
        }

        /* ============================================
           RESPONSIVE
        ============================================ */
        @media (max-width: 1200px) {
            .sidebar {
                width: 220px;
            }

            .main-wrapper {
                margin-right: 220px;
            }
        }

        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(100%);
                width: 260px;
            }

            .sidebar.mobile-open {
                transform: translateX(0);
            }

            .main-wrapper {
                margin-right: 0;
                padding: 16px;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
            }
        }

        @media (max-width: 576px) {
            .main-wrapper {
                padding: 12px;
            }

            .content-card {
                padding: 16px;
                border-radius: 12px;
            }

            .page-header {
                padding: 16px;
                border-radius: 12px;
            }
        }
    </style>
</head>
<body>

<!-- Mobile Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <!-- Toggle Button -->
    <button class="sidebar-toggle" id="sidebarToggle" title="باز/بسته کردن منو">
        ☰
    </button>

    <!-- Brand -->
    <div class="sidebar-brand">
        <h4>☕ کافه Dehliz</h4>
        <small>پنل مدیریت</small>
    </div>

    <!-- Menu -->
    <ul class="sidebar-menu">
        <li>
            <a href="{{ route('items.index') }}">
                <span class="icon">📋</span>
                <span class="text">لیست منو</span>
            </a>
        </li>
        <li>
            <a href="{{ route('products.index') }}">
                <span class="icon">📦</span>
                <span class="text">لیست محصولات (انباری)</span>
            </a>
        </li>
        <li>
            <a href="{{ route('products.create') }}">
                <span class="icon">➕</span>
                <span class="text">افزودن محصول (انباری)</span>
            </a>
        </li>
        <li>
            <a href="{{ route('ingredients.create') }}">
                <span class="icon">⚙️</span>
                <span class="text">تنظیمات آیتم‌ها</span>
            </a>
        </li>
        <li>
            <a href="{{ route('products.flow.index') }}">
                <span class="icon">🔄</span>
                <span class="text">مدیریت ورود و خروج کالا</span>
            </a>
        </li>
        <li>
            <a href="{{ route('orders.showForm') }}">
                <span class="icon">🛒</span>
                <span class="text">ثبت سفارش</span>
            </a>
        </li>
        <li>
            <a href="{{ route('orders.daily.page') }}">
                <span class="icon">📋</span>
                <span class="text">لیست سفارشات</span>
            </a>
        </li>
        <li>
            <a href="{{ route('personals.list') }}">
                <span class="icon">👥</span>
                <span class="text">لیست پرسنل</span>
            </a>
        </li>
        <li>
            <a href="{{ route('personals.orders.daily.page') }}">
                <span class="icon">📊</span>
                <span class="text">سفارشات پرسنل</span>
            </a>
        </li>
    </ul>
</aside>

<!-- Main Content -->
<main class="main-wrapper" id="mainContent">
    @yield('content')
</main>

<!-- Scripts -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        const toggleBtn = document.getElementById('sidebarToggle');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        // Toggle Sidebar
        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
        });

        // Mobile: Close sidebar when clicking overlay
        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', () => {
                sidebar.classList.remove('mobile-open');
            });
        }

        // Mobile: Open sidebar on toggle click
        if (window.innerWidth <= 992) {
            sidebar.classList.add('mobile-open');
            toggleBtn.addEventListener('click', () => {
                sidebar.classList.toggle('mobile-open');
            });
        }

        // Active menu highlighting
        const currentPath = window.location.pathname;
        document.querySelectorAll('.sidebar-menu a').forEach(link => {
            if (link.getAttribute('href') === currentPath) {
                link.classList.add('active');
            }
        });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')

</body>
</html>
