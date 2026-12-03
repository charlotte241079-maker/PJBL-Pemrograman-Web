@extends('layouts.app')

@section('title', 'Pengeluaran - UMKMHub')
@section('page-heading', 'Pengeluaran')

@section('content')

@php
    $isAdmin = auth()->user()->isAdmin();
@endphp

<div class="container-fluid py-3">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="fw-bold mb-1">Pengeluaran</h2>
            <p class="text-muted mb-0">
                {{ $isAdmin
                    ? 'Pemantauan pengeluaran seluruh UMKM'
                    : 'Pemantauan Keuangan Usaha' }}
            </p>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">

            <div class="input-group" style="width: auto;">
                <span class="input-group-text bg-white text-muted small">
                    <i class="bi bi-currency-exchange me-1"></i> Kurs
                </span>
                <select id="currencySelector"
                    class="form-select fw-semibold"
                    style="min-width: 110px;">
                    <option value="IDR">IDR</option>
                </select>
            </div>

            @unless($isAdmin)
                <button class="btn btn-primary" onclick="openExpenseForm()">
                    <i class="bi bi-plus-lg me-1"></i>
                    Tambah Pengeluaran
                </button>
            @endunless

        </div>
    </div>

    <!-- RINGKASAN -->
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Total Transaksi</p>
                            <h3 class="fw-bold mb-0" id="totalTransaksi">0</h3>
                        </div>
                        <div class="text-primary fs-2">
                            <i class="bi bi-receipt"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Total Pengeluaran</p>
                            <h3 class="fw-bold mb-0" id="totalPengeluaran">Rp0</h3>
                            <small class="text-muted" id="kursInfoText"></small>
                        </div>
                        <div class="text-danger fs-2">
                            <i class="bi bi-wallet2"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-2">Pengeluaran Bulan Ini</p>
                            <h3 class="fw-bold mb-0" id="pengeluaranBulanIni">Rp0</h3>
                        </div>
                        <div class="text-success fs-2">
                            <i class="bi bi-calendar-month"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- TABEL -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                <div>
                    <h5 class="fw-bold mb-1">Riwayat Pengeluaran</h5>
                    <p class="text-muted small mb-0">
                        {{ $isAdmin
                            ? 'Daftar pengeluaran dari seluruh UMKM yang terdaftar.'
                            : 'Daftar seluruh transaksi pengeluaran usaha.' }}
                    </p>
                </div>

                <div style="max-width: 280px; width: 100%;">
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="search"
                            id="searchExpense"
                            class="form-control"
                            placeholder="Cari pengeluaran...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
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
                        const rawIdr = row.dataset.amountIdr;
                        if (rawIdr !== undefined && rawIdr !== '') {
                            const parsedIdr = Number(rawIdr);
                            if (!Number.isNaN(parsedIdr)) {
                                return parsedIdr;
                            }
                        }

                        const orderedCell = row.querySelector('td[data-order]');
                        if (orderedCell) {
                            const parsedAttr = Number(String(orderedCell.getAttribute('data-order')).replace(/[^0-9.-]+/g, ''));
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
                                return cIdx >= 2 && cIdx <= 5
                                    && !/rp/i.test(t)
                                    && !/\d{4}/.test(t)
                                    && t.length > 0
                                    && t.length < 40;
                            });

                            const labelVal = catCell
                                ? catCell.innerText.split('\n')[0].trim()
                                : (cells[2]?.innerText.split('\n')[0].trim() || '');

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

                    window.refreshExpenseBreakdown = function () {
                        populateOptions();
                        applyFilter();
                    };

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

                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>

                            @if($isAdmin)
                                <th>Nama UMKM</th>
                            @endif

                            <th>Nama Pengeluaran</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                            <th>Keterangan</th>

                            @unless($isAdmin)
                                <th>Aksi</th>
                            @endunless
                        </tr>
                    </thead>

                    <tbody id="expenseTable">
                        <tr>
                            <td colspan="{{ $isAdmin ? 7 : 7 }}"
                                class="text-center py-4">
                                Memuat data...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>


