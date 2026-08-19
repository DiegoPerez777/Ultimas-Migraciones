<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('requerimientos_nofuncionales', function (Blueprint $table) {
            $table->increments('id_rnf');
            $table->string('id_requerimiento', 50);
            $table->string('numero', 50);
            $table->text('descripcion');

            $table->enum('prioridad', [
                'Baja',
                'Media',
                'Alta'
            ]);

            $table->enum('categoria', [
                'Rendimiento',
                'Escalabilidad',
                'Disponibilidad',
                'Confiabilidad',
                'Seguridad',
                'Usabilidad',
                'Mantenibilidad',
                'Portabilidad',
                'Compatibilidad',
                'Regulatorio'
            ]);

            $table->text('valor_objetivo');
            $table->text('valor_esperado');
            $table->text('justificacion');
            $table->text('riesgos');
            $table->text('estado');
            $table->timestamp('fecha_creacion');
            $table->timestamp('fecha_modificacion');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('requerimientos_nofuncionales');
    }
};
