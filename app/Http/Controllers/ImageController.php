<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;

class ImageController extends Controller
{
    public function show($path)
    {
        $fullPathStorage = 'news/' . $path;
        $legacyPublicStoragePath = public_path('storage/news/' . $path);
        $storageAbsolutePath = storage_path('app/public/news/' . $path);
        $fullPathUploads = public_path('uploads/' . $path);
        
        $file = null;
        $mimeType = null;

        // Logs de debug pour comprendre en prod
        \Log::info('ImageController@show called', [
            'requested_path' => $path,
            'legacyPublicStoragePath' => $legacyPublicStoragePath,
            'legacy_exists' => file_exists($legacyPublicStoragePath),
            'storageAbsolutePath' => $storageAbsolutePath,
            'storage_abs_exists' => file_exists($storageAbsolutePath),
            'fullPathStorage' => $fullPathStorage,
            'disk_public_exists' => Storage::disk('public')->exists($fullPathStorage),
            'fullPathUploads' => $fullPathUploads,
            'uploads_exists' => file_exists($fullPathUploads),
        ]);

        // Debug sans fichier log: ajouter ?debug=1 a l'URL
        if (request()->query('debug') === '1') {
            return response()->json([
                'requested_path' => $path,
                'legacyPublicStoragePath' => $legacyPublicStoragePath,
                'legacy_exists' => file_exists($legacyPublicStoragePath),
                'storageAbsolutePath' => $storageAbsolutePath,
                'storage_abs_exists' => file_exists($storageAbsolutePath),
                'fullPathStorage' => $fullPathStorage,
                'disk_public_exists' => Storage::disk('public')->exists($fullPathStorage),
                'fullPathUploads' => $fullPathUploads,
                'uploads_exists' => file_exists($fullPathUploads),
                'public_path' => public_path(),
                'storage_path' => storage_path(),
            ]);
        }

        // Priorite Hostinger: images directement dans public/storage/news
        if (file_exists($legacyPublicStoragePath)) {
            $file = file_get_contents($legacyPublicStoragePath);
            $mimeType = mime_content_type($legacyPublicStoragePath);
        }
        // Ensuite, verifier l'emplacement Laravel standard storage/app/public/news
        elseif (file_exists($storageAbsolutePath)) {
            $file = file_get_contents($storageAbsolutePath);
            $mimeType = mime_content_type($storageAbsolutePath);
        }
        // Puis verifier via le disk public Laravel
        elseif (Storage::disk('public')->exists($fullPathStorage)) {
            $file = Storage::disk('public')->get($fullPathStorage);
            $mimeType = Storage::disk('public')->mimeType($fullPathStorage);
        }
        // Compatibilite supplementaire: ancien dossier public/uploads
        elseif (file_exists($fullPathUploads)) {
            $file = file_get_contents($fullPathUploads);
            $mimeType = mime_content_type($fullPathUploads);
        }
        else {
            abort(404, 'Image not found');
        }
        
        // Retourner l'image avec les headers appropriés
        return response($file)
            ->header('Content-Type', $mimeType)
            ->header('Cache-Control', 'public, max-age=86400')
            ->header('Expires', gmdate('D, d M Y H:i:s \G\M\T', time() + 86400));
    }
}
