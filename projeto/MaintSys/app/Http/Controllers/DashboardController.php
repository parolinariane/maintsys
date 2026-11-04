<?php

/**
 * CONTROLLER: DashboardController
 *
 * Responsável por exibir o dashboard principal do sistema.
 * Fornece visão geral de:
 * - Quantidade de máquinas por status
 * - Quantidade de técnicos ativos
 * - Alertas de máquinas em parada crítica
 *
 * Método único: index() - retorna view com todos os dados agregados
 */

// Define o namespace do controller dentro da estrutura do Laravel
namespace App\Http\Controllers;

// Importa o model Maquina para consultar dados de máquinas
use App\Models\Maquina;
// Importa o model Tecnico para consultar dados de técnicos
use App\Models\Tecnico;

// Declara o controller que herda funcionalidades base do Controller do Laravel
class DashboardController extends Controller
{
    /**
     * FUNÇÃO: index()
     * ENTRADA: Nenhuma
     * PROCESSAMENTO:
     *   1. Calcula estatísticas gerais do sistema:
     *      - Total de máquinas e contagem por status
     *      - Técnicos ativos no sistema
     *   2. Busca máquinas em parada crítica
     *   3. Passa todos os dados para view do dashboard
     * SAÍDA: View 'dashboard' com dados agregados para exibição
     * USO: GET /dashboard (rota protegida por auth)
     */
    public function index()
    {
        // Monta array associativo com as estatísticas gerais para exibição nos cards do dashboard
        $stats = [
            // Conta o total absoluto de máquinas cadastradas no sistema
            'maquinas_total'      => Maquina::count(),
            // Conta máquinas com status 'operacional' usando o scope local do model
            'operacionais'        => Maquina::operacional()->count(),
            // Conta máquinas com status 'em_manutencao' usando o scope local do model
            'em_manutencao'       => Maquina::emManutencao()->count(),
            // Conta máquinas com status 'parada_critica' usando o scope local do model
            'parada_critica'      => Maquina::paradaCritica()->count(),
            // Conta técnicos com o campo 'ativo' igual a true (técnicos habilitados)
            'tecnicos_ativos'     => Tecnico::where('ativo', true)->count(),
        ]; // fim do array $stats

        // Busca as máquinas em parada crítica para gerar alertas visuais no dashboard
        $alertas = Maquina::paradaCritica()->get();

        // Retorna a view do dashboard passando todas as variáveis coletadas via compact
        return view('dashboard', compact('stats', 'alertas'));
    } // fim do método index
} // fim da classe DashboardController
