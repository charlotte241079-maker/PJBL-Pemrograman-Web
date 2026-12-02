@extends('layouts.app')

@section('title', 'Data Pembelian - UMKMHub')
@section('page-heading', 'Data Pembelian')

@php
    $isAdmin = auth()->user()->isAdmin();
@endphp

@section('content')
<div class="container-fluid purchase-page">

    {{-- HEADER --}}
    <div class="purchase-header">
        <div>
            <span class="purchase-eyebrow">
                {{ $isAdmin ? 'MONITORING OPERASIONAL' : 'MANAJEMEN TRANSAKSI' }}
            </span>
            <h2>{{ $isAdmin ? 'Data Pembelian UMKM' : 'Pembelian & Transaksi' }}</h2>
            <p>
                {{ $isAdmin
                    ? 'Pantau seluruh transaksi pembelian dari UMKM yang terdaftar di UMKMHub.'
                    : 'Kelola transaksi pembelian dan catat kebutuhan usaha Anda.' }}
            </p>
        </div>
        <div class="purchase-header-icon">
            <i class="bi bi-cart-check"></i>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm purchase-alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm purchase-alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm purchase-alert">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- PERINGATAN STOK --}}
    @if(!$isAdmin && $lowStockIngredients->count() > 0)
        <div class="low-stock-alert">
            <div class="d-flex align-items-start gap-3">
                <div class="low-stock-icon">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <div class="flex-grow-1">
                    <strong>Beberapa stok bahan mulai menipis</strong>
                    <p class="mb-2">Periksa persediaan berikut agar kegiatan usaha tetap berjalan.</p>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($lowStockIngredients as $low)
                            <span class="low-stock-item">
                                {{ $low->name }} · {{ $low->stock }} {{ $low->unit }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>

            <a href="{{ route('pengeluaran.index', [
                'restock' => $lowStockIngredients->pluck('name')->implode(', ')
            ]) }}" class="btn restock-button btn-sm mt-3">
                <i class="bi bi-plus-circle me-1"></i> Restock Cepat
            </a>
        </div>
    @endif

    {{-- FORM PEMBELIAN KHUSUS UMKM --}}
    @if(!$isAdmin)
        <div class="purchase-form-card">

            <div class="section-card-header">
                <div class="d-flex align-items-center gap-3">
                    <div class="section-icon">
                        <i class="bi bi-plus-circle"></i>
                    </div>
                    <div>
                        <h5>Input Transaksi Pembelian</h5>
                        <p>Catat pembelian bahan dan informasi transaksi usaha.</p>
                    </div>
                </div>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('pembelian.store') }}" method="POST">
                    @csrf

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="purchase-label">Tanggal Transaksi</label>
                            <input
                                type="date"
                                name="purchase_date"
                                value="{{ old('purchase_date', date('Y-m-d')) }}"
                                class="form-control purchase-input"
                                required>
                        </div>

                        <div class="col-md-6">
                            <label class="purchase-label">Sumber / Supplier</label>
                            <select name="supplier_id" class="form-select purchase-input" required>
                                <option value="">-- Pilih Supplier --</option>
                                @foreach($suppliers as $sup)
                                    <option
                                        value="{{ $sup->id }}"
                                        {{ old('supplier_id') == $sup->id ? 'selected' : '' }}>
                                        {{ $sup->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="purchase-label">Nama Pembeli / Catatan Pesanan</label>
                            <input
                                type="text"
                                name="notes"
                                value="{{ old('notes') }}"
                                class="form-control purchase-input"
                                placeholder="Contoh: Pembeli Bu Rina - Tunai / Transfer / Nota-090">
                        </div>
                    </div>

                    <div class="item-section mb-4">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                            <div>
                                <h6 class="fw-bold mb-1">Daftar Item Pembelian</h6>
                                <small class="text-muted">Tambahkan bahan, jumlah, dan harga satuan.</small>
                            </div>
                            <button type="button" class="btn add-item-button btn-sm" id="addItemButton">
                                <i class="bi bi-plus-lg me-1"></i> Tambah Item
                            </button>
                        </div>

                        <div id="itemsContainer">
                            <div class="row g-2 mb-2 align-items-center item-row">
                                <div class="col-md-5">
                                    <select name="ingredient_ids[]" class="form-select purchase-input" required>
                                        <option value="">-- Pilih Bahan --</option>
                                        @foreach($ingredients as $ing)
                                            <option
                                                value="{{ $ing->id }}"
                                                {{ old('ingredient_ids.0') == $ing->id ? 'selected' : '' }}>
                                                {{ $ing->name }} ({{ $ing->unit }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <input
                                        type="number"
                                        step="0.01"
                                        name="quantities[]"
                                        value="{{ old('quantities.0') }}"
                                        class="form-control purchase-input qty-input"
                                        placeholder="Jumlah"
                                        min="0.1"
                                        required>
                                </div>

                                <div class="col-md-4">
                                    <input
                                        type="number"
                                        name="unit_prices[]"
                                        value="{{ old('unit_prices.0') }}"
                                        class="form-control purchase-input price-input"
                                        placeholder="Harga satuan"
                                        min="0"
                                        required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="purchase-total">
                        <div>
                            <span>Total Transaksi</span>
                            <small>Akumulasi seluruh item pembelian</small>
                        </div>
                        <strong id="totalLabel">Rp 0</strong>
                    </div>

                    <button type="submit" class="btn save-purchase-button w-100 mt-4">
                        <i class="bi bi-check-circle me-2"></i>
                        Simpan Transaksi dan Update Stok
                    </button>
                </form>
            </div>
        </div>
    @endif

    {{-- RIWAYAT PEMBELIAN --}}
    <div class="purchase-history-card">
        <div class="history-header">
            <div>
                <h5>Riwayat Pembelian</h5>
                <p>
                    {{ $isAdmin
                        ? 'Seluruh transaksi pembelian dari UMKM yang terdaftar.'
                        : 'Daftar transaksi pembelian yang tercatat pada usaha Anda.' }}
                </p>
            </div>
            <span class="history-badge">
                <i class="bi bi-receipt me-1"></i>
                {{ $purchases->count() }} Transaksi
            </span>
        </div>

        <div class="table-responsive purchase-table-wrapper">
            {{-- Breakdown Filter Dropdown --}}
<div id="breakdown-filter-bar" class="mb-4 p-4 bg-stone-50/70 rounded-xl border border-stone-200/80 flex flex-wrap items-end justify-between gap-3">
    <div class="flex flex-wrap items-end gap-3">
        <div>
            <label for="filter-breakdown-item" class="block text-xs font-semibold text-stone-500 mb-1">Breakdown Item / Kategori</label>
            <select id="filter-breakdown-item" class="text-sm border border-stone-300 rounded-lg px-3 py-1.5 bg-white text-stone-700 focus:outline-none focus:ring-2 focus:ring-emerald-600">
                <option value="">Semua Item / Kategori</option>
            </select>
        </div>
        <div>
            <label for="filter-breakdown-month" class="block text-xs font-semibold text-stone-500 mb-1">Breakdown Bulan</label>
            <select id="filter-breakdown-month" class="text-sm border border-stone-300 rounded-lg px-3 py-1.5 bg-white text-stone-700 focus:outline-none focus:ring-2 focus:ring-emerald-600">
                <option value="">Semua Bulan</option>
            </select>
        </div>
        <button type="button" id="reset-breakdown-btn" class="text-xs font-medium px-3 py-2 rounded-lg border border-stone-300 bg-white text-stone-600 hover:bg-stone-100 transition">
            Reset
        </button>
    </div>
    <div class="bg-emerald-50 border border-emerald-200 rounded-lg px-4 py-2 text-right">
        <span class="block text-[11px] font-medium text-emerald-700">Subtotal Breakdown (<span id="breakdown-count">0</span> transaksi)</span>
        <span id="breakdown-subtotal" class="text-base font-bold text-emerald-800">Rp 0</span>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const bar = document.getElementById('breakdown-filter-bar');
    const table = bar?.parentElement?.querySelector('table') || document.querySelector('table');
    if (!table) return;

    const itemSelect = document.getElementById('filter-breakdown-item');
    const monthSelect = document.getElementById('filter-breakdown-month');
    const resetBtn = document.getElementById('reset-breakdown-btn');
    const subtotalEl = document.getElementById('breakdown-subtotal');
    const countEl = document.getElementById('breakdown-count');

    function populateOptions() {
        const rows = Array.from(table.querySelectorAll('tbody tr'));
        const items = new Set();
        const months = new Set();

        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length < 3) return;
            const texts = Array.from(cells).map(c => c.innerText.trim());
            if (texts.join(' ').toLowerCase().includes('belum ada') || texts.join(' ').toLowerCase().includes('memuat')) return;

            // Ambil kategori (kolom ke-4 jika badge kategori ada) atau nama item/pengeluaran (kolom ke-3/ke-2)
            const catOrItem = (cells[3] && !cells[3].innerText.includes('Rp') && !/\d/.test(cells[3].innerText))
                ? cells[3].innerText.trim()
                : (cells[2]?.innerText.split('\n')[0].trim() || cells[1]?.innerText.split('\n')[0].trim() || '');
            if (catOrItem) items.add(catOrItem);

            const dateCell = texts.find(t => /\d{1,2}\s+[A-Za-z]{3,9}\s+\d{4}|\d{4}-\d{2}-\d{2}/.test(t)) || '';
            if (dateCell) {
                const parts = dateCell.split(/\s+/);
                const monthLabel = parts.length >= 3 ? `${parts[1]} ${parts[2]}` : dateCell.slice(0, 7);
                months.add(monthLabel);
            }
        });

        const curItem = itemSelect.value;
        const curMonth = monthSelect.value;

        itemSelect.innerHTML = '<option value="">Semua Item / Kategori</option>';
        items.forEach(val => {
            const opt = document.createElement('option');
            opt.value = val.toLowerCase();
            opt.textContent = val;
            itemSelect.appendChild(opt);
        });
        itemSelect.value = curItem;

        monthSelect.innerHTML = '<option value="">Semua Bulan</option>';
        months.forEach(val => {
            const opt = document.createElement('option');
            opt.value = val.toLowerCase();
            opt.textContent = val;
            monthSelect.appendChild(opt);
        });
        monthSelect.value = curMonth;
    }

    function applyFilter() {
        const rows = Array.from(table.querySelectorAll('tbody tr'));
        const selectedItem = itemSelect.value;
        const selectedMonth = monthSelect.value;
        let totalNominal = 0;
        let visibleCount = 0;

        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length < 3) return;
            const fullText = row.innerText.toLowerCase();
            if (fullText.includes('belum ada') || fullText.includes('memuat')) return;

            const matchItem = !selectedItem || fullText.includes(selectedItem);
            const matchMonth = !selectedMonth || fullText.includes(selectedMonth);

            if (matchItem && matchMonth) {
                row.style.display = '';
                visibleCount++;
                const rpMatch = row.innerText.match(/Rp\s*([\d.,]+)/i);
                if (rpMatch) {
                    totalNominal += parseInt(rpMatch[1].replace(/[^\d]/g, ''), 10) || 0;
                }
            } else {
                row.style.display = 'none';
            }
        });

        countEl.textContent = visibleCount;
        subtotalEl.textContent = 'Rp ' + totalNominal.toLocaleString('id-ID');
    }

    itemSelect.addEventListener('change', applyFilter);
    monthSelect.addEventListener('change', applyFilter);
    resetBtn.addEventListener('click', () => {
        itemSelect.value = '';
        monthSelect.value = '';
        applyFilter();
    });

    const tbody = table.querySelector('tbody');
    if (tbody) {
        const obs = new MutationObserver(() => {
            populateOptions();
            applyFilter();
        });
        obs.observe(tbody, { childList: true });
    }

    populateOptions();
    applyFilter();
});
</script>
<table id="purchaseTable" class="table purchase-table align-middle mb-0">
                <thead>
                    <tr>
                        @if($isAdmin)
                            <th>Nama UMKM</th>
                        @endif
                        <th>Tanggal</th>
                        <th>Item</th>
                        <th>Jumlah</th>
                        <th>Pembeli / Keterangan</th>
                        <th>Supplier</th>
                        <th>Total Transaksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($purchases as $p)
                        <tr>
                            @if($isAdmin)
                                <td>
                                    <div class="umkm-cell">
                                        <div class="umkm-avatar">
                                            <i class="bi bi-shop"></i>
                                        </div>
                                        <strong>{{ $p->umkm->name ?? 'UMKM tidak diketahui' }}</strong>
                                    </div>
                                </td>
                            @endif

                            <td data-order="{{ $p->purchase_date }}">
                                <span class="date-value">
                                    {{ \Carbon\Carbon::parse($p->purchase_date)->format('d M Y') }}
                                </span>
                            </td>

                            <td>
                                <strong class="ingredient-name">
                                    {{ $p->ingredient->name ?? '-' }}
                                </strong>
                            </td>

                            <td data-order="{{ $p->quantity }}">
                                {{ $p->quantity }} {{ $p->ingredient->unit ?? '' }}
                            </td>

                            <td>
                                <span class="buyer-note">
                                    {{ $p->notes ?? 'Pembeli Umum (Lunas)' }}
                                </span>
                            </td>

                            <td>{{ $p->supplier->name ?? '-' }}</td>

                            <td data-order="{{ $p->total_price }}">
                                <strong class="total-value">
                                    Rp {{ number_format($p->total_price, 0, ',', '.') }}
                                </strong>
                                <small class="ingredient-detail">
                                    Harga satuan: Rp {{ number_format($p->unit_price, 0, ',', '.') }}
                                </small>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

