<?php

use App\Http\Controllers\ChamadoAtendimentoController;
use App\Http\Controllers\ChamadoCriacaoController;
use App\Http\Controllers\ChamadoListagemController;
use App\Http\Controllers\ChamadoMensagemController;
use App\Http\Controllers\EstatisticasController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Rotas públicas
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// Rotas autenticadas - Listagem e Visualização
Route::middleware('auth')->group(function () {
    Route::get('/', [ChamadoListagemController::class, 'index'])->name('dashboard');
    Route::get('/estatisticas', [EstatisticasController::class, 'index'])->name('estatisticas.index');
    
    // Chamados - Listagem
    Route::get('/chamados', [ChamadoListagemController::class, 'listar'])->name('chamados.index');
    Route::get('/chamados/aguardando', [ChamadoListagemController::class, 'listar'])->defaults('status', 'aguardando')->name('chamados.aguardando');
    Route::get('/chamados/em-atendimento', [ChamadoListagemController::class, 'listar'])->defaults('status', 'em_atendimento')->name('chamados.em_atendimento');
    Route::get('/chamados/finalizados', [ChamadoListagemController::class, 'listar'])->defaults('status', 'finalizado')->name('chamados.finalizados');
    Route::get('/chamados/arquivados', [ChamadoListagemController::class, 'listar'])->defaults('status', 'arquivado')->name('chamados.arquivados');
    Route::get('/chamados/{chamado}', [ChamadoListagemController::class, 'show'])->name('chamados.show');
    Route::get('/departamentos/{departamento}', [ChamadoListagemController::class, 'porDepartamento'])->name('departamentos.show');
    
    // Chamados - Criação
    Route::post('/chamados', [ChamadoCriacaoController::class, 'store'])->name('chamados.store');
    
    // Chamados - Atendimento
    Route::post('/chamados/{chamado}/assumir', [ChamadoAtendimentoController::class, 'assumir'])->name('chamados.assumir');
    Route::post('/chamados/{chamado}/transferir', [ChamadoAtendimentoController::class, 'transferir'])->name('chamados.transferir');
    Route::post('/chamados/{chamado}/finalizar', [ChamadoAtendimentoController::class, 'finalizar'])->name('chamados.finalizar');
    Route::post('/chamados/{chamado}/arquivar', [ChamadoAtendimentoController::class, 'arquivar'])->name('chamados.arquivar');
    
    // Chamados - Mensagens
    Route::post('/chamados/{chamado}/mensagens', [ChamadoMensagemController::class, 'store'])->name('chamados.mensagem');
});
