@extends('layouts.app')

@section('title', 'Data UMKM - UMKMHub')
@section('page-heading', 'Data UMKM')

@section('content')

<div class="container-fluid admin-umkm py-4">

    {{-- HEADER --}}
    <div class="umkm-header mb-4">
        <div>
            <span class="umkm-eyebrow">MANAJEMEN UMKM</span>
            <h2>Data UMKM</h2>
            <p>Pantau dan lihat informasi seluruh UMKM yang terdaftar di UMKMHub.</p>
        </div>

        <div class="header-icon">
            <i class="bi bi-shop"></i>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4">

        <div class="col-12 col-md-6 col-xl-3">
            <div class="umkm-stat-card">
                <div>
                    <span>Total UMKM</span>
                    <h3>{{ $umkms->count() }}</h3>
                    <small>Seluruh usaha terdaftar</small>
                </div>
                <div class="stat-icon icon-green">
                    <i class="bi bi-shop"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="umkm-stat-card">
                <div>
                    <span>UMKM Disetujui</span>
                    <h3>{{ $umkms->where('status', 'approved')->count() }}</h3>
                    <small>Usaha aktif disetujui</small>
                </div>
                <div class="stat-icon icon-blue">
                    <i class="bi bi-patch-check"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="umkm-stat-card">
                <div>
                    <span>Menunggu Persetujuan</span>
                    <h3>{{ $umkms->where('status', 'pending')->count() }}</h3>
                    <small>Perlu ditinjau Admin</small>
                </div>
                <div class="stat-icon icon-yellow">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-3">
            <div class="umkm-stat-card">
                <div>
                    <span>Ditolak</span>
                    <h3>{{ $umkms->where('status', 'rejected')->count() }}</h3>
                    <small>Pendaftaran tidak disetujui</small>
                </div>
                <div class="stat-icon icon-red">
                    <i class="bi bi-x-circle"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- TABEL DATA UMKM --}}
    <div class="umkm-table-card">

        <div class="table-card-header">
            <div>
                <h5>Daftar Seluruh UMKM</h5>
                <p>Informasi usaha yang terdaftar di sistem UMKMHub</p>
            </div>

            <span class="total-badge">
                {{ $umkms->count() }} UMKM
            </span>
        </div>

        <div class="table-responsive">
            <table id="umkmTable" class="table umkm-table align-middle mb-0">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Informasi UMKM</th>
                        <th>Nama Pemilik</th>
                        <th>Jenis Usaha</th>
                        <th>Kontak</th>
                        <th>Status</th>
                        <th>Jumlah Data</th>
                        <th>Tanggal Pendaftaran</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($umkms as $index => $umkm)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            {{-- INFORMASI UMKM --}}
                            <td>
                                <div class="business-cell">
                                    <div class="business-avatar">
                                        <i class="bi bi-shop"></i>
                                    </div>

                                    <div>
                                        <strong>{{ $umkm->name }}</strong>
                                        <small>ID UMKM: #{{ $umkm->id }}</small>
                                    </div>
                                </div>
                            </td>

                            {{-- PEMILIK --}}
                            <td>{{ $umkm->owner_name ?? '-' }}</td>

                            {{-- JENIS USAHA --}}
                            <td>{{ $umkm->business_type ?? '-' }}</td>

                            {{-- KONTAK --}}
                            <td>{{ $umkm->phone ?? '-' }}</td>

                            {{-- STATUS --}}
                            <td>
                                @if ($umkm->status === 'approved')
                                    <span class="status-badge status-approved">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Disetujui
                                    </span>
                                @elseif ($umkm->status === 'pending')
                                    <span class="status-badge status-pending">
                                        <i class="bi bi-clock-fill"></i>
                                        Menunggu
                                    </span>
                                @elseif ($umkm->status === 'rejected')
                                    <span class="status-badge status-rejected">
                                        <i class="bi bi-x-circle-fill"></i>
                                        Ditolak
                                    </span>
                                @else
                                    <span class="status-badge status-unknown">
                                        {{ ucfirst($umkm->status ?? 'Tidak diketahui') }}
                                    </span>
                                @endif
                            </td>

                            {{-- JUMLAH DATA --}}
                            <td>
                                <div class="data-count">
                                    <span>
                                        <i class="bi bi-people"></i>
                                        {{ $umkm->users_count ?? 0 }} pengguna
                                    </span>

                                    <span>
                                        <i class="bi bi-box-seam"></i>
                                        {{ $umkm->ingredients_count ?? 0 }} bahan
                                    </span>

                                    <span>
                                        <i class="bi bi-truck"></i>
                                        {{ $umkm->suppliers_count ?? 0 }} supplier
                                    </span>

                                    <span>
                                        <i class="bi bi-cart"></i>
                                        {{ $umkm->purchases_count ?? 0 }} pembelian
                                    </span>

                                    <span>
                                        <i class="bi bi-wallet2"></i>
                                        {{ $umkm->expenses_count ?? 0 }} pengeluaran
                                    </span>
                                </div>
                            </td>

                            {{-- TANGGAL PENDAFTARAN --}}
                            <td data-order="{{ $umkm->created_at?->timestamp ?? 0 }}">
                                <div class="registration-date">
                                    <strong>
                                        {{ $umkm->created_at?->format('d M Y') ?? '-' }}
                                    </strong>

                                    @if ($umkm->created_at)
                                        <small>
                                            <i class="bi bi-clock me-1"></i>
                                            {{ $umkm->created_at->format('H:i') }} WIB
                                        </small>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    </div>

