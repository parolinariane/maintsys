<?php

/**
 * MODEL: User (Usuário do Sistema)
 *
 * Responsável por representar um usuário no sistema MaintSys.
 * Herda de Authenticatable para gerenciar autenticação.
 *
 * Atributos principais:
 * - name: Nome do usuário
 * - email: Email para login
 * - password: Senha (armazenada com hash)
 * - role: Papel do usuário (admin, usuario)
 */

// Define o namespace deste model dentro da aplicação Laravel
namespace App\Models;

// Importa a trait HasFactory para geração de factories de teste
use Illuminate\Database\Eloquent\Factories\HasFactory;
// Importa a classe base Authenticatable que fornece autenticação ao model User
use Illuminate\Foundation\Auth\User as Authenticatable;
// Importa a trait Notifiable (usada pelo Laravel para e-mails de recuperação de senha)
use Illuminate\Notifications\Notifiable;

// Declara a classe User que herda de Authenticatable (autenticação do Laravel)
class User extends Authenticatable
{
    // Inclui as traits HasFactory (factories de teste) e Notifiable (notificações)
    use HasFactory, Notifiable;

    // Campos que podem ser preenchidos em massa (mass assignment)
    protected $fillable = [
        'name',     // Nome completo do usuário
        'email',    // Email de login
        'password', // Senha (será armazenada como hash)
        'role',     // Papel do usuário no sistema
    ];

    // Campos que não devem ser retornados em respostas (segurança)
    protected $hidden = [
        'password',       // Oculta a senha nas respostas JSON
        'remember_token', // Oculta o token de "lembrar sessão"
    ];

    /**
     * FUNÇÃO: casts()
     * ENTRADA: Nenhuma
     * PROCESSAMENTO: Define conversão automática de tipos de dados dos atributos
     * SAÍDA: Array com as conversões de tipo para cada atributo
     */
    protected function casts(): array
    {
        // Retorna o mapeamento de atributos para seus tipos convertidos
        return [
            'email_verified_at' => 'datetime', // Data de verificação de email como Carbon
            'password'          => 'hashed',   // Hash automático de senha ao salvar
        ];
    } // fim do método casts

    /**
     * FUNÇÃO: isAdmin()
     * ENTRADA: Nenhuma (usa $this->role do usuário)
     * PROCESSAMENTO: Verifica se o role do usuário é admin
     * SAÍDA: true se é admin, false caso contrário
     */
    public function isAdmin(): bool
    {
        // Retorna true se o role do usuário for admin
        return $this->role === 'admin';
    } // fim do método isAdmin

    /**
     * Relacionamento: Um usuário pode ter um técnico
     * ENTRADA: Nenhuma
     * PROCESSAMENTO: Define relacionamento hasOne com modelo Tecnico
     * SAÍDA: Instância de Tecnico ou null
     */
    public function tecnico()
    {
        // Define que um usuário possui no máximo um técnico associado
        return $this->hasOne(Tecnico::class);
    } // fim do método tecnico
} // fim da classe User
