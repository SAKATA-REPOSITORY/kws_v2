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
        Schema::create('gallery_items', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category')->default('situs');
            $table->string('category_label')->nullable();
            $table->string('period')->nullable();
            $table->string('location')->nullable();
            $table->string('badge')->nullable();
            $table->text('summary')->nullable();
            $table->text('description')->nullable();
            $table->string('figure')->nullable();
            $table->string('image_url')->nullable();
            $table->unsignedInteger('likes_count')->default(0);
            $table->boolean('is_featured')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gallery_items');
    }
};
