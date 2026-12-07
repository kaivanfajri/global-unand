<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Region Data API (Local JSON)
Route::prefix('wilayah')->group(function () {
    $resolvePath = static function (string $filename): ?string {
        $publicPath = public_path("data/{$filename}");
        if (file_exists($publicPath)) {
            return $publicPath;
        }

        $storagePath = storage_path("app/data/{$filename}");
        return file_exists($storagePath) ? $storagePath : null;
    };

    Route::get('/provinces', function () use ($resolvePath) {
        $path = $resolvePath('provinces.json');
        if ($path === null) {
            return response()->json(['error' => 'Data not found. Run: php artisan wilayah:download'], 404);
        }
        return response()->json(json_decode(file_get_contents($path), true));
    });

    Route::get('/regencies', function () use ($resolvePath) {
        $path = $resolvePath('regencies.json');
        if ($path === null) {
            return response()->json(['error' => 'Data not found. Run: php artisan wilayah:download'], 404);
        }
        return response()->json(json_decode(file_get_contents($path), true));
    });

    Route::get('/regencies/{province_code}', function ($provinceCode) use ($resolvePath) {
        $path = $resolvePath('regencies.json');
        if ($path === null) {
            return response()->json(['error' => 'Data not found'], 404);
        }
        $regencies = json_decode(file_get_contents($path), true);
        $filtered = array_values(array_filter($regencies, fn($r) => $r['province_code'] === $provinceCode));
        return response()->json($filtered);
    });

    Route::get('/districts', function () use ($resolvePath) {
        $path = $resolvePath('districts.json');
        if ($path === null) {
            return response()->json(['error' => 'Data not found'], 404);
        }
        return response()->json(json_decode(file_get_contents($path), true));
    });
});
