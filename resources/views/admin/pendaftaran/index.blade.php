@extends('layouts.app')

@section('title', 'Persetujuan Pendaftaran - UMKMHub')
@section('page-heading', 'Persetujuan Pendaftaran')

@section('content')

<div class="container-fluid admin-registration py-4">
    {{-- HEADER --}}
    <div class="registration-header mb-4">
        <div>
            <span class="registration-eyebrow">MANAJEMEN UMKM</span>
            <h2>Persetujuan Pendaftaran</h2>
            <p>
                Tinjau dan kelola permohonan pendaftaran UMKM yang masuk ke UMKMHub.
            </p>
        </div>

        <div class="header-icon">
            <i class="bi bi-clipboard-check"></i>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="alert alert-success registration-alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger registration-alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}
        </div>
    @endif


    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4">

        <div class="col-12 col-md-6 col-xl-4">
            <div class="registration-stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="stat-label">Menunggu Persetujuan</span>
                        <h3>{{ $pendaftaran->count() }}</h3>
                        <small>Permohonan perlu ditinjau</small>
                    </div>

                    <div class="registration-stat-icon">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-4">
            <div class="registration-info-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="info-icon">
                        <i class="bi bi-info-circle"></i>
                    </div>
                    <div>
                        <strong>Informasi Admin</strong>
                        <p>
                            Pastikan informasi usaha telah diperiksa sebelum memberikan keputusan.
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>


    {{-- TABEL PENDAFTARAN --}}
    <div class="registration-table-card">

        <div class="table-card-header">
            <div>
                <h5>Daftar Pendaftar UMKM</h5>
                <p>Daftar usaha yang membutuhkan persetujuan Admin</p>
            </div>

            <span class="pending-count">
                <i class="bi bi-clock-history me-1"></i>
                {{ $pendaftaran->count() }} Menunggu
            </span>
        </div>


        <div class="table-responsive">
            <table class="table registration-table align-middle mb-0">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Informasi UMKM</th>
                        <th>Nama Pemilik</th>
                        <th>Jenis Usaha</th>
                        <th>No. Telepon</th>
                        <th>Tanggal Daftar</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($pendaftaran as $index => $umkm)

                        <tr>
                            <td class="text-muted">
                                {{ $index + 1 }}
                            </td>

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

                            <td>
                                {{ $umkm->owner_name }}
                            </td>

                            <td>
                                {{ $umkm->business_type ?? '-' }}
                            </td>

                            <td>
                                {{ $umkm->phone ?? '-' }}
                            </td>

                            <td>
                                {{ $umkm->created_at?->format('d M Y') ?? '-' }}
                            </td>

                            <td>
                                <div class="registration-actions">

                                    {{-- SETUJUI --}}
                                    <form
                                        action="{{ route('admin.pendaftaran.approve', $umkm->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah kamu yakin ingin menyetujui pendaftaran {{ addslashes($umkm->name) }}?')"
                                    >
                                        @csrf

                                        <button
                                            type="submit"
                                            class="action-button approve-button"
                                            title="Setujui pendaftaran"
                                        >
                                            <i class="bi bi-check-lg"></i>
                                            Setujui
                                        </button>
                                    </form>


                                    {{-- TOLAK --}}
                                    <form
                                        action="{{ route('admin.pendaftaran.reject', $umkm->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah kamu yakin ingin menolak pendaftaran {{ addslashes($umkm->name) }}?')"
                                    >
                                        @csrf

                                        <button
                                            type="submit"
                                            class="action-button reject-button"
                                            title="Tolak pendaftaran"
                                        >
                                            <i class="bi bi-x-lg"></i>
                                            Tolak
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="registration-empty">
                                    <div class="empty-icon">
                                        <i class="bi bi-clipboard-check"></i>
                                    </div>

                                    <h6>Tidak Ada Pendaftaran Baru</h6>

                                    <p>
                                        Saat ini belum ada UMKM yang menunggu persetujuan.
                                        Semua permohonan sudah ditinjau.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

    </div>

