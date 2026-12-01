<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\IngredientCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class IngredientCategoryController extends Controller
{
    private function ensureApprovedUmkm($user): void
    {
        if (!$user || !$user->isUmkm()) {
            abort(403, 'Akses ditolak.');
        }

        if ($user->umkm?->status !== 'approved') {
            abort(403, 'Akun UMKM belum disetujui.');
        }
    }

    // Daftar kategori bawaan sesuai jenis usaha + kategori milik UMKM.
    public function index(Request $request)
    {
        $user = $request->user();

        if (!$user || !$user->isUmkm()) {
            abort(403, 'Akses ditolak.');
        }

        $this->ensureApprovedUmkm($user);

        $defaultCategories = IngredientCategory::query()
            ->whereNull('umkm_id')
            ->where('business_type', $user->umkm->business_type)
            ->orderBy('name')
            ->get(['id', 'name', 'business_type']);

        $customCategories = IngredientCategory::query()
            ->where('umkm_id', $user->umkm_id)
            ->orderBy('name')
            ->get(['id', 'name', 'business_type']);

        return response()->json([
            'status' => 'success',
            'data' => [
                'default' => $defaultCategories,
                'custom' => $customCategories,
                'categories' => $defaultCategories
                    ->concat($customCategories)
                    ->values(),
            ],
        ]);
    }

    // UMKM hanya boleh membuat kategori tambahan miliknya sendiri.
    public function store(Request $request)
    {
        $user = $request->user();

        if (!$user || !$user->isUmkm()) {
            abort(403, 'Akses ditolak.');
        }

        $this->ensureApprovedUmkm($user);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('ingredient_categories', 'name')
                    ->where('umkm_id', $user->umkm_id),
            ],
        ], [
            'name.unique' => 'Kategori tersebut sudah pernah ditambahkan.',
        ]);

        $category = IngredientCategory::create([
            'name' => trim($validated['name']),
            'business_type' => null,
            'umkm_id' => $user->umkm_id,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Kategori tambahan berhasil dibuat.',
            'data' => $category,
        ], 201);
    }
}