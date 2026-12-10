<?php

namespace Database\Seeders;

use App\Models\AppSetting;
use Illuminate\Database\Seeder;

class AppSettingSeeder extends Seeder
{
    /**
     * Seed the default application settings used across public pages.
     */
    public function run(): void
    {
        $settings = [
            [
                'key' => 'site_name',
                'value' => 'DISC Insight',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Nama Website',
            ],
            [
                'key' => 'site_tagline',
                'value' => 'Asesmen Gaya Perilaku DISC',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Tagline Platform',
            ],
            [
                'key' => 'site_description',
                'value' => 'Tes Kepribadian DISC membantu Anda memahami kecenderungan cara merespons tantangan, berinteraksi dengan orang lain, menjaga stabilitas kerja, dan mengelola standar ketelitian.',
                'type' => 'text',
                'group' => 'general',
                'label' => 'Deskripsi Platform',
            ],
            [
                'key' => 'default_estimated_minutes',
                'value' => '10',
                'type' => 'integer',
                'group' => 'test',
                'label' => 'Estimasi Waktu Tes Default (Menit)',
            ],
            [
                'key' => 'contact_email',
                'value' => 'kontak@discinsight.test',
                'type' => 'string',
                'group' => 'footer',
                'label' => 'Email Kontak',
            ],
            [
                'key' => 'footer_text',
                'value' => 'Platform asesmen gaya perilaku DISC berbasis metode Forced Choice untuk refleksi diri dan pengembangan komunikasi.',
                'type' => 'text',
                'group' => 'footer',
                'label' => 'Informasi Footer',
            ],
            [
                'key' => 'copyright_text',
                'value' => '© '.date('Y').' DISC Insight. Seluruh hak cipta dilindungi.',
                'type' => 'string',
                'group' => 'footer',
                'label' => 'Teks Hak Cipta',
            ],
            [
                'key' => 'privacy_policy_content',
                'value' => "Kami menjaga kerahasiaan data peserta tes DISC. Nama, email opsional, dan jawaban tes hanya digunakan untuk memproses sesi asesmen serta menampilkan hasil kepada peserta yang bersangkutan dan administrator yang berwenang.\n\nData yang dikumpulkan: nama lengkap, alamat email (jika diaktifkan oleh administrator), jawaban per kelompok pertanyaan, serta token sesi yang bersifat acak untuk menghubungkan progres pengerjaan.\n\nData tidak dipublikasikan dan tidak dibagikan kepada pihak ketiga. Peserta dapat meminta penghapusan data melalui email kontak yang tercantum di halaman ini.",
                'type' => 'text',
                'group' => 'legal',
                'label' => 'Kebijakan Privasi',
            ],
            [
                'key' => 'instrument_disclaimer',
                'value' => 'Hasil tes ini menggambarkan kecenderungan gaya perilaku berdasarkan respons Anda saat mengisi instrumen. Hasil ini tidak bersifat mutlak, dapat dipengaruhi oleh konteks peran maupun situasi saat pengisian, dan bukan merupakan diagnosis psikologis atau medis.',
                'type' => 'text',
                'group' => 'legal',
                'label' => 'Catatan Keterbatasan Instrumen',
            ],
        ];

        foreach ($settings as $setting) {
            AppSetting::updateOrCreate(['key' => $setting['key']], $setting);
        }

        AppSetting::clearCache();
    }
}
