@extends('admin.layouts.app')

@section('css')
    <style>
        .content-container {
            padding-top: 30px;
        }

        .card {
            border-radius: 20px;
            border: none;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.03);
        }

        .user-stat-pill {
            padding: 20px;
            border-radius: 20px;
            background: #fff;
            border: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .bg-soft-primary {
            background: #eef2ff;
            color: #6366f1;
        }

        .bg-soft-success {
            background: #f0fdf4;
            color: #22c55e;
        }

        .bg-soft-info {
            background: #e0f2fe;
            color: #0ea5e9;
        }

        .user-avatar-circle {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #f1f5f9;
            color: #6366f1;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .badge-modern {
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .bg-soft-slate {
            background: #f8fafc;
            color: #64748b;
        }
    </style>
@endsection

@section('content')
    <div class="content-container">

        {{-- Header --}}
        <div class="mb-4 d-flex justify-content-between align-items-center">
            <div>
                <h3 class="fw-bold text-dark mb-1">
                    Manajemen Data {{ $title }}
                </h3>
                <p class="text-muted small mb-0">
                    Kelola daftar pengguna, kelas siswa, dan NIP admin.
                </p>
            </div>

            <a href="{{ route('users.create') }}" class="btn btn-primary shadow-sm" style="border-radius:12px;">
                <i class="ti ti-plus me-1"></i> Tambah User
            </a>
        </div>

        {{-- Statistik --}}
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="user-stat-pill">
                    <div class="stat-icon bg-soft-primary">
                        <i class="ti ti-users"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold">{{ $users->count() }}</h4>
                        <small class="text-muted">Total User</small>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="user-stat-pill">
                    <div class="stat-icon bg-soft-info">
                        <i class="ti ti-school"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold">
                            {{ $users->where('role', 'Siswa')->count() }}
                        </h4>
                        <small class="text-muted">Total Siswa</small>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="user-stat-pill">
                    <div class="stat-icon bg-soft-success">
                        <i class="ti ti-shield-check"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold">
                            {{ $users->where('role', 'Admin')->count() }}
                        </h4>
                        <small class="text-muted">Total Admin</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Table --}}
        <div class="card">
            <div class="table-responsive p-4">
                <table id="datatable" class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Info User</th>
                            <th>Identitas</th>
                            <th>Role</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="user-avatar-circle">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $user->name }}</div>
                                            <small class="text-muted">{{ $user->email }}</small>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <small class="text-muted d-block">
                                        {{ $user->role == 'Admin' ? 'NIP Admin' : 'Kelas Siswa' }}
                                    </small>
                                    <span class="fw-bold">
                                        {{ $user->role == 'Admin' ? $user->nip ?? '-' : $user->kelas ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    <span
                                        class="badge-modern {{ $user->role == 'Admin' ? 'bg-soft-primary' : 'bg-soft-slate' }}">
                                        <i class="ti {{ $user->role == 'Admin' ? 'ti-star' : 'ti-user' }}"></i>
                                        {{ $user->role }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <div class="d-flex gap-2 justify-content-center">
                                        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-sm">
                                            <i class="ti ti-edit"></i>
                                        </a>

                                        <button class="btn btn-danger btn-sm" onclick="confirmDelete({{ $user->id }})">
                                            <i class="ti ti-trash"></i>
                                        </button>

                                        <form id="deleteForm{{ $user->id }}"
                                            action="{{ route('users.destroy', $user->id) }}" method="POST">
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
            @if (session('message'))
                swal({
                    title: "{{ session('title') }}",
                    text: "{{ session('message') }}",
                    icon: "{{ session('status') }}",
                    button: "OK"
                });
            @endif

            $('#datatable').DataTable({
                responsive: true
            });
        });

        function confirmDelete(id) {
            swal({
                title: "Hapus User?",
                text: "Data akan dihapus permanen!",
                icon: "warning",
                buttons: ["Batal", "Ya, Hapus!"],
                dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) {
                    document.getElementById('deleteForm' + id).submit();
                }
            });
        }
    </script>
@endsection
