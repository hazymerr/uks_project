<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();

        $totalSiswa = Siswa::count();
        $totalObat = Obat::count();
        $totalStokObat = (int) Obat::sum('jumlah_stok');
        $totalKunjungan = Kunjungan::count();
        $kunjunganHariIni = Kunjungan::whereDate('tanggal_kunjungan', $today)->count();
        $kunjunganBulanIni = Kunjungan::whereMonth('tanggal_kunjungan', $today->month)
            ->whereYear('tanggal_kunjungan', $today->year)
            ->count();

        $kunjunganTerbaru = Kunjungan::with(['siswa', 'obat'])
            ->orderByDesc('tanggal_kunjungan')
            ->orderByDesc('id')
            ->take(6)
            ->get();

        $obatStokMenipis = Obat::where('jumlah_stok', '<=', 5)
            ->orderBy('jumlah_stok')
            ->orderBy('nama_obat')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalSiswa',
            'totalObat',
            'totalStokObat',
            'totalKunjungan',
            'kunjunganHariIni',
            'kunjunganBulanIni',
            'kunjunganTerbaru',
            'obatStokMenipis',
        ));
    }
}
