<?php

namespace Database\Seeders;

use App\Models\Table;
use App\Models\Booking;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TablesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Booking::query()->delete();
        Table::query()->delete();

        for($i = 1; $i <= 10; $i++) {
            Table::create(
                [
                    'number' => 'Стол' . $i,
                    'seats' => rand(1, 4),
                    'description' => $this->getDescription($i),
                    'is_active' => true,
                ]
            );
        }
    }

    private function getDescription($i)
    {
        $descriptions = [
            'Стол у эйчара',
            'Столик у окна',
            'Столик рядом с колонками',
            'Стол по центру',
            'Столик у веранды',
            'Стол в VIP-зоне',
            'Стол рядом с цветами',
            'Стол около камина',
            'Стол, с большим кол-вом света',
            'Стол, около большого окна',
            'Отдаленный стол',
        ];

        return $descriptions[$i % count($descriptions)] ?? 'Обычный столик';
    }
}
