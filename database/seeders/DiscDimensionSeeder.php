<?php

namespace Database\Seeders;

use App\Models\DiscDimension;
use Illuminate\Database\Seeder;

class DiscDimensionSeeder extends Seeder
{
    /**
     * Seed the four DISC dimensions with their identity colors.
     */
    public function run(): void
    {
        $dimensions = [
            [
                'code' => 'D',
                'name' => 'Dominance',
                'tagline' => 'Tegas, cepat, dan berorientasi hasil',
                'color_hex' => '#DC2626',
                'bg_soft_hex' => '#FEF2F2',
                'description' => 'Menggambarkan kecenderungan ketegasan, orientasi hasil, pengambilan keputusan cepat, serta cara menghadapi tantangan dan persaingan.',
                'sort_order' => 1,
            ],
            [
                'code' => 'I',
                'name' => 'Influence',
                'tagline' => 'Antusias, persuasif, dan sosial',
                'color_hex' => '#CA8A04',
                'bg_soft_hex' => '#FEFCE8',
                'description' => 'Menggambarkan kecenderungan komunikasi, persuasi, antusiasme, serta interaksi sosial yang hangat dengan orang lain.',
                'sort_order' => 2,
            ],
            [
                'code' => 'S',
                'name' => 'Steadiness',
                'tagline' => 'Sabar, stabil, dan kooperatif',
                'color_hex' => '#16A34A',
                'bg_soft_hex' => '#F0FDF4',
                'description' => 'Menggambarkan kecenderungan stabilitas, kesabaran, konsistensi, serta kerja sama dan dukungan terhadap rekan.',
                'sort_order' => 3,
            ],
            [
                'code' => 'C',
                'name' => 'Conscientiousness',
                'tagline' => 'Teliti, analitis, dan sistematis',
                'color_hex' => '#2563EB',
                'bg_soft_hex' => '#EFF6FF',
                'description' => 'Menggambarkan kecenderungan ketelitian, analisis, sistematika, serta kepatuhan pada standar dan mutu kerja.',
                'sort_order' => 4,
            ],
        ];

        foreach ($dimensions as $dimension) {
            DiscDimension::updateOrCreate(['code' => $dimension['code']], $dimension);
        }
    }
}
