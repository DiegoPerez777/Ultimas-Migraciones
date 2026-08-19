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
        Schema::create('requerimientos_funcionales', function (Blueprint $table) {
            $table->id('id_req');
            $table->string('id_requerimiento',10);
            $table->string('nombre',150);
            $table->text('descripcion');
            $table->enum('prioridad',['Baja','Media','Alta']);
            $table->text('precondiciones');
            $table->text('reglas_negocio');
            $table->text('notas');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requerimientos_funcionales');
    }
};
