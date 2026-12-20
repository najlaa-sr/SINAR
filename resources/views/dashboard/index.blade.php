<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SINAR Inventaris Studio</title>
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
        .top-right { display: flex; align-items: center; gap: 10px; font-size: 13px; }
        .role-pill { background: #fef3c7; color: #92400e; padding: 5px 10px; border-radius: 6px; font-weight: 600; }
        .btn-outline {
            border: 1px solid #d1d5db; background: #fff; color: #374151;
            padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 13px;
        }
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
        .content { flex: 1; padding: 28px 32px; max-width: 1200px; }
        .page-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 22px; gap: 12px; flex-wrap: wrap; }
        .page-head h1 { font-size: 26px; color: #111827; }
        .page-head p { color: #6b7280; font-size: 14px; margin-top: 4px; }
        .btn-primary {
            background: #d97706; color: #fff; text-decoration: none; padding: 9px 16px;
            border-radius: 8px; font-size: 14px; font-weight: 600;
        }
        .stats {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(175px, 1fr));
            gap: 14px; margin-bottom: 22px;
        }
        .stat-card {
            background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 16px 18px;
        }
        .stat-label { font-size: 12px; color: #6b7280; margin-bottom: 6px; }
        .stat-value { font-size: 24px; font-weight: 700; color: #111827; }
        .card {
            background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px;
        }
        .card-title { font-size: 16px; font-weight: 700; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th {
            text-align: left; font-size: 12px; color: #6b7280; font-weight: 600;
            padding: 10px 12px; border-bottom: 1px solid #e5e7eb;
        }
        td { padding: 12px; border-bottom: 1px solid #f3f4f6; }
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
        <div class="top-right">
            <span class="role-pill">Admin Studio SINAR · ADMIN</span>
            <span class="btn-outline">Lokasi aktif: {{ $locationsCount }}</span>
        </div>
    </header>

    <div class="layout">
        <aside class="sidebar">
            <div class="nav-group-title">Menu Utama</div>
            <a class="nav-link active" href="{{ route('dashboard') }}">Dashboard</a>
            <a class="nav-link" href="/items">Katalog Barang</a>
            <a class="nav-link" href="/items?low_stock=1">Stok Menipis</a>

            <div class="nav-group-title">Transaksi &amp; Laporan</div>
            <a class="nav-link" href="/mutations/create">Catat Mutasi</a>
            <a class="nav-link" href="{{ route('mutations.index') }}">Riwayat Mutasi</a>

            <div class="nav-group-title">Master Data</div>
            <a class="nav-link" href="/categories">Kategori</a>
            <a class="nav-link" href="/locations">Lokasi Studio</a>
            <a class="nav-link" href="/suppliers">Pemasok</a>
        </aside>

        <main class="content">
            <div class="page-head">
                <div>
                    <h1>Dashboard</h1>
                    <p>Ringkasan stok dan aktivitas mutasi perlengkapan studio SINAR.</p>
                </div>
                <a class="btn-primary" href="{{ route('mutations.index') }}">Lihat Riwayat Mutasi</a>
            </div>

            <section class="stats">
                <div class="stat-card">
                    <div class="stat-label">Total Barang</div>
                    <div class="stat-value">{{ $summary['total_items'] }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Stok Menipis</div>
                    <div class="stat-value">{{ $summary['low_stock_items'] }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Mutasi Hari Ini</div>
                    <div class="stat-value">{{ $summary['mutations_today'] }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Masuk Bulan Ini</div>
                    <div class="stat-value">+{{ $summary['masuk_month'] }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Keluar Bulan Ini</div>
                    <div class="stat-value">-{{ $summary['keluar_month'] }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Pindah Bulan Ini</div>
                    <div class="stat-value">{{ $summary['pindah_month'] }}</div>
                </div>
            </section>

            <section class="card">
                <div class="card-title">5 Mutasi Terakhir</div>
                <table>
                    <thead>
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
                                <td><strong>{{ $mutation->reference_no }}</strong></td>
                                <td>{{ $mutation->item->name ?? '-' }}</td>
                                <td>
                                    <span class="badge badge-{{ $mutation->type }}">{{ strtoupper($mutation->type) }}</span>
                                </td>
                                <td>{{ $mutation->fromLocation->name ?? '-' }} &rarr; {{ $mutation->toLocation->name ?? '-' }}</td>
                                <td>{{ $mutation->quantity }}</td>
                                <td>{{ $mutation->mutation_date?->format('d/m/Y H:i') ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">Belum ada data mutasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
        </main>
    </div>
</body>
</html>
