<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AttemptStatus;
use App\Enums\VersionStatus;
use App\Http\Controllers\Controller;
use App\Models\DiscAttempt;
use App\Models\DiscResult;
use App\Models\DiscTest;
use App\Models\DiscTestVersion;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalAttempts = DiscAttempt::query()->count();
        $completedAttempts = DiscAttempt::query()->where('status', AttemptStatus::Completed->value)->count();
        $inProgressAttempts = DiscAttempt::query()->where('status', AttemptStatus::InProgress->value)->count();
        $activeTestsCount = DiscTest::query()->where('is_active', true)->count();
        $publishedVersionsCount = DiscTestVersion::query()->where('status', VersionStatus::Published->value)->count();

        $days = 14;
        $startDate = now()->subDays($days - 1)->startOfDay();

        $dailyRows = DiscAttempt::query()
            ->select(DB::raw('DATE(started_at) as activity_date'), DB::raw('COUNT(*) as total'))
            ->where('started_at', '>=', $startDate)
            ->groupBy('activity_date')
            ->orderBy('activity_date')
            ->pluck('total', 'activity_date');

        $activityLabels = [];
        $activityCounts = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $key = $date->format('Y-m-d');
            $activityLabels[] = $date->translatedFormat('d M');
            $activityCounts[] = (int) ($dailyRows[$key] ?? 0);
        }

        $profileDistribution = DiscResult::query()
            ->select('dominant_profile', DB::raw('COUNT(*) as total'))
            ->whereNotNull('dominant_profile')
            ->groupBy('dominant_profile')
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        $recentAttempts = DiscAttempt::query()
            ->with(['test', 'result'])
            ->orderByDesc('started_at')
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        return view('admin.dashboard', [
            'stats' => [
                'total_attempts' => $totalAttempts,
                'completed_attempts' => $completedAttempts,
                'in_progress_attempts' => $inProgressAttempts,
                'active_tests' => $activeTestsCount,
                'published_versions' => $publishedVersionsCount,
            ],
            'activityLabels' => $activityLabels,
            'activityCounts' => $activityCounts,
            'profileDistribution' => $profileDistribution,
            'recentAttempts' => $recentAttempts,
        ]);
    }
}
