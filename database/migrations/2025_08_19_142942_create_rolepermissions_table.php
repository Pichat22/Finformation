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
        Schema::create('rolepermissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('roleid');
            // onDelete("cascade") signifie que qu'on le père est supprimé les enfants aussi se suppriment
            $table->foreign('roleid')->references('id')->on('roles');
            
            $table->unsignedBigInteger('permissionid');
            // onDelete("cascade") signifie que qu'on le père est supprimé les enfants aussi se suppriment
            $table->foreign('permissionid')->references('id')->on('permissions');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rolepermissions');
    }
};
