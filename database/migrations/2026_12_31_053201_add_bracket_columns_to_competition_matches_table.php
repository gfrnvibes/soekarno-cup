<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('competition_matches', function (Blueprint $table) {
            $table->unsignedBigInteger('home_team_id')->nullable()->change();
            $table->unsignedBigInteger('away_team_id')->nullable()->change();

            if (! Schema::hasColumn('competition_matches', 'stage')) {
                $table->string('stage')->default('group'); // group, knockout
            }
            if (! Schema::hasColumn('competition_matches', 'bracket_round')) {
                $table->unsignedSmallInteger('bracket_round')->nullable();
            }
            if (! Schema::hasColumn('competition_matches', 'bracket_position')) {
                $table->unsignedSmallInteger('bracket_position')->nullable();
            }
            if (! Schema::hasColumn('competition_matches', 'next_match_id')) {
                $table->foreignId('next_match_id')->nullable()->constrained('competition_matches')->nullOnDelete();
            }
            if (! Schema::hasColumn('competition_matches', 'next_match_slot')) {
                $table->string('next_match_slot', 10)->nullable(); // home, away
            }
            if (! Schema::hasColumn('competition_matches', 'home_penalty')) {
                $table->unsignedSmallInteger('home_penalty')->nullable();
            }
            if (! Schema::hasColumn('competition_matches', 'away_penalty')) {
                $table->unsignedSmallInteger('away_penalty')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('competition_matches', function (Blueprint $table) {
            $table->dropConstrainedForeignId('next_match_id');
            $table->dropColumn([
                'stage',
                'bracket_round',
                'bracket_position',
                'next_match_slot',
                'home_penalty',
                'away_penalty',
            ]);
        });
    }
};
