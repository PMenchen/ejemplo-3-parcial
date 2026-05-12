<?php

namespace Database\Seeders;

use App\Models\Entrenador;
use App\Models\Pokemon;
use Illuminate\Database\Seeder;

class PokemonSeeder extends Seeder
{
    /**
     * Poblar la tabla de jugadores
     */
    public function run(): void
    {
        $entrenadorRed = Entrenador::where('nombre', 'Red')->first();
        $entrenadorBlue = Entrenador::where('nombre', 'Blue')->first();
        $entrenadorLance = Entrenador::where('nombre', 'Lance')->first();


        $pokemonsRed = [
            ['Nombre' => 'Pikachu', 'tipo' => 'Eléctrico', 'nivel'=>88],
            ['Nombre' => 'Snorlax', 'tipo' => 'Normal', 'nivel'=>92],
            ['Nombre' => 'Blastoise', 'tipo' => 'Agua', 'nivel'=>93],
            ['Nombre' => 'Venosaur', 'tipo' => 'Planta', 'nivel'=>89],
            ['Nombre' => 'Charizard', 'tipo' => 'Fuego', 'nivel'=>90],
            ['Nombre' => 'Mewtwo', 'tipo' => 'Psíquico', 'nivel'=>98]
        ];

        foreach ($pokemonsRed as $pokemon) {
            Pokemon::create([
                'nombre' => $pokemon['nombre'],
                'tipo' => $pokemon['tipo'],
                'nivel' => $pokemon['nivel'],
                'entrenador_id' => $entrenadorRed->id,
            ]);
        }

        $pokemonsBlue = [
            ['Nombre' => 'Exeggutor', 'tipo' => 'Planta', 'nivel'=>55],
            ['Nombre' => 'Machamp', 'tipo' => 'Lucha', 'nivel'=>56],
            ['Nombre' => 'Gyarados', 'tipo' => 'Agua', 'nivel'=>52],
            ['Nombre' => 'Rhydon', 'tipo' => 'Tierra', 'nivel'=>58],
            ['Nombre' => 'Arcanine', 'tipo' => 'Fuego', 'nivel'=>60],
            ['Nombre' => 'Pidgeot', 'tipo' => 'Volador', 'nivel'=>58]
        ];

        foreach ($pokemonsBlue as $pokemon) {
            Pokemon::create([
                'nombre' => $pokemon['nombre'],
                'tipo' => $pokemon['tipo'],
                'nivel' => $pokemon['nivel'],
                'entrenador_id' => $entrenadorBlue->id,
            ]);
        }

        $pokemonsLance = [
            ['Nombre' => 'Dragonite', 'tipo' => 'Dragón', 'nivel'=>76],
            ['Nombre' => 'Dragonite', 'tipo' => 'Dragón', 'nivel'=>80],
            ['Nombre' => 'Gyarados', 'tipo' => 'Agua', 'nivel'=>67],
            ['Nombre' => 'Aerodactyl', 'tipo' => 'Roca', 'nivel'=>66],
            ['Nombre' => 'Charizard', 'tipo' => 'Fuego', 'nivel'=>73],
            ['Nombre' => 'Dragonite', 'tipo' => 'Dragón', 'nivel'=>78]
        ];

        foreach ($pokemonsLance as $pokemon) {
            Pokemon::create([
                'nombre' => $pokemon['nombre'],
                'tipo' => $pokemon['tipo'],
                'nivel' => $pokemon['nivel'],
                'entrenador_id' => $entrenadorLance->id,
            ]);
        }

    }
}

?>
