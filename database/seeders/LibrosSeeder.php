<?php

namespace Database\Seeders;

use App\Models\Libro;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LibrosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        $libros = [
            [
                'nombre' => 'El mundo',
                'paginas' => '600',
                'biblioteca_id' =>  1
            ],
            [
                'nombre' => 'El coche',
                'paginas' => '200',
                'biblioteca_id' => 1
            ],
            [
                'nombre' => 'El tren',
                'paginas' => '100',
                'biblioteca_id' => 1
            ],
            [
                'nombre' => 'El avión',
                'paginas' => '500',
                'biblioteca_id' => 2
            ],
            [
                'nombre' => 'El barco',
                'paginas' => '400',
                'biblioteca_id' => 2
            ],
        ];
        
        // DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        // Libro::truncate();
        // DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        foreach ($libros as $libro) {
            Libro::create($libro);
        }
    }
}
