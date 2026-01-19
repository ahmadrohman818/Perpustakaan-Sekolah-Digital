<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Pinjaman | Skaneda Library</title>

    <link rel="icon" type="image/png" href="{{ asset('template-admin/src/assets/images/logos/favicon.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #fcfdfe;
        }

        .glass-nav {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }

        /* Hero-like Header Gradient */
        .header-soft-gradient {
            background: radial-gradient(circle at top right, #f1f5f9, #ffffff);
        }

        /* Refined Item Card */
        .item-card {
            transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .item-card:hover {
            transform: translateX(12px) scale(1.01);
            box-shadow: 0 20px 40px -15px rgba(30, 64, 175, 0.1);
            border-color: #3b82f6;
        }

        /* Checkout Box Gradient - Match with Hero Section */
        .checkout-box {
            background: radial-gradient(circle at 0% 0%, #1e40af 0%, #1e3a8a 50%, #172554 100%);
        }

        /* Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-up {
            animation: fadeInUp 0.6s ease out forwards;
        }
    </style>
</head>

<body class="text-slate-900 overflow-x-hidden">

    {{-- NAVIGATION --}}
    <nav class="glass-nav sticky top-0 z-50 border-b border-slate-200/40">
        <div class="container mx-auto px-6 md:px-10 py-5 flex justify-between items-center">
            <a href="{{ route('home') }}"
                class="flex items-center text-slate-500 hover:text-blue-600 transition-all font-bold group">
                <div
                    class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center mr-4 group-hover:bg-blue-600 group-hover:text-white transition-all shadow-sm">
                    <i class="fa-solid fa-arrow-left text-sm group-hover:-translate-x-1 transition-transform"></i>
                </div>
                <span
                    class="hidden md:inline text-sm tracking-tight uppercase font-black text-slate-400 group-hover:text-blue-600 transition-colors">Kembali
                    Eksplorasi</span>
            </a>

            {{-- Stepper Progress --}}
            <div class="flex items-center bg-slate-100/50 p-1.5 rounded-2xl border border-slate-200/50">
                <div class="flex items-center px-4 py-2 bg-white rounded-xl shadow-sm border border-slate-200/50">
                    <span
                        class="w-6 h-6 rounded-lg bg-blue-600 text-white text-[10px] flex items-center justify-center font-black">1</span>
                    <span class="ml-3 text-[11px] font-black uppercase tracking-widest text-blue-600">Keranjang</span>
                </div>
                <div class="px-3">
                    <i class="fa-solid fa-chevron-right text-[10px] text-slate-300"></i>
                </div>
                <div class="flex items-center px-4 py-2 opacity-40">
                    <span
                        class="w-6 h-6 rounded-lg bg-slate-300 text-slate-600 text-[10px] flex items-center justify-center font-black">2</span>
                    <span class="ml-3 text-[11px] font-black uppercase tracking-widest text-slate-500">Checkout</span>
                </div>
            </div>

            <div class="w-10 hidden md:block"></div>
        </div>
    </nav>

    <main class="container mx-auto px-6 py-16 max-w-4xl">
        {{-- Header Section --}}
        <div class="mb-12 animate-fade-up">
            <div
                class="inline-flex items-center space-x-2 bg-blue-50 border border-blue-100 px-4 py-1.5 rounded-full mb-4">
                <span class="flex h-2 w-2 rounded-full bg-blue-500 animate-pulse"></span>
                <span class="text-[10px] font-black uppercase tracking-widest text-blue-600">Konfirmasi Pesanan</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 tracking-tighter leading-tight">
                Daftar Pinjaman <span class="text-blue-600">Buku Anda</span>
            </h1>
            <p class="text-slate-500 mt-3 font-medium text-lg">
                Tinjau kembali pilihan Anda sebelum melanjutkan proses peminjaman.
            </p>
        </div>

        @if (count($cart) > 0)
            <div class="grid grid-cols-1 gap-6 animate-fade-up" style="animation-delay: 0.2s">
                @foreach ($cart as $id => $item)
                    <div
                        class="item-card bg-white rounded-[2.5rem] p-5 shadow-sm border border-slate-100 flex flex-row items-center relative overflow-hidden group">

                        {{-- Book Photo --}}
                        <div
                            class="w-28 h-40 md:w-32 md:h-48 flex-shrink-0 overflow-hidden rounded-[1.8rem] shadow-2xl relative z-10 m-1">
                            <img src="{{ $item['photo'] ? asset('photos/' . $item['photo']) : 'https://placehold.co/400x600?text=No+Cover' }}"
                                alt="{{ $item['name'] }}"
                                class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-slate-900/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                            </div>
                        </div>

                        {{-- Info --}}
                        <div class="ml-8 flex-grow relative z-10">
                            <div class="flex items-center mb-3">
                                <span
                                    class="text-[10px] font-black text-blue-600 uppercase tracking-[0.15em] bg-blue-50 px-3 py-1.5 rounded-xl border border-blue-100">
                                    {{ $item['category'] }}
                                </span>
                            </div>

                            <h3
                                class="text-xl md:text-2xl font-extrabold text-slate-900 leading-tight group-hover:text-blue-600 transition-colors line-clamp-1">
                                {{ $item['name'] }}
                            </h3>

                            <div class="mt-4 flex flex-wrap gap-3">
                                <div
                                    class="flex items-center bg-slate-50 px-4 py-2 rounded-2xl border border-slate-100 transition-colors group-hover:bg-white group-hover:border-blue-100">
                                    <i class="fa-solid fa-clock text-blue-500 text-xs mr-2.5"></i>
                                    <span class="text-[11px] font-bold text-slate-600 uppercase tracking-wider">Durasi 7
                                        Hari</span>
                                </div>
                                <div
                                    class="flex items-center bg-slate-50 px-4 py-2 rounded-2xl border border-slate-100">
                                    <i class="fa-solid fa-calendar-check text-emerald-500 text-xs mr-2.5"></i>
                                    <span class="text-[11px] font-bold text-slate-600 uppercase tracking-wider">Tahun:
                                        {{ $item['release_year'] ?? '-' }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Action --}}
                        <div class="ml-4 flex-shrink-0 relative z-10 px-4">
                            <form action="{{ route('cart.remove', $id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-14 h-14 rounded-2xl bg-slate-50 text-slate-400 hover:bg-rose-500 hover:text-white hover:shadow-xl hover:shadow-rose-200 transition-all flex items-center justify-center group/del active:scale-90 border border-slate-100 hover:border-rose-500">
                                    <i
                                        class="fa-solid fa-trash-can text-lg transition-transform group-hover/del:rotate-12"></i>
                                </button>
                            </form>
                        </div>

                        {{-- Decorative Background Icon --}}
                        <i
                            class="fa-solid fa-book absolute -right-6 -bottom-6 text-9xl text-slate-50 group-hover:text-blue-50/50 transition-colors -rotate-12"></i>
                    </div>
                @endforeach

                {{-- Checkout Card --}}
                <div
                    class="mt-10 checkout-box rounded-[3.5rem] p-10 md:p-16 text-white shadow-[0_30px_60px_-15px_rgba(30,64,175,0.3)] relative overflow-hidden group">
                    {{-- Decorative Shapes --}}
                    <div
                        class="absolute top-0 right-0 w-96 h-96 bg-white/10 rounded-full -mr-32 -mt-32 blur-[100px] transition-transform group-hover:scale-125 duration-1000">
                    </div>
                    <div
                        class="absolute bottom-0 left-0 w-64 h-64 bg-blue-400/10 rounded-full -ml-20 -mb-20 blur-[80px]">
                    </div>

                    <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-12">
                        <div class="text-center md:text-left max-w-md">
                            <h2 class="text-4xl font-extrabold mb-5 tracking-tight">Siap Untuk Membaca?</h2>
                            <p class="text-blue-100/80 font-medium text-lg leading-relaxed">
                                Pastikan data sudah benar. Sistem kami akan segera memproses permintaan peminjaman Anda
                                setelah klik tombol di samping.
                            </p>
                        </div>

                        <a href="{{ route('loan.checkout') }}"
                            class="bg-white text-blue-800 px-12 py-6 rounded-[2rem] font-black text-lg hover:shadow-[0_20px_40px_rgba(255,255,255,0.3)] hover:-translate-y-2 transition-all active:scale-95 flex items-center group/btn whitespace-nowrap">
                            Konfirmasi Sekarang
                            <div
                                class="ml-4 w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center group-hover/btn:translate-x-3 transition-transform shadow-lg">
                                <i class="fa-solid fa-arrow-right text-xs"></i>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        @else
            {{-- Empty State (Match Welcome Styling) --}}
            <div
                class="text-center py-32 bg-white rounded-[4rem] border border-slate-100 shadow-2xl shadow-slate-200/50 animate-fade-up">
                <div class="relative w-40 h-40 mx-auto mb-10">
                    <div class="absolute inset-0 bg-blue-100 rounded-full animate-ping opacity-20"></div>
                    <div
                        class="relative w-40 h-40 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-full flex items-center justify-center text-blue-600 shadow-inner">
                        <i class="fa-solid fa-book-open-reader text-6xl"></i>
                    </div>
                </div>
                <h2 class="text-4xl font-extrabold text-slate-900 tracking-tight">Keranjang Anda Kosong</h2>
                <p class="text-slate-500 mt-4 mb-12 max-w-sm mx-auto font-medium text-lg leading-relaxed">
                    Petualangan baru menanti Anda. Jelajahi ribuan koleksi buku kami sekarang!
                </p>
                <a href="{{ route('home') }}"
                    class="inline-flex items-center bg-blue-600 text-white px-12 py-5 rounded-2xl font-black text-sm uppercase tracking-widest hover:bg-blue-700 hover:shadow-[0_20px_40px_rgba(37,99,235,0.3)] hover:-translate-y-1 transition-all active:scale-95 group">
                    <i class="fa-solid fa-magnifying-glass mr-4 group-hover:rotate-12 transition-transform"></i>
                    Mulai Cari Buku
                </a>
            </div>
        @endif
    </main>

    <footer class="py-16 text-center">
        <div
            class="inline-flex items-center space-x-3 px-6 py-3 bg-white rounded-full border border-slate-100 shadow-sm">
            <span class="w-2.5 h-2.5 rounded-full bg-blue-500 shadow-[0_0_10px_rgba(59,130,246,0.8)]"></span>
            <p class="text-[11px] font-black text-slate-400 uppercase tracking-[0.3em]">Skaneda Digital Library •
                {{ date('Y') }}</p>
        </div>
    </footer>

</body>

</html>
