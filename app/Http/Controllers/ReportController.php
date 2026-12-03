<?php

namespace App\Http\Controllers;

use App\Exports\LaporanExport;
use App\Imports\LaporanImport;
use App\Models\Expense;
use App\Models\Purchase;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $umkmId = Auth::user()->umkm_id;

        $expenses = Expense::where('umkm_id', $umkmId)
            ->whereNull('purchase_id')
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where(function ($sub) use ($request) {
                    $sub->where('title', 'like', '%' . $request->search . '%')
                        ->orWhere('description', 'like', '%' . $request->search . '%');
                });
            })
            ->when($request->filled('category'), fn($q) => $q->where('category', $request->category))
            ->when($request->filled('start_date'), fn($q) => $q->whereDate('expense_date', '>=', $request->start_date))
            ->when($request->filled('end_date'), fn($q) => $q->whereDate('expense_date', '<=', $request->end_date))
            ->get()
            ->map(function ($item) {
                $item->jenis = $item->type ?? 'Pengeluaran';
                $item->tanggal = $item->expense_date;
                $item->judul = $item->title;
                $item->kategori = $item->category;
                $item->nominal = $item->amount;
                $item->keterangan = $item->description;
                return $item;
            });

        $purchases = Purchase::with(['ingredient', 'supplier'])
            ->where('umkm_id', $umkmId)
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->search;
                $q->where(function ($sub) use ($search) {
                    $sub->whereHas('ingredient', fn($iq) => $iq->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('supplier', fn($sq) => $sq->where('name', 'like', "%{$search}%"))
                        ->orWhere('notes', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('category'), function ($q) use ($request) {
                if (!in_array($request->category, ['Pembelian', 'Bahan Baku'])) {
                    $q->whereRaw('1 = 0');
                }
            })
            ->when($request->filled('start_date'), fn($q) => $q->whereDate('purchase_date', '>=', $request->start_date))
            ->when($request->filled('end_date'), fn($q) => $q->whereDate('purchase_date', '<=', $request->end_date))
            ->get()
            ->map(function ($item) {
                $namaBahan = $item->ingredient->name ?? 'Bahan Baku';
                $unit = $item->ingredient->unit ?? 'unit';
                $supplier = $item->supplier->name ?? '-';
                $item->jenis = 'Pengeluaran';
                $item->tanggal = $item->purchase_date;
                $item->judul = "Pembelian {$namaBahan} ({$item->quantity} {$unit})";
                $item->kategori = 'Pembelian';
                $item->nominal = $item->total_price;
                $item->keterangan = ($item->notes ? $item->notes . ' - ' : '') . "Supplier: {$supplier}";
                return $item;
            });

        $sortDir = strtolower($request->get('sort_dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $merged = $expenses->concat($purchases);
        $merged = $sortDir === 'asc'
            ? $merged->sortBy('tanggal')->values()
            : $merged->sortByDesc('tanggal')->values();

        $perPage = 10;
        $currentPage = Paginator::resolveCurrentPage() ?: 1;
        $data = new LengthAwarePaginator(
            $merged->forPage($currentPage, $perPage),
            $merged->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('rekap-laporan.index', compact('data'));
    }

    public function importExportPage()
    {
        return redirect()->route('rekap-laporan.index');
    }

    public function exportExcel(Request $request)
    {
        $filters = $request->only(['search', 'category', 'start_date', 'end_date', 'sort_dir']);
        return Excel::download(new LaporanExport($filters), 'laporan-keuangan-umkm.xlsx');
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:5120',
        ]);

        $importer = new LaporanImport(Auth::user()->umkm_id);
        Excel::import($importer, $request->file('file'));

        return redirect()->route('rekap-laporan.index')->with(
            'success',
            "Import selesai: {$importer->imported} data baru ditambahkan, {$importer->skipped} baris duplikat/tidak valid dilewati."
        );
    }

    public function exportPdf(Request $request)
    {
        $umkmId = Auth::user()->umkm_id;

        $expenses = Expense::where('umkm_id', $umkmId)
            ->whereNull('purchase_id')
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where(function ($sub) use ($request) {
                    $sub->where('title', 'like', '%' . $request->search . '%')
                        ->orWhere('description', 'like', '%' . $request->search . '%');
                });
            })
            ->when($request->filled('category'), fn($q) => $q->where('category', $request->category))
            ->when($request->filled('start_date'), fn($q) => $q->whereDate('expense_date', '>=', $request->start_date))
            ->when($request->filled('end_date'), fn($q) => $q->whereDate('expense_date', '<=', $request->end_date))
            ->get()
            ->map(function ($item) {
                $item->jenis = $item->type ?? 'Pengeluaran';
                $item->tanggal = $item->expense_date;
                $item->judul = $item->title;
                $item->kategori = $item->category;
                $item->nominal = $item->amount;
                $item->keterangan = $item->description;
                return $item;
            });

        $purchases = Purchase::with(['ingredient', 'supplier'])
            ->where('umkm_id', $umkmId)
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->search;
                $q->where(function ($sub) use ($search) {
                    $sub->whereHas('ingredient', fn($iq) => $iq->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('supplier', fn($sq) => $sq->where('name', 'like', "%{$search}%"))
                        ->orWhere('notes', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('category'), function ($q) use ($request) {
                if (!in_array($request->category, ['Pembelian', 'Bahan Baku'])) {
                    $q->whereRaw('1 = 0');
                }
            })
            ->when($request->filled('start_date'), fn($q) => $q->whereDate('purchase_date', '>=', $request->start_date))
            ->when($request->filled('end_date'), fn($q) => $q->whereDate('purchase_date', '<=', $request->end_date))
            ->get()
            ->map(function ($item) {
                $namaBahan = $item->ingredient->name ?? 'Bahan Baku';
                $unit = $item->ingredient->unit ?? 'unit';
                $supplier = $item->supplier->name ?? '-';
                $item->jenis = 'Pengeluaran';
                $item->tanggal = $item->purchase_date;
                $item->judul = "Pembelian {$namaBahan} ({$item->quantity} {$unit})";
                $item->kategori = 'Pembelian';
                $item->nominal = $item->total_price;
                $item->keterangan = ($item->notes ? $item->notes . ' - ' : '') . "Supplier: {$supplier}";
                return $item;
            });

        $sortDir = strtolower($request->get('sort_dir', 'desc')) === 'asc' ? 'asc' : 'desc';
        $data = $expenses->concat($purchases);
        $data = $sortDir === 'asc'
            ? $data->sortBy('tanggal')->values()
            : $data->sortByDesc('tanggal')->values();

        return Pdf::loadView('reports.pdf', compact('data'))->download('laporan-keuangan-umkm.pdf');
    }
}