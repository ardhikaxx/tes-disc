<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreDiscItemRequest;
use App\Models\DiscItem;
use App\Models\DiscQuestionGroup;
use App\Models\DiscTestVersion;
use Illuminate\Http\RedirectResponse;

class DiscItemController extends Controller
{
    public function store(StoreDiscItemRequest $request, DiscTestVersion $version): RedirectResponse
    {
        if ($version->isLocked()) {
            return back()->with('error', 'Versi tes ini sudah pernah dikerjakan peserta sehingga item tidak dapat ditambah.');
        }

        $data = $request->validated();
        $group = DiscQuestionGroup::query()
            ->where('id', $data['disc_question_group_id'])
            ->where('disc_test_version_id', $version->id)
            ->firstOrFail();

        DiscItem::create([
            'disc_question_group_id' => $group->id,
            'disc_dimension_id' => $data['disc_dimension_id'] ?? null,
            'least_dimension_id' => $data['least_dimension_id'] ?? null,
            'item_code' => $data['item_code'] ?? null,
            'statement_text' => $data['statement_text'],
            'weight' => (float) $data['weight'],
            'sort_order' => (int) $data['sort_order'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', "Pernyataan berhasil ditambahkan ke Kelompok #{$group->group_number}.");
    }

    public function update(StoreDiscItemRequest $request, DiscTestVersion $version, DiscItem $item): RedirectResponse
    {
        if ($version->isLocked()) {
            return back()->with('error', 'Versi tes ini terkunci karena sudah memiliki sesi peserta.');
        }

        $group = $item->questionGroup()->firstOrFail();
        if ($group->disc_test_version_id !== $version->id) {
            abort(404);
        }

        $data = $request->validated();
        $targetGroup = DiscQuestionGroup::query()
            ->where('id', $data['disc_question_group_id'])
            ->where('disc_test_version_id', $version->id)
            ->firstOrFail();

        $item->update([
            'disc_question_group_id' => $targetGroup->id,
            'disc_dimension_id' => $data['disc_dimension_id'] ?? null,
            'least_dimension_id' => $data['least_dimension_id'] ?? null,
            'item_code' => $data['item_code'] ?? null,
            'statement_text' => $data['statement_text'],
            'weight' => (float) $data['weight'],
            'sort_order' => (int) $data['sort_order'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Pernyataan berhasil diperbarui.');
    }

    public function destroy(DiscTestVersion $version, DiscItem $item): RedirectResponse
    {
        if ($version->isLocked()) {
            return back()->with('error', 'Versi tes ini terkunci karena sudah memiliki sesi peserta.');
        }

        $group = $item->questionGroup()->firstOrFail();
        if ($group->disc_test_version_id !== $version->id) {
            abort(404);
        }

        $item->delete();

        return back()->with('success', 'Pernyataan berhasil dihapus.');
    }
}
