@extends('admin.layouts.app')

@section('css')
    <style>
        /* ================= CARD & LAYOUT ================= */
        .card-main {
            border-radius: 24px;
            box-shadow: 0 15px 45px rgba(0, 0, 0, .05);
            border: none;
            background: #ffffff;
        }

        .card-form-container {
            border-radius: 20px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 30px;
        }

        /* ================= IMAGE UPLOAD ================= */
        .image-upload-wrapper {
            position: relative;
            width: 100%;
            height: 320px;
            border: 2px dashed #cbd5e0;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background-color: #ffffff;
            cursor: pointer;
            transition: all .4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .image-upload-wrapper:hover {
            border-color: #5d87ff;
            background-color: #f0f7ff;
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(93, 135, 255, .1);
        }

        #preview-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }

        /* ================= FORM ================= */
        .form-label {
            font-weight: 700;
            color: #475569;
            font-size: .85rem;
            text-transform: uppercase;
            letter-spacing: .05em;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .input-group-custom {
            position: relative;
        }

        .input-group-custom i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            z-index: 5;
            transition: .3s;
        }

        .form-control-custom {
            border-radius: 14px !important;
            padding: 12px 15px 12px 45px !important;
            border: 1.5px solid #e2e8f0 !important;
            background: #ffffff !important;
            font-size: .95rem;
            transition: .3s;
        }

        .form-control-custom:focus {
            border-color: #5d87ff !important;
            box-shadow: 0 0 0 4px rgba(93, 135, 255, .1) !important;
        }

        .form-control-custom:focus+i {
            color: #5d87ff;
        }

        /* ================= CONDITION ================= */
        .condition-pill {
            flex: 1;
            text-align: center;
            padding: 10px;
            border-radius: 12px;
            border: 1.5px solid #e2e8f0;
            background: #ffffff;
            cursor: pointer;
            font-weight: 600;
            color: #64748b;
            transition: .3s;
        }

        .btn-check:checked+.condition-pill {
            background: #5d87ff;
            border-color: #5d87ff;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(93, 135, 255, .3);
        }

        /* ================= BUTTON ================= */
        .btn-submit {
            background: linear-gradient(135deg, #5d87ff, #4e73df);
            color: #ffffff;
            border: none;
            padding: 14px 35px;
            border-radius: 16px;
            font-weight: 700;
            box-shadow: 0 8px 20px rgba(93, 135, 255, .3);
            transition: .3s;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(93, 135, 255, .4);
            color: #ffffff;
        }

        .btn-cancel {
            background: #f1f5f9;
            color: #64748b;
            padding: 14px 35px;
            border-radius: 16px;
            font-weight: 700;
            transition: .3s;
        }

        .btn-cancel:hover {
            background: #e2e8f0;
            color: #1e293b;
        }
    </style>
@endsection

@section('content')
    <div class="card card-main">
        <div class="card-body p-4 p-md-5">

            {{-- Header --}}
            <div class="row align-items-center mb-5">
                <div class="col-md-8">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="bg-primary text-white p-2 rounded-3">
                            <i class="ti ti-book-plus fs-6"></i>
                        </div>
                        <h3 class="fw-extrabold mb-0">Tambah Koleksi Buku</h3>
                    </div>
                    <p class="text-muted mb-0">
                        Pastikan informasi buku sesuai dengan fisik buku.
                    </p>
                </div>

                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <a href="{{ route('buku.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                        <i class="ti ti-arrow-left me-1"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>


            <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row g-5">

                    {{-- KIRI --}}
                    <div class="col-lg-4">

                        {{-- Foto --}}
                        <div class="mb-4">
                            <label class="form-label">
                                <i class="ti ti-photo text-primary"></i> Sampul Buku
                            </label>

                            <div class="image-upload-wrapper" id="upload-box"
                                onclick="document.getElementById('photo-input').click();">
                                <div class="text-center" id="placeholder-text">
                                    <i class="ti ti-cloud-upload fs-10 text-primary opacity-50 mb-3"></i>
                                    <span class="d-block fw-bold">Pilih Foto Sampul</span>
                                    <small class="text-muted">JPG / PNG (Max 2MB)</small>
                                </div>
                                <img id="preview-img" alt="Preview">
                            </div>

                            <input type="file" id="photo-input" name="photo"
                                class="d-none @error('photo') is-invalid @enderror" accept="image/*"
                                onchange="previewImage(this)">

                            @error('photo')
                                <div class="text-danger small mt-2 fw-bold">
                                    <i class="ti ti-alert-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Kondisi --}}
                        <div class="mb-4">
                            <label class="form-label">
                                <i class="ti ti-shield-check text-primary"></i> Kondisi Fisik
                            </label>

                            <div class="d-flex gap-2">
                                @foreach (['Baru', 'Baik', 'Rusak'] as $item)
                                    <input type="radio" class="btn-check" name="condition" id="cond-{{ $item }}"
                                        value="{{ $item }}" {{ old('condition') == $item ? 'checked' : '' }}
                                        required>
                                    <label class="condition-pill" for="cond-{{ $item }}">
                                        {{ $item }}
                                    </label>
                                @endforeach
                            </div>

                            @error('condition')
                                <div class="text-danger small mt-2 fw-bold">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    {{-- KANAN --}}
                    <div class="col-lg-8">
                        <div class="card-form-container">
                            <div class="row">

                                {{-- Judul --}}
                                <div class="col-12 mb-4">
                                    <label class="form-label">Judul Buku</label>
                                    <div class="input-group-custom">
                                        <i class="ti ti-book"></i>
                                        <input type="text" name="name"
                                            class="form-control form-control-custom @error('name') is-invalid @enderror"
                                            value="{{ old('name') }}" placeholder="Judul buku" required>
                                    </div>
                                    @error('name')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Penulis --}}
                                <div class="col-12 mb-4">
                                    <label class="form-label">Penulis</label>
                                    <div class="input-group-custom">
                                        <i class="ti ti-user-edit"></i>
                                        <input type="text" name="author"
                                            class="form-control form-control-custom @error('author') is-invalid @enderror"
                                            value="{{ old('author') }}" required>
                                    </div>
                                </div>

                                {{-- Lokasi --}}
                                <div class="col-12 mb-4">
                                    <label class="form-label">Lokasi Rak</label>
                                    <div class="input-group-custom">
                                        <i class="ti ti-map-pin"></i>
                                        <input type="text" name="location" class="form-control form-control-custom"
                                            value="{{ old('location') }}" required>
                                    </div>
                                </div>

                                {{-- Kategori --}}
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Kategori</label>
                                    <select name="category_id" class="form-control form-control-custom" required>
                                        <option disabled selected>Pilih kategori</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Kode --}}
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Kode / ISBN</label>
                                    <input type="text" name="unique_code" class="form-control form-control-custom"
                                        value="{{ old('unique_code') }}" required>
                                </div>

                                {{-- Tahun --}}
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Tahun Terbit</label>
                                    <input type="number" name="release_year" class="form-control form-control-custom"
                                        value="{{ old('release_year', date('Y')) }}" required>
                                </div>

                                {{-- Stok --}}
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Stok</label>
                                    <input type="number" name="stock" class="form-control form-control-custom"
                                        value="{{ old('stock', 0) }}" min="0" required>
                                </div>

                            </div>
                        </div>

                        {{-- Action --}}
                        <div class="d-flex justify-content-end gap-3 mt-5">
                            <a href="{{ route('buku.index') }}" class="btn btn-cancel">
                                Batalkan
                            </a>
                            <button type="submit" class="btn btn-submit">
                                Daftarkan Buku
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('js')
    <script>
        function previewImage(input) {
            const preview = document.getElementById('preview-img');
            const placeholder = document.getElementById('placeholder-text');
            const box = document.getElementById('upload-box');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    placeholder.style.display = 'none';
                    box.style.borderStyle = 'solid';
                    box.style.borderColor = '#5d87ff';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection
