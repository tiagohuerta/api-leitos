<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('leito', function (Blueprint $table) {
            $table->string('nr_leito', 2)->primary();
            $table->string('nr_cpf', 11)->nullable()->unique()->comment('Numero do CPF do paciente, texto sem ponto ou traco.');
            //$table->boolean('bl_status_ocupacao')->default(true)->comment('Boleano de status do leito, true=ocupado/false=desocupado');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leito');
    }
};
