@extends('admin.layouts.app')

@section('css')
    <style>
        /* ================= GLOBAL ENHANCEMENT ================= */
        .card {
            border-radius: 20px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .05);
        }

        /* ================= FORM CARD ================= */
        .card-form {
            background: #ffffff;
            border: 1px solid #f1f5f9;
        }

        .card-title {
            font-size: 1.6rem;
            font-weight: 800;
            color: #2c3e50;
            letter-spacing: -0.5px;
        }

        /* ================= INPUT GROUP CUSTOM (Sesuai Halaman Create) ================= */
        .form-label {
            font-weight: 700;
            color: #4a5568;
            font-size: 0.88rem;
            margin-bottom: 8px;
        }

        .input-group-text {
            background-color: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-right: none;
            border-radius: 12px 0 0 12px;
            color: #5d87ff;
            padding-left: 18px;
            padding-right: 18px;
        }

        .form-control {
            border-radius: 0 12px 12px 0 !important;
            padding: 12px 16px;
            border: 1.5px solid #e2e8f0 !important;
            background-color: #f8fafc;
            transition: all .3s ease;
        }

        .form-control:focus {
            background-color: #fff;
            border-color: #5d87ff !important;
            box-shadow: 0 0 0 4px rgba(93, 135, 255, .1);
            outline: none;
        }

        /* ================= BUTTONS ================= */
        .btn {
            padding: 12px 28px;
            border-radius: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all .3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #5d87ff, #4e73df);
            border: none;
            box-shadow: 0 8px 20px rgba(93, 135, 255, .25);
        }

        .btn-warning {
            background-color: #fff8e1 !important;
            border: 1.5px solid #ffc107 !important;
            color: #856404 !important;
        }

        /* Info Highlight Modern */
        .info-highlight {
            background-color: #eef2ff;
            border-left: 5px solid #5d87ff;
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header-icon-box {
            width: 50px;
            height: 50px;
            background: #fff8e1;
            color: #ffc107;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
        }
    </style>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body p-4 p-md-5">

                    {{-- Header Section --}}
                    <div class="mb-4">
                        <div class="header-icon-box">
                            <i class="ti ti-edit fs-2"></i>
                        </div>
                        <h5 class="card-title mb-1">Edit Kategori Buku</h5>
                        <p class="text-muted small">Perbarui informasi pengelompokan buku agar tetap akurat.</p>
                    </div>

                    <div class="info-highlight">
                        <i class="ti ti-info-circle fs-5 text-primary"></i>
                        <span class="text-dark">
                            Sedang mengedit: <strong>{{ $category->name }}</strong>
                        </span>
                    </div>

                    {{-- Form Section --}}
                    <div class="card card-form shadow-none">
                        <div class="card-body p-4">
                            <form action="{{ route('category.update', $category->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="mb-4">
                                    <label for="name" class="form-label">Nama Kategori</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="ti ti-tag"></i>
                                        </span>
                                        <input type="text" name="name" id="name"
                                            class="form-control @error('name') is-invalid @enderror"
                                            placeholder="Masukkan nama kategori..."
                                            value="{{ old('name', $category->name) }}" required autofocus>
                                    </div>

                                    @error('name')
                                        <div class="text-danger small mt-2">
                                            <i class="ti ti-alert-circle"></i> {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                {{-- Action Buttons --}}
                                <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-2">
                                    <a href="{{ route('category.index') }}" class="btn btn-warning">
                                        <i class="ti ti-arrow-left"></i> Kembali
                                    </a>

                                    <button type="submit" class="btn btn-primary shadow-lg">
                                        <i class="ti ti-device-floppy"></i> Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
