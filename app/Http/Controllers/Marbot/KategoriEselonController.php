<?php

namespace App\Http\Controllers\Marbot;

use App\Http\Controllers\Controller;
use App\Models\MarboutKategoriEselon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KategoriEselonController extends Controller
{

    public function index()
    {
        // Menggunakan pagination dengan 10 data per halaman
        $kategoriEselon = MarboutKategoriEselon::orderBy('id_kateselon', 'desc')
            ->paginate(5);

        return view('marbot.kategori-eselon.index', compact('kategoriEselon'));
    }

    public function create()
    {
        return view('marbot.kategori-eselon.create');
    }

    public function store(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'namaeselon' => 'required|string|max:30',
        ], [
            'namaeselon.required' => 'Nama kategori eselon wajib diisi',
            'namaeselon.max' => 'Nama kategori eselon maksimal 30 karakter',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            MarboutKategoriEselon::create([
                'namaeselon' => $request->namaeselon,
            ]);

            return redirect()
                ->route('marbot.kategori-eselon.index')
                ->with('success', 'Data kategori eselon berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        // Load kategori eselon dengan relasi jabatan -> marbout -> user
        $kategoriEselon = MarboutKategoriEselon::with(['jabatan.marbout.user'])
            ->findOrFail($id);

        return view('marbot.kategori-eselon.show', compact('kategoriEselon'));
    }

    public function edit($id)
    {
        $kategoriEselon = MarboutKategoriEselon::findOrFail($id);

        return view('marbot.kategori-eselon.edit', compact('kategoriEselon'));
    }

    public function update(Request $request, $id)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'namaeselon' => 'required|string|max:30',
        ], [
            'namaeselon.required' => 'Nama kategori eselon wajib diisi',
            'namaeselon.max' => 'Nama kategori eselon maksimal 30 karakter',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $kategoriEselon = MarboutKategoriEselon::findOrFail($id);

            $kategoriEselon->update([
                'namaeselon' => $request->namaeselon,
            ]);

            return redirect()
                ->route('marbot.kategori-eselon.index')
                ->with('success', 'Data kategori eselon berhasil diperbarui');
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
            $kategoriEselon = MarboutKategoriEselon::findOrFail($id);

            // Cek apakah kategori eselon masih digunakan
            if ($kategoriEselon->jabatan()->count() > 0) {
                return redirect()
                    ->back()
                    ->with('error', 'Kategori eselon tidak dapat dihapus karena masih digunakan pada data jabatan');
            }

            $kategoriEselon->delete();

            return redirect()
                ->route('marbot.kategori-eselon.index')
                ->with('success', 'Data kategori eselon berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
