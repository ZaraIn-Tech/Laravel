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
    Schema::create('movies', function (Blueprint $table) {
        $table->id(); // Autoincremental primary key
        $table->string('title'); // Title of the movie
        $table->string('actor'); // Actor's name
        $table->year('release_year'); // Year of release
        $table->decimal('rating', 3, 1); // Rating (e.g., 8.5)
        $table->timestamps(); // created_at and updated_at
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};
