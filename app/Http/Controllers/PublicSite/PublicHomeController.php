<?php

namespace App\Http\Controllers\PublicSite;

use App\Enums\VersionStatus;
use App\Http\Controllers\Controller;
use App\Models\DiscDimension;
use App\Models\DiscTest;
use Illuminate\View\View;

class PublicHomeController extends Controller
{
    public function index(): View
    {
        $dimensions = DiscDimension::query()
            ->orderBy('sort_order')
            ->get();

        $activeTests = DiscTest::query()
            ->active()
            ->whereHas('versions', fn ($q) => $q->where('status', VersionStatus::Published->value))
            ->with(['currentVersion'])
            ->orderByDesc('is_public_default')
            ->orderBy('id')
            ->get();

        $featuredTest = $activeTests->first();

        return view('public.home', [
            'dimensions' => $dimensions,
            'featuredTest' => $featuredTest,
            'activeTests' => $activeTests,
        ]);
    }

    public function privacy(): View
    {
        return view('public.privacy');
    }
}
