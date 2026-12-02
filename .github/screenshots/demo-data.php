<?php

/**
 * Popula o banco com dados de demonstração para as capturas de tela.
 * Uso (dentro de projeto/MaintSys): php ../../.github/screenshots/demo-data.php
 */

use App\Models\HistoricoManutencao;
use App\Models\Maquina;
use App\Models\OrdemServico;
use App\Models\Tecnico;
use App\Models\User;
use App\Notifications\OrdemServicoAtribuida;

require getcwd() . '/vendor/autoload.php';
$app = require getcwd() . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$tecnicos = Tecnico::factory()->count(6)->create();
$maquinas = Maquina::factory()->count(10)->create();

$ordens = collect();
foreach (range(1, 18) as $i) {
    $ordens->push(OrdemServico::factory()->create([
        'numero'     => 'OS-' . now()->format('Ymd') . '-' . str_pad($i, 4, '0', STR_PAD_LEFT),
        'maquina_id' => $maquinas->random()->id,
        'tecnico_id' => $tecnicos->random()->id,
    ]));
}

foreach ($ordens->where('status', 'concluida') as $ordem) {
    HistoricoManutencao::factory()->create([
        'ordem_id'   => $ordem->id,
        'maquina_id' => $ordem->maquina_id,
        'tecnico_id' => $ordem->tecnico_id,
        'tipo'       => $ordem->tipo,
    ]);
}
// Algumas corretivas extras na primeira máquina para a análise de reincidência
foreach (range(1, 4) as $i) {
    HistoricoManutencao::factory()->create([
        'ordem_id'    => $ordens->random()->id,
        'maquina_id'  => $maquinas->first()->id,
        'tecnico_id'  => $tecnicos->random()->id,
        'tipo'        => 'corretiva',
        'data_inicio' => now()->subMonths($i % 3)->subDays($i),
        'data_fim'    => now()->subMonths($i % 3)->subDays($i)->addHours(3),
    ]);
}

// Notificações para a conta master (mostra o contador no menu e a lista no perfil)
$master = User::where('email', 'master@maintsys.test')->first();
foreach ($ordens->take(3) as $ordem) {
    $master->notify(new OrdemServicoAtribuida($ordem));
}

$ids = [
    'maquina'        => $maquinas->first()->id,
    'tecnico'        => $tecnicos->first()->id,
    'ordem'          => $ordens->first()->id,
    'ordem_concluida'=> optional($ordens->firstWhere('status', 'concluida'))->id ?? $ordens->first()->id,
    'historico'      => HistoricoManutencao::first()->id,
    'usuario'        => User::where('email', 'usuario@maintsys.test')->first()->id,
];
file_put_contents(getcwd() . '/demo-ids.json', json_encode($ids));
echo "Dados de demonstração criados: " . json_encode($ids) . PHP_EOL;
