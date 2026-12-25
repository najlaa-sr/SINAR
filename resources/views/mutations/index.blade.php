@extends('layouts.app')

@section('title', 'Riwayat Mutasi')
@section('page-title', 'Riwayat Mutasi Stok')
@section('page-subtitle', 'Telusuri mutasi masuk, keluar, dan perpindahan antar lokasi studio.')

@push('styles')
<style>
    .badge-masuk {
        background-color: #dcfce7;
        color: #166534;
    }

    .badge-keluar {
        background-color: #fee2e2;
        color: #991b1b;
    }

    .badge-pindah {
        background-color: var(--sinar-amber-soft);
        color: var(--sinar-amber-dark);
    }
</style>
@endpush

@section('content')
    <div class="card sinar-card border-0 mb-3">
        <div class="card-body p-3 p-md-4">
            <form method="GET" action="{{ route('mutations.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md-6 col-lg-3">
                    <input
                        type="text"
                        name="search"
                        class="form-control form-control-sm"
                        value="{{ $validated['search'] ?? '' }}"
                        placeholder="Cari no. ref / SKU / barang..."
                    >
                </div>

                <div class="col-6 col-md-3 col-lg-2">
                    <select name="type" class="form-select form-select-sm">
                        <option value="">Semua Jenis</option>
                        <option value="masuk" @selected(($validated['type'] ?? '') === 'masuk')>Masuk</option>
                        <option value="keluar" @selected(($validated['type'] ?? '') === 'keluar')>Keluar</option>
                        <option value="pindah" @selected(($validated['type'] ?? '') === 'pindah')>Pindah</option>
                    </select>
                </div>

                <div class="col-6 col-md-3 col-lg-3">
                    <select name="item_id" class="form-select form-select-sm">
                        <option value="">Semua Barang</option>
                        @foreach($items as $item)
                            <option value="{{ $item->id }}" @selected(($validated['item_id'] ?? '') == $item->id)>
                                {{ $item->sku }} - {{ $item->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-4 col-lg-2">
                    <select name="location_id" class="form-select form-select-sm">
                        <option value="">Semua Lokasi</option>
                        @foreach($locations as $location)
                            <option value="{{ $location->id }}" @selected(($validated['location_id'] ?? '') == $location->id)>
                                {{ $location->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-4 col-lg-2">
                    <input
                        type="date"
                        name="start_date"
                        class="form-control form-control-sm"
                        value="{{ $validated['start_date'] ?? '' }}"
                        aria-label="Tanggal mulai"
                    >
                </div>

                <div class="col-6 col-md-4 col-lg-2">
                    <input
                        type="date"
                        name="end_date"
                        class="form-control form-control-sm"
                        value="{{ $validated['end_date'] ?? '' }}"
                        aria-label="Tanggal akhir"
                    >
                </div>

                <div class="col-12 col-sm-auto d-flex align-items-center gap-2">
                    <button type="submit" class="btn btn-sm btn-sinar-primary px-3">Filter</button>
                    <a href="{{ route('mutations.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card sinar-card border-0">
        <div class="card-body p-3 p-md-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal Mutasi</th>
                            <th>No. Referensi</th>
                            <th>Barang</th>
                            <th>Jenis</th>
                            <th>Asal &rarr; Tujuan</th>
                            <th>Qty</th>
                            <th>Supplier / User</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mutations as $mutation)
                            <tr>
                                <td class="text-nowrap">{{ $mutation->mutation_date?->format('d/m/Y H:i') ?? '-' }}</td>
                                <td class="fw-semibold">{{ $mutation->reference_no }}</td>
                                <td>{{ $mutation->item->name ?? '-' }} ({{ $mutation->item->sku ?? '-' }})</td>
                                <td>
                                    <span class="badge rounded-pill badge-{{ $mutation->type }}">
                                        {{ strtoupper($mutation->type) }}
                                    </span>
                                </td>
                                <td>{{ $mutation->fromLocation->name ?? '-' }} &rarr; {{ $mutation->toLocation->name ?? '-' }}</td>
                                <td class="fw-semibold text-nowrap">
                                    @if($mutation->type === 'keluar') -@elseif($mutation->type === 'masuk') +@endif{{ $mutation->quantity }}
                                </td>
                                <td>
                                    {{ $mutation->user->name ?? '-' }}
                                    @if($mutation->supplier)
                                        / {{ $mutation->supplier->name }}
                                    @endif
                                </td>
                                <td>{{ $mutation->notes ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">Tidak ada riwayat mutasi yang cocok.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($mutations->hasPages())
                <div class="mt-3">
                    {{ $mutations->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection