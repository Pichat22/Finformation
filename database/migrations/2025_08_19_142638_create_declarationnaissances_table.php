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
        Schema::create('declarationnaissances', function (Blueprint $table) {
            $table->id();
            $table->string('numero');
            $table->date('datedeclaration')->unique();
            $table->unsignedBigInteger('registreid');
            // onDelete("cascade") signifie que qu'on le père est supprimé les enfants aussi se suppriment
            $table->foreign('registreid')->references('id')->on('registres');
            
            $table->unsignedBigInteger('hopitalid');
            // onDelete("cascade") signifie que qu'on le père est supprimé les enfants aussi se suppriment
            $table->foreign('hopitalid')->references('id')->on('hopitaux');
            
            $table->unsignedBigInteger('nouveauneid');
            // onDelete("cascade") signifie que qu'on le père est supprimé les enfants aussi se suppriment
            $table->foreign('nouveauneid')->references('id')->on('nouveaunes');
            
            $table->unsignedBigInteger('userid ');
            // onDelete("cascade") signifie que qu'on le père est supprimé les enfants aussi se suppriment
            $table->foreign('userid')->references('id')->on('users');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('declarationnaissances');
    }
};
