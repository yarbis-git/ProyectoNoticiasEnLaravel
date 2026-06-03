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
        Schema::create('publications', function (Blueprint $table) {
            $table->id('idPublic');
            $table->unsignedBigInteger('idReview')->nullable();
            $table->timestamp('datePublished')->useCurrent();

            // SINTAXIS CORREGIDA: Usamos ->on() en lugar de ->constrained()
            $table->foreign('idReview')
                  ->references('idReview')
                  ->on('publication_reviews')
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('publications');
    }
};
