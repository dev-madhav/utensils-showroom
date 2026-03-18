<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — Utensils Showroom</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<style>
    body { background: #f0f2f7; min-height: 100vh; display: flex; align-items: center; }
    .login-card { border-radius: 16px; border: none; box-shadow: 0 8px 32px rgba(0,0,0,.08); }
    .login-brand { background: #1a1f2e; border-radius: 16px 16px 0 0; padding: 32px; text-align: center; }
    .login-brand h2 { color: #fff; font-weight: 700; margin: 0; }
    .login-brand p { color: #6b7a99; margin: 4px 0 0; font-size: .9rem; }
    .form-control:focus { border-color: #4f8ef7; box-shadow: 0 0 0 3px rgba(79,142,247,.15); }
    .btn-login { background: #4f8ef7; border: none; padding: 10px; font-weight: 600; border-radius: 8px; }
    .btn-login:hover { background: #3a7de8; }
</style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="login-card card">
                <div class="login-brand">
                    <h2><i class="bi bi-shop-window me-2"></i>UtensILS</h2>
                    <p>Showroom Management System</p>
                </div>
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-1">Welcome back</h5>
                    <p class="text-muted small mb-4">Sign in to your account</p>

                    @if($errors->any())
                    <div class="alert alert-danger py-2 small">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        {{ $errors->first() }}
                    </div>
                    @endif

                    @if(session('status'))
                    <div class="alert alert-success py-2 small">{{ session('status') }}</div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}" placeholder="admin@showroom.com" required autofocus>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                            </div>
                        </div>
                        <div class="mb-4 d-flex justify-content-between align-items-center">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label small" for="remember">Remember me</label>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-login btn-primary w-100">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                        </button>
                    </form>

                    <div class="mt-4 pt-3 border-top">
                        <p class="text-muted small text-center mb-2">Demo Credentials</p>
                        <div class="d-flex gap-2">
                            <code class="small bg-light p-1 rounded flex-fill text-center">admin@showroom.com</code>
                            <code class="small bg-light p-1 rounded flex-fill text-center">Admin@1234</code>
                        </div>
                    </div>
                </div>
            </div>
            <p class="text-center text-muted small mt-3">
                &copy; {{ date('Y') }} Utensils Showroom Management System
            </p>
        </div>
    </div>
</div>
</body>
</html>
