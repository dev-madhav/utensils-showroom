{{-- resources/views/errors/403.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>403 — Access Denied</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">
<div class="text-center">
    <div class="display-1 fw-bold text-danger mb-3">403</div>
    <i class="bi bi-shield-lock-fill fs-1 text-danger d-block mb-3"></i>
    <h4 class="fw-bold mb-2">Access Denied</h4>
    <p class="text-muted mb-4">You don't have permission to access this resource.</p>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary me-2">
        <i class="bi bi-grid me-2"></i>Go to Dashboard
    </a>
    <a href="javascript:history.back()" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Go Back
    </a>
</div>
</body>
</html>
