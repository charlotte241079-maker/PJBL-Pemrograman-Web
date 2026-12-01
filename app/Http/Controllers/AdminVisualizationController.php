<?php

namespace App\Http\Controllers;

use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminVisualizationController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(
            auth()->user() && auth()->user()->isAdmin(),
            403,
            'Anda tidak memiliki akses ke halaman Admin.'
        );

        $currentYear = now()->year;

        $firstYear = Umkm::min(DB::raw('YEAR(created_at)'));
        $firstYear = $firstYear ? (int) $firstYear : $currentYear;

        $years = range($firstYear, $currentYear);
        rsort($years);

        $selectedYear = (int) $request->input('year', $currentYear);

        if (!in_array($selectedYear, $years)) {
            $selectedYear = $currentYear;
        }

        // RINGKASAN UMKM
        $totalUmkm = Umkm::count();

        $totalApproved = Umkm::where('status', 'approved')->count();

        $totalPending = Umkm::where('status', 'pending')->count();

        $totalRejected = Umkm::where('status', 'rejected')->count();

        // DISTRIBUSI JENIS USAHA
        $businessTypes = Umkm::select(
                'business_type',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('business_type')
            ->orderByDesc('total')
            ->get();

        $businessLabels = $businessTypes->map(function ($item) {
            return $item->business_type ?: 'Belum diisi';
        })->values();

        $businessData = $businessTypes->pluck('total')->values();

        // PERTUMBUHAN UMKM PER BULAN
        $monthlyCounts = Umkm::selectRaw(
                'MONTH(created_at) as month, COUNT(*) as total'
            )
            ->whereYear('created_at', $selectedYear)
            ->groupByRaw('MONTH(created_at)')
            ->pluck('total', 'month');

        $monthNames = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $growthLabels = array_values($monthNames);

        $growthData = [];

        foreach (range(1, 12) as $month) {
            $growthData[] = (int) ($monthlyCounts[$month] ?? 0);
        }

        return view('admin.visualisasi.index', compact(
            'totalUmkm',
            'totalApproved',
            'totalPending',
            'totalRejected',
            'businessLabels',
            'businessData',
            'growthLabels',
            'growthData',
            'years',
            'selectedYear'
        ));
    }
}
