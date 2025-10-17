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
        Schema::create('empleados', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('apellido'); // ← después de nombre
            $table->string('cedula')->unique();
            $table->string('telefono'); // ← después de cedula
            $table->string('correo')->nullable();
            $table->foreignId('id_supervisor')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();
            $table->string('qr_code')->nullable();
            $table->string('qr_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empleados');
    }
};
