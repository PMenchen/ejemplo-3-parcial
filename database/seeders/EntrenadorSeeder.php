<?php

namespace Database\Seeders;

use App\Models\Entrenador;
use Illuminate\Database\Seeder;

/**
 * Seeder para crear entrenadores de ejemplo
 */
class EntrenadorSeeder extends Seeder
{
    /**
     * Poblar la tabla de entrenadores
     */
    public function run(): void
    {
        Entrenador::create([
            'nombre' => 'Red',
            'ciudad' => 'Pueblo Paleta',
            'edad' => '18',
        ]);

        Entrenador::create([
            'nombre' => 'Blue',
            'ciudad' => 'Pueblo Sosiego',
            'edad' => '17',
        ]);

        Entrenador::create([
            'nombre' => 'Lance',
            'ciudad' => 'Valdepeñas',
            'edad' => '24',
        ]);
    }
}
