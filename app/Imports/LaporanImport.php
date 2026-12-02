<?php
namespace App\Imports;

use App\Models\Expense;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class LaporanImport implements ToModel, WithHeadingRow
{
    private int $umkmId;
    public int $imported = 0;
    public int $skipped = 0;

    public function __construct(?int $umkmId = null)
    {
        $this->umkmId = $umkmId ?? (int) Auth::user()?->umkm_id;
    }

    public function model(array $row): Model|array|null
    {
        $title = trim((string) ($row['judul'] ?? $row['title'] ?? ''));
        if ($title === '') return null;

        $category    = trim((string) ($row['kategori'] ?? $row['category'] ?? 'Operasional'));
        $amount      = (float) ($row['nominal'] ?? $row['amount'] ?? 0);
        $expenseDate = $row['tanggal'] ?? $row['expense_date'] ?? now()->format('Y-m-d');
        $description = $row['keterangan'] ?? $row['description'] ?? null;

        if ($amount <= 0) {
            $this->skipped++;
            return null;
        }

        $exists = Expense::where('umkm_id', $this->umkmId)
            ->where('title', $title)
            ->where('amount', $amount)
            ->whereDate('expense_date', $expenseDate)
            ->exists();

        if ($exists) {
            $this->skipped++;
            return null;
        }

        $this->imported++;

        return new Expense([
            'umkm_id'      => $this->umkmId,
            'title'        => $title,
            'category'     => $category,
            'amount'       => $amount,
            'expense_date' => $expenseDate,
            'description'  => $description,
        ]);
    }
}
