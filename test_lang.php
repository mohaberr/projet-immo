<?php

$locales = ['fr', 'en', 'ar', 'es', 'de', 'nl'];

foreach ($locales as $locale) {
    echo "Testing $locale: ";
    $path = __DIR__ . '/lang/' . $locale . '/app.php';
    
    if (file_exists($path)) {
        try {
            $content = include $path;
            if (is_array($content)) {
                echo "OK (" . count($content) . " keys)\n";
            } else {
                echo "ERROR: Not an array, got " . gettype($content) . "\n";
                var_dump($content);
            }
        } catch (Exception $e) {
            echo "ERROR: " . $e->getMessage() . "\n";
        }
    } else {
        echo "File not found\n";
    }
}
