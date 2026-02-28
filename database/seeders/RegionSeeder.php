<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Seeder;

class RegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Yangon-only delivery service area.
        Region::where('name', '!=', 'Yangon')->delete();
        Region::firstOrCreate(['name' => 'Yangon']);
    }
}
