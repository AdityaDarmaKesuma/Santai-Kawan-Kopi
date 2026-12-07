<!doctype html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · Santai Kawan Kopi</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}">
    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.setAttribute('data-bs-theme', 'dark');
        }
    </script>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <main class="auth-page">
        <div class="auth-card">
            <div class="text-center mb-4">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Santai Kawan Kopi" class="auth-logo mb-3">
                <h1 class="h4 mb-1">Santai Kawan Kopi</h1>
                <p class="text-body-secondary mb-0">Sistem Informasi Manajemen Stok Barang</p>
            </div>

            <div class="card">
                <div class="card-body p-4">
                    <h2 class="h5 mb-1">Masuk ke akun Anda</h2>
                    <p class="text-body-secondary small mb-4">Gunakan email dan kata sandi yang diberikan oleh Owner.</p>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="contoh: staf@santaikawankopi.com" required autocomplete="email" autofocus>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Kata Sandi</label>
                            <div class="input-group has-validation">
                                <input type="password" id="password" name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Masukkan kata sandi" required autocomplete="current-password">
                                <button type="button" class="btn btn-outline-secondary" id="togglePassword" aria-label="Tampilkan kata sandi">
                                    <i class="fas fa-eye"></i>
                                </button>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remember">Ingat saya di perangkat ini</label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Masuk <i class="fas fa-arrow-right-to-bracket ms-1"></i>
                        </button>
                    </form>
                </div>
            </div>

            <p class="text-center text-body-secondary small mt-4 mb-0">
                Belum punya akun? Hubungi Owner kedai untuk dibuatkan.
            </p>
        </div>
    </main>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const input = document.getElementById('password');
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            this.innerHTML = show ? '<i class="fas fa-eye-slash"></i>' : '<i class="fas fa-eye"></i>';
            this.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
    </script>
</body>
</html>
