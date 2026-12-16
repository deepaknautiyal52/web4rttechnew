<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

/**
 * Called by the GitHub Actions deploy workflow after files are uploaded over FTP,
 * because the server has no SSH to run artisan. Disabled unless DEPLOY_TOKEN is set.
 */
class DeployController extends Controller
{
    public function clearCache(Request $request)
    {
        $token = (string) config('services.deploy.token');
        $given = (string) $request->header('X-Deploy-Token');

        if ($token === '' || ! hash_equals($token, $given)) {
            abort(404);
        }

        Artisan::call('optimize:clear');

        return response()->json([
            'status' => 'ok',
            'output' => trim(Artisan::output()),
        ]);
    }
}
