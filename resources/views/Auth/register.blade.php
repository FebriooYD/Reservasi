<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - Reservasi Kunjungan Partai Politik</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />


    <style>
        .register-container {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa;
        }
        .register-card {
            max-width: 900px;
            width: 100%;
            border-radius: 1.5rem;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        .left-panel {
            background-color: transparent; /* Warna biru muda cerah */
            color: black;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            margin-top: 5rem

        }
        .right-panel {
            padding: 2rem;
            background-color: white;
        }
        .form-label {
            font-weight: 600;
            color: #495057;
        }
        .text-header-blue {
            color: blue !important;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-card row g-0">

            <div class="col-md-5 left-panel">
                <img src="{{ asset('images/puspemori.png') }}" alt="Logo Kota Tangerang" style="width: auto; height: 50vh;">
                <h2 class="h3 fw-bold text-center">Reservasi Kunjungan Partai</h2>
                <p class="text-center">Kota Tangerang</p>
            </div>

            <div class="col-md-7 right-panel">
                <h2 class="text-header-black fw-bold text-center">Registrasi Akun</h2>
                <p class="text-muted mb-2 small">Silakan lengkapi data tersebut untuk menggunakan layanan kami</p>

                <form method="POST" action="/register">

                    @csrf

                    <div class="mb-2">
                        <label for="name" class="form-label">Nama Pengguna</label>
                        <input type="text"
                               class="form-control rounded-3 @error('name') is-invalid @enderror"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               required autofocus>
                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-2">
                        <label for="email" class="form-label">Email</label>
                        <input type="email"
                               class="form-control rounded-3 @error('email') is-invalid @enderror"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               required>
                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-2">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <input type="password"
                                   class="form-control rounded-start-3 @error('password') is-invalid @enderror"
                                   id="password"
                                   name="password"
                                   required>
                            <span class="input-group-text bg-white border-start-0 rounded-end-3">
                                <i class="fas fa-eye-slash"></i>
                            </span>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-2">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                        <div class="input-group">
                            <input type="password"
                                   class="form-control rounded-start-3"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   required>
                            <span class="input-group-text bg-white border-start-0 rounded-end-3">
                                <i class="fas fa-eye-slash"></i>
                            </span>
                        </div>
                    </div>

                    <div class="d-grid mb-2 mt-2">
                        <button type="submit" class="btn btn-lg rounded-3 btn-primary fw-bold">
                            Registrasi
                        </button>
                    </div>

                    <div class="text-center">
                        <small class="text-muted">Sudah punya akun?
                            <a href="/login" class="text-header-blue text-decoration-none">Masuk</a>
                        </small>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
