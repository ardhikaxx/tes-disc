<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreDiscInterpretationRequest;
use App\Models\DiscDimension;
use App\Models\DiscInterpretation;
use App\Models\DiscPattern;
use App\Models\DiscTestVersion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DiscInterpretationController extends Controller
{
    public function index(Request $request): View
    {
        $query = DiscInterpretation::query()
            ->with(['dimension', 'pattern', 'version.test'])
            ->orderBy('interpretation_type')
            ->orderBy('disc_dimension_id')
            ->orderBy('disc_pattern_id')
            ->orderBy('id');

        if ($request->filled('type')) {
            $query->where('interpretation_type', $request->string('type')->toString());
        }

        if ($request->filled('dimension_id')) {
            $query->where('disc_dimension_id', $request->integer('dimension_id'));
        }

        $interpretations = $query->paginate(15)->withQueryString();
        $dimensions = DiscDimension::query()->orderBy('sort_order')->get();

        return view('admin.interpretations.index', [
            'interpretations' => $interpretations,
            'dimensions' => $dimensions,
        ]);
    }

    public function create(): View
    {
        return view('admin.interpretations.create', $this->formOptions());
    }

    public function store(StoreDiscInterpretationRequest $request): RedirectResponse
    {
        $data = $this->preparePayload($request);
        DiscInterpretation::create($data);

        return redirect()
            ->route('admin.interpretations.index')
            ->with('success', 'Konten interpretasi berhasil ditambahkan.');
    }

    public function edit(DiscInterpretation $interpretation): View
    {
        return view('admin.interpretations.edit', array_merge(
            ['interpretation' => $interpretation],
            $this->formOptions()
        ));
    }

    public function update(StoreDiscInterpretationRequest $request, DiscInterpretation $interpretation): RedirectResponse
    {
        $data = $this->preparePayload($request);
        $interpretation->update($data);

        return redirect()
            ->route('admin.interpretations.index')
            ->with('success', 'Konten interpretasi berhasil diperbarui.');
    }

    public function destroy(DiscInterpretation $interpretation): RedirectResponse
    {
        $interpretation->delete();

        return redirect()
            ->route('admin.interpretations.index')
            ->with('success', 'Konten interpretasi berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        return [
            'dimensions' => DiscDimension::query()->orderBy('sort_order')->get(),
            'patterns' => DiscPattern::query()->orderBy('priority')->get(),
            'versions' => DiscTestVersion::query()->with('test')->orderByDesc('id')->get(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function preparePayload(StoreDiscInterpretationRequest $request): array
    {
        $data = $request->validated();

        return [
            'disc_test_version_id' => $data['disc_test_version_id'] ?: null,
            'disc_dimension_id' => $data['interpretation_type'] === 'PATTERN' ? null : ($data['disc_dimension_id'] ?: null),
            'disc_pattern_id' => $data['interpretation_type'] === 'PATTERN' ? ($data['disc_pattern_id'] ?: null) : null,
            'interpretation_type' => $data['interpretation_type'],
            'score_band' => $data['score_band'] ?: null,
            'min_score' => $data['min_score'] !== null && $data['min_score'] !== '' ? (float) $data['min_score'] : null,
            'max_score' => $data['max_score'] !== null && $data['max_score'] !== '' ? (float) $data['max_score'] : null,
            'title' => $data['title'],
            'summary' => $data['summary'],
            'decision_making' => $data['decision_making'] ?: null,
            'communication_style' => $data['communication_style'] ?: null,
            'work_environment' => $data['work_environment'] ?: null,
            'strengths' => $this->splitLines($data['strengths_text'] ?? null),
            'challenges' => $this->splitLines($data['challenges_text'] ?? null),
            'development_advice' => $this->splitLines($data['development_advice_text'] ?? null),
            'source_reference' => $data['source_reference'] ?: null,
            'is_active' => $request->boolean('is_active', true),
        ];
    }

    /**
     * @return array<int, string>
     */
    private function splitLines(?string $text): array
    {
        if ($text === null || trim($text) === '') {
            return [];
        }

        return array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', $text) ?: []),
            static fn (string $line): bool => $line !== ''
        ));
    }
}
