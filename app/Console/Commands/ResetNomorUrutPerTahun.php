<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\TransaksiSurat;

class ResetNomorUrutPerTahun extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'surat:reset-nomor-urut 
                            {--tahun= : Reset hanya untuk tahun tertentu}
                            {--force : Skip confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset nomor urut surat per tahun, dimulai dari 1 untuk setiap tahun';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔄 Reset Nomor Urut Per Tahun');
        $this->line('================================');

        // Check if columns exist
        if (!$this->checkColumns()) {
            $this->error('❌ Kolom tahun atau nomor_urut tidak ditemukan!');
            $this->warn('💡 Jalankan migration dulu: php artisan migrate');
            return 1;
        }

        // Get tahun to reset
        $tahunFilter = $this->option('tahun');

        if ($tahunFilter) {
            $this->info("📅 Mode: Reset untuk tahun $tahunFilter saja");
            $years = [$tahunFilter];
        } else {
            $this->info('📅 Mode: Reset untuk semua tahun');
            $years = DB::table('tbl_transaksisurat')
                ->select('tahun')
                ->distinct()
                ->whereNotNull('tahun')
                ->pluck('tahun')
                ->toArray();
        }

        if (empty($years)) {
            $this->warn('⚠️  Tidak ada data untuk direset');
            return 0;
        }

        // Show preview
        $this->info("\n📊 Preview:");
        $stats = [];
        foreach ($years as $year) {
            $count = DB::table('tbl_transaksisurat')
                ->where('tahun', $year)
                ->count();
            $stats[] = ['Tahun' => $year, 'Jumlah Surat' => $count];
        }
        $this->table(['Tahun', 'Jumlah Surat'], $stats);

        // Confirmation
        if (!$this->option('force')) {
            if (!$this->confirm('⚠️  Reset nomor urut untuk tahun di atas?')) {
                $this->warn('❌ Dibatalkan');
                return 0;
            }
        }

        // Process reset
        $this->info("\n🔄 Memproses reset...");
        $bar = $this->output->createProgressBar(count($years));
        $bar->start();

        DB::beginTransaction();
        try {
            foreach ($years as $year) {
                $this->resetNomorUrutForYear($year);
                $bar->advance();
            }

            DB::commit();
            $bar->finish();

            $this->newLine(2);
            $this->info('✅ Reset nomor urut berhasil!');

            // Verify
            $this->verifyReset($years);

            return 0;
        } catch (\Exception $e) {
            DB::rollBack();
            $bar->finish();
            $this->newLine(2);
            $this->error('❌ Error: ' . $e->getMessage());
            return 1;
        }
    }

    /**
     * Check if required columns exist
     */
    protected function checkColumns()
    {
        $columns = DB::getSchemaBuilder()->getColumnListing('tbl_transaksisurat');
        return in_array('tahun', $columns) && in_array('nomor_urut', $columns);
    }

    /**
     * Reset nomor urut for specific year
     */
    protected function resetNomorUrutForYear($tahun)
    {
        // Get all surat for this year, ordered by id
        $surats = DB::table('tbl_transaksisurat')
            ->where('tahun', $tahun)
            ->orderBy('id_transaksisurat', 'asc')
            ->get();

        $nomor = 1;
        foreach ($surats as $surat) {
            DB::table('tbl_transaksisurat')
                ->where('id_transaksisurat', $surat->id_transaksisurat)
                ->update(['nomor_urut' => $nomor]);
            $nomor++;
        }
    }

    /**
     * Verify reset results
     */
    protected function verifyReset($years)
    {
        $this->info("\n🔍 Verifikasi hasil:");

        $results = [];
        $hasErrors = false;

        foreach ($years as $year) {
            $stats = DB::table('tbl_transaksisurat')
                ->where('tahun', $year)
                ->selectRaw('MIN(nomor_urut) as min, MAX(nomor_urut) as max, COUNT(*) as count')
                ->first();

            $status = ($stats->min == 1 && $stats->max == $stats->count) ? '✅' : '❌';

            if ($status == '❌') {
                $hasErrors = true;
            }

            $results[] = [
                'Tahun' => $year,
                'Min' => $stats->min,
                'Max' => $stats->max,
                'Total' => $stats->count,
                'Status' => $status
            ];
        }

        $this->table(
            ['Tahun', 'Min Urut', 'Max Urut', 'Total', 'Status'],
            $results
        );

        if ($hasErrors) {
            $this->warn("\n⚠️  Ada kesalahan! Min harus 1 dan Max harus sama dengan Total");
        } else {
            $this->info("\n✅ Semua tahun valid!");
        }

        // Check for duplicates
        $duplicates = DB::table('tbl_transaksisurat')
            ->select('tahun', 'nomor_urut', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('tahun', 'nomor_urut')
            ->having('jumlah', '>', 1)
            ->get();

        if ($duplicates->isEmpty()) {
            $this->info('✅ Tidak ada duplikat (tahun, nomor_urut)');
        } else {
            $this->error('❌ Ditemukan duplikat:');
            foreach ($duplicates as $dup) {
                $this->line("   Tahun {$dup->tahun}, Nomor {$dup->nomor_urut}: {$dup->jumlah}x");
            }
        }
    }
}
