<?php

namespace App\Http\Controllers\Persuratan;

use App\Http\Controllers\Controller;
use App\Models\KategoriSurat;
use Illuminate\Http\Request;

class KategoriSuratController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kategoris = KategoriSurat::withCount('transaksiSurat')
            ->orderBy('id_kategori', 'desc')
            ->paginate(5);

        return view('kategori-surat.index', compact('kategoris'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kategori-surat.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:tbl_kategori,nama_kategori',
        ], [
            'nama_kategori.required' => 'Nama kategori harus diisi',
            'nama_kategori.max' => 'Nama kategori maksimal 255 karakter',
            'nama_kategori.unique' => 'Nama kategori sudah ada',
        ]);

        KategoriSurat::create($validated);

        return redirect()->route('kategori-surat.index')
            ->with('success', 'Kategori berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(KategoriSurat $kategori_surat)
    {
        $kategori_surat->loadCount('transaksiSurat');
        $surats = $kategori_surat->transaksiSurat()
            ->with(['kategori', 'asalSurat'])
            ->orderBy('id_transaksisurat', 'desc')
            ->paginate(10);

        return view('kategori-surat.show', compact('kategori_surat', 'surats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(KategoriSurat $kategori_surat)
    {
        return view('kategori-surat.edit', compact('kategori_surat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, KategoriSurat $kategori_surat)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:tbl_kategori,nama_kategori,' . $kategori_surat->id_kategori . ',id_kategori',
        ], [
            'nama_kategori.required' => 'Nama kategori harus diisi',
            'nama_kategori.max' => 'Nama kategori maksimal 255 karakter',
            'nama_kategori.unique' => 'Nama kategori sudah ada',
        ]);

        $kategori_surat->update($validated);

        return redirect()->route('kategori-surat.index')
            ->with('success', 'Kategori berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(KategoriSurat $kategori_surat)
    {
        // Cek apakah kategori sedang digunakan
        if ($kategori_surat->transaksiSurat()->count() > 0) {
            return redirect()->route('kategori-surat.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan pada transaksi surat!');
        }

        $kategori_surat->delete();

        return redirect()->route('kategori-surat.index')
            ->with('success', 'Kategori berhasil dihapus!');
    }
}
