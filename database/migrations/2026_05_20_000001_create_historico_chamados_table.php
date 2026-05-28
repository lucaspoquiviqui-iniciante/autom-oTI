<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historico_chamados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chamado_id')->constrained('chamados')->cascadeOnDelete();
            $table->string('acao');
            $table->text('descricao')->nullable();
            $table->string('tecnico')->nullable();
            $table->string('departamento_origem')->nullable();
            $table->string('departamento_destino')->nullable();
            $table->string('status_origem')->nullable();
            $table->string('status_destino')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historico_chamados');
    }
};
