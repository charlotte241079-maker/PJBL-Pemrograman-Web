<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\Ingredient;
use App\Models\Expense;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    // Memastikan akun UMKM sudah disetujui.
    private function ensureApprovedUmkm($user): void
    {
        abort_unless(
            $user && $user->isUmkm(),
            403,
            'Akses ditolak.'
        );

        abort_unless(
            $user->umkm && $user->umkm->status === 'approved',
            403,
            'Akun UMKM belum disetujui.'
        );
    }

    // Menampilkan daftar pembelian.

    public function index(Request $request)
    {
        $user = auth()->user();

        $suppliers = $user->isAdmin()
            ? \App\Models\Supplier::query()->distinct()->orderBy('name')->get(['id', 'name'])
            : $user->umkm->suppliers()->orderBy('name')->get();

        $ingredients = $user->isUmkm()
            ? $user->umkm->ingredients()->orderBy('name')->get()
            : collect();

        $lowStockIngredients = $user->isUmkm()
                ? $user->umkm->ingredients()
                ->where('stock', '<=', 5)
                ->orderBy('stock')
                ->get()
            : collect();

        $purchasesQuery = \App\Models\Purchase::with([
            'umkm',
            'supplier',
            'ingredient',
        ]);

        if ($user->isUmkm()) {
            $purchasesQuery->where('umkm_id', $user->umkm_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $purchasesQuery->where(function ($query) use ($search) {
            $query->where('notes', 'like', "%{$search}%")
                ->orWhereHas('ingredient', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('supplier', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('umkm', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
        });
    }

    if ($request->filled('supplier_id')) {
        $purchasesQuery->where('supplier_id', $request->supplier_id);
    }

    $purchases = $purchasesQuery
        ->latest('purchase_date')
        ->latest('id')
        ->get();

    return view('pembelian.index', compact(
        'purchases',
        'suppliers',
        'ingredients',
        'lowStockIngredients'
    ));
    }


    // Menambahkan transaksi pembelian.
    public function store(Request $request)
    {
        $user = $request->user();

        // Admin hanya boleh memantau, bukan menambah transaksi.
        $this->ensureApprovedUmkm($user);

        $validated = $request->validate([
            'purchase_date' => 'required|date',
            'supplier_id' => 'required|integer|exists:suppliers,id',

            'ingredient_ids' => 'required|array|min:1',
            'ingredient_ids.*' => 'required|integer|exists:ingredients,id',

            'quantities' => 'required|array',
            'quantities.*' => 'required|numeric|min:0.01',

            'unit_prices' => 'required|array',
            'unit_prices.*' => 'required|numeric|min:0',

            'notes' => 'nullable|string|max:500',
        ]);

        // Pastikan supplier milik UMKM yang sedang login.
        $supplier = Supplier::where('umkm_id', $user->umkm_id)
            ->findOrFail($validated['supplier_id']);

        // Pastikan setiap bahan baku milik UMKM yang sama.
        foreach ($validated['ingredient_ids'] as $ingredientId) {
            Ingredient::where('umkm_id', $user->umkm_id)
                ->findOrFail($ingredientId);
        }

        // Pastikan jumlah dan harga tersedia untuk setiap bahan.
        if (
            count($validated['ingredient_ids']) !== count($validated['quantities']) ||
            count($validated['ingredient_ids']) !== count($validated['unit_prices'])
        ) {
            return back()
                ->withErrors(['ingredient_ids' => 'Data bahan, jumlah, dan harga tidak sesuai.'])
                ->withInput();
        }

        DB::transaction(function () use ($validated, $user, $supplier) {
            foreach ($validated['ingredient_ids'] as $index => $ingredientId) {

                $qty = (float) $validated['quantities'][$index];
                $unitPrice = (float) $validated['unit_prices'][$index];
                $totalPrice = $qty * $unitPrice;

                // Ambil bahan yang benar-benar milik UMKM.
                $ingredient = Ingredient::where(
                    'umkm_id',
                    $user->umkm_id
                )->findOrFail($ingredientId);

                // Simpan transaksi dengan umkm_id dari akun login.
                $purchase = $user->umkm->purchases()->create([
                    'supplier_id' => $supplier->id,
                    'ingredient_id' => $ingredient->id,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'total_price' => $totalPrice,
                    'purchase_date' => $validated['purchase_date'],
                    'notes' => $validated['notes'] ?? null,
                ]);

                // Perbarui stok dan harga terakhir.
                $ingredient->increment('stock', $qty);
                $ingredient->update([
                    'last_price' => $unitPrice,
                ]);

                // Catat pengeluaran otomatis untuk UMKM yang sama.
                $user->umkm->expenses()->create([
                    'purchase_id' => $purchase->id,
                    'title' => 'Pembelian ' . $ingredient->name
                        . " ({$qty} " . $ingredient->unit . ')',
                    'category' => 'Bahan Baku',
                    'amount' => $totalPrice,
                    'expense_date' => $validated['purchase_date'],
                    'description' => $validated['notes']
                        ?? 'Restock bahan dari supplier',
                ]);
            }
        });

        return redirect()
            ->route('pembelian.index')
            ->with(
                'success',
                'Transaksi berhasil disimpan, stok bahan bertambah, dan laporan keuangan otomatis diperbarui!'
            );
    }
}
