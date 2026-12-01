@extends('layouts.app')

@section('title', 'Kategori Stok')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Kategori Stok</h4>
            <p class="text-muted mb-0">Kelola kategori bahan berdasarkan jenis usaha UMKM.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form tambah kategori --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h5 class="fw-semibold mb-3">Tambah Kategori</h5>

            <form action="{{ route('admin.kategori-stok.store') }}" method="POST">
                @csrf

                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Jenis Usaha</label>
                        <select name="business_type" class="form-select" required>
                            <option value="">Pilih jenis usaha</option>
                            @foreach($businessTypes as $type)
                                <option value="{{ $type }}" @selected(old('business_type') === $type)>
                                    {{ $type }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-5">
                        <label class="form-label">Nama Kategori</label>
                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            placeholder="Contoh: Bahan Kue"
                            value="{{ old('name') }}"
                            maxlength="100"
                            required
                        >
                    </div>

                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel kategori --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h5 class="fw-semibold mb-3">Daftar Kategori Bawaan</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="60">No.</th>
                            <th>Jenis Usaha</th>
                            <th>Nama Kategori</th>
                            <th width="280">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <span class="badge bg-light text-dark">
                                        {{ $category->business_type }}
                                    </span>
                                </td>
                                <td>{{ $category->name }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editCategory{{ $category->id }}"
                                        >
                                            <i class="bi bi-pencil"></i> Edit
                                        </button>

                                        <form
                                            action="{{ route('admin.kategori-stok.destroy', $category->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus kategori ini? Data stok lama tidak akan ikut terhapus.')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            {{-- Modal edit --}}
                            <div class="modal fade" id="editCategory{{ $category->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form
                                            action="{{ route('admin.kategori-stok.update', $category->id) }}"
                                            method="POST"
                                        >
                                            @csrf
                                            @method('PUT')

                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Kategori</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Jenis Usaha</label>
                                                    <select name="business_type" class="form-select" required>
                                                        @foreach($businessTypes as $type)
                                                            <option
                                                                value="{{ $type }}"
                                                                @selected($category->business_type === $type)
                                                            >
                                                                {{ $type }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div>
                                                    <label class="form-label">Nama Kategori</label>
                                                    <input
                                                        type="text"
                                                        name="name"
                                                        class="form-control"
                                                        value="{{ $category->name }}"
                                                        maxlength="100"
                                                        required
                                                    >
                                                </div>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                                    Batal
                                                </button>
                                                <button type="submit" class="btn btn-primary">
                                                    Simpan Perubahan
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    Belum ada kategori bawaan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection