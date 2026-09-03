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

// Route::get('/berita/all', function () {
//     return \App\Models\News::all()->toJson();
// });

// Route::get('/berita/category/{id_kategori}', function ($id_kategori) {
//     return \App\Models\News::join('kategoris', 'kategoris.id', '=', 'news.id_kategori')
//         ->where('kategoris.id', $id_kategori)
//         ->get()
//         ->map(function ($item) {
//             $kontent = substr(strip_tags($item->kontent), 0, 100);
//             $kontent = strlen($item->kontent) > 100 ? $kontent . '...' : $kontent;
//             $item->kontent = $kontent;
//             return $item;
//         })
//         ->toJson();
// });

// Route::get('/berita/detail/{slug}', function ($slug) {
//     return \App\Models\News::where('slug', $slug)->get()->toJson();
// });
