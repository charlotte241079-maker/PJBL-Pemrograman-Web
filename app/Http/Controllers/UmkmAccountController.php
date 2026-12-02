<?php
namespace App\Http\Controllers;

use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UmkmAccountController extends Controller
{
    public function create()
    {
        return view('umkm.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'business_name' => ['required', 'string', 'max:255'],
            'business_type' => ['required', 'string', 'max:100'],
            'phone'         => ['required', 'digits_between:10,15'],
            'address'       => ['required', 'string'],
        ]);

        $user = Auth::user();

        DB::transaction(function () use ($validated, $user) {
            $umkm = Umkm::create([
                'name'          => $validated['business_name'],
                'owner_name'    => $user->name,
                'business_type' => $validated['business_type'],
                'phone'         => $validated['phone'],
                'address'       => $validated['address'],
                'status'        => 'pending',
            ]);
            $user->umkms()->syncWithoutDetaching([$umkm->id]);
        });

        return redirect()->route('dashboard')
            ->with('success', 'Pengajuan usaha UMKM baru berhasil dikirim. Menunggu persetujuan Admin.');
    }

    public function switchUmkm(Umkm $umkm)
    {
        $user = Auth::user();
        $owned = $user->umkms()->where('umkms.id', $umkm->id)->exists() || $user->umkm_id === $umkm->id;
        abort_unless($owned, 403, 'Anda tidak memiliki akses ke usaha UMKM ini.');

        if ($umkm->status !== 'approved') {
            return back()->with('error', "Usaha UMKM tersebut masih berstatus {$umkm->status} dan belum disetujui Admin.");
        }

        $user->update(['umkm_id' => $umkm->id]);

        return redirect()->route('dashboard')
            ->with('success', "Berhasil beralih ke akun usaha: {$umkm->name}");
    }
}
