<?php

namespace App\Http\Controllers\Persuratan;

use App\Http\Controllers\Controller;
use App\Models\AsalSurat;
use Illuminate\Http\Request;

class AsalSuratController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $asalSurats = AsalSurat::withCount('transaksiSurat')
            ->orderBy('id_asalsurat', 'desc')
            ->paginate(5);

        return view('asal-surat.index', compact('asalSurats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('asal-surat.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_asalsurat' => 'required|string|max:50|unique:tbl_asalsurat,kode_asalsurat',
            'nama_asalsurat' => 'required|string|max:100|unique:tbl_asalsurat,nama_asalsurat',
            'deskripsi' => 'nullable|string|max:100',
        ], [
            'kode_asalsurat.required' => 'Kode asal surat harus diisi',
            'kode_asalsurat.max' => 'Kode asal surat maksimal 50 karakter',
            'kode_asalsurat.unique' => 'Kode asal surat sudah ada',
            'nama_asalsurat.required' => 'Nama asal surat harus diisi',
            'nama_asalsurat.max' => 'Nama asal surat maksimal 100 karakter',
            'nama_asalsurat.unique' => 'Nama asal surat sudah ada',
            'deskripsi.max' => 'Deskripsi maksimal 100 karakter',
        ]);

        AsalSurat::create($validated);

        return redirect()->route('asal-surat.index')
            ->with('success', 'Asal surat berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(AsalSurat $asalSurat)
    {
        $asalSurat->loadCount('transaksiSurat');
        $surats = $asalSurat->transaksiSurat()
            ->with(['kategori'])
            ->orderBy('id_transaksisurat', 'desc')
            ->paginate(5);

        return view('asal-surat.show', compact('asalSurat', 'surats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AsalSurat $asalSurat)
    {
        return view('asal-surat.edit', compact('asalSurat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AsalSurat $asalSurat)
    {
        $validated = $request->validate([
            'kode_asalsurat' => 'required|string|max:50|unique:tbl_asalsurat,kode_asalsurat,' . $asalSurat->id_asalsurat . ',id_asalsurat',
            'nama_asalsurat' => 'required|string|max:100|unique:tbl_asalsurat,nama_asalsurat,' . $asalSurat->id_asalsurat . ',id_asalsurat',
            'deskripsi' => 'nullable|string|max:100',
        ], [
            'kode_asalsurat.required' => 'Kode asal surat harus diisi',
            'kode_asalsurat.max' => 'Kode asal surat maksimal 50 karakter',
            'kode_asalsurat.unique' => 'Kode asal surat sudah ada',
            'nama_asalsurat.required' => 'Nama asal surat harus diisi',
            'nama_asalsurat.max' => 'Nama asal surat maksimal 100 karakter',
            'nama_asalsurat.unique' => 'Nama asal surat sudah ada',
            'deskripsi.max' => 'Deskripsi maksimal 100 karakter',
        ]);

        $asalSurat->update($validated);

        return redirect()->route('asal-surat.index')
            ->with('success', 'Asal surat berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AsalSurat $asalSurat)
    {
        // Cek apakah asal surat sedang digunakan
        if ($asalSurat->transaksiSurat()->count() > 0) {
            return redirect()->route('asal-surat.index')
                ->with('error', 'Asal surat tidak dapat dihapus karena masih digunakan pada transaksi surat!');
        }

        $asalSurat->delete();

        return redirect()->route('asal-surat.index')
            ->with('success', 'Asal surat berhasil dihapus!');
    }
}
