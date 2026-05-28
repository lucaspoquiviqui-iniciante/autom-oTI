<?php

namespace Tests\Feature;

use App\Models\Chamado;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/');

        $response->assertStatus(200);
    }

    public function test_dashboard_displays_settings_menu(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/');

        $response->assertStatus(200);
        $response->assertSee('Configurações');
        $response->assertSee('Mudar cor');
    }

    public function test_statistics_page_displays_sector_chart_and_average_time_filter(): void
    {
        $user = User::factory()->create();

        Chamado::create([
            'nome' => 'Ana Lima',
            'telefone' => '65900001111',
            'setor_usuario' => 'Financeiro',
            'departamento' => 'Infraestrutura',
            'descricao' => 'Sem acesso.',
            'status' => Chamado::STATUS_FINALIZADO,
            'created_at' => now()->subDay(),
            'finalizado_em' => now()->subDay()->addMinutes(30),
        ]);

        Chamado::create([
            'nome' => 'Bruno Costa',
            'telefone' => '65900002222',
            'setor_usuario' => 'Operacoes',
            'departamento' => 'Suporte',
            'descricao' => 'Erro no sistema.',
            'status' => Chamado::STATUS_FINALIZADO,
            'created_at' => now()->subDay(),
            'finalizado_em' => now()->subDay()->addMinutes(60),
        ]);

        $response = $this->actingAs($user)->get(route('estatisticas.index', ['periodo' => 'dia']));

        $response->assertStatus(200);
        $response->assertSee('Estatísticas');
        $response->assertSee('Distribuição por setor');
        $response->assertSee('Tempo médio de fechamento');
        $response->assertSee('Financeiro');
        $response->assertSee('Operacoes');
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_tecnico_can_create_and_assume_chamado(): void
    {
        $user = User::factory()->create([
            'email' => 'tecnico@suporte.com',
            'name' => 'Lucas',
        ]);

        $response = $this->actingAs($user)->post('/chamados', [
            'nome' => 'Carlos Silva',
            'telefone' => '65999990000',
            'setor_usuario' => 'Financeiro',
            'departamento' => 'Suporte',
            'descricao' => 'Impressora nao imprime.',
        ]);

        $chamado = Chamado::firstOrFail();

        $response->assertRedirect(route('chamados.show', $chamado));
        $this->assertSame(Chamado::STATUS_AGUARDANDO, $chamado->status);

        $this->actingAs($user)->post(route('chamados.assumir', $chamado), [
            'tecnico' => 'Lucas',
        ])->assertRedirect();

        $this->assertDatabaseHas('chamados', [
            'id' => $chamado->id,
            'status' => Chamado::STATUS_EM_ATENDIMENTO,
            'tecnico' => 'Lucas',
        ]);
    }

    public function test_tecnico_can_transfer_chamado_with_valid_data(): void
    {
        $user = User::factory()->create([
            'email' => 'tecnico@suporte.com',
            'name' => 'Lucas',
        ]);

        $chamado = Chamado::create([
            'nome' => 'Carlos Silva',
            'telefone' => '65999990000',
            'setor_usuario' => 'Financeiro',
            'departamento' => 'Suporte',
            'descricao' => 'Impressora nao imprime.',
            'status' => Chamado::STATUS_AGUARDANDO,
        ]);

        $response = $this->actingAs($user)->post(route('chamados.transferir', $chamado), [
            'departamento' => 'Infraestrutura',
            'tecnico' => 'Lucas Técnico',
            'motivo' => 'Fora do escopo do suporte básico.',
        ]);

        $response->assertRedirect();
        
        $chamado->refresh();
        $this->assertSame('Infraestrutura', $chamado->departamento);
        $this->assertSame('Lucas Técnico', $chamado->tecnico);
    }

    public function test_tecnico_cannot_transfer_chamado_with_reason_longer_than_180_characters(): void
    {
        $user = User::factory()->create([
            'email' => 'tecnico@suporte.com',
            'name' => 'Lucas',
        ]);

        $chamado = Chamado::create([
            'nome' => 'Carlos Silva',
            'telefone' => '65999990000',
            'setor_usuario' => 'Financeiro',
            'departamento' => 'Suporte',
            'descricao' => 'Impressora nao imprime.',
            'status' => Chamado::STATUS_AGUARDANDO,
        ]);

        $longReason = str_repeat('a', 181);

        $response = $this->actingAs($user)->post(route('chamados.transferir', $chamado), [
            'departamento' => 'Infraestrutura',
            'tecnico' => 'Lucas Técnico',
            'motivo' => $longReason,
        ]);

        $response->assertSessionHasErrors('motivo');
    }
}
