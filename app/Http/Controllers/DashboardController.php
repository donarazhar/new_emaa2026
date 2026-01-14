<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransaksiSurat;
use App\Models\Kategori;
use App\Models\AsalSurat;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik
        $totalSurat = TransaksiSurat::count();
        $suratBelumDisposisi = TransaksiSurat::where('status', '1')->count();
        $suratSudahDisposisi = TransaksiSurat::whereIn('status', ['2', '3'])->count();

        // Surat terbaru
        $suratTerbaru = TransaksiSurat::with(['kategori', 'asalSurat'])
            ->orderBy('id_transaksisurat', 'desc')
            ->limit(10)
            ->get();

        // Statistik per kategori
        $suratPerKategori = TransaksiSurat::select('id_kategori', DB::raw('count(*) as total'))
            ->groupBy('id_kategori')
            ->with('kategori')
            ->get();

        // Statistik per asal surat
        $suratPerAsal = TransaksiSurat::select('id_asalsurat', DB::raw('count(*) as total'))
            ->groupBy('id_asalsurat')
            ->with('asalSurat')
            ->get();

        return view('dashboard', compact(
            'totalSurat',
            'suratBelumDisposisi',
            'suratSudahDisposisi',
            'suratTerbaru',
            'suratPerKategori',
            'suratPerAsal'
        ));
    }
}
