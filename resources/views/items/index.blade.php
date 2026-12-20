
@extends('layouts.app')

@section('title', 'Katalog Barang')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Katalog Barang</h3>
            <p class="text-muted mb-0">Kelola data barang dan informasi stok.</p>
        </div>

        <button class="btn btn-success" id="btnTambahBarang">
            <i class="bi bi-plus-circle me-1"></i> Tambah Barang
        </button>
    </div>

    <!-- Ringkasan -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="sinar-card p-3">
                <div class="text-muted small">Total Barang</div>
                <h3 class="fw-bold mb-0" id="totalBarang">0</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="sinar-card p-3">
                <div class="text-muted small">Barang Ditampilkan</div>
                <h3 class="fw-bold mb-0" id="jumlahDitampilkan">0</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="sinar-card p-3">
                <div class="text-muted small">Halaman</div>
                <h3 class="fw-bold mb-0" id="infoHalaman">1</h3>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="sinar-card p-3 mb-4">
        <div class="row g-3">
            <div class="col-lg-4">
                <label class="form-label">Cari Barang</label>
                <input type="search" class="form-control" id="searchBarang"
                       placeholder="Cari nama barang atau SKU...">
            </div>

            <div class="col-lg-3">
                <label class="form-label">Kategori</label>
                <select class="form-select" id="filterKategori">
                    <option value="">Semua Kategori</option>
                </select>
            </div>

            <div class="col-lg-3">
                <label class="form-label">Lokasi</label>
                <select class="form-select" id="filterLokasi">
                    <option value="">Semua Lokasi</option>
                </select>
            </div>

            <div class="col-lg-2 d-flex align-items-end">
                <button class="btn btn-outline-secondary w-100" id="btnResetFilter">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                </button>
            </div>
        </div>

        <div class="mt-3">
            <button class="btn btn-outline-warning btn-sm" id="btnStokMenipis">
                <i class="bi bi-exclamation-triangle me-1"></i>
                Tampilkan Stok Menipis
            </button>
        </div>
    </div>

    <!-- Tabel Barang -->
    <div class="sinar-card p-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Daftar Barang</h5>
            <span class="badge bg-light text-dark" id="statusFilter">Semua Barang</span>
        </div>

        <div id="loadingBarang" class="text-center py-5 d-none">
            <div class="spinner-border text-success" role="status"></div>
            <p class="text-muted mt-2 mb-0">Memuat data barang...</p>
        </div>

        <div id="errorBarang" class="alert alert-danger d-none"></div>

        <div id="emptyBarang" class="text-center py-5 d-none">
            <i class="bi bi-inbox fs-1 text-muted"></i>
            <p class="text-muted mt-2 mb-0">Belum ada data barang.</p>
        </div>

        <div class="table-responsive" id="tableWrapper">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>SKU</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Stok</th>
                        <th>Stok Minimum</th>
                        <th>Kondisi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabelBarang"></tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
            <small class="text-muted" id="infoData">Menampilkan data barang</small>
            <div class="btn-group">
                <button class="btn btn-outline-secondary btn-sm" id="btnSebelumnya">
                    <i class="bi bi-chevron-left"></i> Sebelumnya
                </button>
                <button class="btn btn-outline-secondary btn-sm" id="btnSelanjutnya">
                    Selanjutnya <i class="bi bi-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah/Edit Barang -->
