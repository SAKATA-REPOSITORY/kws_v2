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
        Schema::create('public_visits', function (Blueprint $table) {
            $table->id();
            $table->date('visit_date')->index();
            $table->string('visitor_hash', 64);
            $table->string('first_path', 120)->default('/');
            $table->string('last_path', 120)->default('/');
            $table->string('device', 20)->default('desktop');
            $table->unsignedInteger('hits_count')->default(1);
            $table->timestamps();

            $table->unique(['visit_date', 'visitor_hash']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('public_visits');
    }
};
