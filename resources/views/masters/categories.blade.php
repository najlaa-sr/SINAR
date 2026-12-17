<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Kategori — SINAR</title>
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
                    <li class="nav-item"><a class="nav-link active" href="/categories">Kategori</a></li>
                    <li class="nav-item"><a class="nav-link" href="/locations">Lokasi</a></li>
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
                <h1 class="h4 mb-0">Master Kategori</h1>
                <small class="text-muted">Kelola data kategori perlengkapan studio</small>
            </div>
            <button type="button" id="btnOpenCreate" class="btn btn-primary d-none">+ Tambah Kategori</button>
        </div>

        <div id="alertBox" class="alert d-none" role="alert"></div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div id="loadingState" class="text-center py-4">
                    <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                    <span>Memuat data...</span>
                </div>
                <div id="emptyState" class="text-center py-4 text-muted d-none">Belum ada data kategori.</div>
                <div id="tableWrapper" class="table-responsive d-none">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 70px;">#</th>
                                <th>Kode</th>
                                <th>Nama Kategori</th>
                                <th>Deskripsi</th>
                                <th id="thActions" class="text-end d-none" style="width: 170px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="categoriesTbody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <div class="modal fade" id="categoryModal" tabindex="-1" aria-labelledby="categoryModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="categoryForm" novalidate>
                    <div class="modal-header">
                        <h2 class="modal-title h5" id="categoryModalLabel">Tambah Kategori</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div id="modalAlert" class="alert alert-danger d-none" role="alert"></div>
                        <input type="hidden" id="categoryId">

                        <div class="mb-3">
                            <label for="code" class="form-label">Kode Kategori <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="code" name="code" placeholder="Contoh: AKS" required>
                            <div class="invalid-feedback" id="err-code"></div>
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" required>
                            <div class="invalid-feedback" id="err-name"></div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                            <div class="invalid-feedback" id="err-description"></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" id="btnSaveCategory" class="btn btn-primary">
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
        function getToken() { return localStorage.getItem(STORAGE_TOKEN_KEY); }
        function getUser() {
            const raw = localStorage.getItem(STORAGE_USER_KEY);
            if (!raw) return null;
            try { return JSON.parse(raw); } catch (_) { return null; }
        }
        function clearSession() {
            localStorage.removeItem(STORAGE_TOKEN_KEY);
            localStorage.removeItem(STORAGE_USER_KEY);
        }
        function isAdmin() { return (getUser()?.role || '').toLowerCase() === 'admin'; }

        async function sinarRequest(url, options = {}) {
            const headers = {
                'Accept': 'application/json',
                ...(options.body ? { 'Content-Type': 'application/json' } : {}),
                ...(options.headers || {}),
            };
            const token = getToken();
            if (token && !headers['Authorization']) headers['Authorization'] = `Bearer ${token}`;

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
        const categoriesTbody = document.getElementById('categoriesTbody');
        const categoryModal = new bootstrap.Modal(document.getElementById('categoryModal'));
        let categoriesCache = [];

        function showPageAlert(type, message) {
            alertBox.className = `alert alert-${type}`;
            alertBox.textContent = message;
            alertBox.classList.remove('d-none');
        }
        function hidePageAlert() { alertBox.classList.add('d-none'); }
        function setLoading(isLoading) {
            loadingState.classList.toggle('d-none', !isLoading);
            if (isLoading) {
                emptyState.classList.add('d-none');
                tableWrapper.classList.add('d-none');
            }
        }
        function applyRoleUI() {
            const user = getUser();
            const admin = isAdmin();
            document.getElementById('userBadge').textContent = user ? `${user.name || user.email} (${user.role || '-'})` : '-';
            document.getElementById('btnOpenCreate').classList.toggle('d-none', !admin);
            document.getElementById('thActions').classList.toggle('d-none', !admin);
        }
        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&')
                .replace(/</g, '<')
                .replace(/>/g, '>')
                .replace(/"/g, '"');
        }
        function renderTable(items) {
            categoriesCache = items;
            const admin = isAdmin();
            if (!Array.isArray(items) || items.length === 0) {
                tableWrapper.classList.add('d-none');
                emptyState.classList.remove('d-none');
                return;
            }
            emptyState.classList.add('d-none');
            tableWrapper.classList.remove('d-none');
            categoriesTbody.innerHTML = items.map((item, idx) => `
                <tr>
                    <td>${idx + 1}</td>
                    <td><code>${escapeHtml(item.code || '-')}</code></td>
                    <td class="fw-medium">${escapeHtml(item.name)}</td>
                    <td>${escapeHtml(item.description || '-')}</td>
                    ${admin ? `<td class="text-end">
                        <button type="button" class="btn btn-sm btn-warning me-1" onclick="openEditModal(${item.id})">Edit</button>
                        <button type="button" class="btn btn-sm btn-danger" onclick="deleteCategory(${item.id})">Hapus</button>
                    </td>` : ''}
                </tr>
            `).join('');
        }
        function handleApiError(res, contextTarget = 'page') {
            if (res.status === 401) return;
            if (res.status === 403) {
                const msg = res.data?.message || 'Akses ditolak: Anda tidak memiliki izin untuk melakukan tindakan ini.';
                if (contextTarget === 'modal') {
                    const mAlert = document.getElementById('modalAlert');
                    mAlert.textContent = msg;
                    mAlert.classList.remove('d-none');
                } else showPageAlert('danger', msg);
                return;
            }
            if (res.status === 404) {
                showPageAlert('warning', res.data?.message || 'Data kategori tidak ditemukan.');
                return;
            }
            if (res.status === 422 && res.data?.errors) {
                Object.entries(res.data.errors).forEach(([field, messages]) => {
                    const input = document.getElementById(field);
                    const errEl = document.getElementById(`err-${field}`);
                    if (input) input.classList.add('is-invalid');
                    if (errEl && Array.isArray(messages) && messages.length) errEl.textContent = messages[0];
                });
                const mAlert = document.getElementById('modalAlert');
                mAlert.textContent = res.data.message || 'Periksa kembali isian formulir.';
                mAlert.classList.remove('d-none');
                return;
            }
            showPageAlert('danger', res.data?.message || `Terjadi kesalahan (HTTP ${res.status}).`);
        }
        async function loadCategories() {
            setLoading(true);
            try {
                const res = await sinarRequest('/api/categories');
                if (!res.ok) { handleApiError(res, 'page'); return; }
                const list = Array.isArray(res.data?.data) ? res.data.data : (Array.isArray(res.data) ? res.data : []);
                renderTable(list);
            } catch (_) {
                showPageAlert('danger', 'Gagal memuat data kategori dari server.');
            } finally {
                setLoading(false);
            }
        }
        function clearModalValidation() {
            document.getElementById('modalAlert').classList.add('d-none');
            ['code', 'name', 'description'].forEach((field) => {
                document.getElementById(field).classList.remove('is-invalid');
                document.getElementById(`err-${field}`).textContent = '';
            });
        }
        function setModalSaving(saving) {
            document.getElementById('btnSaveCategory').disabled = saving;
            document.getElementById('saveSpinner').classList.toggle('d-none', !saving);
            document.getElementById('saveLabel').textContent = saving ? 'Menyimpan...' : 'Simpan';
        }
        document.getElementById('btnOpenCreate').addEventListener('click', () => {
            clearModalValidation();
            document.getElementById('categoryId').value = '';
            document.getElementById('code').value = '';
            document.getElementById('name').value = '';
            document.getElementById('description').value = '';
            document.getElementById('categoryModalLabel').textContent = 'Tambah Kategori';
            categoryModal.show();
        });
        window.openEditModal = function (id) {
            const item = categoriesCache.find((c) => Number(c.id) === Number(id));
            if (!item) { showPageAlert('warning', 'Data kategori tidak ditemukan.'); return; }
            clearModalValidation();
            document.getElementById('categoryId').value = item.id;
            document.getElementById('code').value = item.code || '';
            document.getElementById('name').value = item.name || '';
            document.getElementById('description').value = item.description || '';
            document.getElementById('categoryModalLabel').textContent = 'Edit Kategori';
            categoryModal.show();
        };
        document.getElementById('categoryForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            clearModalValidation();
            const id = document.getElementById('categoryId').value;
            const payload = {
                code: document.getElementById('code').value.trim(),
                name: document.getElementById('name').value.trim(),
                description: document.getElementById('description').value.trim() || null,
            };
            setModalSaving(true);
            try {
                const res = await sinarRequest(id ? `/api/categories/${id}` : '/api/categories', {
                    method: id ? 'PUT' : 'POST',
                    body: JSON.stringify(payload),
                });
                if (!res.ok) { handleApiError(res, 'modal'); return; }
                categoryModal.hide();
                showPageAlert('success', id ? 'Kategori berhasil diperbarui.' : 'Kategori berhasil ditambahkan.');
                await loadCategories();
            } catch (_) {
                const mAlert = document.getElementById('modalAlert');
                mAlert.textContent = 'Terjadi kesalahan jaringan saat menyimpan data.';
                mAlert.classList.remove('d-none');
            } finally {
                setModalSaving(false);
            }
        });
        window.deleteCategory = async function (id) {
            if (!confirm('Yakin ingin menghapus kategori ini?')) return;
            hidePageAlert();
            try {
                const res = await sinarRequest(`/api/categories/${id}`, { method: 'DELETE' });
                if (!res.ok) { handleApiError(res, 'page'); return; }
                showPageAlert('success', 'Kategori berhasil dihapus.');
                await loadCategories();
            } catch (_) {
                showPageAlert('danger', 'Gagal menghapus kategori.');
            }
        };
        document.getElementById('btnLogout').addEventListener('click', async () => {
            await sinarRequest('/api/logout', { method: 'POST' });
            clearSession();
            window.location.href = '/login';
        });
        if (!getToken()) { window.location.href = '/login'; }
        else { applyRoleUI(); loadCategories(); }
    </script>
</body>
</html>
