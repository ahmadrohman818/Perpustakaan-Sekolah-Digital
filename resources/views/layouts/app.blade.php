<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Skaneda Library') }}</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    {{-- Icons --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden;
        }

        /* Glassmorphism Navigation */
        .glass-nav {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }

        /* Gradient Background Background */
        .bg-subtle {
            background: radial-gradient(circle at top right, #f1f5f9 0%, #ffffff 100%);
        }

        /* Scroll Progress Bar */
        #scroll-progress {
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 3px;
            background: linear-gradient(to right, #2563eb, #6366f1);
            z-index: 9999;
        }

        /* Dropdown Animation */
        .dropdown-animate {
            transform-origin: top right;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }
    </style>
</head>

<body class="antialiased bg-subtle text-slate-900">
    {{-- Progress Bar --}}
    <div id="scroll-progress"></div>

    <div class="min-h-screen flex flex-col">

        {{-- NAVIGATION --}}
        <nav class="glass-nav sticky top-0 z-50 transition-all duration-300" id="navbar">
            <div class="container mx-auto px-4 md:px-8 py-3 flex justify-between items-center">

                {{-- Logo Section --}}
                <div class="flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="transition-transform active:scale-95 group">
                        <img src="{{ asset('template-admin/src/assets/images/logos/logo.png') }}" alt="Logo"
                            class="h-10 md:h-12 w-auto group-hover:drop-shadow-md transition-all">
                    </a>

                    {{-- Desktop Nav Links --}}
                    <div class="hidden lg:flex items-center space-x-1">
                        <a href="{{ route('home') }}"
                            class="px-4 py-2 rounded-xl text-sm font-bold {{ request()->routeIs('home') ? 'text-blue-600 bg-blue-50' : 'text-slate-500 hover:text-blue-600 hover:bg-slate-50' }} transition-all">
                            <i class="fa-solid fa-shapes mr-1.5 opacity-70"></i> Katalog
                        </a>
                        <a href="{{ route('user.loan.index') }}"
                            class="px-4 py-2 rounded-xl text-sm font-bold {{ request()->routeIs('user.loan.*') ? 'text-blue-600 bg-blue-50' : 'text-slate-500 hover:text-blue-600 hover:bg-slate-50' }} transition-all">
                            <i class="fa-solid fa-book-bookmark mr-1.5 opacity-70"></i> Pinjaman
                        </a>
                    </div>
                </div>

                {{-- User Section --}}
                <div class="flex items-center space-x-3">
                    @auth
                        {{-- Cart Button (Jika ada) --}}
                        <a href="{{ route('cart.index') }}"
                            class="relative p-2.5 text-slate-500 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all">
                            <i class="fa-solid fa-basket-shopping text-xl"></i>
                            @if (session('cart') && count(session('cart')) > 0)
                                <span
                                    class="absolute top-1.5 right-1.5 w-4 h-4 bg-red-500 text-white text-[10px] font-black rounded-full flex items-center justify-center ring-2 ring-white">
                                    {{ count(session('cart')) }}
                                </span>
                            @endif
                        </a>

                        {{-- Profile Dropdown --}}
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" @click.away="open = false"
                                class="flex items-center space-x-3 p-1.5 pr-4 rounded-2xl hover:bg-slate-100 transition-all border border-transparent hover:border-slate-200">
                                <div
                                    class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-600 to-indigo-600 flex items-center justify-center text-white shadow-md ring-2 ring-blue-100">
                                    <span
                                        class="text-xs font-black">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                                </div>
                                <div class="hidden md:block text-left leading-tight">
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-tighter">Siswa</p>
                                    <p class="text-sm font-bold text-slate-700">{{ explode(' ', Auth::user()->name)[0] }}
                                    </p>
                                </div>
                                <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 transition-transform"
                                    :class="open ? 'rotate-180' : ''"></i>
                            </button>

                            {{-- Dropdown Menu --}}
                            <div x-show="open" x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                                class="absolute right-0 mt-2 w-60 bg-white border border-slate-100 shadow-2xl rounded-2xl py-2 z-50">
                                <div class="px-4 py-3 border-b border-slate-50 mb-1">
                                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Akun Saya</p>
                                    <p class="text-sm font-bold text-slate-800 truncate">{{ Auth::user()->name }}</p>
                                </div>
                                <a href="{{ route('user.loan.index') }}"
                                    class="flex items-center px-4 py-2.5 text-sm text-slate-700 hover:bg-blue-50 hover:text-blue-700 transition-all">
                                    <i class="fa-solid fa-receipt mr-3 text-blue-500 opacity-70"></i> Riwayat Pinjam
                                </a>
                                <div class="px-2 py-1">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit"
                                            class="w-full flex items-center px-3 py-2.5 text-sm text-red-600 hover:bg-red-50 rounded-xl transition-all">
                                            <i class="fa-solid fa-power-off mr-3 opacity-70"></i> Keluar Aplikasi
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}"
                            class="bg-blue-600 text-white px-6 py-2.5 rounded-xl font-bold text-sm hover:bg-blue-700 transition-all shadow-lg shadow-blue-100">
                            Masuk
                        </a>
                    @endauth
                </div>
            </div>
        </nav>

        {{-- MAIN CONTENT --}}
        <main class="flex-grow">
            @yield('content')
        </main>

        {{-- FOOTER MODERN --}}
        <footer class="bg-white border-t border-slate-100 pt-16 pb-8 mt-20">
            <div class="container mx-auto px-4 md:px-8">
                <div class="flex flex-col md:flex-row justify-between items-center mb-12">
                    <div class="mb-8 md:mb-0 text-center md:text-left">
                        <img src="{{ asset('template-admin/src/assets/images/logos/logo.png') }}"
                            class="h-10 mx-auto md:mx-0 mb-4 opacity-80 grayscale hover:grayscale-0 transition-all">
                        <p class="text-slate-400 text-sm max-w-xs leading-relaxed italic">
                            "Membuka Jendela Dunia Melalui Literasi Digital yang Inovatif dan Modern."
                        </p>
                    </div>

                    <div class="flex space-x-6">
                        <a href="#"
                            class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:bg-blue-600 hover:text-white transition-all">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="#"
                            class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:bg-blue-600 hover:text-white transition-all">
                            <i class="fa-brands fa-youtube"></i>
                        </a>
                        <a href="#"
                            class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:bg-blue-600 hover:text-white transition-all">
                            <i class="fa-solid fa-globe"></i>
                        </a>
                    </div>
                </div>

                <div
                    class="border-t border-slate-50 pt-8 flex flex-col md:flex-row justify-between items-center text-[11px] font-bold text-slate-400 uppercase tracking-widest">
                    <p>&copy; {{ date('Y') }} Skaneda Digital Library. Made with <i
                            class="fa-solid fa-heart text-red-400 mx-1"></i> For Education.</p>
                    <div class="flex space-x-6 mt-4 md:mt-0">
                        <a href="#" class="hover:text-blue-600 transition-colors">Aturan Pakai</a>
                        <a href="#" class="hover:text-blue-600 transition-colors">Bantuan</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    {{-- Script untuk Scroll Progress --}}
    <script>
        window.onscroll = function() {
            let winScroll = document.body.scrollTop || document.documentElement.scrollTop;
            let height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            let scrolled = (winScroll / height) * 100;
            document.getElementById("scroll-progress").style.width = scrolled + "%";

            // Navbar Shadow on Scroll
            const navbar = document.getElementById('navbar');
            if (winScroll > 20) {
                navbar.classList.add('shadow-xl', 'shadow-slate-200/50');
            } else {
                navbar.classList.remove('shadow-xl', 'shadow-slate-200/50');
            }
        };
    </script>
</body>

</html>
