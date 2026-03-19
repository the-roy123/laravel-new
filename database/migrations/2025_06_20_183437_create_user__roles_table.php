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
        Schema::create('user__roles', function (Blueprint $table) {
            $table->foreignId('user_id')
                   ->references('id')
                   ->on('user2');
                   
            $table->foreignId('role_id')
            ->references('id')
            ->on('roles');
        }); 
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user__roles');
    }
};
