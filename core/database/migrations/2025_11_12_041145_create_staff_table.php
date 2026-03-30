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
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('designation', 100); 
            $table->enum('designation', ['Head of Department','Professor','Associate Professor','Assistant Professor','Lecturer','Technical Officer','Support Staff']); 
            $table->string('phone', 20)->nullable(); 
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};
