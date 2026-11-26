<?php

namespace App\Console\Commands;

use App\Exceptions\CategoryCatalogueException;
use App\Services\Marketplace\CategoryCatalogue;
use App\Services\Marketplace\CategoryCatalogueValidator;
use Illuminate\Console\Command;

class ValidateCategoryCatalogueCommand extends Command
{
    protected $signature = 'marketplace:validate-category-catalogue {--warm-cache : Build and cache the catalogue index after validation}';

    protected $description = 'Validate fodm-marketplace-categories.json (fail CI/deploy if invalid)';

    public function handle(CategoryCatalogueValidator $validator, CategoryCatalogue $catalogue): int
    {
        $path = $catalogue->filePath();

        if (! is_readable($path)) {
            $this->error('Catalogue file not found: '.$path);

            return self::FAILURE;
        }

        try {
            $json = file_get_contents($path);
            if ($json === false) {
                throw new CategoryCatalogueException('Unable to read catalogue file.');
            }

            /** @var array<string, mixed> $data */
            $data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
            $errors = $validator->validate($data);
            if ($errors !== []) {
                $this->error('Category catalogue validation failed:');
                foreach ($errors as $error) {
                    $this->line(' - '.$error);
                }

                return self::FAILURE;
            }
        } catch (\JsonException $e) {
            $this->error('Invalid JSON: '.$e->getMessage());

            return self::FAILURE;
        } catch (CategoryCatalogueException $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $sha = hash_file('sha256', $path);
        $version = $data['catalogue_version'] ?? 'unknown';

        $this->info("Category catalogue OK (version {$version}, sha256 {$sha}).");

        if ($this->option('warm-cache')) {
            $catalogue->forgetCache();
            $catalogue->warmCache();
            $this->info('Catalogue index warmed in cache.');
        }

        return self::SUCCESS;
    }
}