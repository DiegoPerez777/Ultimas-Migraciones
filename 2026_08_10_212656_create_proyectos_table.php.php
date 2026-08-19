<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proyectos', function (Blueprint $table) {
            $table->increments('id_proyecto');
            $table->string('nombre_proyecto', 100);
            $table->text('finalidad_proyecto');
            $table->text('objetivos');
            $table->text('poblacion_objetivo');

            $table->enum('estado', [
                'Pendiente',
                'En análisis',
                'En diseño',
                'En desarrollo',
                'En pruebas',
                'Bloqueado',
                'En revisión',
                'Finalizado',
                'Entregado',
                'Cancelado'
            ]);

            $table->timestamp('fecha_creacion');
            $table->timestamp('fecha_modificacion');

            $table->unsignedInteger('id_cliente');

            $table->foreign('id_cliente')
                ->references('id_cliente')
                ->on('clientes')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proyectos');
    }
};
