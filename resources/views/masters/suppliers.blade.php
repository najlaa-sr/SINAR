@extends('layouts.app')

@section('title', 'Master Pemasok — SINAR')
@section('page-header', '1')
@section('page-title', 'Master Pemasok')
@section('page-subtitle', 'Kelola daftar pemasok perlengkapan studio SINAR.')

@section('page-actions')
    <button type="button"
            class="btn btn-sinar-primary btn-sm px-3"
            data-role-only="admin"
            onclick="openCreateSupplierModal()">
        + Tambah Pemasok
    </button>
@endsection

@section('content')
    <div class="sinar-card p-3 p-md-4">
        {{-- Baris Pencarian & Muat Ulang --}}
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div class="input-group input-group-sm" style="max-width: 300px;">
                <input type="text"
                       id="supplierSearch"
                       class="form-control"
                       placeholder="Cari nama atau kontak pemasok..."
                       oninput="handleSearchSupplier()">
            </div>
            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="loadSuppliers()">
                Muat Ulang
            </button>
        </div>

        {{-- Alert Error Global Halaman --}}
        <div id="supplierPageAlert" class="alert alert-danger d-none small py-2" role="alert"></div>

        {{-- Kondisi 1: Loading State --}}
        <div id="supplierLoading" class="text-center py-5 text-muted">
            <div class="spinner-border spinner-border-sm me-2" role="status"></div>
            Memuat data pemasok...
        </div>

        {{-- Kondisi 2: Empty State --}}
        <div id="supplierEmpty" class="text-center py-5 text-muted d-none">
            <p class="mb-1 fw-semibold">Belum ada data pemasok</p>
            <p class="small mb-0">Data pemasok yang ditambahkan akan tampil di sini.</p>
        </div>

        {{-- Tabel Responsif --}}
        <div id="supplierTableWrap" class="table-responsive d-none">
            <table class="table table-hover align-middle mb-0">
                <thead class="small text-muted" style="background-color: var(--sinar-cream);">
                    <tr>
                        <th style="width: 56px;">No</th>
                        <th>Nama Pemasok</th>
                        <th>Kontak / Telepon</th>
                        <th>Alamat</th>
                        <th data-role-only="admin" class="text-end" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="supplierTableBody" class="small"></tbody>
            </table>
        </div>
    </div>

    {{-- 1 Modal Standar untuk Tambah & Ubah --}}
    <div class="modal fade" id="supplierModal" tabindex="-1" aria-labelledby="supplierModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow" style="border-radius: 14px;">
                <form id="supplierForm" novalidate>
                    <div class="modal-header border-bottom" style="border-color: var(--sinar-border) !important;">
                        <h6 class="modal-title fw-bold" id="supplierModalLabel">Tambah Pemasok</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="supplierId">

                        <div id="supplierModalAlert" class="alert alert-danger d-none small py-2"></div>

                        <div class="mb-3">
                            <label for="supplierName" class="form-label small fw-semibold">Nama Pemasok <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" id="supplierName" name="name" required>
                            <div class="invalid-feedback" id="err-name"></div>
                        </div>

                        <div class="mb-3">
                            <label for="supplierPhone" class="form-label small fw-semibold">Nomor Telepon / Kontak</label>
                            <input type="text" class="form-control form-control-sm" id="supplierPhone" name="phone">
                            <div class="invalid-feedback" id="err-phone"></div>
                        </div>

                        <div class="mb-0">
                            <label for="supplierAddress" class="form-label small fw-semibold">Alamat</label>
                            <textarea class="form-control form-control-sm" id="supplierAddress" name="address" rows="2"></textarea>
                            <div class="invalid-feedback" id="err-address"></div>
                        </div>
                    </div>
                    <div class="modal-footer border-top" style="border-color: var(--sinar-border) !important;">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sinar-primary btn-sm px-3" id="supplierSubmitBtn">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    let allSuppliers = [];
    let supplierModalInstance = null;

    document.addEventListener('DOMContentLoaded', function () {
        const modalEl = document.getElementById('supplierModal');
        if (modalEl) {
            supplierModalInstance = new bootstrap.Modal(modalEl);
        }

        document.getElementById('supplierForm').addEventListener('submit', submitSupplierForm);
        loadSuppliers();
    });

    function setSupplierState(state, message = '') {
        document.getElementById('supplierLoading').classList.toggle('d-none', state !== 'loading');
        document.getElementById('supplierEmpty').classList.toggle('d-none', state !== 'empty');
        document.getElementById('supplierTableWrap').classList.toggle('d-none', state !== 'table');

        const alertEl = document.getElementById('supplierPageAlert');
        if (state === 'error') {
            alertEl.textContent = message || 'Gagal memuat data pemasok.';
            alertEl.classList.remove('d-none');
        } else {
            alertEl.classList.add('d-none');
        }
    }

    async function loadSuppliers() {
        setSupplierState('loading');
        const res = await window.sinarRequest('/api/suppliers');

        if (!res.ok) {
            setSupplierState('error', res.message);
            return;
        }

        allSuppliers = Array.isArray(res.data) ? res.data : (res.data?.data ?? []);
        renderSuppliers(allSuppliers);
    }

    function handleSearchSupplier() {
        const keyword = document.getElementById('supplierSearch').value.trim().toLowerCase();
        if (!keyword) {
            renderSuppliers(allSuppliers);
            return;
        }

        const filtered = allSuppliers.filter((s) =>
            (s.name || '').toLowerCase().includes(keyword) ||
            (s.phone || s.contact || '').toLowerCase().includes(keyword) ||
            (s.address || '').toLowerCase().includes(keyword)
        );
        renderSuppliers(filtered);
    }

    function renderSuppliers(rows) {
        const tbody = document.getElementById('supplierTableBody');
        const isAdmin = window.SinarAuth && window.SinarAuth.isAdmin();

        if (!rows || rows.length === 0) {
            tbody.innerHTML = '';
            setSupplierState('empty');
            return;
        }

        tbody.innerHTML = rows.map((item, idx) => `
            <tr>
                <td>${idx + 1}</td>
                <td class="fw-semibold">${escapeHtml(item.name || '-')}</td>
                <td>${escapeHtml(item.phone || item.contact || '-')}</td>
                <td>${escapeHtml(item.address || '-')}</td>
                ${isAdmin ? `
                    <td class="text-end">
                        <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 me-1"
                                onclick='openEditSupplierModal(${JSON.stringify(item).replace(/'/g, "&#39;")})'>
                            Ubah
                        </button>
                        <button type="button" class="btn btn-outline-danger btn-sm py-0 px-2"
                                onclick="deleteSupplier(${item.id}, '${escapeHtml(item.name || '')}')">
                            Hapus
                        </button>
                    </td>
                ` : ''}
            </tr>
        `).join('');

        setSupplierState('table');
    }

    function clearModalValidation() {
        const alertEl = document.getElementById('supplierModalAlert');
        alertEl.classList.add('d-none');
        alertEl.textContent = '';

        ['name', 'phone', 'address'].forEach((field) => {
            const input = document.getElementById(`supplier${field.charAt(0).toUpperCase() + field.slice(1)}`);
            const err = document.getElementById(`err-${field}`);
            if (input) input.classList.remove('is-invalid');
            if (err) err.textContent = '';
        });
    }

    function openCreateSupplierModal() {
        clearModalValidation();
        document.getElementById('supplierId').value = '';
        document.getElementById('supplierName').value = '';
        document.getElementById('supplierPhone').value = '';
        document.getElementById('supplierAddress').value = '';
        document.getElementById('supplierModalLabel').textContent = 'Tambah Pemasok';
        document.getElementById('supplierSubmitBtn').textContent = 'Simpan';
        supplierModalInstance.show();
    }

    function openEditSupplierModal(item) {
        clearModalValidation();
        document.getElementById('supplierId').value = item.id ?? '';
        document.getElementById('supplierName').value = item.name ?? '';
        document.getElementById('supplierPhone').value = item.phone ?? item.contact ?? '';
        document.getElementById('supplierAddress').value = item.address ?? '';
        document.getElementById('supplierModalLabel').textContent = 'Ubah Pemasok';
        document.getElementById('supplierSubmitBtn').textContent = 'Simpan Perubahan';
        supplierModalInstance.show();
    }

    async function submitSupplierForm(e) {
        e.preventDefault();
        clearModalValidation();

        const id = document.getElementById('supplierId').value;
        const payload = {
            name: document.getElementById('supplierName').value.trim(),
            phone: document.getElementById('supplierPhone').value.trim(),
            address: document.getElementById('supplierAddress').value.trim(),
        };

        const btn = document.getElementById('supplierSubmitBtn');
        btn.disabled = true;
        btn.textContent = 'Menyimpan...';

        const isEdit = Boolean(id);
        const res = await window.sinarRequest(isEdit ? `/api/suppliers/${id}` : '/api/suppliers', {
            method: isEdit ? 'PUT' : 'POST',
            body: payload,
        });

        btn.disabled = false;
        btn.textContent = isEdit ? 'Simpan Perubahan' : 'Simpan';

        if (!res.ok) {
            if (res.status === 422 && res.errors) {
                Object.entries(res.errors).forEach(([field, messages]) => {
                    const input = document.getElementById(`supplier${field.charAt(0).toUpperCase() + field.slice(1)}`);
                    const err = document.getElementById(`err-${field}`);
                    if (input) input.classList.add('is-invalid');
                    if (err) err.textContent = Array.isArray(messages) ? messages[0] : messages;
                });
            }
            const alertEl = document.getElementById('supplierModalAlert');
            alertEl.textContent = res.message || 'Gagal menyimpan data pemasok.';
            alertEl.classList.remove('d-none');
            return;
        }

        supplierModalInstance.hide();
        window.sinarNotify(isEdit ? 'Data pemasok berhasil diperbarui.' : 'Pemasok baru berhasil ditambahkan.', 'success');
        await loadSuppliers();
    }

    async function deleteSupplier(id, name) {
        if (!confirm(`Hapus pemasok "${name}"?`)) return;

        const res = await window.sinarRequest(`/api/suppliers/${id}`, {
            method: 'DELETE',
        });

        if (!res.ok) {
            window.sinarNotify(res.message || 'Gagal menghapus pemasok.', 'error');
            return;
        }

        window.sinarNotify('Pemasok berhasil dihapus.', 'success');
        await loadSuppliers();
    }

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }
</script>
@endpush