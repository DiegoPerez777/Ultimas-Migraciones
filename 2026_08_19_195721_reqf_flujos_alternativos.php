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
        Schema::create('reqf_flujos_alternativos', function (Blueprint $table) {
            $table->id('id');
            $table->foreignId('id_req')->constrained('requerimientos_funcionales','id_req');
            $table->foreignId('id_flujo')->constrained('flujos_alternativos','id_flujo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reqf_flujos_alternativos');
    }
};
