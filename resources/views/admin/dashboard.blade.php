@extends('layouts.app')

@section('title', 'Dashboard Admin - UMKMHub')
@section('page-heading', 'Dashboard Admin')

@section('content')

<div class="container-fluid admin-dashboard py-4">

    {{-- HEADER --}}
    <div class="dashboard-header mb-4">
        <div>
            <span class="dashboard-eyebrow">ADMINISTRATION PANEL</span>
            <h1 class="fw-bold mb-2">Dashboard Admin</h1>
        </div>
        <div class="dashboard-date">
            <i class="bi bi-calendar3 me-2"></i>
            {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>

    {{-- STATISTIK PENDAFTARAN --}}
    <div class="section-heading">
        <div>
            <h5>Statistik Pendaftaran</h5>
            <p>Ringkasan status pendaftaran UMKM</p>
        </div>
        <a href="{{ route('admin.umkm.index') }}" class="section-link">
            Lihat Data UMKM <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    @php
        $pendaftaran = [
            [
                'label' => 'Total UMKM',
                'value' => $totalUmkm,
                'icon' => 'bi-shop',
                'class' => 'total',
                'desc' => 'Seluruh usaha terdaftar'
            ],
            [
                'label' => 'Menunggu Persetujuan',
                'value' => $totalPending,
                'icon' => 'bi-hourglass-split',
                'class' => 'pending',
                'desc' => 'Perlu ditinjau Admin'
            ],
            [
                'label' => 'Disetujui',
                'value' => $totalApproved,
                'icon' => 'bi-check-circle',
                'class' => 'approved',
                'desc' => 'UMKM telah aktif'
            ],
            [
                'label' => 'Ditolak',
                'value' => $totalRejected,
                'icon' => 'bi-x-circle',
                'class' => 'rejected',
                'desc' => 'Pendaftaran ditolak'
            ],
        ];
    @endphp

    <div class="row g-3 mb-4">
        @foreach ($pendaftaran as $item)
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="admin-stat-card h-100">
                    <div class="stat-top">
                        <div>
                            <span class="stat-label">{{ $item['label'] }}</span>
                            <h3>{{ number_format($item['value'], 0, ',', '.') }}</h3>
                        </div>
                        <div class="stat-icon {{ $item['class'] }}">
                            <i class="bi {{ $item['icon'] }}"></i>
                        </div>
                    </div>
                    <div class="stat-description">{{ $item['desc'] }}</div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- MONITORING OPERASIONAL --}}
    <div class="section-heading">
        <div>
            <h5>Monitoring Operasional</h5>
            <p>Ringkasan aktivitas seluruh UMKM</p>
        </div>
    </div>

    @php
        $operasional = [
            [
                'label' => 'Jenis Bahan',
                'value' => number_format($totalJenisBahan, 0, ',', '.'),
                'icon' => 'bi-box-seam',
                'desc' => 'Bahan terdaftar',
                'class' => 'operational-green'
            ],
            [
                'label' => 'Akumulasi Stok',
                'value' => number_format($totalStok, 0, ',', '.'),
                'icon' => 'bi-clipboard-data',
                'desc' => 'Gabungan angka stok berbagai satuan',
                'class' => 'operational-brown'
            ],
            [
                'label' => 'Transaksi Pembelian',
                'value' => number_format($totalPembelian, 0, ',', '.'),
                'icon' => 'bi-cart-check',
                'desc' => 'Seluruh transaksi pembelian',
                'class' => 'operational-orange'
            ],
            [
                'label' => 'Total Pengeluaran',
                'value' => 'Rp ' . number_format($totalPengeluaran, 0, ',', '.'),
                'icon' => 'bi-wallet2',
                'desc' => 'Akumulasi seluruh pengeluaran',
                'class' => 'operational-red'
            ],
        ];
    @endphp

    <div class="row g-3 mb-4">
        @foreach ($operasional as $item)
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="admin-stat-card operational-card h-100">
                    <div class="stat-top">
                        <div class="flex-grow-1">
                            <span class="stat-label">{{ $item['label'] }}</span>
                            <h3 class="operational-value">{{ $item['value'] }}</h3>
                        </div>
                        <div class="stat-icon {{ $item['class'] }}">
                            <i class="bi {{ $item['icon'] }}"></i>
                        </div>
                    </div>
                    <div class="stat-description">{{ $item['desc'] }}</div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- PENDAFTARAN TERBARU --}}
    <div class="admin-table-card mb-4">
        <div class="table-card-header">
            <div>
                <h5>Pendaftaran UMKM Terbaru</h5>
                <p>Lima UMKM terakhir yang mendaftar</p>
            </div>
            <a href="{{ route('admin.pendaftaran.index') }}" class="section-link">
                Kelola Pendaftaran <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="table-responsive">
            <table class="table admin-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama Usaha</th>
                        <th>Pemilik</th>
                        <th>Jenis Usaha</th>
                        <th>Tanggal Daftar</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($umkmTerbaru as $umkm)
                        <tr>
                            <td class="fw-semibold">{{ $umkm->name }}</td>
                            <td>{{ $umkm->owner_name }}</td>
                            <td>{{ $umkm->business_type ?? '-' }}</td>
                            <td>{{ $umkm->created_at?->format('d M Y') ?? '-' }}</td>
                            <td>
                                @if ($umkm->status === 'pending')
                                    <span class="status-badge status-pending">Menunggu</span>
                                @elseif ($umkm->status === 'approved')
                                    <span class="status-badge status-approved">Disetujui</span>
                                @elseif ($umkm->status === 'rejected')
                                    <span class="status-badge status-rejected">Ditolak</span>
                                @else
                                    <span class="status-badge status-unknown">Tidak diketahui</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">
                                <i class="bi bi-inbox"></i>
                                <p>Belum ada UMKM yang mendaftar.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- PEMBELIAN TERBARU --}}
    <div class="admin-table-card mb-4">
        <div class="table-card-header">
            <div>
                <h5>Aktivitas Pembelian Terbaru</h5>
                <p>Lima transaksi pembelian terakhir dari seluruh UMKM</p>
            </div>
            <a href="{{ route('admin.pembelian.index') }}" class="section-link">
                Lihat Pembelian <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="table-responsive">
            <table class="table admin-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama UMKM</th>
                        <th>Bahan</th>
                        <th>Supplier</th>
                        <th>Jumlah</th>
                        <th>Total Harga</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pembelianTerbaru as $pembelian)
                        <tr>
                            <td class="fw-semibold">{{ $pembelian->umkm->name ?? '-' }}</td>
                            <td>{{ $pembelian->ingredient->name ?? '-' }}</td>
                            <td>{{ $pembelian->supplier->name ?? '-' }}</td>
                            <td>{{ number_format($pembelian->quantity, 2, ',', '.') }}</td>
                            <td class="fw-semibold">
                                Rp {{ number_format($pembelian->total_price, 0, ',', '.') }}
                            </td>
                            <td>
                                {{ $pembelian->purchase_date
                                    ? \Carbon\Carbon::parse($pembelian->purchase_date)->format('d M Y')
                                    : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                <i class="bi bi-cart"></i>
                                <p>Belum ada transaksi pembelian.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- PENGELUARAN TERBARU --}}
    <div class="admin-table-card mb-4">
        <div class="table-card-header">
            <div>
                <h5>Aktivitas Pengeluaran Terbaru</h5>
                <p>Lima transaksi pengeluaran terakhir dari seluruh UMKM</p>
            </div>
            <a href="{{ route('admin.pengeluaran.index') }}" class="section-link">
                Lihat Pengeluaran <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="table-responsive">
            <table class="table admin-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama UMKM</th>
                        <th>Nama Pengeluaran</th>
                        <th>Kategori</th>
                        <th>Jumlah</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengeluaranTerbaru as $pengeluaran)
                        <tr>
                            <td class="fw-semibold">{{ $pengeluaran->umkm->name ?? '-' }}</td>
                            <td>{{ $pengeluaran->title }}</td>
                            <td>{{ $pengeluaran->category }}</td>
                            <td class="fw-semibold">
                                Rp {{ number_format($pengeluaran->amount, 0, ',', '.') }}
                            </td>
                            <td>
                                {{ $pengeluaran->expense_date
                                    ? \Carbon\Carbon::parse($pengeluaran->expense_date)->format('d M Y')
                                    : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">
                                <i class="bi bi-wallet"></i>
                                <p>Belum ada transaksi pengeluaran.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<style>
    .admin-dashboard {
        color: #3e4038;
    }

    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .dashboard-eyebrow {
        color: #8b7657;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.5px;
    }

    .dashboard-header h2 {
        color: #394b3d;
        font-size: 27px;
        margin-top: 6px;
    }

    .dashboard-date {
        background: #f1eee7;
        color: #74664f;
        padding: 10px 15px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 500;
    }

    .section-heading,
    .table-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
    }

    .section-heading {
        margin-bottom: 16px;
    }

    .section-heading h5,
    .table-card-header h5 {
        color: #394b3d;
        font-weight: 700;
        margin-bottom: 4px;
        font-size: 17px;
    }

    .section-heading p,
    .table-card-header p {
        color: #92928a;
        font-size: 13px;
        margin-bottom: 0;
    }

    .section-link {
        color: #627b60;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .section-link:hover {
        color: #394b3d;
    }

    .admin-stat-card {
        background: #fff;
        border: 1px solid #eeece6;
        border-radius: 15px;
        padding: 21px;
        box-shadow: 0 3px 12px rgba(50, 55, 40, .035);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .admin-stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(50, 55, 40, .08);
    }

    .stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .stat-label {
        color: #85857d;
        font-size: 13px;
        display: block;
        margin-bottom: 9px;
    }

    .stat-top h3 {
        color: #394b3d;
        font-size: 27px;
        font-weight: 750;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .operational-value {
        font-size: 23px !important;
    }

    .stat-description {
        color: #a09f97;
        font-size: 12px;
        margin-top: 17px;
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        min-width: 48px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
    }

    .total {
        background: #e9efe8;
        color: #557457;
    }

    .pending {
        background: #fbf1dc;
        color: #b18436;
    }

    .approved {
        background: #e7f1e7;
        color: #54845b;
    }

    .rejected {
        background: #f7e9e5;
        color: #b66c5c;
    }

    .operational-green {
        background: #e9efe8;
        color: #557457;
    }

    .operational-brown {
        background: #f0ece4;
        color: #8b7657;
    }

    .operational-orange {
        background: #fbf1dc;
        color: #b18436;
    }

    .operational-red {
        background: #f7e9e5;
        color: #b66c5c;
    }

    .admin-table-card {
        background: #fff;
        border: 1px solid #eeece6;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(50, 55, 40, .035);
    }

    .table-card-header {
        padding: 22px 24px;
    }

    .admin-table {
        min-width: 650px;
    }

    .admin-table thead th {
        background: #f5f4ef;
        color: #77776e;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 14px 20px;
        border-bottom: 1px solid #eceae3;
        white-space: nowrap;
    }

    .admin-table tbody td {
        color: #55574f;
        font-size: 13px;
        padding: 15px 20px;
        border-color: #f0efe9;
    }

    .admin-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .status-badge {
        display: inline-block;
        border-radius: 20px;
        padding: 6px 11px;
        font-size: 11px;
        font-weight: 650;
        white-space: nowrap;
    }

    .status-pending {
        background: #fbf1dc;
        color: #98702d;
    }

    .status-approved {
        background: #e7f1e7;
        color: #47744e;
    }

    .status-rejected {
        background: #f7e9e5;
        color: #a65d50;
    }

    .status-unknown {
        background: #eeeeeb;
        color: #77776e;
    }

    .empty-state {
        text-align: center;
        padding: 35px 15px !important;
        color: #a09f97 !important;
    }

    .empty-state i {
        font-size: 25px;
        display: block;
        margin-bottom: 8px;
    }

    .empty-state p {
        margin: 0;
    }

    @media (max-width: 767px) {
        .dashboard-header h2 {
            font-size: 23px;
        }

        .dashboard-date {
            width: 100%;
        }

        .table-card-header {
            padding: 18px;
        }

        .admin-stat-card {
            padding: 18px;
        }
    }
</style>

@endsection