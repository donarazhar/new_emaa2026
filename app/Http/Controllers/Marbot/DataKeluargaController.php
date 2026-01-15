<?php

namespace App\Http\Controllers\Marbot;

use App\Http\Controllers\Controller;
use App\Models\MarboutDataKeluarga;
use App\Models\Marbout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class DataKeluargaController extends Controller
{
    public function index(Request $request)
    {
        $query = MarboutDataKeluarga::with('marbout.user');

        // Filter berdasarkan status hubungan
        if ($request->has('status_hub') && $request->status_hub != '') {
            $query->where('status_hub', $request->status_hub);
        }

        // Filter berdasarkan marbout
        if ($request->has('id_marbout') && $request->id_marbout != '') {
            $query->where('id_marbout', $request->id_marbout);
        }

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('namadatakel', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        $dataKeluarga = $query->orderBy('id_datakel', 'desc')->paginate(10);
        $marboutList = Marbout::with('user')->get();

        return view('marbot.keluarga.index', compact('dataKeluarga', 'marboutList'));
    }

    public function create()
    {
        $marboutList = Marbout::with('user')->get();

        return view('marbot.keluarga.create', compact('marboutList'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_marbout' => 'required|exists:tbl_marbout,id_marbout',
            'nik' => 'nullable|numeric|digits_between:16,16',
            'namadatakel' => 'required|string|max:255',
            'tempat_lahir' => 'nullable|string|max:25',
            'tgl_lahir' => 'nullable|date',
            'pendidikan' => 'nullable|string|max:25',
            'pekerjaan' => 'nullable|string|max:25',
            'status_hub' => 'required|in:Istri,Suami',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'id_marbout.required' => 'Karyawan wajib dipilih',
            'namadatakel.required' => 'Nama wajib diisi',
            'status_hub.required' => 'Status hubungan wajib dipilih',
            'nik.digits_between' => 'NIK harus 16 digit',
            'foto.image' => 'File harus berupa gambar',
            'foto.max' => 'Ukuran foto maksimal 2MB',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $data = $request->except('foto');

            // Upload foto jika ada
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/keluarga'), $filename);
                $data['foto'] = $filename;
            }

            MarboutDataKeluarga::create($data);

            DB::commit();

            return redirect()
                ->route('marbot.keluarga.index')
                ->with('success', 'Data keluarga berhasil ditambahkan');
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
        $dataKeluarga = MarboutDataKeluarga::with('marbout.user')->findOrFail($id);

        return view('marbot.keluarga.show', compact('dataKeluarga'));
    }

    public function edit($id)
    {
        $dataKeluarga = MarboutDataKeluarga::findOrFail($id);
        $marboutList = Marbout::with('user')->get();

        return view('marbot.keluarga.edit', compact('dataKeluarga', 'marboutList'));
    }

    /**
     * Get data for AJAX edit
     */
    public function editAjax($id)
    {
        $dataKeluarga = MarboutDataKeluarga::findOrFail($id);
        return response()->json($dataKeluarga);
    }

    public function update(Request $request, $id)
    {
        $dataKeluarga = MarboutDataKeluarga::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'id_marbout' => 'required|exists:tbl_marbout,id_marbout',
            'nik' => 'nullable|numeric|digits_between:16,16',
            'namadatakel' => 'required|string|max:255',
            'tempat_lahir' => 'nullable|string|max:25',
            'tgl_lahir' => 'nullable|date',
            'pendidikan' => 'nullable|string|max:25',
            'pekerjaan' => 'nullable|string|max:25',
            'status_hub' => 'required|in:Istri,Suami',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'id_marbout.required' => 'Karyawan wajib dipilih',
            'namadatakel.required' => 'Nama wajib diisi',
            'status_hub.required' => 'Status hubungan wajib dipilih',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $data = $request->except('foto');

            // Upload foto baru jika ada
            if ($request->hasFile('foto')) {
                // Hapus foto lama
                if ($dataKeluarga->foto && file_exists(public_path('uploads/keluarga/' . $dataKeluarga->foto))) {
                    unlink(public_path('uploads/keluarga/' . $dataKeluarga->foto));
                }

                $file = $request->file('foto');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/keluarga'), $filename);
                $data['foto'] = $filename;
            }

            $dataKeluarga->update($data);

            DB::commit();

            return redirect()
                ->route('marbot.keluarga.index')
                ->with('success', 'Data keluarga berhasil diperbarui');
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

            $dataKeluarga = MarboutDataKeluarga::findOrFail($id);

            // Hapus foto jika ada
            if ($dataKeluarga->foto && file_exists(public_path('uploads/keluarga/' . $dataKeluarga->foto))) {
                unlink(public_path('uploads/keluarga/' . $dataKeluarga->foto));
            }

            $dataKeluarga->delete();

            DB::commit();

            return redirect()
                ->route('marbot.keluarga.index')
                ->with('success', 'Data keluarga berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