{{-- CSS HALAMAN --}}
@push('styles')
<style>
/* PAGE SPACING */
.purchase-page {
    color: #3e4038;
    padding-top: 0 !important;
    padding-bottom: 25px;
    margin-top: -8px;
}

/* HEADER */
.purchase-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding: 16px 25px;
    background: #f3f1eb;
    border-radius: 16px;
    margin: 0 0 16px;
}

.purchase-eyebrow {
    color: #8b7657;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.4px;
}

.purchase-header h2 {
    color: #394b3d;
    font-size: 25px;
    font-weight: 750;
    margin: 5px 0;
}

.purchase-header p {
    color: #85857d;
    font-size: 13px;
    margin: 0;
}

.purchase-header-icon {
    width: 54px;
    height: 54px;
    border-radius: 14px;
    background: #e3e9df;
    color: #557457;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 25px;
    flex-shrink: 0;
}

.purchase-alert {
    margin-bottom: 15px;
}

/* CARDS */
.purchase-form-card,
.purchase-history-card {
    background: #fff;
    border: 1px solid #eeece6;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 3px 12px rgba(50, 55, 40, .035);
    margin-bottom: 20px;
}

.section-card-header,
.history-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    flex-wrap: wrap;
    padding: 18px 22px;
    border-bottom: 1px solid #eeece6;
}