{{-- MODAL HANYA UNTUK UMKM --}}
@unless($isAdmin)

<div class="modal fade" id="expenseModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <form id="expenseForm">

                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalTitle">
                        Tambah Pengeluaran
                    </h5>

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>
                </div>

                <div class="modal-body">

                    <input type="hidden" id="expenseId">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Nama Pengeluaran
                        </label>
                        <input type="text"
                            id="title"
                            class="form-control"
                            placeholder="Contoh: Pembelian tepung"
                            maxlength="255"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kategori</label>
                        <select id="category" class="form-select" required>
                            <option value="">Pilih kategori</option>
                            <option value="Bahan Baku">Bahan Baku</option>
                            <option value="Operasional">Operasional</option>
                            <option value="Transportasi">Transportasi</option>
                            <option value="Listrik dan Air">Listrik dan Air</option>
                            <option value="Sewa Tempat">Sewa Tempat</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">
                                Volume / Qty (Opsional)
                            </label>
                            <input type="number"
                                id="qty"
                                class="form-control"
                                placeholder="Contoh: 10"
                                min="0.01"
                                step="0.01">
                        </div>

                        <div class="col-6">
                            <label class="form-label fw-semibold">Satuan</label>
                            <select id="unit" class="form-select">
                                <option value="">-- Pilih Satuan --</option>
                                <option value="kg">kg</option>
                                <option value="pcs">pcs</option>
                                <option value="liter">liter</option>
                                <option value="gram">gram</option>
                                <option value="ml">ml</option>
                                <option value="box">box</option>
                                <option value="pack">pack</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Jumlah Pengeluaran (Rp)
                        </label>
                        <input type="number"
                            id="amount"
                            class="form-control"
                            placeholder="Masukkan nominal"
                            min="0.01"
                            step="0.01"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Tanggal Pengeluaran
                        </label>
                        <input type="date"
                            id="expense_date"
                            class="form-control"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea id="description"
                            class="form-control"
                            rows="3"
                            placeholder="Catatan tambahan"></textarea>
                    </div>

                    <div id="formError" class="text-danger small"></div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit"
                        class="btn btn-primary"
                        id="btnSimpan">
                        <i class="bi bi-save me-1"></i>
                        Simpan Pengeluaran
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@endunless


<script>
const isAdmin = @json($isAdmin);

let expenses = [];
let lastSummary = {};
let currencyRates = { IDR: 1 };
let selectedCurrency = 'IDR';
let expenseModal = null;

document.addEventListener('DOMContentLoaded', function () {

    @unless($isAdmin)
        expenseModal = new bootstrap.Modal(
            document.getElementById('expenseModal')
        );

        document.getElementById('expenseForm')
            .addEventListener('submit', saveExpense);
    @endunless

    loadCurrencyRates();
    loadExpenses();

    document.getElementById('searchExpense')
        .addEventListener('input', renderExpenses);

    document.getElementById('currencySelector')
        .addEventListener('change', function () {
            selectedCurrency = this.value;
            updateSummary(lastSummary);
            renderExpenses();
        });

    @unless($isAdmin)
        const params = new URLSearchParams(window.location.search);
        const restockItems = (params.get('restock') || '').trim();

        if (restockItems) {
            openExpenseForm({
                title: `Restock Bahan: ${restockItems}`,
                category: 'Bahan Baku',
                qty: 10,
                unit: 'kg',
                description: `Restock cepat untuk bahan stok menipis: ${restockItems}`
            });

            window.history.replaceState(
                {},
                document.title,
                window.location.pathname
            );
        }
    @endunless

});


function getCsrfToken() {
    const cookie = document.cookie
        .split('; ')
        .find(row => row.startsWith('XSRF-TOKEN='));

    return cookie
        ? decodeURIComponent(cookie.split('=').slice(1).join('='))
        : '';
}


