@extends('admin.layouts.app')

@section('css')
    <style>
        /* ================= CARD & LAYOUT ================= */
        .card-main {
            position: relative;
            border-radius: 24px;
            background: #ffffff;
            border: none;
            box-shadow: 0 15px 45px rgba(0, 0, 0, .05);
        }

        .card-form-container {
            padding: 30px;
            border-radius: 20px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
        }

        /* ================= IMAGE EDIT ================= */
        .image-edit-wrapper {
            position: relative;
            width: 100%;
            height: 350px;
            border-radius: 20px;
            overflow: hidden;
            background: #f1f5f9;
            border: 2px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: .4s;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .05);
        }

        .image-edit-wrapper:hover {
            border-color: #5d87ff;
            transform: translateY(-5px);
        }

        #preview-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: opacity .3s;
        }

        .overlay-change {
            position: absolute;
            inset: 0;
            background: rgba(93, 135, 255, .8);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: .3s;
            backdrop-filter: blur(4px);
        }

        .image-edit-wrapper:hover .overlay-change {
            opacity: 1;
        }

        /* ================= FORM ================= */
        .form-label {
            font-size: .85rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: #475569;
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
        }

        .form-control-custom {
            border-radius: 14px !important;
            padding: 12px 15px 12px 45px !important;
            border: 1.5px solid #e2e8f0 !important;
            font-size: .95rem;
            transition: .3s;
        }

        .form-control-custom:focus {
            border-color: #5d87ff !important;
            box-shadow: 0 0 0 4px rgba(93, 135, 255, .1) !important;
        }

        /* ================= CONDITION ================= */
        .condition-pill {
            flex: 1;
            padding: 10px;
            text-align: center;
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
            box-shadow: 0 4px 12px rgba(93, 135, 255, .2);
        }

        /* ================= BUTTON ================= */
        .btn-update {
            padding: 14px 35px;
            border-radius: 16px;
            font-weight: 700;
            border: none;
            background: linear-gradient(135deg, #5d87ff, #4e73df);
            color: #ffffff;
            box-shadow: 0 8px 20px rgba(93, 135, 255, .3);
            transition: .3s;
        }

        .btn-update:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(93, 135, 255, .4);
        }

        .btn-back {
            padding: 14px 35px;
            border-radius: 16px;
            font-weight: 700;
            background: #f1f5f9;
            color: #64748b;
            transition: .3s;
        }

        .btn-back:hover {
            background: #e2e8f0;
            color: #1e293b;
        }
    </style>
@endsection

@section('content')
    <div class="card card-main">
        <div class="card-body p-4 p-md-5">

            {{-- HEADER --}}
            <div class="row align-items-center mb-5">
                <div class="col-md-8">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="bg-warning text-white p-2 rounded-3 shadow-sm">
                            <i class="ti ti-edit fs-6"></i>
                        </div>
                        <h3 class="fw-extrabold mb-0">Edit Data Buku</h3>
                    </div>
                    <p class="text-muted mb-0">
                        Perbarui detail buku:
                        <span class="fw-bold text-primary">{{ $buku->name }}</span>
                    </p>
                </div>

                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <span class="badge bg-light-info text-primary p-2 px-3 rounded-pill">
                        <i class="ti ti-history me-1"></i>
                        Terakhir diubah:
                        {{ $buku->updated_at?->diffForHumans() ?? 'Baru saja' }}
                    </span>
                </div>
            </div>

            {{-- FORM --}}
            <form action="{{ route('buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-5">

                    {{-- KIRI : FOTO --}}
                    <div class="col-lg-4">
                        <label class="form-label">
                            <i class="ti ti-photo text-primary"></i> Sampul Saat Ini
                        </label>

                        <div class="image-edit-wrapper" onclick="document.getElementById('photo-input').click();">
                            <img src="{{ asset('photos/' . $buku->photo) }}" id="preview-img" alt="Cover Buku">
                            <div class="overlay-change">
                                <i class="ti ti-camera fs-8 mb-2"></i>
                                <span class="fw-bold">Ganti Foto</span>
                            </div>
                        </div>

                        <input type="file" id="photo-input" name="photo"
                            class="d-none @error('photo') is-invalid @enderror" accept="image/*"
                            onchange="previewImage(this)">

                        <div class="alert alert-info mt-4 border-0 bg-light-info rounded-4">
                            <small class="d-flex gap-2">
                                <i class="ti ti-info-circle fs-5"></i>
                                <span>Kosongkan jika tidak ingin mengganti sampul.</span>
                            </small>
                        </div>

                        @error('photo')
                            <div class="text-danger small fw-bold">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- KANAN : FORM --}}
                    <div class="col-lg-8">
                        <div class="card-form-container">
                            <div class="row">

                                @php
                                    $fields = [
                                        ['name', 'Judul Buku', 'book'],
                                        ['author', 'Penulis', 'user-edit'],
                                        ['location', 'Lokasi Rak', 'map-pin'],
                                    ];
                                @endphp

                                @foreach ($fields as [$field, $label, $icon])
                                    <div class="col-12 mb-4">
                                        <label class="form-label">{{ $label }}</label>
                                        <div class="input-group-custom">
                                            <i class="ti ti-{{ $icon }}"></i>
                                            <input type="text" name="{{ $field }}"
                                                class="form-control form-control-custom"
                                                value="{{ old($field, $buku->$field) }}" required>
                                        </div>
                                    </div>
                                @endforeach

                                {{-- KATEGORI --}}
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Kategori</label>
                                    <select name="category_id" class="form-control form-control-custom" required>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ old('category_id', $buku->category_id) == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- ISBN --}}
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">ISBN</label>
                                    <input type="text" name="unique_code" class="form-control form-control-custom"
                                        value="{{ old('unique_code', $buku->unique_code) }}" required>
                                </div>

                                {{-- TAHUN --}}
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Tahun Terbit</label>
                                    <input type="number" name="release_year" class="form-control form-control-custom"
                                        value="{{ old('release_year', $buku->release_year) }}" required>
                                </div>

                                {{-- STOK --}}
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Stok</label>
                                    <input type="number" name="stock" class="form-control form-control-custom"
                                        value="{{ old('stock', $buku->stock) }}" min="0" required>
                                </div>

                                {{-- KONDISI --}}
                                <div class="col-12">
                                    <label class="form-label">Kondisi Fisik</label>
                                    <div class="d-flex gap-2">
                                        @foreach (['Baru', 'Baik', 'Rusak'] as $cond)
                                            <input type="radio" class="btn-check" name="condition"
                                                id="cond-{{ $cond }}" value="{{ $cond }}"
                                                {{ old('condition', $buku->condition) == $cond ? 'checked' : '' }}
                                                required>
                                            <label class="condition-pill" for="cond-{{ $cond }}">
                                                {{ $cond }}
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                            </div>
                        </div>

                        {{-- ACTION --}}
                        <div class="d-flex justify-content-end gap-3 mt-5">
                            <a href="{{ route('buku.index') }}" class="btn btn-back">
                                Batal
                            </a>
                            <button type="submit" class="btn btn-update">
                                Simpan Perubahan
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
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    preview.src = e.target.result;
                    preview.style.opacity = '0';
                    setTimeout(() => preview.style.opacity = '1', 100);
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection
