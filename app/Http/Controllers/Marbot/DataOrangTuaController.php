<?php

namespace App\Http\Controllers\Marbot;

use App\Http\Controllers\Controller;
use App\Models\MarboutDataKeluarga3;
use App\Models\Marbout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class DataOrangTuaController extends Controller
{
    public function index(Request $request)
    {
        $query = MarboutDataKeluarga3::with('marbout.user');

        // Filter berdasarkan status hubungan
        if ($request->has('status_hub3') && $request->status_hub3 != '') {
            $query->where('status_hub3', $request->status_hub3);
        }

        // Filter berdasarkan marbout
        if ($request->has('id_marbout') && $request->id_marbout != '') {
            $query->where('id_marbout', $request->id_marbout);
        }

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('namadatakel3', 'like', "%{$search}%")
                    ->orWhere('nik3', 'like', "%{$search}%");
            });
        }

        $dataOrangTua = $query->orderBy('id_datakel3', 'desc')->paginate(10);
        $marboutList = Marbout::with('user')->get();

        return view('marbot.orangtua.index', compact('dataOrangTua', 'marboutList'));
    }

    public function create()
    {
        $marboutList = Marbout::with('user')->get();

        return view('marbot.orangtua.create', compact('marboutList'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_marbout' => 'required|exists:tbl_marbout,id_marbout',
            'nik3' => 'nullable|string|max:30',
            'namadatakel3' => 'required|string|max:255',
            'tempat_lahir3' => 'nullable|string|max:25',
            'tgl_lahir3' => 'nullable|date',
            'pendidikan3' => 'nullable|string|max:25',
            'pekerjaan3' => 'nullable|string|max:25',
            'status_hub3' => 'required|in:Ayah,Ibu,Ayah Tiri,Ibu Tiri,Ayah Angkat,Ibu Angkat',
            'foto3' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'id_marbout.required' => 'Karyawan wajib dipilih',
            'namadatakel3.required' => 'Nama orang tua wajib diisi',
            'status_hub3.required' => 'Status hubungan wajib dipilih',
            'foto3.image' => 'File harus berupa gambar',
            'foto3.max' => 'Ukuran foto maksimal 2MB',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $data = $request->except('foto3');

            // Upload foto jika ada
            if ($request->hasFile('foto3')) {
                $file = $request->file('foto3');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/orangtua'), $filename);
                $data['foto3'] = $filename;
            }

            MarboutDataKeluarga3::create($data);

            DB::commit();

            return redirect()
                ->route('marbot.orangtua.index')
                ->with('success', 'Data orang tua berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $dataOrangTua = MarboutDataKeluarga3::with('marbout.user')->findOrFail($id);

        return view('marbot.orangtua.show', compact('dataOrangTua'));
    }

    public function edit($id)
    {
        $dataOrangTua = MarboutDataKeluarga3::findOrFail($id);
        $marboutList = Marbout::with('user')->get();

        return view('marbot.orangtua.edit', compact('dataOrangTua', 'marboutList'));
    }

    /**
     * Get data for AJAX edit
     */
    public function editAjax($id)
    {
        $dataOrangTua = MarboutDataKeluarga3::findOrFail($id);
        return response()->json($dataOrangTua);
    }

    public function update(Request $request, $id)
    {
        $dataOrangTua = MarboutDataKeluarga3::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'id_marbout' => 'required|exists:tbl_marbout,id_marbout',
            'nik3' => 'nullable|string|max:30',
            'namadatakel3' => 'required|string|max:255',
            'tempat_lahir3' => 'nullable|string|max:25',
            'tgl_lahir3' => 'nullable|date',
            'pendidikan3' => 'nullable|string|max:25',
            'pekerjaan3' => 'nullable|string|max:25',
            'status_hub3' => 'required|in:Ayah,Ibu,Ayah Tiri,Ibu Tiri,Ayah Angkat,Ibu Angkat',
            'foto3' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $data = $request->except('foto3');

            // Upload foto baru jika ada
            if ($request->hasFile('foto3')) {
                // Hapus foto lama
                if ($dataOrangTua->foto3 && file_exists(public_path('uploads/orangtua/' . $dataOrangTua->foto3))) {
                    unlink(public_path('uploads/orangtua/' . $dataOrangTua->foto3));
                }

                $file = $request->file('foto3');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/orangtua'), $filename);
                $data['foto3'] = $filename;
            }

            $dataOrangTua->update($data);

            DB::commit();

            return redirect()
                ->route('marbot.orangtua.index')
                ->with('success', 'Data orang tua berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $dataOrangTua = MarboutDataKeluarga3::findOrFail($id);

            // Hapus foto jika ada
            if ($dataOrangTua->foto3 && file_exists(public_path('uploads/orangtua/' . $dataOrangTua->foto3))) {
                unlink(public_path('uploads/orangtua/' . $dataOrangTua->foto3));
            }

            $dataOrangTua->delete();

            DB::commit();

            return redirect()
                ->route('marbot.orangtua.index')
                ->with('success', 'Data orang tua berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
