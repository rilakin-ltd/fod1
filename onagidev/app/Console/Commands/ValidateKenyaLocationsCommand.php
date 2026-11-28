<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class ValidateKenyaLocationsCommand extends Command
{
    protected $signature = 'marketplace:validate-kenya-locations';

    protected $description = 'Validate kenya-counties-constituencies.json (47 counties, 290 constituencies, IEBC codes)';

    public function handle(): int
    {
        $path = config('marketplace.kenya_locations_path');

        if (! File::isFile($path)) {
            $this->error("Missing file: {$path}");

            return self::FAILURE;
        }

        $decoded = json_decode(File::get($path), true, flags: JSON_THROW_ON_ERROR);
        $counties = $decoded['counties'] ?? [];

        if (count($counties) !== 47) {
            $this->error('Expected 47 counties, found '.count($counties));

            return self::FAILURE;
        }

        $constituencyCodes = [];
        $countyCodes = [];

        foreach ($counties as $county) {
            $cc = $county['code'] ?? '';
            if (! preg_match('/^\d{3}$/', $cc)) {
                $this->error("Invalid county code: {$cc}");

                return self::FAILURE;
            }
            $countyCodes[] = $cc;
            $expected = (int) ($county['constituency_count'] ?? 0);
            $actual = count($county['constituencies'] ?? []);
            if ($expected > 0 && $expected !== $actual) {
                $this->error("{$county['name']}: expected {$expected} constituencies, has {$actual}");

                return self::FAILURE;
            }

            foreach ($county['constituencies'] ?? [] as $constituency) {
                $code = $constituency['code'] ?? '';
                if (! preg_match('/^\d{3}$/', $code)) {
                    $this->error("Invalid constituency code: {$code}");

                    return self::FAILURE;
                }
                if (($constituency['county_code'] ?? '') !== $cc) {
                    $this->error("Constituency {$code} county_code mismatch for {$county['name']}");

                    return self::FAILURE;
                }
                $constituencyCodes[] = $code;
            }
        }

        sort($countyCodes);
        $expectedCounties = array_map(fn (int $n) => str_pad((string) $n, 3, '0', STR_PAD_LEFT), range(1, 47));
        if ($countyCodes !== $expectedCounties) {
            $this->error('County codes are not 001–047 in order.');

            return self::FAILURE;
        }

        if (count($constituencyCodes) !== 290) {
            $this->error('Expected 290 constituencies, found '.count($constituencyCodes));

            return self::FAILURE;
        }

        if (count(array_unique($constituencyCodes)) !== 290) {
            $this->error('Duplicate constituency codes detected.');

            return self::FAILURE;
        }

        sort($constituencyCodes);
        $expectedConstituencies = array_map(fn (int $n) => str_pad((string) $n, 3, '0', STR_PAD_LEFT), range(1, 290));
        if ($constituencyCodes !== $expectedConstituencies) {
            $this->error('Constituency codes are not 001–290 exactly once.');

            return self::FAILURE;
        }

        $this->info('Kenya locations catalogue OK: 47 counties, 290 constituencies.');

        return self::SUCCESS;
    }
}