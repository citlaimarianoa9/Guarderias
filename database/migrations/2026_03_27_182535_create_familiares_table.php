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
    Schema::create('familiares', function (Blueprint $table) {
        $table->integer('id_fam')->primary(); // El ID que pones en el primer cuadrito
        $table->integer('id_persona');
        $table->string('dni');
        $table->string('direccion');
        $table->integer('id_parentezco');
        $table->integer('id_ninio');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('familiares');
    }
};
