<?php
$file = __DIR__ . '/../storage/app/private/klacht_fotos/2025/11/2025-11-05_11-05-23_Blzjye9DqUv4YZ5c.jpg';

if (!file_exists($file)) {
    die('File not found');
}

header('Content-Type: image/jpeg');
header('Content-Length: ' . filesize($file));
readfile($file);
exit;
