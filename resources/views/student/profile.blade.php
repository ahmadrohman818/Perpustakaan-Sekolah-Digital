@extends('admin.layouts.app')

@section('css')
    <style>
        /* ---------------------------------------------------- */
        /* UI Enhancements */
        /* ---------------------------------------------------- */
        .card-custom {
            border-radius: 20px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
            background: #ffffff;
            overflow: hidden;
        }

        .header-gradient {
            background: linear-gradient(45deg, #5d87ff, #b2c5ff);
            padding: 30px;
            color: white;
            border-radius: 20px 20px 0 0;
            margin-bottom: -20px;
        }

        /* Stats Mini Cards */
        .stat-box {
            background: #f8f9fc;
            border-radius: 15px;
            padding: 15px;
            border: 1px solid #e2e8f0;
            transition: transform 0.2s;
        }

        .stat-box:hover {
            transform: translateY(-5px);
        }

        /* ---------------------------------------------------- */
        /* Table Styling */
        /* ---------------------------------------------------- */
        .table-container {
            padding: 20px;
            background: white;
            border-radius: 0 0 20px 20px;
        }

        #datatable thead th {
            background-color: #f8faff;
            color: #464a53;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 700;
            padding: 15px;
            border: none;
        }

        #datatable tbody td {
            padding: 15px;
            vertical-align: middle;
            color: #2a3547;
            border-bottom: 1px solid #f1f3f9;
        }

        /* ---------------------------------------------------- */
        /* Status Badges */
        /* ---------------------------------------------------- */
        .badge-pill {
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .bg-light-warning {
            background: #fef5e5;
            color: #ffae1f;
        }

        .bg-light-success {
            background: #e6fffa;
            color: #13deb9;
        }

        .bg-light-danger {
            background: #fdeded;
            color: #fa896b;
        }

        /* Icon styling */
        .icon-circle {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">

        {{-- Header Section --}}
        <div class="header-gradient shadow-sm">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h3 class="fw-bolder mb-1">Pusat Riwayat Literasi 📚</h3>
                    <p class="opacity-75 mb-0">Halo <strong>{{ Auth::user()->name }}</strong>, pantau semua aktivitas
                        peminjaman buku Anda di sini.</p>
                </div>
                <div class="col-md-4 text-md-end d-none d-md-block">
                    <img src="https://cdn-icons-png.flaticon.com/512/3342/3342137.png" width="80" alt="Icon">
                </div>
            </div>
        </div>

        <div class="card card-custom">
            <div class="card-body p-0">

                {{-- Statistik Ringkas --}}
                <div class="row g-3 p-4">
                    <div class="col-6 col-md-3">
                        <div class="stat-box">
                            <div class="icon-circle bg-light-primary text-primary">
                                <i class="ti ti-books fs-6"></i>
                            </div>
                            <small class="text-muted d-block">Total Pinjam</small>
                            <h4 class="fw-bold mb-0">{{ $loans->count() }}</h4>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-box">
                            <div class="icon-circle bg-light-warning text-warning">
                                <i class="ti ti-clock-hour-4 fs-6"></i>
                            </div>
                            <small class="text-muted d-block">Masih Dipinjam</small>
                            <h4 class="fw-bold mb-0">{{ $loans->where('status', 'Dipinjam')->count() }}</h4>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-box">
                            <div class="icon-circle bg-light-success text-success">
                                <i class="ti ti-checkup-list fs-6"></i>
                            </div>
                            <small class="text-muted d-block">Sudah Kembali</small>
                            <h4 class="fw-bold mb-0">{{ $loans->where('status', 'Dikembalikan')->count() }}</h4>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-box text-center d-flex align-items-center justify-content-center border-dashed">
                            <a href="{{ route('buku.index') }}" class="btn btn-primary btn-sm rounded-pill">
                                <i class="ti ti-plus me-1"></i> Pinjam Lagi
                            </a>
                        </div>
                    </div>
                </div>

                <hr class="m-0 opacity-10">

                {{-- Table Area --}}
                <div class="table-container">
                    <div class="table-responsive">
                        <table id="datatable" class="table align-middle">
                            <thead>
                                <tr>
                                    <th class="text-center">No</th>
                                    <th>Informasi Buku</th>
                                    <th>Periode Pinjam</th>
                                    <th>Tgl Kembali</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($loans as $loan)
                                    <tr>
                                        <td class="text-center fw-bold text-muted">{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ms-0">
                                                    <h6 class="fw-bolder mb-0">{{ $loan->buku->name }}</h6>
                                                    <small
                                                        class="text-muted">{{ $loan->buku->category->name ?? 'Kategori Umum' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <span class="small fw-bold"><i
                                                        class="ti ti-calendar-event text-primary me-1"></i>
                                                    {{ \Carbon\Carbon::parse($loan->loan_date)->translatedFormat('d M Y') }}</span>
                                                <span class="small text-danger fw-bold"><i
                                                        class="ti ti-calendar-time me-1"></i>
                                                    {{ \Carbon\Carbon::parse($loan->return_date)->translatedFormat('d M Y') }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            @if ($loan->actual_return_date)
                                                <span class="small text-success fw-bold">
                                                    <i class="ti ti-circle-check me-1"></i>
                                                    {{ \Carbon\Carbon::parse($loan->actual_return_date)->translatedFormat('d M Y') }}
                                                </span>
                                            @else
                                                <span class="badge bg-light-danger text-danger badge-pill small">Belum
                                                    Kembali</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($loan->status == 'Dipinjam')
                                                <span class="badge-pill bg-light-warning">
                                                    <span class="round-8 bg-warning rounded-circle d-inline-block"
                                                        style="width:8px; height:8px;"></span> Dipinjam
                                                </span>
                                            @else
                                                <span class="badge-pill bg-light-success">
                                                    <span class="round-8 bg-success rounded-circle d-inline-block"
                                                        style="width:8px; height:8px;"></span> Selesai
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('loan.show', $loan->id) }}"
                                                class="btn btn-light btn-sm rounded-circle" data-bs-toggle="tooltip"
                                                title="Lihat Detail">
                                                <i class="ti ti-eye text-primary"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    {{-- Empty state handling by DataTables --}}
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        $(document).ready(function() {
            $('#datatable').DataTable({
                pageLength: 10,
                lengthChange: false,
                ordering: true,
                language: {
                    search: "",
                    searchPlaceholder: "Cari judul buku...",
                    paginate: {
                        previous: "<i class='ti ti-chevron-left'></i>",
                        next: "<i class='ti ti-chevron-right'></i>"
                    },
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ buku",
                    emptyTable: "Belum ada riwayat peminjaman"
                },
                // Custom DOM untuk memindahkan search bar
                dom: '<"d-flex justify-content-between align-items-center mb-3"f>rt<"d-flex justify-content-between align-items-center mt-3"ip>'
            });

            // Aktifkan tooltip
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })
        });
    </script>
@endsection
