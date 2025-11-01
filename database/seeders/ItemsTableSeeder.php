<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ItemsTableSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'Attend Day 1 – November 7',
                'value' => 'day1',
                'description' => 'Attendance for the first day of the event'
            ],
            [
                'name' => 'Attend Day 2 – November 8',
                'value' => 'day2',
                'description' => 'Attendance for the second day of the event'
            ],
            [
                'name' => 'Break – Day 1',
                'value' => 'break1',
                'description' => 'Break meal for day 1'
            ],
            [
                'name' => 'Break – Day 2',
                'value' => 'break2',
                'description' => 'Break meal for day 2'
            ],
            [
                'name' => 'Grow Pro Book',
                'value' => 'book',
                'description' => 'Professional development book'
            ],
            [
                'name' => 'Mock Assessment – District Manager Case (7 Nov.)',
                'value' => 'mock1',
                'description' => 'Mock assessment for district manager position'
            ],
            [
                'name' => 'Mock Assessment – Product Manager Case (8 Nov.)',
                'value' => 'mock2',
                'description' => 'Mock assessment for product manager position'
            ],
        ];

        foreach ($items as $item) {
            Item::firstOrCreate(
                ['value' => $item['value']],
                $item
            );
        }
    }
}
