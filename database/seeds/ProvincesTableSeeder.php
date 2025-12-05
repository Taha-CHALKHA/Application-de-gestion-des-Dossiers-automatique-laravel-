<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProvincesTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('provinces')->insert([
            ['nom' => 'Fès'],
            ['nom' => 'Meknès'],
            ['nom' => 'El Hajeb'],
            ['nom' => 'Ifrane'],
            ['nom' => 'Moulay Yacoub'],
            ['nom' => 'Sefrou'],
            ['nom' => 'Boulemane'],
            ['nom' => 'Taza'],
            ['nom' => 'Taounate'],
        ]);
    }
} 