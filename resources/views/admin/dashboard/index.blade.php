@extends('admin.layouts.app')

@section('css')
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4338ca;
            --bg: #f1f5f9;
            --card: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
        }

        body {
            background: var(--bg);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* ================= WELCOME ================= */
        .welcome-card {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-radius: 28px;
            padding: 42px;
            color: white;
            position: relative;
            overflow: hidden;
            box-shadow: 0 30px 40px -15px rgba(67, 56, 202, .35);
            margin-bottom: 40px;
        }

        .welcome-card::before,
        .welcome-card::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, .12);
        }

        .welcome-card::before {
            width: 260px;
            height: 260px;
            top: -90px;
            right: -90px;
        }

        .welcome-card::after {
            width: 180px;
            height: 180px;
            bottom: -60px;
            left: 15%;
        }

        /* ================= STAT ================= */
        .stat-card {
            background: var(--card);
            border-radius: 22px;
            padding: 26px;
            height: 100%;
            border: 1px solid #e2e8f0;
            transition: .35s ease;
            box-shadow: 0 8px 18px rgba(0, 0, 0, .04);
        }

        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 35px -10px rgba(0, 0, 0, .15);
            border-color: var(--primary);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
        }

        .purple {
            background: #f5f3ff;
            color: #7c3aed;
        }

        .blue {
            background: #eff6ff;
            color: #2563eb;
        }

        .orange {
            background: #fff7ed;
            color: #ea580c;
        }

        /* ================= QUICK ACTION ================= */
        .quick-card {
            background: var(--card);
            border-radius: 22px;
            border: 1px solid #e2e8f0;
            padding: 28px;
            box-shadow: 0 8px 18px rgba(0, 0, 0, .04);
        }

        .action-item {
            text-decoration: none;
            background: #f8fafc;
            border-radius: 18px;
            padding: 26px 10px;
            text-align: center;
            display: block;
            transition: .3s ease;
            color: var(--text-main);
            border: 1px solid transparent;
        }

        .action-item i {
            font-size: 26px;
            color: var(--primary);
            margin-bottom: 10px;
            display: block;
        }

        .action-item:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-6px);
            border-color: var(--primary);
        }

        .action-item:hover i {
            color: white;
        }

        /* ================= BOOK LIST ================= */
        .book-card {
            background: var(--card);
            border-radius: 22px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 8px 18px rgba(0, 0, 0, .04);
            height: 100%;
        }

        .book-item {
            padding: 18px;
            border-radius: 16px;
            border: 1px solid #f1f5f9;
            margin-bottom: 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: .3s ease;
        }

        .book-item:hover {
            transform: translateX(6px);
            border-color: var(--primary);
            box-shadow: 0 12px 22px rgba(0, 0, 0, .08);
        }

        .book-cover {
            width: 46px;
            height: 62px;
            border-radius: 10px;
            background: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            margin-right: 14px;
        }

        .badge-available {
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #bbf7d0;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }
    </style>
@endsection

@section('content')
    {{-- WELCOME --}}
    <div class="welcome-card d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold mb-2">Halo, {{ Auth::user()->name }} 👋</h2>
            <p class="opacity-75 fs-5 mb-0">Dashboard Admin • Skaneda Library</p>
        </div>
        <div class="d-none d-md-block">
            <div class="px-4 py-3 rounded-4 border border-white border-opacity-25" style="background: rgba(255,255,255,.15)">
                <i class="ti ti-calendar me-2"></i>
                {{ now()->translatedFormat('d F Y') }}
            </div>
        </div>
    </div>

    {{-- STAT --}}
    <div class="row mb-5">
        <div class="col-lg-4 mb-4">
            <div class="stat-card d-flex align-items-center gap-4">
                <div class="stat-icon purple"><i class="ti ti-users"></i></div>
                <div>
                    <small class="text-muted fw-semibold">TOTAL SISWA</small>
                    <h3 class="fw-bold mb-0">{{ $total_siswa }}</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mb-4">
            <div class="stat-card d-flex align-items-center gap-4">
                <div class="stat-icon blue"><i class="ti ti-books"></i></div>
                <div>
                    <small class="text-muted fw-semibold">TOTAL BUKU</small>
                    <h3 class="fw-bold mb-0">{{ $total_buku }}</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mb-4">
            <div class="stat-card d-flex align-items-center gap-4">
                <div class="stat-icon orange"><i class="ti ti-bookmark-book"></i></div>
                <div>
                    <small class="text-muted fw-semibold">PEMINJAMAN AKTIF</small>
                    <h3 class="fw-bold mb-0">{{ $total_loan }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- QUICK --}}
        <div class="col-lg-4 mb-4">
            <div class="quick-card h-100">
                <h5 class="fw-bold mb-4">Akses Cepat</h5>
                <div class="row g-3">
                    <div class="col-6"><a href="{{ route('users.create') }}" class="action-item"><i
                                class="ti ti-user-plus"></i>Siswa</a></div>
                    <div class="col-6"><a href="{{ route('buku.create') }}" class="action-item"><i
                                class="ti ti-book-upload"></i>Buku</a></div>
                    <div class="col-6"><a href="{{ route('category.index') }}" class="action-item"><i
                                class="ti ti-layout-grid"></i>Kategori</a></div>
                    <div class="col-6"><a href="{{ route('loan.index') }}" class="action-item"><i
                                class="ti ti-clipboard-text"></i>Laporan</a></div>
                </div>
            </div>
        </div>

        {{-- BOOK --}}
        <div class="col-lg-8 mb-4">
            <div class="book-card p-4">
                <h5 class="fw-bold mb-4">Buku Terbaru</h5>

                @forelse($buku_terbaru as $buku)
                    <div class="book-item">
                        <div class="d-flex align-items-center">
                            <div class="book-cover"><i class="ti ti-book"></i></div>
                            <div>
                                <h6 class="fw-bold mb-1">{{ $buku->name }}</h6>
                                <small class="text-muted">
                                    {{ $buku->category->name ?? 'Tanpa Kategori' }}
                                </small>
                            </div>
                        </div>
                        <span class="badge-available">Tersedia</span>
                    </div>
                @empty
                    <div class="text-center py-5 text-muted">Belum ada data buku</div>
                @endforelse

                <a href="{{ route('buku.index') }}" class="btn btn-primary w-100 mt-3 py-3 rounded-3 border-0">
                    <i class="ti ti-arrow-right me-2"></i> Lihat Semua Buku
                </a>
            </div>
        </div>
    </div>
@endsection
