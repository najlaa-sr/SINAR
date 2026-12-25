@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan stok dan aktivitas mutasi perlengkapan studio SINAR.')

@section('page-actions')
    <span class="sinar-role-pill">Lokasi aktif: {{ $locationsCount }}</span>
    <a class="btn btn-sinar-primary" href="{{ route('mutations.index') }}">Lihat Riwayat Mutasi</a>
@endsection

@push('styles')
<style>
    .sinar-stat-card {
        background-color: var(--sinar-surface);
        border: 1px solid var(--sinar-border);
        border-radius: 14px;
        padding: 1.1rem 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.9rem;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .sinar-stat-card:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(33, 53, 39, 0.06);
    }
    .sinar-stat-label {
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--sinar-muted);
        margin-bottom: 0.25rem;
    }
    .sinar-stat-value {
        font-size: 1.65rem;
        font-weight: 700;
        color: var(--sinar-text);
        line-height: 1.15;
    }
    .sinar-stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }
    .icon-sage { background-color: var(--sinar-pink-soft); color: var(--sinar-pink-dark); }
    .icon-amber { background-color: var(--sinar-amber-soft); color: var(--sinar-amber-dark); }
    .icon-masuk { background-color: #dcfce7; color: #166534; }
    .icon-keluar { background-color: #fee2e2; color: #991b1b; }
    .icon-neutral { background-color: var(--sinar-cream); color: var(--sinar-text); }

    .badge-masuk { background-color: #dcfce7; color: #166534; }
    .badge-keluar { background-color: #fee2e2; color: #991b1b; }
    .badge-pindah { background-color: var(--sinar-amber-soft); color: var(--sinar-amber-dark); }
</style>
@endpush

@section('content')
    <section class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="sinar-stat-card h-100">
                <div>
                    <div class="sinar-stat-label">Total Barang</div>
                    <div class="sinar-stat-value">{{ $summary['total_items'] }}</div>
                </div>
                <div class="sinar-stat-icon icon-sage"><i class="bi bi-box-seam"></i></div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4">
            <div class="sinar-stat-card h-100">
                <div>
                    <div class="sinar-stat-label">Stok Menipis</div>
                    <div class="sinar-stat-value">{{ $summary['low_stock_items'] }}</div>
                </div>
                <div class="sinar-stat-icon icon-amber"><i class="bi bi-exclamation-triangle"></i></div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4">
            <div class="sinar-stat-card h-100">
                <div>
                    <div class="sinar-stat-label">Mutasi Hari Ini</div>
                    <div class="sinar-stat-value">{{ $summary['mutations_today'] }}</div>
                </div>
                <div class="sinar-stat-icon icon-neutral"><i class="bi bi-calendar-check"></i></div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4">
            <div class="sinar-stat-card h-100">
                <div>
                    <div class="sinar-stat-label">Masuk Bulan Ini</div>
                    <div class="sinar-stat-value">+{{ $summary['masuk_month'] }}</div>
                </div>
                <div class="sinar-stat-icon icon-masuk"><i class="bi bi-box-arrow-in-down"></i></div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4">
            <div class="sinar-stat-card h-100">
                <div>
                    <div class="sinar-stat-label">Keluar Bulan Ini</div>
                    <div class="sinar-stat-value">-{{ $summary['keluar_month'] }}</div>
                </div>
                <div class="sinar-stat-icon icon-keluar"><i class="bi bi-box-arrow-up"></i></div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4">
            <div class="sinar-stat-card h-100">
                <div>
                    <div class="sinar-stat-label">Pindah Bulan Ini</div>
                    <div class="sinar-stat-value">{{ $summary['pindah_month'] }}</div>
                </div>
                <div class="sinar-stat-icon icon-amber"><i class="bi bi-arrow-left-right"></i></div>
            </div>
        </div>
    </section>

    <section class="card sinar-card border-0">
        <div class="card-body p-3 p-md-4">
            <h2 class="h6 fw-bold mb-3">5 Mutasi Terakhir</h2>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No. Referensi</th>
                            <th>Barang</th>
                            <th>Jenis</th>
                            <th>Lokasi</th>
                            <th>Qty</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentMutations as $mutation)
                            <tr>
                                <td class="fw-semibold">{{ $mutation->reference_no }}</td>
                                <td>{{ $mutation->item->name ?? '-' }}</td>
                                <td>
                                    <span class="badge rounded-pill badge-{{ $mutation->type }}">
                                        {{ strtoupper($mutation->type) }}
                                    </span>
                                </td>
                                <td>{{ $mutation->fromLocation->name ?? '-' }} &rarr; {{ $mutation->toLocation->name ?? '-' }}</td>
                                <td>{{ $mutation->quantity }}</td>
                                <td>{{ $mutation->mutation_date?->format('d/m/Y H:i') ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada data mutasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection