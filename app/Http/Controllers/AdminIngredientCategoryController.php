<?php

namespace App\Http\Controllers;

use App\Models\IngredientCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminIngredientCategoryController extends Controller
{
    private array $businessTypes = ['Kuliner', 'Fashion', 'Jasa'];

    public function index()
    {
        $categories = IngredientCategory::whereNull('umkm_id')
            ->orderBy('business_type')
            ->orderBy('name')
            ->get();

        return view('admin.kategori-stok.index', [
            'categories' => $categories,
            'businessTypes' => $this->businessTypes,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'business_type' => [
                'required',
                Rule::in($this->businessTypes),
            ],
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('ingredient_categories', 'name')
                    ->where('business_type', $request->business_type)
                    ->whereNull('umkm_id'),
            ],
        ], [
            'name.unique' => 'Kategori tersebut sudah tersedia untuk jenis usaha ini.',
        ]);

        IngredientCategory::create([
            'name' => $validated['name'],
            'business_type' => $validated['business_type'],
            'umkm_id' => null,
        ]);

        return redirect()->route('admin.kategori-stok.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, IngredientCategory $category)
    {
        abort_if($category->umkm_id !== null, 403);

        $validated = $request->validate([
            'business_type' => [
                'required',
                Rule::in($this->businessTypes),
            ],
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('ingredient_categories', 'name')
                    ->where('business_type', $request->business_type)
                    ->whereNull('umkm_id')
                    ->ignore($category->id),
            ],
        ], [
            'name.unique' => 'Kategori tersebut sudah tersedia untuk jenis usaha ini.',
        ]);

        $category->update($validated);

        return redirect()->route('admin.kategori-stok.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(IngredientCategory $category)
    {
        abort_if($category->umkm_id !== null, 403);

        $category->delete();

        return redirect()->route('admin.kategori-stok.index')
            ->with('success', 'Kategori berhasil dihapus. Data stok lama tidak ikut terhapus.');
    }
}