.section-icon {
    width: 41px;
    height: 41px;
    background: #e9efe8;
    color: #557457;
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 19px;
}

.section-card-header h5,
.history-header h5 {
    color: #394b3d;
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 4px;
}

.section-card-header p,
.history-header p {
    color: #92928a;
    font-size: 12px;
    margin: 0;
}

/* FORM */
.purchase-label {
    display: block;
    margin-bottom: 7px;
    color: #66685f;
    font-size: 12px;
    font-weight: 650;
}

.purchase-input {
    min-height: 41px;
    background: #f7f6f2;
    border: 1px solid #eeece6;
    border-radius: 8px;
    color: #42453d;
    font-size: 12px;
}

.purchase-input:focus {
    background: #fff;
    border-color: #91a28d;
    box-shadow: 0 0 0 3px rgba(85, 116, 87, .09);
}

/* ITEM SECTION */
.item-section {
    padding: 17px;
    background: #faf9f6;
    border: 1px solid #eeece6;
    border-radius: 12px;
}

.item-section h6 {
    color: #394b3d;
    font-size: 13px;
}

.add-item-button {
    background: #e9efe8;
    color: #557457;
    border: 1px solid #dce6d9;
    border-radius: 7px;
    font-size: 11px;
    font-weight: 650;
}

