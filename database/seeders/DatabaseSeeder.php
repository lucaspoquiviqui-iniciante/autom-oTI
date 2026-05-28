<?php

namespace Database\Seeders;

use App\Models\Chamado;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $dados = [
            [
                'nome' => 'Maria Aparecida',
                'telefone' => '65999990001',
                'setor_usuario' => 'Protocolo',
                'departamento' => 'Suporte',
                'descricao' => 'Computador nao liga apos queda de energia.',
                'status' => Chamado::STATUS_AGUARDANDO,
            ],
            [
                'nome' => 'Joao Carlos',
                'telefone' => '65999990002',
                'setor_usuario' => 'RH',
                'departamento' => 'Infraestrutura',
                'descricao' => 'Sem acesso a rede cabeada na sala 3.',
                'status' => Chamado::STATUS_EM_ATENDIMENTO,
                'tecnico' => 'Lucas',
            ],
            [
                'nome' => 'Ana Paula',
                'telefone' => '65999990003',
                'setor_usuario' => 'Compras',
                'departamento' => 'Desenvolvimento',
                'descricao' => 'Solicita ajuste em relatorio interno.',
                'status' => Chamado::STATUS_FINALIZADO,
                'tecnico' => 'Mariana',
                'finalizado_em' => now(),
            ],
        ];

        foreach ($dados as $item) {
            $chamado = Chamado::create($item);

            $chamado->historicos()->create([
                'acao' => 'criado',
                'descricao' => 'Chamado inicial para teste operacional.',
                'tecnico' => $item['tecnico'] ?? null,
                'status_destino' => $item['status'],
            ]);

            $chamado->mensagens()->create([
                'autor_tipo' => 'usuario',
                'autor_nome' => $item['nome'],
                'mensagem' => $item['descricao'],
            ]);
        }
    }
}