async function loadCurrencyRates() {
    const selector = document.getElementById('currencySelector');
    const infoText = document.getElementById('kursInfoText');

    try {
        const response = await fetch('/api/v1/currency', {
            headers: { 'Accept': 'application/json' }
        });

        const result = await response.json();

        if (response.ok && result.status === 'success'
            && result.kurs_per_1_unit) {

            currencyRates = result.kurs_per_1_unit;

            const codes = Object.keys(currencyRates);

            selector.innerHTML = codes.map(code =>
                `<option value="${escapeHTML(code)}"
                    ${code === 'IDR' ? 'selected' : ''}>
                    ${escapeHTML(code)}
                </option>`
            ).join('');

            if (infoText) {
                infoText.textContent =
                    `${result.total_currencies} mata uang tersedia`;
            }
        }
    } catch (error) {
        console.error('Gagal memuat kurs:', error);
    }
}


function formatMoney(valueInIdr) {
    const amount = Number(valueInIdr) || 0;

    if (selectedCurrency === 'IDR') {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(amount);
    }

    const rate = Number(currencyRates[selectedCurrency]) || 1;
    const converted = amount * rate;

    return `${selectedCurrency} ` +
        new Intl.NumberFormat('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 4
        }).format(converted);
}


function formatTanggal(value) {
    if (!value) return '-';

    const date = new Date(String(value).substring(0, 10) + 'T00:00:00');

    if (isNaN(date.getTime())) return escapeHTML(value);

    return date.toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'long',
        year: 'numeric'
    });
}


function escapeHTML(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[char]);
}


async function loadExpenses() {
    const tbody = document.getElementById('expenseTable');
    const colspan = isAdmin ? 7 : 7;

    try {
        const response = await fetch('/api/v1/expenses', {
            headers: {
                'Accept': 'application/json'
            }
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || 'Gagal mengambil data.');
        }

        expenses = result.data || [];
        lastSummary = result.summary || {};

        updateSummary(lastSummary);
        renderExpenses();

    } catch (error) {
        console.error(error);

        tbody.innerHTML = `
            <tr>
                <td colspan="${colspan}"
                    class="text-center text-danger py-4">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    Gagal memuat data pengeluaran.
                    <br>
                    <small>${escapeHTML(error.message)}</small>
                </td>
            </tr>
        `;
    }
}


function updateSummary(summary) {
    document.getElementById('totalTransaksi').textContent =
        summary.total_transaksi ?? expenses.length;

    document.getElementById('totalPengeluaran').textContent =
        formatMoney(summary.total_pengeluaran);

    const now = new Date();

    const totalBulanIni = expenses.reduce((total, item) => {
        const date = String(item.expense_date || '').substring(0, 10);
        const [year, month] = date.split('-').map(Number);

        if (
            year === now.getFullYear() &&
            month === now.getMonth() + 1
        ) {
            return total + Number(item.amount || 0);
        }

        return total;
    }, 0);

    document.getElementById('pengeluaranBulanIni').textContent =
        formatMoney(totalBulanIni);
}


