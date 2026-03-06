<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ActivityLog;

class ActivityReportController extends Controller
{
    public function index(Request $request)
    {
        date_default_timezone_set('Asia/Jakarta');
        $userId = $request->query('user_id');

        // 10 aktivitas terbaru
        $latestActivities = ActivityLog::with('user')
            ->when($userId, fn($q) => $q->where('user_id', $userId))
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        // Statistik 1 bulan terakhir
        $oneMonthAgo = now()->subDays(29)->startOfDay();

        $actionStats = [
            'CREATE' => ActivityLog::where('created_at', '>=', $oneMonthAgo)
                ->where('action', 'like', '%create%')
                ->count(),

            'UPDATE' => ActivityLog::where('created_at', '>=', $oneMonthAgo)
                ->where('action', 'like', '%update%')
                ->count(),

            'DELETE' => ActivityLog::where('created_at', '>=', $oneMonthAgo)
                ->where(function ($query) {
                    $query->where('action', 'like', '%delete%')
                          ->orWhere('action', 'like', '%destroy%');
                })
                ->count(),
        ];

        // Aktivitas per tanggal (tanpa CONVERT_TZ)
        $activitiesPerDate = ActivityLog::when($userId, fn($q) => $q->where('user_id', $userId))
            ->where('created_at', '>=', $oneMonthAgo)
            ->get()
            ->groupBy(function ($item) {
                return $item->created_at->format('d-m-Y');
            })
            ->map(function ($group) {
                return $group->count();
            })
            ->toArray();

        return view('reports.user-activity', compact(
            'latestActivities',
            'actionStats',
            'activitiesPerDate'
        ));
    }
}