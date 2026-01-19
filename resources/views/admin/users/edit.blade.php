@extends('admin.layouts.app')

@section('css')
    <style>
        .card {
            border-radius: 20px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .04);
        }

        .card-form {
            border: 1px solid #f1f4f9;
            background: #ffffff;
            padding: 20px;
        }

        .form-label {
            font-weight: 600;
            color: #4a5568;
            font-size: 0.88rem;
            margin-bottom: 8px;
        }

        /* Input Group */
        .input-group-text {
            background-color: #fbfcfe;
            border: 1.5px solid #e2e8f0;
            border-right: none;
            border-radius: 12px 0 0 12px;
            color: #a0aec0;
        }

        .form-control,
        .form-select {
            border-radius: 12px;
            padding: 12px;
            border: 1.5px solid #e2e8f0 !important;
            background-color: #fbfcfe;
        }

        .input-group .form-control,
        .input-group .form-select {
            border-left: none !important;
            border-radius: 0 12px 12px 0;
        }

        .text-section-title {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #5d87ff;
            font-weight: 800;
            margin-top: 25px;
        }

        /* Button */
        .btn {
            border-radius: 12px;
            padding: 12px 24px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .btn-primary {
            background: linear-gradient(135deg, #5d87ff, #4e73df);
            border: none;
            box-shadow: 0 6px 18px rgba(93, 135, 255, 0.3);
        }

        .btn-warning {
            background: #fff8e1 !important;
            border: 1.5px solid #ffc107 !important;
            color: #856404 !important;
        }

        .btn-warning:hover {
            background: #ffc107 !important;
            color: #fff !important;
        }

        .password-note {
            font-size: 0.75rem;
            color: #64748b;
            margin-top: 8px;
            display: block;
        }
    </style>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="mb-4">
                <h5 class="card-title fw-bold mb-1">
                    Edit Data {{ $title }}
                </h5>
                <p class="text-muted small">
                    Memperbarui informasi akun untuk <strong>{{ $user->name }}</strong>
                </p>
            </div>

            <div class="card-form shadow-sm">
                <form action="{{ route('users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- ================= PROFIL ================= --}}
                    <h6 class="text-section-title mb-3 mt-0">Informasi Profil</h6>

                    <div class="row g-3">
                        {{-- Nama --}}
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="ti ti-user"></i>
                                </span>
                                <input type="text" name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $user->name) }}" required>
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="ti ti-mail"></i>
                                </span>
                                <input type="email" name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', $user->email) }}" required>
                            </div>
                        </div>

                        {{-- Role --}}
                        <div class="col-md-6">
                            <label class="form-label">Role Akses</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="ti ti-shield"></i>
                                </span>
                                <select name="role" id="role_select" class="form-select" required>
                                    <option value="Siswa" {{ old('role', $user->role) === 'Siswa' ? 'selected' : '' }}>
                                        Siswa
                                    </option>
                                    <option value="Admin" {{ old('role', $user->role) === 'Admin' ? 'selected' : '' }}>
                                        Admin
                                    </option>
                                </select>
                            </div>
                        </div>

                        {{-- Identitas Dinamis --}}
                        <div class="col-md-6">
                            <label class="form-label" id="label_identitas">Kelas / NIP</label>
                            <div class="input-group">
                                <span class="input-group-text" id="icon_identitas">
                                    <i class="ti ti-question-mark"></i>
                                </span>
                                <input type="text" id="dynamic_input"
                                    class="form-control
                                    @error('nip') is-invalid @enderror
                                    @error('kelas') is-invalid @enderror"
                                    value="{{ $user->role === 'Admin' ? old('nip', $user->nip) : old('kelas', $user->kelas) }}"
                                    required>
                            </div>

                            @error('nip')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror

                            @error('kelas')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- ================= KEAMANAN ================= --}}
                    <h6 class="text-section-title mb-3">Keamanan</h6>

                    <div class="row">
                        <div class="col-12">
                            <label class="form-label">Password Baru</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="ti ti-lock"></i>
                                </span>
                                <input type="password" name="password" class="form-control"
                                    placeholder="Isi hanya jika ingin ganti password">
                            </div>

                            <small class="password-note">
                                <i class="ti ti-info-circle"></i>
                                Biarkan kosong jika tidak ingin mengubah password.
                            </small>
                        </div>
                    </div>

                    {{-- ================= ACTION ================= --}}
                    <div class="d-flex justify-content-between align-items-center mt-5">
                        <a href="{{ route('users.index') }}" class="btn btn-warning">
                            <i class="ti ti-arrow-left"></i>
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="ti ti-device-floppy"></i>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const roleSelect = document.getElementById('role_select');
            const labelIdentitas = document.getElementById('label_identitas');
            const inputIdentitas = document.getElementById('dynamic_input');
            const iconIdentitas = document.getElementById('icon_identitas');

            function updateUI(role) {
                if (role === 'Admin') {
                    labelIdentitas.innerText = 'NIP Admin';
                    inputIdentitas.placeholder = 'Masukkan NIP';
                    iconIdentitas.innerHTML = '<i class="ti ti-id"></i>';
                    inputIdentitas.name = 'nip';
                    inputIdentitas.type = 'number';
                } else {
                    labelIdentitas.innerText = 'Unit Kelas';
                    inputIdentitas.placeholder = 'Contoh: XII RPL 1';
                    iconIdentitas.innerHTML = '<i class="ti ti-school"></i>';
                    inputIdentitas.name = 'kelas';
                    inputIdentitas.type = 'text';
                }
            }

            if (roleSelect) {
                updateUI(roleSelect.value);
                roleSelect.addEventListener('change', function() {
                    updateUI(this.value);
                });
            }
        });
    </script>
@endsection
