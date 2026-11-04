<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tecnico;
use App\Models\Maquina;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(UserSeeder::class);

        // Para gerar dados fake, descomente as linhas abaixo:
        // // Técnicos
        // Tecnico::factory()->count(10)->create();

        // // Máquinas
        // Maquina::factory()->count(15)->create();
    }
}
