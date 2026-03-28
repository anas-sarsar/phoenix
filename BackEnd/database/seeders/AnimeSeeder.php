<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AnimeSeeder extends Seeder
{
    public function run()
    {
        DB::table('animes')->insert([
            [
                'id' => 1,
                // Ajoutez ici d'autres champs si besoin (ex: titre, description...)
            ],
            [
                'id' => 2,
            ],
            [
                'id' => 3,
            ],
        ]);
    }
}
