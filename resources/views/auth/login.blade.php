<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login - Universitas Pamulang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #dbeafe, #fdf2d0);
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            border: 0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .2);
        }
        .login-card .card-header {
            background: #f9c40f;
            text-align: center;
            font-weight: 700;
            padding: 16px;
            border: 0;
        }
        .btn-unpam {
            background: #f9c40f;
            border: 0;
            font-weight: 600;
            color: #000;
        }
        .btn-unpam:hover {
            background: #e0b00c;
            color: #000;
        }
        .form-control:focus {
            border-color: #f9c40f;
            box-shadow: 0 0 0 .2rem rgba(249, 196, 15, .25);
        }
    </style>
</head>
<body>

<div class="card login-card">
    <div class="card-header">Admin Login</div>

    <div class="card-body p-4">
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror" required autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input id="password" type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-unpam w-100">Login</button>
        </form>

        <p class="text-center text-muted small mt-3 mb-0">
            Demo Login: admin@gmail.com / admin12345
        </p>
    </div>
</div>

</body>
</html>