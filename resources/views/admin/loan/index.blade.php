@extends('admin.layouts.app')

@section('css')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <style>
        /* ================= STATS CARD ================= */
        .stat-pill {
            padding: 20px;
            border-radius: 20px;
            background: #fff;
            border: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.3s ease;
        }

        .stat-pill:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        /* ================= TABLE & LAYOUT ================= */
        .card-main {
            border-radius: 24px;
            border: none;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.04);
        }

        #datatable thead th {
            background-color: #f8fafd;
            text-transform: uppercase;
            font-size: 0.75rem;
            color: #718096;
            padding: 15px;
            border-bottom: 2px solid #edf2f7;
        }

        .user-avatar-text {
            width: 38px;
            height: 38px;
            background: #eef2ff;
            color: #6366f1;
            font-weight: 700;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #e0e7ff;
        }

        .item-code {
            font-family: monospace;
            font-size: 0.7rem;
            background: #f1f5f9;
            color: #475569;
            padding: 2px 6px;
            border-radius: 4px;
        }

        .item-name {
            font-weight: 700;
            color: #2d3748;
            display: block;
        }

        /* ================= BADGE STATUS ================= */
        .badge-status {
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .badge-pending {
            background: #eef2ff;
            color: #4f46e5;
            border: 1px solid #e0e7ff;
        }

        .badge-dipinjam {
            background: #fff8eb;
            color: #b45309;
            border: 1px solid #fef3c7;
        }

        .badge-dikembalikan {
            background: #f0fdf4;
            color: #15803d;
            border: 1px solid #dcfce7;
        }

        .badge-ditolak {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fee2e2;
        }

        .badge-terlambat {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fee2e2;
            animation: pulse-red 2s infinite;
        }

        @keyframes pulse-red {
            0% {
                box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.4);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(220, 38, 38, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(220, 38, 38, 0);
            }
        }

        .btn-action {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            transition: 0.2s;
            border: none;
            text-decoration: none;
        }

        .btn-action:hover {
            transform: scale(1.1);
            color: white;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-1">Sirkulasi & Persetujuan</h3>
                <p class="text-muted small mb-0">Kelola permintaan pinjaman siswa dan pantau sirkulasi buku.</p>
            </div>
            <a href="{{ route('loan.create') }}" class="btn btn-primary px-4 py-2 shadow-sm" style="border-radius:12px;">
                <i class="ti ti-plus fs-5"></i> Input Manual
            </a>
        </div>

        {{-- Statistik --}}
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="stat-pill shadow-sm">
                    <div class="stat-icon" style="background: #eef2ff; color: #4f46e5;"><i class="ti ti-loader"></i></div>
                    <div>
                        <h4 class="mb-0 fw-bold">{{ $loans->where('status', 'Pending')->count() }}</h4>
                        <small class="text-muted">Menunggu</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-pill shadow-sm">
                    <div class="stat-icon" style="background: #fff8eb; color: #b45309;"><i class="ti ti-book"></i></div>
                    <div>
                        <h4 class="mb-0 fw-bold">{{ $loans->where('status', 'Dipinjam')->count() }}</h4>
                        <small class="text-muted">Aktif</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-pill shadow-sm">
                    <div class="stat-icon" style="background: #f0fdf4; color: #15803d;"><i class="ti ti-circle-check"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold">{{ $loans->where('status', 'Dikembalikan')->count() }}</h4>
                        <small class="text-muted">Kembali</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-pill shadow-sm">
                    <div class="stat-icon" style="background: #fef2f2; color: #b91c1c;"><i class="ti ti-alert-triangle"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold text-danger">
                            {{ $loans->where('status', 'Dipinjam')->filter(fn($l) => \Carbon\Carbon::parse($l->return_date)->isPast())->count() }}
                        </h4>
                        <small class="text-muted">Terlambat</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-main">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table id="datatable" class="table table-hover align-middle w-100">
                        <thead>
                            <tr>
                                <th>Peminjam</th>
                                <th>Buku</th>
                                <th>Tgl Pinjam</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($loans as $loan)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="user-avatar-text">{{ strtoupper(substr($loan->user->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark">{{ $loan->user->name }}</div>
                                                <small class="text-muted">{{ $loan->user->nisn ?? 'Siswa' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="item-code">#{{ $loan->buku->unique_code }}</span>
                                        <span class="item-name">{{ Str::limit($loan->buku->name, 30) }}</span>
                                    </td>
                                    <td>
                                        <span
                                            class="small fw-bold text-dark">{{ \Carbon\Carbon::parse($loan->loan_date)->format('d M Y') }}</span>
                                        <div class="small text-muted">Deadline:
                                            {{ \Carbon\Carbon::parse($loan->return_date)->format('d/m/y') }}</div>
                                    </td>
                                    <td>
                                        @php
                                            $isLate =
                                                $loan->status === 'Dipinjam' &&
                                                \Carbon\Carbon::parse($loan->return_date)->isPast();
                                        @endphp

                                        @if ($loan->status === 'Pending')
                                            <span class="badge-status badge-pending"><i class="ti ti-hourglass"></i>
                                                PENDING</span>
                                        @elseif($loan->status === 'Dikembalikan')
                                            <span class="badge-status badge-dikembalikan"><i class="ti ti-check"></i>
                                                KEMBALI</span>
                                        @elseif($loan->status === 'Ditolak')
                                            <span class="badge-status badge-ditolak"><i class="ti ti-x"></i> DITOLAK</span>
                                        @elseif($isLate)
                                            <span class="badge-status badge-terlambat"><i class="ti ti-alert-circle"></i>
                                                TERLAMBAT</span>
                                        @else
                                            <span class="badge-status badge-dipinjam"><i class="ti ti-clock"></i>
                                                DIPINJAM</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            {{-- AKSI PENDING --}}
                                            @if ($loan->status === 'Pending')
                                                <form action="{{ route('admin.loan.approve', $loan->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn-action bg-success text-white"
                                                        title="Setujui">
                                                        <i class="ti ti-check fs-5"></i>
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.loan.reject', $loan->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn-action bg-danger text-white"
                                                        title="Tolak">
                                                        <i class="ti ti-x fs-5"></i>
                                                    </button>
                                                </form>
                                            @endif

                                            {{-- AKSI PENGEMBALIAN --}}
                                            @if ($loan->status === 'Dipinjam')
                                                <a href="{{ route('loan.edit', $loan->id) }}"
                                                    class="btn-action bg-warning text-white" title="Proses Kembali">
                                                    <i class="ti ti-arrow-back-up fs-5"></i>
                                                </a>
                                            @endif

                                            {{-- AKSI CETAK (HANYA JIKA SUDAH KEMBALI) --}}
                                            @if ($loan->status === 'Dikembalikan')
                                                <a href="{{ route('loan.show', $loan->id) }}"
                                                    class="btn-action bg-primary text-white" title="Cetak Bukti">
                                                    <i class="ti ti-printer fs-5"></i>
                                                </a>
                                            @endif

                                            {{-- HAPUS DATA --}}
                                            @if ($loan->status === 'Dikembalikan' || $loan->status === 'Ditolak')
                                                <form action="{{ route('loan.destroy', $loan->id) }}" method="POST"
                                                    id="delete-{{ $loan->id }}">
                                                    @csrf @method('DELETE')
                                                    <button type="button" class="btn-action bg-light-danger text-danger"
                                                        onclick="confirmDelete({{ $loan->id }})">
                                                        <i class="ti ti-trash fs-5"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#datatable').DataTable({
                responsive: true,
                dom: '<"d-flex justify-content-between mb-3"f>rtip',
                language: {
                    search: "",
                    searchPlaceholder: "Cari data..."
                }
            });
        });

        function confirmDelete(id) {
            swal({
                title: "Hapus Riwayat?",
                text: "Data ini akan dihapus permanen dari sistem.",
                icon: "warning",
                buttons: ["Batal", "Hapus"],
                dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) document.getElementById('delete-' + id).submit();
            });
        }
    </script>
@endsection
