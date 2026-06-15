<?php
session_start();
ini_set('display_errors', 0);
error_reporting(E_ALL);

$start_time = microtime(true); // Start timing

header('Content-Type: application/json');

$captcha_string = substr(md5(uniqid(mt_rand(), true)), 0, 6);
$_SESSION['captcha'] = $captcha_string;

$captcha_base64 = '';

if (function_exists('imagecreatetruecolor')) {
    $image_create_time = microtime(true); // Time after image creation
    $image = imagecreatetruecolor(150, 50);
    $bg_color = imagecolorallocate($image, 250, 250, 250);
    imagefill($image, 0, 0, $bg_color);
    $text_color = imagecolorallocate($image, 70, 70, 70);

    // Add some subtle noise (dots/lines)
    for ($i = 0; $i < 100; $i++) {
        $dot_color = imagecolorallocate($image, mt_rand(200, 230), mt_rand(200, 230), mt_rand(200, 230));
        imagesetpixel($image, mt_rand(0, 149), mt_rand(0, 49), $dot_color);
    }
    for ($i = 0; $i < 3; $i++) {
        $line_color = imagecolorallocate($image, mt_rand(150, 200), mt_rand(150, 200), mt_rand(150, 200));
        imageline($image, mt_rand(0, 150), mt_rand(0, 50), mt_rand(0, 150), mt_rand(0, 50), $line_color);
    }

    $font_path = './arial.ttf';
    if (file_exists($font_path)) {
        imagettftext($image, 24, mt_rand(-8, 8), mt_rand(10, 20), mt_rand(35, 40), $text_color, $font_path, $captcha_string);
    } else {
        imagestring($image, 5, 40, 15, $captcha_string, $text_color);
        error_log("Warning: TTF font file not found at " . $font_path . " in generate_captcha.php. Using basic font for CAPTCHA.");
    }

    $draw_time = microtime(true); // Time after drawing

    ob_start();
    imagepng($image);
    $captcha_image_data = ob_get_clean();
    imagedestroy($image);
    $encode_time = microtime(true); // Time after encoding

    $captcha_base64 = 'data:image/png;base64,' . base64_encode($captcha_image_data);

    $end_time = microtime(true); // End timing

    // Include timings in the JSON response for debugging
    echo json_encode([
        'image' => $captcha_base64,
        'debug_times' => [
            'total' => round(($end_time - $start_time) * 1000, 2) . 'ms',
            'image_create' => round(($image_create_time - $start_time) * 1000, 2) . 'ms',
            'drawing' => round(($draw_time - $image_create_time) * 1000, 2) . 'ms',
            'encode' => round(($encode_time - $draw_time) * 1000, 2) . 'ms',
        ]
    ]);

} else {
    echo json_encode(['error' => 'GD library is not enabled in PHP.']);
    error_log("Error: GD library is not enabled for CAPTCHA generation in generate_captcha.php.");
}

exit;
?>