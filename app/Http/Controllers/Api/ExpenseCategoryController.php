<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExpenseCategoryController extends Controller
{
    /**
     * Menampilkan kategori bawaan dan kategori milik UMKM.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if (!$user || !$user->isUmkm()) {
            abort(403, 'Akses hanya untuk akun UMKM.');
        }

        if (!$user->umkm || $user->umkm->status !== 'approved') {
            abort(403, 'Akun UMKM belum disetujui.');
        }

        $defaultCategories = ExpenseCategory::whereNull('umkm_id')
            ->orderBy('name')
            ->get(['id', 'name']);

        $customCategories = ExpenseCategory::where('umkm_id', $user->umkm_id)
            ->orderBy('name')
            ->get(['id', 'name']);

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

    /**
     * Menambahkan kategori custom milik UMKM.
     */
    public function store(Request $request)
    {
        $user = $request->user();

        if (!$user || !$user->isUmkm()) {
            abort(403, 'Akses hanya untuk akun UMKM.');
        }

        if (!$user->umkm || $user->umkm->status !== 'approved') {
            abort(403, 'Akun UMKM belum disetujui.');
        }

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('expense_categories', 'name')
                    ->where('umkm_id', $user->umkm_id),
                Rule::notIn(
                    ExpenseCategory::whereNull('umkm_id')
                        ->pluck('name')
                        ->all()
                ),
            ],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.max' => 'Nama kategori maksimal 100 karakter.',
            'name.unique' => 'Kategori tersebut sudah kamu miliki.',
            'name.not_in' => 'Nama kategori sudah tersedia sebagai kategori bawaan.',
        ]);

        $category = ExpenseCategory::create([
            'umkm_id' => $user->umkm_id,
            'name' => trim($validated['name']),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Kategori berhasil ditambahkan.',
            'data' => $category,
        ], 201);
    }

    /**
     * Menghapus kategori custom milik UMKM.
     */
    public function destroy(Request $request, int $id)
    {
        $user = $request->user();

        if (!$user || !$user->isUmkm()) {
            abort(403, 'Akses hanya untuk akun UMKM.');
        }

        if (!$user->umkm || $user->umkm->status !== 'approved') {
            abort(403, 'Akun UMKM belum disetujui.');
        }

        $category = ExpenseCategory::where('umkm_id', $user->umkm_id)
            ->findOrFail($id);

        $isUsed = \App\Models\Expense::where('umkm_id', $user->umkm_id)
            ->where('category', $category->name)
            ->exists();

        if ($isUsed) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kategori tidak dapat dihapus karena sudah digunakan dalam transaksi.',
            ], 422);
        }

        $category->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Kategori berhasil dihapus.',
        ]);
    }
}
