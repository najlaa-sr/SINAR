<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
