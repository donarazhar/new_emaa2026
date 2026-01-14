<?php

namespace App\Http\Controllers\Persuratan;

use App\Http\Controllers\Controller;
use App\Models\AsalSurat;
use App\Models\KategoriSurat;
use App\Models\TransaksiSurat;
use Illuminate\Http\Request;

class TransaksiSuratController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = TransaksiSurat::with(['kategori', 'asalSurat']);

        // Filter berdasarkan pencarian
        if ($request->has('search') && $request->search != '') {
            $query->search($request->search);
        }

        // Filter berdasarkan tahun
        if ($request->has('tahun') && $request->tahun != '') {
            $query->byTahun($request->tahun);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'default');

        switch ($sortBy) {
            case 'nomor_urut_desc':
                $query->orderBy('tahun', 'desc')->orderBy('nomor_urut', 'desc');
                break;
            case 'nomor_urut_asc':
                $query->orderBy('tahun', 'asc')->orderBy('nomor_urut', 'asc');
                break;
            case 'no_surat':
                $query->orderBy('no_transaksisurat', 'asc');
                break;
            case 'perihal':
                $query->orderBy('perihal', 'asc');
                break;
            default:
                // Default: Terbaru berdasarkan tahun dan nomor urut
                $query->orderBy('tahun', 'desc')->orderBy('nomor_urut', 'desc');
                break;
        }

        $transaksiSurat = $query->paginate(20);

        // Tidak perlu kirim kategoris dan asalSurats lagi
        return view('transaksi-surat.index', compact('transaksiSurat'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = KategoriSurat::all();
        $asalSurats = AsalSurat::all();

        return view('transaksi-surat.create', compact('kategoris', 'asalSurats'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_transaksisurat' => 'required|string|max:50',
            'tgl_masuksurat' => 'required|date',
            'perihal' => 'required|string|max:100',
            'id_kategori' => 'required|exists:tbl_kategori,id_kategori',
            'id_asalsurat' => 'required|exists:tbl_asalsurat,id_asalsurat',
            'suratdari' => 'required|string|max:50',
            'disposisi' => 'nullable|string|max:255',
            'status' => 'required|in:1,2,3',
        ]);

        TransaksiSurat::create($validated);

        return redirect()->route('surat.index')
            ->with('success', 'Surat berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(TransaksiSurat $surat)
    {
        $surat->load(['kategori', 'asalSurat']);
        return view('transaksi-surat.show', compact('surat'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TransaksiSurat $surat)
    {
        $kategoris = KategoriSurat::all();
        $asalSurats = AsalSurat::all();

        return view('transaksi-surat.edit', compact('surat', 'kategoris', 'asalSurats'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TransaksiSurat $surat)
    {
        $validated = $request->validate([
            'no_transaksisurat' => 'required|string|max:50',
            'tgl_masuksurat' => 'required|date',
            'perihal' => 'required|string|max:100',
            'id_kategori' => 'required|exists:tbl_kategori,id_kategori',
            'id_asalsurat' => 'required|exists:tbl_asalsurat,id_asalsurat',
            'suratdari' => 'required|string|max:50',
            'disposisi' => 'nullable|string|max:255',
            'status' => 'required|in:1,2,3',
        ]);

        $surat->update($validated);

        return redirect()->route('surat.index')
            ->with('success', 'Surat berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TransaksiSurat $surat)
    {
        $surat->delete();

        return redirect()->route('surat.index')
            ->with('success', 'Surat berhasil dihapus!');
    }

    /**
     * Update disposisi surat
     */
    public function updateDisposisi(Request $request, TransaksiSurat $surat)
    {
        $validated = $request->validate([
            'disposisi' => 'required|string|max:255',
            'status' => 'required|in:2,3',
        ]);

        $surat->update($validated);

        return redirect()->route('surat.show', $surat)
            ->with('success', 'Disposisi berhasil diupdate!');
    }
}
