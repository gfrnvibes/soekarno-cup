<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('competitions', function (Blueprint $table) {
            if (! Schema::hasColumn('competitions', 'format')) {
                $table->string('format')->default('group_knockout'); // knockout, round_robin, group_knockout
            }
            if (! Schema::hasColumn('competitions', 'group_count')) {
                $table->unsignedTinyInteger('group_count')->default(2);
            }
            if (! Schema::hasColumn('competitions', 'advance_per_group')) {
                $table->unsignedTinyInteger('advance_per_group')->default(2);
            }
        });
    }

    public function down(): void
    {
        Schema::table('competitions', function (Blueprint $table) {
            $table->dropColumn(['format', 'group_count', 'advance_per_group']);
        });
    }
};
