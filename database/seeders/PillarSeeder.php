<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PillarSeeder extends Seeder
{
    public function run()
    {
        $pillars = [
            ['name' => 'Health',       'color' => '#0F6B4C'],
            ['name' => 'Finance',      'color' => '#B8860B'],
            ['name' => 'Knowledge',    'color' => '#16325C'],
            ['name' => 'Relationship', 'color' => '#7A2340'],
            ['name' => 'Career',       'color' => '#10182B'],
            ['name' => 'Mindset',      'color' => '#4B2E6E'],
            ['name' => 'Lifestyle',    'color' => '#1F5C57'],
            ['name' => 'Purpose',      'color' => '#204D34'],
            ['name' => 'Home',         'color' => '#3A3F47'],
            ['name' => 'Style',        'color' => '#5A2A52'],
        ];

        foreach ($pillars as $pillar) {
            DB::table('pillars')->insert([
                'name' => $pillar['name'],
                'slug' => Str::slug($pillar['name']),
                'color' => $pillar['color'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
