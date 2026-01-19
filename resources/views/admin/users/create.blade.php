@extends('admin.layouts.app')

@section('css')
    <style>
        /* ================= ANIMATION & LAYOUT ================= */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .content-container {
            padding-top: 30px;
            animation: fadeInUp 0.5s ease-out;
        }

        .card-form {
            border-radius: 20px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .04);
            background: linear-gradient(145deg, #ffffff, #fcfdfe);
            overflow: hidden;
        }

        /* ================= INPUT GROUP ================= */
        .form-label {
            font-weight: 600;
            color: #4a5568;
            font-size: .88rem;
            margin-bottom: 8px;
        }

        .input-group-text {
            background-color: #fbfcfe;
            border: 1.5px solid #e2e8f0;
            border-right: none;
            border-radius: 12px 0 0 12px;
            color: #a0aec0;
            padding: 0 15px;
        }

        .form-control,
        .form-select {
            border-radius: 12px;
            padding: 12px 18px;
            border: 1.5px solid #e2e8f0 !important;
            background-color: #fbfcfe;
            color: #2d3748;
            font-size: .95rem;
            transition: all .25s ease;
        }

        .input-group .form-control {
            border-left: none !important;
            border-radius: 0 12px 12px 0;
        }

        .form-control:focus,
        .form-select:focus {
            background-color: #fff;
            border-color: #5d87ff !important;
            box-shadow: 0 0 0 4px rgba(93, 135, 255, .12);
        }

        .input-group:focus-within .input-group-text {
            border-color: #5d87ff;
            color: #5d87ff;
            background-color: #fff;
        }

        /* ================= SECTION TITLE ================= */
        h6.text-primary {
            font-size: .9rem;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: #5d87ff !important;
            display: flex;
            align-items: center;
        }

        /* ================= BUTTON ================= */
        .btn {
            border-radius: 12px;
            padding: 12px 25px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all .3s;
        }

        .btn-primary {
            background: linear-gradient(135deg, #5d87ff 0%, #4e73df 100%);
            border: none;
            box-shadow: 0 6px 18px rgba(93, 135, 255, .3);
            color: #fff;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(93, 135, 255, .4);
            color: #fff;
        }

        .btn-warning {
            background-color: #fff8e1;
            border: 1.5px solid #ffca28;
            color: #856404;
        }

        .btn-warning:hover {
            background-color: #ffca28;
            color: #fff;
            transform: translateY(-2px);
        }

        .is-invalid,
        .is-invalid+.input-group-text {
            border-color: #fc8181 !important;
        }
    </style>
@endsection

@section('content')
    <div class="content-container">

        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('users.index') }}" class="text-primary text-decoration-none">
                        Manajemen Data User
                    </a>
                </li>
                <li class="breadcrumb-item active">Tambah Data User</li>
            </ol>
        </nav>

        <div class="card card-form">
            <div class="card-body p-4 p-md-5">

                {{-- Header --}}
                <div class="mb-5">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="bg-soft-primary p-2 rounded-3 text-primary">
                            <i class="ti ti-user-plus fs-7"></i>
                        </div>
                        <h3 class="fw-bold text-dark mb-0">
                            Tambah Data {{ $title }}
                        </h3>
                    </div>
                    <p class="text-muted">
                        Lengkapi formulir di bawah ini untuk menambahkan pengguna baru ke sistem.
                    </p>
                </div>

                <form action="{{ route('users.store') }}" method="POST">
                    @csrf

                    {{-- INFORMASI IDENTITAS --}}
                    <div class="mb-5">
                        <h6 class="text-primary fw-bold mb-4">
                            <i class="ti ti-id-badge fs-5 me-2"></i> Informasi Identitas
                        </h6>

                        <div class="row g-4">
                            {{-- Nama --}}
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="ti ti-user"></i></span>
                                    <input type="text" name="name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        placeholder="Masukkan nama lengkap" value="{{ old('name') }}" required>
                                </div>
                                @error('name')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Email --}}
                            <div class="col-md-6">
                                <label class="form-label">Alamat Email</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="ti ti-mail"></i></span>
                                    <input type="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        placeholder="contoh@email.com" value="{{ old('email') }}" required>
                                </div>
                                @error('email')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- ROLE & KEAMANAN --}}
                    <div class="mb-5">
                        <h6 class="text-primary fw-bold mb-4">
                            <i class="ti ti-lock-access fs-5 me-2"></i> Role & Keamanan
                        </h6>

                        <div class="row g-4">
                            {{-- Role --}}
                            <div class="col-md-6">
                                <label class="form-label">Role Akses</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="ti ti-shield-lock"></i></span>
                                    <select name="role" id="role_select"
                                        class="form-select @error('role') is-invalid @enderror" required>
                                        <option value="" hidden>-- Pilih Role --</option>
                                        <option value="Siswa" {{ old('role') == 'Siswa' ? 'selected' : '' }}>Siswa</option>
                                        <option value="Admin" {{ old('role') == 'Admin' ? 'selected' : '' }}>Admin</option>
                                    </select>
                                </div>
                                @error('role')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Kelas / NIP --}}
                            <div class="col-md-6">
                                <label id="label_identitas" class="form-label">Identitas</label>
                                <div class="input-group">
                                    <span class="input-group-text" id="icon_identitas">
                                        <i class="ti ti-question-mark"></i>
                                    </span>
                                    <input type="text" id="dynamic_input"
                                        class="form-control @error('nip') is-invalid @enderror @error('kelas') is-invalid @enderror"
                                        placeholder="Pilih Role terlebih dahulu" value="{{ old('nip') ?? old('kelas') }}"
                                        required>
                                </div>
                                @error('nip')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                                @error('kelas')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Password --}}
                            <div class="col-12">
                                <label class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="ti ti-key"></i></span>
                                    <input type="password" name="password" id="passwordMain"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Minimal 8 karakter" required>
                                    <button type="button" id="togglePass" class="btn btn-outline-light"
                                        style="border:1.5px solid #e2e8f0;border-left:none;color:#a0aec0;">
                                        <i class="ti ti-eye"></i>
                                    </button>
                                </div>
                                <small class="text-muted d-block mt-2">
                                    Gunakan kombinasi huruf dan angka untuk keamanan maksimal.
                                </small>
                                @error('password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <hr class="opacity-25">

                    {{-- ACTION --}}
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('users.index') }}" class="btn btn-warning">
                            <i class="ti ti-arrow-back-up"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary px-5">
                            <i class="ti ti-device-floppy"></i> Simpan User
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', () => {

            // Toggle Password
            const password = document.getElementById('passwordMain');
            const toggle = document.getElementById('togglePass');

            toggle?.addEventListener('click', () => {
                password.type = password.type === 'password' ? 'text' : 'password';
                toggle.querySelector('i').classList.toggle('ti-eye');
                toggle.querySelector('i').classList.toggle('ti-eye-off');
            });

            // Dynamic Role Input
            const role = document.getElementById('role_select');
            const label = document.getElementById('label_identitas');
            const input = document.getElementById('dynamic_input');
            const icon = document.getElementById('icon_identitas');

            const updateUI = (value) => {
                if (value === 'Admin') {
                    label.innerText = 'NIP Admin';
                    input.name = 'nip';
                    input.type = 'number';
                    input.placeholder = 'Masukkan NIP';
                    icon.innerHTML = '<i class="ti ti-id"></i>';
                } else if (value === 'Siswa') {
                    label.innerText = 'Unit Kelas';
                    input.name = 'kelas';
                    input.type = 'text';
                    input.placeholder = 'Contoh: XII RPL 1';
                    icon.innerHTML = '<i class="ti ti-school"></i>';
                }
            };

            role?.addEventListener('change', e => updateUI(e.target.value));
            if (role?.value) updateUI(role.value);
        });
    </script>
@endsection
