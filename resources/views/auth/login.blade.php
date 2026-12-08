<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TokoKu</title>
    <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('assets/libs/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/libs/bootstrap-icons/bootstrap-icons.css') }}">
    <style>
        body { min-height: 100vh; background: #f4f6fb; display: flex; align-items: center; justify-content: center; padding: 24px; }
        .login-card { width: 100%; max-width: 420px; border: 0; border-radius: 18px; box-shadow: 0 12px 40px rgba(25, 42, 70, .10); }
        .brand-icon { width: 58px; height: 58px; display: grid; place-items: center; border-radius: 16px; background: #e8f0ff; color: #2563eb; font-size: 28px; margin: 0 auto 14px; }
    </style>
</head>
<body>
    <div class="card login-card">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="brand-icon"><i class="bi bi-shop"></i></div>
                <h3 class="fw-bold mb-1">TokoKu</h3>
                <p class="text-muted mb-0">Silakan login untuk melanjutkan</p>
            </div>

            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login.proses') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control form-control-lg"
                        value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group input-group-lg">
                        <input type="password" name="password" id="password" class="form-control"
                            placeholder="Masukkan password" required>
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword"
                            aria-label="Lihat password" title="Lihat password">
                            <i class="bi bi-eye" id="passwordIcon"></i>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-lg w-100">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Login
                </button>
            </form>
            <p class="text-center text-muted small mt-4 mb-0">TokoKu &copy; {{ date('Y') }}</p>
        </div>
    </div>

    <script>
        // Tombol ini mengubah tipe input agar password bisa dilihat atau disembunyikan.
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');
        const passwordIcon = document.getElementById('passwordIcon');

        togglePassword.addEventListener('click', function () {
            const passwordSedangDisembunyikan = passwordInput.type === 'password';

            passwordInput.type = passwordSedangDisembunyikan ? 'text' : 'password';
            passwordIcon.classList.toggle('bi-eye', !passwordSedangDisembunyikan);
            passwordIcon.classList.toggle('bi-eye-slash', passwordSedangDisembunyikan);
            togglePassword.setAttribute(
                'aria-label',
                passwordSedangDisembunyikan ? 'Sembunyikan password' : 'Lihat password'
            );
            togglePassword.setAttribute(
                'title',
                passwordSedangDisembunyikan ? 'Sembunyikan password' : 'Lihat password'
            );
        });
    </script>
</body>
</html>
