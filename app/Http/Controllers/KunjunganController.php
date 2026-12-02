<?php

namespace App\Http\Controllers;

use App\Exports\KunjunganExport;
use App\Http\Requests\KunjunganRequest;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class KunjunganController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'obat_id']);

        $kunjungans = Kunjungan::query()
            ->with(['siswa', 'obat'])
            ->filter($filters)
            ->orderByDesc('tanggal_kunjungan')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $daftarObat = Obat::query()->orderBy('nama_obat')->get(['id', 'nama_obat']);

        return view('kunjungans.index', compact('kunjungans', 'filters', 'daftarObat'));
    }

    public function create(): View
    {
        $siswas = Siswa::query()->orderBy('nama')->get();
        $obats = Obat::query()->orderBy('nama_obat')->get();

        return view('kunjungans.create', compact('siswas', 'obats'));
    }

    public function store(KunjunganRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $jumlahObat = (int) $data['jumlah_obat'];

        DB::transaction(function () use ($data, $jumlahObat) {
            $obat = Obat::query()->lockForUpdate()->findOrFail($data['obat_id']);

            if ($obat->jumlah_stok < $jumlahObat) {
                throw ValidationException::withMessages([
                    'jumlah_obat' => "Stok obat \"{$obat->nama_obat}\" tidak mencukupi (tersedia: {$obat->jumlah_stok} {$obat->satuan}).",
                ]);
            }

            $obat->decrement('jumlah_stok', $jumlahObat);
            Kunjungan::create($data);
        });

        return redirect()
            ->route('kunjungans.index')
            ->with('success', 'Data kunjungan UKS berhasil dicatat dan stok obat telah diperbarui.');
    }

    public function show(Kunjungan $kunjungan): View
    {
        $kunjungan->load(['siswa', 'obat']);

        return view('kunjungans.show', compact('kunjungan'));
    }

    public function edit(Kunjungan $kunjungan): View
    {
        $siswas = Siswa::query()->orderBy('nama')->get();
        $obats = Obat::query()->orderBy('nama_obat')->get();

        return view('kunjungans.edit', compact('kunjungan', 'siswas', 'obats'));
    }

    public function update(KunjunganRequest $request, Kunjungan $kunjungan): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($kunjungan, $data) {
            $oldObatId = (int) $kunjungan->obat_id;
            $newObatId = (int) $data['obat_id'];
            $oldJumlah = (int) $kunjungan->jumlah_obat;
            $newJumlah = (int) $data['jumlah_obat'];

            if ($oldObatId === $newObatId) {
                $obat = Obat::query()->lockForUpdate()->findOrFail($newObatId);
                $selisih = $newJumlah - $oldJumlah;

                if ($selisih > 0) {
                    if ($obat->jumlah_stok < $selisih) {
                        throw ValidationException::withMessages([
                            'jumlah_obat' => "Stok obat \"{$obat->nama_obat}\" tidak mencukupi untuk penambahan {$selisih} {$obat->satuan} (tersedia: {$obat->jumlah_stok}).",
                        ]);
                    }
                    $obat->decrement('jumlah_stok', $selisih);
                } elseif ($selisih < 0) {
                    $obat->increment('jumlah_stok', abs($selisih));
                }
            } else {
                $oldObat = Obat::query()->lockForUpdate()->findOrFail($oldObatId);
                $newObat = Obat::query()->lockForUpdate()->findOrFail($newObatId);

                if ($newObat->jumlah_stok < $newJumlah) {
                    throw ValidationException::withMessages([
                        'jumlah_obat' => "Stok obat \"{$newObat->nama_obat}\" tidak mencukupi (tersedia: {$newObat->jumlah_stok} {$newObat->satuan}).",
                    ]);
                }

                $oldObat->increment('jumlah_stok', $oldJumlah);
                $newObat->decrement('jumlah_stok', $newJumlah);
            }

            $kunjungan->update($data);
        });

        return redirect()
            ->route('kunjungans.index')
            ->with('success', 'Data kunjungan UKS berhasil diperbarui.');
    }

    public function destroy(Kunjungan $kunjungan): RedirectResponse
    {
        DB::transaction(function () use ($kunjungan) {
            $obat = Obat::query()->lockForUpdate()->find($kunjungan->obat_id);
            $jumlahObat = (int) $kunjungan->jumlah_obat;
            $kunjungan->delete();

            if ($obat) {
                $obat->increment('jumlah_stok', $jumlahObat);
            }
        });

        return redirect()
            ->route('kunjungans.index')
            ->with('success', 'Data kunjungan berhasil dihapus dan stok obat telah dikembalikan.');
    }

    public function exportPdf(Request $request): Response
    {
        $filters = $request->only(['search', 'obat_id']);
        $kunjungans = Kunjungan::query()
            ->with(['siswa', 'obat'])
            ->filter($filters)
            ->orderByDesc('tanggal_kunjungan')
            ->orderByDesc('id')
            ->get();

        $filteredObatNama = !empty($filters['obat_id'])
            ? Obat::query()->whereKey($filters['obat_id'])->value('nama_obat')
            : null;

        $pdf = Pdf::loadView('kunjungans.pdf', [
            'kunjungans' => $kunjungans,
            'filters' => $filters,
            'filteredObatNama' => $filteredObatNama,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-riwayat-kunjungan-uks-' . now()->format('Ymd-His') . '.pdf');
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {
        $filters = $request->only(['search', 'obat_id']);

        return Excel::download(
            new KunjunganExport($filters),
            'laporan-riwayat-kunjungan-uks-' . now()->format('Ymd-His') . '.xlsx'
        );
    }
}
