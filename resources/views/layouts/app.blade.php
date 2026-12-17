<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SINAR') — Inventaris Perlengkapan Studio</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --sinar-bg: #f8f6f0;            /* Krem pasir hangat lembut */
            --sinar-surface: #ffffff;       /* Putih bersih */
            --sinar-cream: #f2ede4;         /* Krem hangat */
            --sinar-pink-soft: #e2ebe4;     /* Sage tint segar lembut */
            --sinar-pink-accent: #c48b36;   /* Warm amber/ochre aksen utama */
            --sinar-pink-dark: #3a5743;     /* Deep sage green */
            --sinar-border: #dae2db;        /* Border tipis sage-gray */
            --sinar-text: #213527;          /* Teks forest gelap */
            --sinar-muted: #5a7361;         /* Teks sekunder */
            --sinar-amber-soft: #fbf0dc;    /* Amber tint hangat untuk status/badge */
            --sinar-amber-dark: #915a13;    /* Teks amber gelap */
        }

        body {
            background-color: var(--sinar-bg);
            color: var(--sinar-text);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }

        .sinar-topbar {
            background-color: var(--sinar-surface);
            border-bottom: 1px solid var(--sinar-border);
        }

        .sinar-sidebar {
            width: 250px;
            min-height: calc(100vh - 57px);
            background-color: var(--sinar-surface);
            border-right: 1px solid var(--sinar-border);
        }

        .sinar-brand-badge {
            background-color: var(--sinar-pink-dark);
            color: #ffffff;
            font-weight: 700;
            border-radius: 10px;
            padding: 0.35rem 0.75rem;
        }

        .sinar-nav-link {
            color: var(--sinar-text);
            border-radius: 10px;
            padding: 0.6rem 0.85rem;
            font-size: 0.92rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 0.6rem;
            text-decoration: none;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .sinar-nav-link i {
            font-size: 1rem;
            opacity: 0.75;
            width: 18px;
            text-align: center;
        }

        .sinar-nav-link:hover {
            background-color: var(--sinar-cream);
            color: var(--sinar-pink-dark);
        }

        .sinar-nav-link.active {
            background-color: var(--sinar-pink-soft);
            color: var(--sinar-pink-dark);
            font-weight: 600;
        }

        .sinar-nav-link.active i {
            opacity: 1;
        }

        .sinar-nav-group {
            padding-top: 0.75rem;
            margin-top: 0.75rem;
            border-top: 1px dashed var(--sinar-border);
        }

        .sinar-section-label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--sinar-muted);
            padding: 0.25rem 0.85rem 0.4rem;
            display: flex;
            align-items: center;
            gap: 0.45rem;
        }

        .sinar-section-label::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background-color: var(--sinar-pink-dark);
            display: inline-block;
        }

        .sinar-section-label.is-transaksi::before {
            background-color: var(--sinar-pink-accent);
        }

        .sinar-section-label.is-master::before {
            background-color: #6f8a75;
        }

        .sinar-card {
            background-color: var(--sinar-surface);
            border: 1px solid var(--sinar-border);
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(166, 70, 107, 0.04);
        }

        .btn-sinar-primary {
            background-color: var(--sinar-pink-accent);
            border-color: var(--sinar-pink-accent);
            color: #ffffff;
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-sinar-primary:hover {
            background-color: var(--sinar-amber-dark);
            border-color: var(--sinar-amber-dark);
            color: #ffffff;
        }

        .sinar-role-pill {
            background-color: var(--sinar-amber-soft);
            border: 1px solid #f0dfc1;
            color: var(--sinar-amber-dark);
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
        }

        [data-role-only="admin"].sinar-hidden-by-role {
            display: none !important;
        }

        @media (max-width: 991.98px) {
            .sinar-sidebar-desktop {
                display: none;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar sinar-topbar sticky-top px-3 py-2">
        <div class="container-fluid d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button"
                        data-bs-toggle="offcanvas" data-bs-target="#sinarMobileDrawer"
                        aria-controls="sinarMobileDrawer" aria-label="Buka menu navigasi">
                    &#9776;
                </button>
                <a class="navbar-brand d-flex align-items-center gap-2 m-0 text-decoration-none" href="/dashboard">
                    <span class="sinar-brand-badge">SINAR</span>
                    <span class="fw-semibold fs-6 d-none d-sm-inline" style="color: var(--sinar-text);">
                        Inventaris Studio
                    </span>
                </a>
            </div>

            <div class="d-flex align-items-center gap-2">
                <span id="sinarUserBadge" class="sinar-role-pill d-none d-md-inline-block">Memuat...</span>
                <button type="button" id="sinarLogoutBtn" class="btn btn-sm btn-outline-secondary rounded-3">
                    Keluar
                </button>
            </div>
        </div>
    </nav>

    <div class="d-flex align-items-stretch">
        <aside class="sinar-sidebar sinar-sidebar-desktop p-3 flex-shrink-0">
            @includeIf('layouts.partials.sidebar-menu')
            <div id="sinarDesktopMenu">
                <div class="sinar-section-label">Menu Utama</div>
                <div class="d-flex flex-column gap-1">
                    <a href="/dashboard" class="sinar-nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="/items" class="sinar-nav-link {{ request()->is('items') && !request()->has('low_stock') ? 'active' : '' }}">
                        <i class="bi bi-box-seam"></i>
                        <span>Katalog Barang</span>
                    </a>
                    <a href="/items?low_stock=1" class="sinar-nav-link {{ request()->fullUrlIs('*low_stock=1*') ? 'active' : '' }}">
                        <i class="bi bi-exclamation-circle"></i>
                        <span>Stok Menipis</span>
                    </a>
                </div>

                <div class="sinar-nav-group">
                    <div class="sinar-section-label is-transaksi">Transaksi &amp; Laporan</div>
                    <div class="d-flex flex-column gap-1">
                        <a href="/mutations/create" class="sinar-nav-link {{ request()->is('mutations/create') ? 'active' : '' }}">
                            <i class="bi bi-arrow-left-right"></i>
                            <span>Catat Mutasi</span>
                        </a>
                        <a href="/mutations" class="sinar-nav-link {{ request()->is('mutations') ? 'active' : '' }}">
                            <i class="bi bi-clock-history"></i>
                            <span>Riwayat Mutasi</span>
                        </a>
                    </div>
                </div>

                <div class="sinar-nav-group" data-role-only="admin">
                    <div class="sinar-section-label is-master">Master Data</div>
                    <div class="d-flex flex-column gap-1">
                        <a href="/categories" class="sinar-nav-link {{ request()->is('categories*') ? 'active' : '' }}">
                            <i class="bi bi-tags"></i>
                            <span>Kategori</span>
                        </a>
                        <a href="/locations" class="sinar-nav-link {{ request()->is('locations*') ? 'active' : '' }}">
                            <i class="bi bi-geo-alt"></i>
                            <span>Lokasi Studio</span>
                        </a>
                        <a href="/suppliers" class="sinar-nav-link {{ request()->is('suppliers*') ? 'active' : '' }}">
                            <i class="bi bi-truck"></i>
                            <span>Pemasok</span>
                        </a>
                    </div>
                </div>
            </div>
        </aside>

        <div class="offcanvas offcanvas-start" tabindex="-1" id="sinarMobileDrawer"
             aria-labelledby="sinarMobileDrawerLabel" style="max-width: 265px; background-color: var(--sinar-bg);">
            <div class="offcanvas-header border-bottom" style="border-color: var(--sinar-border) !important;">
                <h6 class="offcanvas-title fw-bold m-0" id="sinarMobileDrawerLabel" style="color: var(--sinar-pink-dark);">
                    SINAR &bull; Navigasi
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
            </div>
            <div class="offcanvas-body p-3">
                <div id="sinarMobileUserInfo" class="mb-3 small text-muted"></div>
                <div id="sinarMobileMenuClone"></div>
            </div>
        </div>

        <main class="flex-grow-1 p-3 p-md-4" style="min-width: 0;">
            <div class="container-fluid px-0">
                @if(!empty($pageHeading) || trim($__env->yieldContent('page-header')) !== '')
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
                        <div>
                            <h1 class="h4 fw-bold mb-1">@yield('page-title', $pageHeading ?? '')</h1>
                            @hasSection('page-subtitle')
                                <p class="text-muted small mb-0">@yield('page-subtitle')</p>
                            @endif
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            @yield('page-actions')
                        </div>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1090;">
        <div id="sinarToast" class="toast align-items-center border-0 shadow" role="alert"
             aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div id="sinarToastBody" class="toast-body small fw-medium"></div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto"
                        data-bs-dismiss="toast" aria-label="Tutup"></button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/api.js') }}"></script>
    <script>
        (function () {
            const toastEl = document.getElementById('sinarToast');
            const toastBodyEl = document.getElementById('sinarToastBody');
            const bsToast = toastEl ? new bootstrap.Toast(toastEl, { delay: 3500 }) : null;

            window.showSinarToast = function (message, type = 'success') {
                if (!toastEl || !toastBodyEl || !bsToast) return;

                toastEl.classList.remove('text-bg-success', 'text-bg-danger', 'text-bg-warning', 'text-bg-info');
                const colorMap = {
                    success: 'text-bg-success',
                    error: 'text-bg-danger',
                    warning: 'text-bg-warning',
                    info: 'text-bg-info',
                };
                toastEl.classList.add(colorMap[type] || 'text-bg-success');
                toastBodyEl.textContent = message;
                bsToast.show();
            };

            function applyRoleVisibility() {
                const isAdmin = window.SinarAuth && window.SinarAuth.isAdmin();
                document.querySelectorAll('[data-role-only="admin"]').forEach((el) => {
                    el.classList.toggle('sinar-hidden-by-role', !isAdmin);
                });
            }

            function renderUserInfo() {
                const badgeEl = document.getElementById('sinarUserBadge');
                const mobileInfoEl = document.getElementById('sinarMobileUserInfo');
                const user = window.SinarAuth ? window.SinarAuth.getUser() : null;

                if (user) {
                    const roleLabel = (user.role || 'user').toUpperCase();
                    const text = `${user.name || user.email || 'Pengguna'} • ${roleLabel}`;
                    if (badgeEl) {
                        badgeEl.textContent = text;
                        badgeEl.classList.remove('d-none');
                    }
                    if (mobileInfoEl) {
                        mobileInfoEl.textContent = text;
                    }
                } else if (badgeEl) {
                    badgeEl.classList.add('d-none');
                }
            }

            function syncMobileMenu() {
                const desktopMenu = document.getElementById('sinarDesktopMenu');
                const mobileClone = document.getElementById('sinarMobileMenuClone');
                if (desktopMenu && mobileClone) {
                    mobileClone.innerHTML = desktopMenu.innerHTML;
                }
            }

            document.addEventListener('DOMContentLoaded', function () {
                const isLoginPage = window.location.pathname === '/login';
                const token = window.SinarAuth ? window.SinarAuth.getToken() : null;

                if (!isLoginPage && !token) {
                    window.location.href = '/login';
                    return;
                }

                renderUserInfo();
                syncMobileMenu();
                applyRoleVisibility();

                const logoutBtn = document.getElementById('sinarLogoutBtn');
                if (logoutBtn) {
                    logoutBtn.addEventListener('click', function () {
                        window.SinarAuth.logout(true);
                    });
                }
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>