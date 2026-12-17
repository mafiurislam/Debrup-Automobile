<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — DEBRUP AUTOMOBILE SOLUTION</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #061229 0%, #091B3A 45%, #15459B 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            width: 100%;
            max-width: 440px;
            background: #FFFFFF;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 28px 65px rgba(0, 0, 0, 0.42);
            border-top: 5px solid #F97316;
        }
        .login-header {
            background: linear-gradient(135deg, #091B3A, #15459B);
            color: #fff;
            padding: 32px 28px 26px;
            text-align: center;
        }
        .login-badge {
            width: 64px;
            height: 64px;
            border-radius: 18px;
            background: linear-gradient(135deg, #F97316, #F59E0B);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 14px;
            box-shadow: 0 10px 24px rgba(249, 115, 22, 0.4);
        }
        .btn-login {
            background: linear-gradient(135deg, #F97316, #F59E0B);
            border: none;
            color: #fff;
            font-weight: 700;
            border-radius: 12px;
            padding: 12px;
        }
        .btn-login:hover {
            filter: brightness(1.05);
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header">
            @if(!empty($siteSettings['logo']))
                <img src="{{ \App\Support\MediaStorage::url($siteSettings['logo']) }}" alt="Logo" style="height:64px;width:auto;max-width:250px;object-fit:contain;border-radius:14px;background:#fff;padding:6px 12px;margin-bottom:14px;box-shadow:0 10px 24px rgba(0,0,0,0.28);">
            @else
                <div class="login-badge">
                    <i class="fa-solid fa-gears"></i>
                </div>
            @endif
            <h1 class="h4 fw-bold mb-1" style="font-family:'Plus Jakarta Sans',sans-serif;">DEBRUP AUTOMOBILE</h1>
            <div class="small text-warning fw-semibold">Administrator Control Panel</div>
        </div>

        <div class="p-4 p-md-5">
            @if(session('success'))
                <div class="alert alert-success small rounded-3 py-2">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger small rounded-3 py-2">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger small rounded-3 py-2">
                    <i class="fa-solid fa-circle-exclamation me-1"></i>{{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold text-primary">Admin Username or Email</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light"><i class="fa-solid fa-user-shield text-primary"></i></span>
                        <input type="text" name="login" value="{{ old('login') }}" class="form-control fs-6" placeholder="Enter admin username" required autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-primary">Password</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light"><i class="fa-solid fa-lock text-primary"></i></span>
                        <input type="password" name="password" class="form-control fs-6" placeholder="Enter password" required>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="rememberMe">
                        <label class="form-check-label small text-muted" for="rememberMe">Keep me signed in</label>
                    </div>
                    <a href="{{ route('home') }}" class="small text-decoration-none fw-semibold">
                        <i class="fa-solid fa-arrow-left me-1"></i>Back to Website
                    </a>
                </div>

                <button type="submit" class="btn btn-login w-100 shadow-sm">
                    <i class="fa-solid fa-right-to-bracket me-2"></i>Sign In to Dashboard
                </button>
            </form>
        </div>
    </div>
</body>
</html>
