<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>ورود به سیستم</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet" />
    <style>
        body, html {
            height: 100%;
            margin: 0;
        }

        .login-container {
            position: relative;
            height: 100vh;
            background-color: #f8f9fa;
            overflow: hidden;
        }

        .login-container::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: url('https://dehlizcafe.com/wp-content/uploads/2025/02/dehliz-logo.svg') no-repeat center center;
            background-size: contain;
            opacity: 0.3;
            z-index: 0;
        }

        .login-card {
            z-index: 1;
            position: relative;
        }
    </style>
</head>
<body>

<div class="container login-container d-flex justify-content-center align-items-center">

    <div class="card p-4 shadow-sm login-card" style="min-width: 350px; max-width: 400px; width: 100%;">
        <h4 class="mb-4 text-center">ورود به حساب کاربری</h4>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">نام کاربری</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required autofocus />
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">رمز عبور</label>
                <input type="password" name="password" id="password" class="form-control" required />
            </div>

            <button type="submit" class="btn btn-primary w-100">ورود</button>
        </form>
    </div>
</div>

</body>
</html>
