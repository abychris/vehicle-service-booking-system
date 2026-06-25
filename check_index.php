<?php
ob_start();
include 'c:/laragon/www/vehicle_service/index.php';
$html = ob_get_clean();
if (strpos($html, 'Our Clients Say') !== false) {
    echo 'Testimonials rendered! length: ' . strlen($html) . "\n";
} else {
    echo "Testimonials missing!\n";
}
