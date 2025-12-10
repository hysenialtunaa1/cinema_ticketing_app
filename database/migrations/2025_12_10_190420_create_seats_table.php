<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seats', function (Blueprint $table) {
            $table->id();

            $table->foreignId('auditorium_id')
                  ->constrained('auditoriums')
                  ->onDelete('cascade');

            $table->string('row');          // A, B, C...
            $table->integer('seat_number'); // 1,2,3...

            $table->timestamps();

            // një ulëse unike brenda sallës
            $table->unique(['auditorium_id', 'row', 'seat_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seats');
    }
};
