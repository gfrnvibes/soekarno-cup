<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('site_settings')) {
            return;
        }

        Schema::table('site_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('site_settings', 'contact_whatsapp')) {
                $table->string('contact_whatsapp')->nullable();
            }
            if (! Schema::hasColumn('site_settings', 'contact_email')) {
                $table->string('contact_email')->nullable();
            }
            if (! Schema::hasColumn('site_settings', 'contact_address')) {
                $table->text('contact_address')->nullable();
            }
            if (! Schema::hasColumn('site_settings', 'social_instagram')) {
                $table->string('social_instagram')->nullable();
            }
            if (! Schema::hasColumn('site_settings', 'social_youtube')) {
                $table->string('social_youtube')->nullable();
            }
            if (! Schema::hasColumn('site_settings', 'social_tiktok')) {
                $table->string('social_tiktok')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'contact_whatsapp',
                'contact_email',
                'contact_address',
                'social_instagram',
                'social_youtube',
                'social_tiktok',
            ]);
        });
    }
};
