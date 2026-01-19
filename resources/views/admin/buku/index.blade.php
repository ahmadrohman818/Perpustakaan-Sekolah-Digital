@extends('admin.layouts.app')

@section('css')
    <style>
        /* ================= CARD & GLOBAL ================= */
        .card {
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, .04);
            border: none;
            overflow: hidden;
            background: #ffffff;
        }

        .card-header-custom {
            padding: 2rem 2rem 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: #1e293b;
            letter-spacing: -0.03em;
        }

        /* ================= TABLE ================= */
        .table-responsive {
            padding: 0 1.5rem 1.5rem;
        }

        .table {
            border-collapse: separate;
            border-spacing: 0 12px;
        }

        .table thead th {
            font-weight: 700;
            font-size: .7rem;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: #94a3b8;
            border: none;
            padding: 10px 20px;
        }

        .table tbody tr {
            background: #fff;
            transition: .3s;
            box-shadow: 0 2px 4px rgba(0, 0, 0, .02);
        }

        .table tbody tr:hover {
            transform: translateY(-2px) scale(1.01);
            box-shadow: 0 12px 24px rgba(93, 135, 255, .08);
            background: #f8faff;
        }

        .table tbody td {
            padding: 16px 20px;
            border: none;
            vertical-align: middle;
            color: #475569;
            font-size: .92rem;
        }

        .table tbody tr td:first-child {
            border-radius: 16px 0 0 16px;
        }

        .table tbody tr td:last-child {
            border-radius: 0 16px 16px 0;
        }

        /* ================= COVER ================= */
        .book-cover-wrapper {
            width: 50px;
            height: 70px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 8px 15px rgba(0, 0, 0, .1);
        }

        .img-book {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: .5s;
        }

        .table tbody tr:hover .img-book {
            transform: scale(1.1);
        }

        /* ================= BADGE ================= */
        .badge-pill {
            padding: 6px 14px;
            border-radius: 10px;
            font-weight: 700;
            font-size: .7rem;
            text-transform: uppercase;
        }

        .bg-light-success {
            background: #ecfdf5;
            color: #10b981;
        }

        .bg-light-info {
            background: #eff6ff;
            color: #3b82f6;
        }

        .bg-light-warning {
            background: #fffbeb;
            color: #f59e0b;
        }

        .bg-light-danger {
            background: #fef2f2;
            color: #ef4444;
        }

        .bg-light-primary {
            background: #f0f4ff;
            color: #5d87ff;
        }

        /* ================= BUTTON ================= */
        .btn-add {
            padding: 12px 28px;
            border-radius: 14px;
            background: linear-gradient(135deg, #5d87ff, #4e73df);
            border: none;
            font-weight: 700;
            color: #fff;
            box-shadow: 0 10px 20px rgba(93, 135, 255, .2);
            transition: .3s;
        }

        .btn-add:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(93, 135, 255, .3);
        }

        .action-btn {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            border: 1.5px solid #f1f5f9;
            background: #fff;
            transition: .2s;
        }

        .btn-edit-soft {
            color: #f59e0b;
        }

        .btn-edit-soft:hover {
            background: #fffbeb;
            border-color: #f59e0b;
        }

        .btn-delete-soft {
            color: #ef4444;
        }

        .btn-delete-soft:hover {
            background: #fef2f2;
            border-color: #ef4444;
        }

        /* FIX SWEETALERT BUTTON */
        .swal2-confirm {
            padding: 10px 28px !important;
            border-radius: 10px !important;
            font-size: 14px !important;
            font-weight: 600 !important;
        }

        .swal2-actions button {
            min-width: 100px;
        }
    </style>
@endsection

