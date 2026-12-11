<?php

namespace App\Console\Commands;

use App\Support\Localization;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;

/**
 * Translation coverage for resources/lang/<code>.json.
 *
 *   php artisan locale:coverage                     summary per language
 *   php artisan locale:coverage --missing=sn        list strings not yet in sn.json
 *   php artisan locale:coverage --export=sn         write a CSV for a translator
 *
 * The string list is every key used in any language file plus the active
 * sidebar menu names. Missing strings show in English, so gaps are safe.
 */
class LocaleCoverage extends Command
{
    protected $signature = 'locale:coverage {--missing= : Language code to list missing strings for} {--export= : Language code to export missing strings for, as CSV}';

    protected $description = 'Show how much of the interface is translated per language';

    public function handle()
    {
        $languages = Localization::supported();
        $files = [];
        $broken = [];

        foreach (array_keys($languages) as $code) {
            if ($code === 'en') {
                continue;
            }
            $path = resource_path("lang/{$code}.json");
            if (!is_file($path)) {
                $files[$code] = [];
                continue;
            }
            $data = json_decode(file_get_contents($path), true);
            if (!is_array($data)) {
                $broken[] = $code;
                $data = [];
            }
            $files[$code] = $data;
        }

        foreach ($broken as $code) {
            $this->error("resources/lang/{$code}.json is not valid JSON. Pages in that language will fail until it is fixed.");
        }

        $source = [];
        foreach ($files as $data) {
            foreach (array_keys($data) as $key) {
                $source[$key] = true;
            }
        }
        foreach ($this->menuNames() as $name) {
            $source[$name] = true;
        }
        $source = array_keys($source);
        sort($source);
        $total = count($source);

        $wanted = $this->option('export') ?: $this->option('missing');
        if ($wanted) {
            if (!isset($files[$wanted])) {
                $this->error("Unknown language code: {$wanted}");
                return 1;
            }
            $missing = array_values(array_filter($source, fn ($key) => !array_key_exists($key, $files[$wanted])));

            if ($this->option('export')) {
                $path = storage_path("app/translations-missing-{$wanted}.csv");
                $handle = fopen($path, 'w');
                fwrite($handle, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows accents
                fputcsv($handle, ['English', $languages[$wanted]['name'] ?? $wanted]);
                foreach ($missing as $key) {
                    fputcsv($handle, [$key, '']);
                }
                fclose($handle);
                $this->info(count($missing) . " strings written to {$path}");
            } else {
                foreach ($missing as $key) {
                    $this->line($key);
                }
                $this->info(count($missing) . " of {$total} strings missing for {$wanted}");
            }

            return 0;
        }

        $rows = [];
        foreach ($files as $code => $data) {
            $done = count(array_intersect($source, array_keys($data)));
            $rows[] = [
                $code,
                $languages[$code]['native'] ?? $code,
                "{$done} / {$total}",
                $total ? round($done / $total * 100) . '%' : '-',
            ];
        }
        $this->table(['Code', 'Language', 'Translated', 'Coverage'], $rows);

        return $broken ? 1 : 0;
    }

    /** Active sidebar names (group, module, sub-module); empty if the tables are missing. */
    private function menuNames(): array
    {
        $names = [];
        $tables = [
            'module_groups' => \App\Models\ModuleGroup::class,
            'modules' => \App\Models\Module::class,
            'sub_modules' => \App\Models\SubModule::class,
        ];

        foreach ($tables as $table => $model) {
            try {
                if (!Schema::hasTable((new $model)->getTable())) {
                    continue;
                }
                foreach ($model::where('is_active', true)->pluck('name') as $name) {
                    $name = is_string($name) ? trim($name) : '';
                    if ($name !== '') {
                        $names[] = $name;
                    }
                }
            } catch (\Throwable $e) {
                // menu table unavailable: report on the language files alone
            }
        }

        return $names;
    }
}
