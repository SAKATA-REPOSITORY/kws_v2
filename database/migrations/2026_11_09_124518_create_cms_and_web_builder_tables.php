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
        // 1. Site Settings (WordPress-like Options / Web Builder Config)
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('group')->default('general')->index();
            $table->longText('value')->nullable();
            $table->string('type')->default('text'); // text, textarea, rich_text, image, json, boolean, number
            $table->string('label')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 2. Tanya Jawab (FAQ) CMS
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('category')->default('Tentang Silsilah')->index();
            $table->string('question');
            $table->text('answer');
            $table->integer('order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        // 3. Ulasan Testimoni Wargi
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('author_name');
            $table->string('author_role')->nullable();
            $table->text('content');
            $table->tinyInteger('rating')->default(5);
            $table->string('status')->default('approved')->index(); // pending, approved, rejected
            $table->boolean('is_featured')->default(false);
            $table->string('avatar_url')->nullable();
            $table->timestamps();
        });

        // 4. Trah & Cabang Keturunan Sukapura
        Schema::create('trah_branches', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('founder')->nullable();
            $table->string('generation_era')->nullable();
            $table->string('location')->nullable();
            $table->unsignedInteger('descendant_count')->default(0);
            $table->text('description')->nullable();
            $table->string('status')->default('aktif');
            $table->timestamps();
        });

        // 5. Entri Node Pohon Silsilah
        Schema::create('silsilah_nodes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('title_honorific')->nullable();
            $table->unsignedSmallInteger('generation')->default(1)->index();
            $table->string('era_period')->nullable();
            $table->string('parent_name')->nullable();
            $table->string('trah_name')->nullable();
            $table->string('birth_death_years')->nullable();
            $table->text('brief_history')->nullable();
            $table->string('photo_url')->nullable();
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        // 6. Log Aktivitas & Masalah / Laporan Masalah
        Schema::create('issue_reports', function (Blueprint $table) {
            $table->id();
            $table->string('reporter_name')->nullable();
            $table->string('reporter_email')->nullable();
            $table->string('page_url')->nullable();
            $table->string('issue_type')->default('aksesibilitas');
            $table->string('severity')->default('normal'); // rendah, normal, tinggi, darurat
            $table->text('description');
            $table->string('status')->default('baru')->index(); // baru, proses, selesai
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('issue_reports');
        Schema::dropIfExists('silsilah_nodes');
        Schema::dropIfExists('trah_branches');
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('site_settings');
    }
};
