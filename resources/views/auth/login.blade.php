<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
HEAD
    <title>Login — SINAR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="/">SINAR</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navLogin" aria-controls="navLogin" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navLogin">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                    <li class="nav-item"><a class="nav-link" href="/categories">Kategori</a></li>
                    <li class="nav-item"><a class="nav-link" href="/locations">Lokasi</a></li>
                    <li class="nav-item d-none" id="navLogoutItem">
                        <button type="button" id="btnLogout" class="btn btn-outline-light btn-sm">Logout</button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-6 col-lg-5">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h1 class="h4 mb-1">Masuk ke SINAR</h1>
                        <p class="text-muted small mb-4">Sistem Informasi Inventaris Perlengkapan Studio</p>

                        <div id="alertBox" class="alert d-none" role="alert"></div>

                        <div id="activeSessionBox" class="alert alert-info d-none mb-4">
                            <div class="small mb-2">
                                Anda sedang login sebagai <strong id="sessionUserName">-</strong> (<span id="sessionUserRole">-</span>).
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="/categories" class="btn btn-sm btn-primary">Kelola Kategori</a>
                                <a href="/locations" class="btn btn-sm btn-outline-primary">Kelola Lokasi</a>
                                <button type="button" id="btnSessionLogout" class="btn btn-sm btn-outline-danger">Logout</button>
                            </div>
                        </div>

                        <form id="loginForm" novalidate>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="nama@studio.test" required>
                                <div class="invalid-feedback" id="err-email"></div>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                                <div class="invalid-feedback" id="err-password"></div>
                            </div>

                            <button type="submit" id="btnSubmit" class="btn btn-primary w-100">
                                <span id="btnSpinner" class="spinner-border spinner-border-sm d-none me-1" role="status" aria-hidden="true"></span>
                                <span id="btnLabel">Masuk</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const STORAGE_TOKEN_KEY = 'sinar_token';
        const STORAGE_USER_KEY = 'sinar_user';

        function getToken() { return localStorage.getItem(STORAGE_TOKEN_KEY); }
        function getUser() {
            const raw = localStorage.getItem(STORAGE_USER_KEY);
            if (!raw) return null;
            try { return JSON.parse(raw); } catch (_) { return null; }
        }
        function setSession(token, user) {
            if (token) localStorage.setItem(STORAGE_TOKEN_KEY, token);
            if (user) localStorage.setItem(STORAGE_USER_KEY, JSON.stringify(user));
        }
        function clearSession() {
            localStorage.removeItem(STORAGE_TOKEN_KEY);
            localStorage.removeItem(STORAGE_USER_KEY);
        }

        async function sinarRequest(url, options = {}) {
            const headers = {
                'Accept': 'application/json',
                ...(options.body ? { 'Content-Type': 'application/json' } : {}),
                ...(options.headers || {}),
            };
            const token = getToken();
            if (token && !headers['Authorization']) {
                headers['Authorization'] = `Bearer ${token}`;
            }

            const response = await fetch(url, { ...options, headers });
            let data = null;
            try { data = await response.json(); } catch (_) { data = null; }

            if (response.status === 401 && !url.endsWith('/api/login')) {
                clearSession();
                window.location.href = '/login';
                return { ok: false, status: 401, data };
            }
            return { ok: response.ok, status: response.status, data };
        }

        const alertBox = document.getElementById('alertBox');
        const loginForm = document.getElementById('loginForm');
        const btnSubmit = document.getElementById('btnSubmit');
        const btnSpinner = document.getElementById('btnSpinner');
        const btnLabel = document.getElementById('btnLabel');

        function showAlert(type, message) {
            alertBox.className = `alert alert-${type}`;
            alertBox.textContent = message;
            alertBox.classList.remove('d-none');
        }

        function clearValidationErrors() {
            alertBox.classList.add('d-none');
            ['email', 'password'].forEach((field) => {
                document.getElementById(field).classList.remove('is-invalid');
                document.getElementById(`err-${field}`).textContent = '';
            });
        }

        function setLoading(isLoading) {
            btnSubmit.disabled = isLoading;
            btnSpinner.classList.toggle('d-none', !isLoading);
            btnLabel.textContent = isLoading ? 'Memproses...' : 'Masuk';
        }

        function renderExistingSession() {
            const token = getToken();
            const user = getUser();
            const navLogoutItem = document.getElementById('navLogoutItem');
            const sessionBox = document.getElementById('activeSessionBox');

            if (token && user) {
                navLogoutItem.classList.remove('d-none');
                sessionBox.classList.remove('d-none');
                document.getElementById('sessionUserName').textContent = user.name || user.email || 'Pengguna';
                document.getElementById('sessionUserRole').textContent = user.role || 'user';
            } else {
                navLogoutItem.classList.add('d-none');
                sessionBox.classList.add('d-none');
            }
        }

        async function handleLogout() {
            await sinarRequest('/api/logout', { method: 'POST' });
            clearSession();
            renderExistingSession();
            showAlert('info', 'Anda telah keluar dari sesi.');
        }

        document.getElementById('btnLogout').addEventListener('click', handleLogout);
        document.getElementById('btnSessionLogout').addEventListener('click', handleLogout);

        loginForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            clearValidationErrors();

            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;

            if (!email || !password) {
                showAlert('warning', 'Email dan password wajib diisi.');
                return;
            }

            setLoading(true);
            try {
                const res = await sinarRequest('/api/login', {
                    method: 'POST',
                    body: JSON.stringify({ email, password }),
                });

                const payload = res.data?.data || res.data || {};
                const token = payload.token || payload.access_token || null;
                const user = payload.user || null;

                if (res.ok && token) {
                    setSession(token, user || { email });
                    window.location.href = '/categories';
                    return;
                }

                if (res.status === 422 && res.data?.errors) {
                    Object.entries(res.data.errors).forEach(([field, messages]) => {
                        const input = document.getElementById(field);
                        const errEl = document.getElementById(`err-${field}`);
                        if (input) input.classList.add('is-invalid');
                        if (errEl && Array.isArray(messages) && messages.length) {
                            errEl.textContent = messages[0];
                        }
                    });
                    showAlert('danger', res.data.message || 'Periksa kembali input login Anda.');
                } else if (res.status === 401) {
                    showAlert('danger', res.data?.message || 'Email atau password tidak sesuai.');
                } else {
                    showAlert('danger', res.data?.message || `Gagal login (HTTP ${res.status}).`);
                }
            } catch (_) {
                showAlert('danger', 'Terjadi kesalahan jaringan saat menghubungi server.');
            } finally {
                setLoading(false);
            }
        });

        renderExistingSession();
    </script>
