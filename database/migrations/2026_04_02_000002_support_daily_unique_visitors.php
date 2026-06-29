<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('visitors')) {
            return;
        }

        if (! Schema::hasColumn('visitors', 'visited_on')) {
            Schema::table('visitors', function (Blueprint $table) {
                $table->date('visited_on')->nullable()->after('ip');
            });
        }

        DB::table('visitors')
            ->whereNull('visited_on')
            ->update([
                'visited_on' => DB::raw('COALESCE(DATE(created_at), CURDATE())'),
            ]);

        DB::statement(
            'DELETE duplicate_visitors FROM visitors AS duplicate_visitors
            INNER JOIN visitors AS preserved_visitors
                ON duplicate_visitors.ip = preserved_visitors.ip
                AND duplicate_visitors.visited_on = preserved_visitors.visited_on
                AND duplicate_visitors.id > preserved_visitors.id'
        );

        if (Schema::hasColumn('visitors', 'iso_code')) {
            DB::table('visitors')
                ->whereNotNull('iso_code')
                ->update([
                    'iso_code' => DB::raw('LOWER(iso_code)'),
                ]);
        }

        $this->addIndexIfMissing('visitors', 'visitors_visited_on_index', ['visited_on']);
        $this->addUniqueIfMissing('visitors', 'visitors_ip_visited_on_unique', ['ip', 'visited_on']);
    }

    public function down(): void
    {
        if (! Schema::hasTable('visitors')) {
            return;
        }

        $this->dropIndexIfExists('visitors', 'visitors_visited_on_index');
        $this->dropUniqueIfExists('visitors', 'visitors_ip_visited_on_unique');

        if (Schema::hasColumn('visitors', 'visited_on')) {
            Schema::table('visitors', function (Blueprint $table) {
                $table->dropColumn('visited_on');
            });
        }
    }

    private function addIndexIfMissing(string $table, string $indexName, array $columns): void
    {
        if ($this->indexExists($table, $indexName)) {
            return;
        }

        Schema::table($table, function (Blueprint $tableBlueprint) use ($columns, $indexName) {
            $tableBlueprint->index($columns, $indexName);
        });
    }

    private function addUniqueIfMissing(string $table, string $indexName, array $columns): void
    {
        if ($this->indexExists($table, $indexName)) {
            return;
        }

        Schema::table($table, function (Blueprint $tableBlueprint) use ($columns, $indexName) {
            $tableBlueprint->unique($columns, $indexName);
        });
    }

    private function dropIndexIfExists(string $table, string $indexName): void
    {
        if (! $this->indexExists($table, $indexName)) {
            return;
        }

        Schema::table($table, function (Blueprint $tableBlueprint) use ($indexName) {
            $tableBlueprint->dropIndex($indexName);
        });
    }

    private function dropUniqueIfExists(string $table, string $indexName): void
    {
        if (! $this->indexExists($table, $indexName)) {
            return;
        }

        Schema::table($table, function (Blueprint $tableBlueprint) use ($indexName) {
            $tableBlueprint->dropUnique($indexName);
        });
    }

    private function indexExists(string $table, string $indexName): bool
    {
        return DB::table('information_schema.statistics')
            ->where('table_schema', DB::getDatabaseName())
            ->where('table_name', $table)
            ->where('index_name', $indexName)
            ->exists();
    }
};