.add-item-button:hover {
    background: #dce8da;
    color: #394b3d;
}

.remove-item-button {
    background: #f7e9e5;
    color: #a65d50;
    border-radius: 8px;
}

.remove-item-button:hover {
    background: #f0d9d3;
    color: #87483e;
}

/* TOTAL */
.purchase-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 15px 18px;
    background: #f3f1eb;
    border-radius: 10px;
}

.purchase-total span {
    display: block;
    color: #394b3d;
    font-size: 13px;
    font-weight: 700;
}

.purchase-total small {
    display: block;
    color: #92928a;
    font-size: 11px;
    margin-top: 3px;
}

.purchase-total strong {
    color: #557457;
    font-size: 21px;
    font-weight: 750;
    white-space: nowrap;
}

.save-purchase-button {
    padding: 12px;
    background: #394b3d;
    color: #fff;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 650;
}

.save-purchase-button:hover {
    background: #2e3e32;
    color: #fff;
}

/* LOW STOCK */
.low-stock-alert {
    padding: 17px;
    background: #fffaf0;
    border: 1px solid #f0e2c5;
    border-left: 4px solid #c69b4f;
    border-radius: 11px;
    margin-bottom: 18px;
}

.low-stock-icon {
    width: 40px;
    height: 40px;
    background: #fbf1dc;
    color: #ad853d;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.low-stock-alert strong {
    color: #80632f;
    font-size: 13px;
}

