@extends('admin.layouts.app')

@section('css')
    {{-- Select2 CSS --}}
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
            transition: all 0.3s ease;
        }

        .card-form-inner:hover {
            border-color: #5d87ff;
        }

        .form-label {
            font-weight: 700;
            color: #4a5568;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 10px;
        }

        /* Customize Select2 */
        .select2-container--bootstrap-5 .select2-selection {
            border-radius: 12px;
            min-height: 55px;
            padding-top: 12px;
            border: 1.5px solid #e2e8f0;
            background-color: #fbfcfe;
        }

        .input-group-text {
            background-color: #fbfcfe;
            border-radius: 12px 0 0 12px !important;
            border: 1.5px solid #e2e8f0;
            border-right: none;
            color: #5d87ff;
            padding: 0 15px;
        }

        .input-with-icon {
            border: 1.5px solid #e2e8f0 !important;
            border-left: none !important;
            border-radius: 0 12px 12px 0 !important;
            height: 55px;
            background-color: #fbfcfe;
        }

        .summary-box {
            background: #f8fafd;
            border-radius: 15px;
            padding: 20px;
            border-left: 5px solid #5d87ff;
        }

        .btn-save {
            background: linear-gradient(135deg, #5d87ff 0%, #4e73df 100%);
            border: none;
            border-radius: 12px;
            padding: 12px 30px;
            font-weight: 700;
            color: white;
            box-shadow: 0 6px 20px rgba(93, 135, 255, .3);
            transition: all 0.3s;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(93, 135, 255, .4);
            color: white;
        }

        .btn-back {
            border-radius: 12px;
            padding: 12px 25px;
            font-weight: 700;
            background: #f1f5f9;
            color: #475569;
            border: none;
        }

        /* Stock Badge Styles */
        .stock-out {
            color: #ef4444;
            font-weight: bold;
        }

        .stock-available {
            color: #10b981;
            font-weight: bold;
        }
    </style>
@endsection

@section('content')
    <div class="card card-main">
        <div class="card-body p-4 p-md-5">

            {{-- Header --}}
            <div class="d-flex align-items-center gap-4 mb-5">
                <div class="bg-primary text-white p-3 rounded-4 shadow-sm">
                    <i class="ti ti-bookmark-plus fs-8"></i>
                </div>
                <div>
                    <h3 class="fw-bolder mb-0 text-dark">Input Peminjaman Baru</h3>
                    <p class="text-muted mb-0 small">Sistem akan otomatis memotong stok buku saat transaksi berhasil.</p>
                </div>
            </div>

            <form action="{{ route('loan.store') }}" method="POST">
                @csrf

                <div class="row g-4">
                    {{-- Sisi Kiri: Pilihan Data --}}
                    <div class="col-lg-7">
                        <div class="p-4 card-form-inner shadow-sm h-100">
                            {{-- Nama Peminjam --}}
                            <div class="mb-4">
                                <label class="form-label">Anggota / Peminjam</label>
                                <select name="user_id" id="user_select"
                                    class="form-select @error('user_id') is-invalid @enderror" required>
                                    <option value=""></option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}"
                                            {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }} — [{{ $user->role }}]
                                        </option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Pilih Buku dengan Info Stok --}}
                            <div class="mb-0">
                                <label class="form-label">Buku yang Dipinjam</label>
                                <select name="buku_id" id="buku_select"
                                    class="form-select @error('buku_id') is-invalid @enderror" required>
                                    <option value=""></option>
                                    @foreach ($bukus as $buku)
                                        <option value="{{ $buku->id }}"
                                            {{ old('buku_id') == $buku->id ? 'selected' : '' }}
                                            {{ $buku->stock <= 0 ? 'disabled' : '' }}>
                                            {{ $buku->name }} — [{{ $buku->unique_code }}]
                                            ({{ $buku->stock > 0 ? 'Tersedia: ' . $buku->stock : 'STOK HABIS' }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('buku_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                {{-- Warning Stok Tipis --}}
                                <div id="stock_warning" class="mt-3 d-none">
                                    <div class="alert alert-warning d-flex align-items-center border-0"
                                        style="border-radius: 12px; background-color: #fff8eb;">
                                        <i class="ti ti-alert-triangle fs-5 me-2 text-warning"></i>
                                        <span class="small fw-bold text-warning">Peringatan: Stok buku ini tersisa 1 unit
                                            lagi!</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Sisi Kanan: Penjadwalan & Ringkasan --}}
                    <div class="col-lg-5">
                        <div class="p-4 border rounded-4 bg-light shadow-sm h-100">
                            <h6 class="fw-bold mb-4 text-dark"><i class="ti ti-calendar-time me-2 text-primary"></i>
                                Penjadwalan</h6>

                            {{-- Tanggal Pinjam --}}
                            <div class="mb-4">
                                <label class="form-label">Tanggal Mulai Pinjam</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="ti ti-calendar"></i></span>
                                    <input type="date" name="loan_date" id="loan_date"
                                        class="form-control input-with-icon @error('loan_date') is-invalid @enderror"
                                        value="{{ old('loan_date', date('Y-m-d')) }}" required>
                                </div>
                                @error('loan_date')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Info Deadline Dinamis --}}
                            <div class="summary-box">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted small">Tenggat Pengembalian:</span>
                                    <span class="fw-bold text-danger" id="deadline_preview">-</span>
                                </div>
                                <hr class="my-2" style="border-top: 1px dashed #cbd5e1;">
                                <div class="small text-dark">
                                    <i class="ti ti-info-circle text-primary me-1"></i>
                                    Durasi pinjam standar adalah <b>7 hari kalender</b>.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="d-flex justify-content-between align-items-center mt-5 pt-4 border-top">
                    <a href="{{ route('loan.index') }}" class="btn btn-back">
                        <i class="ti ti-arrow-left me-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-save px-5" id="btn_submit">
                        <i class="ti ti-circle-check me-1"></i> Finalisasi & Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('js')
    {{-- Select2 JS --}}
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            // 1. Inisialisasi Select2 untuk User
            $('#user_select').select2({
                theme: 'bootstrap-5',
                placeholder: "Pilih Nama Anggota...",
                allowClear: true
            });

            // 2. Inisialisasi Select2 untuk Buku dengan Custom Formatter
            $('#buku_select').select2({
                theme: 'bootstrap-5',
                placeholder: "Cari Judul atau Kode Buku...",
                allowClear: true,
                templateResult: formatBukuDisplay
            });

            function formatBukuDisplay(state) {
                if (!state.id) return state.text;

                // Jika stok habis (opsi disabled)
                if (state.text.includes('STOK HABIS')) {
                    return $('<span class="text-danger opacity-50"><i class="ti ti-circle-x me-2"></i>' + state
                        .text + '</span>');
                }

                return $('<span><i class="ti ti-book me-2 text-primary"></i>' + state.text + '</span>');
            }

            // 3. Logika Kalkulasi Deadline (7 Hari)
            function calculateDeadline() {
                const loanDateVal = $('#loan_date').val();
                if (loanDateVal) {
                    let date = new Date(loanDateVal);
                    date.setDate(date.getDate() + 7);

                    const options = {
                        weekday: 'long',
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric'
                    };
                    $('#deadline_preview').text(date.toLocaleDateString('id-ID', options));
                }
            }

            // 4. Logika Deteksi Stok Tipis (Warning jika stok = 1)
            $('#buku_select').on('change', function() {
                const selectedText = $(this).find('option:selected').text();
                if (selectedText.includes('Tersedia: 1')) {
                    $('#stock_warning').hide().removeClass('d-none').fadeIn();
                } else {
                    $('#stock_warning').fadeOut();
                }
            });

            // Jalankan fungsi saat load pertama kali
            calculateDeadline();
            $('#loan_date').on('change', calculateDeadline);
        });
    </script>
@endsection
