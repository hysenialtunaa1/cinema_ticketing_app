<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('showtimes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('movie_id')
                  ->constrained('movies')
                  ->onDelete('cascade');

            $table->foreignId('auditorium_id')
                  ->constrained('auditoriums')
                  ->onDelete('cascade');

            $table->dateTime('start_time');
            $table->dateTime('end_time')->nullable();
            $table->decimal('base_price', 8, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('showtimes');
    }
};
