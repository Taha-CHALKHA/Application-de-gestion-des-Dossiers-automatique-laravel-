<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // $this->call(UsersTableSeeder::class);
        
        DB::table('provinces')->insert([
            ['nom' => 'Province d’El Hajeb'],
            ['nom' => 'Province d’Ifrane'],
            ['nom' => 'Province de Moulay Yacoub'],
            ['nom' => 'Province de Sefrou'],
            ['nom' => 'Province de Boulemane'],
            ['nom' => 'Province de Taounate'],
            ['nom' => 'Province de Taza'],
            ['nom' => 'Province de Fes'],
            ['nom' => 'Province de Meknes'],
        ]);

        $this->call(ProvincesTableSeeder::class);
    }
}
