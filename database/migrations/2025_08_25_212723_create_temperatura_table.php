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
		//se crea el schema de la tabla temperatura de la base de datos
        Schema::create('temperatura', function (Blueprint $table) {
            $table->dateTime('fecha');
			$table->string('ciudad');
			$table->decimal('temperatura', 4, 2);
			$table->double('latitud');
			$table->double('longitud');
			$table->primary(['fecha', 'ciudad']);
			
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temperatura');
    }
};
