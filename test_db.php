<?php
require 'vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

foreach (\App\Models\News::all() as $n) {
    echo "ID: {$n->id} | Image: {$n->image}\n";
}
