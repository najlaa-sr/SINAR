<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Lokasi — SINAR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="/">SINAR</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMain">
                <ul class="navbar-nav me-auto gap-1">
                    <li class="nav-item"><a class="nav-link" href="/categories">Kategori</a></li>
                    <li class="nav-item"><a class="nav-link active" href="/locations">Lokasi</a></li>
                </ul>
                <div class="d-flex align-items-center gap-2 text-white small">
                    <span id="userBadge" class="badge bg-secondary">-</span>
                    <button type="button" id="btnLogout" class="btn btn-outline-light btn-sm">Logout</button>
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h1 class="h4 mb-0">Master Lokasi</h1>
                <small class="text-muted">Kelola data lokasi ruangan studio</small>
            </div>
            <button type="button" id="btnOpenCreate" class="btn btn-primary d-none">
                + Tambah Lokasi
            </button>
        </div>

        <div id="alertBox" class="alert d-none" role="alert"></div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div id="loadingState" class="text-center py-4">
                    <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                    <span>Memuat data...</span>
                </div>

                <div id="emptyState" class="text-center py-4 text-muted d-none">
                    Belum ada data lokasi.
                </div>

                <div id="tableWrapper" class="table-responsive d-none">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 70px;">#</th>
                                <th>Nama Lokasi</th>
                                <th>Keterangan</th>
                                <th id="thActions" class="text-end d-none" style="width: 170px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="locationsTbody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <!-- Satu Modal Standar untuk Tambah & Edit Lokasi -->
    <div class="modal fade" id="locationModal" tabindex="-1" aria-labelledby="locationModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="locationForm" novalidate>
                    <div class="modal-header">
                        <h2 class="modal-title h5" id="locationModalLabel">Tambah Lokasi</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div id="modalAlert" class="alert alert-danger d-none" role="alert"></div>
                        <input type="hidden" id="locationId">

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lokasi <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" required>
                            <div class="invalid-feedback" id="err-name"></div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Keterangan</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                            <div class="invalid-feedback" id="err-description"></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" id="btnSaveLocation" class="btn btn-primary">
                            <span id="saveSpinner" class="spinner-border spinner-border-sm d-none me-1" role="status"></span>
                            <span id="saveLabel">Simpan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const STORAGE_TOKEN_KEY = 'sinar_token';
        const STORAGE_USER_KEY = 'sinar_user';

        function getToken() {
            return localStorage.getItem(STORAGE_TOKEN_KEY);
        }

        function getUser() {
            const raw = localStorage.getItem(STORAGE_USER_KEY);
            if (!raw) return null;
            try { return JSON.parse(raw); } catch (_) { return null; }
        }

        function clearSession() {
            localStorage.removeItem(STORAGE_TOKEN_KEY);
            localStorage.removeItem(STORAGE_USER_KEY);
        }

        function isAdmin() {
            const user = getUser();
            return (user?.role || '').toLowerCase() === 'admin';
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

            if (response.status === 401) {
                clearSession();
                window.location.href = '/login';
                return { ok: false, status: 401, data };
            }

            return { ok: response.ok, status: response.status, data };
        }

        const alertBox = document.getElementById('alertBox');
        const loadingState = document.getElementById('loadingState');
        const emptyState = document.getElementById('emptyState');
        const tableWrapper = document.getElementById('tableWrapper');
        const locationsTbody = document.getElementById('locationsTbody');
        const modalEl = document.getElementById('locationModal');
        const locationModal = new bootstrap.Modal(modalEl);

        let locationsCache = [];
