<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Reservasi Kunjungan Partai')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    body { 
        font-family: "Poppins", sans-serif;
        background-color: #f8fafc;
    }

    /* Navbar Customization */
    .navbar-custom {
        background: rgba(255, 255, 255, 0.85) !important;
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05);
        padding: 1rem 0;
        transition: all 0.4s ease;
    }

    /* Style Dasar Nav Link */
    .nav-link {
        font-weight: 600;
        font-size: 0.9rem;
        color: #64748b !important;
        letter-spacing: 0.5px;
        position: relative;
        padding: 0.5rem 0 !important; 
        margin: 0 16px;
        transition: all 0.3s ease;
        text-transform: uppercase;
    }

    .nav-link:hover, .nav-link.active {
        color: #0f172a !important;
    }

    /* Style Button Global di Navbar */
    .nav-link.btn {
        padding: 10px 24px !important;
        margin-left: 10px;
        border-radius: 50px;
        transition: all 0.3s ease;
        text-transform: none;
        font-weight: 500;
    }

    /* Tombol Biru (Register & User Dropdown) */
    .nav-link.btn-primary {
        background-color: #0d6efd !important;
        color: #ffffff !important; /* Memastikan teks nama user PUTIH dari awal */
        border: none;
        box-shadow: 0 4px 15px rgba(13, 110, 253, 0.2);
    }
    
    .nav-link.btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(13, 110, 253, 0.3);
        color: #ffffff !important;
    }
    
    /* Tombol Outline (Login) */
    .nav-link.btn-outline-primary {
        background-color: transparent !important;
        color: #0d6efd !important;
        border: 2px solid #0d6efd !important;
    }
    
    .nav-link.btn-outline-primary:hover {
        background-color: #0d6efd !important;
        color: #ffffff !important;
    }

    /* DROPDOWN MENU FIX */
    .dropdown-menu {
        background-color: #ffffff;
        border: 1px solid rgba(0,0,0,0.1);
        border-radius: 16px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        padding: 0.8rem;
        margin-top: 15px;
        animation: fadeIn 0.3s ease;
    }

    /* Item di dalam Dropdown (Logout, dll) agar teksnya HITAM */
    .dropdown-item {
        padding: 10px 20px;
        font-weight: 500;
        border-radius: 8px;
        color: #1e293b !important; /* Teks Hitam */
        transition: all 0.2s;
        background: transparent;
    }

    .dropdown-item:hover {
        background-color: rgba(13, 110, 253, 0.05) !important;
        color: #0d6efd !important;
        transform: translateX(5px);
    }

    /* Underline Effect (Hanya untuk link teks, bukan tombol) */
    @media (min-width: 992px) {
        .nav-link:not(.btn)::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px; 
            left: 50%;
            background-color: #0d6efd;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            transform: translateX(-50%);
            border-radius: 2px;
        }
        .nav-link:not(.btn):hover::after,
        .nav-link:not(.btn).active::after {
            width: 100%;
        }
    }

    /* Mobile Style */
    @media (max-width: 991.98px) {
        .navbar-collapse {
            background: #ffffff;
            padding: 1.5rem;
            border-radius: 16px;
            margin-top: 1rem;
        }
        .nav-link.btn {
            margin-left: 0;
            margin-top: 10px;
            width: 100%;
            text-align: center;
        }
    }

    .brand-title { color: #0f172a; font-weight: 700; }
    .brand-subtitle { color: #64748b; font-size: 0.75rem; text-transform: uppercase; font-weight: 600; }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
</head>
<body>

    <header class="sticky-top">
        <nav class="navbar navbar-expand-lg navbar-custom">
            <div class="container-fluid mx-auto" style="max-width: 1200px;">

                <a class="navbar-brand d-flex align-items-center" href="/">
                    <img src="{{ asset('images/puspemori.png') }}" alt="Logo" class="me-3" style="height: 45px;">
                    <div>
                        <h1 class="h6 mb-0 brand-title">Reservasi Kunjungan</h1>
                        <small class="brand-subtitle d-block mt-1">Kota Tangerang</small>
                    </div>
                </a>

                <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto align-items-lg-center">
                        <li class="nav-item"><a class="nav-link" href="/">BERANDA</a></li>
                        <li class="nav-item"><a class="nav-link" href="/jadwal">JADWAL</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('reservasi.index') }}">RESERVASI</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('reservasi.show') }}">HISTORY</a></li>

                        @guest
                            <li class="nav-item"><a class="nav-link btn btn-outline-primary" href="/login">LOGIN</a></li>
                            <li class="nav-item"><a class="nav-link btn btn-primary" href="/register">REGISTER</a></li>
                        @endguest

                        @auth
                            <li class="nav-item dropdown ms-lg-3">
                                <a class="nav-link dropdown-toggle btn btn-primary d-flex align-items-center"
                                   href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                     <i class="fas fa-user-circle me-2 fs-5"></i> {{ Auth::user()->name }}
                                </a>

                                <ul class="dropdown-menu dropdown-menu-end">
                                    @if(Auth::user()->hasAnyRole(['super_admin']))
                                        <li>
                                            <a class="dropdown-item fw-bold" href="/admin">
                                                <i class="fas fa-user-shield me-2"></i> Admin Dashboard
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider opacity-25"></li>
                                    @endif
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item fw-medium">
                                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="py-5">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>