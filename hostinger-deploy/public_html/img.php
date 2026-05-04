<?php
// Service d'images simple pour Hostinger (sans route Laravel)
// URL supportees:
// - /img.php/news_xxx.jpg
// - /img.php?file=news_xxx.jpg

$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '';
$filename = basename($requestUri);

if ($filename === 'img.php' && isset($_GET['file'])) {
    $filename = basename((string) $_GET['file']);
}

if ($filename === '' || $filename === 'img.php') {
    http_response_code(400);
    echo 'Missing image filename';
    exit;
}

$candidates = [
    // Cas 1: script dans taxidue_standalone/public
    __DIR__ . '/../storage/app/public/news/' . $filename,
    __DIR__ . '/storage/news/' . $filename,
    // Cas 2: script copie dans public_html (racine domaine)
    __DIR__ . '/taxidue_standalone/storage/app/public/news/' . $filename,
    __DIR__ . '/storage/news/' . $filename,
];

$imagePath = null;
foreach ($candidates as $candidate) {
    if (is_file($candidate)) {
        $imagePath = $candidate;
        break;
    }
}

if ($imagePath === null) {
    http_response_code(404);
    echo 'Image not found: ' . $filename;
    exit;
}

$mimeType = mime_content_type($imagePath) ?: 'application/octet-stream';
header('Content-Type: ' . $mimeType);
header('Cache-Control: public, max-age=86400');
header('Expires: ' . gmdate('D, d M Y H:i:s \G\M\T', time() + 86400));
readfile($imagePath);
