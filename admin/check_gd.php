<?php
// check_gd.php - Upload this to your server and visit it in browser

echo "<h2>GD Library Status</h2>";

if (extension_loaded('gd')) {
    echo "<p style='color: green; font-weight: bold;'>✓ GD Library is INSTALLED</p>";
    
    echo "<h3>GD Information:</h3>";
    echo "<pre>";
    print_r(gd_info());
    echo "</pre>";
    
    echo "<h3>Supported Image Types:</h3>";
    echo "<ul>";
    if (imagetypes() & IMG_JPG) echo "<li>✓ JPEG</li>";
    if (imagetypes() & IMG_PNG) echo "<li>✓ PNG</li>";
    if (imagetypes() & IMG_GIF) echo "<li>✓ GIF</li>";
    if (imagetypes() & IMG_WEBP) echo "<li>✓ WebP</li>";
    echo "</ul>";
    
} else {
    echo "<p style='color: red; font-weight: bold;'>✗ GD Library is NOT installed</p>";
    echo "<p>You need to install the GD extension for PHP.</p>";
}

echo "<hr>";
echo "<h3>PHP Version:</h3>";
echo "<p>" . phpversion() . "</p>";

echo "<h3>All Loaded Extensions:</h3>";
echo "<pre>";
print_r(get_loaded_extensions());
echo "</pre>";
?>