<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/png" href="{{ asset('image/logo.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Indonesia Idol Voting</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --blue-deep: #0a1628;
            --blue-mid: #1a3a6b;
            --blue-primary: #1e56b0;
            --blue-bright: #2979d8;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, var(--blue-deep), var(--blue-mid));
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-card {
            background: white;
            border-radius: 24px;
            padding: 2.5rem;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.3);
        }

        .logo {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 50%;
            display: block;
            margin: 0 auto 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .auth-logo {
            font-family: 'Playfair Display', serif;
            font-weight: 800;
            font-size: 1.7rem;
            text-align: center;
            margin-bottom: 5px;
        }

        .auth-logo span {
            color: var(--blue-primary);
        }

        .auth-subtitle {
            text-align: center;
            font-size: 0.85rem;
            color: #6c7aa0;
            margin-bottom: 25px;
        }

        .form-label-idol {
            font-size: 0.85rem;
            font-weight: 600;
        }

        .form-control-idol {
            border-radius: 10px;
            padding: 0.7rem 1rem;
            border: 2px solid #e2eaf8;
        }

        .form-control-idol:focus {
            border-color: var(--blue-primary);
            box-shadow: 0 0 0 3px rgba(30,86,176,0.1);
        }

        .input-group-idol {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #888;
        }

        .has-icon {
            padding-left: 35px;
        }

        .btn-login {
            background: linear-gradient(135deg, var(--blue-primary), var(--blue-bright));
            color: white;
            border: none;
            border-radius: 12px;
            padding: 10px;
            width: 100%;
            font-weight: 600;
        }

        .btn-google {
            background: #db4437;
            color: white;
            border-radius: 12px;
            padding: 10px;
            width: 100%;
            display: block;
            text-align: center;
            text-decoration: none;
            font-weight: 600;
        }

        .divider {
            text-align: center;
            margin: 20px 0;
            font-size: 0.8rem;
            color: #aaa;
        }

        .auth-link {
            color: var(--blue-primary);
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>

<body>

<div class="auth-card">

    <!-- LOGO -->
    <img src="{{ asset('image/logo.png') }}" alt="Logo" class="logo">

    <div class="auth-logo">Indonesia <span>Idol</span></div>
    <div class="auth-subtitle">Sistem Voting & Ulasan Pemirsa</div>

    @if($errors->any())
        <div class="alert alert-danger py-2">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label-idol">Email</label>
            <div class="input-group-idol">
                <i class="bi bi-envelope-fill input-icon"></i>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="form-control-idol has-icon w-100"
                       placeholder="contoh@email.com" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label-idol">Password</label>
            <div class="input-group-idol">
                <i class="bi bi-lock-fill input-icon"></i>
                <input type="password" name="password"
                       class="form-control-idol has-icon w-100"
                       placeholder="Masukkan password" required>
            </div>
        </div>

        <button type="submit" class="btn-login mb-3">
            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Sistem
        </button>
    </form>

    <div class="divider">atau</div>

    <!-- GOOGLE LOGIN -->
    <a href="{{ route('auth.redirect') }}" class="btn-google">
        <i class="bi bi-google me-2"></i>Login dengan Google
    </a>

    <p class="text-center mt-3" style="font-size:0.85rem;">
        Belum punya akun?
        <a href="{{ route('register') }}" class="auth-link">Daftar Sekarang</a>
    </p>

</div>

</body>
</html>