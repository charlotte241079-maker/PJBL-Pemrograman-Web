@extends('layouts.app')

@section('title', 'Dashboard - UMKMHub')
@section('page-heading', 'Dashboard')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">{{ __('Dashboard') }}</h2>
        <p class="text-muted mb-0">
            {{ __('Selamat Datang') }}, {{ auth()->user()->name }}{{ auth()->user()->umkm ? ' (' . auth()->user()->umkm->name . ')' : '' }}! {{ __('Kelola usaha dan kembangkan bisnismu.') }}
        </p>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-md-6">
            <div class="card border-0 shadow-sm h-100 dashboard-card">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2">Total Stok Bahan</p>
                        <h2 class="fw-bold mb-2" id="totalStok">0</h2>
                        <small class="text-muted">Jumlah seluruh stok</small>
                    </div>
                    <div class="dashboard-icon bg-primary-subtle text-primary"><i class="bi bi-box-seam"></i></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="card border-0 shadow-sm h-100 dashboard-card">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2">Total Pemasukan</p>
                        <h2 class="fw-bold mb-2" id="totalPembelian">0</h2>
                        <small class="text-muted">Jumlah transaksi</small>
                    </div>
                    <div class="dashboard-icon bg-success-subtle text-success"><i class="bi bi-cart-check"></i></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="card border-0 shadow-sm h-100 dashboard-card">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2">Total Pengeluaran</p>
                        <h2 class="fw-bold mb-2" id="totalPengeluaran">Rp0</h2>
                        <small class="text-muted">Seluruh transaksi</small>
                    </div>
                    <div class="dashboard-icon bg-danger-subtle text-danger"><i class="bi bi-wallet2"></i></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="card border-0 shadow-sm h-100 dashboard-card">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2">Jenis Bahan</p>
                        <h2 class="fw-bold mb-2" id="jenisBahan">0</h2>
                        <small class="text-muted">Bahan terdaftar</small>
                    </div>
                    <div class="dashboard-icon bg-warning-subtle text-warning"><i class="bi bi-tags"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h5 class="fw-bold mb-1">{{ __('Pemasukan Terbaru') }}</h5>
                            <small class="text-muted">Riwayat transaksi pemasukan terbaru yang dapat langsung diperbarui</small>
                        </div>
                        <a href="{{ url('/pembelian') }}" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Keterangan / Item</th>
                                    <th>Jumlah</th>
                                    <th>Total Nominal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="pemasukanTable">
                                <tr><td colspan="5" class="text-center text-muted py-4">Memuat data pemasukan terbaru...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-1">Informasi Stok</h5>
                    <small class="text-muted">Kondisi persediaan bahan</small>
                    <div class="mt-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Stok Aman</span><strong id="stokAman">0</strong>
                        </div>
                        <div class="progress mb-4" style="height: 10px;">
                            <div class="progress-bar bg-success" id="progressAman" style="width: 0%"></div>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Stok Menipis</span><strong id="stokMenipis">0</strong>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-warning" id="progressMenipis" style="width: 0%"></div>
                        </div>
                    </div>
                    <a href="{{ url('/stok-bahan') }}" class="btn btn-outline-primary w-100 mt-4">Kelola Stok Bahan</a>
                </div>
            </div>
        </div>
    </div>

    <div class="text-muted small mt-3" id="dashboardStatus">Memuat data dashboard...</div>
</div>

<div class="modal fade" id="modalEditPemasukan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Update Pemasukan Terbaru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditPemasukan">
                <div class="modal-body">
                    <input type="hidden" id="editPurchaseId">
                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" id="editPurchaseDate" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah / Kuantitas</label>
                        <input type="number" id="editPurchaseQty" class="form-control" min="0.01" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga Satuan (Rp)</label>
                        <input type="number" id="editPurchasePrice" class="form-control" min="1" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan / Keterangan</label>
                        <input type="text" id="editPurchaseNotes" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .dashboard-card { min-height: 155px; border-radius: 12px; transition: transform .2s ease, box-shadow .2s ease; }
    .dashboard-card:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,.08) !important; }
    .dashboard-icon { width: 58px; height: 58px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 27px; flex-shrink: 0; }
</style>

<script>
let cachedPurchases = [];
document.addEventListener('DOMContentLoaded', () => {
    loadDashboard();
    document.getElementById('formEditPemasukan').addEventListener('submit', submitEditPemasukan);
});

