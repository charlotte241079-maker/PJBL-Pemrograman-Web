@extends('layouts.app')
@section('title', 'Daftarkan Usaha UMKM Baru')
@section('content')
<div class="container py-4" style="max-width: 650px;">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h4 class="fw-bold mb-1">Daftarkan Usaha UMKM Baru</h4>
            <p class="text-muted small mb-4">Satu akun dapat mengelola lebih dari satu profil usaha UMKM setelah disetujui Admin.</p>
            <form method="POST" action="{{ route('umkm.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Usaha UMKM</label>
                    <input type="text" name="business_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Jenis Usaha</label>
                    <select name="business_type" class="form-select" required>
                        <option value="Kuliner">Kuliner / Makanan & Minuman</option>
                        <option value="Fashion">Fashion & Kerajinan</option>
                        <option value="Jasa">Jasa & Ritel</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nomor Telepon / WhatsApp</label>
                    <input type="text" name="phone" class="form-control" placeholder="081234567890" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat Usaha</label>
                    <textarea name="address" rows="3" class="form-control" required></textarea>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('dashboard') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary">Ajukan Registrasi Usaha</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
