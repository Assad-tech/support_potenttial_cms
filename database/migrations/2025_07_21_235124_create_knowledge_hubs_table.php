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
        Schema::create('knowledge_hubs', function (Blueprint $table) {
            $table->id();
            $table->text('banner_heading')->nullable();
            $table->text('heading')->nullable();
            $table->longText('description')->nullable();
            $table->tinyText('slug')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('knowledge_hubs');
    }
};
