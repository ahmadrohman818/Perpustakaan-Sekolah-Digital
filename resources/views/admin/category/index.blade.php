@extends('admin.layouts.app')

@section('css')
    <style>
        /* ================= GLOBAL ================= */
        .card {
            border-radius: 20px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .04);
            overflow: hidden;
        }

        /* ================= HEADER ================= */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        /* ================= STATS ================= */
        .stat-pill {
            padding: 20px;
            border-radius: 20px;
            background: #fff;
            border: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            gap: 15px;
            width: 100%;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.02);
            transition: transform 0.3s ease;
        }

        .stat-pill:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            background: #eef2ff;
            color: #6366f1;
        }

        /* ================= TABLE ================= */
        .table {
            border-collapse: separate;
            border-spacing: 0 12px;
        }

        .table thead th {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #94a3b8;
            border: none;
            padding: 0 20px;
        }

        table.dataTable tbody tr {
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .02);
            transition: all .2s ease;
        }

        table.dataTable tbody tr:hover {
            background-color: #f8faff !important;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        table.dataTable tbody td {
            padding: 18px 20px;
            border: none;
            color: #475569;
        }

        table.dataTable tbody tr td:first-child {
            border-radius: 15px 0 0 15px;
        }

        table.dataTable tbody tr td:last-child {
            border-radius: 0 15px 15px 0;
        }

        /* ================= ACTION ================= */
        .action-btn {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            border: none;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-edit {
            background: #fff8e1;
            color: #ffc107;
            border: 1px solid #ffecb3;
        }

        .btn-edit:hover {
            background: #ffc107 !important;
            color: #fff !important;
        }

        .btn-delete {
            background: #fff1f2;
            color: #f43f5e;
            border: 1px solid #ffe4e6;
        }

        .btn-delete:hover {
            background: #f43f5e !important;
            color: #fff !important;
        }

        /* ================= DATATABLE ================= */
        .dataTables_filter input {
            border-radius: 12px;
            padding: 8px 16px;
            border: 1.5px solid #e2e8f0;
            transition: all .3s;
            outline: none;
        }
    </style>
@endsection

@section('content')
    <div class="mb-4">
        <div class="page-header">
            <div>
                <h3 class="fw-bold text-dark mb-1">
                    Manajemen {{ $title }} Buku
                </h3>
                <p class="text-muted small mb-0">
                    Atur pengelompokan buku berdasarkan genre atau topik yang tersedia.
                </p>
            </div>

            <a href="{{ route('category.create') }}" class="btn btn-primary px-4 py-2 shadow-sm"
                style="border-radius:12px; font-weight:700;">
                <i class="ti ti-plus me-1"></i>
                Tambah Kategori
            </a>
        </div>
    </div>

    {{-- ================= STATS ================= --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="stat-pill">
                <div class="stat-icon">
                    <i class="ti ti-tags"></i>
                </div>
                <div>
                    <h4 class="mb-0 fw-bold">{{ $categories->count() }}</h4>
                    <small class="text-muted">Total Kategori</small>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= TABLE ================= --}}
    <div class="card">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table id="datatable" class="table align-middle">
                    <thead>
                        <tr>
                            <th width="10%">No</th>
                            <th>Nama Kategori Buku</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td class="fw-bold text-primary">
                                    #{{ $loop->iteration }}
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="bg-soft-primary p-2 rounded-3 d-inline-flex">
                                            <i class="ti ti-bookmark fs-5"></i>
                                        </div>
                                        <span class="fw-semibold text-dark fs-4">
                                            {{ $category->name }}
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex gap-2 justify-content-center">
                                        <a href="{{ route('category.edit', $category->id) }}" class="action-btn btn-edit"
                                            title="Edit">
                                            <i class="ti ti-edit fs-5"></i>
                                        </a>

                                        <button type="button" class="action-btn btn-delete"
                                            onclick="confirmDelete({{ $category->id }})" title="Hapus">
                                            <i class="ti ti-trash fs-5"></i>
                                        </button>

                                        <form id="deleteForm{{ $category->id }}"
                                            action="{{ route('category.destroy', $category->id) }}" method="POST"
                                            class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        $(document).ready(function() {
            $('#datatable').DataTable({
                responsive: true,
                language: {
                    search: "",
                    searchPlaceholder: "Cari kategori...",
                    paginate: {
                        previous: "<i class='ti ti-chevron-left'></i>",
                        next: "<i class='ti ti-chevron-right'></i>"
                    },
                    emptyTable: "Belum ada kategori buku.",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                }
            });

            @if (session('status'))
                swal({
                    title: "{{ session('title') }}",
                    text: "{{ session('message') }}",
                    icon: "{{ session('status') == 'danger' ? 'error' : session('status') }}",
                    button: "OK",
                    timer: 3000
                });
            @endif
        });

        function confirmDelete(id) {
            swal({
                title: "Hapus Kategori?",
                text: "Kategori yang dihapus mungkin memengaruhi data buku yang terkait.",
                icon: "warning",
                buttons: {
                    cancel: "Batal",
                    confirm: {
                        text: "Ya, Hapus!",
                        className: "btn-danger"
                    }
                },
                dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) {
                    document.getElementById('deleteForm' + id).submit();
                }
            });
        }
    </script>
@endsection
