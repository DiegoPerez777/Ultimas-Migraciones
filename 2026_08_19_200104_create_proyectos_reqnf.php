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
        Schema::create('proyectos_reqnf', function (Blueprint $table) {
            $table->id('id');
            $table->foreignId('id_proyecto')->constrained('proyectos','id_proyecto');
            $table->foreignId('id_req')->constrained('requerimientos_nofuncionales','id_req');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proyectos_reqnf');
    }
};
