<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;


Route::get('/', [HomeController::class, 'index'])->name('home');

// Add to a route to debug
//Route::get('/', function () {
//    return [
//        'APP_ENV' => env('APP_ENV'),
//        'APP_DEBUG' => env('APP_DEBUG'),
//        'VITE_DEV_SERVER_URL' => env('VITE_DEV_SERVER_URL'),
//        'NODE_ENV' => env('NODE_ENV'),
//        'config_app_env' => config('app.env'),
//        'vite_manifest_exists' => file_exists(public_path('build/manifest.json')),
//        'vite_manifest_content' => file_exists(public_path('build/manifest.json')) ?
//            json_decode(file_get_contents(public_path('build/manifest.json')), true) : null
//    ];
//});