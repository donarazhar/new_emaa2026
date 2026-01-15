<?php

namespace App\Http\Controllers\Pengaturan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Spatie\Backup\BackupDestination\BackupDestination;
use Spatie\Backup\Tasks\Monitor\BackupDestinationStatusFactory;

class BackupController extends Controller
{
    /**
     * Display backup list
     */
    public function index()
    {
        $disk = Storage::disk(config('backup.backup.destination.disks')[0] ?? 'local');
        $backups = [];
        $backupPath = '';

        try {
            // Get backup destination
            $backupDestination = BackupDestination::create(
                config('backup.backup.destination.disks')[0] ?? 'local',
                config('backup.backup.name')
            );

            $backupPath = $backupDestination->diskName();

            // Get all backups
            $allBackups = $backupDestination->backups();

            foreach ($allBackups as $backup) {
                $backups[] = [
                    'path' => $backup->path(),
                    'date' => $backup->date(),
                    'size' => $this->formatBytes($backup->sizeInBytes()),
                    'size_raw' => $backup->sizeInBytes(),
                ];
            }

            // Sort by date descending
            usort($backups, function ($a, $b) {
                return $b['date'] <=> $a['date'];
            });
        } catch (\Exception $e) {
            // If no backups exist yet
            $backups = [];
        }

        // Get backup statistics
        $stats = $this->getBackupStats();

        return view('backup.index', compact('backups', 'backupPath', 'stats'));
    }

    /**
     * Run backup
     */
    public function run(Request $request)
    {
        $type = $request->input('type', 'full'); // full, only-db, only-files

        try {
            switch ($type) {
                case 'only-db':
                    Artisan::call('backup:run', ['--only-db' => true]);
                    break;
                case 'only-files':
                    Artisan::call('backup:run', ['--only-files' => true]);
                    break;
                default:
                    Artisan::call('backup:run');
                    break;
            }

            $output = Artisan::output();

            // Log activity
            activity()
                ->causedBy(auth()->user())
                ->withProperties(['type' => $type, 'output' => $output])
                ->log('Backup created');

            return redirect()->route('pengaturan.backup.index')
                ->with('success', 'Backup berhasil dibuat!');
        } catch (\Exception $e) {
            return redirect()->route('pengaturan.backup.index')
                ->with('error', 'Backup gagal: ' . $e->getMessage());
        }
    }

    /**
     * Download backup
     */
    public function download($filename)
    {
        $disk = Storage::disk(config('backup.backup.destination.disks')[0] ?? 'local');
        $backupName = config('backup.backup.name');
        $path = $backupName . '/' . $filename;

        if (!$disk->exists($path)) {
            return redirect()->route('pengaturan.backup.index')
                ->with('error', 'File backup tidak ditemukan');
        }

        // Log activity
        activity()
            ->causedBy(auth()->user())
            ->withProperties(['filename' => $filename])
            ->log('Backup downloaded');

        return $disk->download($path);
    }

    /**
     * Delete backup
     */
    public function destroy($filename)
    {
        $disk = Storage::disk(config('backup.backup.destination.disks')[0] ?? 'local');
        $backupName = config('backup.backup.name');
        $path = $backupName . '/' . $filename;

        if (!$disk->exists($path)) {
            return redirect()->route('pengaturan.backup.index')
                ->with('error', 'File backup tidak ditemukan');
        }

        $disk->delete($path);

        // Log activity
        activity()
            ->causedBy(auth()->user())
            ->withProperties(['filename' => $filename])
            ->log('Backup deleted');

        return redirect()->route('pengaturan.backup.index')
            ->with('success', 'Backup berhasil dihapus');
    }

    /**
     * Clean old backups
     */
    public function clean()
    {
        try {
            Artisan::call('backup:clean');
            $output = Artisan::output();

            // Log activity
            activity()
                ->causedBy(auth()->user())
                ->withProperties(['output' => $output])
                ->log('Old backups cleaned');

            return redirect()->route('pengaturan.backup.index')
                ->with('success', 'Backup lama berhasil dibersihkan');
        } catch (\Exception $e) {
            return redirect()->route('pengaturan.backup.index')
                ->with('error', 'Gagal membersihkan backup: ' . $e->getMessage());
        }
    }

    /**
     * Monitor backup health
     */
    public function monitor()
    {
        try {
            Artisan::call('backup:monitor');
            $output = Artisan::output();

            $statuses = BackupDestinationStatusFactory::createForMonitorConfig(
                config('backup.monitor_backups')
            );

            $results = [];
            foreach ($statuses as $status) {
                $results[] = [
                    'name' => $status->backupDestination()->backupName(),
                    'disk' => $status->backupDestination()->diskName(),
                    'healthy' => $status->isHealthy(),
                    'amount' => $status->backupDestination()->backups()->count(),
                    'newest' => $status->backupDestination()->newestBackup()
                        ? $status->backupDestination()->newestBackup()->date()->diffForHumans()
                        : 'No backups',
                    'used_storage' => $this->formatBytes($status->backupDestination()->usedStorage()),
                ];
            }

            return response()->json([
                'success' => true,
                'results' => $results,
                'output' => $output,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get backup statistics
     */
    protected function getBackupStats()
    {
        try {
            $backupDestination = BackupDestination::create(
                config('backup.backup.destination.disks')[0] ?? 'local',
                config('backup.backup.name')
            );

            $backups = $backupDestination->backups();
            $totalSize = 0;

            foreach ($backups as $backup) {
                $totalSize += $backup->sizeInBytes();
            }

            return [
                'count' => $backups->count(),
                'total_size' => $this->formatBytes($totalSize),
                'total_size_raw' => $totalSize,
                'newest' => $backups->count() > 0
                    ? $backupDestination->newestBackup()->date()->diffForHumans()
                    : 'Belum ada backup',
                'oldest' => $backups->count() > 0
                    ? $backupDestination->oldestBackup()->date()->diffForHumans()
                    : 'Belum ada backup',
            ];
        } catch (\Exception $e) {
            return [
                'count' => 0,
                'total_size' => '0 B',
                'total_size_raw' => 0,
                'newest' => 'Belum ada backup',
                'oldest' => 'Belum ada backup',
            ];
        }
    }

    /**
     * Format bytes to human readable
     */
    protected function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
    }

    /**
     * Restore backup (dangerous - implement with caution!)
     */
    public function restore(Request $request, $filename)
    {
        // This is a placeholder - restoration should be done manually
        // or with extreme caution to avoid data loss

        return redirect()->route('pengaturan.backup.index')
            ->with('warning', 'Restore harus dilakukan manual melalui command line untuk keamanan data');
    }
}