</body>
</html>

    <title>Masuk — SINAR Inventaris Studio</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --sinar-bg: #f8f6f0;            /* Krem pasir hangat lembut */
            --sinar-surface: #ffffff;       /* Putih bersih */
            --sinar-cream: #f2ede4;         /* Krem hangat */
            --sinar-sage-soft: #e2ebe4;     /* Sage tint segar lembut */
            --sinar-amber-accent: #c48b36;  /* Warm amber/ochre aksen utama */
            --sinar-sage-dark: #3a5743;     /* Deep sage green */
            --sinar-border: #dae2db;        /* Border tipis sage-gray */
            --sinar-text: #213527;          /* Teks forest gelap */
            --sinar-muted: #5a7361;         /* Teks sekunder */
            --sinar-amber-dark: #915a13;    /* Teks/hover amber gelap */
        }

        body {
            background-color: var(--sinar-bg);
            color: var(--sinar-text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }

        .sinar-login-card {
            width: 100%;
            max-width: 410px;
            background-color: var(--sinar-surface);
            border: 1px solid var(--sinar-border);
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(58, 87, 67, 0.08);
        }

        .sinar-brand-badge {
            background-color: var(--sinar-sage-dark);
            color: #ffffff;
            font-weight: 700;
            border-radius: 10px;
            padding: 0.35rem 0.75rem;
            display: inline-block;
            letter-spacing: 0.03em;
        }

        .btn-sinar-primary {
            background-color: var(--sinar-amber-accent);
            border-color: var(--sinar-amber-accent);
            color: #ffffff;
            border-radius: 10px;
            font-weight: 600;
            padding: 0.6rem 1rem;
        }

        .btn-sinar-primary:hover {
            background-color: var(--sinar-amber-dark);
            border-color: var(--sinar-amber-dark);
            color: #ffffff;
        }

        .form-control {
            border-radius: 10px;
            border-color: var(--sinar-border);
            color: var(--sinar-text);
        }

        .form-control:focus {
            border-color: var(--sinar-sage-dark);
            box-shadow: 0 0 0 0.2rem rgba(58, 87, 67, 0.15);
        }

        .input-group-text {
            background-color: var(--sinar-cream);
            border-color: var(--sinar-border);
            color: var(--sinar-muted);
            border-radius: 10px 0 0 10px;
        }

        .input-group .form-control {
            border-radius: 0 10px 10px 0;
        }
    </style>
</head>
<body>
    <div class="sinar-login-card p-4 p-md-5">
        <div class="text-center mb-4">
            <span class="sinar-brand-badge mb-2">SINAR</span>
            <h1 class="h5 fw-bold mb-1">Masuk ke Sistem Inventaris</h1>
            <p class="small mb-0" style="color: var(--sinar-muted);">
                Kelola perlengkapan &amp; mutasi studio dengan akun Anda.
            </p>
        </div>

        <div id="loginAlert" class="alert alert-danger d-none small py-2" role="alert"></div>

        <form id="loginForm" novalidate>
            <div class="mb-3">
                <label for="loginEmail" class="form-label small fw-semibold">Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email"
                           class="form-control"
                           id="loginEmail"
                           name="email"
                           placeholder="nama@contoh.com"
                           required
                           autocomplete="email">
                    <div class="invalid-feedback" id="err-email"></div>
                </div>
            </div>

            <div class="mb-4">
                <label for="loginPassword" class="form-label small fw-semibold">Kata Sandi</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password"
                           class="form-control"
                           id="loginPassword"
                           name="password"
                           placeholder="••••••••"
                           required
                           autocomplete="current-password">
                    <div class="invalid-feedback" id="err-password"></div>
                </div>
            </div>

            <button type="submit" class="btn btn-sinar-primary w-100" id="loginSubmitBtn">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
            </button>
        </form>
    </div>

    <script src="{{ asset('js/api.js') }}"></script>
    <script>
        (function () {
            document.addEventListener('DOMContentLoaded', function () {
                if (window.SinarAuth && window.SinarAuth.getToken()) {
                    window.location.href = '/suppliers';
                    return;
                }

                const form = document.getElementById('loginForm');
                form.addEventListener('submit', handleLoginSubmit);
            });

            function clearLoginErrors() {
                const alertEl = document.getElementById('loginAlert');
                alertEl.classList.add('d-none');
                alertEl.textContent = '';

                ['email', 'password'].forEach((field) => {
                    const input = document.getElementById(field === 'email' ? 'loginEmail' : 'loginPassword');
                    const err = document.getElementById(`err-${field}`);
                    if (input) input.classList.remove('is-invalid');
                    if (err) err.textContent = '';
                });
            }

            async function handleLoginSubmit(e) {
                e.preventDefault();
                clearLoginErrors();

                const email = document.getElementById('loginEmail').value.trim();
                const password = document.getElementById('loginPassword').value;
                const btn = document.getElementById('loginSubmitBtn');

                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Memproses masuk...';

                const res = await window.sinarRequest('/api/login', {
                    method: 'POST',
                    body: { email, password },
                    requireAuth: false,
                    redirectOn401: false,
                });

                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-box-arrow-in-right me-1"></i> Masuk';

                if (!res.ok) {
                    if (res.status === 422 && res.errors) {
                        Object.entries(res.errors).forEach(([field, messages]) => {
                            const input = document.getElementById(field === 'email' ? 'loginEmail' : 'loginPassword');
                            const err = document.getElementById(`err-${field}`);
                            if (input) input.classList.add('is-invalid');
                            if (err) err.textContent = Array.isArray(messages) ? messages[0] : messages;
                        });
                    }
                    const alertEl = document.getElementById('loginAlert');
                    alertEl.textContent = res.message || 'Email atau kata sandi tidak sesuai.';
                    alertEl.classList.remove('d-none');
                    return;
                }

                const payload = res.data ?? {};
                const token = payload.token ?? payload.access_token ?? null;
                const user = payload.user ?? null;

                if (!token) {
                    const alertEl = document.getElementById('loginAlert');
                    alertEl.textContent = 'Token autentikasi tidak ditemukan pada respons server.';
                    alertEl.classList.remove('d-none');
                    return;
                }

                window.SinarAuth.setSession(token, user);
                window.location.href = '/suppliers';
            }
        })();
    </script>
</body>
</html>
e1615190b600320a356ef06b8472219e0089ad37
