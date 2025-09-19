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
        Schema::create('extaitnaissances', function (Blueprint $table) {
            $table->id();
            $table->string('numero');
            $table->date('datedelivrance');
            $table->string('lieu');
            
            $table->unsignedBigInteger('registreid');
            // onDelete("cascade") signifie que qu'on le père est supprimé les enfants aussi se suppriment
            $table->foreign('registreid')->references('id')->on('registres');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('extaitnaissances');
    }
};
