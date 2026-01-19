@extends('admin.layouts.app')

@section('css')
    <style>
        /* UI CORE & ANIMATION */
        .card-detail {
            border-radius: 24px;
            border: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.05);
            background: #ffffff;
        }

        .section-title {
            font-size: 0.9rem;
            font-weight: 800;
            color: #1e293b;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 25px;
        }

        /* TABLE STYLING */
        .table-detail th {
            width: 45%;
            color: #64748b;
            font-weight: 500;
            font-size: 0.85rem;
            padding: 12px 0;
        }

        .table-detail td {
            color: #1e293b;
            font-weight: 700;
            font-size: 0.95rem;
            padding: 12px 0;
            text-align: right;
        }

        .table-detail tr:not(:last-child) {
            border-bottom: 1px dashed #e2e8f0;
        }

        .row-late {
            background-color: #fff5f5 !important;
            border-radius: 12px;
        }

        /* PHOTO STYLING */
        .photo-container {
            width: 100%;
            max-width: 180px;
            margin: 0 auto 20px;
            aspect-ratio: 3 / 4;
            overflow: hidden;
            border-radius: 16px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .item-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* TRACKER */
        .loan-tracker {
            display: flex;
            justify-content: space-between;
            position: relative;
            margin-bottom: 40px;
            padding: 0 40px;
        }

        .loan-tracker::before {
            content: '';
            position: absolute;
            top: 18px;
            left: 60px;
            right: 60px;
            height: 3px;
            background: #e2e8f0;
            z-index: 1;
        }

        .step {
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .step-icon {
            width: 38px;
            height: 38px;
            background: #fff;
            border: 3px solid #e2e8f0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            margin: 0 auto 10px;
        }

        .step.completed .step-icon {
            background: #5d87ff;
            border-color: #5d87ff;
            color: #fff;
        }

        .step.late .step-icon {
            background: #fa896b;
            border-color: #fa896b;
            color: #fff;
        }

        .action-bar {
            background: white;
            padding: 15px 25px;
            border-radius: 15px;
            margin-top: 20px;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: white !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .card-detail {
                border: none !important;
                box-shadow: none !important;
            }

            .print-header {
                display: block !important;
                text-align: center;
                border-bottom: 2px solid #000;
                padding-bottom: 10px;
                margin-bottom: 30px;
            }

            .row-late {
                -webkit-print-color-adjust: exact;
                background-color: #fff5f5 !important;
            }
        }
    </style>
@endsection

@section('content')
    @php
        $deadline = \Carbon\Carbon::parse($loan->return_date)->startOfDay();
        $isReturned = $loan->status == 'Dikembalikan';
        $actualReturn = $loan->actual_return_date
            ? \Carbon\Carbon::parse($loan->actual_return_date)->startOfDay()
            : null;

        $isLate = false;
        $lateDays = 0;

        if ($isReturned && $actualReturn && $actualReturn->gt($deadline)) {
            $isLate = true;
            $lateDays = $actualReturn->diffInDays($deadline);
        }
    @endphp

    <div class="container-fluid">
        {{-- HEADER CETAK (HANYA MUNCUL SAAT DI-PRINT) --}}
        <div class="print-header d-none">
            <h2 style="margin-bottom: 5px; font-weight: bold;">BUKTI TRANSAKSI PERPUSTAKAAN</h2>
            <p style="margin-bottom: 0;">No. Transaksi: #TRX-{{ str_pad($loan->id, 4, '0', STR_PAD_LEFT) }}</p>
            <p style="font-size: 0.8rem;">Dicetak pada: {{ now()->translatedFormat('d F Y H:i') }}</p>
        </div>

        {{-- TRACKER VISUAL --}}
        <div class="card card-detail mb-4 no-print">
            <div class="card-body p-4">
                <div class="loan-tracker">
                    <div class="step completed">
                        <div class="step-icon"><i class="ti ti-book-upload"></i></div>
                        <div class="step-label small fw-bold">Dipinjam</div>
                    </div>

                    <div class="step {{ $isLate ? 'late' : ($isReturned ? 'completed' : 'active text-primary') }}">
                        <div class="step-icon">
                            <i
                                class="ti {{ $isLate ? 'ti-alert-triangle' : ($isReturned ? 'ti-circle-check' : 'ti-clock') }}"></i>
                        </div>
                        <div class="step-label small fw-bold">{{ $isLate ? 'Terlambat' : 'Masa Pinjam' }}</div>
                    </div>

                    <div class="step {{ $isReturned ? 'completed' : '' }}">
                        <div class="step-icon"><i class="ti ti-circle-check"></i></div>
                        <div class="step-label small fw-bold">Selesai</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-detail">
            <div class="card-body p-4 p-md-5">
                <div class="row g-5">
                    {{-- SISI KIRI: DETAIL TRANSAKSI --}}
                    <div class="col-lg-6">
                        <h5 class="section-title"><i class="ti ti-receipt-2 text-primary fs-5"></i> Detail Transaksi</h5>
                        <table class="table table-detail mb-0">
                            <tbody>
                                <tr>
                                    <th>Nama Peminjam</th>
                                    <td>{{ $loan->user->name }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Pinjam</th>
                                    <td>{{ \Carbon\Carbon::parse($loan->loan_date)->translatedFormat('d F Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Batas Pengembalian</th>
                                    <td class="text-danger">{{ $deadline->translatedFormat('d F Y') }}</td>
                                </tr>

                                @if ($isReturned)
                                    <tr>
                                        <th>Tanggal Dikembalikan</th>
                                        <td class="text-success">{{ $actualReturn->translatedFormat('d F Y') }}</td>
                                    </tr>

                                    {{-- BAGIAN DENDA --}}
                                    @if ($isLate)
                                        <tr class="row-late">
                                            <th class="ps-2 text-danger fw-bold">Status</th>
                                            <td class="pe-2 text-danger fw-bold">TERLAMBAT ({{ $lateDays }} Hari)</td>
                                        </tr>
                                        <tr class="row-late">
                                            <th class="ps-2 text-danger fw-bold">Total Denda</th>
                                            <td class="pe-2 text-danger" style="font-weight: 800; font-size: 1.2rem;">
                                                Rp {{ number_format($loan->fine, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @else
                                        <tr>
                                            <th>Denda Keterlambatan</th>
                                            <td class="text-success fw-bold">Rp 0 (Tepat Waktu)</td>
                                        </tr>
                                    @endif

                                    @if ($loan->notes)
                                        <tr>
                                            <th>Catatan</th>
                                            <td>{{ $loan->notes }}</td>
                                        </tr>
                                    @endif
                                @endif
                            </tbody>
                        </table>
                    </div>

                    {{-- SISI KANAN: INFO BUKU --}}
                    <div class="col-lg-6">
                        <h5 class="section-title"><i class="ti ti-book text-primary fs-5"></i> Informasi Buku</h5>
                        <div class="photo-container shadow-sm no-print">
                            @if ($loan->buku->photo)
                                <img src="{{ asset('photos/' . $loan->buku->photo) }}" class="item-photo">
                            @else
                                <div class="text-center text-muted">
                                    <i class="ti ti-photo-off fs-9"></i><br>
                                    <small>No Photo</small>
                                </div>
                            @endif
                        </div>
                        <div class="p-3 rounded-4 border bg-light-subtle">
                            <div class="d-flex justify-content-between mb-2">
                                <small class="text-muted fw-bold">KODE BUKU</small>
                                <span class="fw-bolder text-primary">{{ $loan->buku->unique_code }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <small class="text-muted fw-bold">KONDISI</small>
                                <span class="badge bg-white text-dark border">{{ $loan->buku->condition ?? 'Baik' }}</span>
                            </div>
                        </div>
                        <h4 class="fw-bolder mt-3 mb-1">{{ $loan->buku->name }}</h4>
                        <p class="text-muted small mb-0">Kategori: {{ $loan->buku->category->name ?? 'Umum' }}</p>
                    </div>
                </div>

                {{-- AREA TANDA TANGAN (HANYA MUNCUL SAAT CETAK) --}}
                <div class="row d-none d-print-flex mt-5">
                    <div class="col-6 text-center">
                        <p>Peminjam,</p><br><br><br>
                        <strong>( {{ $loan->user->name }} )</strong>
                    </div>
                    <div class="col-6 text-center">
                        <p>Petugas Perpustakaan,</p><br><br><br>
                        <strong>( ............................ )</strong>
                    </div>
                </div>
            </div>
        </div>

        {{-- ACTION BAR --}}
        <div class="action-bar d-flex justify-content-between align-items-center shadow-sm no-print">
            <a href="{{ route('loan.index') }}" class="btn btn-outline-secondary px-4">
                <i class="ti ti-arrow-left me-1"></i> Kembali
            </a>
            <div class="d-flex gap-2">
                @if (!$isReturned)
                    <a href="{{ route('loan.edit', $loan->id) }}" class="btn btn-primary px-4 shadow-sm">
                        <i class="ti ti-rotate-clockwise-2 me-1"></i> Proses Pengembalian
                    </a>
                @else
                    <button onclick="window.print()" class="btn btn-success px-4 shadow-sm">
                        <i class="ti ti-printer me-1"></i> Cetak Bukti
                    </button>
                @endif
            </div>
        </div>
    </div>
@endsection