<div class="modal fade" id="modalBarang" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="formBarang">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="judulModal">Tambah Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" id="barangId">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">SKU <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="sku" maxlength="50" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nama Barang <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama" maxlength="150" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select class="form-select" id="kategori" required>
                                <option value="">Pilih Kategori</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Lokasi <span class="text-danger">*</span></label>
                            <select class="form-select" id="lokasi" required>
                                <option value="">Pilih Lokasi</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Satuan</label>
                            <input type="text" class="form-control" id="satuan"
                                   maxlength="30" value="unit">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Stok</label>
                            <input type="number" class="form-control" id="stok"
                                   min="0" value="0">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Stok Minimum</label>
                            <input type="number" class="form-control" id="stokMinimum"
                                   min="0" value="0">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Kondisi Barang</label>
                            <select class="form-select" id="kondisi">
                                <option value="baik">Baik</option>
                                <option value="rusak">Rusak</option>
                                <option value="perlu_perbaikan">Perlu Perbaikan</option>
                            </select>
                        </div>
                    </div>

                    <div class="alert alert-danger mt-3 d-none" id="formError"></div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-success" id="btnSimpan">
                        <span id="teksSimpan">Simpan Barang</span>
                        <span class="spinner-border spinner-border-sm d-none"
                              id="spinnerSimpan"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const isAdmin = window.SinarAuth && window.SinarAuth.isAdmin();

    const state = {
        page: 1,
        lastPage: 1,
        lowStock: new URLSearchParams(window.location.search).get('low_stock') === '1',
        items: []
    };

    const modalElement = document.getElementById('modalBarang');
    const modal = new bootstrap.Modal(modalElement);

    const el = id => document.getElementById(id);

    function notify(message, type = 'success') {
        if (typeof window.sinarNotify === 'function') {
            window.sinarNotify(message, type);
        } else if (typeof window.showSinarToast === 'function') {
            window.showSinarToast(message, type);
        } else {
            alert(message);
        }
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    function showLoading(show) {
        el('loadingBarang').classList.toggle('d-none', !show);
        el('tableWrapper').classList.toggle('d-none', show);
    }

    function extractRows(result) {
        const data = result?.data;

        if (Array.isArray(data)) return data;
        if (Array.isArray(data?.data)) return data.data;

        return [];
    }

    async function loadMasterData() {
        const [categoriesResult, locationsResult] = await Promise.all([
            window.sinarRequest('/api/categories'),
            window.sinarRequest('/api/locations')
        ]);

        if (!categoriesResult.ok || !locationsResult.ok) {
            notify('Gagal memuat kategori atau lokasi.', 'error');
            return;
        }

        const categories = extractRows(categoriesResult);
        const locations = extractRows(locationsResult);

        const categoryOptions = categories.map(category =>
            `<option value="${category.id}">${escapeHtml(category.name)}</option>`
        ).join('');

        const locationOptions = locations.map(location =>
            `<option value="${location.id}">${escapeHtml(location.name)}</option>`
        ).join('');

        el('filterKategori').insertAdjacentHTML('beforeend', categoryOptions);
        el('kategori').insertAdjacentHTML('beforeend', categoryOptions);

        el('filterLokasi').insertAdjacentHTML('beforeend', locationOptions);
        el('lokasi').insertAdjacentHTML('beforeend', locationOptions);
    }

    async function loadItems() {
        showLoading(true);
        el('errorBarang').classList.add('d-none');
        el('emptyBarang').classList.add('d-none');

        const params = {
            page: state.page,
            per_page: 15,
            search: el('searchBarang').value.trim(),
            category_id: el('filterKategori').value,
            location_id: el('filterLokasi').value
        };

        if (state.lowStock) params.low_stock = 1;

        const result = await window.sinarRequest('/api/items', {
            params: params
        });

        showLoading(false);

        if (!result.ok) {
            el('errorBarang').textContent =
                result.message || 'Gagal mengambil data barang.';
            el('errorBarang').classList.remove('d-none');
            el('tabelBarang').innerHTML = '';
            return;
        }

        const pagination = result.data || {};
        state.items = Array.isArray(pagination.data) ? pagination.data : [];
        state.lastPage = pagination.last_page || 1;

        el('totalBarang').textContent = pagination.total ?? state.items.length;
        el('jumlahDitampilkan').textContent = state.items.length;
        el('infoHalaman').textContent = `${state.page} / ${state.lastPage}`;

        el('infoData').textContent =
            `Menampilkan ${pagination.from ?? 0} - ${pagination.to ?? 0} dari ${pagination.total ?? 0} barang`;

        el('btnSebelumnya').disabled = state.page <= 1;
        el('btnSelanjutnya').disabled = state.page >= state.lastPage;

        renderItems();
    }

    function renderItems() {
        const tbody = el('tabelBarang');

        if (state.items.length === 0) {
            tbody.innerHTML = '';
            el('emptyBarang').classList.remove('d-none');
            return;
        }

        el('emptyBarang').classList.add('d-none');

        tbody.innerHTML = state.items.map((item, index) => {
            const lowStock = Number(item.stock) <= Number(item.minimum_stock);

            const actionButtons = isAdmin ? `
                <button class="btn btn-sm btn-outline-primary btn-edit"
                        data-id="${item.id}" title="Edit">
                    <i class="bi bi-pencil"></i>
                </button>
                <button class="btn btn-sm btn-outline-danger btn-hapus"
                        data-id="${item.id}" title="Hapus">
                    <i class="bi bi-trash"></i>
                </button>
            ` : '<span class="text-muted small">Tidak tersedia</span>';

            return `
                <tr>
                    <td>${((state.page - 1) * 15) + index + 1}</td>
                    <td>${escapeHtml(item.sku)}</td>
                    <td class="fw-semibold">${escapeHtml(item.name)}</td>
                    <td>${escapeHtml(item.category?.name || '-')}</td>
                    <td>${escapeHtml(item.location?.name || '-')}</td>
                    <td>
                        <span class="badge ${lowStock ? 'bg-warning text-dark' : 'bg-success'}">
                            ${Number(item.stock)}
                        </span>
                    </td>
                    <td>${Number(item.minimum_stock)}</td>
                    <td>${escapeHtml(item.condition || 'baik')}</td>
                    <td>
                        <div class="d-flex gap-1">${actionButtons}</div>
                    </td>
                </tr>
            `;
        }).join('');
    }

    function resetForm() {
        el('formBarang').reset();
        el('barangId').value = '';
        el('stok').value = 0;
        el('stokMinimum').value = 0;
        el('satuan').value = 'unit';
        el('kondisi').value = 'baik';
        el('formError').classList.add('d-none');
        el('formError').textContent = '';
    }

    function openCreateModal() {
        resetForm();
        el('judulModal').textContent = 'Tambah Barang';
        el('teksSimpan').textContent = 'Simpan Barang';
        modal.show();
    }

    function openEditModal(item) {
        resetForm();

        el('judulModal').textContent = 'Edit Barang';
        el('teksSimpan').textContent = 'Simpan Perubahan';

        el('barangId').value = item.id;
        el('sku').value = item.sku || '';
        el('nama').value = item.name || '';
        el('kategori').value = item.category_id || '';
        el('lokasi').value = item.location_id || '';
        el('satuan').value = item.unit || 'unit';
        el('stok').value = item.stock ?? 0;
        el('stokMinimum').value = item.minimum_stock ?? 0;
        el('kondisi').value = item.condition || 'baik';

        modal.show();
    }

    async function saveItem(event) {
        event.preventDefault();

        const id = el('barangId').value;

        const payload = {
            sku: el('sku').value.trim(),
            name: el('nama').value.trim(),
            category_id: Number(el('kategori').value),
            location_id: Number(el('lokasi').value),
            unit: el('satuan').value.trim(),
            stock: Number(el('stok').value),
            minimum_stock: Number(el('stokMinimum').value),
            condition: el('kondisi').value
        };

        el('formError').classList.add('d-none');
        el('btnSimpan').disabled = true;
        el('spinnerSimpan').classList.remove('d-none');

        const result = await window.sinarRequest(
            id ? `/api/items/${id}` : '/api/items',
            {
                method: id ? 'PUT' : 'POST',
                body: payload
            }
        );

        el('btnSimpan').disabled = false;
        el('spinnerSimpan').classList.add('d-none');

        if (!result.ok) {
            let message = result.message || 'Data barang gagal disimpan.';

            if (result.errors) {
                message = Object.values(result.errors).flat().join(' ');
            }

            el('formError').textContent = message;
            el('formError').classList.remove('d-none');
            return;
        }

        modal.hide();
        notify(result.message || 'Data barang berhasil disimpan.');
        await loadItems();
    }

    async function deleteItem(id) {
        const item = state.items.find(row => String(row.id) === String(id));

        if (!item) return;

        if (!confirm(`Yakin ingin menghapus barang "${item.name}"?`)) {
            return;
        }

        const result = await window.sinarRequest(`/api/items/${id}`, {
            method: 'DELETE'
        });

        if (!result.ok) {
            notify(result.message || 'Barang gagal dihapus.', 'error');
            return;
        }

        notify(result.message || 'Barang berhasil dihapus.');
        await loadItems();
    }

    // Event pencarian dan filter
    let searchTimer;

    el('searchBarang').addEventListener('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            state.page = 1;
            loadItems();
        }, 400);
    });

    ['filterKategori', 'filterLokasi'].forEach(id => {
        el(id).addEventListener('change', () => {
            state.page = 1;
            loadItems();
        });
    });

    el('btnResetFilter').addEventListener('click', function () {
        el('searchBarang').value = '';
        el('filterKategori').value = '';
        el('filterLokasi').value = '';
        state.lowStock = false;
        state.page = 1;
        el('statusFilter').textContent = 'Semua Barang';
        el('btnStokMenipis').classList.remove('active');
        loadItems();
    });

    el('btnStokMenipis').addEventListener('click', function () {
        state.lowStock = !state.lowStock;
        state.page = 1;

        this.classList.toggle('active', state.lowStock);
        el('statusFilter').textContent =
            state.lowStock ? 'Stok Menipis' : 'Semua Barang';

        loadItems();
    });

    el('btnSebelumnya').addEventListener('click', function () {
        if (state.page > 1) {
            state.page--;
            loadItems();
        }
    });

    el('btnSelanjutnya').addEventListener('click', function () {
        if (state.page < state.lastPage) {
            state.page++;
            loadItems();
        }
    });

    // Event modal dan CRUD
    if (isAdmin) {
        el('btnTambahBarang').addEventListener('click', openCreateModal);
        el('formBarang').addEventListener('submit', saveItem);

        el('tabelBarang').addEventListener('click', function (event) {
            const editButton = event.target.closest('.btn-edit');
            const deleteButton = event.target.closest('.btn-hapus');

            if (editButton) {
                const item = state.items.find(
                    row => String(row.id) === editButton.dataset.id
                );

                if (item) openEditModal(item);
            }

            if (deleteButton) {
                deleteItem(deleteButton.dataset.id);
            }
        });
    } else {
        el('btnTambahBarang').classList.add('d-none');
    }

    // Memuat data pertama kali
    if (state.lowStock) {
        el('statusFilter').textContent = 'Stok Menipis';
        el('btnStokMenipis').classList.add('active');
    }

    loadMasterData().then(loadItems);
});
</script>
@endpush
