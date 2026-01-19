<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LIBRARY | Skaneda Library</title>

    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Montserrat:wght@800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('template-admin/src/assets/css/styles.min.css') }}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

    <style>
        :root {
            --primary: #4361ee;
            --primary-light: #4895ef;
            --secondary: #3f37c9;
            --dark: #1e293b;
            --muted: #64748b;
            --bg-body: #f8fafc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background-color: var(--bg-body);
            background-image:
                radial-gradient(circle at 0% 0%, rgba(67, 97, 238, 0.08) 0%, transparent 40%),
                radial-gradient(circle at 100% 100%, rgba(72, 149, 239, 0.08) 0%, transparent 40%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            margin: 0;
            overflow-x: hidden;
        }

        /* ===== DECORATIVE FLOATING ICONS ===== */
        .floating-icon {
            position: absolute;
            color: var(--primary);
            opacity: 0.1;
            z-index: -1;
            filter: blur(0.5px);
            animation: float 10s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0) rotate(0deg) scale(1);
            }

            50% {
                transform: translateY(-30px) rotate(15deg) scale(1.1);
            }
        }

        /* ===== LOGIN CARD ===== */
        .login-wrapper {
            width: 100%;
            max-width: 1000px;
            background: #ffffff;
            border-radius: 30px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(255, 255, 255, 1);
        }

        /* Sisi Kiri: Branding */
        .login-left {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: #fff;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
        }

        .login-left::after {
            content: "";
            position: absolute;
            inset: 0;
            background: url("https://www.transparenttextures.com/patterns/circuit-board.png");
            opacity: 0.1;
            pointer-events: none;
        }

        .icon-badge {
            width: 64px;
            height: 64px;
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            color: white;
            margin-bottom: 30px;
            position: relative;
            z-index: 2;
        }

        .login-left h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 2.8rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 20px;
            position: relative;
            z-index: 2;
        }

        .login-left p {
            position: relative;
            z-index: 2;
            font-size: 1.1rem;
            line-height: 1.6;
            opacity: 0.9;
        }

        /* Sisi Kanan: Form */
        .login-right {
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #ffffff;
        }

        .login-right img {
            max-width: 180px;
            height: auto;
            margin-bottom: 40px;
        }

        .login-header h4 {
            font-weight: 800;
            color: var(--dark);
            font-size: 1.75rem;
            margin-bottom: 8px;
        }

        /* Form Styling */
        .input-group-custom {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group-custom i:not(.password-toggle) {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
            font-size: 1.25rem;
            z-index: 10;
        }

        .form-control {
            height: 54px;
            padding-left: 50px;
            padding-right: 50px;
            border-radius: 14px;
            border: 2px solid #eef2f6;
            background: #f8fafc;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            background: #fff;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.1);
            outline: none;
        }

        .password-toggle {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1.25rem;
            color: var(--muted);
            cursor: pointer;
            z-index: 20;
            transition: 0.3s;
        }

        .password-toggle:hover {
            color: var(--primary);
        }

        .form-check-input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .form-check-label {
            color: var(--dark);
            font-weight: 500;
            cursor: pointer;
        }

        /* Button Modern */
        .btn-login {
            height: 54px;
            border-radius: 14px;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            color: white;
            box-shadow: 0 10px 20px -5px rgba(67, 97, 238, 0.4);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 25px -5px rgba(67, 97, 238, 0.5);
            filter: brightness(1.1);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        /* Responsive */
        @media (max-width: 900px) {
            .login-wrapper {
                grid-template-columns: 1fr;
                max-width: 450px;
            }

            .login-left {
                display: none;
            }

            .login-right {
                padding: 40px 30px;
            }
        }
    </style>
</head>

<body>
    <i class="ti ti-book floating-icon" style="top: 10%; left: 5%; font-size: 4rem;"></i>
    <i class="ti ti-bookmark floating-icon" style="bottom: 10%; right: 5%; font-size: 3rem;"></i>
    <i class="ti ti-pencil floating-icon" style="top: 20%; right: 10%; font-size: 3.5rem; animation-delay: 2s;"></i>

    <div class="login-wrapper">
        <div class="login-left">
            <div class="icon-badge">
                <i class="ti ti-library"></i>
            </div>
            <h2>Sistem Perpustakaan <br><span style="opacity: 0.7">SKANEDA.</span></h2>
            <p>
                Akses ribuan buku dalam satu platform. Tingkatkan minat baca siswa dengan manajemen perpustakaan yang
                cerdas.
            </p>
        </div>

        <div class="login-right">
            <div class="text-center text-md-start">
                <img src="{{ asset('template-admin/src/assets/images/logos/logo.png') }}" alt="Logo Skaneda">
            </div>

            <div class="login-header">
                <h4>Selamat Datang!</h4>
                <p class="text-muted mb-4">Masuk untuk mengelola perpustakaan.</p>
            </div>

            <form method="POST" action="{{ route('login') }}" id="loginForm">
                @csrf
                <div class="input-group-custom">
                    <i class="ti ti-mail"></i>
                    <input type="email" name="email" class="form-control" placeholder="Email" required autofocus>
                </div>

                <div class="input-group-custom">
                    <i class="ti ti-lock"></i>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Kata Sandi"
                        required>
                    <i class="ti ti-eye password-toggle" id="togglePassword"></i>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check d-flex align-items-center">
                        <input class="form-check-input" type="checkbox" id="remember" name="remember">
                        <label class="form-check-label small ms-2" for="remember">Ingat Saya</label>
                    </div>
                    <a href="#" class="small text-decoration-none fw-bold" style="color: var(--primary);">Lupa
                        Password?</a>
                </div>

                <button type="submit"
                    class="btn btn-login w-100 d-flex align-items-center justify-content-center gap-2">
                    <span id="btnText">Masuk Sekarang</span>
                    <i class="ti ti-chevron-right fs-4"></i>
                </button>
            </form>

            <footer class="text-center mt-5 small text-muted">
                &copy; {{ date('Y') }} <b>Skaneda Library</b> &bull; V.1.0
            </footer>
        </div>
    </div>

    <script>
        // Password Toggle Logic
        const togglePassword = document.getElementById('togglePassword');
        const passwordField = document.getElementById('password');

        togglePassword.addEventListener('click', function() {
            const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordField.setAttribute('type', type);

            // Toggle Icon
            this.classList.toggle('ti-eye');
            this.classList.toggle('ti-eye-off');
        });

        // Loading State on Submit
        document.getElementById('loginForm').addEventListener('submit', function() {
            const btn = document.querySelector('.btn-login');
            const btnText = document.getElementById('btnText');

            btn.style.pointerEvents = 'none';
            btn.style.opacity = '0.8';
            btnText.innerHTML = 'Autentikasi...';
        });
    </script>
</body>

</html>
