<?php

namespace App\Http\Controllers\Marbot;

use App\Http\Controllers\Controller;
use App\Models\Marbout;
use App\Models\User;
use App\Models\UnitKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class MarbotController extends Controller
{
    public function index(Request $request)
    {
        $query = Marbout::with(['user', 'unitKerja', 'jabatanAktif']);

        // Filter berdasarkan status kepegawaian
        if ($request->has('status_kepeg') && $request->status_kepeg != '') {
            $query->where('status_kepeg', $request->status_kepeg);
        }

        // Filter berdasarkan jenis kelamin
        if ($request->has('jenkel') && $request->jenkel != '') {
            $query->where('jenkel', $request->jenkel);
        }

        // Filter berdasarkan unit kerja
        if ($request->has('id_unitkerja') && $request->id_unitkerja != '') {
            $query->where('id_unitkerja', $request->id_unitkerja);
        }

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nip', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('nama_user', 'like', "%{$search}%");
                    });
            });
        }

        $marbout = $query->orderBy('id_marbout', 'desc')->paginate(10);
        $unitKerja = UnitKerja::all();

        return view('marbot.index', [
            'marbout' => $marbout,
            'unitKerja' => $unitKerja,
            'totalAktif' => Marbout::where('status_kepeg', '!=', null)->count(),
            'totalLaki' => Marbout::where('jenkel', 'Laki-laki')->count(),
            'totalPerempuan' => Marbout::where('jenkel', 'Perempuan')->count(),
        ]);
    }

    public function create()
    {
        $users = User::whereDoesntHave('marbout')->get();
        $unitKerja = UnitKerja::all();

        return view('marbot.create', compact('users', 'unitKerja'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_user' => 'required|exists:tbl_user,id_user|unique:tbl_marbout,id_user',
            'nip' => 'nullable|string|max:25|unique:tbl_marbout,nip',
            'tempat_lahir' => 'nullable|string|max:25',
            'tgl_lahir' => 'nullable|date',
            'jenkel' => 'nullable|in:Laki-laki,Perempuan',
            'goldar' => 'nullable|in:A,B,AB,O',
            'status_nikah' => 'nullable|in:Belum Menikah,Menikah,Cerai Hidup,Cerai Mati',
            'status_kepeg' => 'nullable|string|max:25',
            'alamat' => 'nullable|string',
            'id_unitkerja' => 'nullable|exists:tbl_unitkerja,id_unitkerja',
        ], [
            'id_user.required' => 'Karyawan wajib dipilih',
            'id_user.exists' => 'Karyawan tidak valid',
            'id_user.unique' => 'Karyawan sudah terdaftar sebagai Marbot',
            'nip.unique' => 'NIP sudah terdaftar',
            'tgl_lahir.date' => 'Format tanggal lahir tidak valid',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            Marbout::create($request->all());

            DB::commit();

            return redirect()
                ->route('marbot.index')
                ->with('success', 'Data Marbot berhasil ditambahkan');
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
        $marbout = Marbout::with([
            'user',
            'unitKerja',
            'dataKeluarga',
            'dataAnak',
            'dataOrangTua',
            'jabatanAktif.kategoriJabatan',
            'jabatanAktif.kategoriEselon'
        ])->findOrFail($id);

        return view('marbot.show', compact('marbout'));
    }

    public function edit($id)
    {
        $marbout = Marbout::findOrFail($id);
        $users = User::whereDoesntHave('marbout')
            ->orWhere('id_user', $marbout->id_user)
            ->get();
        $unitKerja = UnitKerja::all();

        return view('marbot.edit', compact('marbout', 'users', 'unitKerja'));
    }

    public function update(Request $request, $id)
    {
        $marbout = Marbout::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'id_user' => 'required|exists:tbl_user,id_user|unique:tbl_marbout,id_user,' . $id . ',id_marbout',
            'nip' => 'nullable|string|max:25|unique:tbl_marbout,nip,' . $id . ',id_marbout',
            'tempat_lahir' => 'nullable|string|max:25',
            'tgl_lahir' => 'nullable|date',
            'jenkel' => 'nullable|in:Laki-laki,Perempuan',
            'goldar' => 'nullable|in:A,B,AB,O',
            'status_nikah' => 'nullable|in:Belum Menikah,Menikah,Cerai Hidup,Cerai Mati',
            'status_kepeg' => 'nullable|string|max:25',
            'alamat' => 'nullable|string',
            'id_unitkerja' => 'nullable|exists:tbl_unitkerja,id_unitkerja',
        ], [
            'id_user.required' => 'Karyawan wajib dipilih',
            'id_user.unique' => 'Karyawan sudah terdaftar sebagai Marbot',
            'nip.unique' => 'NIP sudah terdaftar',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $marbout->update($request->all());

            DB::commit();

            return redirect()
                ->route('marbot.index')
                ->with('success', 'Data Marbot berhasil diperbarui');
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

            $marbout = Marbout::findOrFail($id);

            // Cek apakah masih memiliki data terkait
            if (
                $marbout->dataKeluarga()->count() > 0 ||
                $marbout->dataAnak()->count() > 0 ||
                $marbout->dataOrangTua()->count() > 0 ||
                $marbout->jabatan()->count() > 0
            ) {
                return redirect()
                    ->back()
                    ->with('error', 'Data Marbot tidak dapat dihapus karena masih memiliki data terkait');
            }

            $marbout->delete();

            DB::commit();

            return redirect()
                ->route('marbot.index')
                ->with('success', 'Data Marbot berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
