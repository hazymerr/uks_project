<?php

namespace App\Http\Controllers;

use App\Exports\ObatExport;
use App\Http\Requests\ObatRequest;
use App\Models\Obat;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ObatController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'kategori', 'stok_status']);

        $obats = Obat::query()
            ->withCount('kunjungans')
            ->filter($filters)
            ->orderBy('nama_obat')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        $daftarKategori = Obat::query()->distinct()->orderBy('kategori')->pluck('kategori');

        return view('obats.index', compact('obats', 'filters', 'daftarKategori'));
    }

    public function create(): View
    {
        return view('obats.create');
    }

    public function store(ObatRequest $request): RedirectResponse
    {
        Obat::create($request->validated());

        return redirect()
            ->route('obats.index')
            ->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function show(Obat $obat): View
    {
        $obat->load([
            'kunjungans' => fn ($query) => $query
                ->with('siswa')
                ->orderByDesc('tanggal_kunjungan')
                ->orderByDesc('id'),
        ]);

        return view('obats.show', compact('obat'));
    }

    public function edit(Obat $obat): View
    {
        return view('obats.edit', compact('obat'));
    }

    public function update(ObatRequest $request, Obat $obat): RedirectResponse
    {
        $obat->update($request->validated());

        return redirect()
            ->route('obats.index')
            ->with('success', 'Data obat berhasil diperbarui.');
    }

    public function destroy(Obat $obat): RedirectResponse
    {
        $namaObat = $obat->nama_obat;
        $obat->delete();

        return redirect()
            ->route('obats.index')
            ->with('success', "Data obat \"{$namaObat}\" berhasil dihapus.");
    }

    public function exportPdf(Request $request): Response
    {
        $filters = $request->only(['search', 'kategori', 'stok_status']);
        $obats = Obat::query()
            ->filter($filters)
            ->orderBy('nama_obat')
            ->orderBy('id')
            ->get();

        $pdf = Pdf::loadView('obats.pdf', [
            'obats' => $obats,
            'filters' => $filters,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-data-obat-uks-' . now()->format('Ymd-His') . '.pdf');
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {
        $filters = $request->only(['search', 'kategori', 'stok_status']);

        return Excel::download(
            new ObatExport($filters),
            'laporan-data-obat-uks-' . now()->format('Ymd-His') . '.xlsx'
        );
    }
}
