<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ورود</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { font-family: Tahoma, sans-serif; background: #111; min-height: 100vh; margin: 0; padding: 16px; display: flex; align-items: center; justify-content: center; }
        .card { max-width: 340px; width: 100%; }
    </style>
</head>
<body>
    <div class="card shadow">
        <div class="card-body p-4">
            <h5 class="text-center mb-4">پنل کنترل</h5>

            @if($errors->any())
                <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('owner.login.submit') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <input type="text" name="username" class="form-control" placeholder="نام کاربری" required autofocus>
                </div>
                <div class="mb-3">
                    <input type="password" name="password" class="form-control" placeholder="رمز عبور" required>
                </div>
                <button class="btn btn-dark w-100">ورود</button>
            </form>
        </div>
    </div>
</body>
</html>
