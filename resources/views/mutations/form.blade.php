
@extends('layouts.app')

@section('title', 'Catat Mutasi Stok')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Catat Mutasi Stok</h3>
            <p class="text-muted mb-0">Catat barang masuk, barang keluar, atau perpindahan lokasi.</p>
        </div>
        <a href="{{ route('mutations.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-clock-history me-1"></i> Riwayat Mutasi
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <div id="loadingState" class="text-center py-4">
                <div class="spinner-border text-success" role="status"></div>
                <p class="text-muted mt-2 mb-0">Memuat data formulir...</p>
            </div>

            <div id="errorState" class="alert alert-danger d-none" role="alert"></div>

            <form id="mutationForm" class="d-none">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="reference_no" class="form-label">Nomor Referensi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="reference_no" maxlength="50" required placeholder="Contoh: MUT-2026-001">
                        <div class="invalid-feedback" data-error="reference_no"></div>
                    </div>

                    <div class="col-md-6">
                        <label for="mutation_date" class="form-label">Tanggal Mutasi <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="mutation_date" required>
                        <div class="invalid-feedback" data-error="mutation_date"></div>
                    </div>

                    <div class="col-md-6">
                        <label for="type" class="form-label">Jenis Mutasi <span class="text-danger">*</span></label>
                        <select class="form-select" id="type" required>
                            <option value="masuk">Barang Masuk</option>
                            <option value="keluar">Barang Keluar</option>
                            <option value="pindah">Pindah Lokasi</option>
                        </select>
                        <div class="invalid-feedback" data-error="type"></div>
                    </div>

                    <div class="col-md-6">
                        <label for="item_id" class="form-label">Barang <span class="text-danger">*</span></label>
                        <select class="form-select" id="item_id" required>
                            <option value="">Pilih barang</option>
                        </select>
                        <div class="invalid-feedback" data-error="item_id"></div>
                    </div>

                    <div class="col-md-6">
                        <label for="quantity" class="form-label">Jumlah <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="quantity" min="1" step="1" required placeholder="Masukkan jumlah">
                        <div class="invalid-feedback" data-error="quantity"></div>
                    </div>

                    <div class="col-md-6" id="supplierField">
                        <label for="supplier_id" class="form-label">Pemasok</label>
                        <select class="form-select" id="supplier_id">
                            <option value="">Pilih pemasok (opsional)</option>
                        </select>
                        <div class="invalid-feedback" data-error="supplier_id"></div>
                    </div>

                    <div class="col-md-6 d-none" id="fromLocationField">
                        <label for="from_location_id" class="form-label">Lokasi Asal <span class="text-danger">*</span></label>
                        <select class="form-select" id="from_location_id">
                            <option value="">Pilih lokasi asal</option>
                        </select>
                        <div class="invalid-feedback" data-error="from_location_id"></div>
                    </div>

                    <div class="col-md-6" id="toLocationField">
                        <label for="to_location_id" class="form-label">Lokasi Tujuan <span class="text-danger">*</span></label>
                        <select class="form-select" id="to_location_id" required>
                            <option value="">Pilih lokasi tujuan</option>
                        </select>
                        <div class="invalid-feedback" data-error="to_location_id"></div>
                    </div>

                    <div class="col-12">
                        <label for="notes" class="form-label">Catatan</label>
                        <textarea class="form-control" id="notes" rows="3" placeholder="Catatan tambahan (opsional)"></textarea>
                        <div class="invalid-feedback" data-error="notes"></div>
                    </div>
                </div>

                <div class="alert alert-info mt-4 mb-3">
                    <i class="bi bi-info-circle me-2"></i>
                    Pastikan barang, jumlah, dan lokasi sudah benar sebelum menyimpan mutasi.
                </div>

                <div class="d-flex flex-wrap gap-2 justify-content-end">
                    <button type="reset" class="btn btn-outline-secondary" id="resetButton">Reset</button>
                    <button type="submit" class="btn btn-success" id="submitButton">
                        <i class="bi bi-save me-1"></i> Simpan Mutasi
                    </button>
                </div>
            </form>

            <div id="accessDenied" class="alert alert-warning d-none">
                <i class="bi bi-lock me-2"></i>
                Hanya admin yang dapat mencatat mutasi stok.
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async function () {
    const form = document.getElementById('mutationForm');
    const loading = document.getElementById('loadingState');
    const errorState = document.getElementById('errorState');
    const accessDenied = document.getElementById('accessDenied');
    const submitButton = document.getElementById('submitButton');

    const typeInput = document.getElementById('type');
    const fromField = document.getElementById('fromLocationField');
    const toField = document.getElementById('toLocationField');
    const supplierField = document.getElementById('supplierField');
    const fromInput = document.getElementById('from_location_id');
    const toInput = document.getElementById('to_location_id');
    const supplierInput = document.getElementById('supplier_id');

    function extractRows(result) {
        let data = result?.data;

        if (Array.isArray(data)) return data;

        if (data?.data && Array.isArray(data.data)) return data.data;

        return [];
    }

    function showError(message) {
        errorState.textContent = message;
        errorState.classList.remove('d-none');
    }

    function hideError() {
        errorState.classList.add('d-none');
        errorState.textContent = '';
    }

    function updateFields() {
        const type = typeInput.value;

        fromField.classList.toggle('d-none', type === 'masuk');
        toField.classList.toggle('d-none', type === 'keluar');

        fromInput.required = type !== 'masuk';
        toInput.required = type !== 'keluar';

        supplierField.classList.toggle('d-none', type !== 'masuk');

        if (type !== 'masuk') supplierInput.value = '';
    }

    function fillSelect(element, rows, placeholder) {
        element.innerHTML = `<option value="">${placeholder}</option>`;

        rows.forEach(row => {
            const option = document.createElement('option');
            option.value = row.id;
            option.textContent = row.name || row.sku || `Data #${row.id}`;
            element.appendChild(option);
        });
    }

    function clearValidation() {
        form.querySelectorAll('.is-invalid').forEach(el => {
            el.classList.remove('is-invalid');
        });

        form.querySelectorAll('[data-error]').forEach(el => {
            el.textContent = '';
        });
    }

    function showValidation(errors) {
        clearValidation();

        Object.entries(errors || {}).forEach(([field, messages]) => {
            const input = document.getElementById(field);
            const feedback = form.querySelector(`[data-error="${field}"]`);

            if (input) input.classList.add('is-invalid');
            if (feedback) {
                feedback.textContent = Array.isArray(messages)
                    ? messages[0]
                    : messages;
            }
        });
    }

    function getErrorMessage(result) {
        if (result?.errors) {
            const messages = Object.values(result.errors).flat();
            if (messages.length) return messages.join(' ');
        }

        return result?.message || 'Terjadi kesalahan. Silakan coba kembali.';
    }

    typeInput.addEventListener('change', updateFields);

    document.getElementById('resetButton').addEventListener('click', function () {
        setTimeout(() => {
            clearValidation();
            hideError();
            updateFields();
        }, 0);
    });

    try {
        if (!window.SinarAuth || !window.sinarRequest) {
            throw new Error('Helper API SINAR tidak ditemukan. Periksa layouts.app.');
        }

        if (!SinarAuth.isAdmin()) {
            loading.classList.add('d-none');
            accessDenied.classList.remove('d-none');
            return;
        }

        const [itemsResult, locationsResult, suppliersResult] = await Promise.all([
            sinarRequest('/api/items?per_page=100'),
            sinarRequest('/api/locations'),
            sinarRequest('/api/suppliers?per_page=100')
        ]);

        if (!itemsResult.ok) throw new Error(getErrorMessage(itemsResult));
        if (!locationsResult.ok) throw new Error(getErrorMessage(locationsResult));
        if (!suppliersResult.ok) throw new Error(getErrorMessage(suppliersResult));

        const items = extractRows(itemsResult);
        const locations = extractRows(locationsResult);
        const suppliers = extractRows(suppliersResult);

        fillSelect(
            document.getElementById('item_id'),
            items.map(item => ({
                ...item,
                name: `${item.sku} - ${item.name} (Stok: ${item.stock})`
            })),
            'Pilih barang'
        );

        fillSelect(fromInput, locations, 'Pilih lokasi asal');
        fillSelect(toInput, locations, 'Pilih lokasi tujuan');
        fillSelect(supplierInput, suppliers, 'Pilih pemasok (opsional)');

        if (!items.length) {
            showError('Belum ada barang. Tambahkan barang terlebih dahulu melalui menu Katalog Barang.');
        } else if (!locations.length) {
            showError('Belum ada lokasi studio. Tambahkan lokasi terlebih dahulu.');
        }

        document.getElementById('mutation_date').value =
            new Date().toLocaleDateString('en-CA');

        updateFields();

        loading.classList.add('d-none');
        form.classList.remove('d-none');

    } catch (error) {
        loading.classList.add('d-none');
        showError(error.message || 'Gagal memuat data formulir.');
    }

    form.addEventListener('submit', async function (event) {
        event.preventDefault();
        hideError();
        clearValidation();

        const payload = {
            reference_no: document.getElementById('reference_no').value.trim(),
            item_id: document.getElementById('item_id').value,
            type: typeInput.value,
            quantity: document.getElementById('quantity').value,
            mutation_date: document.getElementById('mutation_date').value,
            supplier_id: supplierInput.value || null,
            from_location_id: fromInput.value || null,
            to_location_id: toInput.value || null,
            notes: document.getElementById('notes').value.trim() || null
        };

        submitButton.disabled = true;
        submitButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';

        try {
            const result = await sinarRequest('/api/stock-mutations', {
                method: 'POST',
                body: payload
            });

            if (!result.ok) {
                if (result.status === 422 && result.errors) {
                    showValidation(result.errors);
                }

                showError(getErrorMessage(result));
                return;
            }

            sinarNotify('Mutasi stok berhasil disimpan.', 'success');

            form.reset();
            clearValidation();

            document.getElementById('mutation_date').value =
                new Date().toLocaleDateString('en-CA');

            updateFields();

        } catch (error) {
            showError(error.message || 'Gagal menyimpan mutasi.');
        } finally {
            submitButton.disabled = false;
            submitButton.innerHTML = '<i class="bi bi-save me-1"></i> Simpan Mutasi';
        }
    });
});
</script>
@endpush
