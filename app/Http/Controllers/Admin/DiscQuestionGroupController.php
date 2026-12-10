<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreDiscQuestionGroupRequest;
use App\Models\DiscDimension;
use App\Models\DiscQuestionGroup;
use App\Models\DiscTestVersion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DiscQuestionGroupController extends Controller
{
    public function index(DiscTestVersion $version): View
    {
        $version->load(['test']);

        $groups = $version->questionGroups()
            ->with(['items' => function ($query): void {
                $query->with(['dimension', 'leastDimension'])->orderBy('sort_order')->orderBy('id');
            }])
            ->orderBy('sort_order')
            ->orderBy('group_number')
            ->get();

        $dimensions = DiscDimension::query()->orderBy('sort_order')->get();

        return view('admin.groups.index', [
            'version' => $version,
            'groups' => $groups,
            'dimensions' => $dimensions,
            'isLocked' => $version->isLocked(),
        ]);
    }

    public function store(StoreDiscQuestionGroupRequest $request, DiscTestVersion $version): RedirectResponse
    {
        if ($version->isLocked()) {
            return back()->with('error', 'Versi tes ini sudah pernah dikerjakan peserta sehingga tidak dapat diubah. Kloning ke versi baru untuk mengedit bank soal.');
        }

        $data = $request->validated();

        DiscQuestionGroup::create([
            'disc_test_version_id' => $version->id,
            'group_number' => (int) $data['group_number'],
            'prompt_text' => $data['prompt_text'] ?? null,
            'sort_order' => (int) $data['sort_order'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', "Kelompok pertanyaan #{$data['group_number']} berhasil ditambahkan.");
    }

    public function update(StoreDiscQuestionGroupRequest $request, DiscTestVersion $version, DiscQuestionGroup $group): RedirectResponse
    {
        if ($group->disc_test_version_id !== $version->id) {
            abort(404);
        }

        if ($version->isLocked()) {
            return back()->with('error', 'Versi tes ini terkunci karena sudah memiliki sesi peserta.');
        }

        $data = $request->validated();

        $group->update([
            'group_number' => (int) $data['group_number'],
            'prompt_text' => $data['prompt_text'] ?? null,
            'sort_order' => (int) $data['sort_order'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', "Kelompok pertanyaan #{$group->group_number} berhasil diperbarui.");
    }

    public function destroy(DiscTestVersion $version, DiscQuestionGroup $group): RedirectResponse
    {
        if ($group->disc_test_version_id !== $version->id) {
            abort(404);
        }

        if ($version->isLocked()) {
            return back()->with('error', 'Versi tes ini terkunci karena sudah memiliki sesi peserta.');
        }

        $group->delete();

        return back()->with('success', "Kelompok pertanyaan #{$group->group_number} berhasil dihapus.");
    }

    public function reorder(Request $request, DiscTestVersion $version): RedirectResponse
    {
        if ($version->isLocked()) {
            return back()->with('error', 'Versi tes ini terkunci karena sudah memiliki sesi peserta.');
        }

        $validated = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer', 'exists:disc_question_groups,id'],
        ]);

        DB::transaction(function () use ($validated, $version): void {
            foreach (array_values($validated['order']) as $idx => $groupId) {
                DiscQuestionGroup::query()
                    ->where('id', $groupId)
                    ->where('disc_test_version_id', $version->id)
                    ->update([
                        'sort_order' => $idx + 1,
                        'group_number' => $idx + 1,
                    ]);
            }
        });

        return back()->with('success', 'Urutan kelompok pertanyaan berhasil diperbarui.');
    }
}
