<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weather_snapshots', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('city_id');
            $table->timestamp('queried_at');
            $table->decimal('temperature', 5, 2);
            $table->decimal('feels_like', 5, 2)->nullable();
            $table->integer('humidity')->nullable();
            $table->decimal('wind_speed', 5, 2)->nullable();
            $table->text('description')->nullable();
            $table->text('weather_icon')->nullable();
            $table->json('raw_payload')->nullable();
            $table->timestamps();

            $table->foreign('city_id')
                  ->references('id')
                  ->on('cities')
                  ->onDelete('cascade');

            $table->index('city_id');
            $table->index('queried_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weather_snapshots');
    }
};
