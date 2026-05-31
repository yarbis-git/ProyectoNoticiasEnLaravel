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
        Schema::create('publication_review', function (Blueprint $table) {
            $table->id('idReview');
            $table->unsignedBigInteger('idContent')->nullable();
            $table->unsignedBigInteger('idAdmin')->nullable();
            $table->timestamp('dateReview')->useCurrent();
            $table->string('archiveChecked', 255)->nullable(); // Permite NULL si no hay marcas
            $table->boolean('approve')->default(false);
            $table->text('comments')->nullable();

            // Llaves foráneas
            $table->foreign('idContent')->references('idContent')->on('tablecontent')->onDelete('cascade');
            $table->foreign('idAdmin')->references('idAdmin')->on('administrators')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('publication_review');
    }
};
