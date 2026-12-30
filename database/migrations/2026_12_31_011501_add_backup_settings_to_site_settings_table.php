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
            if (! Schema::hasColumn('site_settings', 'backup_local_enabled')) {
                $table->boolean('backup_local_enabled')->default(true);
            }
            if (! Schema::hasColumn('site_settings', 'backup_external_enabled')) {
                $table->boolean('backup_external_enabled')->default(false);
            }
            if (! Schema::hasColumn('site_settings', 'backup_external_driver')) {
                $table->string('backup_external_driver')->default('s3'); // s3, r2, google
            }
            if (! Schema::hasColumn('site_settings', 'backup_external_config')) {
                $table->json('backup_external_config')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'backup_local_enabled',
                'backup_external_enabled',
                'backup_external_driver',
                'backup_external_config',
            ]);
        });
    }
};
