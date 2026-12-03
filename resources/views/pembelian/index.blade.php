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
                            <select
                                name="supplier_id"
                                id="supplier_id"
                                class="form-select purchase-input notranslate"
                                translate="no"
                                required>
                                <option value="">-- Pilih Supplier --</option>
                                @foreach($suppliers as $sup)
                                    <option
                                        value="{{ $sup->id }}"
                                        {{ old('supplier_id') == $sup->id ? 'selected' : '' }}>
                                        {{ $sup->name }} (ID: {{ $sup->id }})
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
                                    <select name="ingredient_ids[]" class="form-select purchase-input notranslate" translate="no" required>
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
            <style>
                .umkm-breakdown-toolbar {
                    display: flex;
                    flex-wrap: wrap;
                    align-items: flex-end;
                    justify-content: space-between;
                    gap: 16px;
                    background: #faf7f2;
                    border: 1px solid #e6dfd5;
                    border-radius: 14px;
                    padding: 16px 20px;
                    margin-bottom: 20px;
                    box-shadow: 0 2px 6px rgba(45, 38, 30, 0.03);
                }
                .umkm-breakdown-controls {
                    display: flex;
                    flex-wrap: wrap;
                    align-items: flex-end;
                    gap: 14px;
                    flex: 1 1 auto;
                }
                .umkm-breakdown-field {
                    display: flex;
                    flex-direction: column;
                    gap: 6px;
                    min-width: 200px;
                }
                .umkm-breakdown-label {
                    font-size: 11.5px;
                    font-weight: 700;
                    text-transform: uppercase;
                    letter-spacing: 0.04em;
                    color: #6b6257;
                }
                .umkm-breakdown-select {
                    appearance: none;
                    -webkit-appearance: none;
                    background-color: #ffffff;
                    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2357534e' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
                    background-repeat: no-repeat;
                    background-position: right 12px center;
                    background-size: 15px;
                    border: 1px solid #d8d0c5;
                    border-radius: 10px;
                    padding: 9px 36px 9px 13px;
                    font-size: 13.5px;
                    font-weight: 500;
                    color: #2f2a24;
                    cursor: pointer;
                    transition: border-color 0.2s, box-shadow 0.2s;
                }
                .umkm-breakdown-select:hover {
                    border-color: #8b9e8d;
                }
                .umkm-breakdown-select:focus {
                    outline: none;
                    border-color: #46634d;
                    box-shadow: 0 0 0 3px rgba(70, 99, 77, 0.14);
                }
                .umkm-breakdown-reset {
                    display: inline-flex;
                    align-items: center;
                    gap: 6px;
                    background: #ffffff;
                    border: 1px solid #d8d0c5;
                    border-radius: 10px;
                    padding: 9px 15px;
                    font-size: 13px;
                    font-weight: 600;
                    color: #5c5349;
                    cursor: pointer;
                    transition: all 0.2s;
                }
                .umkm-breakdown-reset:hover {
                    background: #f2ece3;
                    border-color: #c7bdb0;
                    color: #2f2a24;
                }
                .umkm-breakdown-summary {
                    display: flex;
                    align-items: center;
                    gap: 14px;
                    background: #eef4ef;
                    border: 1px solid #cfe0d2;
                    border-radius: 12px;
                    padding: 10px 18px;
                    min-width: 230px;
                }
                .umkm-breakdown-icon {
                    width: 38px;
                    height: 38px;
                    border-radius: 10px;
                    background: #46634d;
                    color: #ffffff;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    flex-shrink: 0;
                }
                .umkm-breakdown-meta {
                    display: flex;
                    flex-direction: column;
                    gap: 2px;
                }
                .umkm-breakdown-sublabel {
                    font-size: 11.5px;
                    font-weight: 600;
                    color: #46634d;
                }
                .umkm-breakdown-total {
                    font-size: 17px;
                    font-weight: 800;
                    color: #253b2b;
                    letter-spacing: -0.01em;
                }
                @media (max-width: 768px) {
                    .umkm-breakdown-field, .umkm-breakdown-summary {
                        width: 100%;
                    }
                }
            </style>

            <div id="breakdown-filter-bar" class="umkm-breakdown-toolbar">
                <div class="umkm-breakdown-controls">
                    <div class="umkm-breakdown-field">
                        <label for="filter-breakdown-item" class="umkm-breakdown-label">Breakdown Item / Kategori</label>
                        <select id="filter-breakdown-item" class="umkm-breakdown-select">
                            <option value="">Semua Item / Kategori</option>
                        </select>
                    </div>
                    <div class="umkm-breakdown-field">
                        <label for="filter-breakdown-month" class="umkm-breakdown-label">Breakdown Bulan</label>
                        <select id="filter-breakdown-month" class="umkm-breakdown-select">
                            <option value="">Semua Bulan</option>
                        </select>
                    </div>
                    <button type="button" id="reset-breakdown-btn" class="umkm-breakdown-reset">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                        <span>Reset</span>
                    </button>
                </div>

                <div class="umkm-breakdown-summary">
                    <div class="umkm-breakdown-icon">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    </div>
                    <div class="umkm-breakdown-meta">
                        <span class="umkm-breakdown-sublabel">Subtotal (<span id="breakdown-count">0</span> transaksi)</span>
                        <span id="breakdown-subtotal" class="umkm-breakdown-total notranslate" translate="no">Rp 0</span>
                    </div>
                </div>
            </div>

            <script>
            document.addEventListener('DOMContentLoaded', () => {
                const bar = document.getElementById('breakdown-filter-bar');
                if (!bar) return;

                const container = bar.closest('.card, .history-card, section, div') || document;
                const table = container.querySelector('table') || document.querySelector('table');
                if (!table) return;

                const itemSelect = document.getElementById('filter-breakdown-item');
                const monthSelect = document.getElementById('filter-breakdown-month');
                const resetBtn = document.getElementById('reset-breakdown-btn');
                const subtotalEl = document.getElementById('breakdown-subtotal');
                const countEl = document.getElementById('breakdown-count');

                function getDataRows() {
                    return Array.from(table.querySelectorAll('tbody tr')).filter(row => {
                        const cells = row.querySelectorAll('td');
                        if (cells.length < 3) return false;
                        const txt = row.innerText.toLowerCase();
                        return !txt.includes('belum ada')
                            && !txt.includes('no data')
                            && !txt.includes('memuat')
                            && !txt.includes('tidak ditemukan');
                    });
                }

                function extractRowAmount(row) {
                    const orderedCell = row.querySelector('td[data-order]');
                    if (orderedCell) {
                        const rawAttr = orderedCell.getAttribute('data-order');
                        const parsedAttr = Number(String(rawAttr).replace(/[^0-9.-]+/g, ''));
                        if (!Number.isNaN(parsedAttr) && parsedAttr > 0) {
                            return parsedAttr;
                        }
                    }

                    const cells = Array.from(row.querySelectorAll('td'));
                    for (let i = cells.length - 1; i >= 0; i--) {
                        const text = cells[i].innerText.trim();
                        if (/rp/i.test(text) || /\d{1,3}([.,]\d{3})+/.test(text)) {
                            const mainLine = text.split('\n')[0];
                            const digitsOnly = mainLine.replace(/[^0-9]/g, '');
                            if (digitsOnly) {
                                return parseInt(digitsOnly, 10) || 0;
                            }
                        }
                    }
                    return 0;
                }

                function populateOptions() {
                    const rows = getDataRows();
                    const items = new Map();
                    const months = new Map();

                    rows.forEach((row, idx) => {
                        const cells = Array.from(row.querySelectorAll('td'));
                        const texts = cells.map(c => c.innerText.trim());

                        const catCell = cells.find((c, cIdx) => {
                            const t = c.innerText.trim();
                            return cIdx >= 1 && cIdx <= 4
                                && !/rp/i.test(t)
                                && !/\d{4}/.test(t)
                                && t.length > 0
                                && t.length < 40;
                        });

                        const labelVal = catCell
                            ? catCell.innerText.split('\n')[0].trim()
                            : (cells[1]?.innerText.split('\n')[0].trim() || '');

                        if (labelVal) {
                            const key = labelVal.toLowerCase();
                            if (!items.has(key)) items.set(key, labelVal);
                        }

                        const dateCell = texts.find(t => /\d{1,2}\s+[A-Za-z]{3,12}\s+\d{4}/.test(t)) || '';
                        if (dateCell) {
                            const match = dateCell.match(/\d{1,2}\s+([A-Za-z]{3,12})\s+(\d{4})/);
                            if (match) {
                                const monthLabel = `${match[1]} ${match[2]}`;
                                const monthKey = monthLabel.toLowerCase();
                                if (!months.has(monthKey)) months.set(monthKey, monthLabel);
                            }
                        }

                        row.dataset.breakdownIndex = String(idx);
                    });

                    const curItem = itemSelect.value;
                    const curMonth = monthSelect.value;

                    itemSelect.innerHTML = '<option value="">Semua Item / Kategori</option>';
                    items.forEach((label, key) => {
                        const opt = document.createElement('option');
                        opt.value = key;
                        opt.textContent = label;
                        itemSelect.appendChild(opt);
                    });
                    if (curItem && items.has(curItem)) itemSelect.value = curItem;

                    monthSelect.innerHTML = '<option value="">Semua Bulan</option>';
                    months.forEach((label, key) => {
                        const opt = document.createElement('option');
                        opt.value = key;
                        opt.textContent = label;
                        monthSelect.appendChild(opt);
                    });
                    if (curMonth && months.has(curMonth)) monthSelect.value = curMonth;
                }

                function applyFilter() {
                    const rows = getDataRows();
                    const selectedItem = itemSelect.value;
                    const selectedMonth = monthSelect.value;
                    let totalNominal = 0;
                    let visibleCount = 0;

                    rows.forEach(row => {
                        const fullText = row.innerText.toLowerCase();
                        const matchItem = !selectedItem || fullText.includes(selectedItem);
                        const matchMonth = !selectedMonth || fullText.includes(selectedMonth);

                        if (matchItem && matchMonth) {
                            row.style.display = '';
                            visibleCount++;
                            totalNominal += extractRowAmount(row);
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
                    obs.observe(tbody, { childList: true, subtree: true });
                }

                const langBtns = document.querySelectorAll('[data-lang], .lang-switch, button');
                langBtns.forEach(btn => {
                    const txt = (btn.textContent || '').trim().toUpperCase();
                    if (txt === 'ID' || txt === 'EN') {
                        btn.addEventListener('click', () => {
                            setTimeout(() => {
                                populateOptions();
                                applyFilter();
                            }, 400);
                        });
                    }
                });

                populateOptions();
                applyFilter();
                setTimeout(() => { populateOptions(); applyFilter(); }, 500);
                setTimeout(() => { populateOptions(); applyFilter(); }, 1500);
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
            select.className = 'form-select purchase-input notranslate';
            select.setAttribute('translate', 'no');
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