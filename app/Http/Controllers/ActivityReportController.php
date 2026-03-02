<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ActivityReportController extends Controller
{
    public function index(Request $request)
    {
        // Ambil user_id dari query param atau default semua user
        $userId = $request->query('user_id');

        // 10 aktivitas terbaru
        $latestActivities = ActivityLog::with('user')
            ->when($userId, fn($q) => $q->where('user_id', $userId))
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        // Statistik khusus CREATE, UPDATE, DELETE (AMAN pakai LIKE)
        $actionStats = [
            'CREATE' => ActivityLog::where('created_at', '>=', now()->subMonth())
                ->where('action', 'like', '%create%')
                ->count(),

            'UPDATE' => ActivityLog::where('created_at', '>=', now()->subMonth())
                ->where('action', 'like', '%update%')
                ->count(),

            'DELETE' => ActivityLog::where('created_at', '>=', now()->subMonth())
                ->where(function ($query) {
                    $query->where('action', 'like', '%delete%')
                          ->orWhere('action', 'like', '%destroy%');
                })
                ->count(),
        ];

        // Aktivitas per tanggal dalam 1 bulan terakhir
        $oneMonthAgo = Carbon::now()->subDays(29)->startOfDay();

        $activitiesPerDate = ActivityLog::when($userId, fn($q) => $q->where('user_id', $userId))
            ->where('created_at', '>=', $oneMonthAgo)
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('count(*) as total')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date')
            ->toArray();

        return view('reports.user-activity', compact(
            'latestActivities',
            'actionStats',
            'activitiesPerDate'
        ));
    }
}