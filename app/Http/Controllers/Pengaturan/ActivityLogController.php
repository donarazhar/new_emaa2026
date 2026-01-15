<?php

namespace App\Http\Controllers\Pengaturan;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    /**
     * Display activity logs
     */
    public function index(Request $request)
    {
        $query = Activity::with(['causer', 'subject'])
            ->orderBy('created_at', 'desc');

        // Filter by date range
        if ($request->has('date_from') && $request->date_from != '') {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to != '') {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Filter by user
        if ($request->has('user') && $request->user != '') {
            $query->where('causer_id', $request->user);
        }

        // Filter by event type
        if ($request->has('event') && $request->event != '') {
            $query->where('event', $request->event);
        }

        // Filter by model/subject type
        if ($request->has('subject_type') && $request->subject_type != '') {
            $query->where('subject_type', $request->subject_type);
        }

        // Search
        if ($request->has('search') && $request->search != '') {
            $query->where(function ($q) use ($request) {
                $q->where('description', 'like', '%' . $request->search . '%')
                    ->orWhere('log_name', 'like', '%' . $request->search . '%');
            });
        }

        $activities = $query->paginate(20);

        // Get filter options
        $users = \App\Models\User::select('id_user', 'nama_user')->get();
        $events = Activity::distinct()->pluck('event');
        $subjectTypes = Activity::distinct()->pluck('subject_type');

        return view('activity-logs.index', compact('activities', 'users', 'events', 'subjectTypes'));
    }

    /**
     * Show activity log detail
     */
    public function show($id)
    {
        $activity = Activity::with(['causer', 'subject'])->findOrFail($id);

        return view('activity-logs.show', compact('activity'));
    }

    /**
     * Delete activity log
     */
    public function destroy($id)
    {
        $activity = Activity::findOrFail($id);
        $activity->delete();

        return redirect()->route('activity-logs.index')
            ->with('success', 'Activity log berhasil dihapus');
    }

    /**
     * Clean old logs
     */
    public function clean(Request $request)
    {
        $days = $request->input('days', 30);

        $deleted = Activity::where('created_at', '<', Carbon::now()->subDays($days))
            ->delete();

        return redirect()->route('activity-logs.index')
            ->with('success', "Berhasil menghapus {$deleted} log lama (lebih dari {$days} hari)");
    }

    /**
     * Export activity logs
     */
    public function export(Request $request)
    {
        $query = Activity::with(['causer', 'subject'])
            ->orderBy('created_at', 'desc');

        // Apply same filters as index
        if ($request->has('date_from') && $request->date_from != '') {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to != '') {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->has('user') && $request->user != '') {
            $query->where('causer_id', $request->user);
        }

        if ($request->has('event') && $request->event != '') {
            $query->where('event', $request->event);
        }

        $activities = $query->get();

        // Generate CSV
        $filename = 'activity-logs-' . date('Y-m-d-His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($activities) {
            $file = fopen('php://output', 'w');

            // Header
            fputcsv($file, [
                'ID',
                'Tanggal',
                'User',
                'Event',
                'Subject Type',
                'Subject ID',
                'Description',
                'Properties',
            ]);

            // Data
            foreach ($activities as $activity) {
                fputcsv($file, [
                    $activity->id,
                    $activity->created_at->format('Y-m-d H:i:s'),
                    $activity->causer ? $activity->causer->name : 'System',
                    $activity->event,
                    $activity->subject_type,
                    $activity->subject_id,
                    $activity->description,
                    json_encode($activity->properties),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get statistics
     */
    public function statistics()
    {
        $stats = [
            'total' => Activity::count(),
            'today' => Activity::whereDate('created_at', Carbon::today())->count(),
            'week' => Activity::whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->count(),
            'month' => Activity::whereMonth('created_at', Carbon::now()->month)->count(),
            'by_event' => Activity::selectRaw('event, count(*) as count')
                ->groupBy('event')
                ->pluck('count', 'event'),
            'by_user' => Activity::with('causer')
                ->selectRaw('causer_id, count(*) as count')
                ->groupBy('causer_id')
                ->orderBy('count', 'desc')
                ->limit(10)
                ->get()
                ->mapWithKeys(function ($item) {
                    return [
                        $item->causer ? $item->causer->name : 'System' => $item->count
                    ];
                }),
        ];

        return response()->json($stats);
    }
}