<?php

namespace Database\Seeders;

use App\Models\TipoReceta;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TipoRecetaSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the tipo_recetas table with default categories
     */
    public function run(): void
    {
        $tipos = [
            'Postres',
            'Comida rápida',
            'Ensaladas',
            'Sopas',
            'Bebidas',
            'Carnes',
            'Pastas',
            'Desayunos',
            'Vegetarianas',
            'Aperitivos',
            'Panadería',
            'Comida saludable',
        ];

        foreach ($tipos as $tipo) {
            TipoReceta::firstOrCreate(['nombre' => $tipo]);
        }
    }
}