@section('content')
    <div class="card">
        <div class="card-header-custom">
            <div>
                <h5 class="card-title mb-0">Manajemen Koleksi Buku</h5>
                <p class="text-muted small mb-0 mt-1">
                    Total terdapat <strong>{{ $bukus->count() }}</strong> buku terdaftar.
                </p>
            </div>

            <a href="{{ route('buku.create') }}" class="btn btn-add">
                <i class="ti ti-plus me-2"></i> Tambah Buku
            </a>
        </div>

        <div class="table-responsive">
            <table id="datatable" class="table align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Sampul</th>
                        <th>Informasi Buku</th>
                        <th>Lokasi Rak</th>
                        <th>Kategori & Kode</th>
                        <th class="text-center">Stok</th>
                        <th>Kondisi</th>
                        <th class="text-center">Opsi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($bukus as $buku)
                        <tr>
                            <td class="fw-bold text-primary text-center">#{{ $loop->iteration }}</td>

                            <td>
                                <div class="book-cover-wrapper">
                                    <img src="{{ asset('photos/' . $buku->photo) }}" class="img-book">
                                </div>
                            </td>

                            <td>
                                <div class="fw-bold text-dark">{{ $buku->name }}</div>
                                <small class="text-muted">Penulis: <b>{{ $buku->author }}</b></small><br>
                                <small class="text-muted">Terbit: <b
                                        class="text-primary">{{ $buku->release_year }}</b></small>
                            </td>

                            <td>
                                <b>{{ $buku->location ?? 'Belum diatur' }}</b><br>
                                <small class="text-muted">Posisi Rak</small>
                            </td>

                            <td>
                                <span class="badge bg-light-info text-primary">
                                    <i class="ti ti-tag me-1"></i>{{ $buku->category->name }}
                                </span>
                                <div class="mt-1">
                                    <code class="fw-bold text-primary">{{ $buku->unique_code }}</code>
                                </div>
                            </td>

                            <td class="text-center">
                                @if ($buku->stock > 0)
                                    <b>{{ $buku->stock }}</b><br>
                                    <small class="text-success fw-bold">TERSEDIA</small>
                                @else
                                    <b class="text-danger">0</b><br>
                                    <span class="badge bg-light-danger">HABIS</span>
                                @endif
                            </td>

                            <td>
                                @php
                                    $badge =
                                        [
                                            'Baru' => 'bg-light-success',
                                            'Baik' => 'bg-light-info',
                                            'Rusak' => 'bg-light-warning',
                                        ][$buku->condition] ?? 'bg-light-secondary';
                                @endphp
                                <span class="badge-pill {{ $badge }}">{{ $buku->condition }}</span>
                            </td>

                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('buku.edit', $buku->id) }}" class="action-btn btn-edit-soft">
                                        <i class="ti ti-pencil"></i>
                                    </a>

                                    <button class="action-btn btn-delete-soft"
                                        onclick="confirmDelete({{ $buku->id }},'{{ $buku->name }}')">
                                        <i class="ti ti-trash"></i>
                                    </button>

                                    <form id="deleteForm{{ $buku->id }}"
                                        action="{{ route('buku.destroy', $buku->id) }}" method="POST" class="d-none">
                                        @csrf @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                Belum ada koleksi buku.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('js')
    <script>
        $(function() {
            $('#datatable').DataTable({
                responsive: true,
                language: {
                    search: "",
                    searchPlaceholder: "Cari buku, penulis, kategori...",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ buku",
                    paginate: {
                        previous: "<",
                        next: ">"
                    }
                }
            });
        });

        function confirmDelete(id, name) {
            swal({
                title: "Hapus buku?",
                text: "Buku '" + name + "' akan dihapus permanen.",
                icon: "warning",
                buttons: ["Batal", "Hapus"],
                dangerMode: true,
            }).then((ok) => {
                if (ok) document.getElementById('deleteForm' + id).submit();
            });

            Swal.fire({
                icon: 'success',
                title: 'Diperbarui',
                text: 'Informasi buku berhasil diperbarui',
                confirmButtonText: 'OK',
                customClass: {
                    confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
            });
        }
    </script>
@endsection
