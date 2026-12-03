<?php

namespace App\Imports;

use App\Models\Expense;
use App\Models\Ingredient;
use App\Models\Purchase;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class LaporanImport implements ToCollection, WithHeadingRow
{
    public $imported = 0;
    public $skipped = 0;
    private $umkmId;

    public function __construct($umkmId)
    {
        $this->umkmId = (int) $umkmId;
    }

    public function collection(Collection $collection): void
    {
        DB::transaction(function () use ($collection) {
            foreach ($collection as $row) {
                $judul = trim((string) ($row['judul'] ?? ''));
                $kategori = trim((string) ($row['kategori'] ?? ''));
                $nominalRaw = $row['nominal'] ?? null;
                $tanggalRaw = $row['tanggal'] ?? null;
                $keterangan = trim((string) ($row['keterangan'] ?? ''));

                if ($judul === '' || $nominalRaw === null || $tanggalRaw === null) {
                    $this->skipped++;
                    continue;
                }

                $nominal = (float) preg_replace('/[^\d.-]/', '', (string) $nominalRaw);
                if ($nominal <= 0) {
                    $this->skipped++;
                    continue;
                }

                try {
                    $tanggal = Carbon::parse($tanggalRaw)->format('Y-m-d');
                } catch (\Throwable $e) {
                    $this->skipped++;
                    continue;
                }

                $jenisInput = strtolower(trim((string) ($row['jenis'] ?? '')));
                $kategoriLower = strtolower($kategori);
                $judulLower = strtolower($judul);

                $isPembelian = in_array($jenisInput, ['pembelian', 'purchase'])
                    || in_array($kategoriLower, ['pembelian', 'bahan baku', 'restock']);

                if ($isPembelian) {
                    $jenis = 'Pengeluaran';
                } elseif (in_array($jenisInput, ['pemasukan', 'income', 'masuk'])) {
                    $jenis = 'Pemasukan';
                } elseif (in_array($jenisInput, ['pengeluaran', 'expense', 'keluar'])) {
                    $jenis = 'Pengeluaran';
                } elseif (
                    in_array($kategoriLower, ['pemasukan', 'penjualan', 'pesanan', 'reseller'])
                    || strpos($judulLower, 'penjualan') === 0
                    || strpos($judulLower, 'pemasukan') === 0
                ) {
                    $jenis = 'Pemasukan';
                } else {
                    $jenis = 'Pengeluaran';
                }

                if ($isPembelian) {
                    $qtyRaw = $row['jumlah'] ?? $row['quantity'] ?? 1;
                    $qty = max(0.01, (float) preg_replace('/[^\d.-]/', '', (string) $qtyRaw));
                    $unitPrice = $nominal / $qty;

                    $namaBahan = trim((string) ($row['bahan'] ?? $row['ingredient'] ?? ''));
                    if ($namaBahan === '') {
                        $namaBahan = preg_replace('/^pembelian\s+/i', '', $judul) ?: $judul;
                    }

                    $namaSupplier = trim((string) ($row['supplier'] ?? 'Supplier Import'));
                    $phoneSupplier = trim((string) ($row['telepon'] ?? $row['phone'] ?? '-'));
                    $alamatSupplier = trim((string) ($row['alamat'] ?? $row['address'] ?? '-'));

                    $supplier = Supplier::firstOrCreate(
                        ['umkm_id' => $this->umkmId, 'name' => $namaSupplier],
                        [
                            'phone' => $phoneSupplier !== '' ? $phoneSupplier : '-',
                            'address' => $alamatSupplier !== '' ? $alamatSupplier : '-',
                        ]
                    );

                    $satuan = trim((string) ($row['satuan'] ?? $row['unit'] ?? 'unit')) ?: 'unit';
                    $kategoriBahan = trim((string) ($row['kategori_bahan'] ?? ($kategori ?: 'Bahan Baku')));
                    $minStockRaw = $row['min_stock'] ?? $row['minimum_stock'] ?? 5;
                    $minStock = max(0, (float) preg_replace('/[^\d.-]/', '', (string) $minStockRaw));

                    $ingredient = Ingredient::firstOrCreate(
                        ['umkm_id' => $this->umkmId, 'name' => $namaBahan],
                        [
                            'category' => $kategoriBahan,
                            'stock' => 0,
                            'unit' => $satuan,
                            'min_stock' => $minStock,
                            'last_price' => $unitPrice,
                        ]
                    );

                    $existsPurchase = Purchase::where('umkm_id', $this->umkmId)
                        ->where('supplier_id', $supplier->id)
                        ->where('ingredient_id', $ingredient->id)
                        ->where('total_price', $nominal)
                        ->whereDate('purchase_date', $tanggal)
                        ->exists();

                    if ($existsPurchase) {
                        $this->skipped++;
                        continue;
                    }

                    $purchase = Purchase::create([
                        'umkm_id' => $this->umkmId,
                        'supplier_id' => $supplier->id,
                        'ingredient_id' => $ingredient->id,
                        'quantity' => $qty,
                        'unit_price' => $unitPrice,
                        'total_price' => $nominal,
                        'purchase_date' => $tanggal,
                        'notes' => $keterangan !== '' ? $keterangan : 'Import laporan keuangan',
                    ]);

                    $ingredient->increment('stock', $qty);
                    $ingredient->update(['last_price' => $unitPrice]);

                    Expense::create([
                        'umkm_id' => $this->umkmId,
                        'purchase_id' => $purchase->id,
                        'title' => 'Pembelian ' . $ingredient->name . " ({$qty} {$ingredient->unit})",
                        'category' => $kategori ?: 'Bahan Baku',
                        'type' => 'Pengeluaran',
                        'amount' => $nominal,
                        'expense_date' => $tanggal,
                        'description' => $keterangan !== '' ? $keterangan : 'Restock bahan dari supplier',
                    ]);

                    $this->imported++;
                    continue;
                }

                $exists = Expense::where('umkm_id', $this->umkmId)
                    ->whereNull('purchase_id')
                    ->where('title', $judul)
                    ->where('category', $kategori ?: $jenis)
                    ->where('amount', $nominal)
                    ->whereDate('expense_date', $tanggal)
                    ->exists();

                if ($exists) {
                    $this->skipped++;
                    continue;
                }

                Expense::create([
                    'umkm_id' => $this->umkmId,
                    'purchase_id' => null,
                    'title' => $judul,
                    'category' => $kategori ?: $jenis,
                    'type' => $jenis,
                    'amount' => $nominal,
                    'expense_date' => $tanggal,
                    'description' => $keterangan !== '' ? $keterangan : null,
                ]);

                $this->imported++;
            }
        });
    }
}