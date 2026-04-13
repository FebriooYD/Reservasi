<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Reservasi Kunjungan Partai</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        /* Gaya styling sama dengan Register untuk konsistensi */
        .login-container {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa;
        }
        .login-card {
            max-width: 900px;
            width: 100%;
            border-radius: 1.5rem;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        .left-panel {
            background-color: #fff;
            color: black;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
        }
        .right-panel {
            padding: 3rem;
            background-color: white;
        }
        .form-label {
            font-weight: 600;
            color: #495057;
            font-size: 0.9rem;
        }
        .text-header-blue {
            color: blue!important;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card row g-0">

            <div class="col-md-5 left-panel">
                <img src="{{ asset('images/puspemori.png') }}" alt="Logo Kota Tangerang" style="width: auto; height: 50vh;">
                <h2 class="h3 fw-bold text-center">Reservasi Kunjungan Partai</h2>
                <p class="text-center">Kota Tangerang</p>
            </div>

            <div class="col-md-7 right-panel">
                <h2 class="text-header-black fw-bold text-center">Silakan Masuk</h2>
                <p class="text-muted mb-4 small text-center">Silahkan masukkan username dan password yang sudah ada.</p>

                <form method="POST" action="/login">
                    @csrf

                    <div class="mb-4">
                        <label for="email" class="form-label">Email</label>
                        <input type="email"
                               class="form-control rounded-3 @error('email') is-invalid @enderror"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               required autofocus>
                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="input-group">
                        <input type="password"
                            class="form-control rounded-start-3 @error('password') is-invalid @enderror"
                            id="password"
                            name="password"
                            required>
                        <span class="input-group-text bg-white border-start-0 rounded-end-3"
                            id="togglePassword"
                            style="cursor: pointer;">
                            <i class="fas fa-eye-slash" id="eyeIcon"></i>
                        </span>
                    </div>

                    <div class="d-grid mb-3 mt-4">
                        <button type="submit" class="btn btn-lg rounded-3 btn-primary fw-bold">
                            Masuk
                        </button>
                    </div>

                    <div class="text-center">
                        <small class="text-muted">Tidak punya akun?
                            <a href="/register" class="text-header-blue fw-bold text-decoration-none">Daftar Sekarang</a>
                        </small>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');
    const eyeIcon = document.querySelector('#eyeIcon');

    togglePassword.addEventListener('click', function (e) {
        // Toggle tipe input antara password dan text
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);

        // Toggle ikon antara eye dan eye-slash
        if (type === 'password') {
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        } else {
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
        }
    });
</script>
</body>
</html>
