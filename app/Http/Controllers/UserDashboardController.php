<?php

namespace App\Http\Controllers;

use App\Models\PengajuanCuti;
use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    public function index()
    {
        // Tampilkan semua pengajuan cuti untuk saat ini
        // Nanti bisa ditambah filter berdasarkan user jika diperlukan
        $pengajuanCuti = PengajuanCuti::with(['pegawai', 'jenisCuti', 'manajer'])
            ->orderBy('ID_PENGAJUAN', 'desc')
            ->get();

        return view('user.dashboard', compact('pengajuanCuti'));
    }

    public function create()
    {
        $pegawais = \App\Models\Pegawai::all();
        $jenisCutis = \App\Models\JenisCuti::all();
        $manajers = \App\Models\Manajer::all();

        return view('user.create', compact('pegawais', 'jenisCutis', 'manajers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ID_PEGAWAI' => 'required',
            'ID_JENIS_CUTI' => 'required',
            'ID_MANAJER' => 'required',
            'TANGGAL_MULAI' => 'required|date',
            'TANGGAL_SELESAI' => 'required|date|after:TANGGAL_MULAI',
        ]);

        $lastId = PengajuanCuti::max('ID_PENGAJUAN') ?? 0;

        PengajuanCuti::create([
            'ID_PENGAJUAN' => $lastId + 1,
            'ID_PEGAWAI' => $validated['ID_PEGAWAI'],
            'ID_JENIS_CUTI' => $validated['ID_JENIS_CUTI'],
            'ID_MANAJER' => $validated['ID_MANAJER'],
            'TANGGAL_PENGAJUAN' => now(),
            'TANGGAL_MULAI' => $validated['TANGGAL_MULAI'],
            'TANGGAL_SELESAI' => $validated['TANGGAL_SELESAI'],
            'STATUS' => 'Pending',
        ]);

        return redirect()->route('user.dashboard')->with('success', 'Pengajuan cuti berhasil dibuat!');
    }
}
