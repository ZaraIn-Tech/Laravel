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
        Schema::create('plataforma_videojoc', function (Blueprint $table) {
            $table->id();

            $table->foreignId('videojoc_id')
                ->constrained()
                ->onDelete('cascade');

            $table->foreignId('plataforma_id')
                ->constrained('plataformes')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plataforma_videojoc');
    }
};
