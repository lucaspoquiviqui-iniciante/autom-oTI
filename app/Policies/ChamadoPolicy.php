<?php

namespace App\Policies;

use App\Models\Chamado;
use App\Models\User;

class ChamadoPolicy
{
    /**
     * Determine if the user can view the model.
     */
    public function view(User $user, Chamado $chamado): bool
    {
        return true; // Todos os usuários autenticados podem ver
    }

    /**
     * Determine if the user can create models.
     */
    public function create(User $user): bool
    {
        return true; // Todos os usuários autenticados podem criar
    }

    /**
     * Determine if the user can assume (take over) the model.
     */
    public function assume(User $user, Chamado $chamado): bool
    {
        // Apenas técnicos podem assumir (quem tem email ou role de técnico)
        return $this->isTechnicianOrAdmin($user);
    }

    /**
     * Determine if the user can transfer the model.
     */
    public function transfer(User $user, Chamado $chamado): bool
    {
        // Apenas o técnico responsável ou admin pode transferir
        return $this->isTechnicianOrAdmin($user) || $chamado->tecnico === $user->name;
    }

    /**
     * Determine if the user can finalize the model.
     */
    public function finalize(User $user, Chamado $chamado): bool
    {
        // Apenas o técnico responsável ou admin pode finalizar
        return $this->isTechnicianOrAdmin($user) || $chamado->tecnico === $user->name;
    }

    /**
     * Determine if the user can archive the model.
     */
    public function archive(User $user, Chamado $chamado): bool
    {
        // Apenas admin ou técnico responsável pode arquivar
        return $this->isAdmin($user) || $this->isTechnicianOrAdmin($user);
    }

    /**
     * Determine if the user can add messages to the model.
     */
    public function message(User $user, Chamado $chamado): bool
    {
        // Apenas o técnico responsável ou admin pode deixar mensagens
        return $this->isTechnicianOrAdmin($user) || $chamado->tecnico === $user->name;
    }

    /**
     * Check if user is admin (assume admin has 'admin' in email or name pattern)
     */
    private function isAdmin(User $user): bool
    {
        return str_contains(strtolower($user->email), 'admin') 
            || str_contains(strtolower($user->name), 'admin');
    }

    /**
     * Check if user is a technician or admin
     */
    private function isTechnicianOrAdmin(User $user): bool
    {
        return $this->isAdmin($user) 
            || str_contains(strtolower($user->email), 'tech') 
            || str_contains(strtolower($user->email), 'suporte');
    }
}