function formatRupiah(v) {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(Number(v) || 0);
}
function escapeHTML(v) {
    return String(v ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'})[c]);
}
function formatTanggal(v) {
    if (!v) return '-';
    const d = new Date(String(v).substring(0, 10) + 'T00:00:00');
    return isNaN(d.getTime()) ? '-' : d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
}
async function fetchAPI(url, options = {}) {
    const token = document.querySelector('meta[name=csrf-token]')?.content || '';
    const res = await fetch(url, {
        ...options,
        headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, ...(options.headers || {}) }
    });
    const data = await res.json();
    if (!res.ok) throw new Error(data.message || 'Gagal memproses permintaan');
    return data;
}

async function loadDashboard() {
    const status = document.getElementById('dashboardStatus');
    try {
        const [ingRes, purRes, expRes] = await Promise.all([
            fetchAPI('/api/v1/ingredients'),
            fetchAPI('/api/v1/purchases'),
            fetchAPI('/api/v1/expenses')
        ]);
        const ingredients = ingRes.data || [];
        cachedPurchases = purRes.data || [];
        const expenses = expRes.data || [];

        document.getElementById('totalStok').textContent = ingredients.reduce((t, i) => t + Number(i.stock || 0), 0).toLocaleString('id-ID');
        document.getElementById('totalPembelian').textContent = cachedPurchases.length;
        document.getElementById('totalPengeluaran').textContent = formatRupiah(expenses.reduce((t, i) => t + Number(i.amount || 0), 0));
        document.getElementById('jenisBahan').textContent = ingredients.length;

        const stokMenipis = ingredients.filter(i => Number(i.stock || 0) <= Number(i.min_stock || 0)).length;
        const stokAman = ingredients.length - stokMenipis;
        document.getElementById('stokAman').textContent = stokAman;
        document.getElementById('stokMenipis').textContent = stokMenipis;
        document.getElementById('progressAman').style.width = (ingredients.length ? stokAman / ingredients.length * 100 : 0) + '%';
        document.getElementById('progressMenipis').style.width = (ingredients.length ? stokMenipis / ingredients.length * 100 : 0) + '%';

        renderPemasukanTerbaru(cachedPurchases);
        status.textContent = 'Data dashboard berhasil diperbarui.';
    } catch (e) {
        status.textContent = 'Gagal memuat sebagian data dashboard.';
    }
}

function renderPemasukanTerbaru(purchases) {
    const tbody = document.getElementById('pemasukanTable');
    const terbaru = [...purchases].sort((a, b) => new Date(b.purchase_date) - new Date(a.purchase_date)).slice(0, 5);
    if (!terbaru.length) {
        tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">Belum ada data pemasukan terbaru.</td></tr>';
        return;
    }
    tbody.innerHTML = terbaru.map(p => `
        <tr>
            <td>${formatTanggal(p.purchase_date)}</td>
            <td class="fw-semibold">${escapeHTML(p.ingredient?.name || p.notes || 'Transaksi Pemasukan')}</td>
            <td>${Number(p.quantity || 0)} ${escapeHTML(p.ingredient?.unit || '')}</td>
            <td class="text-success fw-semibold">+ ${formatRupiah(p.total_price)}</td>
            <td>
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="openEditPemasukan(${p.id})">
                    <i class="bi bi-pencil-square"></i> Edit
                </button>
            </td>
        </tr>
    `).join('');
}

function openEditPemasukan(id) {
    const item = cachedPurchases.find(p => p.id === id);
    if (!item) return;
    document.getElementById('editPurchaseId').value = item.id;
    document.getElementById('editPurchaseDate').value = String(item.purchase_date || '').substring(0, 10);
    document.getElementById('editPurchaseQty').value = item.quantity;
    document.getElementById('editPurchasePrice').value = item.unit_price || (item.total_price / (item.quantity || 1));
    document.getElementById('editPurchaseNotes').value = item.notes || '';
    new bootstrap.Modal(document.getElementById('modalEditPemasukan')).show();
}

async function submitEditPemasukan(e) {
    e.preventDefault();
    const id = document.getElementById('editPurchaseId').value;
    const qty = Number(document.getElementById('editPurchaseQty').value);
    const price = Number(document.getElementById('editPurchasePrice').value);
    if (price <= 0 || qty <= 0) return alert('Harga dan jumlah harus lebih dari 0.');

    try {
        await fetchAPI(`/api/v1/purchases/${id}`, {
            method: 'PUT',
            body: JSON.stringify({
                purchase_date: document.getElementById('editPurchaseDate').value,
                quantity: qty,
                unit_price: price,
                total_price: qty * price,
                notes: document.getElementById('editPurchaseNotes').value
            })
        });
        bootstrap.Modal.getInstance(document.getElementById('modalEditPemasukan')).hide();
        loadDashboard();
    } catch (err) {
        alert(err.message);
    }
}
</script>
@endsection
