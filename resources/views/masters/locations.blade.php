@extends('layouts.app')

@section('title', 'Master Lokasi Studio — SINAR')
@section('page-header', '1')
@section('page-title', 'Master Lokasi Studio')
@section('page-subtitle', 'Kelola daftar ruangan atau lokasi penyimpanan perlengkapan studio.')

@section('page-actions')
    <button type="button"
            class="btn btn-sinar-primary btn-sm px-3"
            data-role-only="admin"
            onclick="openCreateLocationModal()">
        <i class="bi bi-plus-lg me-1"></i>Tambah Lokasi
    </button>
@endsection

@section('content')
    <div class="sinar-card p-3 p-md-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div class="input-group input-group-sm" style="max-width: 300px;">
                <input type="text"
                       id="locationSearch"
                       class="form-control"
                       placeholder="Cari kode, nama, atau lantai/gedung..."
                       oninput="renderLocations()">
            </div>
            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="loadLocations()">
                <i class="bi bi-arrow-clockwise me-1"></i>Muat Ulang
            </button>
        </div>

        <div id="locationPageAlert" class="alert alert-danger d-none small py-2" role="alert"></div>

        {{-- Kondisi 1: Loading State --}}
        <div id="locationLoading" class="text-center py-5 text-muted">
            <div class="spinner-border spinner-border-sm me-2" role="status"></div>
            Memuat data lokasi...
        </div>

        {{-- Kondisi 2: Empty State --}}
        <div id="locationEmpty" class="text-center py-5 text-muted d-none">
            <p class="mb-1 fw-semibold">Belum ada data lokasi studio</p>
            <p class="small mb-0">Data lokasi ruangan studio akan tampil di sini.</p>
        </div>

        {{-- Tabel Responsif --}}
        <div id="locationTableWrap" class="table-responsive d-none">
            <table class="table table-hover align-middle mb-0">
                <thead class="small text-muted" style="background-color: var(--sinar-cream);">
                    <tr>
                        <th style="width: 56px;">No</th>
                        <th>Kode</th>
                        <th>Nama Lokasi</th>
                        <th>Lantai / Gedung</th>
                        <th>Keterangan</th>
                        <th data-role-only="admin" class="text-end" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="locationTableBody" class="small"></tbody>
            </table>
        </div>
    </div>

    {{-- 1 Modal Standar untuk Tambah & Ubah --}}
    <div class="modal fade" id="locationModal" tabindex="-1" aria-labelledby="locationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow" style="border-radius: 14px;">
                <form id="locationForm" novalidate>
                    <div class="modal-header border-bottom" style="border-color: var(--sinar-border) !important;">
                        <h6 class="modal-title fw-bold" id="locationModalLabel">Tambah Lokasi</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="locationId">
                        <div id="locationModalAlert" class="alert alert-danger d-none small py-2"></div>

                        <div class="mb-3">
                            <label for="locationCode" class="form-label small fw-semibold">Kode Lokasi <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="locationCode" name="code" placeholder="Contoh: STD-A" required>
                            <div class="invalid-feedback" id="err-location-code"></div>
                        </div>

                        <div class="mb-3">
                            <label for="locationName" class="form-label small fw-semibold">Nama Lokasi <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="locationName" name="name" required>
                            <div class="invalid-feedback" id="err-location-name"></div>
                        </div>

                        <div class="mb-3">
                            <label for="locationFloorOrBuilding" class="form-label small fw-semibold">Lantai / Gedung <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="locationFloorOrBuilding" name="floor_or_building" placeholder="Contoh: Lantai 1 / Gedung Utama" required>
                            <div class="invalid-feedback" id="err-location-floor_or_building"></div>
                        </div>

                        <div class="mb-0">
                            <label for="locationDescription" class="form-label small fw-semibold">Keterangan</label>
                            <textarea class="form-control" id="locationDescription" name="description" rows="3"></textarea>
                            <div class="invalid-feedback" id="err-location-description"></div>
                        </div>
                    </div>
                    <div class="modal-footer border-top" style="border-color: var(--sinar-border) !important;">
                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" id="locationSaveBtn" class="btn btn-sinar-primary btn-sm px-3">
                            <span id="locationSaveSpinner" class="spinner-border spinner-border-sm d-none me-1"></span>
                            <span id="locationSaveLabel">Simpan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    let locationsData = [];
    let locationModalInstance = null;

    function escapeHtml(text) {
        return String(text ?? '')
            .replace(/&/g, '&')
            .replace(/</g, '<')
            .replace(/>/g, '>')
            .replace(/"/g, '"');
    }

    function setLocationLoading(isLoading) {
        document.getElementById('locationLoading').classList.toggle('d-none', !isLoading);
        if (isLoading) {
            document.getElementById('locationEmpty').classList.add('d-none');
            document.getElementById('locationTableWrap').classList.add('d-none');
        }
    }

    function showLocationPageAlert(msg) {
        const el = document.getElementById('locationPageAlert');
        el.textContent = msg;
        el.classList.remove('d-none');
    }

    function hideLocationPageAlert() {
        document.getElementById('locationPageAlert').classList.add('d-none');
    }

    function clearLocationModalValidation() {
        document.getElementById('locationModalAlert').classList.add('d-none');
        [
            { inputId: 'locationCode', errId: 'err-location-code' },
            { inputId: 'locationName', errId: 'err-location-name' },
            { inputId: 'locationFloorOrBuilding', errId: 'err-location-floor_or_building' },
            { inputId: 'locationDescription', errId: 'err-location-description' },
        ].forEach(({ inputId, errId }) => {
            document.getElementById(inputId).classList.remove('is-invalid');
            document.getElementById(errId).textContent = '';
        });
    }

    function setLocationSaving(saving) {
        document.getElementById('locationSaveBtn').disabled = saving;
        document.getElementById('locationSaveSpinner').classList.toggle('d-none', !saving);
        document.getElementById('locationSaveLabel').textContent = saving ? 'Menyimpan...' : 'Simpan';
    }

    function applyLocationRoleButtons() {
        const admin = window.SinarAuth && window.SinarAuth.isAdmin();
        document.querySelectorAll('#locationTableWrap [data-role-only="admin"]').forEach((el) => {
            el.classList.toggle('sinar-hidden-by-role', !admin);
        });
    }

    function renderLocations() {
        const keyword = (document.getElementById('locationSearch').value || '').trim().toLowerCase();
        const filtered = keyword
            ? locationsData.filter((item) =>
                String(item.code || '').toLowerCase().includes(keyword) ||
                String(item.name || '').toLowerCase().includes(keyword) ||
                String(item.floor_or_building || '').toLowerCase().includes(keyword) ||
                String(item.description || '').toLowerCase().includes(keyword)
            )
            : locationsData;

        const emptyEl = document.getElementById('locationEmpty');
        const wrapEl = document.getElementById('locationTableWrap');
        const tbodyEl = document.getElementById('locationTableBody');
        const admin = window.SinarAuth && window.SinarAuth.isAdmin();

        if (!filtered.length) {
            wrapEl.classList.add('d-none');
            emptyEl.classList.remove('d-none');
            return;
        }

        emptyEl.classList.add('d-none');
        wrapEl.classList.remove('d-none');

        tbodyEl.innerHTML = filtered.map((item, idx) => `
            <tr>
                <td>${idx + 1}</td>
                <td><code>${escapeHtml(item.code || '-')}</code></td>
                <td class="fw-semibold">${escapeHtml(item.name)}</td>
                <td>${escapeHtml(item.floor_or_building || '-')}</td>
                <td class="text-muted">${escapeHtml(item.description || '-')}</td>
                ${admin ? `
                    <td class="text-end">
                        <button type="button" class="btn btn-outline-secondary btn-sm me-1" onclick="openEditLocationModal(${item.id})">Ubah</button>
                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="deleteLocationItem(${item.id})">Hapus</button>
                    </td>
                ` : ''}
            </tr>
        `).join('');

        applyLocationRoleButtons();
    }

    function handleLocationError(res, target = 'page') {
        if (res.status === 401) return;
        if (res.status === 422 && res.errors) {
            const fieldMap = {
                code: { inputId: 'locationCode', errId: 'err-location-code' },
                name: { inputId: 'locationName', errId: 'err-location-name' },
                floor_or_building: { inputId: 'locationFloorOrBuilding', errId: 'err-location-floor_or_building' },
                description: { inputId: 'locationDescription', errId: 'err-location-description' },
            };
            Object.entries(res.errors).forEach(([field, messages]) => {
                const targetField = fieldMap[field];
                if (targetField) {
                    document.getElementById(targetField.inputId).classList.add('is-invalid');
                    if (Array.isArray(messages) && messages.length) {
                        document.getElementById(targetField.errId).textContent = messages[0];
                    }
                }
            });
            const mAlert = document.getElementById('locationModalAlert');
            mAlert.textContent = res.message || 'Periksa kembali isian lokasi.';
            mAlert.classList.remove('d-none');
            return;
        }
        if (target === 'modal') {
            const mAlert = document.getElementById('locationModalAlert');
            mAlert.textContent = res.message;
            mAlert.classList.remove('d-none');
        } else {
            showLocationPageAlert(res.message);
        }
    }

    async function loadLocations() {
        hideLocationPageAlert();
        setLocationLoading(true);
        try {
            const res = await window.sinarRequest('/api/locations');
            if (!res.ok) {
                handleLocationError(res, 'page');
                return;
            }
            locationsData = Array.isArray(res.data) ? res.data : (Array.isArray(res.data?.data) ? res.data.data : []);
            renderLocations();
        } finally {
            setLocationLoading(false);
        }
    }

    function openCreateLocationModal() {
        clearLocationModalValidation();
        document.getElementById('locationId').value = '';
        document.getElementById('locationCode').value = '';
        document.getElementById('locationName').value = '';
        document.getElementById('locationFloorOrBuilding').value = '';
        document.getElementById('locationDescription').value = '';
        document.getElementById('locationModalLabel').textContent = 'Tambah Lokasi';
        locationModalInstance.show();
    }

    function openEditLocationModal(id) {
        const item = locationsData.find((l) => Number(l.id) === Number(id));
        if (!item) {
            window.sinarNotify('Data lokasi tidak ditemukan.', 'warning');
            return;
        }
        clearLocationModalValidation();
        document.getElementById('locationId').value = item.id;
        document.getElementById('locationCode').value = item.code || '';
        document.getElementById('locationName').value = item.name || '';
        document.getElementById('locationFloorOrBuilding').value = item.floor_or_building || '';
        document.getElementById('locationDescription').value = item.description || '';
        document.getElementById('locationModalLabel').textContent = 'Ubah Lokasi';
        locationModalInstance.show();
    }

    async function deleteLocationItem(id) {
        if (!confirm('Yakin ingin menghapus lokasi ini?')) return;
        hideLocationPageAlert();
        const res = await window.sinarRequest(`/api/locations/${id}`, { method: 'DELETE' });
        if (!res.ok) {
            handleLocationError(res, 'page');
            return;
        }
        window.sinarNotify('Lokasi berhasil dihapus.', 'success');
        await loadLocations();
    }

    document.addEventListener('DOMContentLoaded', function () {
        locationModalInstance = new bootstrap.Modal(document.getElementById('locationModal'));

        document.getElementById('locationForm').addEventListener('submit', async function (e) {
            e.preventDefault();
            clearLocationModalValidation();

            const id = document.getElementById('locationId').value;
            const payload = {
                code: document.getElementById('locationCode').value.trim(),
                name: document.getElementById('locationName').value.trim(),
                floor_or_building: document.getElementById('locationFloorOrBuilding').value.trim(),
                description: document.getElementById('locationDescription').value.trim() || null,
            };

            setLocationSaving(true);
            try {
                const res = await window.sinarRequest(id ? `/api/locations/${id}` : '/api/locations', {
                    method: id ? 'PUT' : 'POST',
                    body: payload,
                });
                if (!res.ok) {
                    handleLocationError(res, 'modal');
                    return;
                }
                locationModalInstance.hide();
                window.sinarNotify(id ? 'Lokasi berhasil diperbarui.' : 'Lokasi berhasil ditambahkan.', 'success');
                await loadLocations();
            } finally {
                setLocationSaving(false);
            }
        });

        loadLocations();
    });
</script>
@endpush
