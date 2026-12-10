<?php

namespace Database\Seeders;

use App\Enums\VersionStatus;
use App\Models\DiscDimension;
use App\Models\DiscItem;
use App\Models\DiscQuestionGroup;
use App\Models\DiscScoringRule;
use App\Models\DiscTest;
use App\Models\DiscTestVersion;
use Illuminate\Database\Seeder;

class DiscInstrumentSeeder extends Seeder
{
    /**
     * Seed the initial DISC instrument, its published version, the scoring
     * rule, and the 24 question groups (4 self-written statements each).
     *
     * All statements below were written for this application as development
     * content. They are NOT copied from any licensed instrument and have not
     * been psychometrically validated.
     */
    public function run(): void
    {
        $dimensions = DiscDimension::query()->pluck('id', 'code');

        if (count($dimensions) !== 4) {
            $this->command?->error('DiscDimensionSeeder must run before DiscInstrumentSeeder.');

            return;
        }

        $test = DiscTest::updateOrCreate(
            ['slug' => 'disc-insight-forced-choice'],
            [
                'title' => 'Tes Kepribadian DISC',
                'subtitle' => 'Asesmen Gaya Perilaku Forced Choice',
                'description' => 'Instrumen 24 kelompok pernyataan dengan metode Forced Choice: pilih satu pernyataan yang PALING menggambarkan diri Anda (P/MOST) dan satu yang PALING TIDAK menggambarkan diri Anda (K/LEAST).',
                'instructions_summary' => 'Jawab berdasarkan perilaku alami sehari-hari, bukan perilaku yang dianggap paling ideal.',
                'estimated_minutes' => 10,
                'is_active' => true,
                'is_public_default' => true,
                'require_email' => false,
            ]
        );

        $version = DiscTestVersion::updateOrCreate(
            [
                'disc_test_id' => $test->id,
                'version_number' => '1.0.0',
            ],
            [
                'algorithm_version' => 'tally-change-v1',
                'scoring_method' => 'most_least_tally',
                'expected_group_count' => 24,
                'items_per_group' => 4,
                'has_official_norms' => false,
                'instrument_source' => 'Bank pernyataan pengembangan mandiri (bukan instrumen tervalidasi); skor mentah MOST/LEAST/CHANGE tanpa tabel norma.',
                'notes' => 'Versi awal pengembangan. Pernyataan ditulis khusus untuk aplikasi ini.',
                'status' => VersionStatus::Published,
                'published_at' => now(),
            ]
        );

        DiscScoringRule::updateOrCreate(
            [
                'disc_test_version_id' => $version->id,
                'rule_key' => 'most_least_change_v1',
            ],
            [
                'rule_name' => 'Forced-Choice MOST/LEAST/CHANGE Tally',
                'scoring_mode' => 'most_least_change',
                'compute_change' => true,
                'use_conversion_table' => false,
                'most_weight' => 1.0,
                'least_weight' => 1.0,
                'tie_breaker_order' => ['D', 'I', 'S', 'C'],
                'source_reference' => 'Tally mentah internal: MOST = jumlah pilihan P per dimensi, LEAST = jumlah pilihan K per dimensi, CHANGE = MOST - LEAST. Tanpa tabel norma komersial.',
                'is_active' => true,
            ]
        );

        $test->update(['current_version_id' => $version->id]);

        if ($version->questionGroups()->exists()) {
            return;
        }

        foreach ($this->statements() as $index => $groupStatements) {
            $groupNumber = $index + 1;

            $group = DiscQuestionGroup::create([
                'disc_test_version_id' => $version->id,
                'group_number' => $groupNumber,
                'prompt_text' => 'Pilih satu pernyataan yang PALING menggambarkan diri Anda (P) dan satu yang PALING TIDAK menggambarkan diri Anda (K).',
                'is_active' => true,
                'sort_order' => $groupNumber,
            ]);

            foreach ($groupStatements as $order => [$code, $statement]) {
                DiscItem::create([
                    'disc_question_group_id' => $group->id,
                    'disc_dimension_id' => $dimensions[$code],
                    'least_dimension_id' => null,
                    'item_code' => sprintf('G%02d-%s', $groupNumber, $code),
                    'statement_text' => $statement,
                    'weight' => 1.0,
                    'sort_order' => $order + 1,
                    'is_active' => true,
                ]);
            }
        }
    }

