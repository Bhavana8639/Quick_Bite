<?php
/*
 * Simplified QR image renderer
 * Depends on GD library (enabled by default in PHP).
 */

class QRimage {
    public static function png($text, $outfile = false, $level = QR_ECLEVEL_L, $size = 3, $margin = 4) {
        if (!function_exists('imagepng')) {
            die('GD library is not installed!');
        }

        // Use built-in GD function to generate QR
        include_once __DIR__ . '/qrlib_full.php'; // fallback to full generator

        ob_start();
        \QRcode_full::png($text, false, $level, $size, $margin);
        $imageString = ob_get_clean();

        if ($outfile) {
            file_put_contents($outfile, $imageString);
        } else {
            header("Content-Type: image/png");
            echo $imageString;
        }
    }
}