function renderExpenses() {
    const keyword = document.getElementById('searchExpense')
        .value.toLowerCase().trim();

    const filtered = expenses.filter(item => {
        const umkmName = item.umkm?.name || '';

        return (
            (item.title || '').toLowerCase().includes(keyword) ||
            (item.category || '').toLowerCase().includes(keyword) ||
            (item.description || '').toLowerCase().includes(keyword) ||
            umkmName.toLowerCase().includes(keyword)
        );
    });

    const tbody = document.getElementById('expenseTable');
    const colspan = isAdmin ? 7 : 7;

    if (filtered.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="${colspan}"
                    class="text-center text-muted py-4">
                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                    Belum ada data pengeluaran.
                </td>
            </tr>
        `;
        if (typeof window.refreshExpenseBreakdown === 'function') {
            window.refreshExpenseBreakdown();
        }
        return;
    }

    tbody.innerHTML = filtered.map((item, index) => {

        const automatic = item.purchase_id !== null
            && item.purchase_id !== undefined;

        let actionColumn = '';

        if (!isAdmin) {
            if (automatic) {
                actionColumn = `
                    <td>
                        <span class="badge bg-info-subtle text-info">
                            Otomatis dari Pembelian
                        </span>
                    </td>
                `;
            } else {
                actionColumn = `
                    <td>
                        <div class="d-flex gap-1">
                            <button
                                class="btn btn-sm btn-outline-primary"
                                onclick="editExpense(${Number(item.id)})"
                                title="Edit">
                                <i class="bi bi-pencil"></i>
                            </button>

                            <button
                                class="btn btn-sm btn-outline-danger"
                                onclick="deleteExpense(${Number(item.id)})"
                                title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                `;
            }
        }

        const umkmColumn = isAdmin ? `
            <td class="fw-semibold">
                ${escapeHTML(item.umkm?.name || 'UMKM tidak diketahui')}
            </td>
        ` : '';

        return `
            <tr data-amount-idr="${Number(item.amount || 0)}">
                <td>${index + 1}</td>

                <td>${formatTanggal(item.expense_date)}</td>

                ${umkmColumn}

                <td class="fw-semibold">
                    ${escapeHTML(item.title)}
                </td>

                <td>
                    <span class="badge bg-light text-dark border">
                        ${escapeHTML(item.category)}
                    </span>
                </td>

                <td class="fw-semibold text-danger" data-order="${Number(item.amount || 0)}">
                    ${formatMoney(item.amount)}
                </td>

                <td>
                    ${escapeHTML(item.description || '-')}
                </td>

                ${actionColumn}
            </tr>
        `;
    }).join('');

    if (typeof window.refreshExpenseBreakdown === 'function') {
        window.refreshExpenseBreakdown();
    }
}


@unless($isAdmin)

function buildDescriptionWithUnit(qtyValue, unitValue, noteValue) {
    const qty = String(qtyValue ?? '').trim();
    const unit = String(unitValue ?? '').trim();
    const note = String(noteValue ?? '').trim();

    let qtyPart = '';

    if (qty && unit) {
        qtyPart = `${qty} ${unit}`;
    } else if (qty) {
        qtyPart = `${qty} unit`;
    } else if (unit) {
        qtyPart = unit;
    }

    if (qtyPart && note) {
        return `${qtyPart} - ${note}`;
    }

    return qtyPart || note;
}


function parseDescriptionUnit(descValue) {
    const raw = String(descValue ?? '').trim();

    const match = raw.match(
        /^(\d+(?:[.,]\d+)?)\s+(kg|pcs|liter|gram|ml|box|pack|unit)\s*(?:-\s*(.*))?$/i
    );

    if (match) {
        return {
            qty: match[1].replace(',', '.'),
            unit: match[2].toLowerCase() === 'unit'
                ? ''
                : match[2].toLowerCase(),
            description: match[3] || ''
        };
    }

    return {
        qty: '',
        unit: '',
        description: raw
    };
}


function openExpenseForm(prefill = {}) {
    document.getElementById('expenseForm').reset();

    document.getElementById('expenseId').value = '';

    document.getElementById('modalTitle').textContent =
        prefill.title
            ? 'Restock / Tambah Pengeluaran'
            : 'Tambah Pengeluaran';

    document.getElementById('btnSimpan').innerHTML =
        '<i class="bi bi-save me-1"></i> Simpan Pengeluaran';

    document.getElementById('formError').textContent = '';

    const today = new Date().toISOString().split('T')[0];

    document.getElementById('expense_date').value =
        prefill.expense_date || today;

    if (prefill.title) {
        document.getElementById('title').value = prefill.title;
    }

    if (prefill.category) {
        document.getElementById('category').value = prefill.category;
    }

    if (prefill.qty) {
        document.getElementById('qty').value = prefill.qty;
    }

    if (prefill.unit) {
        document.getElementById('unit').value = prefill.unit;
    }

    if (prefill.description) {
        document.getElementById('description').value =
            prefill.description;
    }

    expenseModal.show();
}


async function saveExpense(event) {
    event.preventDefault();

    const id = document.getElementById('expenseId').value;
    const button = document.getElementById('btnSimpan');
    const errorElement = document.getElementById('formError');

    const combinedDescription = buildDescriptionWithUnit(
        document.getElementById('qty').value,
        document.getElementById('unit').value,
        document.getElementById('description').value
    );

    const payload = {
        title: document.getElementById('title').value.trim(),
        category: document.getElementById('category').value,
        amount: Number(document.getElementById('amount').value),
        expense_date: document.getElementById('expense_date').value,
        description: combinedDescription
    };

    const url = id
        ? `/api/v1/expenses/${id}`
        : '/api/v1/expenses';

    const method = id ? 'PUT' : 'POST';

    button.disabled = true;
    button.textContent = 'Menyimpan...';
    errorElement.textContent = '';

    try {
        const csrfToken = getCsrfToken();

        const headers = {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        };

        if (csrfToken) {
            headers['X-XSRF-TOKEN'] = csrfToken;
        }

        const response = await fetch(url, {
            method,
            headers,
            body: JSON.stringify(payload)
        });

        const result = await response.json();

        if (!response.ok) {
            const messages = result.errors
                ? Object.values(result.errors).flat().join(', ')
                : result.message;

            throw new Error(messages || 'Gagal menyimpan data.');
        }

        expenseModal.hide();

        document.getElementById('expenseForm').reset();

        await loadExpenses();

    } catch (error) {
        errorElement.textContent = error.message;

    } finally {
        button.disabled = false;

        button.innerHTML =
            '<i class="bi bi-save me-1"></i> Simpan Pengeluaran';
    }
}


async function editExpense(id) {
    try {
        const response = await fetch(`/api/v1/expenses/${id}`, {
            headers: {
                'Accept': 'application/json'
            }
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || 'Gagal mengambil detail.');
        }

        const item = result.data;

        if (item.purchase_id) {
            throw new Error(
                'Pengeluaran dari transaksi pembelian tidak dapat diedit.'
            );
        }

        const parsedDesc = parseDescriptionUnit(
            item.description || ''
        );

        document.getElementById('expenseId').value = item.id;
        document.getElementById('title').value = item.title;
        document.getElementById('category').value = item.category;
        document.getElementById('qty').value = parsedDesc.qty;
        document.getElementById('unit').value = parsedDesc.unit;
        document.getElementById('amount').value = item.amount;

        document.getElementById('expense_date').value =
            String(item.expense_date).substring(0, 10);

        document.getElementById('description').value =
            parsedDesc.description;

        document.getElementById('modalTitle').textContent =
            'Edit Pengeluaran';

        document.getElementById('btnSimpan').innerHTML =
            '<i class="bi bi-save me-1"></i> Simpan Perubahan';

        document.getElementById('formError').textContent = '';

        expenseModal.show();

    } catch (error) {
        alert(error.message);
    }
}


async function deleteExpense(id) {
    const item = expenses.find(expense => Number(expense.id) === Number(id));

    if (item?.purchase_id) {
        alert('Pengeluaran dari pembelian tidak dapat dihapus secara terpisah.');
        return;
    }

    if (!confirm('Yakin ingin menghapus pengeluaran ini?')) {
        return;
    }

    try {
        const csrfToken = getCsrfToken();

        const headers = {
            'Accept': 'application/json'
        };

        if (csrfToken) {
            headers['X-XSRF-TOKEN'] = csrfToken;
        }

        const response = await fetch(`/api/v1/expenses/${id}`, {
            method: 'DELETE',
            headers
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || 'Gagal menghapus data.');
        }

        await loadExpenses();

    } catch (error) {
        alert(error.message);
    }
}

@endunless

</script>

@endsection