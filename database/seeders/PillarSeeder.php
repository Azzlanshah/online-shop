<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PillarSeeder extends Seeder
{
    public function run()
    {
        // Menyesuaikan dengan nama folder views/pillars Anda
        $pillars = [
            'Health', 'Finance', 'Knowledge', 'Relationship', 
            'Career', 'Mindset', 'Lifestyle', 'Purpose', 'Home', 'Style'
        ];

        foreach ($pillars as $pillar) {
            DB::table('pillars')->insert([
                'name' => $pillar,
                'slug' => Str::slug($pillar),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}