</div>


<style>
    .admin-registration {
        color: #3e4038;
    }

    /* HEADER */
    .registration-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        padding: 25px;
        background: #f3f1eb;
        border-radius: 16px;
    }

    .registration-eyebrow {
        color: #8b7657;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.4px;
    }

    .registration-header h2 {
        color: #394b3d;
        font-size: 25px;
        font-weight: 750;
        margin: 7px 0;
    }

    .registration-header p {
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

    /* ALERT */
    .registration-alert {
        border: none;
        border-radius: 10px;
        font-size: 13px;
    }

    /* STATISTIK */
    .registration-stat-card,
    .registration-info-card {
        height: 100%;
        background: #fff;
        border: 1px solid #eeece6;
        border-radius: 14px;
        padding: 22px;
        box-shadow: 0 3px 12px rgba(50, 55, 40, .035);
    }

    .stat-label {
        color: #85857d;
        font-size: 13px;
    }

    .registration-stat-card h3 {
        color: #394b3d;
        font-size: 30px;
        font-weight: 750;
        margin: 8px 0 3px;
    }

    .registration-stat-card small {
        color: #a09f97;
        font-size: 12px;
    }

    .registration-stat-icon,
    .info-icon {
        width: 48px;
        height: 48px;
        border-radius: 13px;
        background: #fbf1dc;
        color: #ad853d;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        flex-shrink: 0;
    }

    .info-icon {
        background: #e9efe8;
        color: #557457;
    }

    .registration-info-card strong {
        color: #394b3d;
        font-size: 13px;
    }

    .registration-info-card p {
        color: #92928a;
        font-size: 12px;
        margin: 5px 0 0;
        line-height: 1.5;
    }

    /* TABLE CARD */
    .registration-table-card {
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

    .pending-count {
        background: #fbf1dc;
        color: #98702d;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 650;
    }

    /* TABLE */
    .registration-table {
        min-width: 850px;
    }

    .registration-table thead th {
        background: #f5f4ef;
        color: #77776e;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 15px 17px;
        white-space: nowrap;
        border-bottom: 1px solid #eceae3;
    }

    .registration-table tbody td {
        color: #55574f;
        font-size: 12px;
        padding: 16px 17px;
        border-color: #f0efe9;
    }

    .registration-table tbody tr:last-child td {
        border-bottom: 0;
    }

    /* BUSINESS */
    .business-cell {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 150px;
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

    /* ACTIONS */
    .registration-actions {
        display: flex;
        justify-content: center;
        gap: 7px;
    }

    .registration-actions form {
        margin: 0;
    }

    .action-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 7px 10px;
        border: none;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 650;
        white-space: nowrap;
        transition: .2s ease;
    }

    .approve-button {
        background: #e7f1e7;
        color: #47744e;
    }

    .approve-button:hover {
        background: #d5e6d5;
        color: #345c3a;
    }

    .reject-button {
        background: #f7e9e5;
        color: #a65d50;
    }

    .reject-button:hover {
        background: #f0d9d3;
        color: #87483e;
    }

    /* EMPTY STATE */
    .registration-empty {
        padding: 50px 20px;
        text-align: center;
    }

    .empty-icon {
        width: 65px;
        height: 65px;
        border-radius: 18px;
        background: #f0eee7;
        color: #8b7657;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        margin: 0 auto 15px;
    }

    .registration-empty h6 {
        color: #394b3d;
        font-weight: 700;
        font-size: 15px;
    }

    .registration-empty p {
        max-width: 380px;
        margin: 7px auto 0;
        color: #92928a;
        font-size: 12px;
        line-height: 1.6;
    }

    @media (max-width: 767px) {
        .registration-header {
            padding: 20px;
        }

        .registration-header h2 {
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
    }
</style>

@endsection