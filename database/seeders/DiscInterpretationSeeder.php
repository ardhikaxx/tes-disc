<?php

namespace Database\Seeders;

use App\Models\DiscDimension;
use App\Models\DiscInterpretation;
use App\Models\DiscPattern;
use Illuminate\Database\Seeder;

class DiscInterpretationSeeder extends Seeder
{
    /**
     * Seed the interpretation content shown on the result page.
     *
     * Content is written for this application as development material and is
     * intentionally phrased as tendencies, not absolute claims.
     */
    public function run(): void
    {
        $dimensions = DiscDimension::query()->pluck('id', 'code');

        foreach ($this->dimensionContent() as $code => $content) {
            if (! isset($dimensions[$code])) {
                continue;
            }

            DiscInterpretation::updateOrCreate(
                [
                    'interpretation_type' => 'DIMENSION',
                    'disc_dimension_id' => $dimensions[$code],
                    'disc_pattern_id' => null,
                    'disc_test_version_id' => null,
                    'score_band' => null,
                ],
                array_merge($content, [
                    'min_score' => null,
                    'max_score' => null,
                    'source_reference' => 'Konten interpretasi pengembangan mandiri; bukan hasil validasi psikometrik.',
                    'is_active' => true,
                ])
            );
        }

        $patterns = DiscPattern::query()->whereNull('disc_test_version_id')->pluck('id', 'code');

        foreach ($this->patternContent() as $code => $content) {
            if (! isset($patterns[$code])) {
                continue;
            }

            DiscInterpretation::updateOrCreate(
                [
                    'interpretation_type' => 'PATTERN',
                    'disc_pattern_id' => $patterns[$code],
                    'disc_dimension_id' => null,
                    'disc_test_version_id' => null,
                    'score_band' => null,
                ],
                array_merge($content, [
                    'min_score' => null,
                    'max_score' => null,
                    'source_reference' => 'Konten interpretasi pengembangan mandiri; bukan hasil validasi psikometrik.',
                    'is_active' => true,
                ])
            );
        }
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function dimensionContent(): array
    {
        return [
            'D' => [
                'title' => 'Kecenderungan Dominance',
                'summary' => 'Anda cenderung menghadapi situasi dengan sikap tegas, cepat menentukan arah, dan fokus pada hasil yang ingin dicapai. Dalam banyak situasi, Anda lebih nyaman mengambil peran pengambil keputusan daripada menunggu arahan.',
                'decision_making' => 'Cenderung memutuskan dengan cepat, memilih jalur yang paling langsung menuju target, dan tidak nyaman berlama-lama dalam pembahasan yang dianggap tidak menghasilkan keputusan.',
                'communication_style' => 'Berbicara langsung ke inti, ringkas, dan berorientasi pada langkah berikutnya. Anda dapat terdengar tegas sehingga perlu memastikan nada tetap terbuka agar pesan tidak disalahpahami.',
                'work_environment' => 'Lingkungan yang memberi ruang untuk mengambil keputusan, memiliki target yang jelas, dan menghargai kecepatan bertindak.',
                'strengths' => ['Cepat menentukan prioritas saat situasi mendesak', 'Berani mengambil keputusan yang tidak populer', 'Mendorong tim untuk mengejar hasil yang terukur', 'Mengambil inisiatif ketika tidak ada arahan'],
                'challenges' => ['Dapat terlalu cepat menutup diskusi yang masih perlu dieksplorasi', 'Kurang sabar pada proses yang berjalan pelan', 'Risiko terdengar terlalu langsung saat memberi masukan'],
                'development_advice' => ['Sisakan waktu untuk mendengarkan sudut pandang yang berbeda sebelum memutuskan', 'Sampaikan ekspektasi secara spesifik agar tim memahami standar hasil', 'Perhatikan rekan yang membutuhkan penyesuaian waktu saat menghadapi perubahan'],
            ],
            'I' => [
                'title' => 'Kecenderungan Influence',
                'summary' => 'Anda cenderung menghidupkan interaksi sosial, menyampaikan gagasan dengan antusiasme, dan mudah membangun kedekatan dengan orang lain. Energi Anda sering menjadi perekat suasana dalam tim.',
                'decision_making' => 'Cenderung mempertimbangkan bagaimana keputusan diterima oleh orang lain, memilih opsi yang menjaga semangat kolektif, dan nyaman mengambil risiko sosial untuk gagasan yang diyakini.',
                'communication_style' => 'Ekspresif, hangat, dan persuasif. Anda pandai membuka percakapan serta menyesuaikan pesan agar mudah diterima berbagai kalangan.',
                'work_environment' => 'Lingkungan kolaboratif dengan ruang untuk berbagi ide, berinteraksi dengan banyak pihak, dan mendapat apresiasi atas kontribusi.',
                'strengths' => ['Membangun kepercayaan dengan cepat', 'Menghidupkan diskusi yang mulai sepi', 'Mampu menyampaikan gagasan kompleks dengan menarik', 'Memberi dorongan semangat saat beban kerja tinggi'],
                'challenges' => ['Dapat terlalu banyak menjanjikan hal yang sulit dipenuhi', 'Kurang teliti pada detail administratif dan teknis', 'Rentan beralih fokus saat pekerjaan terasa rutin'],
                'development_advice' => ['Dedikasikan waktu khusus untuk menuntaskan detail sebelum memulai hal baru', 'Periksa ulang komitmen yang Anda berikan kepada orang lain', 'Latih mendengarkan tanpa langsung menawarkan solusi'],
            ],
            'S' => [
                'title' => 'Kecenderungan Steadiness',
                'summary' => 'Anda cenderung menjaga stabilitas, kesabaran, dan kerja sama. Anda membangun kepercayaan lewat konsistensi dan nyaman mendukung orang lain dalam jangka waktu yang panjang.',
                'decision_making' => 'Cenderung mempertimbangkan dampak keputusan pada orang dan proses jangka panjang, memilih perubahan yang bertahap, dan menghindari keputusan yang memaksa pihak lain terlalu cepat.',
                'communication_style' => 'Tenang, mendengarkan, dan menjaga keharmonisan. Anda jarang memaksakan pendapat dan lebih suka membangun kesepakatan bersama.',
                'work_environment' => 'Lingkungan yang stabil, dapat diprediksi, dengan hubungan kerja yang saling mendukung dan beban yang terbagi secara wajar.',
                'strengths' => ['Konsisten menyelesaikan komitmen', 'Menjadi pendengar yang dapat dipercaya', 'Menjaga suasana tim tetap tenang saat tekanan', 'Mendampingi rekan yang sedang belajar'],
                'challenges' => ['Cenderung menunda penyampaian ketidaksetujuan', 'Berat hati meninggalkan cara yang sudah nyaman meski sudah tidak efektif', 'Dapat menumpuk beban sendiri agar tidak mengganggu orang lain'],
                'development_advice' => ['Sampaikan keberatan lebih awal sebelum akumulasinya menjadi masalah', 'Uji ulang kebiasaan kerja secara berkala terhadap kebutuhan saat ini', 'Tetapkan batasan yang sehat ketika permintaan bertambah'],
            ],
            'C' => [
                'title' => 'Kecenderungan Conscientiousness',
                'summary' => 'Anda cenderung bekerja dengan ketelitian, mengikuti standar, dan menyukai informasi yang terverifikasi. Anda merasa nyaman ketika proses dan hasil dapat dipertanggungjawabkan.',
                'decision_making' => 'Cenderung mengumpulkan data dan membandingkan opsi secara sistematis sebelum memutuskan, serta menghindari keputusan yang tidak berbasis fakta.',
                'communication_style' => 'Terstruktur, spesifik, dan berbasis penjelasan. Anda menyukai detail yang jelas serta tidak nyaman dengan klaim yang tidak didukung bukti.',
                'work_environment' => 'Lingkungan dengan standar mutu yang jelas, akses ke data yang lengkap, serta ruang untuk bekerja teliti tanpa gangguan berlebihan.',
                'strengths' => ['Menemukan kesalahan yang sering terlewat', 'Menjaga konsistensi mutu hasil kerja', 'Menyusun proses yang dapat diulang dan ditelusuri', 'Berpikir analitis pada masalah yang rumit'],
                'challenges' => ['Dapat terlalu lama menimbang sebelum bertindak', 'Risiko perfeksionisme yang menunda penyelesaian', 'Kurang nyaman dengan perubahan mendadak tanpa penjelasan'],
                'development_advice' => ['Tetapkan tenggat analisis agar pertimbangan tidak berkepanjangan', 'Pahami bahwa sebagian keputusan cukup diambil dengan informasi terbatas', 'Minta klarifikasi konteks perubahan agar lebih cepat menyesuaikan diri'],
            ],
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function patternContent(): array
    {
        $generic = [
            'strengths' => [], 'challenges' => [], 'development_advice' => [],
        ];

        return [
            'D-I' => [
                'title' => 'Pola Dominance-Influence',
                'summary' => 'Kombinasi ini menggabungkan ketegasan menghasilkan dengan kemampuan mempengaruhi orang lain. Anda cenderung menetapkan arah sekaligus mengajak orang lain menyertainya.',
                'decision_making' => 'Cepat memutuskan dan mampu menjual gagasan tersebut kepada orang lain.',
                'communication_style' => 'Langsung namun ekspresif, dengan energi yang membuat pesan mudah diikuti.',
                'work_environment' => 'Peran yang menuntut target jelas sekaligus kerja sama lintas pihak.',
                'strengths' => ['Menggerakkan tim menuju hasil dalam waktu singkat', 'Meyakinkan orang lain saat perubahan diperlukan', 'Mengambil inisiatif di situasi yang tidak pasti'],
                'challenges' => ['Dapat kurang memberi ruang pada proses detail', 'Risiko terlalu cepat menekan opini yang berbeda'],
                'development_advice' => ['Libatkan pihak yang berbeda pendapat sebelum keputusan final', 'Sisakan waktu verifikasi detail sebelum eksekusi'],
            ] + $generic,
            'D-S' => [
                'title' => 'Pola Dominance-Steadiness',
                'summary' => 'Anda menggabungkan dorongan hasil dengan kesabaran menjaga hubungan. Umumnya Anda tegas dalam target namun tetap memperhatikan kesiapan orang di sekitar.',
                'decision_making' => 'Memutuskan dengan arah yang jelas sambil mempertimbangkan kesiapan tim.',
                'communication_style' => 'Tegas namun tidak terburu-buru, cenderung menjaga nada tetap stabil.',
                'work_environment' => 'Lingkungan dengan target yang jelas namun ritme kerja yang berkelanjutan.',
                'strengths' => ['Mengejar hasil tanpa mengabaikan orang', 'Stabil di bawah tekanan', 'Dapat dipercaya menjalankan komitmen jangka panjang'],
                'challenges' => ['Dapat menahan masukan terlalu lama demi menjaga kedamaian', 'Berat meninggalkan kebiasaan yang sudah tidak efektif'],
                'development_advice' => ['Sampaikan keberatan lebih awal', 'Beri sinyal perubahan secara bertahap agar tim siap'],
            ] + $generic,
            'D-C' => [
                'title' => 'Pola Dominance-Conscientiousness',
                'summary' => 'Kombinasi ini menyeimbangkan kecepatan mengejar hasil dengan tuntutan mutu. Anda ingin menang sekaligus ingin hasilnya benar.',
                'decision_making' => 'Cepat memutuskan namun tetap berpegang pada data dan standar yang berlaku.',
                'communication_style' => 'Spesifik, langsung, dan menekankan akurasi informasi.',
                'work_environment' => 'Peran dengan target tinggi sekaligus standar mutu yang ketat.',
                'strengths' => ['Menghasilkan kerja cepat namun tetap terkontrol', 'Menegakkan standar tanpa banyak pembicaraan', 'Analitis pada masalah yang menuntut ketepatan'],
                'challenges' => ['Dapat terlalu keras pada diri sendiri dan tim', 'Kurang fleksibel ketika prioritas berubah mendadak'],
                'development_advice' => ['Pilih pertempuran mana yang layak diperjuangkan', 'Sisakan ruang percobaan untuk pendekatan baru'],
            ] + $generic,
            'I-S' => [
                'title' => 'Pola Influence-Steadiness',
                'summary' => 'Anda hangat dalam berinteraksi sekaligus sabar dalam menjaga hubungan. Profil ini cenderung menjadi pendukung kuat suasana tim yang sehat.',
                'decision_making' => 'Memilih opsi yang dapat diterima banyak pihak dan menjaga kerja sama.',
                'communication_style' => 'Ramah, suportif, dan mudah didekati.',
                'work_environment' => 'Lingkungan manusiawi dengan interaksi rutin dan dukungan tim.',
                'strengths' => ['Membangun ikatan tim yang kuat', 'Menjadi penengah yang menenangkan', 'Mendorong rekan berkembang dengan sabar'],
                'challenges' => ['Kurang nyaman menyampaikan kritik tegas', 'Dapat menghindari keputusan sulit demi kedamaian'],
                'development_advice' => ['Latih penyampaian umpan balik yang spesifik', 'Pisahkan hubungan pribadi dari evaluasi kinerja'],
            ] + $generic,
            'I-C' => [
                'title' => 'Pola Influence-Conscientiousness',
                'summary' => 'Anda menggabungkan kemampuan berkomunikasi dengan ketelitian bekerja. Gagasan Anda umumnya disampaikan dengan penjelasan yang terstruktur.',
                'decision_making' => 'Memilih opsi yang dapat dijelaskan dengan alasan yang logis namun tetap dapat diterima orang lain.',
                'communication_style' => 'Menarik namun berbasis detail dan fakta.',
                'work_environment' => 'Peran yang menuntut presentasi baik sekaligus akurasi data.',
                'strengths' => ['Menjelaskan hal teknis dengan mudah dipahami', 'Menjaga mutu komunikasi dan hasil kerja', 'Meyakinkan lewat argumen yang terukur'],
                'challenges' => ['Dapat terlalu lama menyempurnakan penyampaian', 'Rentan menimbang terlalu banyak opsi'],
                'development_advice' => ['Tetapkan standar "cukup baik" untuk pekerjaan non-kritis', 'Praktikkan menyampaikan pesan singkat lebih dulu'],
            ] + $generic,
            'S-C' => [
                'title' => 'Pola Steadiness-Conscientiousness',
                'summary' => 'Anda menggabungkan konsistensi dengan ketelitian. Umumnya dipercaya menyelesaikan pekerjaan yang menuntut kesabaran dan ketepatan.',
                'decision_making' => 'Mempertimbangkan data dan dampak jangka panjang sebelum memutuskan.',
                'communication_style' => 'Tenang, runtut, dan berhati-hati dalam menyampaikan informasi.',
                'work_environment' => 'Lingkungan terstruktur dengan ruang kerja yang fokus dan bebas gangguan.',
                'strengths' => ['Menjaga mutu secara konsisten', 'Dapat diandalkan pada pekerjaan detail', 'Bekerja rapi tanpa banyak pengawasan'],
                'challenges' => ['Dapat terlalu lama menyempurnakan hasil', 'Kurang nyaman mengambil keputusan cepat tanpa data lengkap'],
                'development_advice' => ['Tetapkan tenggat untuk tahap penyempurnaan', 'Biasakan mengambil keputusan pada informasi yang cukup'],
            ] + $generic,
            'BALANCED' => [
                'title' => 'Pola Kecenderungan Seimbang',
                'summary' => 'Selisih skor antar dimensi Anda relatif kecil, sehingga tidak ada satu dimensi yang menonjol secara kuat. Gaya Anda tampaknya menyesuaikan diri dengan tuntutan situasi.',
                'decision_making' => 'Cenderung menyesuaikan pendekatan dengan konteks, memilih metode yang paling sesuai dengan keadaan.',
                'communication_style' => 'Fleksibel dan mampu beralih gaya sesuai lawan bicara.',
                'work_environment' => 'Lingkungan yang menuntut adaptabilitas dan peran yang beragam.',
                'strengths' => ['Mudah berkolaborasi dengan berbagai tipe orang', 'Menyesuaikan diri cepat pada perubahan peran', 'Menjaga keseimbangan antara hasil dan hubungan'],
                'challenges' => ['Dapat terlihat kurang memiliki ciri khas yang kuat', 'Berisiko menunda pilihan gaya karena terlalu menimbang'],
                'development_advice' => ['Kenali situasi ketika satu dimensi memang dibutuhkan lebih dominan', 'Sampaikan preferensi kerja Anda secara eksplisit kepada tim'],
            ] + $generic,
            'D' => [
                'title' => 'Profil Dominance yang Menonjol',
                'summary' => 'Dimensi D menjadi kecenderungan terkuat Anda: tegas, cepat, dan berorientasi hasil.',
                'decision_making' => 'Cepat menentukan pilihan dan berani mengambil risiko yang terukur.',
                'communication_style' => 'Langsung, ringkas, dan fokus pada solusi.',
                'work_environment' => 'Peran dengan otoritas mengambil keputusan dan target yang jelas.',
                'strengths' => ['Cepat bertindak', 'Berani mengambil tanggung jawab', 'Mendorong pencapaian target'],
                'challenges' => ['Dapat terlalu cepat pada proses diskusi', 'Kurang sabar pada detail'],
                'development_advice' => ['Libatkan pihak lain sebelum keputusan final', 'Alokasikan waktu verifikasi detail'],
            ] + $generic,
            'I' => [
                'title' => 'Profil Influence yang Menonjol',
                'summary' => 'Dimensi I menjadi kecenderungan terkuat Anda: antusias, komunikatif, dan mudah membangun hubungan.',
                'decision_making' => 'Mempertimbangkan penerimaan sosial dan semangat kolektif.',
                'communication_style' => 'Ekspresif dan persuasif.',
                'work_environment' => 'Peran dengan interaksi sosial yang tinggi dan ruang berbagi ide.',
                'strengths' => ['Membangun kepercayaan cepat', 'Menghidupkan diskusi', 'Menginspirasi orang lain'],
                'challenges' => ['Kurang teliti pada detail', 'Rentan beralih fokus'],
                'development_advice' => ['Tuntaskan detail sebelum memulai hal baru', 'Periksa ulang komitmen yang diberikan'],
            ] + $generic,
            'S' => [
                'title' => 'Profil Steadiness yang Menonjol',
                'summary' => 'Dimensi S menjadi kecenderungan terkuat Anda: sabar, konsisten, dan suportif.',
                'decision_making' => 'Mempertimbangkan kesiapan orang dan keberlanjutan hubungan.',
                'communication_style' => 'Tenang, mendengarkan, dan menjaga keharmonisan.',
                'work_environment' => 'Lingkungan stabil dengan hubungan kerja yang saling mendukung.',
                'strengths' => ['Konsisten pada komitmen', 'Pendengar yang dapat dipercaya', 'Menjaga suasana tetap tenang'],
                'challenges' => ['Menunda penyampaian ketidaksetujuan', 'Berat meninggalkan zona nyaman'],
                'development_advice' => ['Sampaikan keberatan lebih awal', 'Evaluasi kebiasaan kerja secara berkala'],
            ] + $generic,
            'C' => [
                'title' => 'Profil Conscientiousness yang Menonjol',
                'summary' => 'Dimensi C menjadi kecenderungan terkuat Anda: teliti, analitis, dan berpegang pada standar.',
                'decision_making' => 'Berbasis data dan pertimbangan sistematis.',
                'communication_style' => 'Terstruktur, spesifik, dan berbasis penjelasan.',
                'work_environment' => 'Lingkungan dengan standar mutu jelas dan akses ke data lengkap.',
                'strengths' => ['Menemukan kesalahan detail', 'Menjaga konsistensi mutu', 'Berpikir analitis'],
                'challenges' => ['Terlalu lama menimbang', 'Perfeksionisme yang menunda selesai'],
                'development_advice' => ['Tetapkan tenggat analisis', 'Ambil keputusan pada informasi yang cukup'],
            ] + $generic,
        ];
    }
}
