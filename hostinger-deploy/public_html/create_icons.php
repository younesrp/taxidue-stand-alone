<?php
$sizes = [192, 512];
$dir = __DIR__ . '/icons';
if (!is_dir($dir)) mkdir($dir, 0777, true);

foreach ($sizes as $size) {
    $img = imagecreatetruecolor($size, $size);
    // Dark background matching theme_color #000000
    $bg = imagecolorallocate($img, 0, 0, 0); 
    // White text/square
    $fg = imagecolorallocate($img, 255, 255, 255);
    
    // Fill background
    imagefill($img, 0, 0, $bg);
    
    // Draw a prominent square
    $margin = $size * 0.25;
    imagefilledrectangle($img, $margin, $margin, $size - $margin, $size - $margin, $fg);
    
    // Output
    imagepng($img, "$dir/icon-{$size}x{$size}.png");
    imagedestroy($img);
}
echo "Icons generated successfully.\n";
