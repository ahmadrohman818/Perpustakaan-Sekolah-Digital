<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pinjaman | Skaneda Library</title>

    <link rel="icon" type="image/png" href="{{ asset('template-admin/src/assets/images/logos/favicon.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #fcfdfe;
        }

        .receipt-container {
            position: relative;
            background: white;
            border-radius: 3.5rem;
            box-shadow: 0 50px 100px -20px rgba(30, 64, 175, 0.08);
        }

        /* Decorative "Sticker" or Cut effect */
        .receipt-cut {
            position: relative;
        }

        .receipt-cut::before,
        .receipt-cut::after {
            content: '';
            position: absolute;
            bottom: -15px;
            width: 30px;
            height: 30px;
            background: #fcfdfe;
            /* Match body background */
            border-radius: 50%;
            z-index: 10;
        }

        .receipt-cut::before {
            left: -15px;
        }

        .receipt-cut::after {
            right: -15px;
        }

        .dashed-line {
            background-image: linear-gradient(to right, #cbd5e1 40%, rgba(255, 255, 255, 0) 0%);
            background-position: bottom;
            background-size: 15px 2px;
            background-repeat: repeat-x;
            height: 2px;
        }

        .premium-gradient-btn {
            background: radial-gradient(circle at 0% 0%, #1e40af 0%, #1e3a8a 50%, #172554 100%);
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-slide {
            animation: slideIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
</head>

<body class="antialiased text-slate-900 overflow-x-hidden">

    <div class="container mx-auto px-6 py-12 max-w-2xl min-h-screen flex flex-col justify-center">

        {{-- Navigation Header --}}
        <div class="flex items-center justify-between mb-10 animate-slide" style="animation-delay: 0.1s">
            <a href="{{ route('cart.index') }}"
                class="group flex items-center text-slate-500 hover:text-blue-600 transition-all font-bold">
                <div
                    class="w-10 h-10 rounded-xl bg-white shadow-sm border border-slate-100 flex items-center justify-center mr-4 group-hover:bg-blue-600 group-hover:text-white group-hover:border-blue-600 transition-all">
                    <i class="fa-solid fa-arrow-left text-xs group-hover:-translate-x-1 transition-transform"></i>
                </div>
                <span class="text-xs font-black uppercase tracking-[0.15em]">Kembali</span>
            </a>
            <div class="flex items-center space-x-2 bg-blue-50 border border-blue-100/50 px-5 py-2 rounded-full">
                <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
                <span class="text-[10px] font-black uppercase tracking-widest text-blue-600">Step 2: Checkout</span>
            </div>
        </div>

        {{-- Main Receipt Card --}}
        <div class="receipt-container border border-slate-100/80 animate-slide" style="animation-delay: 0.2s">

            {{-- Receipt Header / User Info --}}
            <div
                class="p-10 pb-8 flex flex-col md:flex-row md:items-center justify-between gap-6 border-b border-slate-50">
                <div class="flex items-center">
                    <div
                        class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-blue-700 to-indigo-500 flex items-center justify-center text-white shadow-xl shadow-blue-200">
                        <span class="font-black text-xl">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                    </div>
                    <div class="ml-5">
                        <p class="text-[10px] font-black text-blue-600 uppercase tracking-widest leading-none mb-1.5">
                            Identitas Peminjam</p>
                        <h3 class="font-extrabold text-slate-900 text-lg leading-none tracking-tight">
                            {{ Auth::user()->name }}</h3>
                    </div>
                </div>
                <div class="md:text-right">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none mb-1.5">
                        Tanggal Terbit</p>
                    <h3 class="font-extrabold text-slate-900 text-lg leading-none tracking-tight">{{ date('d F Y') }}
                    </h3>
                </div>
            </div>

            {{-- Body Content --}}
            <div class="p-10 receipt-cut">
                {{-- List Buku --}}
                <div class="space-y-5 mb-10">
                    <div class="flex items-center justify-between mb-6 px-1">
                        <h4 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em]">Ringkasan Koleksi</h4>
                        <span
                            class="px-3 py-1 bg-slate-900 text-white text-[10px] rounded-lg font-black">{{ count($cart) }}
                            BUKU</span>
                    </div>

                    @foreach ($cart as $id => $item)
                        <div
                            class="flex items-center p-5 bg-slate-50/50 rounded-[2rem] border border-slate-100 group transition-all hover:bg-white hover:border-blue-100 hover:shadow-xl hover:shadow-blue-50">
                            <div
                                class="w-16 h-24 flex-shrink-0 overflow-hidden rounded-2xl shadow-md border-2 border-white">
                                <img src="{{ $item['photo'] ? asset('photos/' . $item['photo']) : 'https://placehold.co/400x600?text=No+Cover' }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            </div>
                            <div class="ml-6 flex-grow">
                                <span
                                    class="text-[9px] font-black text-blue-600 uppercase tracking-widest">{{ $item['category'] }}</span>
                                <h4
                                    class="font-extrabold text-slate-800 text-base leading-tight mt-0.5 line-clamp-1 group-hover:text-blue-600 transition-colors">
                                    {{ $item['name'] }}
                                </h4>
                                <div class="flex items-center mt-2 space-x-4">
                                    <div class="flex items-center text-slate-400">
                                        <i class="fa-solid fa-calendar-check text-[10px] mr-2 text-slate-300"></i>
                                        <span
                                            class="text-[11px] font-bold text-slate-500 uppercase">{{ $item['release_year'] ?? '-' }}</span>
                                    </div>
                                    <div class="flex items-center text-slate-400">
                                        <i class="fa-solid fa-clock text-[10px] mr-2 text-slate-300"></i>
                                        <span class="text-[11px] font-bold text-slate-500 uppercase">7 Hari</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="dashed-line mb-10"></div>

                {{-- Key Information Cards --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-10">
                    <div
                        class="p-5 rounded-3xl bg-indigo-50 border border-indigo-100 flex items-center group hover:bg-white transition-colors">
                        <div
                            class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center mr-4 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                            <i class="fa-solid fa-calendar-day text-sm"></i>
                        </div>
                        <div>
                            <p class="text-[9px] font-black text-indigo-400 uppercase tracking-widest mb-0.5">Masa
                                Pinjam</p>
                            <p class="text-sm font-black text-indigo-900 leading-none">7 Hari Kerja</p>
                        </div>
                    </div>
                    <div
                        class="p-5 rounded-3xl bg-amber-50 border border-amber-100 flex items-center group hover:bg-white transition-colors">
                        <div
                            class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center mr-4 group-hover:bg-amber-600 group-hover:text-white transition-all">
                            <i class="fa-solid fa-hourglass-end text-sm"></i>
                        </div>
                        <div>
                            <p class="text-[9px] font-black text-amber-400 uppercase tracking-widest mb-0.5">Estimasi
                                Kembali</p>
                            <p class="text-sm font-black text-amber-900 leading-none">
                                {{ date('d M Y', strtotime('+7 days')) }}</p>
                        </div>
                    </div>
                </div>

                {{-- Important Notice --}}
                <div
                    class="bg-rose-50/50 rounded-[2rem] p-6 mb-10 border border-rose-100 flex items-start relative overflow-hidden">
                    <div class="absolute -right-4 -bottom-4 opacity-5 text-rose-500 rotate-12">
                        <i class="fa-solid fa-circle-exclamation text-8xl"></i>
                    </div>
                    <div
                        class="w-10 h-10 rounded-2xl bg-rose-500 flex items-center justify-center text-white shrink-0 shadow-lg shadow-rose-200 relative z-10">
                        <i class="fa-solid fa-shield-halved text-sm"></i>
                    </div>
                    <div class="ml-5 relative z-10">
                        <h5 class="text-xs font-black text-rose-900 uppercase tracking-widest mb-1">Syarat & Ketentuan
                        </h5>
                        <p class="text-[11px] text-rose-700/80 leading-relaxed font-medium">
                            Denda sebesar <strong class="text-rose-900">Rp 1.000/hari</strong> berlaku untuk
                            keterlambatan. Mohon jaga keutuhan buku sebagai komitmen literasi bersama.
                        </p>
                    </div>
                </div>

                {{-- Submit Button --}}
                <form action="{{ route('loan.store_public') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="premium-gradient-btn w-full text-white font-black py-6 rounded-[2rem] hover:shadow-[0_20px_40px_rgba(30,64,175,0.3)] hover:-translate-y-1 transition-all active:scale-[0.98] text-lg flex items-center justify-center group relative overflow-hidden">
                        {{-- Gloss effect --}}
                        <div
                            class="absolute inset-0 w-1/2 h-full bg-white/10 -skew-x-[45deg] -translate-x-[150%] group-hover:translate-x-[250%] transition-transform duration-1000">
                        </div>

                        <span class="relative z-10 tracking-tight">Kirim Permintaan Pinjaman</span>
                        <div
                            class="relative z-10 ml-4 w-8 h-8 rounded-full bg-white/20 flex items-center justify-center group-hover:bg-white group-hover:text-blue-900 transition-all">
                            <i class="fa-solid fa-paper-plane text-[10px]"></i>
                        </div>
                    </button>
                </form>

                <p
                    class="text-center text-[10px] text-slate-400 mt-8 font-bold leading-relaxed italic uppercase tracking-[0.1em]">
                    "Knowledge is the only treasure you can give without losing it."
                </p>
            </div>
        </div>

        {{-- Footer Branding --}}
        <footer class="mt-12 text-center animate-slide" style="animation-delay: 0.4s">
            <div class="flex flex-col items-center">
                <div class="w-12 h-1 bg-slate-200 rounded-full mb-8"></div>
                <div
                    class="flex items-center space-x-3 px-6 py-3 bg-white rounded-full border border-slate-100 shadow-sm">
                    <span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span>
                    <p class="text-[11px] font-black text-slate-400 uppercase tracking-[0.3em]">Skaneda Digital Library
                        • {{ date('Y') }}</p>
                </div>
            </div>
        </footer>
    </div>

</body>

</html>
