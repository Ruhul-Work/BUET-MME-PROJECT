<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('academics', function (Blueprint $table) {
            $table->dropUnique('category_id');
            $table->index('category_id');
        });
    }

    public function down(): void
    {
        Schema::table('academics', function (Blueprint $table) {
            $table->dropIndex(['category_id']);
            $table->unique('category_id');
        });
    }
};
