<?php

namespace Database\Seeders;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class IndonesiaRegionSeeder extends Seeder
{
    public function run(): void
    {
        $this->ensureTables();

        $sqlPath = database_path('seeders/indonesia.sql');
        if (! is_file($sqlPath)) {
            $this->command?->warn('File database/seeders/indonesia.sql tidak ditemukan.');

            return;
        }

        $handle = fopen($sqlPath, 'r');
        if (! $handle) {
            return;
        }

        $currentTable = null;
        $batch = [];
        $batchSize = 1000;

        while (($line = fgets($handle)) !== false) {
            $trimmed = trim($line);

            if (preg_match('/^INSERT INTO `?(provinces|regencies|districts|villages)`? VALUES/i', $trimmed, $m)) {
                $this->flushBatch($currentTable, $batch);
                $currentTable = strtolower($m[1]);
                continue;
            }

            if (! $currentTable || ! str_starts_with($trimmed, '(')) {
                continue;
            }

            if ($currentTable === 'provinces') {
                if (preg_match("/^\('([^']+)',\s*'((?:\\\\'|''|[^'])*)'\)[,;]?$/", $trimmed, $m)) {
                    $batch[] = [
                        'id' => $m[1],
                        'name' => str_replace(["\\'", "''"], "'", $m[2]),
                    ];
                }
            } else {
                $fk = match ($currentTable) {
                    'regencies' => 'province_id',
                    'districts' => 'regency_id',
                    'villages' => 'district_id',
                };

                if (preg_match("/^\('([^']+)',\s*'([^']+)',\s*'((?:\\\\'|''|[^'])*)'\)[,;]?$/", $trimmed, $m)) {
                    $batch[] = [
                        'id' => $m[1],
                        $fk => $m[2],
                        'name' => str_replace(["\\'", "''"], "'", $m[3]),
                    ];
                }
            }

            if (count($batch) >= $batchSize) {
                $this->flushBatch($currentTable, $batch);
            }
        }

        $this->flushBatch($currentTable, $batch);
        fclose($handle);
    }

    protected function flushBatch(?string $table, array &$batch): void
    {
        if (! $table || empty($batch)) {
            $batch = [];

            return;
        }

        DB::table($table)->insertOrIgnore($batch);
        $batch = [];
    }

    protected function ensureTables(): void
    {
        if (! Schema::hasTable('provinces')) {
            Schema::create('provinces', function (Blueprint $table) {
                $table->char('id', 2)->primary();
                $table->string('name');
            });
        }

        if (! Schema::hasTable('regencies')) {
            Schema::create('regencies', function (Blueprint $table) {
                $table->char('id', 4)->primary();
                $table->char('province_id', 2)->index();
                $table->string('name');
                $table->foreign('province_id')->references('id')->on('provinces');
            });
        }

        if (! Schema::hasTable('districts')) {
            Schema::create('districts', function (Blueprint $table) {
                $table->char('id', 7)->primary();
                $table->char('regency_id', 4)->index();
                $table->string('name');
                $table->foreign('regency_id')->references('id')->on('regencies');
            });
        }

        if (! Schema::hasTable('villages')) {
            Schema::create('villages', function (Blueprint $table) {
                $table->char('id', 10)->primary();
                $table->char('district_id', 7)->index();
                $table->string('name');
                $table->foreign('district_id')->references('id')->on('districts');
            });
        }
    }
}
