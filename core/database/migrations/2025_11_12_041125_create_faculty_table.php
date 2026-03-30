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
        Schema::create('faculty', function (Blueprint $table) {
            $table->id(); 
            $table->string('name', 255);
            $table->string('email')->unique(); 
            $table->string('phone', 20)->nullable(); 
            $table->string('education', 100); 
            $table->string('designation', 100); 
            $table->text('research_interest')->nullable(); 
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faculty');
    }
};
