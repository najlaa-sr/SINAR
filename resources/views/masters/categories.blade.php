@extends('layouts.app')

@section('title', 'Master Kategori')
@section('page-title', 'Master Kategori')
@section('page-subtitle', 'Kelola data kategori perlengkapan studio')

@section('page-actions')
    <button type="button" id="btnOpenCreate" class="btn btn-sinar-primary d-none" data-role-only="admin">
        + Tambah Kategori
    </button>
@endsection

@push('styles')
<style>
    .sinar-code-badge {
        background-color: var(--sinar-cream);
        color: var(--sinar-pink-dark);
        border: 1px solid var(--sinar-border);
        border-radius: 8px;
        padding: 0.2rem 0.5rem;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .btn-sinar-edit {
        background-color: var(--sinar-amber-soft);
        border: 1px solid #e6cfa3;
        color: var(--sinar-amber-dark);
    }

    .btn-sinar-edit:hover {
        background-color: #f3dfb8;
        color: var(--sinar-amber-dark);
    }
</style>
@endpush

@section('content')
    <div id="alertBox" class="alert d-none" role="alert"></div>

    <div class="card sinar-card border-0">
        <div class="card-body p-3 p-md-4">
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

    <div class="modal fade" id="categoryModal" tabindex="-1" aria-labelledby="categoryModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow">
                <form id="categoryForm" novalidate>
                    <div class="modal-header">
                        <h2 class="modal-title h5 fw-bold mb-0" id="categoryModalLabel">Tambah Kategori</h2>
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
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" id="btnSaveCategory" class="btn btn-sinar-primary">
                            <span id="saveSpinner" class="spinner-border spinner-border-sm d-none me-1" role="status"></span>
                            <span id="saveLabel">Simpan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const STORAGE_TOKEN_KEY = 'sinar_token';
        const STORAGE_USER_KEY = 'sinar_user';

        function getToken() {
            if (window.SinarAuth && typeof window.SinarAuth.getToken === 'function') {
                return window.SinarAuth.getToken();
            }
            return localStorage.getItem(STORAGE_TOKEN_KEY);
        }

        function getUser() {
            if (window.SinarAuth && typeof window.SinarAuth.getUser === 'function') {
                return window.SinarAuth.getUser();
            }
            const raw = localStorage.getItem(STORAGE_USER_KEY);
            if (!raw) return null;
            try { return JSON.parse(raw); } catch (_) { return null; }
        }

        function clearSession() {
            if (window.SinarAuth && typeof window.SinarAuth.clearSession === 'function') {
                window.SinarAuth.clearSession();
                return;
            }
            localStorage.removeItem(STORAGE_TOKEN_KEY);
            localStorage.removeItem(STORAGE_USER_KEY);
        }

        function isAdmin() {
            if (window.SinarAuth && typeof window.SinarAuth.isAdmin === 'function') {
                return Boolean(window.SinarAuth.isAdmin());
            }
            return (getUser()?.role || '').toLowerCase() === 'admin';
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

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        document.addEventListener('DOMContentLoaded', function () {
            if (!getToken()) {
                window.location.href = '/login';
                return;
            }

            const alertBox = document.getElementById('alertBox');
            const loadingState = document.getElementById('loadingState');
            const emptyState = document.getElementById('emptyState');
            const tableWrapper = document.getElementById('tableWrapper');
            const categoriesTbody = document.getElementById('categoriesTbody');
            const btnOpenCreate = document.getElementById('btnOpenCreate');
            const thActions = document.getElementById('thActions');
            const categoryForm = document.getElementById('categoryForm');
            const modalEl = document.getElementById('categoryModal');
            const categoryModal = (modalEl && window.bootstrap && window.bootstrap.Modal)
                ? window.bootstrap.Modal.getOrCreateInstance(modalEl)
                : null;

            let categoriesCache = [];

            function showPageAlert(type, message) {
                if (!alertBox) return;
                alertBox.className = `alert alert-${type}`;
                alertBox.textContent = message;
                alertBox.classList.remove('d-none');
            }

            function hidePageAlert() {
                if (alertBox) alertBox.classList.add('d-none');
            }

            function notifySuccess(message) {
                if (typeof window.showSinarToast === 'function') {
                    window.showSinarToast(message, 'success');
                } else {
                    showPageAlert('success', message);
                }
            }

            function setLoading(isLoading) {
                if (loadingState) loadingState.classList.toggle('d-none', !isLoading);
                if (isLoading) {
                    if (emptyState) emptyState.classList.add('d-none');
                    if (tableWrapper) tableWrapper.classList.add('d-none');
                }
            }

            function applyRoleUI() {
                const admin = isAdmin();
                if (btnOpenCreate) btnOpenCreate.classList.toggle('d-none', !admin);
                if (thActions) thActions.classList.toggle('d-none', !admin);
            }

            function renderTable(items) {
                categoriesCache = Array.isArray(items) ? items : [];
                const admin = isAdmin();

                if (categoriesCache.length === 0) {
                    if (tableWrapper) tableWrapper.classList.add('d-none');
                    if (emptyState) emptyState.classList.remove('d-none');
                    return;
                }

                if (emptyState) emptyState.classList.add('d-none');
                if (tableWrapper) tableWrapper.classList.remove('d-none');

                if (categoriesTbody) {
                    categoriesTbody.innerHTML = categoriesCache.map((item, idx) => `
                        <tr>
                            <td>${idx + 1}</td>
                            <td><span class="sinar-code-badge">${escapeHtml(item.code || '-')}</span></td>
                            <td class="fw-semibold">${escapeHtml(item.name)}</td>
                            <td>${escapeHtml(item.description || '-')}</td>
                            ${admin ? `<td class="text-end">
                                <button type="button" class="btn btn-sm btn-sinar-edit me-1" onclick="openEditModal(${item.id})">Ubah</button>
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteCategory(${item.id})">Hapus</button>
                            </td>` : ''}
                        </tr>
                    `).join('');
                }
            }

            function handleApiError(res, contextTarget = 'page') {
                if (res.status === 401) return;

                if (res.status === 403) {
                    const msg = res.data?.message || 'Akses ditolak: Anda tidak memiliki izin untuk melakukan tindakan ini.';
                    if (contextTarget === 'modal') {
                        const mAlert = document.getElementById('modalAlert');
                        if (mAlert) {
                            mAlert.textContent = msg;
                            mAlert.classList.remove('d-none');
                        }
                    } else {
                        showPageAlert('danger', msg);
                    }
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
                        if (errEl && Array.isArray(messages) && messages.length) {
                            errEl.textContent = messages[0];
                        }
                    });
                    const mAlert = document.getElementById('modalAlert');
                    if (mAlert) {
                        mAlert.textContent = res.data.message || 'Periksa kembali isian formulir.';
                        mAlert.classList.remove('d-none');
                    }
                    return;
                }

                showPageAlert('danger', res.data?.message || `Terjadi kesalahan (HTTP ${res.status}).`);
            }

            async function loadCategories() {
                setLoading(true);
                try {
                    const res = await sinarRequest('/api/categories');
                    if (!res.ok) {
                        handleApiError(res, 'page');
                        return;
                    }
                    const list = Array.isArray(res.data?.data)
                        ? res.data.data
                        : (Array.isArray(res.data) ? res.data : []);
                    renderTable(list);
                } catch (_) {
                    showPageAlert('danger', 'Gagal memuat data kategori dari server.');
                } finally {
                    setLoading(false);
                }
            }

            function clearModalValidation() {
                const mAlert = document.getElementById('modalAlert');
                if (mAlert) mAlert.classList.add('d-none');

                ['code', 'name', 'description'].forEach((field) => {
                    const input = document.getElementById(field);
                    const errEl = document.getElementById(`err-${field}`);
                    if (input) input.classList.remove('is-invalid');
                    if (errEl) errEl.textContent = '';
                });
            }

            function setModalSaving(saving) {
                const btnSave = document.getElementById('btnSaveCategory');
                const spinner = document.getElementById('saveSpinner');
                const label = document.getElementById('saveLabel');
                if (btnSave) btnSave.disabled = saving;
                if (spinner) spinner.classList.toggle('d-none', !saving);
                if (label) label.textContent = saving ? 'Menyimpan...' : 'Simpan';
            }

            if (btnOpenCreate) {
                btnOpenCreate.addEventListener('click', () => {
                    clearModalValidation();
                    document.getElementById('categoryId').value = '';
                    document.getElementById('code').value = '';
                    document.getElementById('name').value = '';
                    document.getElementById('description').value = '';
                    document.getElementById('categoryModalLabel').textContent = 'Tambah Kategori';
                    if (categoryModal) categoryModal.show();
                });
            }

            window.openEditModal = function (id) {
                const item = categoriesCache.find((c) => Number(c.id) === Number(id));
                if (!item) {
                    showPageAlert('warning', 'Data kategori tidak ditemukan.');
                    return;
                }
                clearModalValidation();
                document.getElementById('categoryId').value = item.id;
                document.getElementById('code').value = item.code || '';
                document.getElementById('name').value = item.name || '';
                document.getElementById('description').value = item.description || '';
                document.getElementById('categoryModalLabel').textContent = 'Edit Kategori';
                if (categoryModal) categoryModal.show();
            };

            if (categoryForm) {
                categoryForm.addEventListener('submit', async (e) => {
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
                        if (!res.ok) {
                            handleApiError(res, 'modal');
                            return;
                        }
                        if (categoryModal) categoryModal.hide();
                        notifySuccess(id ? 'Kategori berhasil diperbarui.' : 'Kategori berhasil ditambahkan.');
                        await loadCategories();
                    } catch (_) {
                        const mAlert = document.getElementById('modalAlert');
                        if (mAlert) {
                            mAlert.textContent = 'Terjadi kesalahan jaringan saat menyimpan data.';
                            mAlert.classList.remove('d-none');
                        }
                    } finally {
                        setModalSaving(false);
                    }
                });
            }

            window.deleteCategory = async function (id) {
                if (!confirm('Yakin ingin menghapus kategori ini?')) return;
                hidePageAlert();
                try {
                    const res = await sinarRequest(`/api/categories/${id}`, { method: 'DELETE' });
                    if (!res.ok) {
                        handleApiError(res, 'page');
                        return;
                    }
                    notifySuccess('Kategori berhasil dihapus.');
                    await loadCategories();
                } catch (_) {
                    showPageAlert('danger', 'Gagal menghapus kategori.');
                }
            };

            applyRoleUI();
            loadCategories();
        });
    })();
</script>
@endpush