</div>

<style>
    .admin-umkm {
        color: #3e4038;
    }

    /* HEADER */
    .umkm-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 25px;
        background: #f3f1eb;
        border-radius: 16px;
    }

    .umkm-eyebrow {
        color: #8b7657;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.4px;
    }

    .umkm-header h2 {
        color: #394b3d;
        font-size: 25px;
        font-weight: 750;
        margin: 7px 0;
    }

    .umkm-header p {
        color: #85857d;
        font-size: 13px;
        margin: 0;
    }

    .header-icon {
        width: 58px;
        height: 58px;
        border-radius: 15px;
        background: #e3e9df;
        color: #557457;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        flex-shrink: 0;
    }

    /* STATISTIK */
    .umkm-stat-card {
        height: 100%;
        padding: 21px;
        background: #fff;
        border: 1px solid #eeece6;
        border-radius: 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        box-shadow: 0 3px 12px rgba(50, 55, 40, .035);
    }

    .umkm-stat-card span {
        color: #85857d;
        font-size: 12px;
    }

    .umkm-stat-card h3 {
        color: #394b3d;
        font-size: 29px;
        font-weight: 750;
        margin: 8px 0 3px;
    }

    .umkm-stat-card small {
        color: #a09f97;
        font-size: 11px;
    }

    .stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .icon-green {
        background: #e8efe6;
        color: #557457;
    }

    .icon-blue {
        background: #e8edf3;
        color: #617c9a;
    }

    .icon-yellow {
        background: #fbf1dc;
        color: #ad853d;
    }

    .icon-red {
        background: #f7e9e5;
        color: #a65d50;
    }

    /* TABLE CARD */
    .umkm-table-card {
        background: #fff;
        border: 1px solid #eeece6;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(50, 55, 40, .035);
    }

    .table-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        padding: 22px 24px;
    }

    .table-card-header h5 {
        color: #394b3d;
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .table-card-header p {
        color: #92928a;
        font-size: 12px;
        margin: 0;
    }

    .total-badge {
        background: #e9efe8;
        color: #557457;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    /* TABLE */
    .umkm-table {
        min-width: 1100px;
        width: 100% !important;
    }

    .umkm-table thead th {
        background: #f5f4ef;
        color: #77776e;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 15px;
        white-space: nowrap;
        border-bottom: 1px solid #eceae3;
    }

    .umkm-table tbody td {
        color: #55574f;
        font-size: 12px;
        padding: 16px 15px;
        border-color: #f0efe9;
        vertical-align: middle;
    }

    .umkm-table tbody tr:hover {
        background: #fafaf7;
    }

    /* INFORMASI BISNIS */
    .business-cell {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 160px;
    }

    .business-avatar {
        width: 37px;
        height: 37px;
        border-radius: 10px;
        background: #e9efe8;
        color: #557457;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        flex-shrink: 0;
    }

    .business-cell strong {
        color: #394b3d;
        display: block;
        font-size: 12px;
    }

    .business-cell small {
        color: #a09f97;
        display: block;
        font-size: 10px;
        margin-top: 3px;
    }

    /* STATUS */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-approved {
        background: #e7f1e7;
        color: #47744e;
    }

    .status-pending {
        background: #fbf1dc;
        color: #98702d;
    }

    .status-rejected {
        background: #f7e9e5;
        color: #a65d50;
    }

    .status-unknown {
        background: #efeee9;
        color: #77776e;
    }

    /* JUMLAH DATA */
    .data-count {
        display: flex;
        flex-direction: column;
        gap: 5px;
        min-width: 110px;
    }

    .data-count span {
        color: #77776e;
        font-size: 10px;
        white-space: nowrap;
    }

    .data-count i {
        color: #8b7657;
        margin-right: 5px;
    }

    /* TANGGAL PENDAFTARAN */
    .registration-date strong {
        display: block;
        color: #394b3d;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .registration-date small {
        display: block;
        color: #a09f97;
        font-size: 10px;
        margin-top: 4px;
        white-space: nowrap;
    }

    /* DATATABLES */
    #umkmTable_wrapper {
        padding: 0 20px 20px;
        color: #77776e;
        font-size: 12px;
    }

    #umkmTable_wrapper .dataTables_length,
    #umkmTable_wrapper .dataTables_filter {
        margin-bottom: 18px;
        color: #77776e;
        font-size: 12px;
    }

    #umkmTable_wrapper .dataTables_filter input,
    #umkmTable_wrapper .dataTables_length select {
        border: 1px solid #e5e3da;
        border-radius: 8px;
        padding: 7px 10px;
        color: #55574f;
        outline: none;
        background: #fff;
    }

    #umkmTable_wrapper .dataTables_filter input:focus {
        border-color: #8b9b82;
        box-shadow: 0 0 0 3px rgba(85, 116, 87, .1);
    }

    #umkmTable_wrapper .dataTables_info {
        color: #92928a;
        font-size: 11px;
        padding-top: 15px;
    }

    #umkmTable_wrapper .dataTables_paginate {
        padding-top: 10px;
    }

    #umkmTable_wrapper .paginate_button {
        border-radius: 7px !important;
        font-size: 11px;
    }

    #umkmTable_wrapper .paginate_button.current,
    #umkmTable_wrapper .paginate_button.current:hover {
        background: #557457 !important;
        color: #fff !important;
        border: 1px solid #557457 !important;
    }

    #umkmTable_wrapper .paginate_button:hover {
        background: #e9efe8 !important;
        color: #394b3d !important;
        border: 1px solid #e9efe8 !important;
    }

    #umkmTable_wrapper .dataTables_empty {
        padding: 35px 15px;
        color: #92928a;
        text-align: center;
    }

    /* RESPONSIVE */
    @media (max-width: 767px) {
        .umkm-header {
            padding: 20px;
        }

        .umkm-header h2 {
            font-size: 21px;
        }

        .header-icon {
            width: 45px;
            height: 45px;
            font-size: 21px;
        }

        .table-card-header {
            padding: 18px;
        }

        #umkmTable_wrapper {
            padding: 0 12px 15px;
        }

        #umkmTable_wrapper .dataTables_filter {
            text-align: left;
            margin-top: 12px;
        }
    }
</style>

@endsection

@push('scripts')
<script>
    $(document).ready(function () {

        if ($.fn.DataTable.isDataTable('#umkmTable')) {
            $('#umkmTable').DataTable().destroy();
        }

        $('#umkmTable').DataTable({
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            ordering: true,
            searching: true,
            paging: true,
            info: true,
            autoWidth: false,

            // UMKM terbaru ditampilkan lebih dahulu
            order: [[7, 'desc']],

            columnDefs: [
                {
                    targets: [0, 6],
                    orderable: false,
                    searchable: false
                }
            ],

            language: {
                search: "Cari UMKM:",
                searchPlaceholder: "Nama usaha, pemilik, kategori...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ UMKM",
                infoEmpty: "Belum ada data UMKM",
                infoFiltered: "(disaring dari _MAX_ total data)",
                zeroRecords: "Data UMKM tidak ditemukan",
                emptyTable: "Belum ada data UMKM yang terdaftar",

                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Berikutnya",
                    previous: "Sebelumnya"
                }
            }
        });

    });
</script>
@endpush
