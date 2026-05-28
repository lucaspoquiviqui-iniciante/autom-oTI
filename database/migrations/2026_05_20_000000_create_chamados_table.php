<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chamados', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('telefone')->nullable();
            $table->string('setor_usuario');
            $table->string('departamento');
            $table->text('descricao')->nullable();
            $table->string('status')->default('aguardando');
            $table->string('tecnico')->nullable();
            $table->timestamp('finalizado_em')->nullable();
            $table->timestamp('arquivado_em')->nullable();
            $table->timestamps();

            $table->index(['status', 'departamento']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chamados');
    }
};
