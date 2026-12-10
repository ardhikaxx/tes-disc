<?php

namespace App\Http\Controllers\Admin;

use App\Enums\VersionStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreDiscTestRequest;
use App\Http\Requests\Admin\UpdateDiscTestRequest;
use App\Models\DiscPattern;
use App\Models\DiscScoringRule;
use App\Models\DiscTest;
use App\Models\DiscTestVersion;
use App\Services\DiscInstrumentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DiscTestController extends Controller
{
    public function __construct(
        private DiscInstrumentService $instrumentService
    ) {}

    public function index(): View
    {
        $tests = DiscTest::query()
            ->with(['currentVersion'])
            ->withCount(['versions', 'attempts'])
            ->orderByDesc('is_public_default')
            ->orderByDesc('id')
            ->paginate(12);

        return view('admin.tests.index', [
            'tests' => $tests,
        ]);
    }

    public function create(): View
    {
        return view('admin.tests.create');
    }

    public function store(StoreDiscTestRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $slug = $data['slug'] ?: Str::slug($data['title']);
        if (DiscTest::query()->where('slug', $slug)->exists()) {
            $slug .= '-'.Str::lower(Str::random(4));
        }

        $test = DB::transaction(function () use ($data, $slug, $request): DiscTest {
            $isDefault = (bool) ($request->boolean('is_public_default'));
            if ($isDefault) {
                DiscTest::query()->update(['is_public_default' => false]);
            }

            $test = DiscTest::create([
                'title' => $data['title'],
                'slug' => $slug,
                'subtitle' => $data['subtitle'] ?? null,
                'description' => $data['description'] ?? null,
                'instructions_summary' => $data['instructions_summary'] ?? null,
                'estimated_minutes' => (int) $data['estimated_minutes'],
                'is_active' => $request->boolean('is_active', true),
                'is_public_default' => $isDefault,
                'require_email' => $request->boolean('require_email'),
            ]);

            $version = DiscTestVersion::create([
                'disc_test_id' => $test->id,
                'version_number' => $data['version_number'],
                'algorithm_version' => 'tally-change-v1',
                'scoring_method' => 'most_least_tally',
                'expected_group_count' => (int) $data['expected_group_count'],
                'items_per_group' => (int) $data['items_per_group'],
                'has_official_norms' => false,
                'instrument_source' => $data['instrument_source'] ?? 'Instrumen Pengembangan Mandiri (Skor Mentah MOST/LEAST/CHANGE)',
                'status' => VersionStatus::Draft,
            ]);

            DiscScoringRule::create([
                'disc_test_version_id' => $version->id,
                'rule_key' => 'most_least_change_v1',
                'rule_name' => 'Forced-Choice MOST/LEAST/CHANGE Tally',
                'scoring_mode' => 'most_least_change',
                'compute_change' => true,
                'use_conversion_table' => false,
                'most_weight' => 1.0,
                'least_weight' => 1.0,
                'tie_breaker_order' => ['D', 'I', 'S', 'C'],
                'source_reference' => 'Skor mentah internal berbasis selisih pilihan MOST dan LEAST.',
                'is_active' => true,
            ]);

            return $test;
        });

        return redirect()
            ->route('admin.tests.show', $test)
            ->with('success', 'Instrumen tes DISC berhasil dibuat. Silakan tambahkan kelompok pertanyaan lalu publikasikan versinya.');
    }

    public function show(DiscTest $discTest): View
    {
        $discTest->load([
            'currentVersion',
            'versions' => fn ($q) => $q->withCount(['questionGroups', 'attempts'])->orderByDesc('id'),
        ]);

        return view('admin.tests.show', [
            'test' => $discTest,
        ]);
    }

    public function edit(DiscTest $discTest): View
    {
        return view('admin.tests.edit', [
            'test' => $discTest,
        ]);
    }

    public function update(UpdateDiscTestRequest $request, DiscTest $discTest): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($discTest, $data, $request): void {
            $isDefault = $request->boolean('is_public_default');
            if ($isDefault) {
                DiscTest::query()->where('id', '!=', $discTest->id)->update(['is_public_default' => false]);
            }

            $discTest->update([
                'title' => $data['title'],
                'slug' => $data['slug'],
                'subtitle' => $data['subtitle'] ?? null,
                'description' => $data['description'] ?? null,
                'instructions_summary' => $data['instructions_summary'] ?? null,
                'estimated_minutes' => (int) $data['estimated_minutes'],
                'is_active' => $request->boolean('is_active'),
                'is_public_default' => $isDefault,
                'require_email' => $request->boolean('require_email'),
            ]);
        });

        return redirect()
            ->route('admin.tests.show', $discTest)
            ->with('success', 'Informasi instrumen tes berhasil diperbarui.');
    }

    public function destroy(DiscTest $discTest): RedirectResponse
    {
        if ($discTest->attempts()->exists()) {
            $discTest->update(['is_active' => false, 'is_public_default' => false]);

            return redirect()
                ->route('admin.tests.index')
                ->with('info', 'Instrumen sudah memiliki riwayat peserta sehingga dinonaktifkan (bukan dihapus permanen) untuk menjaga integritas data hasil lama.');
        }

        $discTest->delete();

        return redirect()
            ->route('admin.tests.index')
            ->with('success', 'Instrumen tes berhasil dihapus.');
    }

    public function setDefault(DiscTest $discTest): RedirectResponse
    {
        $this->instrumentService->setPublicDefaultTest($discTest);

        return back()->with('success', "Instrumen \"{$discTest->title}\" dijadikan tes default pada halaman publik.");
    }

    public function cloneVersion(Request $request, DiscTestVersion $version): RedirectResponse
    {
        $validated = $request->validate([
            'version_number' => ['required', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'version_number.required' => 'Nomor versi baru wajib diisi.',
        ]);

        try {
            $cloned = $this->instrumentService->cloneVersion(
                $version,
                trim($validated['version_number']),
                $validated['notes'] ?? null
            );
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return redirect()
            ->route('admin.versions.groups.index', $cloned)
            ->with('success', "Versi {$cloned->version_number} berhasil dikloning dari versi {$version->version_number}.");
    }

    public function publishVersion(DiscTestVersion $version): RedirectResponse
    {
        try {
            $this->instrumentService->publishVersion($version);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->with('error', collect($e->errors())->flatten()->first());
        }

        return back()->with('success', "Versi {$version->version_number} berhasil dipublikasikan dan menjadi versi aktif.");
    }

    public function showScoring(DiscTestVersion $version): View
    {
        $version->load(['test', 'scoringRules', 'conversionTables.dimension', 'patterns']);
        $globalPatterns = DiscPattern::query()->whereNull('disc_test_version_id')->orderBy('priority')->get();

        return view('admin.tests.scoring', [
            'version' => $version,
            'rule' => $version->scoringRules->first(),
            'globalPatterns' => $globalPatterns,
        ]);
    }

    public function updateScoring(Request $request, DiscTestVersion $version): RedirectResponse
    {
        if ($version->isLocked()) {
            return back()->with('error', 'Versi ini sudah digunakan peserta sehingga aturan penilaiannya terkunci. Kloning ke versi baru terlebih dahulu.');
        }

        $validated = $request->validate([
            'expected_group_count' => ['required', 'integer', 'min:1', 'max:100'],
            'items_per_group' => ['required', 'integer', 'min:2', 'max:8'],
            'algorithm_version' => ['required', 'string', 'max:50'],
            'instrument_source' => ['nullable', 'string', 'max:255'],
            'rule_name' => ['required', 'string', 'max:150'],
            'compute_change' => ['nullable', 'boolean'],
            'most_weight' => ['required', 'numeric', 'min:0.1', 'max:10'],
            'least_weight' => ['required', 'numeric', 'min:0.1', 'max:10'],
            'source_reference' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($version, $validated, $request): void {
            $version->update([
                'expected_group_count' => (int) $validated['expected_group_count'],
                'items_per_group' => (int) $validated['items_per_group'],
                'algorithm_version' => $validated['algorithm_version'],
                'instrument_source' => $validated['instrument_source'] ?? $version->instrument_source,
            ]);

            DiscScoringRule::updateOrCreate(
                [
                    'disc_test_version_id' => $version->id,
                    'rule_key' => 'most_least_change_v1',
                ],
                [
                    'rule_name' => $validated['rule_name'],
                    'scoring_mode' => $request->boolean('compute_change') ? 'most_least_change' : 'most_least_separate',
                    'compute_change' => $request->boolean('compute_change'),
                    'most_weight' => (float) $validated['most_weight'],
                    'least_weight' => (float) $validated['least_weight'],
                    'tie_breaker_order' => ['D', 'I', 'S', 'C'],
                    'source_reference' => $validated['source_reference'] ?? null,
                    'is_active' => true,
                ]
            );
        });

        return back()->with('success', 'Konfigurasi jumlah kelompok dan aturan penilaian versi berhasil disimpan.');
    }
}
