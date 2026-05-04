<?php
// Fichier de service d'images pour Hostinger
// Ce fichier contourne les limitations de routes Laravel sur les hébergements partagés

require_once __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

// Simuler une requête Laravel
$request = Illuminate\Http\Request::capture();
$response = $kernel->handle($request);

// Obtenir le nom du fichier depuis l'URL
$filename = basename($_SERVER['REQUEST_URI']);
$path = 'news/' . $filename;

try {
    // Utiliser Laravel Storage
    $storage = new Illuminate\Support\Facades\Storage();
    
    if (!Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
        http_response_code(404);
        echo 'Image not found: ' . $filename;
        exit;
    }
    
    $file = Illuminate\Support\Facades\Storage::disk('public')->get($path);
    $mimeType = Illuminate\Support\Facades\Storage::disk('public')->mimeType($path);
    
    header('Content-Type: ' . $mimeType);
    header('Cache-Control: public, max-age=86400');
    header('Expires: ' . gmdate('D, d M Y H:i:s \G\M\T', time() + 86400));
    
    echo $file;
    
} catch (Exception $e) {
    http_response_code(500);
    echo 'Error serving image: ' . $e->getMessage();
}

$kernel->terminate($request, $response);
?>
