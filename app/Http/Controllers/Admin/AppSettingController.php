<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateAppSettingsRequest;
use App\Models\AppSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AppSettingController extends Controller
{
    public function edit(): View
    {
        $settings = AppSetting::query()->orderBy('group')->orderBy('id')->get();

        return view('admin.settings.edit', [
            'settings' => $settings,
            'values' => AppSetting::allKeyed(),
        ]);
    }

    public function update(UpdateAppSettingsRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $keys = [
            'site_name' => ['group' => 'general', 'type' => 'string', 'label' => 'Nama Website'],
            'site_tagline' => ['group' => 'general', 'type' => 'string', 'label' => 'Tagline Platform'],
            'site_description' => ['group' => 'general', 'type' => 'text', 'label' => 'Deskripsi Platform'],
            'default_estimated_minutes' => ['group' => 'test', 'type' => 'integer', 'label' => 'Estimasi Waktu Tes Default (Menit)'],
            'contact_email' => ['group' => 'footer', 'type' => 'string', 'label' => 'Email Kontak'],
            'footer_text' => ['group' => 'footer', 'type' => 'text', 'label' => 'Informasi Footer'],
            'copyright_text' => ['group' => 'footer', 'type' => 'string', 'label' => 'Teks Hak Cipta'],
            'privacy_policy_content' => ['group' => 'legal', 'type' => 'text', 'label' => 'Kebijakan Privasi'],
            'instrument_disclaimer' => ['group' => 'legal', 'type' => 'text', 'label' => 'Catatan Keterbatasan Instrumen'],
        ];

        foreach ($keys as $key => $meta) {
            AppSetting::updateOrCreate(
                ['key' => $key],
                [
                    'value' => $data[$key] ?? '',
                    'group' => $meta['group'],
                    'type' => $meta['type'],
                    'label' => $meta['label'],
                ]
            );
        }

        if ($request->boolean('remove_logo')) {
            $oldLogo = AppSetting::getValue('site_logo');
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }
            AppSetting::updateOrCreate(
                ['key' => 'site_logo'],
                ['value' => '', 'group' => 'general', 'type' => 'image', 'label' => 'Logo Website']
            );
        } elseif ($request->hasFile('site_logo')) {
            $oldLogo = AppSetting::getValue('site_logo');
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }
            $path = $request->file('site_logo')->store('logos', 'public');
            AppSetting::updateOrCreate(
                ['key' => 'site_logo'],
                ['value' => $path, 'group' => 'general', 'type' => 'image', 'label' => 'Logo Website']
            );
        }

        AppSetting::clearCache();

        return back()->with('success', 'Pengaturan aplikasi berhasil diperbarui.');
    }
}