.low-stock-alert p {
    color: #92846c;
    font-size: 11px;
    margin-top: 4px;
}

.low-stock-item {
    padding: 5px 9px;
    background: #f7e8d2;
    color: #916b30;
    border-radius: 6px;
    font-size: 10px;
    font-weight: 650;
}

.restock-button {
    background: #394b3d;
    color: #fff;
    font-size: 11px;
}

.restock-button:hover {
    background: #2e3e32;
    color: #fff;
}

/* HISTORY TABLE */
.history-badge {
    padding: 7px 12px;
    background: #e9efe8;
    color: #557457;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
}

.purchase-table-wrapper {
    padding: 0 20px 15px;
}

.purchase-table {
    min-width: 850px;
    width: 100% !important;
}

.purchase-table thead th {
    padding: 14px;
    background: #f5f4ef;
    color: #77776e;
    border-bottom: 1px solid #eceae3;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .4px;
    white-space: nowrap;
}

.purchase-table tbody td {
    padding: 14px;
    border-color: #f0efe9;
    color: #55574f;
    font-size: 12px;
}

.purchase-table tbody tr:hover {
    background: #faf9f6;
}

.umkm-cell {
    display: flex;
    align-items: center;
    gap: 9px;
    min-width: 150px;
}

.umkm-avatar {
    width: 34px;
    height: 34px;
    background: #e9efe8;
    color: #557457;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.umkm-cell strong {
    color: #394b3d;
    font-size: 11px;
}

.date-value {
    color: #77776e;
    white-space: nowrap;
}

.ingredient-name {
    display: block;
    color: #394b3d;
    font-size: 12px;
}

.ingredient-detail {
    display: block;
    color: #92928a;
    font-size: 10px;
    margin-top: 4px;
}

.buyer-note {
    display: inline-block;
    max-width: 180px;
    padding: 6px 9px;
    background: #f3f1eb;
    color: #77776e;
    border-radius: 7px;
    font-size: 10px;
    overflow-wrap: anywhere;
}

.total-value {
    color: #557457;
    white-space: nowrap;
    font-size: 12px;
}

/* DATATABLES */
.purchase-history-card .dt-container {
    padding-top: 15px;
    color: #77776e;
    font-size: 12px;
}

.purchase-history-card .dt-layout-row {
    align-items: center;
    gap: 10px;
}

.purchase-history-card .dt-search input,
.purchase-history-card .dt-length select {
    border: 1px solid #eeece6;
    border-radius: 7px;
    padding: 7px 10px;
    background: #f7f6f2;
    color: #394b3d;
    outline: none;
    margin-left: 6px;
}

.purchase-history-card .dt-search input:focus,
.purchase-history-card .dt-length select:focus {
    border-color: #91a28d;
    box-shadow: 0 0 0 3px rgba(85, 116, 87, .09);
}

.purchase-history-card .dt-paging .dt-paging-button {
    border-radius: 7px !important;
    font-size: 11px;
}

.purchase-history-card .dt-paging .dt-paging-button.current {
    background: #394b3d !important;
    color: #fff !important;
    border-color: #394b3d !important;
}

.purchase-history-card .dt-info {
    padding-top: 12px;
}

