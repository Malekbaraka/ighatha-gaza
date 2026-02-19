<?php

namespace Database\Seeders;

use App\Models\AidType;
use Illuminate\Database\Seeder;

class AidTypeSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['name' => 'طحين', 'slug' => 'flour'],
            ['name' => 'طرود غذائية', 'slug' => 'food_parcel'],
            ['name' => 'مساعدات نقدية', 'slug' => 'cash'],
        ];

        foreach ($data as $item) {
            AidType::firstOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
