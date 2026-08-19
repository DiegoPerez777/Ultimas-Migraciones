<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proyectos_reqnf', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('id_proyecto');
            $table->unsignedInteger('id_rnf');

            $table->foreign('id_proyecto')
                ->references('id_proyecto')
                ->on('proyectos')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->foreign('id_rnf')
                ->references('id_rnf')
                ->on('requerimientos_nofuncionales')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proyectos_reqnf');
    }
};
