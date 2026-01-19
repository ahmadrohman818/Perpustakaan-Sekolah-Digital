@extends('layouts.app')

{{-- Tambahan Title dan Favicon --}}
@section('title', 'Riwayat Peminjaman | Skaneda Library')
<title>Riwayat Peminjaman | Skaneda Library</title>
<link rel="icon" type="image/png" href="{{ asset('template-admin/src/assets/images/logos/favicon.png') }}">

@section('content')
    {{-- Icons & Fonts --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #fcfdfe;
        }

        /* Header Hero Section */
        .header-premium {
            background: radial-gradient(circle at 0% 0%, #1e40af 0%, #1e3a8a 50%, #172554 100%);
            border-radius: 0 0 4rem 4rem;
            padding: 5rem 0 8rem 0;
            position: relative;
            overflow: hidden;
        }

        .header-premium::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            margin-right: -100px;
            margin-top: -100px;
            filter: blur(80px);
        }

        /* Enhanced Card Style */
        .card-loan {
            background: white;
            border-radius: 2.5rem;
            border: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: 0 20px 40px -15px rgba(30, 64, 175, 0.05);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            overflow: hidden;
            margin-bottom: 1.5rem;
        }

        .card-loan:hover {
            transform: translateY(-8px);
            box-shadow: 0 30px 60px -12px rgba(30, 64, 175, 0.12);
            border-color: #3b82f6;
        }

        /* Book Cover Stylized */
        .book-wrapper {
            position: relative;
            padding: 1.5rem;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .book-cover-premium {
            width: 100px;
            height: 145px;
            object-fit: cover;
            border-radius: 1.2rem;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
            transition: transform 0.5s;
        }

        .card-loan:hover .book-cover-premium {
            transform: scale(1.05) rotate(2deg);
        }

        /* Modern Stepper */
        .step-container {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            position: relative;
        }

        .step-icon {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            z-index: 2;
            transition: all 0.3s;
        }

        .step-line {
            flex: 1;
            height: 3px;
            background: #f1f5f9;
            border-radius: 10px;
            position: relative;
        }

        .step-line-active {
            background: #3b82f6;
        }

        /* Status Tags */
        .badge-status {
            font-size: 0.65rem;
            font-weight: 800;
            padding: 6px 14px;
            border-radius: 12px;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        .status-konfirmasi {
            background: #fff7ed;
            color: #ea580c;
            border: 1px solid #ffedd5;
        }

        .status-diambil {
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #dbeafe;
        }

        .status-kembali {
            background: #ecfdf5;
            color: #10b981;
            border: 1px solid #d1fae5;
        }

        .status-terlambat {
            background: #fff1f2;
            color: #e11d48;
            border: 1px solid #ffe4e6;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade {
            animation: fadeInUp 0.6s ease-out forwards;
        }
    </style>

    <div class="header-premium shadow-lg">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8 text-center text-md-start animate-fade">
                    <div
                        class="inline-flex items-center space-x-2 bg-white/10 border border-white/20 px-4 py-1.5 rounded-full mb-4 d-inline-flex">
                        <span class="flex h-2 w-2 rounded-full bg-blue-400 animate-pulse"></span>
                        <span class="text-[10px] font-black uppercase tracking-widest text-white ml-2">Aktivitas
                            Literasi</span>
                    </div>
                    <h1 class="text-white fw-800 display-5 mb-2 tracking-tighter">Riwayat <span
                            class="text-blue-300">Peminjaman</span></h1>
                    <p class="text-white text-opacity-70 fs-5 fw-medium">Simpan memori setiap halaman yang telah Anda
                        jelajahi.</p>
                </div>
                <div class="col-md-4 text-center text-md-end d-none d-md-block animate-fade" style="animation-delay: 0.2s">
                    <div class="bg-white/10 backdrop-blur-md p-4 rounded-[2rem] border border-white/20 d-inline-block">
                        <div class="text-white">
                            <span class="display-6 fw-800 d-block">{{ $loans->count() }}</span>
                            <span class="text-[10px] font-black uppercase tracking-[0.2em] opacity-60">Total Koleksi
                                Bacaan</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container" style="margin-top: -4.5rem;">
        <div class="row justify-content-center">
            <div class="col-lg-11 col-xl-10">
                @forelse ($loans as $loan)
                    @php
                        $returnDate = \Carbon\Carbon::parse($loan->return_date);
                        $isLate = $loan->status == 'Dipinjam' && $returnDate->isPast();

                        if ($loan->status == 'Dikembalikan') {
                            $statusLabel = 'Buku Telah Dikembalikan';
                            $statusClass = 'status-kembali';
                            $statusIcon = 'fa-circle-check';
                        } elseif ($isLate) {
                            $statusLabel = 'Buku Terlambat Dikembalikan';
                            $statusClass = 'status-terlambat';
                            $statusIcon = 'fa-triangle-exclamation';
                        } elseif ($loan->status == 'Pending') {
                            $statusLabel = 'Menunggu Konfirmasi Admin';
                            $statusClass = 'status-konfirmasi';
                            $statusIcon = 'fa-hourglass-half';
                        } else {
                            $statusLabel = 'Buku Siap Diambil';
                            $statusClass = 'status-diambil';
                            $statusIcon = 'fa-book-bookmark';
                        }
                    @endphp

                    <div class="card-loan animate-fade" style="animation-delay: {{ $loop->index * 0.1 }}s">
                        <div class="card-body p-0">
                            <div class="row g-0">
                                <div class="col-md-3 col-lg-2 book-wrapper border-end">
                                    <img src="{{ $loan->buku->photo ? asset('photos/' . $loan->buku->photo) : 'https://placehold.co/400x600' }}"
                                        class="book-cover-premium">
                                </div>

                                <div class="col-md-9 col-lg-10 p-4 p-md-5 d-flex flex-column justify-content-center">
                                    <div
                                        class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
                                        <div>
                                            <div class="d-flex align-items-center gap-2 mb-1">
                                                <span class="badge-status {{ $statusClass }}">
                                                    <i class="fa-solid {{ $statusIcon }} me-1"></i>
                                                    {{ $statusLabel }}
                                                </span>
                                                <span class="text-[10px] font-bold text-slate-300">ID
                                                    #{{ $loan->id }}</span>
                                            </div>
                                            <h3 class="fw-800 text-slate-900 mb-0 tracking-tight h4">{{ $loan->buku->name }}
                                            </h3>
                                        </div>
                                        <div class="text-md-end">
                                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">
                                                Batas Pengembalian</p>
                                            <p class="fw-800 mb-0 {{ $isLate ? 'text-danger' : 'text-blue-600' }}">
                                                {{ $returnDate->translatedFormat('d M Y') }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-2">
                                        <div class="d-flex align-items-center justify-content-between mb-2 px-1">
                                            <span
                                                class="text-[9px] font-black text-slate-400 uppercase tracking-tighter">Konfirmasi</span>
                                            <span
                                                class="text-[9px] font-black text-slate-400 uppercase tracking-tighter">Siap
                                                Diambil</span>
                                            <span
                                                class="text-[9px] font-black text-slate-400 uppercase tracking-tighter">Dikembalikan</span>
                                        </div>
                                        <div class="step-container">
                                            <div
                                                class="step-icon {{ in_array($loan->status, ['Pending', 'Dipinjam', 'Dikembalikan']) ? 'bg-emerald-500 text-white shadow-lg shadow-emerald-100' : 'bg-slate-100 text-slate-400' }}">
                                                <i class="fa-solid fa-check text-[10px]"></i>
                                            </div>
                                            <div
                                                class="step-line {{ in_array($loan->status, ['Dipinjam', 'Dikembalikan']) ? 'step-line-active' : '' }}">
                                            </div>

                                            <div
                                                class="step-icon {{ in_array($loan->status, ['Dipinjam', 'Dikembalikan']) ? 'bg-blue-600 text-white shadow-lg shadow-blue-100' : 'bg-slate-100 text-slate-400' }}">
                                                <i class="fa-solid fa-hand-holding-hand text-[10px]"></i>
                                            </div>
                                            <div
                                                class="step-line {{ $loan->status == 'Dikembalikan' ? 'step-line-active' : '' }}">
                                            </div>

                                            <div
                                                class="step-icon {{ $loan->status == 'Dikembalikan' ? 'bg-emerald-500 text-white shadow-lg shadow-emerald-100' : 'bg-slate-100 text-slate-400' }}">
                                                <i class="fa-solid fa-box-archive text-[10px]"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div
                        class="text-center bg-white p-5 py-5 rounded-[3rem] shadow-sm border border-slate-100 animate-fade">
                        <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fa-solid fa-book-open text-slate-200 fs-1"></i>
                        </div>
                        <h4 class="fw-800 text-slate-800">Belum Ada Catatan</h4>
                        <p class="text-slate-500 max-w-xs mx-auto mb-4">Mulailah petualangan barumu dengan meminjam koleksi
                            buku pertama Anda.</p>
                        <a href="{{ route('home') }}" class="btn btn-primary px-4 py-2 rounded-pill fw-bold">Eksplorasi
                            Sekarang</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="py-5"></div>
@endsection
