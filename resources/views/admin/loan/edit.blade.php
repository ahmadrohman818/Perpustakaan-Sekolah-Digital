@extends('admin.layouts.app')

@section('css')
    {{-- Select2 untuk dropdown yang lebih rapi --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css"
        rel="stylesheet" />

    <style>
        .card-main {
            border-radius: 24px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, .05);
            border: none;
        }

        .card-form-inner {
            background-color: #ffffff;
            border-radius: 18px;
            border: 1px solid #f1f4f9;
        }

        .form-label {
            font-weight: 700;
            color: #4a5568;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .status-dipinjam {
            background: rgba(255, 193, 7, 0.1);
            color: #ffc107;
            border: 1px solid rgba(255, 193, 7, 0.2);
            padding: 8px 15px;
            border-radius: 10px;
        }

        .status-dikembalikan {
            background: rgba(25, 135, 84, 0.1);
            color: #198754;
            border: 1px solid rgba(25, 135, 84, 0.2);
            padding: 8px 15px;
            border-radius: 10px;
        }

        .form-control,
        .form-select {
            border: 1.5px solid #e2e8f0 !important;
            border-radius: 12px !important;
            height: 50px;
        }

        .return-section {
            background-color: #f8fafc;
            border: 1.5px dashed #cbd5e1;
            border-radius: 18px;
            transition: all 0.3s ease;
        }

        .is-late-mode {
            background-color: #fff5f5;
            border-color: #feb2b2;
        }

        .text-denda {
            font-size: 1.5rem;
            color: #dc3545 !important;
            font-weight: 800;
        }

        .info-stock-badge {
            font-size: 0.75rem;
            padding: 5px 10px;
            border-radius: 8px;
            background: #e0e7ff;
            color: #4338ca;
            font-weight: 600;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="card card-main">
            <div class="card-body p-4 p-md-5">

                {{-- Header --}}
                <div class="d-flex justify-content-between align-items-center mb-5">
                    <div>
                        <h4 class="fw-bolder mb-0 text-dark">Kelola Pengembalian Buku</h4>
                        <p class="text-muted small mb-0">No. Transaksi: <span
                                class="fw-bold text-primary">#{{ $loan->id }}</span></p>
                    </div>
                    <div id="status_badge_top"
                        class="{{ $loan->status === 'Dipinjam' ? 'status-dipinjam' : 'status-dikembalikan' }}">
                        <i class="ti {{ $loan->status === 'Dipinjam' ? 'ti-clock' : 'ti-check' }} me-1"></i>
                        <span class="fw-bold text-uppercase" id="status_text_top">{{ $loan->status }}</span>
                    </div>
                </div>

                <form action="{{ route('loan.update', $loan->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Data Tersembunyi untuk Perhitungan JS --}}
                    <input type="hidden" id="deadline_date"
                        value="{{ \Carbon\Carbon::parse($loan->return_date)->format('Y-m-d') }}">

                    <div class="row g-4">
                        {{-- Sisi Kiri: Informasi Peminjam --}}
                        <div class="col-lg-7">
                            <div class="p-4 card-form-inner h-100 shadow-sm border-0 bg-light">
                                <h6 class="fw-bold mb-4 text-primary d-flex align-items-center">
                                    <i class="ti ti-info-circle me-2 fs-5"></i> Detail Peminjaman
                                </h6>

                                <div class="mb-4">
                                    <label class="form-label">Nama Siswa / Peminjam</label>
                                    <select name="user_id" id="user_select" class="form-select" required>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}"
                                                {{ $loan->user_id == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }} [{{ $user->role }}]
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label d-flex justify-content-between">
                                        <span>Buku</span>
                                        <span class="info-stock-badge">Stok Saat Ini: {{ $loan->buku->stock }}</span>
                                    </label>
                                    <select name="buku_id" id="buku_select" class="form-select" required>
                                        @foreach ($bukus as $buku)
                                            <option value="{{ $buku->id }}"
                                                {{ $loan->buku_id == $buku->id ? 'selected' : '' }}>
                                                [{{ $buku->unique_code }}] {{ $buku->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Tanggal Pinjam</label>
                                        <input type="date" name="loan_date" class="form-control bg-white shadow-none"
                                            value="{{ \Carbon\Carbon::parse($loan->loan_date)->format('Y-m-d') }}"
                                            readonly>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label text-danger">Batas Kembali (Deadline)</label>
                                        <input type="date" class="form-control bg-white shadow-none text-danger fw-bold"
                                            value="{{ \Carbon\Carbon::parse($loan->return_date)->format('Y-m-d') }}"
                                            readonly disabled>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Sisi Kanan: Kontrol Pengembalian & Denda --}}
                        <div class="col-lg-5">
                            <div id="return_container" class="p-4 return-section h-100 shadow-sm">
                                <h6 class="fw-bold mb-4 text-success" id="return_header_title">
                                    <i class="ti ti-rotate-clockwise-2 me-2"></i> Konfirmasi Pengembalian
                                </h6>

                                <div class="mb-4">
                                    <label class="form-label">Ubah Status</label>
                                    <select name="status" id="status_select" class="form-select fw-bold"
                                        {{ $loan->status == 'Dikembalikan' ? 'disabled' : '' }} required>
                                        <option value="Dipinjam" {{ $loan->status == 'Dipinjam' ? 'selected' : '' }}>
                                            DIPINJAM (Aktif)</option>
                                        <option value="Dikembalikan"
                                            {{ $loan->status == 'Dikembalikan' ? 'selected' : '' }}>DIKEMBALIKAN (Selesai)
                                        </option>
                                    </select>
                                    @if ($loan->status == 'Dikembalikan')
                                        <small class="text-muted"><i class="ti ti-info-circle me-1"></i> Transaksi ini sudah
                                            selesai (Stok sudah kembali).</small>
                                    @endif
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Tanggal Dikembalikan Nyata</label>
                                    <input type="date" name="actual_return_date" id="actual_return_date"
                                        class="form-control"
                                        value="{{ $loan->actual_return_date ? \Carbon\Carbon::parse($loan->actual_return_date)->format('Y-m-d') : date('Y-m-d') }}"
                                        {{ $loan->status == 'Dikembalikan' ? 'readonly' : '' }}>
                                </div>

                                {{-- Wrapper Denda --}}
                                <div id="fine_wrapper" class="p-3 rounded-4 bg-white border border-danger mb-4"
                                    style="display: none;">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <small class="text-danger fw-bold d-block">PERINGATAN TERLAMBAT</small>
                                            <span id="late_info" class="text-muted small">0 Hari</span>
                                        </div>
                                        <div class="text-end">
                                            <h4 class="text-denda mb-0" id="fine_display">Rp 0</h4>
                                            <input type="hidden" name="fine" id="fine_input_hidden"
                                                value="{{ $loan->fine ?? 0 }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Catatan Tambahan</label>
                                    <textarea name="notes" class="form-control" rows="3" placeholder="Kondisi buku saat kembali..."
                                        {{ $loan->status == 'Dikembalikan' ? 'readonly' : '' }}>{{ $loan->notes }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Footer Button --}}
                    <div class="d-flex justify-content-between mt-5 pt-4 border-top">
                        <a href="{{ route('loan.index') }}" class="btn btn-light px-4 py-2 fw-bold"
                            style="border-radius: 10px;">
                            <i class="ti ti-arrow-left me-1"></i> Kembali
                        </a>
                        @if ($loan->status == 'Dipinjam')
                            <button type="submit" class="btn btn-primary px-5 py-2 fw-bold shadow-sm"
                                style="border-radius: 12px;">
                                <i class="ti ti-device-floppy me-1"></i> Simpan & Update Stok
                            </button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            // Inisialisasi Select2
            $('#user_select, #buku_select').select2({
                theme: 'bootstrap-5'
            });

            const dendaPerHari = 1000; // Ubah nilai ini sesuai kebijakan denda

            function calculateLogic() {
                const deadlineStr = $('#deadline_date').val();
                const actualStr = $('#actual_return_date').val();

                if (!deadlineStr || !actualStr) return;

                const deadline = new Date(deadlineStr);
                const actual = new Date(actualStr);

                deadline.setHours(0, 0, 0, 0);
                actual.setHours(0, 0, 0, 0);

                const diffTime = actual - deadline;
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

                // Reset UI State
                $('#opt_late').remove();
                $('#return_container').removeClass('is-late-mode');
                $('#fine_wrapper').hide();
                $('#fine_input_hidden').val(0);
                $('#return_header_title').removeClass('text-danger').addClass('text-success')
                    .html('<i class="ti ti-rotate-clockwise-2 me-2"></i> Konfirmasi Pengembalian');

                if (diffDays > 0) {
                    // Terdeteksi Terlambat
                    $('#status_select').append('<option id="opt_late" value="Dikembalikan">TERLAMBAT (' + diffDays +
                        ' Hari)</option>');
                    $('#status_select').val('Dikembalikan');

                    $('#return_container').addClass('is-late-mode');
                    $('#return_header_title').removeClass('text-success').addClass('text-danger')
                        .html('<i class="ti ti-alert-triangle me-2"></i> Terdeteksi Terlambat');

                    const totalFine = diffDays * dendaPerHari;
                    $('#fine_wrapper').slideDown();
                    $('#late_info').text(diffDays + " Hari Terlambat");
                    $('#fine_display').text("Rp " + totalFine.toLocaleString('id-ID'));
                    $('#fine_input_hidden').val(totalFine);
                }
            }

            // Jalankan saat ada perubahan tanggal atau status
            $('#actual_return_date, #status_select').on('change', calculateLogic);

            // Jalankan saat halaman pertama kali dibuka
            @if ($loan->status == 'Dipinjam')
                calculateLogic();
            @endif
        });
    </script>
@endsection
