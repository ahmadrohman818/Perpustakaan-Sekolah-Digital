<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skaneda Library | Digital Portal</title>

    <link rel="icon" type="image/png" href="{{ asset('template-admin/src/assets/images/logos/favicon.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            scroll-behavior: smooth;
            background-color: #fcfdfe;
        }

        .glass-nav {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }

        .hero-gradient {
            background: radial-gradient(circle at 0% 0%, #1e40af 0%, #1e3a8a 50%, #172554 100%);
        }

        .card-shadow {
            transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .card-shadow:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px -15px rgba(30, 64, 175, 0.15);
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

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
            animation: fadeInUp 0.8s ease-out forwards;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .floating {
            animation: float 4s ease-in-out infinite;
        }

        /* =============================================
           CUSTOM PAGINATION STYLE (PENCANTIK)
           ============================================= */
        .pagination-wrapper nav {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: white;
            padding: 12px;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            border: 1px solid #f1f5f9;
        }

        /* Sembunyikan text "Showing..." bawaan Tailwind */
        .pagination-wrapper nav div:first-child {
            display: none;
        }

        /* Styling Angka dan Button */
        .pagination-wrapper a,
        .pagination-wrapper span {
            display: flex !important;
            align-items: center;
            justify-content: center;
            min-width: 42px;
            height: 42px;
            border-radius: 12px !important;
            font-weight: 700 !important;
            font-size: 14px !important;
            transition: all 0.3s ease;
            border: 1px solid transparent !important;
            padding: 0 !important;
            /* Reset padding asli agar lingkaran sempurna */
            margin: 0 2px;
        }

        /* Halaman Aktif */
        .pagination-wrapper span[aria-current="page"] span {
            background-color: #2563eb !important;
            color: white !important;
            border-color: #2563eb !important;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        /* Link Biasa (Hover Effect) */
        .pagination-wrapper a {
            background-color: #f8fafc !important;
            color: #64748b !important;
        }

        .pagination-wrapper a:hover {
            background-color: #eff6ff !important;
            color: #2563eb !important;
            border-color: #dbeafe !important;
            transform: translateY(-2px);
        }

        /* Link Disabled */
        .pagination-wrapper span[aria-disabled="true"] span {
            background-color: #f1f5f9 !important;
            color: #cbd5e1 !important;
            cursor: not-allowed;
        }

        /* Memperkecil Icon Panah */
        .pagination-wrapper svg {
            width: 18px;
            height: 18px;
        }
    </style>
</head>

<body class="text-slate-900 overflow-x-hidden">

    {{-- NAVIGATION --}}
    <nav class="glass-nav sticky top-0 z-50 border-b border-slate-200/40">
        <div class="container mx-auto px-4 md:px-10 py-4 flex justify-between items-center">
            <a href="{{ route('home') }}" class="transition-transform hover:scale-105">
                <img src="{{ asset('template-admin/src/assets/images/logos/logo.png') }}" alt="Logo"
                    class="h-10 w-auto">
            </a>

            <div class="hidden lg:flex items-center space-x-10">
                <a href="{{ route('home') }}"
                    class="text-sm font-bold text-blue-600 border-b-2 border-blue-600 pb-1">Beranda</a>
                <div class="relative group">
                    <button type="button"
                        class="flex items-center text-sm font-semibold text-slate-600 group-hover:text-blue-600 transition-colors py-2">
                        Kategori
                        <i
                            class="fa-solid fa-chevron-down ml-2 text-[10px] group-hover:rotate-180 transition-transform"></i>
                    </button>

                    <div
                        class="absolute invisible opacity-0 group-hover:visible group-hover:opacity-100 bg-white border border-slate-100 shadow-2xl rounded-2xl py-3 w-64 mt-2 -left-4 transition-all duration-300 z-[100] animate-fade-up">
                        <div class="absolute -top-4 left-0 w-full h-4 bg-transparent"></div>
                        @foreach ($categories as $cat)
                            <a href="{{ route('home', ['category' => $cat->id]) }}"
                                class="block px-6 py-3 text-sm text-slate-600 hover:bg-blue-50 hover:text-blue-700 border-l-4 border-transparent hover:border-blue-600 transition-all">
                                {{ $cat->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="flex items-center space-x-4">
                @auth
                    @php
                        $activeLoansCount = \App\Models\Loan::where('user_id', Auth::id())
                            ->whereIn('status', ['Pending', 'Dipinjam'])
                            ->count();
                    @endphp
                    <a href="{{ route('user.loan.index') }}"
                        class="relative p-2.5 bg-slate-100/50 hover:bg-blue-50 text-slate-600 rounded-xl transition-all">
                        <i class="fa-solid fa-bell-concierge text-xl"></i>
                        @if ($activeLoansCount > 0)
                            <span class="absolute -top-1 -right-1 flex h-5 w-5">
                                <span
                                    class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                                <span
                                    class="relative inline-flex rounded-full h-5 w-5 bg-rose-500 text-[10px] text-white items-center justify-center font-bold border-2 border-white">{{ $activeLoansCount }}</span>
                            </span>
                        @endif
                    </a>
                    <div
                        class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-600 to-indigo-700 flex items-center justify-center text-white font-bold shadow-lg overflow-hidden">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                @else
                    <a href="{{ route('login') }}"
                        class="text-sm font-bold text-slate-600 hover:text-blue-600 transition">Masuk</a>
                    <a href="{{ route('register') }}"
                        class="bg-blue-600 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-blue-200 hover:bg-blue-700 transition-all">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- HERO SECTION --}}
    <header class="relative hero-gradient pt-20 pb-28 px-6 overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-full pointer-events-none">
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-blue-500/20 rounded-full blur-[120px] floating"></div>
            <div class="absolute top-1/2 -right-24 w-80 h-80 bg-indigo-500/20 rounded-full blur-[100px] floating"
                style="animation-delay: 2s"></div>
        </div>

        <div class="relative container mx-auto text-center z-10 animate-fade-up">
            <div
                class="inline-flex items-center space-x-3 bg-white/10 border border-white/20 px-4 py-1.5 rounded-full mb-8">
                <span class="flex h-2 w-2 rounded-full bg-blue-400 shadow-[0_0_10px_rgba(96,165,250,0.8)]"></span>
                <span class="text-[10px] font-bold uppercase tracking-widest text-white/90">Skaneda Digital
                    Library</span>
            </div>
            <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-8 leading-tight">
                Temukan Pengetahuan <br> <span class="text-blue-300">Tanpa Batas</span>
            </h1>

            <div class="max-w-2xl mx-auto">
                <form action="{{ route('home') }}" method="GET" class="relative group">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari judul buku..."
                        class="w-full pl-14 pr-32 py-5 rounded-2xl border-none shadow-2xl focus:ring-4 focus:ring-blue-500/20 text-slate-800 transition-all">
                    <div class="absolute left-5 top-1/2 -translate-y-1/2 text-blue-600">
                        <i class="fa-solid fa-magnifying-glass text-xl"></i>
                    </div>
                    <button type="submit"
                        class="absolute right-2.5 top-2.5 bottom-2.5 bg-blue-600 text-white px-8 rounded-1.5xl font-bold hover:bg-blue-700 transition-all">Cari</button>
                </form>
            </div>
        </div>
    </header>

    {{-- QUICK FILTER --}}
    <div class="container mx-auto px-4 -mt-8 relative z-20">
        <div
            class="bg-white p-3 rounded-3xl shadow-xl border border-slate-100 flex items-center space-x-3 overflow-x-auto no-scrollbar">
            <a href="{{ route('home') }}"
                class="px-6 py-3 rounded-xl {{ !request('category') ? 'bg-blue-600 text-white shadow-md' : 'bg-slate-50 text-slate-600 hover:bg-slate-100' }} text-sm font-bold transition-all shrink-0">Semua</a>
            @foreach ($categories as $cat)
                <a href="{{ route('home', ['category' => $cat->id]) }}"
                    class="px-6 py-3 rounded-xl {{ request('category') == $cat->id ? 'bg-blue-600 text-white shadow-md' : 'bg-slate-50 text-slate-600 hover:bg-slate-100' }} text-sm font-bold transition-all shrink-0">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>
    </div>

    <main class="container mx-auto px-6 md:px-12 py-16">
        {{-- SECTION 1: TRENDING --}}
        @if (!request('search') && !request('category'))
            <section class="mb-20">
                <div class="flex justify-between items-end mb-8">
                    <div>
                        <h3 class="text-2xl font-extrabold text-slate-900 mb-1">Populer Minggu Ini</h3>
                        <div class="w-12 h-1 bg-blue-600 rounded-full"></div>
                    </div>
                </div>

                <div class="flex space-x-6 overflow-x-auto no-scrollbar pb-6 scroll-smooth">
                    @foreach ($bukus->take(5) as $buku)
                        <div
                            class="min-w-[240px] md:min-w-[280px] bg-white rounded-3xl p-3 border border-slate-100 card-shadow">
                            <div class="relative aspect-[3/4] overflow-hidden rounded-2xl mb-4">
                                <img src="{{ $buku->photo ? asset('photos/' . $buku->photo) : 'https://placehold.co/400x600' }}"
                                    class="w-full h-full object-cover">
                            </div>
                            <h4 class="font-bold text-slate-800 line-clamp-1 text-sm">{{ $buku->name }}</h4>
                            <p class="text-[10px] text-blue-600 font-bold uppercase mt-1">
                                {{ $buku->category->name ?? 'Umum' }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- SECTION 2: KOLEKSI UTAMA (GRID) --}}
        <section id="koleksi">
            <div class="flex items-center justify-between mb-10">
                <h3 class="text-2xl font-extrabold text-slate-900">
                    {{ request('search') ? 'Hasil Pencarian' : 'Semua Koleksi' }}
                </h3>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 md:gap-10">
                @foreach ($bukus as $buku)
                    <div
                        class="group bg-white rounded-[2.5rem] overflow-hidden card-shadow border border-slate-100 flex flex-col">
                        <div class="relative aspect-[3/4.2] overflow-hidden m-2 rounded-[2rem]">
                            <img src="{{ $buku->photo ? asset('photos/' . $buku->photo) : 'https://placehold.co/400x600' }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute top-3 left-3">
                                <span
                                    class="px-3 py-1 text-[9px] font-black uppercase rounded-lg {{ $buku->stock > 0 ? 'bg-emerald-500 text-white' : 'bg-rose-500 text-white' }}">
                                    {{ $buku->stock > 0 ? 'Tersedia' : 'Habis' }}
                                </span>
                            </div>
                        </div>

                        <div class="px-5 pb-6 pt-2 flex flex-col flex-grow">
                            <span
                                class="text-[10px] font-bold text-blue-600 uppercase mb-1">{{ $buku->category->name ?? 'Umum' }}</span>
                            <h4 class="text-base font-bold text-slate-900 leading-tight mb-4 line-clamp-2 h-10">
                                {{ $buku->name }}</h4>

                            @if ($buku->stock > 0)
                                @auth
                                    <form action="{{ route('cart.add', $buku->id) }}" method="POST" class="mt-auto">
                                        @csrf
                                        <button type="submit"
                                            class="w-full bg-slate-900 text-white py-3 rounded-xl text-xs font-bold hover:bg-blue-600 transition-all flex items-center justify-center space-x-2">
                                            <i class="fa-solid fa-plus text-[10px]"></i>
                                            <span>Pinjam</span>
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}"
                                        class="mt-auto block text-center bg-slate-100 text-slate-600 py-3 rounded-xl text-xs font-bold">Login</a>
                                @endauth
                            @else
                                <button disabled
                                    class="mt-auto w-full bg-slate-50 text-slate-300 py-3 rounded-xl text-xs font-bold cursor-not-allowed border border-slate-100">STOK
                                    HABIS</button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- PAGINATION FITUR --}}
            <div class="mt-16 pagination-wrapper">
                {{ $bukus->links() }}
            </div>

        </section>
    </main>

    {{-- FOOTER --}}
    <footer class="bg-[#050a18] text-white pt-20 pb-10 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-[400px] h-[400px] bg-blue-600/5 rounded-full blur-[100px]"></div>
        <div class="container mx-auto px-6 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16 border-b border-white/5 pb-16">
                <div class="col-span-1 md:col-span-1">
                    <img src="{{ asset('template-admin/src/assets/images/logos/logo.png') }}"
                        class="h-10 mb-6 brightness-0 invert opacity-80">
                    <p class="text-slate-400 text-sm leading-relaxed mb-6">Pusat literasi digital SMKN 2 Mojokerto.
                        Akses buku favoritmu kapan saja dan di mana saja dengan mudah.</p>
                </div>
                <div>
                    <h4 class="text-sm font-bold uppercase tracking-widest mb-6 text-blue-400">Tautan</h4>
                    <ul class="space-y-4 text-slate-400 text-sm font-medium">
                        <li><a href="#" class="hover:text-white transition">Koleksi Terbaru</a></li>
                        <li><a href="#" class="hover:text-white transition">Kategori Populer</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-sm font-bold uppercase tracking-widest mb-6 text-blue-400">Bantuan</h4>
                    <ul class="space-y-4 text-slate-400 text-sm font-medium">
                        <li><a href="#" class="hover:text-white transition">Panduan Pinjam</a></li>
                        <li><a href="#" class="hover:text-white transition">Hubungi Admin</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-sm font-bold uppercase tracking-widest mb-6 text-blue-400">Lokasi</h4>
                    <div class="bg-white/5 p-5 rounded-2xl border border-white/10">
                        <p class="text-xs text-slate-200 mb-2 font-bold"><i class="fa-solid fa-location-dot mr-2"></i>
                            SMKN 2 Mojokerto</p>
                        <p class="text-[11px] text-slate-400 leading-relaxed"> Jl. Raya Pulorejo, Mergelo, Pulorejo,
                            Kec. Prajurit Kulon, Kota Mojokerto, Jawa Timur 61325, Indonesia.</p>
                    </div>
                </div>
            </div>
            <div
                class="flex flex-col md:flex-row justify-between items-center text-slate-500 text-[10px] font-bold uppercase tracking-widest">
                <p>© {{ date('Y') }} Skaneda Digital Library. Made with ❤️ for Education.</p>
                <p class="mt-2 md:mt-0">Versi 2.1.0</p>
            </div>
        </div>
    </footer>

    {{-- FLOATING CART --}}
    @auth
        @if (session('cart') && count(session('cart')) > 0)
            <div class="fixed bottom-8 right-8 z-[60]">
                <a href="{{ route('cart.index') }}"
                    class="flex items-center bg-blue-600 text-white px-6 py-4 rounded-2xl shadow-2xl hover:bg-blue-700 hover:-translate-y-1 transition-all group">
                    <div class="relative mr-3">
                        <i class="fa-solid fa-shopping-bag text-xl"></i>
                        <span
                            class="absolute -top-3 -right-3 bg-rose-500 text-white text-[10px] font-black h-5 w-5 rounded-full flex items-center justify-center border-2 border-blue-600">
                            {{ count(session('cart')) }}
                        </span>
                    </div>
                    <span class="font-bold text-xs uppercase tracking-wider">Konfirmasi Pinjaman</span>
                </a>
            </div>
        @endif
    @endauth

</body>

</html>
