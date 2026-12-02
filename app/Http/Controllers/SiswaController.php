<?php

namespace App\Http\Controllers;

use App\Exports\SiswaExport;
use App\Http\Requests\SiswaRequest;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SiswaController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'kelas', 'jurusan', 'jenis_kelamin']);

        $siswas = Siswa::query()
            ->withCount('kunjungans')
            ->filter($filters)
            ->orderBy('nama')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        $daftarKelas = Siswa::query()->distinct()->orderBy('kelas')->pluck('kelas');
        $daftarJurusan = Siswa::query()->distinct()->orderBy('jurusan')->pluck('jurusan');

        return view('siswas.index', compact('siswas', 'filters', 'daftarKelas', 'daftarJurusan'));
    }

    public function create(): View
    {
        return view('siswas.create');
    }

    public function store(SiswaRequest $request): RedirectResponse
    {
        Siswa::create($request->validated());

        return redirect()
            ->route('siswas.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function show(Siswa $siswa): View
    {
        $siswa->load([
            'kunjungans' => fn ($query) => $query
                ->with('obat')
                ->orderByDesc('tanggal_kunjungan')
                ->orderByDesc('id'),
        ]);

        return view('siswas.show', compact('siswa'));
    }

    public function edit(Siswa $siswa): View
    {
        return view('siswas.edit', compact('siswa'));
    }

    public function update(SiswaRequest $request, Siswa $siswa): RedirectResponse
    {
        $siswa->update($request->validated());

        return redirect()
            ->route('siswas.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa): RedirectResponse
    {
        $nama = $siswa->nama;
        $siswa->delete();

        return redirect()
            ->route('siswas.index')
            ->with('success', "Data siswa \"{$nama}\" berhasil dihapus.");
    }

    public function exportPdf(Request $request): Response
    {
        $filters = $request->only(['search', 'kelas', 'jurusan', 'jenis_kelamin']);
        $siswas = Siswa::query()
            ->filter($filters)
            ->orderBy('nama')
            ->orderBy('id')
            ->get();

        $pdf = Pdf::loadView('siswas.pdf', [
            'siswas' => $siswas,
            'filters' => $filters,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-data-siswa-ukskatelizer-' . now()->format('Ymd-His') . '.pdf');
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {
        $filters = $request->only(['search', 'kelas', 'jurusan', 'jenis_kelamin']);

        return Excel::download(
            new SiswaExport($filters),
            'laporan-data-siswa-ukskatelizer-' . now()->format('Ymd-His') . '.xlsx'
        );
    }
}
