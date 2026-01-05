<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use App\Models\JenisCuti;
use App\Models\PengajuanCuti;
use Illuminate\View\View;

class GuestController extends Controller
{
    public function index(): View
    {
        $departemen = Departemen::query()->limit(20)->get();
        $jenisCuti = JenisCuti::query()->limit(20)->get();
        $pengajuan = PengajuanCuti::query()
            ->with(['pegawai', 'jenisCuti', 'manajer'])
            ->limit(20)
            ->get();

        return view('guest.index', [
            'departemen' => $departemen,
            'jenisCuti' => $jenisCuti,
            'pengajuan' => $pengajuan,
        ]);
    }
}
