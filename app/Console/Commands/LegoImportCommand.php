<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class LegoImportCommand extends Command
{
    protected $signature = 'lego:import {--path= : Path to the folder containing Rebrickable CSV files}';

    protected $description = 'Import Rebrickable CSV files into the lego_* reference tables';

    /** CSV filename → [table, unique key columns, all columns] */
    private array $importMap = [
        'colors.csv' => [
            'table' => 'lego_colors',
            'unique' => ['id'],
            'columns' => ['id', 'name', 'rgb', 'is_trans'],
        ],
        'themes.csv' => [
            'table' => 'lego_themes',
            'unique' => ['id'],
            'columns' => ['id', 'name', 'parent_id'],
        ],
        'part_categories.csv' => [
            'table' => 'lego_part_categories',
            'unique' => ['id'],
            'columns' => ['id', 'name'],
        ],
        'parts.csv' => [
            'table' => 'lego_parts',
            'unique' => ['part_num'],
            'columns' => ['part_num', 'name', 'part_cat_id', 'part_material'],
        ],
        'part_relationships.csv' => [
            'table' => 'lego_part_relationships',
            'unique' => ['rel_type', 'child_part_num', 'parent_part_num'],
            'columns' => ['rel_type', 'child_part_num', 'parent_part_num'],
        ],
        'elements.csv' => [
            'table' => 'lego_elements',
            'unique' => ['element_id'],
            'columns' => ['element_id', 'part_num', 'color_id', 'design_id'],
        ],
        'sets.csv' => [
            'table' => 'lego_sets',
            'unique' => ['set_num'],
            'columns' => ['set_num', 'name', 'year', 'theme_id', 'num_parts', 'img_url'],
        ],
        'minifigs.csv' => [
            'table' => 'lego_minifigs',
            'unique' => ['fig_num'],
            'columns' => ['fig_num', 'name', 'num_parts', 'img_url'],
        ],
        'inventories.csv' => [
            'table' => 'lego_inventories',
            'unique' => ['id'],
            'columns' => ['id', 'version', 'set_num'],
        ],
        'inventory_parts.csv' => [
            'table' => 'lego_inventory_parts',
            'unique' => ['inventory_id', 'part_num', 'color_id', 'is_spare'],
            'columns' => ['inventory_id', 'part_num', 'color_id', 'quantity', 'is_spare', 'img_url'],
        ],
        'inventory_sets.csv' => [
            'table' => 'lego_inventory_sets',
            'unique' => ['inventory_id', 'set_num'],
            'columns' => ['inventory_id', 'set_num', 'quantity'],
        ],
        'inventory_minifigs.csv' => [
            'table' => 'lego_inventory_minifigs',
            'unique' => ['inventory_id', 'fig_num'],
            'columns' => ['inventory_id', 'fig_num', 'quantity'],
        ],
    ];

    public function handle(): int
    {
        $path = $this->option('path') ?? storage_path('app/lego-data');

        if (! is_dir($path)) {
            $this->error("Directory not found: {$path}");

            return self::FAILURE;
        }

        foreach ($this->importMap as $filename => $config) {
            $filePath = rtrim($path, '/').'/'.$filename;

            if (! file_exists($filePath)) {
                $this->warn("Skipping missing file: {$filename}");
                continue;
            }

            $this->importCsv($filePath, $config);
        }

        $this->info('Import complete.');

        return self::SUCCESS;
    }

    private function importCsv(string $filePath, array $config): void
    {
        $table = $config['table'];
        $uniqueKeys = $config['unique'];
        $columns = $config['columns'];

        $this->info("Importing {$table}...");

        $handle = fopen($filePath, 'r');
        if ($handle === false) {
            $this->error("Cannot open file: {$filePath}");

            return;
        }

        $header = fgetcsv($handle);
        if ($header === false) {
            fclose($handle);

            return;
        }

        // Map CSV header positions to our expected columns
        $colIndexes = [];
        foreach ($columns as $col) {
            $idx = array_search($col, $header);
            $colIndexes[$col] = $idx !== false ? $idx : null;
        }

        $chunk = [];
        $total = 0;

        $this->getOutput()->progressStart();

        while (($row = fgetcsv($handle)) !== false) {
            $record = [];
            foreach ($columns as $col) {
                $idx = $colIndexes[$col];
                $value = $idx !== null && isset($row[$idx]) ? $row[$idx] : null;
                // Convert empty strings to null and booleans
                $record[$col] = ($value === '' || $value === null) ? null : $value;
            }

            $chunk[] = $record;
            $total++;

            if (count($chunk) >= 500) {
                DB::table($table)->upsert($chunk, $uniqueKeys, array_diff($columns, $uniqueKeys));
                $chunk = [];
                $this->getOutput()->progressAdvance(500);
            }
        }

        if (! empty($chunk)) {
            DB::table($table)->upsert($chunk, $uniqueKeys, array_diff($columns, $uniqueKeys));
            $this->getOutput()->progressAdvance(count($chunk));
        }

        fclose($handle);

        $this->getOutput()->progressFinish();
        $this->line("  → {$total} rows processed.");
    }
}
