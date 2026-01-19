{{-- ================= HEADER ================= --}}
<style>
    .app-header {
        position: fixed;
        top: 0;
        left: 270px;
        right: 0;
        z-index: 1000;
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        padding: 0;
        transition: all 0.3s ease;
        border-bottom: 1px solid rgba(0, 0, 0, 0.04);
    }

    .app-header.scrolled {
        background: rgba(255, 255, 255, 0.95);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
    }

    @media (max-width: 1199.98px) {
        .app-header {
            left: 0;
        }
    }

    .navbar {
        min-height: 75px;
    }

    /* Icon */
    .nav-icon-hover {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        color: #64748b;
        background: transparent;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .nav-icon-hover:hover {
        background: rgba(93, 135, 255, 0.1);
        color: #5d87ff;
        transform: translateY(-2px);
    }

    /* User */
    .user-avatar-wrapper {
        padding: 6px 14px;
        border-radius: 14px;
        background: rgba(248, 250, 252, 0.8);
        border: 1px solid rgba(226, 232, 240, 0.5);
        transition: all 0.3s ease;
        cursor: pointer;
        display: flex;
        align-items: center;
        text-decoration: none;
    }

    .user-avatar-wrapper:hover {
        background: #ffffff;
        border-color: #5d87ff;
        box-shadow: 0 4px 15px rgba(93, 135, 255, 0.1);
    }

    .user-avatar {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        object-fit: cover;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }

    .user-info-name {
        font-size: 0.875rem;
        font-weight: 600;
        margin-left: 12px;
        color: #1e293b;
        letter-spacing: -0.01em;
    }

    /* Notification */
    .notif-badge {
        font-size: 9px;
        font-weight: 800;
        top: 6px !important;
        right: 6px !important;
        border: 2px solid #fff;
        padding: 4px 6px;
        animation: pulse-red 2s infinite;
    }

    @keyframes pulse-red {
        0% {
            transform: scale(0.95);
            box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7);
        }

        70% {
            transform: scale(1);
            box-shadow: 0 0 0 6px rgba(239, 68, 68, 0);
        }

        100% {
            transform: scale(0.95);
            box-shadow: 0 0 0 0 rgba(239, 68, 68, 0);
        }
    }

    /* Dropdown */
    .dropdown-menu {
        padding: 10px;
        border-radius: 16px;
        border: 1px solid rgba(0, 0, 0, 0.05);
        animation: dropdown-fade-in 0.3s ease;
    }

    @keyframes dropdown-fade-in {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .dropdown-item {
        border-radius: 10px;
        padding: 10px 15px;
        font-weight: 500;
        font-size: 0.85rem;
        transition: all 0.2s;
    }

    .dropdown-item i {
        font-size: 1.1rem;
        margin-right: 10px;
        vertical-align: middle;
    }

    .dropdown-item:hover {
        background-color: #f1f5f9;
        color: #5d87ff;
        padding-left: 20px;
    }
</style>

<header class="app-header">
    <nav class="navbar navbar-expand-lg navbar-light px-4">
        <div class="d-flex align-items-center">
            <a class="nav-link d-xl-none nav-icon-hover me-2" id="headerCollapse" href="javascript:void(0)">
                <i class="ti ti-menu-2 fs-6"></i>
            </a>

            <div class="d-none d-md-flex align-items-center position-relative no-print">
                <i class="ti ti-search position-absolute ms-3 text-muted"></i>
                <input type="text" class="form-control border-0 bg-light rounded-pill ps-5" placeholder="Cari data..."
                    style="width: 250px; font-size: 0.8rem; background: rgba(241,245,249,.6)!important;">
            </div>
        </div>

        <div class="navbar-collapse justify-content-end">
            <ul class="navbar-nav align-items-center gap-1">
                {{-- Notifikasi --}}
                <li class="nav-item">
                    <a class="nav-link nav-icon-hover position-relative" href="javascript:void(0)">
                        <i class="ti ti-bell-ringing fs-6"></i>
                        <span class="badge bg-danger rounded-circle position-absolute notif-badge">3</span>
                    </a>
                </li>

                {{-- Pesan --}}
                <li class="nav-item d-none d-md-block">
                    <a class="nav-link nav-icon-hover" href="javascript:void(0)">
                        <i class="ti ti-messages fs-6"></i>
                    </a>
                </li>

                @auth
                    <li class="nav-item dropdown ms-2">
                        <a class="user-avatar-wrapper" data-bs-toggle="dropdown" href="javascript:void(0)">
                            <img src="{{ asset('template-admin/src/assets/images/profile/user-1.jpg') }}"
                                class="user-avatar">
                            <span class="user-info-name d-none d-lg-inline">
                                {{ Auth::user()->name }}
                            </span>
                            <i class="ti ti-chevron-down ms-2 text-muted fs-3 d-none d-lg-inline"></i>
                        </a>

                        <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-3">
                            <div class="px-3 py-2 mb-2">
                                <h6 class="mb-0 fw-bold">{{ Auth::user()->name }}</h6>
                                <small class="text-muted">{{ Auth::user()->email }}</small>
                            </div>

                            <div class="dropdown-divider opacity-50"></div>

                            <a class="dropdown-item" href="#">
                                <i class="ti ti-user-circle text-primary"></i> Profil Saya
                            </a>
                            <a class="dropdown-item" href="#">
                                <i class="ti ti-mail text-info"></i> Pesan Masuk
                            </a>
                            <a class="dropdown-item" href="#">
                                <i class="ti ti-list-check text-warning"></i> Aktivitas
                            </a>

                            <div class="dropdown-divider opacity-50"></div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger d-flex align-items-center">
                                    <i class="ti ti-logout"></i> Logout
                                </button>
                            </form>
                        </div>
                    </li>
                @endauth
            </ul>
        </div>
    </nav>
</header>
