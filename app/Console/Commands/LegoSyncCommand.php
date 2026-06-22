<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class LegoSyncCommand extends Command
{
    protected $signature = 'lego:sync {--force : Ignore last sync date and fetch all data}';

    protected $description = 'Sync new/updated LEGO data from the Rebrickable API';

    private const CACHE_KEY = 'lego_last_sync';

    private const API_BASE = 'https://rebrickable.com/api/v3/lego';

    private const PAGE_SIZE = 1000;

    /** API endpoint → upsert config */
    private array $syncMap = [
        'colors' => [
            'table' => 'lego_colors',
            'unique' => ['id'],
            'columns' => ['id', 'name', 'rgb', 'is_trans'],
            'map' => fn (array $item) => [
                'id' => $item['id'],
                'name' => $item['name'],
                'rgb' => $item['rgb'] ?? null,
                'is_trans' => $item['is_trans'] ?? false,
            ],
        ],
        'themes' => [
            'table' => 'lego_themes',
            'unique' => ['id'],
            'columns' => ['id', 'name', 'parent_id'],
            'map' => fn (array $item) => [
                'id' => $item['id'],
                'name' => $item['name'],
                'parent_id' => $item['parent_id'] ?? null,
            ],
        ],
        'parts' => [
            'table' => 'lego_parts',
            'unique' => ['part_num'],
            'columns' => ['part_num', 'name', 'part_cat_id', 'part_material'],
            'map' => fn (array $item) => [
                'part_num' => $item['part_num'],
                'name' => $item['name'],
                'part_cat_id' => $item['part_cat_id'],
                'part_material' => $item['part_material'] ?? null,
            ],
        ],
        'sets' => [
            'table' => 'lego_sets',
            'unique' => ['set_num'],
            'columns' => ['set_num', 'name', 'year', 'theme_id', 'num_parts', 'img_url'],
            'map' => fn (array $item) => [
                'set_num' => $item['set_num'],
                'name' => $item['name'],
                'year' => $item['year'] ?? null,
                'theme_id' => $item['theme_id'],
                'num_parts' => $item['num_parts'] ?? 0,
                'img_url' => $item['set_img_url'] ?? null,
            ],
        ],
    ];

    public function handle(): int
    {
        $apiKey = config('services.rebrickable.key');

        if (! $apiKey) {
            $this->error('REBRICKABLE_API_KEY is not configured in .env');

            return self::FAILURE;
        }

        $lastSync = $this->option('force') ? null : Cache::get(self::CACHE_KEY);
        $syncStarted = now();

        if ($lastSync) {
            $this->info("Syncing changes since {$lastSync}...");
        } else {
            $this->info('Syncing all data (no previous sync recorded)...');
        }

        foreach ($this->syncMap as $endpoint => $config) {
            $this->syncEndpoint($endpoint, $config, $apiKey, $lastSync);
        }

        Cache::forever(self::CACHE_KEY, $syncStarted->toIso8601String());

        $this->info('Sync complete. Last sync recorded at '.$syncStarted->toDateTimeString());

        return self::SUCCESS;
    }

    private function syncEndpoint(string $endpoint, array $config, string $apiKey, ?string $updatedSince): void
    {
        $this->info("Syncing {$config['table']}...");

        $url = self::API_BASE."/{$endpoint}/";
        $params = ['page_size' => self::PAGE_SIZE, 'key' => $apiKey];

        if ($updatedSince) {
            $params['updated_since'] = $updatedSince;
        }

        $total = 0;
        $mapFn = $config['map'];

        do {
            $response = Http::get($url, $params);

            if ($response->failed()) {
                $this->error("API error for {$endpoint}: ".$response->status().' '.$response->body());

                return;
            }

            $data = $response->json();
            $results = $data['results'] ?? [];

            if (! empty($results)) {
                $rows = array_map($mapFn, $results);
                $updateColumns = array_values(array_diff($config['columns'], $config['unique']));

                DB::table($config['table'])->upsert($rows, $config['unique'], $updateColumns);
                $total += count($rows);
            }

            // Follow pagination
            $url = $data['next'] ?? null;
            $params = [];
        } while ($url !== null);

        $this->line("  → {$total} rows synced.");
    }
}
