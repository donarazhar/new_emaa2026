<?php

namespace App\Http\Controllers\Marbot;

use App\Http\Controllers\Controller;
use App\Models\MarboutDataKeluarga2;
use App\Models\Marbout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class DataAnakController extends Controller
{
    public function index(Request $request)
    {
        $query = MarboutDataKeluarga2::with('marbout.user');

        // Filter berdasarkan jenis kelamin
        if ($request->has('jenkel2') && $request->jenkel2 != '') {
            $query->where('jenkel2', $request->jenkel2);
        }

        // Filter berdasarkan marbout
        if ($request->has('id_marbout') && $request->id_marbout != '') {
            $query->where('id_marbout', $request->id_marbout);
        }

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('namadatakel2', 'like', "%{$search}%")
                    ->orWhere('nik2', 'like', "%{$search}%");
            });
        }

        $dataAnak = $query->orderBy('id_datakel2', 'desc')->paginate(10);
        $marboutList = Marbout::with('user')->get();

        return view('marbot.anak.index', compact('dataAnak', 'marboutList'));
    }

    public function create()
    {
        $marboutList = Marbout::with('user')->get();

        return view('marbot.anak.create', compact('marboutList'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_marbout' => 'required|exists:tbl_marbout,id_marbout',
            'nik2' => 'nullable|string|max:30',
            'namadatakel2' => 'required|string|max:255',
            'tempat_lahir2' => 'nullable|string|max:25',
            'tgl_lahir2' => 'nullable|date',
            'jenkel2' => 'nullable|in:Laki-laki,Perempuan',
            'pendidikan2' => 'nullable|string|max:25',
            'pekerjaan2' => 'nullable|string|max:25',
            'status_hub2' => 'required|in:Anak Kandung,Anak Tiri,Anak Angkat',
            'foto2' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'id_marbout.required' => 'Karyawan wajib dipilih',
            'namadatakel2.required' => 'Nama anak wajib diisi',
            'status_hub2.required' => 'Status hubungan wajib dipilih',
            'foto2.image' => 'File harus berupa gambar',
            'foto2.max' => 'Ukuran foto maksimal 2MB',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $data = $request->except('foto2');

            // Upload foto jika ada
            if ($request->hasFile('foto2')) {
                $file = $request->file('foto2');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/anak'), $filename);
                $data['foto2'] = $filename;
            }

            MarboutDataKeluarga2::create($data);

            DB::commit();

            return redirect()
                ->route('marbot.anak.index')
                ->with('success', 'Data anak berhasil ditambahkan');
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
        $dataAnak = MarboutDataKeluarga2::with('marbout.user')->findOrFail($id);

        return view('marbot.anak.show', compact('dataAnak'));
    }

    public function edit($id)
    {
        $dataAnak = MarboutDataKeluarga2::findOrFail($id);
        $marboutList = Marbout::with('user')->get();

        return view('marbot.anak.edit', compact('dataAnak', 'marboutList'));
    }

    /**
     * Get data for AJAX edit
     */
    public function editAjax($id)
    {
        $dataAnak = MarboutDataKeluarga2::findOrFail($id);
        return response()->json($dataAnak);
    }

    public function update(Request $request, $id)
    {
        $dataAnak = MarboutDataKeluarga2::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'id_marbout' => 'required|exists:tbl_marbout,id_marbout',
            'nik2' => 'nullable|string|max:30',
            'namadatakel2' => 'required|string|max:255',
            'tempat_lahir2' => 'nullable|string|max:25',
            'tgl_lahir2' => 'nullable|date',
            'jenkel2' => 'nullable|in:Laki-laki,Perempuan',
            'pendidikan2' => 'nullable|string|max:25',
            'pekerjaan2' => 'nullable|string|max:25',
            'status_hub2' => 'required|in:Anak Kandung,Anak Tiri,Anak Angkat',
            'foto2' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $data = $request->except('foto2');

            // Upload foto baru jika ada
            if ($request->hasFile('foto2')) {
                // Hapus foto lama
                if ($dataAnak->foto2 && file_exists(public_path('uploads/anak/' . $dataAnak->foto2))) {
                    unlink(public_path('uploads/anak/' . $dataAnak->foto2));
                }

                $file = $request->file('foto2');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/anak'), $filename);
                $data['foto2'] = $filename;
            }

            $dataAnak->update($data);

            DB::commit();

            return redirect()
                ->route('marbot.anak.index')
                ->with('success', 'Data anak berhasil diperbarui');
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

            $dataAnak = MarboutDataKeluarga2::findOrFail($id);

            // Hapus foto jika ada
            if ($dataAnak->foto2 && file_exists(public_path('uploads/anak/' . $dataAnak->foto2))) {
                unlink(public_path('uploads/anak/' . $dataAnak->foto2));
            }

            $dataAnak->delete();

            DB::commit();

            return redirect()
                ->route('marbot.anak.index')
                ->with('success', 'Data anak berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
