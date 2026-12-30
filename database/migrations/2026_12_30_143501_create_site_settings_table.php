<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_name')->default('Soekarno Cup');
            $table->string('site_subtitle')->default('Turnamen Sepak Bola Nasional');
            $table->string('edition_label')->default('Pendaftaran Resmi Dibuka • Edisi 2026');
            $table->string('hero_title')->default('SOEKARNO');
            $table->string('hero_highlight')->default('CUP 2026');
            $table->text('hero_description')->nullable();
            $table->string('about_title')->default('Membangun Prestasi & Jiwa Nasionalisme Lewat Sepak Bola');
            $table->text('about_description')->nullable();
            $table->string('organizer_name')->default('Partai PDI Perjuangan');
            $table->string('footer_tagline')->default('Sportivitas • Persatuan • Nasionalisme');
            $table->string('footer_copyright')->default('© 2026 Soekarno Cup — Diselenggarakan oleh Partai PDI Perjuangan.');
            $table->string('logo_light')->nullable();
            $table->string('logo_dark')->nullable();
            $table->string('favicon')->nullable();
            $table->string('hero_banner')->nullable();
            $table->text('marquee_text')->nullable();
            $table->integer('stat_regions')->default(38);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
