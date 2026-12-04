<?php
/**
 * This script creates placeholder background images
 * Run this once to generate placeholder images
 * Place this file in the root dbms/ folder and access it via browser: http://localhost/dbms/create_images.php
 */

$imagesDir = './hotel/images/';

// Create images directory if it doesn't exist
if (!is_dir($imagesDir)) {
    mkdir($imagesDir, 0755, true);
}

// Function to create a placeholder image
function createPlaceholderImage($filename, $width = 1920, $height = 1080, $text = 'Background Image') {
    $image = imagecreatetruecolor($width, $height);
    
    // Create gradient colors
    $darkBlue = imagecolorallocate($image, 30, 60, 114);
    $lightBlue = imagecolorallocate($image, 42, 82, 152);
    
    // Fill with gradient
    for ($i = 0; $i < $height; $i++) {
        $ratio = $i / $height;
        $r = (int)(30 + ($lightBlue - 30) * $ratio);
        $g = (int)(60 + ($lightBlue - 60) * $ratio);
        $b = (int)(114 + ($lightBlue - 114) * $ratio);
        
        $color = imagecolorallocate($image, $r, $g, $b);
        imageline($image, 0, $i, $width, $i, $color);
    }
    
    // Add text
    $whiteColor = imagecolorallocate($image, 255, 255, 255);
    $fontSize = 5;
    $textX = ($width - strlen($text) * imagefontwidth($fontSize)) / 2;
    $textY = ($height - imagefontheight($fontSize)) / 2;
    imagestring($image, $fontSize, $textX, $textY, $text, $whiteColor);
    
    // Save image
    $filepath = $filename;
    imagejpeg($image, $filepath, 90);
    imagedestroy($image);
    
    return file_exists($filepath);
}

// Create background images
$bg1 = createPlaceholderImage($imagesDir . 'bg.jpg', 1920, 1080, 'Royal Stay Hotel - Login Background');
$bg2 = createPlaceholderImage($imagesDir . 'reception.jpg', 1920, 1080, 'Royal Stay Hotel - Reception Background');

if ($bg1 && $bg2) {
    echo "✅ Placeholder images created successfully!<br>";
    echo "Images saved in: " . realpath($imagesDir) . "<br><br>";
    echo "You can now <a href='hotel/index.html'>visit the application</a>";
} else {
    echo "❌ Error creating images. Please check folder permissions.";
}
?>
