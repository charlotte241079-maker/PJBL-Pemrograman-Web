<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Models\IngredientCategory;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class IngredientController extends Controller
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

    private function findIngredientForUser($user, $ingredientId): Ingredient
    {
        if ($user->isAdmin()) {
            return Ingredient::findOrFail($ingredientId);
        }

        $this->ensureApprovedUmkm($user);

        return Ingredient::where('umkm_id', $user->umkm_id)
            ->findOrFail($ingredientId);
    }

    /**
     * Mengambil kategori bawaan dan kategori tambahan milik UMKM.
     */
    private function getAllowedCategories($user): array
    {
        $businessType = $user->umkm?->business_type;

        $defaultCategories = IngredientCategory::query()
            ->whereNull('umkm_id')
            ->where('business_type', $businessType)
            ->pluck('name')
            ->all();

        $customCategories = IngredientCategory::query()
            ->where('umkm_id', $user->umkm_id)
            ->pluck('name')
            ->all();

        return array_values(array_unique(array_merge(
            $defaultCategories,
            $customCategories
        )));
    }

    public function index(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda harus login.',
            ], 401);
        }

        if ($user->isAdmin()) {
            $ingredients = Ingredient::with('umkm')
                ->orderBy('name')
                ->get();
        } elseif ($user->isUmkm()) {
            $this->ensureApprovedUmkm($user);

            $ingredients = Ingredient::where('umkm_id', $user->umkm_id)
                ->orderBy('name')
                ->get();
        } else {
            abort(403, 'Akses ditolak.');
        }

        return response()->json([
            'status' => 'success',
            'data' => $ingredients,
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        if (!$user || !$user->isUmkm()) {
            abort(403, 'Akses ditolak.');
        }

        $this->ensureApprovedUmkm($user);

        $allowedCategories = $this->getAllowedCategories($user);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => [
                'nullable',
                'string',
                'max:100',
                Rule::in($allowedCategories),
            ],
            'stock' => ['nullable', 'numeric', 'min:0', 'max:10000'],
            'unit' => ['required', 'string', 'max:50'],
            'min_stock' => ['nullable', 'numeric', 'min:0', 'max:10000'],
            'last_price' => ['required', 'numeric', 'gt:0'],
        ], [
            'category.in' => 'Kategori tidak tersedia untuk jenis usaha Anda.',
        ]);

        $ingredient = $user->umkm->ingredients()->create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Bahan baku berhasil ditambahkan.',
            'data' => $ingredient,
        ], 201);
    }

    public function show(Request $request, Ingredient $ingredient)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda harus login.',
            ], 401);
        }

        $ingredient = $this->findIngredientForUser($user, $ingredient->id);

        return response()->json([
            'status' => 'success',
            'data' => $ingredient,
        ]);
    }

    public function update(Request $request, Ingredient $ingredient)
    {
        $user = $request->user();

        if (!$user || !$user->isUmkm()) {
            abort(403, 'Akses ditolak.');
        }

        $this->ensureApprovedUmkm($user);

        $ingredient = $this->findIngredientForUser($user, $ingredient->id);

        $allowedCategories = $this->getAllowedCategories($user);

        // Kategori lama boleh tetap dipertahankan saat bahan diedit.
        if ($ingredient->category) {
            $allowedCategories[] = $ingredient->category;
        }

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'category' => [
                'nullable',
                'string',
                'max:100',
                Rule::in(array_values(array_unique($allowedCategories))),
            ],
            'stock' => ['nullable', 'numeric', 'min:0', 'max:10000'],
            'unit' => ['sometimes', 'required', 'string', 'max:50'],
            'min_stock' => ['nullable', 'numeric', 'min:0', 'max:10000'],
            'last_price' => ['required', 'numeric', 'gt:0'],
        ], [
            'category.in' => 'Kategori tidak tersedia untuk jenis usaha Anda.',
        ]);

        $ingredient->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Data bahan berhasil diperbarui.',
            'data' => $ingredient->fresh(),
        ]);
    }

    public function destroy(Request $request, Ingredient $ingredient)
    {
        $user = $request->user();

        if (!$user || !$user->isUmkm()) {
            abort(403, 'Akses ditolak.');
        }

        $this->ensureApprovedUmkm($user);

        $ingredient = $this->findIngredientForUser($user, $ingredient->id);

        $hasPurchases = Purchase::where('ingredient_id', $ingredient->id)
            ->where('umkm_id', $user->umkm_id)
            ->exists();

        if ($hasPurchases) {
            return response()->json([
                'status' => 'error',
                'message' => 'Bahan tidak dapat dihapus karena sudah digunakan dalam transaksi pembelian.',
            ], 409);
        }

        $ingredient->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Bahan berhasil dihapus.',
        ]);
    }

    public function dashboard(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda harus login.',
            ], 401);
        }

        if ($user->isAdmin()) {
            $ingredients = Ingredient::all();
        } elseif ($user->isUmkm()) {
            $this->ensureApprovedUmkm($user);

            $ingredients = Ingredient::where('umkm_id', $user->umkm_id)
                ->get();
        } else {
            abort(403, 'Akses ditolak.');
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'total_jenis_bahan' => $ingredients->count(),
                'total_stok' => $ingredients->sum('stock'),
                'stok_menipis' => $ingredients->filter(function ($item) {
                    return $item->stock <= $item->min_stock;
                })->count(),
                'total_nilai_persediaan' => $ingredients->sum(function ($item) {
                    return $item->stock * $item->last_price;
                }),
            ],
        ]);
    }
}