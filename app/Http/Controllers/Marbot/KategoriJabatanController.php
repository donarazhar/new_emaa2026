<?php

namespace App\Http\Controllers\Marbot;

use App\Http\Controllers\Controller;
use App\Models\MarboutKategoriJabatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KategoriJabatanController extends Controller
{

    public function index()
    {
        // Menggunakan pagination dengan 10 data per halaman
        $kategoriJabatan = MarboutKategoriJabatan::orderBy('id_katjabatan', 'desc')
            ->paginate(5);

        return view('marbot.kategori-jabatan.index', compact('kategoriJabatan'));
    }

    public function create()
    {
        return view('marbot.kategori-jabatan.create');
    }

    public function store(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'namajabatan' => 'required|string|max:30',
        ], [
            'namajabatan.required' => 'Nama kategori jabatan wajib diisi',
            'namajabatan.max' => 'Nama kategori jabatan maksimal 30 karakter',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            MarboutKategoriJabatan::create([
                'namajabatan' => $request->namajabatan,
            ]);

            return redirect()
                ->route('marbot.kategori-jabatan.index')
                ->with('success', 'Data kategori jabatan berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        // Load kategori jabatan dengan relasi jabatan -> marbout -> user
        $kategoriJabatan = MarboutKategoriJabatan::with(['jabatan.marbout.user'])
            ->findOrFail($id);

        return view('marbot.kategori-jabatan.show', compact('kategoriJabatan'));
    }

    public function edit($id)
    {
        $kategoriJabatan = MarboutKategoriJabatan::findOrFail($id);

        return view('marbot.kategori-jabatan.edit', compact('kategoriJabatan'));
    }

    public function update(Request $request, $id)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'namajabatan' => 'required|string|max:30',
        ], [
            'namajabatan.required' => 'Nama kategori jabatan wajib diisi',
            'namajabatan.max' => 'Nama kategori jabatan maksimal 30 karakter',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $kategoriJabatan = MarboutKategoriJabatan::findOrFail($id);

            $kategoriJabatan->update([
                'namajabatan' => $request->namajabatan,
            ]);

            return redirect()
                ->route('marbot.kategori-jabatan.index')
                ->with('success', 'Data kategori jabatan berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $kategoriJabatan = MarboutKategoriJabatan::findOrFail($id);

            // Cek apakah kategori jabatan masih digunakan
            if ($kategoriJabatan->jabatan()->count() > 0) {
                return redirect()
                    ->back()
                    ->with('error', 'Kategori jabatan tidak dapat dihapus karena masih digunakan pada data jabatan');
            }

            $kategoriJabatan->delete();

            return redirect()
                ->route('marbot.kategori-jabatan.index')
                ->with('success', 'Data kategori jabatan berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