/* RESPONSIVE */
@media (max-width: 767px) {
    .purchase-page {
        padding-top: 8px !important;
    }

    .purchase-header {
        padding: 16px 18px;
        margin-bottom: 16px;
    }

    .purchase-header h2 {
        font-size: 21px;
    }

    .purchase-header-icon {
        width: 45px;
        height: 45px;
        font-size: 21px;
    }

    .section-card-header,
    .history-header {
        padding: 16px;
    }

    .purchase-form-card .card-body {
        padding: 18px !important;
    }

    .item-section {
        padding: 13px;
    }

    .purchase-total strong {
        font-size: 17px;
    }

    .purchase-table-wrapper {
        padding: 0 12px 12px;
    }
}
</style>
@endpush

{{-- JAVASCRIPT FORM PEMBELIAN --}}
@if(!$isAdmin)
    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('itemsContainer');
        const addButton = document.getElementById('addItemButton');
        const totalLabel = document.getElementById('totalLabel');

        const ingredientOptions = @json(
            $ingredients->map(fn($ing) => [
                'id' => $ing->id,
                'name' => $ing->name,
                'unit' => $ing->unit
            ])->values()
        );

        function calculateTotal() {
            let total = 0;

            document.querySelectorAll('.item-row').forEach(row => {
                const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
                const price = parseFloat(row.querySelector('.price-input').value) || 0;
                total += qty * price;
            });

            totalLabel.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        function addFormRow() {
            const row = document.createElement('div');
            row.className = 'row g-2 mb-2 align-items-center item-row';

            const select = document.createElement('select');
            select.name = 'ingredient_ids[]';
            select.className = 'form-select purchase-input';
            select.required = true;

            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = '-- Pilih Bahan --';
            select.appendChild(placeholder);

            ingredientOptions.forEach(item => {
                const option = document.createElement('option');
                option.value = item.id;
                option.textContent = `${item.name} (${item.unit})`;
                select.appendChild(option);
            });

            const selectCol = document.createElement('div');
            selectCol.className = 'col-md-5';
            selectCol.appendChild(select);

            const qtyCol = document.createElement('div');
            qtyCol.className = 'col-md-3';
            qtyCol.innerHTML = `
                <input type="number" step="0.01" name="quantities[]"
                    class="form-control purchase-input qty-input"
                    placeholder="Jumlah" min="0.1" required>
            `;

            const priceCol = document.createElement('div');
            priceCol.className = 'col-md-4';
            priceCol.innerHTML = `
                <div class="d-flex gap-2">
                    <input type="number" name="unit_prices[]"
                        class="form-control purchase-input price-input"
                        placeholder="Harga satuan" min="0" required>
                    <button type="button" class="btn remove-item-button"
                        aria-label="Hapus item">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            `;

            row.append(selectCol, qtyCol, priceCol);
            container.appendChild(row);
        }

        addButton.addEventListener('click', addFormRow);

        container.addEventListener('input', function (event) {
            if (event.target.matches('.qty-input, .price-input')) {
                calculateTotal();
            }
        });

        container.addEventListener('click', function (event) {
            const removeButton = event.target.closest('.remove-item-button');

            if (!removeButton) return;

            const rows = container.querySelectorAll('.item-row');

            if (rows.length <= 1) {
                alert('Minimal harus ada satu item pembelian.');
                return;
            }

            removeButton.closest('.item-row').remove();
            calculateTotal();
        });

        calculateTotal();
    });
    </script>
    @endpush
@endif

{{-- JAVASCRIPT DATATABLES --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const table = document.querySelector('#purchaseTable');

    if (!table) return;

    if (typeof DataTable === 'undefined') {
        console.error('DataTables tidak ditemukan. Periksa koneksi dan URL CDN.');
        return;
    }

    new DataTable(table, {
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
        ordering: true,
        searching: true,
        paging: true,
        info: true,
        scrollX: true,
        autoWidth: false,
        order: [[{{ $isAdmin ? 1 : 0 }}, 'desc']],
        language: {
            search: 'Cari transaksi:',
            searchPlaceholder: 'Ketik kata kunci...',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ transaksi',
            infoEmpty: 'Tidak ada transaksi',
            infoFiltered: '(disaring dari _MAX_ total transaksi)',
            zeroRecords: 'Data transaksi tidak ditemukan',
            emptyTable: 'Belum ada transaksi pembelian',
            paginate: {
                first: 'Awal',
                last: 'Akhir',
                next: 'Berikutnya',
                previous: 'Sebelumnya'
            }
        }
    });
});
</script>
@endpush
