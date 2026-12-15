<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Lareon\Modules\Theme\App\Http\Controllers\Api\Sources\TinakFormController;
use Teksite\Handler\Actions\ServiceWrapper;

Route::post('/tinak-to-sakoo', [TinakFormController::class, 'send']);



Route::post('/mvm', function (Request $request) {
    $data = $request->toArray();

    $token = $request->header('Authorization') ?? null;
    $comparedToken = env('VERCEL_API');
    if ($token !== $comparedToken) return response()->json([
        'status' => 'an error during validation has been accrued',
    ], 403);

    $preparedToken = str_replace('vercel_', '', $token);

    try {
        $res = \Illuminate\Support\Facades\Http::withHeader('Authorization', $preparedToken)->post('https://my.barsasoft.com/api2/CRMRegistration/0.1/RegisterDemoProject', $data);
        if (!$res->successful()) throw new Exception('server error');
        return response()->json([
            'status' => 'success',
        ], 200);
    } catch (\Exception $e) {
        Log::error($e->getMessage());
    }
});