    /**
     * 24 kelompok, masing-masing berisi satu pernyataan untuk D, I, S, dan C.
     *
     * @return array<int, array<int, array{0: string, 1: string}>>
     */
    private function statements(): array
    {
        return [
            [['D', 'Saya langsung mengambil keputusan ketika ada masalah yang harus segera diselesaikan.'], ['I', 'Saya mudah memulai percakapan dengan orang yang baru saya kenal.'], ['S', 'Saya lebih suka bekerja dengan ritme yang tenang dan teratur.'], ['C', 'Saya memeriksa ulang detail sebelum mengirim pekerjaan.']],
            [['D', 'Saya menyampaikan target secara jelas dan menuntut hasil yang terukur.'], ['I', 'Saya senang menjadi orang yang menghidupkan suasana rapat.'], ['S', 'Saya sabar mendengarkan rekan yang sedang kesulitan.'], ['C', 'Saya menyusun daftar periksa agar tidak ada langkah yang terlewat.']],
            [['D', 'Saya berani mengambil keputusan cepat saat tenggat waktu semakin ketat.'], ['I', 'Saya mudah meyakinkan orang lain tentang sebuah gagasan.'], ['S', 'Saya menjaga keharmonisan tim lebih dahulu daripada memaksakan pendapat.'], ['C', 'Saya menyukai data dan fakta yang akurat sebelum menyimpulkan sesuatu.']],
            [['D', 'Saya mengambil alih kepemimpinan ketika kelompok terasa buntu.'], ['I', 'Saya mengekspresikan antusiasme dengan cara yang menular ke orang lain.'], ['S', 'Saya konsisten menepati janji kepada rekan kerja.'], ['C', 'Saya bekerja mengikuti prosedur yang sudah terbukti benar.']],
            [['D', 'Saya tidak ragu mengkritik cara kerja yang menurut saya tidak efektif.'], ['I', 'Saya senang memuji keberhasilan orang lain di depan banyak orang.'], ['S', 'Saya memberi waktu kepada orang lain untuk menyesuaikan diri.'], ['C', 'Saya menemukan kesalahan kecil yang sering dilewatkan orang lain.']],
            [['D', 'Saya menetapkan standar tinggi bagi diri sendiri maupun anggota tim.'], ['I', 'Saya bercerita dengan gaya yang menarik perhatian pendengar.'], ['S', 'Saya tetap tenang ketika situasi kerja sedang sangat sibuk.'], ['C', 'Saya menghindari jalan pintas yang mengorbankan mutu hasil.']],
            [['D', 'Saya fokus pada hasil akhir ketika memutuskan sesuatu.'], ['I', 'Saya mudah menjalin relasi dengan berbagai jenis orang.'], ['S', 'Saya lebih memilih perubahan bertahap daripada perubahan mendadak.'], ['C', 'Saya mengecek kembali data penting sebelum dipakai dalam laporan.']],
            [['D', 'Saya langsung menuju inti masalah tanpa berputar-putar.'], ['I', 'Saya senang berbagi ide dalam diskusi kelompok.'], ['S', 'Saya menunggu semua pihak sepakat sebelum mengambil keputusan.'], ['C', 'Saya menyusun pekerjaan secara sistematis dari awal hingga akhir.']],
            [['D', 'Saya siap berdebat untuk membela keputusan yang saya anggap tepat.'], ['I', 'Saya mudah mencairkan suasana tegang dengan candaan.'], ['S', 'Saya mendukung keputusan tim meski berbeda dengan pendapat saya.'], ['C', 'Saya mematuhi aturan dan standar yang berlaku di organisasi.']],
            [['D', 'Saya mendorong tim untuk mencapai target yang lebih tinggi.'], ['I', 'Saya mudah memotivasi orang lain untuk ikut bertindak.'], ['S', 'Saya lebih suka menyelesaikan satu pekerjaan sebelum berpindah ke pekerjaan lain.'], ['C', 'Saya mencatat setiap perubahan agar dapat ditelusuri kembali.']],
            [['D', 'Saya cepat menentukan prioritas ketika banyak pekerjaan mendesak.'], ['I', 'Saya menikmati menjadi pusat perhatian dalam acara tim.'], ['S', 'Saya menjaga hubungan kerja jangka panjang dengan rekan.'], ['C', 'Saya menganalisis penyebab masalah sebelum menawarkan solusi.']],
            [['D', 'Saya mengambil tanggung jawab penuh atas hasil kerja tim saya.'], ['I', 'Saya menuliskan pesan yang mendorong orang lain bertindak.'], ['S', 'Saya bersedia membantu tugas rekan tanpa diminta lebih dulu.'], ['C', 'Saya memeriksa ketepatan angka dan dokumen berulang kali.']],
            [['D', 'Saya tidak menunda-nunda ketika keputusan memang harus diambil.'], ['I', 'Saya mudah mengingat nama dan detail tentang orang lain.'], ['S', 'Saya menyukai lingkungan kerja yang stabil dan dapat diprediksi.'], ['C', 'Saya menyiapkan rencana cadangan untuk mengantisipasi risiko.']],
            [['D', 'Saya menegaskan ekspektasi dengan jelas kepada anggota tim.'], ['I', 'Saya senang memperkenalkan gagasan baru kepada banyak orang.'], ['S', 'Saya sabar melatih anggota tim yang baru bergabung.'], ['C', 'Saya menyukai pekerjaan yang menuntut ketelitian tinggi.']],
            [['D', 'Saya mencari tantangan baru ketika pekerjaan terasa terlalu mudah.'], ['I', 'Saya menyampaikan gagasan dengan penuh energi.'], ['S', 'Saya memilih bertahan pada cara yang sudah terbukti berhasil.'], ['C', 'Saya mengikuti instruksi secara persis sesuai ketentuan.']],
            [['D', 'Saya mengambil keputusan sulit meski tidak disukai banyak orang.'], ['I', 'Saya mudah membangun kepercayaan lewat percakapan santai.'], ['S', 'Saya menenangkan orang lain ketika mereka merasa tertekan.'], ['C', 'Saya menemukan pola atau kesalahan di dalam data yang rumit.']],
            [['D', 'Saya langsung menyatakan ketidaksetujuan bila ada hal yang keliru.'], ['I', 'Saya senang memberikan apresiasi kepada rekan yang berprestasi.'], ['S', 'Saya menjaga ritme kerja yang konsisten setiap hari.'], ['C', 'Saya memisahkan fakta dari opini saat menganalisis situasi.']],
            [['D', 'Saya menetapkan tenggat waktu yang ketat agar pekerjaan selesai tepat waktu.'], ['I', 'Saya mudah menjadi orang pertama yang menyapa di ruangan baru.'], ['S', 'Saya lebih suka menghindari konflik yang tidak perlu.'], ['C', 'Saya menyusun dokumentasi yang rapi dan mudah ditemukan.']],
            [['D', 'Saya bersaing untuk mencapai hasil terbaik di antara rekan.'], ['I', 'Saya memengaruhi orang lain dengan cara berkomunikasi yang menarik.'], ['S', 'Saya mendengarkan dengan penuh perhatian sebelum menanggapi.'], ['C', 'Saya menolak hasil yang belum memenuhi standar mutu.']],
            [['D', 'Saya berani mengambil risiko selama tujuannya jelas.'], ['I', 'Saya menyemangati tim ketika motivasi mulai menurun.'], ['S', 'Saya menikmati membantu orang lain berkembang secara perlahan.'], ['C', 'Saya memverifikasi sumber informasi sebelum memakainya.']],
            [['D', 'Saya menyatakan tujuan dengan tegas sejak awal proyek.'], ['I', 'Saya senang berkolaborasi dengan banyak orang sekaligus.'], ['S', 'Saya mempertahankan suasana kerja yang damai.'], ['C', 'Saya mengatur jadwal dan urutan kerja secara detail.']],
            [['D', 'Saya cepat mengambil keputusan meski informasi yang tersedia terbatas.'], ['I', 'Saya mudah membangun semangat baru di dalam tim.'], ['S', 'Saya tetap dapat diandalkan meski tanpa pengawasan.'], ['C', 'Saya teliti membedakan mana yang penting dan mana yang sekadar detail.']],
            [['D', 'Saya menghadapi persaingan dengan energi dan keyakinan.'], ['I', 'Saya menikmati mempresentasikan ide di depan banyak orang.'], ['S', 'Saya memberikan dukungan tanpa menuntut banyak imbalan.'], ['C', 'Saya mematuhi prosedur keselamatan dan kebijakan perusahaan.']],
            [['D', 'Saya memutuskan arah proyek dengan cepat ketika kebutuhan berubah.'], ['I', 'Saya mudah mengajak orang lain ikut serta dalam kegiatan.'], ['S', 'Saya sabar menunggu hasil yang membutuhkan waktu panjang.'], ['C', 'Saya memeriksa konsistensi seluruh bagian dokumen sebelum final.']],
        ];
    }
}
