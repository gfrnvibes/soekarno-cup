<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('players')) {
            return;
        }

        Schema::table('players', function (Blueprint $table) {
            if (! Schema::hasColumn('players', 'position_id')) {
                $table->foreignId('position_id')->nullable()->constrained()->cascadeOnDelete();
            }

            if (! Schema::hasColumn('players', 'province_id')) {
                $table->char('province_id', 2)->nullable();
            }

            if (! Schema::hasColumn('players', 'regency_id')) {
                $table->char('regency_id', 4)->nullable();
            }
        });
    }

    public function down(): void
    {
        // Managed by create_players_table on fresh installs
    }
};
