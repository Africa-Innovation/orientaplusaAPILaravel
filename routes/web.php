<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Response;

Route::get('/', function () {
    return view('welcome');
});

// Route spécifique pour servir les images avec CORS (GET et OPTIONS)
Route::match(['get', 'options'], '/storage/images/{filename}', function ($filename) {
    // Gérer les requêtes OPTIONS (preflight)
    if (request()->isMethod('options')) {
        return response('', 200)
            ->header('Access-Control-Allow-Origin', '*')
            ->header('Access-Control-Allow-Methods', 'GET, HEAD, OPTIONS')
            ->header('Access-Control-Allow-Headers', 'Origin, Content-Type, Accept, Authorization, X-Requested-With')
            ->header('Cross-Origin-Resource-Policy', 'cross-origin')
            ->header('Access-Control-Max-Age', '86400');
    }
    
    $path = 'images/' . $filename;
    
    // Debug: vérifier les paths
    $fullPath = Storage::disk('public')->path($path);
    $exists = Storage::disk('public')->exists($path);
    
    if (!$exists) {
        // Debug: afficher le path pour diagnostiquer
        return response()->json([
            'error' => 'File not found',
            'filename' => $filename,
            'path' => $path,
            'fullPath' => $fullPath,
            'exists' => $exists,
            'storage_path' => storage_path('app/public/images/' . $filename),
            'files_in_dir' => Storage::disk('public')->files('images')
        ], 404)
            ->header('Access-Control-Allow-Origin', '*')
            ->header('Content-Type', 'application/json');
    }
    
    $file = Storage::disk('public')->get($path);
    $mimeType = mime_content_type($fullPath) ?: 'application/octet-stream';
    
    return response($file, 200)
        ->header('Content-Type', $mimeType)
        ->header('Access-Control-Allow-Origin', '*')
        ->header('Access-Control-Allow-Methods', 'GET, HEAD, OPTIONS')
        ->header('Access-Control-Allow-Headers', 'Origin, Content-Type, Accept, Authorization, X-Requested-With')
        ->header('Access-Control-Expose-Headers', 'Content-Length, Content-Type')
        ->header('Cross-Origin-Resource-Policy', 'cross-origin')
        ->header('Cache-Control', 'public, max-age=3600');
})->name('storage.images');
