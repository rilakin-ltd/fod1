<?php

namespace App\Http\Controllers\Deploy;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class RunController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $secret = (string) config('deploy.secret');
        if ($secret === '') {
            abort(404);
        }

        $token = (string) $request->header('X-Deploy-Token', '');
        if ($token === '' || ! hash_equals($secret, $token)) {
            abort(404);
        }

        Artisan::call('migrate', ['--force' => true, '--no-interaction' => true]);
        $migrateOutput = trim(Artisan::output());

        Artisan::call('marketplace:validate-category-catalogue', ['--warm-cache' => true]);
        $catalogueOutput = trim(Artisan::output());

        Artisan::call('optimize', ['--no-interaction' => true]);

        return response()->json([
            'ok' => true,
            'migrate' => $migrateOutput !== '' ? $migrateOutput : 'Nothing to migrate.',
            'catalogue' => $catalogueOutput !== '' ? $catalogueOutput : 'OK',
        ]);
    }
}