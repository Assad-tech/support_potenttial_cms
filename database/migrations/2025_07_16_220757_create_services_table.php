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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->text('banner_heading')->nullable();
            $table->text('heading')->nullable();
            $table->string('icon')->nullable();
            $table->longText('description')->nullable();
            $table->string('link')->nullable();
            $table->string('link_text')->nullable();
            $table->tinyText('slug')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
