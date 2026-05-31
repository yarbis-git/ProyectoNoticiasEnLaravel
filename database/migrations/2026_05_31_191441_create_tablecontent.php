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
        Schema::create('tablecontent', function (Blueprint $table) {
            $table->id('idContent');

    // Llave foránea unsignedBigInteger para emparejar con el ID de editors
            $table->unsignedBigInteger('idEditor')->nullable();

            $table->string('archive', 255);
            $table->timestamp('dateData')->useCurrent(); // DATETIME DEFAULT CURRENT_TIMESTAMP
            $table->string('slogan', 200)->nullable();
            $table->float('version')->default(1.0);

            // Restricción de llave foránea
            $table->foreign('idEditor')->references('idEditor')->on('editors')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tablecontent');
    }
};
