<?php

namespace Database\Seeders;

use App\Models\Biblioteca;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BibliotecasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        
        $bibliotecas = [
            [
                'nombre' => 'Biblio-01',
            ],
            [
                'nombre' => 'Biblio-02',
            ],
        ];
        
        // DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        // Biblioteca::truncate();
        // DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        foreach ($bibliotecas as $biblioteca) {
            Biblioteca::create($biblioteca);
        }
    }
}
