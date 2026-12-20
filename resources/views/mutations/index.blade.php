<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Mutasi - SINAR Inventaris Studio</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, -apple-system, sans-serif; background: #f6f5f0; color: #1f2937; }
        .topbar {
            background: #ffffff; border-bottom: 1px solid #e5e7eb; padding: 12px 24px;
            display: flex; align-items: center; justify-content: space-between; gap: 16px;
        }
        .brand { display: flex; align-items: center; gap: 12px; }
        .brand-badge {
            background: #2f5241; color: #fff; font-weight: 700; padding: 6px 12px;
            border-radius: 6px; letter-spacing: 0.05em; font-size: 14px;
        }
        .brand-title { font-weight: 600; color: #374151; }
        .role-pill { background: #fef3c7; color: #92400e; padding: 5px 10px; border-radius: 6px; font-weight: 600; font-size: 13px; }
        .layout { display: flex; min-height: calc(100vh - 57px); }
        .sidebar {
            width: 240px; background: #fbfaf7; border-right: 1px solid #e5e7eb;
            padding: 20px 14px; flex-shrink: 0;
        }
        .nav-group-title {
            font-size: 11px; font-weight: 700; color: #6b7280; text-transform: uppercase;
            letter-spacing: 0.06em; padding: 14px 12px 6px;
        }
        .nav-link {
            display: block; padding: 9px 12px; border-radius: 8px; color: #374151;
            text-decoration: none; font-size: 14px; margin-bottom: 2px;
        }
        .nav-link:hover { background: #f3f4f6; }
        .nav-link.active { background: #e8efe9; color: #1f4d36; font-weight: 600; }
        .content { flex: 1; padding: 28px 32px; max-width: 1280px; }
        .page-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; gap: 12px; flex-wrap: wrap; }
        .page-head h1 { font-size: 26px; color: #111827; }
        .page-head p { color: #6b7280; font-size: 14px; margin-top: 4px; }
        .card {
            background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px; margin-bottom: 18px;
        }
        .filters { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; }
        .filters input, .filters select {
            border: 1px solid #d1d5db; border-radius: 8px; padding: 8px 11px;
            font-size: 13px; background: #fff; color: #1f2937;
        }
        .btn-filter {
            background: #d97706; color: #fff; border: none; border-radius: 8px;
            padding: 8px 14px; font-size: 13px; font-weight: 600; cursor: pointer;
        }
        .btn-reset {
            border: 1px solid #d1d5db; color: #374151; text-decoration: none;
            border-radius: 8px; padding: 8px 12px; font-size: 13px; background: #fff;
        }
        table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
        th {
            text-align: left; font-size: 12px; color: #6b7280; font-weight: 600;
            padding: 10px 12px; border-bottom: 1px solid #e5e7eb;
        }
        td { padding: 11px 12px; border-bottom: 1px solid #f3f4f6; vertical-align: top; }
        .badge {
            display: inline-block; padding: 3px 8px; border-radius: 999px;
            font-size: 11px; font-weight: 700;
        }
        .badge-masuk { background: #dcfce7; color: #166534; }
        .badge-keluar { background: #fee2e2; color: #991b1b; }
        .badge-pindah { background: #fef3c7; color: #92400e; }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="brand">
            <span class="brand-badge">SINAR</span>
            <span class="brand-title">Inventaris Studio</span>
        </div>
        <div class="role-pill">Admin Studio SINAR · ADMIN</div>
    </header>

    <div class="layout">
        <aside class="sidebar">
            <div class="nav-group-title">Menu Utama</div>
            <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
            <a class="nav-link" href="/items">Katalog Barang</a>
            <a class="nav-link" href="/items?low_stock=1">Stok Menipis</a>

            <div class="nav-group-title">Transaksi &amp; Laporan</div>
            <a class="nav-link" href="/mutations/create">Catat Mutasi</a>
            <a class="nav-link active" href="{{ route('mutations.index') }}">Riwayat Mutasi</a>

            <div class="nav-group-title">Master Data</div>
            <a class="nav-link" href="/categories">Kategori</a>
            <a class="nav-link" href="/locations">Lokasi Studio</a>
            <a class="nav-link" href="/suppliers">Pemasok</a>
        </aside>

        <main class="content">
            <div class="page-head">
                <div>
                    <h1>Riwayat Mutasi Stok</h1>
                    <p>Telusuri mutasi masuk, keluar, dan perpindahan antar lokasi studio.</p>
                </div>
            </div>

            <div class="card">
                <form method="GET" action="{{ route('mutations.index') }}" class="filters">
                    <input type="text" name="search" value="{{ $validated['search'] ?? '' }}" placeholder="Cari no. ref / SKU / barang...">
                    <select name="type">
                        <option value="">Semua Jenis</option>
                        <option value="masuk" @selected(($validated['type'] ?? '') === 'masuk')>Masuk</option>
                        <option value="keluar" @selected(($validated['type'] ?? '') === 'keluar')>Keluar</option>
                        <option value="pindah" @selected(($validated['type'] ?? '') === 'pindah')>Pindah</option>
                    </select>
                    <select name="item_id">
                        <option value="">Semua Barang</option>
                        @foreach($items as $item)
                            <option value="{{ $item->id }}" @selected(($validated['item_id'] ?? '') == $item->id)>
                                {{ $item->sku }} - {{ $item->name }}
                            </option>
                        @endforeach
                    </select>
                    <select name="location_id">
                        <option value="">Semua Lokasi</option>
                        @foreach($locations as $location)
                            <option value="{{ $location->id }}" @selected(($validated['location_id'] ?? '') == $location->id)>
                                {{ $location->name }}
                            </option>
                        @endforeach
                    </select>
                    <input type="date" name="start_date" value="{{ $validated['start_date'] ?? '' }}">
                    <input type="date" name="end_date" value="{{ $validated['end_date'] ?? '' }}">
                    <button type="submit" class="btn-filter">Filter</button>
                    <a href="{{ route('mutations.index') }}" class="btn-reset">Reset</a>
                </form>
            </div>

            <div class="card">
                <table>
                    <thead>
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
                                <td>{{ $mutation->mutation_date?->format('d/m/Y H:i') ?? '-' }}</td>
                                <td><strong>{{ $mutation->reference_no }}</strong></td>
                                <td>{{ $mutation->item->name ?? '-' }} ({{ $mutation->item->sku ?? '-' }})</td>
                                <td><span class="badge badge-{{ $mutation->type }}">{{ strtoupper($mutation->type) }}</span></td>
                                <td>{{ $mutation->fromLocation->name ?? '-' }} &rarr; {{ $mutation->toLocation->name ?? '-' }}</td>
                                <td>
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
                                <td colspan="8">Tidak ada riwayat mutasi yang cocok.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div style="margin-top: 14px;">
                    {{ $mutations->links() }}
                </div>
            </div>
        </main>
    </div>
</body>
</html>
