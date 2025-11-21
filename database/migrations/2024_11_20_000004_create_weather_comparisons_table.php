<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weather_comparisons', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('first_city_id');
            $table->unsignedBigInteger('second_city_id');
            $table->date('comparison_date');
            $table->timestamps();

            $table->foreign('first_city_id')
                  ->references('id')
                  ->on('cities')
                  ->onDelete('cascade');

            $table->foreign('second_city_id')
                  ->references('id')
                  ->on('cities')
                  ->onDelete('cascade');

            $table->index('comparison_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weather_comparisons');
    }
};
