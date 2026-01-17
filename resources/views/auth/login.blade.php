<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - JIS HRMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #1a1d29 0%, #2c2f3f 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center
        }

        .login-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .3);
            max-width: 400px;
            width: 100%
        }

        .login-header {
            background: linear-gradient(135deg, #d4af37 0%, #f4d03f 100%);
            padding: 2rem;
            text-align: center
        }

        .login-header h2 {
            color: #1a1d29;
            font-weight: bold;
            margin: 0
        }

        .login-body {
            padding: 2rem
        }

        .btn-gold {
            background: linear-gradient(135deg, #d4af37 0%, #f4d03f 100%);
            border: none;
            color: #1a1d29;
            font-weight: 600
        }

        .btn-gold:hover {
            background: linear-gradient(135deg, #c49b2f 0%, #e5c236 100%);
            color: #1a1d29
        }
    </style>
</head>

<body>
    <div class="login-card">
        <div class="login-header">
            <i class="bi bi-briefcase-fill fs-1"></i>
            <h2>JIS HRMS</h2>
            <p class="mb-0 text-dark">Human Resource Management</p>
        </div>
        <div class="login-body">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                @if ($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required
                            autofocus>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label" for="remember">Remember Me</label>
                </div>
                <button type="submit" class="btn btn-gold w-100 py-2">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </button>
                <div class="mt-3 text-center">
                    <small class="text-muted">Default: admin@jis.com / password</small>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
