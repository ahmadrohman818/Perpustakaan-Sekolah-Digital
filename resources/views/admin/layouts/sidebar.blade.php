{{-- ================= SIDEBAR MODERN ================= --}}
<style>
    .left-sidebar {
        position: fixed;
        height: 100vh;
        width: 270px;
        background: #ffffff;
        border-right: 1px solid rgba(0, 0, 0, 0.05);
        z-index: 1030;
        display: flex;
        flex-direction: column;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Brand */
    .brand-logo {
        padding: 1.5rem 1.8rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-height: 75px;
    }

    .brand-logo img {
        width: 175px;
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.05));
    }

    /* Scroll Area */
    .scroll-sidebar {
        flex: 1;
        overflow-y: auto;
        padding: 10px 0;
    }

    /* Section Title */
    .nav-small-cap {
        padding: 24px 25px 8px;
        font-size: 10px;
        font-weight: 800;
        color: #adb5bd;
        text-transform: uppercase;
        letter-spacing: 1.5px;
    }

    /* Menu Item */
    .sidebar-item {
        margin: 4px 16px;
        list-style: none;
    }

    .sidebar-link {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 12px 16px;
        border-radius: 12px;
        color: #5a6a85;
        font-size: 0.925rem;
        font-weight: 500;
        text-decoration: none;
        position: relative;
        transition: all 0.25s ease;
    }

    .sidebar-link i {
        font-size: 21px;
        color: #5a6a85;
        transition: transform 0.3s ease;
    }

    /* Hover */
    .sidebar-link:hover {
        background: rgba(93, 135, 255, 0.08);
        color: #5d87ff;
    }

    .sidebar-link:hover i {
        color: #5d87ff;
        transform: translateX(3px);
    }

    /* Active */
    .sidebar-item.selected .sidebar-link,
    .sidebar-link.active {
        background: #5d87ff !important;
        color: #ffffff !important;
        box-shadow: 0 8px 20px rgba(93, 135, 255, 0.3);
    }

    .sidebar-item.selected i,
    .sidebar-link.active i {
        color: #ffffff !important;
    }

    .sidebar-link.active::after {
        content: '';
        position: absolute;
        right: 12px;
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.5);
    }

    /* Footer */
    .sidebar-footer {
        padding: 20px;
        background: #fdfdff;
        border-top: 1px solid rgba(0, 0, 0, 0.03);
    }

    .footer-box {
        background: linear-gradient(135deg, #f8faff 0%, #f1f4ff 100%);
        padding: 15px;
        border-radius: 12px;
        text-align: center;
    }

    .footer-box p {
        margin: 0;
        font-size: 11px;
        font-weight: 600;
        color: #7c8fac;
        line-height: 1.4;
    }

    /* Custom Scrollbar */
    [data-simplebar] .simplebar-scrollbar::before {
        background: #d1d9e6;
    }
</style>

<aside class="left-sidebar no-print">
    {{-- BRAND --}}
    <div class="brand-logo">
        <a href="{{ route('dashboard') }}" class="logo-img">
            <img src="{{ asset('template-admin/src/assets/images/logos/logo.png') }}" alt="Logo">
        </a>

        <div class="d-xl-none d-block sidebartoggler cursor-pointer">
            <i class="ti ti-x fs-6"></i>
        </div>
    </div>

    {{-- NAVIGATION --}}
    <div class="scroll-sidebar" data-simplebar>
        <nav class="sidebar-nav">
            <ul id="sidebarnav" class="p-0">

                @auth
                    @if (Auth::user()->role === 'Admin')
                        <li class="nav-small-cap">Utama</li>
                        <li class="sidebar-item">
                            <a class="sidebar-link {{ Route::is('dashboard') ? 'active' : '' }}"
                                href="{{ route('dashboard') }}">
                                <i class="ti ti-smart-home"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>

                        <li class="nav-small-cap">Data Master</li>
                        <li class="sidebar-item">
                            <a class="sidebar-link {{ Route::is('users.*') ? 'active' : '' }}"
                                href="{{ route('users.index') }}">
                                <i class="ti ti-user-plus"></i>
                                <span>Data User</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link {{ Route::is('category.*') ? 'active' : '' }}"
                                href="{{ route('category.index') }}">
                                <i class="ti ti-tags"></i>
                                <span>Kategori Buku</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link {{ Route::is('buku.*') ? 'active' : '' }}"
                                href="{{ route('buku.index') }}">
                                <i class="ti ti-book-2"></i>
                                <span>Koleksi Buku</span>
                            </a>
                        </li>

                        <li class="nav-small-cap">Operasional</li>
                        <li class="sidebar-item">
                            <a class="sidebar-link {{ Route::is('loan.*') ? 'active' : '' }}"
                                href="{{ route('loan.index') }}">
                                <i class="ti ti-replace"></i>
                                <span>Peminjaman</span>
                            </a>
                        </li>
                    @elseif (Auth::user()->role === 'Siswa')
                        <li class="nav-small-cap">Personal</li>
                        <li class="sidebar-item">
                            <a class="sidebar-link {{ Route::is('profile') ? 'active' : '' }}"
                                href="{{ route('profile') }}">
                                <i class="ti ti-user-circle"></i>
                                <span>Profil Saya</span>
                            </a>
                        </li>
                    @endif
                @endauth

            </ul>
        </nav>
    </div>

    {{-- FOOTER --}}
    <div class="sidebar-footer">
        <div class="footer-box">
            <p>
                Sistem Perpustakaan<br>
                SMKN 2 v1.0
            </p>
        </div>
    </div>
</aside>
