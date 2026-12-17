<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SINAR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --sinar-bg: #f8f6f0;
            --sinar-surface: #ffffff;
            --sinar-pink-soft: #e2ebe4;
            --sinar-pink-accent: #c48b36;
            --sinar-pink-dark: #3a5743;
            --sinar-border: #dae2db;
            --sinar-text: #213527;
            --sinar-muted: #5a7361;
            --sinar-amber-soft: #fbf0dc;
            --sinar-amber-dark: #915a13;
        }

        body {
            background-color: var(--sinar-bg);
            color: var(--sinar-text);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .sinar-topbar {
            background-color: var(--sinar-surface);
            border-bottom: 1px solid var(--sinar-border);
        }

        .sinar-brand-badge {
            background-color: var(--sinar-pink-dark);
            color: #ffffff;
            font-weight: 700;
            border-radius: 10px;
            padding: 0.35rem 0.75rem;
        }

        .sinar-card {
            background-color: var(--sinar-surface);
            border: 1px solid var(--sinar-border);
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(58, 87, 67, 0.05);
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
    </style>
</head>
<body>
    <nav class="navbar sinar-topbar px-3 py-2">
        <div class="container d-flex align-items-center justify-content-between">
            <a class="navbar-brand d-flex align-items-center gap-2 m-0 text-decoration-none" href="/dashboard">
                <span class="sinar-brand-badge">SINAR</span>
                <span class="fw-semibold fs-6" style="color: var(--sinar-text);">Inventaris Studio</span>
            </a>

            <div id="loginNavSession" class="d-none align-items-center gap-2">
                <span id="loginUserBadge" class="sinar-role-pill d-none d-sm-inline-block"></span>
                <button type="button" id="loginLogoutBtn" class="btn btn-sm btn-outline-secondary rounded-3">
                    <i class="bi bi-box-arrow-right me-1"></i>Keluar
                </button>
            </div>
        </div>
    </nav>

    <main class="container py-5 my-auto">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-6 col-lg-5">
                <div class="sinar-card p-4">
                    <div class="mb-4">
                        <h1 class="h4 fw-bold mb-1">Masuk ke SINAR</h1>
                        <p class="text-muted small mb-0">Sistem Informasi Inventaris Perlengkapan Studio</p>
                    </div>

                    <div id="loginAlert" class="alert d-none small py-2" role="alert"></div>

                    <div id="activeSessionPanel" class="alert alert-success d-none mb-4 small">
                        <div class="mb-2">
                            Sesi aktif: <strong id="activeUserLabel">-</strong>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="/dashboard" class="btn btn-sm btn-sinar-primary">Ke Dashboard</a>
                            <a href="/categories" class="btn btn-sm btn-outline-secondary">Kategori</a>
                            <a href="/locations" class="btn btn-sm btn-outline-secondary">Lokasi</a>
                        </div>
                    </div>

                    <form id="loginForm" novalidate>
                        <div class="mb-3">
                            <label for="loginEmail" class="form-label small fw-semibold">Email</label>
                            <input type="email" class="form-control" id="loginEmail" name="email" placeholder="nama@sinar.local" required>
                            <div class="invalid-feedback" id="err-email"></div>
                        </div>

                        <div class="mb-4">
                            <label for="loginPassword" class="form-label small fw-semibold">Password</label>
                            <input type="password" class="form-control" id="loginPassword" name="password" placeholder="Masukkan password" required>
                            <div class="invalid-feedback" id="err-password"></div>
                        </div>

                        <button type="submit" id="loginSubmitBtn" class="btn btn-sinar-primary w-100 py-2">
                            <span id="loginSpinner" class="spinner-border spinner-border-sm d-none me-1" role="status"></span>
                            <span id="loginBtnText">Masuk</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/api.js') }}"></script>
    <script>
        (function () {
            const formEl = document.getElementById('loginForm');
            const emailEl = document.getElementById('loginEmail');
            const passwordEl = document.getElementById('loginPassword');
            const alertEl = document.getElementById('loginAlert');
            const submitBtn = document.getElementById('loginSubmitBtn');
            const spinnerEl = document.getElementById('loginSpinner');
            const btnTextEl = document.getElementById('loginBtnText');

            function showAlert(type, message) {
                alertEl.className = `alert alert-${type} small py-2`;
                alertEl.textContent = message;
                alertEl.classList.remove('d-none');
            }

            function clearErrors() {
                alertEl.classList.add('d-none');
                [
                    { input: emailEl, errId: 'err-email' },
                    { input: passwordEl, errId: 'err-password' },
                ].forEach(({ input, errId }) => {
                    input.classList.remove('is-invalid');
                    const errEl = document.getElementById(errId);
                    if (errEl) errEl.textContent = '';
                });
            }

            function setLoading(loading) {
                submitBtn.disabled = loading;
                spinnerEl.classList.toggle('d-none', !loading);
                btnTextEl.textContent = loading ? 'Memproses...' : 'Masuk';
            }

            function renderSessionState() {
                const token = window.SinarAuth && window.SinarAuth.getToken();
                const user = window.SinarAuth && window.SinarAuth.getUser();
                const navSession = document.getElementById('loginNavSession');
                const badgeEl = document.getElementById('loginUserBadge');
                const activePanel = document.getElementById('activeSessionPanel');
                const activeLabel = document.getElementById('activeUserLabel');

                if (token && user) {
                    const roleText = (user.role || 'user').toUpperCase();
                    const infoText = `${user.name || user.email} (${roleText})`;
                    if (navSession) navSession.classList.remove('d-none');
                    if (navSession) navSession.classList.add('d-flex');
                    if (badgeEl) badgeEl.textContent = infoText;
                    if (activePanel) activePanel.classList.remove('d-none');
                    if (activeLabel) activeLabel.textContent = infoText;
                } else {
                    if (navSession) {
                        navSession.classList.add('d-none');
                        navSession.classList.remove('d-flex');
                    }
                    if (activePanel) activePanel.classList.add('d-none');
                }
            }

            document.getElementById('loginLogoutBtn').addEventListener('click', async function () {
                await window.SinarAuth.logout(false);
                renderSessionState();
                showAlert('info', 'Anda telah keluar dari sesi.');
            });

            formEl.addEventListener('submit', async function (e) {
                e.preventDefault();
                clearErrors();

                const email = emailEl.value.trim();
                const password = passwordEl.value;

                if (!email || !password) {
                    showAlert('warning', 'Email dan password wajib diisi.');
                    return;
                }

                setLoading(true);
                try {
                    const res = await window.sinarRequest('/api/login', {
                        method: 'POST',
                        body: { email, password },
                        requireAuth: false,
                        redirectOn401: false,
                    });

                    const payload = res.data || {};
                    const token = payload.token || payload.access_token || null;
                    const user = payload.user || null;

                    if (res.ok && token) {
                        window.SinarAuth.setSession(token, user || { email });
                        window.location.href = '/categories';
                        return;
                    }

                    if (res.status === 422 && res.errors) {
                        Object.entries(res.errors).forEach(([field, messages]) => {
                            const input = field === 'email' ? emailEl : (field === 'password' ? passwordEl : null);
                            const errEl = document.getElementById(`err-${field}`);
                            if (input) input.classList.add('is-invalid');
                            if (errEl && Array.isArray(messages) && messages.length) {
                                errEl.textContent = messages[0];
                            }
                        });
                        showAlert('danger', res.message || 'Periksa kembali kredensial Anda.');
                        return;
                    }

                    showAlert('danger', res.message || 'Email atau password tidak sesuai.');
                } finally {
                    setLoading(false);
                }
            });

            renderSessionState();
        })();
    </script>
</body>
</html>
