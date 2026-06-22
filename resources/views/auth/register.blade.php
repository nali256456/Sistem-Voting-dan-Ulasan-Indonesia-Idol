<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — Indonesia Idol Voting</title>
    <link rel="icon" type="image/png" href="{{ asset('image/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --blue-deep: #0a1628; --blue-mid: #1a3a6b;
            --blue-primary: #1e56b0; --blue-bright: #2979d8;
            --gold: #f4c430;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, var(--blue-deep) 0%, var(--blue-mid) 60%, #1e3a8a 100%);
            display: flex; align-items: center; justify-content: center;
            padding: 2rem 1rem;
        }
        .auth-card {
            background: white; border-radius: 24px; padding: 2.5rem;
            width: 100%; max-width: 460px;
            box-shadow: 0 30px 80px rgba(0,0,0,0.4);
        }
        .auth-logo {
            font-family: 'Playfair Display', serif;
            font-weight: 800; font-size: 1.6rem;
            color: var(--blue-deep); text-align: center; margin-bottom: 0.25rem;
        }
        .auth-logo span { color: var(--blue-primary); }
        .auth-subtitle { text-align: center; color: #5b6e9a; font-size: 0.875rem; margin-bottom: 1.75rem; }
        .form-label-idol { font-weight: 600; font-size: 0.85rem; color: var(--blue-deep); margin-bottom: 0.4rem; }
        .form-control-idol {
            border: 2px solid #e2eaf8; border-radius: 10px;
            padding: 0.7rem 1rem 0.7rem 2.75rem; font-size: 0.9rem;
            transition: all 0.2s; color: var(--blue-deep); width: 100%;
        }
        .form-control-idol:focus { border-color: var(--blue-primary); box-shadow: 0 0 0 3px rgba(30,86,176,0.12); outline: none; }
        .input-wrap { position: relative; }
        .input-icon { position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #5b6e9a; font-size: 1rem; }
        .btn-register {
            background: linear-gradient(135deg, var(--blue-primary), var(--blue-bright));
            border: none; color: white; font-weight: 700;
            border-radius: 12px; padding: 0.8rem; width: 100%;
            font-size: 0.95rem; transition: all 0.2s; cursor: pointer;
        }
        .btn-register:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(41,121,216,0.4); }

.logo {
    width: 80px;
    height: 80px;
    display: block;
    margin: 0 auto 1rem;
    border-radius: 50%;
    object-fit: cover;
}

        .auth-link {
    color: var(--blue-primary);
    font-weight: 600;
    text-decoration: none;
    font-size: 0.875rem;
}

.is-invalid-idol {
    border-color: #dc3545 !important;
}

.invalid-feedback {
    font-size: 0.8rem;
}
    </style>
</head>
<body>
<!-- LOGO -->
<div class="auth-card">
    <img src="{{ asset('image/logo.png') }}" alt="Logo" class="logo">
    <div class="auth-logo">Indonesia<span> Idol</span></div>
    <div class="auth-subtitle">Buat akun untuk mulai voting & ulasan</div>

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label-idol">Nama Lengkap</label>
            <div class="input-wrap">
                <i class="bi bi-person-fill input-icon"></i>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="form-control-idol @error('name') is-invalid-idol @enderror"
                       placeholder="Masukkan nama lengkap" required>
            </div>
            @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label-idol">Email</label>
            <div class="input-wrap">
                <i class="bi bi-envelope-fill input-icon"></i>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="form-control-idol @error('email') is-invalid-idol @enderror"
                       placeholder="contoh@email.com" required>
            </div>
            @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label-idol">No. Telepon <span style="color:#9ba8c0;font-weight:400;">(opsional)</span></label>
            <div class="input-wrap">
                <i class="bi bi-telephone-fill input-icon"></i>
                <input type="text" name="phone" value="{{ old('phone') }}"
                       class="form-control-idol" placeholder="08xxxxxxxxxx">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label-idol">Password</label>
            <div class="input-wrap">
                <i class="bi bi-lock-fill input-icon"></i>
                <input type="password" name="password"
                       class="form-control-idol @error('password') is-invalid-idol @enderror"
                       placeholder="Minimal 6 karakter" required>
            </div>
            @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        <div class="mb-4">
            <label class="form-label-idol">Konfirmasi Password</label>
            <div class="input-wrap">
                <i class="bi bi-lock-fill input-icon"></i>
                <input type="password" name="password_confirmation"
                       class="form-control-idol" placeholder="Ulangi password" required>
            </div>
        </div>

        <button type="submit" class="btn-register">
            <i class="bi bi-person-plus-fill me-2"></i>Daftar Sekarang
        </button>
    </form>

    <p class="text-center mt-3 mb-0" style="font-size:0.875rem;color:#5b6e9a;">
        Sudah punya akun? <a href="{{ route('login') }}" class="auth-link">Masuk di sini</a>
    </p>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
